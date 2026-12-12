@extends('layout.user')

@section('title', 'Riwayat Transaksi - CAMPUS TIX')

@section('content')
    @php
        $listTransaksi = $transaksis ?? ($transactions ?? collect());
        $namaUser = auth()->user()?->name ?? 'pengguna';
    @endphp

    <style>
        .trx-page-section {
            padding: 120px 0 72px;
        }

        .trx-title {
            font-size: 1.75rem;
            font-weight: 800;
            letter-spacing: 0.02em;
            color: #1e1b4b;
            margin: 0 0 4px;
        }

        .trx-subtitle {
            color: #64748b;
            font-size: 0.92rem;
            margin: 0;
        }

        .btn-pesan-lagi {
            background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%);
            color: #ffffff !important;
            border: none;
            border-radius: 999px;
            padding: 10px 22px;
            font-size: 0.85rem;
            font-weight: 700;
            letter-spacing: 0.03em;
            text-decoration: none;
            box-shadow: 0 8px 20px rgba(109, 40, 217, 0.25);
        }

        .btn-pesan-lagi:hover {
            filter: brightness(1.06);
            color: #ffffff !important;
        }

        .trx-card {
            position: relative;
            background: #ffffff;
            border: 1px solid rgba(109, 40, 217, 0.12);
            border-radius: 16px;
            padding: 22px 24px;
            box-shadow: 0 10px 26px rgba(30, 27, 75, 0.06);
            overflow: hidden;
            height: 100%;
        }

        .trx-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            bottom: 0;
            width: 5px;
            background: linear-gradient(180deg, #7c3aed 0%, #5b21b6 100%);
        }

        .trx-id-badge {
            background: #f1f5f9;
            color: #475569;
            font-size: 0.78rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 8px;
        }

        .trx-status-badge {
            background: #dcfce7;
            color: #15803d;
            font-size: 0.78rem;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 999px;
        }

        .trx-event-title {
            font-size: 1.08rem;
            font-weight: 700;
            color: #0f172a;
            margin: 14px 0 6px;
        }

        .trx-date {
            font-size: 0.82rem;
            color: #64748b;
            margin-bottom: 16px;
            padding-bottom: 14px;
            border-bottom: 1px solid #f1f5f9;
        }

        .trx-meta-label {
            font-size: 0.78rem;
            color: #64748b;
            margin-bottom: 2px;
        }

        .trx-qty-value {
            font-size: 0.98rem;
            font-weight: 700;
            color: #0f172a;
        }

        .trx-price-value {
            font-size: 0.98rem;
            font-weight: 700;
            color: #6d28d9;
        }

        .trx-payment-box {
            margin-top: 16px;
            padding: 14px 16px;
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-radius: 12px;
            font-size: 0.83rem;
            color: #78350f;
        }

        .trx-payment-title {
            font-weight: 700;
            color: #92400e;
            margin-bottom: 6px;
        }

        .trx-payment-detail {
            background: #ffffff;
            border: 1px dashed #f59e0b;
            border-radius: 8px;
            padding: 10px 12px;
            margin: 8px 0;
            color: #1e293b;
            line-height: 1.6;
        }

        .trx-dana-number {
            font-weight: 800;
            color: #6d28d9;
            font-size: 0.92rem;
        }
    </style>

    <section class="trx-page-section">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h1 class="trx-title">RIWAYAT TRANSAKSI SAYA</h1>
                    <p class="trx-subtitle">Daftar pemesanan tiket event kampus atas akun {{ $namaUser }}.</p>
                </div>
                <a href="{{ route('user.events.index') }}" class="btn-pesan-lagi">
                    + PESAN TIKET LAGI
                </a>
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert" style="background: #dcfce7; color: #166534; border-color: #bbf7d0;">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="row g-4">
                @forelse ($listTransaksi as $item)
                    @php
                        $jumlahTiket = $item->jumlah_tiket ?? ($item->jumlah ?? ($item->qty ?? 1));
                        $totalBayar = $item->total_harga ?? ($item->total_bayar ?? 0);
                        $tanggalTrx = $item->created_at ?? $item->tanggal_transaksi;
                        $kodeTrx = $item->kode_transaksi ?? $item->id;
                        $statusRaw = strtolower((string) ($item->status ?? 'menunggu pembayaran'));

                        $isSukses = in_array($statusRaw, ['berhasil', 'lunas', 'paid', 'success']);
                        $isGagal = in_array($statusRaw, ['ditolak', 'gagal', 'batal', 'cancelled', 'failed']);
                    @endphp

                    <div class="col-md-6">
                        <div class="trx-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="trx-id-badge">#{{ $kodeTrx }}</span>
                                <span
                                    class="trx-status-badge"
                                    @if ($isGagal)
                                        style="background: #fee2e2; color: #b91c1c;"
                                    @elseif (! $isSukses)
                                        style="background: #fef3c7; color: #b45309;"
                                    @endif
                                >
                                    {{ ucfirst($item->status ?? 'Menunggu Pembayaran') }}
                                </span>
                            </div>

                            <h2 class="trx-event-title">{{ $item->event?->judul ?? '-' }}</h2>

                            <div class="trx-date">
                                @if (!empty($tanggalTrx))
                                    {{ \Carbon\Carbon::parse($tanggalTrx)->timezone(config('app.timezone', 'Asia/Jakarta'))->locale('id')->translatedFormat('d M Y • H:i') }} WIB
                                @else
                                    -
                                @endif
                            </div>

                            <div class="d-flex justify-content-between align-items-end">
                                <div>
                                    <div class="trx-meta-label">Jumlah Tiket</div>
                                    <div class="trx-qty-value">{{ $jumlahTiket }} Tiket</div>
                                </div>
                                <div class="text-end">
                                    <div class="trx-meta-label">Total Bayar</div>
                                    <div class="trx-price-value">
                                        {{ (int) $totalBayar === 0 ? 'Gratis' : 'Rp ' . number_format((float) $totalBayar, 0, ',', '.') }}
                                    </div>
                                </div>
                            </div>

                            @if (! $isSukses && ! $isGagal)
                                <div class="trx-payment-box">
                                    <div class="trx-payment-title">Instruksi Pembayaran Transfer DANA</div>
                                    <div>Silakan transfer sesuai total bayar ke akun DANA berikut:</div>
                                    <div class="trx-payment-detail">
                                        <div><strong>Metode:</strong> DANA</div>
                                        <div><strong>Nomor DANA:</strong> <span class="trx-dana-number">083865282487</span></div>
                                        <div><strong>Atas Nama:</strong> Nayla Shoyibah</div>
                                        <div><strong>Catatan Transfer:</strong> <code>#{{ $kodeTrx }} - {{ $namaUser }}</code></div>
                                    </div>
                                    <div style="font-size: 0.78rem; color: #92400e;">
                                        Status akan berubah menjadi <strong>Berhasil</strong> setelah Admin memverifikasi pembayaran masuk.
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="trx-card text-center py-5">
                            <p class="trx-subtitle mb-3">Belum ada riwayat transaksi tiket.</p>
                            <a href="{{ route('user.events.index') }}" class="btn-pesan-lagi">
                                + PESAN TIKET SEKARANG
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection