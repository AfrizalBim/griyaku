<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // Data dummy. Nanti ganti dengan query Eloquent.
        $categories = [
            ['name' => 'Rumah', 'image' => 'rumah', 'total' => 100],
            ['name' => 'Apartemen', 'image' => 'apartemen', 'total' => 100],
            ['name' => 'Ruko', 'image' => 'ruko', 'total' => 100],
            ['name' => 'Tanah', 'image' => 'tanah', 'total' => 100],
        ];

        $all = collect([
            ['title' => 'Rumah Asri Dua Lantai', 'category' => 'Rumah', 'city' => 'Kota Kediri', 'district' => 'Mojoroto', 'area' => 700, 'price' => 'Rp 450 Juta', 'agent' => 'Pak Dodi', 'photos' => ['rumah', 'interior', 'tanah', 'ruko']],
            ['title' => 'Apartemen Dekat Kampus', 'category' => 'Apartemen', 'city' => 'Kota Malang', 'district' => 'Lowokwaru', 'area' => 45, 'price' => 'Rp 380 Juta', 'agent' => 'Bu Sari', 'photos' => ['apartemen', 'interior', 'rumah']],
            ['title' => 'Ruko Strategis Pusat Kota', 'category' => 'Ruko', 'city' => 'Kota Surabaya', 'district' => 'Wonokromo', 'area' => 120, 'price' => 'Rp 950 Juta', 'agent' => 'Pak Andi', 'photos' => ['ruko', 'interior']],
        ]);

        $properties = $all
            ->when($request->filled('kategori'), fn ($c) => $c->where('category', $request->query('kategori')))
            ->when($request->filled('lokasi'), fn ($c) => $c->where('city', $request->query('lokasi')))
            ->when($request->filled('q'), fn ($c) => $c->filter(
                fn ($p) => str_contains(strtolower($p['title']), strtolower((string) $request->query('q')))
            ));

        $cities = $all->pluck('city');

        return view('home', compact('categories', 'properties', 'cities'));
    }
}
