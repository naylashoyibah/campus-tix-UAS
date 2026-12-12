<?php

namespace Database\Factories;

use App\Models\KategoriEvent;
use Illuminate\Database\Eloquent\Factories\Factory;

class EventFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kategori_event_id' => KategoriEvent::inRandomOrder()->value('id'),
            'judul'             => fake()->randomElement(['Seminar Nasional', 'Workshop', 'Festival', 'Campus Talk', 'Kompetisi']) . ' ' . fake()->words(2, true),
            'penyelenggara'     => fake()->randomElement(['BEM Fakultas', 'HIMA Informatika', 'UKM Musik', 'UKM Kewirausahaan', 'Senat Mahasiswa']),
            'lokasi'            => fake()->randomElement(['Auditorium Utama', 'Aula Gedung A', 'Lapangan Kampus', 'Lab Komputer 1', 'Ruang Seminar B']),
            'tanggal_event'     => fake()->dateTimeBetween('now', '+3 months')->format('Y-m-d'),
            'harga_tiket'       => fake()->randomElement([0, 15000, 25000, 50000, 75000]),
            'kuota'             => fake()->numberBetween(0, 100),
            'poster'            => null,
        ];
    }
}