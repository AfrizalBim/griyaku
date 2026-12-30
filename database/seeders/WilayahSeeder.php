<?php

namespace Database\Seeders;

use App\Models\Provinsi;
use Illuminate\Database\Seeder;

class WilayahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            'Jawa Timur' => [
                'Kota Surabaya' => ['Gubeng', 'Rungkut', 'Wonokromo'],
                'Kota Malang'   => ['Klojen', 'Lowokwaru'],
            ],
            'Jawa Barat' => [
                'Kota Bandung' => ['Coblong', 'Lengkong'],
            ],
        ];

        foreach ($data as $namaProvinsi => $daftarKota) {
            $provinsi = Provinsi::firstOrCreate(['nama' => $namaProvinsi]);

            foreach ($daftarKota as $namaKota => $daftarKecamatan) {
                $kota = $provinsi->kota()->firstOrCreate(['nama' => $namaKota]);

                foreach ($daftarKecamatan as $namaKecamatan) {
                    $kota->kecamatan()->firstOrCreate(['nama' => $namaKecamatan]);
                }
            }
        }
    }
}