<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Database\Seeder;

class TransaksiSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('role', 'user')->first();
        $events = Event::where('kuota', '>', 0)->take(2)->get();

        if (! $user || $events->isEmpty()) {
            return;
        }

        foreach ($events as $event) {
            $jumlah = 1;
            Transaksi::create([
                'user_id'     => $user->id,
                'event_id'    => $event->id,
                'jumlah'      => $jumlah,
                'total_harga' => $event->harga_tiket * $jumlah,
                'status'      => 'berhasil',
            ]);

            $event->decrement('kuota', $jumlah);
        }
    }
}