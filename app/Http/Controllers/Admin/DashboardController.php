<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\KategoriEvent;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEvent      = Event::count();
        $totalKategori   = KategoriEvent::count();
        $totalPendapatan = Transaksi::whereRaw('LOWER(status) = ?', ['berhasil'])->sum('total_harga');
        $events          = Event::with('kategori')->latest()->get();

        return view('admin.dashboard', compact(
            'totalEvent',
            'totalKategori',
            'totalPendapatan',
            'events'
        ));
    }
}