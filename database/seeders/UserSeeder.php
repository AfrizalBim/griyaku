<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        $admin = User::firstOrNew(['email' => 'admin@griyaku.test']);
        $admin->nama = 'Admin';
        $admin->no_telp = '0812000001';
        $admin->password = 'adminpassword67';
        $admin->role = 'admin';
        $admin->save();

        // User 1
        $user1 = User::firstOrNew(['email' => 'dodimul17@gmail.com']);
        $user1->nama = 'Dodi Mulyadi';
        $user1->no_telp = '087843168003';
        $user1->password = 'passworddodi';
        $user1->role = 'user';
        $user1->save();

        // User 2
        $user2 = User::firstOrNew(['email' => 'budisan17@gmail.com']);
        $user2->nama = 'Budi Santoso';
        $user2->no_telp = '081662032583';
        $user2->password = 'passwordbudi';
        $user2->role = 'user';
        $user2->save();
    }
}
