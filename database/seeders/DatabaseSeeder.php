<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            KategoriSeeder::class,
            WilayahSeeder::class,
            UserSeeder::class,
            PropertiSeeder::class,
        ]);
    }
}