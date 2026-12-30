<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Kota;
use App\Models\Properti;
use Illuminate\Http\Request;

class PropertiController extends Controller
{
    private const JUMLAH_PROPERTI_PER_HALAMAN = 10;

    public function index(Request $request)
    {
        $filterPencarian = $request->validate(Properti::ATURAN_PENCARIAN);
        $daftarProperti = Properti::ambilHasilPencarian($filterPencarian, self::JUMLAH_PROPERTI_PER_HALAMAN);

        return view('properti.index', [
            'daftarKategori' => Kategori::ambilDenganJumlahProperti(),
            'daftarKota' => Kota::ambilYangMemilikiProperti(),
            'daftarProperti' => $daftarProperti,
            'idPropertiFavorit' => $request->user()?->ambilIdPropertiFavorit() ?? [],
        ]);
    }
}
