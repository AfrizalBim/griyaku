<?php

namespace App\Http\Controllers;

use App\Models\JadwalSurvei;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    private const JUMLAH_JADWAL_DITAMPILKAN = 5;

    public function tampilkanProfil(Request $request)
    {
        $pengguna = $request->user();
        $queryJadwalSurvei = JadwalSurvei::where('user_id', $pengguna->id);

        return view('profil.index', [
            'pengguna' => $pengguna,
            'jumlahPropertiSaya' => $pengguna->properti()->count(),
            'jumlahFavorit' => $pengguna->favorit()->tampil()->count(),
            'jumlahJadwalSurvei' => (clone $queryJadwalSurvei)->count(),
            'daftarJadwalSurvei' => $queryJadwalSurvei
                ->with('properti')
                ->orderByDesc('waktu_survei')
                ->take(self::JUMLAH_JADWAL_DITAMPILKAN)
                ->get(),
            'daftarKategori' => Kategori::ambilDenganJumlahProperti(),
        ]);
    }

    public function perbaruiProfil(Request $request): RedirectResponse
    {
        $dataProfil = $request->validate(
            [
                'nama' => ['required', 'string', 'max:100'],
                // Aturan nomor sama dengan halaman register
                'no_telp' => ['required', 'string', 'regex:/^(\+?62|0)8\d{7,12}$/'],
                'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            ],
            [
                'nama.required' => 'Nama wajib diisi.',
                'nama.max' => 'Nama maksimal 100 karakter.',
                'no_telp.required' => 'Nomor telepon wajib diisi.',
                'no_telp.regex' => 'Nomor telepon tidak valid, contoh: 081234567890.',
                'foto.*' => 'Foto harus berupa JPG, PNG, atau WEBP maksimal 2 MB.',
            ]
        );

        $pengguna = $request->user();
        $pathFotoLama = $pengguna->foto;

        $pengguna->nama = $dataProfil['nama'];
        $pengguna->no_telp = $dataProfil['no_telp'];

        if ($request->hasFile('foto')) {
            $pengguna->foto = $request->file('foto')->store('profil', 'public');
        }

        $pengguna->save();

        // Foto lama dihapus setelah data baru berhasil disimpan
        if ($pathFotoLama && $pathFotoLama !== $pengguna->foto) {
            Storage::disk('public')->delete($pathFotoLama);
        }

        return redirect()->route('profil.index')->with('pesanBerhasil', 'Profil berhasil diperbarui.');
    }
}
