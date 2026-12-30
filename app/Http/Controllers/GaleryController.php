<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Properti;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GaleryController extends Controller
{
    private const JUMLAH_FOTO_PER_HALAMAN = 10;

    public function index(Request $request)
    {
        $urutanAktif = $request->validate([
            'urutkan' => ['nullable', Rule::in(array_keys(Properti::PILIHAN_URUTAN))],
        ])['urutkan'] ?? 'terbaru';
        [, $kolomUrutan, $arahUrutan] = Properti::PILIHAN_URUTAN[$urutanAktif];

        return view('galery.index', [
            // Semua kategori dicampur, hanya properti yang sudah punya foto
            'daftarProperti' => Properti::tampil()
                ->whereHas('foto')
                ->with('foto')
                ->orderBy($kolomUrutan, $arahUrutan)
                ->orderBy('id', $arahUrutan)
                ->paginate(self::JUMLAH_FOTO_PER_HALAMAN)
                ->withQueryString(),
            'urutanAktif' => $urutanAktif,
            'idPropertiFavorit' => $request->user()?->ambilIdPropertiFavorit() ?? [],
            'daftarKategori' => Kategori::ambilDenganJumlahProperti(),
        ]);
    }
}
