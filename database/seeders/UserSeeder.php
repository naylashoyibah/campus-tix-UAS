<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Campus Tix',
            'email' => 'admin@campustix.test',
            'password' => 'password',
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Admin Nayla',
            'email' => 'adminayla@campustix.Ceo',
            'password' => '123456', // otomatis ter-hash jika cast 'password' => 'hashed' aktif di Model User
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Mahasiswa User',
            'email' => 'user@campustix.test',
            'password' => 'password',
            'role' => 'user',
        ]);
    }
}