<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Transaksi;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with(['event', 'user'])
            ->latest()
            ->get();

        return view('admin.transaksi.index', compact('transaksis'));
    }

    public function confirm(Transaksi $transaksi)
    {
        if (strtolower((string) $transaksi->status) !== 'menunggu pembayaran') {
            return redirect()->route('admin.transactions.index');
        }

        $transaksi->update([
            'status' => 'Berhasil',
        ]);

        return redirect()
            ->route('admin.transactions.index')
            ->with('success', 'Pembayaran transaksi #' . ($transaksi->kode_transaksi ?? $transaksi->id) . ' berhasil dikonfirmasi.');
    }

    public function reject(Transaksi $transaksi)
    {
        if (strtolower((string) $transaksi->status) !== 'menunggu pembayaran') {
            return redirect()->route('admin.transactions.index');
        }

        DB::transaction(function () use ($transaksi) {
            $lockedEvent = Event::whereKey($transaksi->event_id)->lockForUpdate()->first();

            if ($lockedEvent) {
                $lockedEvent->increment('kuota', $transaksi->jumlah);
            }

            $transaksi->update([
                'status' => 'Ditolak',
            ]);
        });

        return redirect()
            ->route('admin.transactions.index')
            ->with('success', 'Transaksi #' . ($transaksi->kode_transaksi ?? $transaksi->id) . ' ditolak dan kuota tiket telah dikembalikan.');
    }
}