<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Kecamatan;
use App\Models\Properti;
use App\Models\PropertiFoto;
use App\Models\Provinsi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PropertikuController extends Controller
{
    private const MAKSIMAL_FOTO = 10;

    private const PILIHAN_SERTIFIKAT = ['SHM', 'HGB', 'SHMSRS', 'Girik', 'Lainnya'];

    public function tampilkanDaftar(Request $request)
    {
        return view('propertiku.index', [
            'daftarProperti' => $request->user()->properti()->with(['kategori', 'foto'])->latest()->paginate(10),
            'daftarKategori' => Kategori::ambilDenganJumlahProperti(),
            'jumlahProperti' => $request->user()->properti()->count(),
            'jumlahTerjual' => $request->user()->properti()->where('status_jual', 'terjual')->count(),
        ]);
    }

    public function tampilkanFormTambah()
    {
        return $this->tampilkanForm(new Properti());
    }

    public function tampilkanFormEdit(Request $request, Properti $properti)
    {
        $this->pastikanPemilik($request, $properti);

        return $this->tampilkanForm($properti->load(['kategori', 'foto']));
    }

    public function simpanProperti(Request $request): RedirectResponse
    {
        $dataProperti = $this->validasiProperti($request);
        $this->pastikanJumlahFotoSesuai(count($request->file('foto', [])));

        DB::transaction(function () use ($request, $dataProperti) {
            // status_verifikasi otomatis "menunggu" dari database
            $properti = $request->user()->properti()->create($this->siapkanLokasi($dataProperti));
            $this->simpanFotoBaru($request, $properti);
        });

        return redirect()->route('propertiku.index')
            ->with('pesanBerhasil', 'Properti dikirim dan menunggu persetujuan.');
    }

    public function perbaruiProperti(Request $request, Properti $properti): RedirectResponse
    {
        $this->pastikanPemilik($request, $properti);

        $dataProperti = $this->validasiProperti($request);
        $daftarFotoDihapus = $properti->foto()->whereIn('id', $request->input('hapus_foto', []))->get();
        $this->pastikanJumlahFotoSesuai(
            $properti->foto()->count() - $daftarFotoDihapus->count() + count($request->file('foto', []))
        );

        $daftarPathLama = $daftarFotoDihapus->pluck('path');

        DB::transaction(function () use ($request, $properti, $dataProperti, $daftarFotoDihapus, $daftarPathLama) {
            $properti->fill($this->siapkanLokasi($dataProperti));
            // Iklan yang diubah diperiksa ulang oleh admin
            $properti->status_verifikasi = 'menunggu';
            $properti->save();

            PropertiFoto::whereKey($daftarFotoDihapus->modelKeys())->delete();
            $this->gantiFotoLama($request, $properti, $daftarPathLama);
            $this->simpanFotoBaru($request, $properti);
        });

        // File dihapus hanya jika tidak dipakai foto lain
        foreach ($daftarPathLama as $pathLama) {
            if (! PropertiFoto::where('path', $pathLama)->exists()) {
                Storage::disk('public')->delete($pathLama);
            }
        }

        return redirect()->route('propertiku.index')
            ->with('pesanBerhasil', 'Perubahan disimpan dan menunggu persetujuan.');
    }

    public function ubahStatusJual(Request $request, Properti $properti): RedirectResponse
    {
        $this->pastikanPemilik($request, $properti);

        $dataStatus = $request->validate(['status_jual' => ['required', Rule::in(['tersedia', 'terjual'])]]);
        $properti->update($dataStatus);

        return back()->with('pesanBerhasil', "Status properti diubah menjadi {$dataStatus['status_jual']}.");
    }

    public function hapusProperti(Request $request, Properti $properti): RedirectResponse
    {
        $this->pastikanPemilik($request, $properti);
        $properti->delete(); // soft delete, data masih bisa dipulihkan

        return redirect()->route('propertiku.index')->with('pesanBerhasil', 'Properti dihapus.');
    }

    private function tampilkanForm(Properti $properti)
    {
        return view('propertiku.form', [
            'properti' => $properti,
            'daftarKategori' => Kategori::ambilDenganJumlahProperti(),
            'daftarKecamatanPerKota' => Kecamatan::with('kota')->orderBy('nama')->get()
                ->groupBy(fn (Kecamatan $kecamatan) => $kecamatan->kota->nama)
                ->sortKeys(),
            'daftarSertifikat' => self::PILIHAN_SERTIFIKAT,
            'maksimalFoto' => self::MAKSIMAL_FOTO,
        ]);
    }

    private function pastikanPemilik(Request $request, Properti $properti): void
    {
        abort_unless($properti->user_id === $request->user()->id, 403);
    }

    private function pastikanJumlahFotoSesuai(int $jumlahFoto): void
    {
        if ($jumlahFoto < 1 || $jumlahFoto > self::MAKSIMAL_FOTO) {
            throw ValidationException::withMessages([
                'foto' => 'Properti harus memiliki 1 sampai ' . self::MAKSIMAL_FOTO . ' foto.',
            ]);
        }
    }

    private function validasiProperti(Request $request): array
    {
        $dataValid = $request->validate(
            [
                'judul' => ['required', 'string', 'max:150'],
                'alamat' => ['required', 'string', 'max:255'],
                'kategori_id' => ['required', Rule::exists('kategori', 'id')],
                'kecamatan_id' => ['required', $request->input('kecamatan_id') === 'lainnya' ? 'string' : Rule::exists('kecamatan', 'id')],
                'provinsi_baru' => ['required_if:kecamatan_id,lainnya', 'nullable', 'string', 'max:100'],
                'kota_baru' => ['required_if:kecamatan_id,lainnya', 'nullable', 'string', 'max:100'],
                'kecamatan_baru' => ['required_if:kecamatan_id,lainnya', 'nullable', 'string', 'max:100'],
                'harga' => ['required', 'integer', 'min:1', 'max:999999999999999'],
                'deskripsi' => ['required', 'string', 'max:5000'],
                'luas' => ['nullable', 'integer', 'min:1', 'max:1000000'],
                'kamar_tidur' => ['nullable', 'integer', 'min:0', 'max:255'],
                'kamar_mandi' => ['nullable', 'integer', 'min:0', 'max:255'],
                'jumlah_lantai' => ['nullable', 'integer', 'min:0', 'max:255'],
                'daya_listrik' => ['nullable', 'integer', 'min:0', 'max:1000000'],
                'sertifikat' => ['nullable', Rule::in(self::PILIHAN_SERTIFIKAT)],
                'foto' => ['nullable', 'array'],
                'foto.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
                'ganti_foto' => ['nullable', 'array'],
                'ganti_foto.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
                'hapus_foto' => ['nullable', 'array'],
                'hapus_foto.*' => ['integer'],
            ],
            [
                'required' => ':Attribute wajib diisi.',
                'required_if' => ':Attribute wajib diisi.',
                'integer' => ':Attribute harus berupa angka bulat.',
                'foto.*' => 'Setiap foto harus JPG, PNG, atau WEBP maksimal 2 MB.',
                'ganti_foto.*' => 'Setiap foto harus JPG, PNG, atau WEBP maksimal 2 MB.',
            ],
            [
                'kategori_id' => 'kategori', 'kecamatan_id' => 'lokasi',
                'provinsi_baru' => 'provinsi', 'kota_baru' => 'kota/kabupaten', 'kecamatan_baru' => 'kecamatan',
            ]
        );

        // Kategori Tanah mengisi luas_tanah, lainnya luas_bangunan
        $kolomLuas = Kategori::find($dataValid['kategori_id'])->nama === 'Tanah' ? 'luas_tanah' : 'luas_bangunan';
        $dataValid[$kolomLuas] = $dataValid['luas'] ?? null;

        unset($dataValid['luas'], $dataValid['foto'], $dataValid['ganti_foto'], $dataValid['hapus_foto']);

        return $dataValid;
    }

    // Simpan lokasi ketikan pengguna, pakai yang sudah ada jika namanya sama
    private function siapkanLokasi(array $data): array
    {
        if ($data['kecamatan_id'] === 'lainnya') {
            $provinsi = Provinsi::firstOrCreate(['nama' => Str::squish($data['provinsi_baru'])]);
            $kota = $provinsi->kota()->firstOrCreate(['nama' => Str::squish($data['kota_baru'])]);
            $data['kecamatan_id'] = $kota->kecamatan()->firstOrCreate(['nama' => Str::squish($data['kecamatan_baru'])])->id;
        }

        unset($data['provinsi_baru'], $data['kota_baru'], $data['kecamatan_baru']);

        return $data;
    }

    // Ganti file foto tanpa mengubah urutannya
    private function gantiFotoLama(Request $request, Properti $properti, Collection $daftarPathLama): void
    {
        foreach ($request->file('ganti_foto', []) as $idFoto => $fileFoto) {
            $foto = $properti->foto()->find($idFoto);

            if ($foto) {
                $daftarPathLama->push($foto->path);
                $foto->update(['path' => $fileFoto->store("properti/{$properti->id}", 'public')]);
            }
        }
    }

    private function simpanFotoBaru(Request $request, Properti $properti): void
    {
        $urutanTerakhir = (int) $properti->foto()->max('urutan');

        foreach ($request->file('foto', []) as $fileFoto) {
            $properti->foto()->create([
                'path' => $fileFoto->store("properti/{$properti->id}", 'public'),
                'urutan' => ++$urutanTerakhir,
            ]);
        }
    }
}
