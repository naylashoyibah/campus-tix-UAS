<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // UserSeeder tidak bergantung pada tabel lain, kategori_event harus ada sebelum event
        $this->call([
            UserSeeder::class,
            KategoriEventSeeder::class,
            EventSeeder::class,
        ]);
    }
}

