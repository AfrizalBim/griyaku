<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Properti;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FavoritController extends Controller
{
    private const JUMLAH_FAVORIT_PER_HALAMAN = 15;

    public function tampilkanDaftarFavorit(Request $request)
    {
        // Hanya iklan yang masih tampil, yang terakhir disimpan muncul paling atas
        $daftarProperti = $request->user()->favorit()
            ->tampil()
            ->with(Properti::RELASI_KARTU)
            ->orderByPivot('created_at', 'desc')
            ->orderByDesc('properti.id')
            ->paginate(self::JUMLAH_FAVORIT_PER_HALAMAN);

        // Halaman terakhir bisa kosong setelah favorit dihapus
        if ($daftarProperti->currentPage() > $daftarProperti->lastPage()) {
            return redirect()->route('favorit.index', ['page' => $daftarProperti->lastPage()]);
        }

        return view('favorit.index', [
            'daftarProperti' => $daftarProperti,
            'daftarKategori' => Kategori::ambilDenganJumlahProperti(),
            'idPropertiFavorit' => $daftarProperti->pluck('id')->all(),
        ]);
    }

    public function ubahStatusFavorit(Request $request, Properti $properti): RedirectResponse
    {
        $daftarFavorit = $request->user()->favorit();

        // Hapus boleh kapan saja, tambah hanya untuk iklan yang sedang tampil
        if ($daftarFavorit->detach($properti->id) === 0) {
            abort_unless(Properti::tampil()->whereKey($properti->id)->exists(), 404);
            $daftarFavorit->attach($properti->id);
        }

        return back();
    }
}
