<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $akun = [
            ['Admin', 'admin@griyaku.test', 'admin'],
            ['Pak Dodi', 'dodi@griyaku.test', 'user'],
            ['Pak Budi', 'budi@griyaku.test', 'user'],
        ];

        foreach ($akun as [$nama, $email, $role]) {
            $user = User::firstOrNew(['email' => $email]);
            $user->fill(['nama' => $nama, 'no_telp' => '0810000000', 'password' => 'password']);
            $user->role = $role;
            $user->save();
        }
    }
}