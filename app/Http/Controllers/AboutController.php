<?php

namespace App\Http\Controllers;

use App\Models\Kategori;

class AboutController extends Controller
{
    public function index()
    {
        return view('about.tentang-kami', [
            'daftarKategori' => Kategori::ambilDenganJumlahProperti(),
        ]);
    }
}
