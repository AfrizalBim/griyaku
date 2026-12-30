<?php

namespace App\Http\Controllers;

use App\Models\JadwalSurvei;
use App\Models\Kategori;
use App\Models\Kota;
use App\Models\Properti;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;

class PropertiController extends Controller
{
    private const JUMLAH_PROPERTI_PER_HALAMAN = 15;

    private const JUMLAH_PROPERTI_PER_BARIS = 5;

    public function index(Request $request)
    {
        $filterPencarian = array_filter($request->validate(Properti::ATURAN_PENCARIAN));
        $urutanAktif = $request->validate([
            'urutkan' => ['nullable', Rule::in(array_keys(Properti::PILIHAN_URUTAN))],
        ])['urutkan'] ?? 'terbaru';
        $daftarKategori = Kategori::ambilDenganJumlahProperti();

        return view('properti.index', [
            'daftarKategori' => $daftarKategori,
            'kategoriTerpilih' => $daftarKategori->firstWhere('id', $filterPencarian['kategori'] ?? null),
            'urutanAktif' => $urutanAktif,
            'daftarKota' => Kota::ambilYangMemilikiProperti(),
            // Tanpa filter: baris per kategori. Dengan filter: daftar berhalaman.
            'daftarProperti' => $filterPencarian
                ? Properti::ambilHasilPencarian($filterPencarian, self::JUMLAH_PROPERTI_PER_HALAMAN, $urutanAktif)
                : null,
            'daftarBarisKategori' => $filterPencarian
                ? collect()
                : $this->ambilBarisPerKategori($daftarKategori),
            'idPropertiFavorit' => $request->user()?->ambilIdPropertiFavorit() ?? [],
        ]);
    }

    public function tampilkanDetail(Request $request, Properti $properti)
    {
        // Iklan yang belum aktif atau sudah terjual tidak boleh dibuka
        abort_unless(Properti::tampil()->whereKey($properti->id)->exists(), 404);

        return view('properti.detail', [
            'properti' => $properti->load(Properti::RELASI_KARTU),
            'jadwalSurveiAktif' => $request->user()
                ? JadwalSurvei::ambilJadwalAktif($request->user()->id, $properti->id)
                : null,
            'daftarKategori' => Kategori::ambilDenganJumlahProperti(),
        ]);
    }

    public function tanyaPenjual(Properti $properti): RedirectResponse
    {
        abort_unless(Properti::tampil()->whereKey($properti->id)->exists(), 404);

        // Kembali ke halaman detail, konfirmasi ditampilkan sebelum membuka WhatsApp
        return redirect()->route('properti.detail', $properti)->with('bukaModalWa', true);
    }

    private function ambilBarisPerKategori(Collection $daftarKategori): Collection
    {
        return $daftarKategori
            ->where('jumlah_properti', '>', 0)
            ->map(fn (Kategori $kategori) => [
                'kategori' => $kategori,
                'daftarProperti' => $kategori->ambilPropertiTerbaru(self::JUMLAH_PROPERTI_PER_BARIS),
            ]);
    }
}
