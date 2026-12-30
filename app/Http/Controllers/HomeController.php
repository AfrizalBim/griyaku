<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Kota;
use App\Models\Properti;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class HomeController extends Controller
{
    private const JUMLAH_PROPERTI_TERBARU = 5;

    private const JUMLAH_HASIL_PER_HALAMAN = 10;

    public function index(Request $request)
    {
        $filterPencarian = array_filter($request->validate(Properti::ATURAN_PENCARIAN));
        $daftarKategori = Kategori::ambilDenganJumlahProperti();

        return view('home', [
            'daftarKategori' => $daftarKategori,
            'daftarKota' => Kota::ambilYangMemilikiProperti(),
            'daftarPropertiTerbaru' => $this->ambilCampuranPropertiTerbaru($daftarKategori),
            'hasilPencarian' => $filterPencarian
                ? Properti::ambilHasilPencarian($filterPencarian, self::JUMLAH_HASIL_PER_HALAMAN)->fragment('properti')
                : null,
            'idPropertiFavorit' => $request->user()?->ambilIdPropertiFavorit() ?? [],
        ]);
    }

    /**
     * Ambil properti terbaru secara bergiliran dari tiap kategori,
     * agar satu kategori tidak memenuhi seluruh daftar.
     */
    private function ambilCampuranPropertiTerbaru(Collection $daftarKategori): Collection
    {
        return $daftarKategori
            ->flatMap(fn (Kategori $kategori) => Properti::tampil()
                ->where('kategori_id', $kategori->id)
                ->with(Properti::RELASI_KARTU)
                ->latest()
                ->latest('id')
                ->take(self::JUMLAH_PROPERTI_TERBARU)
                ->get()
                ->map(fn (Properti $properti, int $giliran) => compact('giliran', 'properti')))
            ->sortBy([
                ['giliran', 'asc'],
                fn (array $a, array $b) => $b['properti']->created_at <=> $a['properti']->created_at,
            ])
            ->take(self::JUMLAH_PROPERTI_TERBARU)
            ->pluck('properti');
    }
}
