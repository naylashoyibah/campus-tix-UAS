<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with(['event', 'user'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('user.transaksi.index', compact('transaksis'));
    }

    public function create(Event $event)
    {
        return view('user.transaksi.create', compact('event'));
    }

    public function store(Request $request, Event $event)
    {
        $validated = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1'],
        ], [
            'jumlah.required' => 'Jumlah tiket wajib diisi.',
            'jumlah.integer'  => 'Jumlah tiket harus berupa angka bulat.',
            'jumlah.min'      => 'Jumlah tiket minimal 1.',
        ]);

        $statusPesan = 'Berhasil';

        DB::transaction(function () use ($validated, $event, &$statusPesan) {
            $lockedEvent = Event::whereKey($event->id)->lockForUpdate()->firstOrFail();

            if ($lockedEvent->kuota < $validated['jumlah']) {
                abort(422, 'Kuota tiket tidak mencukupi.');
            }

            $totalHarga  = $lockedEvent->harga_tiket * $validated['jumlah'];
            $statusPesan = (int) $totalHarga === 0 ? 'Berhasil' : 'Menunggu Pembayaran';

            Transaksi::create([
                'user_id'     => Auth::id(),
                'event_id'    => $lockedEvent->id,
                'jumlah'      => $validated['jumlah'],
                'total_harga' => $totalHarga,
                'status'      => $statusPesan,
            ]);

            $lockedEvent->decrement('kuota', $validated['jumlah']);
        });

        $pesanSukses = $statusPesan === 'Berhasil'
            ? 'Tiket gratis berhasil dipesan dan langsung terkonfirmasi.'
            : 'Pesanan berhasil dibuat! Silakan lakukan transfer ke DANA 083865282487 a.n. Nayla Shoyibah untuk dikonfirmasi Admin.';

        return redirect()
            ->route('user.transaksi.index')
            ->with('success', $pesanSukses);
    }
}