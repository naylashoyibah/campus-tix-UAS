<?php

namespace Database\Seeders;

use App\Models\KategoriEvent;
use Illuminate\Database\Seeder;

class KategoriEventSeeder extends Seeder
{
    public function run(): void
    {
        $daftarKategori = ['Seminar', 'Workshop', 'Konser Musik', 'Lomba', 'Talkshow'];

        foreach ($daftarKategori as $nama) {
            KategoriEvent::create(['nama_kategori' => $nama]);
        }
    }
}