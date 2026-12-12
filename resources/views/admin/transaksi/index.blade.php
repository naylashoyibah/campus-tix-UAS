@section('hide_page_header', true)
@extends('layout.admin')

@section('title', 'Data Transaksi - Admin CAMPUS TIX')

@section('content')
    @php
        $listTransaksi = $transactions ?? ($transaksis ?? collect());
        $isPaginated = method_exists($listTransaksi, 'firstItem') && !is_null($listTransaksi->firstItem());
    @endphp

    <div class="container-fluid py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h1 class="h4 fw-bold mb-1">Data Transaksi</h1>
                <p class="text-muted small mb-0">Daftar seluruh transaksi pemesanan tiket dan verifikasi pembayaran pada platform CAMPUS TIX.</p>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">No</th>
                                <th>Kode / ID</th>
                                <th>Pengguna</th>
                                <th>Event</th>
                                <th>Jumlah Tiket</th>
                                <th>Total Bayar</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th class="text-center pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($listTransaksi as $item)
                                @php
                                    $jumlahTiket = $item->jumlah_tiket ?? ($item->jumlah ?? ($item->qty ?? 1));
                                    $totalBayar = $item->total_harga ?? ($item->total_bayar ?? 0);
                                    $tanggalTrx = $item->created_at ?? $item->tanggal_transaksi;
                                    $kodeTrx = $item->kode_transaksi ?? $item->id;
                                    $statusRaw = strtolower((string) ($item->status ?? 'menunggu pembayaran'));

                                    $isSukses = in_array($statusRaw, ['berhasil', 'lunas', 'paid', 'success']);
                                    $isGagal = in_array($statusRaw, ['ditolak', 'gagal', 'batal', 'cancelled', 'failed']);
                                    $nomorUrut = $isPaginated ? $listTransaksi->firstItem() + $loop->index : $loop->iteration;
                                @endphp
                                <tr>
                                    <td class="ps-4">{{ $nomorUrut }}</td>
                                    <td class="fw-semibold">#{{ $kodeTrx }}</td>
                                    <td>{{ $item->user?->name ?? '-' }}</td>
                                    <td>{{ $item->event?->judul ?? '-' }}</td>
                                    <td>{{ $jumlahTiket }} Tiket</td>
                                    <td class="fw-semibold">
                                        {{ (int) $totalBayar === 0 ? 'Gratis' : 'Rp ' . number_format((float) $totalBayar, 0, ',', '.') }}
                                    </td>
                                    <td>
                                        @if ($isSukses)
                                            <span class="badge bg-success-subtle text-success">
                                                {{ ucfirst($item->status ?? 'Berhasil') }}
                                            </span>
                                        @elseif ($isGagal)
                                            <span class="badge bg-danger-subtle text-danger">
                                                {{ ucfirst($item->status ?? 'Ditolak') }}
                                            </span>
                                        @else
                                            <span class="badge bg-warning-subtle text-warning-emphasis">
                                                {{ ucfirst($item->status ?? 'Menunggu Pembayaran') }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-muted small">
                                        @if (!empty($tanggalTrx))
                                            {{ \Carbon\Carbon::parse($tanggalTrx)->timezone(config('app.timezone', 'Asia/Jakarta'))->locale('id')->translatedFormat('d M Y H:i') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="text-center pe-4">
                                        @if (! $isSukses && ! $isGagal)
                                            <div class="d-flex justify-content-center gap-1">
                                                <form action="{{ route('admin.transactions.confirm', $item->id) }}" method="POST"
                                                      onsubmit="return confirm('Konfirmasi bahwa transfer DANA untuk #{{ $kodeTrx }} sudah diterima?')">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-sm btn-success">
                                                        <i class="bi bi-check-lg"></i> Konfirmasi
                                                    </button>
                                                </form>

                                                <form action="{{ route('admin.transactions.reject', $item->id) }}" method="POST"
                                                      onsubmit="return confirm('Tolak transaksi #{{ $kodeTrx }}? Kuota tiket akan dikembalikan.')">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        <i class="bi bi-x-lg"></i> Tolak
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-5 text-muted">
                                        Belum ada data transaksi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection