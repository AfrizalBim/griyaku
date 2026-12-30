<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['Rumah', 'Apartemen', 'Ruko', 'Tanah'] as $nama) {
            Kategori::firstOrCreate(['nama' => $nama]);
        }
    }
}