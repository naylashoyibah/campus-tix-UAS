@extends('layout.admin')

@section('title', 'Dashboard')

@section('subtitle', 'Pantau dan kelola seluruh aktivitas event kampus melalui satu halaman.')

@section('content')

    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">

        {{-- TOTAL EVENT --}}
        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">

                    <div>
                        <div class="stat-label">TOTAL EVENT</div>
                        <div class="stat-number">{{ $totalEvent }}</div>
                        <div class="stat-label">
                            Seluruh acara terdaftar
                        </div>
                    </div>

                    <div class="stat-icon"
                         style="background: #F0ECFF; color: #7555D9;">
                        <i class="bi bi-calendar-event"></i>
                    </div>

                </div>
            </div>
        </div>

        {{-- TOTAL KATEGORI --}}
        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">

                    <div>
                        <div class="stat-label">TOTAL KATEGORI</div>
                        <div class="stat-number">{{ $totalKategori }}</div>
                        <div class="stat-label">
                            Kategori event tersedia
                        </div>
                    </div>

                    <div class="stat-icon"
                         style="background: #E8F7F0; color: #16865B;">
                        <i class="bi bi-tags"></i>
                    </div>

                </div>
            </div>
        </div>

        {{-- TOTAL PENDAPATAN --}}
        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">

                    <div>
                        <div class="stat-label">TOTAL PENDAPATAN</div>
                        <div class="stat-number">
                            Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                        </div>
                        <div class="stat-label">
                            Akumulasi penjualan tiket
                        </div>
                    </div>

                    <div class="stat-icon"
                         style="background: #FFF4E5; color: #D97706;">
                        <i class="bi bi-wallet2"></i>
                    </div>

                </div>
            </div>
        </div>

    </div>


    {{-- DAFTAR EVENT --}}
    <div class="content-card">

        <div class="content-card-header d-flex justify-content-between align-items-center">

            <div>
                <h5 class="content-card-title">
                    Daftar Event
                </h5>

                <small class="text-muted" style="font-size: 11px;">
                    Informasi event yang tersimpan dalam sistem
                </small>
            </div>

            <a href="{{ route('admin.events.index') }}"
               class="btn btn-sm text-white"
               style="background: #7555D9; border-radius: 7px; font-size: 11px;">

                <i class="bi bi-arrow-right me-1"></i>
                Lihat Semua

            </a>

        </div>

        <div class="table-responsive">

            <table class="table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Event</th>
                        <th>Kategori</th>
                        <th>Penyelenggara</th>
                        <th>Lokasi</th>
                        <th>Tanggal</th>
                        <th>Harga Tiket</th>
                        <th>Kuota</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($events as $event)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td class="fw-semibold text-dark">
                                {{ $event->judul }}
                            </td>

                            <td>
                                <span class="badge-category">
                                    {{ $event->kategori->nama_kategori ?? '-' }}
                                </span>
                            </td>

                            <td>{{ $event->penyelenggara }}</td>

                            <td>{{ $event->lokasi }}</td>

                            <td>
                                {{ $event->tanggal_event
                                    ? \Carbon\Carbon::parse($event->tanggal_event)->format('d M Y')
                                    : '-' }}
                            </td>

                            <td class="fw-semibold">
                                @if ($event->harga_tiket == 0)
                                    <span class="text-success">Gratis</span>
                                @else
                                    Rp {{ number_format($event->harga_tiket, 0, ',', '.') }}
                                @endif
                            </td>

                            <td>{{ $event->kuota }}</td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center py-5">

                                <i class="bi bi-calendar-x fs-2 text-muted"></i>

                                <p class="mt-2 mb-0 fw-semibold">
                                    Belum ada event
                                </p>

                                <small class="text-muted">
                                    Silakan tambahkan event baru melalui menu Data Event.
                                </small>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

@endsection