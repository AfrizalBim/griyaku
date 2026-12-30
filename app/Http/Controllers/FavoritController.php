<?php

namespace App\Http\Controllers;

use App\Models\Properti;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FavoritController extends Controller
{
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
