<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Kota;
use App\Models\Properti;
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
