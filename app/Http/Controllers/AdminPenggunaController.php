<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Properti;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AdminPenggunaController extends Controller
{
    private const JUMLAH_PENGGUNA_PER_HALAMAN = 10;

    public function index(Request $request)
    {
        $kataKunci = $request->validate(['kata_kunci' => ['nullable', 'string', 'max:100']])['kata_kunci'] ?? null;

        $daftarPengguna = User::query()
            ->when($kataKunci, fn ($query) => $query->where(
                fn ($query) => $query
                    ->where('nama', 'like', "%{$kataKunci}%")
                    ->orWhere('email', 'like', "%{$kataKunci}%")
                    ->orWhere('no_telp', 'like', "%{$kataKunci}%")
            ))
            ->withCount('properti')
            ->latest()
            ->latest('id')
            ->paginate(self::JUMLAH_PENGGUNA_PER_HALAMAN)
            ->withQueryString();

        // Halaman terakhir bisa kosong setelah pengguna dihapus
        if ($daftarPengguna->currentPage() > $daftarPengguna->lastPage()) {
            return redirect($daftarPengguna->url($daftarPengguna->lastPage()));
        }

        return view('admin.pengguna', [
            'daftarPengguna' => $daftarPengguna,
            'kataKunci' => $kataKunci,
            'daftarKategori' => Kategori::ambilDenganJumlahProperti(),
        ]);
    }

    public function simpanPengguna(Request $request): RedirectResponse
    {
        $data = $this->validasiPengguna($request);

        $pengguna = new User($data);
        // Role tidak ada di $fillable, jadi diisi terpisah
        $pengguna->role = $data['role'];
        $pengguna->save();

        return back()->with('pesanBerhasil', 'Pengguna berhasil ditambahkan.');
    }

    public function perbaruiPengguna(Request $request, User $pengguna): RedirectResponse
    {
        $data = $this->validasiPengguna($request, $pengguna);

        // Password kosong berarti tidak diganti
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $pengguna->fill($data);
        $pengguna->role = $data['role'] ?? $pengguna->role;
        $pengguna->save();

        return back()->with('pesanBerhasil', 'Data pengguna berhasil diperbarui.');
    }

    public function hapusPengguna(Request $request, User $pengguna): RedirectResponse
    {
        abort_if($pengguna->is($request->user()), 403);

        // Database melarang hapus pemilik properti, termasuk properti yang sudah dihapus
        if (Properti::withTrashed()->where('user_id', $pengguna->id)->exists()) {
            return back()->with('pesanGalat', "{$pengguna->nama} tidak bisa dihapus karena masih memiliki data properti.");
        }

        // Favorit dan jadwal survei ikut terhapus oleh database
        $pengguna->delete();

        if ($pengguna->foto) {
            Storage::disk('public')->delete($pengguna->foto);
        }

        return back()->with('pesanBerhasil', 'Pengguna berhasil dihapus.');
    }

    private function validasiPengguna(Request $request, ?User $pengguna = null): array
    {
        // Admin tidak boleh mengubah role miliknya sendiri
        $akunSendiri = $pengguna?->is($request->user()) ?? false;

        return $request->validate(
            [
                'nama' => ['required', 'string', 'max:100'],
                'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($pengguna)],
                // Aturan nomor dan password sama dengan halaman register
                'no_telp' => ['required', 'string', 'regex:/^(\+?62|0)8\d{7,12}$/'],
                'role' => $akunSendiri ? ['exclude'] : ['required', Rule::in(['user', 'admin'])],
                'password' => [$pengguna ? 'nullable' : 'required', 'string', Password::min(8)->mixedCase()->numbers()],
            ],
            [
                'nama.required' => 'Nama wajib diisi.',
                'nama.max' => 'Nama maksimal 100 karakter.',
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'email.max' => 'Email maksimal 150 karakter.',
                'email.unique' => 'Email sudah terdaftar.',
                'no_telp.required' => 'No. Telp wajib diisi.',
                'no_telp.regex' => 'Gunakan nomor yang diawali 08, contoh 081234567890.',
                'role.*' => 'Pilih role yang tersedia.',
                'password.required' => 'Password wajib diisi.',
                'password.min' => 'Password minimal 8 karakter.',
                'password.mixed' => 'Password harus memiliki huruf besar dan huruf kecil.',
                'password.numbers' => 'Password harus memiliki angka.',
            ]
        );
    }
}
