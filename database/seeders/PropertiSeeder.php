<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Kecamatan;
use App\Models\User;
use Illuminate\Database\Seeder;

class PropertiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $penjual = User::where('email', 'dodi@griyaku.test')->firstOrFail();

        foreach (Kategori::all() as $kategori) {
            for ($i = 1; $i <= 3; $i++) {
                $properti = $penjual->properti()->firstOrNew([
                    'judul' => "Contoh {$kategori->nama} {$i}",
                ]);

                $properti->fill([
                    'kategori_id'  => $kategori->id,
                    'kecamatan_id' => Kecamatan::inRandomOrder()->value('id'),
                    'deskripsi'    => 'Data contoh untuk pengujian.',
                    'alamat'       => "Jalan Contoh No. {$i}",
                    'harga'        => rand(3, 30) * 100_000_000,
                    'luas_tanah'   => rand(60, 300),
                ]);
                $properti->status_verifikasi = 'aktif';
                $properti->save();
            }
        }
    }
}