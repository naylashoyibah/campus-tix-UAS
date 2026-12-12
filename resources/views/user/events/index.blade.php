@extends('layout.user')

@section('title', 'Daftar Event - CAMPUS TIX')

@section('content')
    <style>
        /* HALAMAN DAFTAR EVENT */
        .events-page-section {
            padding: 40px 0 84px;
            background: transparent;
            color: #1e1b4b;
        }

        /* HEADER */
        .events-page-header {
            background: #ffffff;
            border: 1px solid rgba(109, 40, 217, 0.12);
            border-radius: 18px;
            padding: 24px 28px;
            box-shadow: 0 10px 28px rgba(43, 18, 76, 0.06);
        }

        .events-page-title {
            font-size: 1.75rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            color: #1e1b4b;
            margin: 0 0 6px;
        }

        .events-page-subtitle {
            color: #64748b;
            margin: 0;
            font-size: 0.95rem;
        }

        /* PENCARIAN DAN FILTER MENYATU ALA BERANDA */
        .events-filter-shell {
            background: #ffffff;
            border: 1px solid #e9e3f5;
            border-radius: 18px;
            padding: 16px 18px;
            box-shadow: 0 8px 24px rgba(43, 18, 76, 0.06);
        }

        .events-capsule-bar {
            background: #ffffff;
            border: 1px solid #e5e0ed;
            border-radius: 16px;
            padding: 6px 8px;
        }

        @media (min-width: 992px) {
            .events-capsule-bar {
                border-radius: 999px;
                padding: 6px 8px 6px 16px;
            }

            .events-capsule-divider {
                border-left: 1px solid #ece6f6;
            }
        }

        .events-capsule-search {
            position: relative;
            display: flex;
            align-items: center;
        }

        .events-capsule-search i {
            color: #8b7ba8;
            font-size: 1rem;
            margin-right: 10px;
            flex-shrink: 0;
        }

        .events-capsule-search .form-control,
        .events-capsule-bar .form-select {
            height: 42px;
            border: none;
            background: transparent;
            color: #334155;
            font-size: 0.9rem;
            box-shadow: none;
            padding-left: 4px;
        }

        .events-capsule-search .form-control:focus,
        .events-capsule-bar .form-select:focus {
            background: transparent;
            border: none;
            box-shadow: none;
        }

        .events-search-button {
            width: 100%;
            height: 42px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(90deg, #6d28d9 0%, #8b5cf6 100%);
            color: #ffffff;
            font-weight: 600;
            font-size: 0.9rem;
            transition: filter 0.2s ease, transform 0.2s ease;
        }

        @media (min-width: 992px) {
            .events-search-button {
                border-radius: 999px;
            }
        }

        .events-search-button:hover {
            filter: brightness(1.05);
            color: #ffffff;
        }

        .events-reset-button {
            height: 42px;
            border-radius: 12px;
        }

        @media (min-width: 992px) {
            .events-reset-button {
                border-radius: 999px;
            }
        }

        .events-search-info {
            border-top: 1px solid #f1edf6;
            margin-top: 14px;
            padding-top: 12px;
            font-size: 0.83rem;
            color: #64748b;
        }

        .events-search-info strong {
            color: #6d28d9;
        }

        /* KARTU EVENT */
        .event-card {
            background: #ffffff;
            border: 1px solid rgba(109, 40, 217, 0.12) !important;
            border-radius: 18px !important;
            overflow: hidden;
            box-shadow: 0 10px 26px rgba(30, 27, 75, 0.06);
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .event-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 34px rgba(76, 29, 149, 0.13);
            border-color: rgba(124, 58, 237, 0.35) !important;
        }

        .event-poster-wrap {
            position: relative;
            width: 100%;
            aspect-ratio: 4 / 3;
            background: #f1f5f9;
            overflow: hidden;
        }

        .event-poster-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
        }

        .event-category-badge {
            display: inline-block;
            background: #ede9fe;
            color: #5b21b6;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 999px;
            letter-spacing: 0.01em;
        }

        .event-card-title {
            font-size: 1.12rem;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.35;
            margin-bottom: 12px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .event-meta-list {
            font-size: 0.85rem;
            color: #475569;
            margin-bottom: 16px;
        }

        .event-meta-item {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            padding: 5px 0;
            border-bottom: 1px dashed #e2e8f0;
        }

        .event-meta-item:last-child {
            border-bottom: none;
        }

        .event-meta-label {
            color: #64748b;
            font-weight: 500;
            white-space: nowrap;
        }

        .event-meta-value {
            color: #1e293b;
            font-weight: 600;
            text-align: right;
        }

        .event-card-footer {
            margin-top: auto;
            padding-top: 14px;
            border-top: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .event-price {
            font-size: 1.05rem;
            font-weight: 700;
            color: #6d28d9;
            line-height: 1.2;
        }

        .event-quota {
            font-size: 0.78rem;
            color: #64748b;
            margin-top: 2px;
        }

        .btn-pesan-event {
            background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%);
            color: #ffffff !important;
            border: none;
            border-radius: 10px;
            padding: 8px 14px;
            font-size: 0.82rem;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
            box-shadow: 0 4px 12px rgba(109, 40, 217, 0.25);
        }

        .btn-pesan-event:hover {
            filter: brightness(1.06);
            color: #ffffff !important;
        }

        .btn-habis-event {
            background: #e2e8f0;
            color: #64748b !important;
            border: none;
            border-radius: 10px;
            padding: 8px 14px;
            font-size: 0.82rem;
            font-weight: 600;
            white-space: nowrap;
        }

        /* RESPONSIVE */
        @media (max-width: 767px) {
            .events-page-section {
                padding: 28px 0 60px;
            }

            .events-page-header {
                padding: 20px;
            }

            .events-filter-shell {
                padding: 15px;
            }

            .events-page-title {
                font-size: 1.45rem;
            }
        }
    </style>

    @php
        $kataKunci = $search ?? request('q');
        $kategoriTerpilih = $kategoriId ?? request('kategori_id');
        $adaFilter = filled($kataKunci) || filled($kategoriTerpilih);
        $listEvents = $events ?? collect();
        $defaultPoster = asset('assetsUser/img/img-team-1.jpg');
    @endphp

    <section class="events-page-section">
        <div class="container">

            <!-- HEADER DAFTAR EVENT -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="events-page-header">
                        <h1 class="events-page-title">DAFTAR EVENT</h1>
                        <p class="events-page-subtitle">
                            Temukan berbagai acara kampus yang tersedia di CAMPUS TIX.
                        </p>
                    </div>
                </div>
            </div>

            <!-- PENCARIAN DAN FILTER MENYATU -->
            <div class="row mb-4">
                <div class="col-12">

                    <form action="{{ route('user.events.index') }}"
                          method="GET"
                          class="events-filter-shell">

                        <div class="events-capsule-bar">
                            <div class="row g-2 align-items-center">

                                <!-- KOLOM PENCARIAN -->
                                <div class="col-lg-6">
                                    <div class="events-capsule-search">
                                        <i class="bi bi-search"></i>
                                        <input
                                            type="text"
                                            name="q"
                                            value="{{ $kataKunci }}"
                                            class="form-control"
                                            placeholder="Cari event kampus..."
                                            aria-label="Cari event"
                                        >
                                    </div>
                                </div>

                                <!-- FILTER KATEGORI -->
                                <div class="col-lg-3 events-capsule-divider">
                                    <select
                                        name="kategori_id"
                                        class="form-select"
                                        aria-label="Filter kategori"
                                    >
                                        <option value="">Semua Kategori</option>

                                        @foreach($kategoris ?? [] as $kategori)
                                            <option
                                                value="{{ $kategori->id }}"
                                                {{ (string) $kategoriTerpilih === (string) $kategori->id ? 'selected' : '' }}
                                            >
                                                {{ $kategori->nama_kategori ?? ($kategori->nama ?? 'Kategori #' . $kategori->id) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- TOMBOL CARI DAN RESET -->
                                <div class="col-lg-3">
                                    <div class="d-flex gap-2">
                                        <button type="submit" class="events-search-button">
                                            Cari
                                        </button>

                                        @if($adaFilter)
                                            <a
                                                href="{{ route('user.events.index') }}"
                                                class="btn btn-outline-secondary events-reset-button d-flex align-items-center justify-content-center px-3"
                                                title="Reset pencarian"
                                            >
                                                <i class="bi bi-arrow-counterclockwise"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- INFORMASI JUMLAH EVENT -->
                        <div class="events-search-info d-flex justify-content-between flex-wrap gap-2">

                            <span>
                                Menampilkan
                                <strong>{{ $listEvents->count() }}</strong>
                                event

                                @if(filled($kataKunci))
                                    untuk kata kunci
                                    <strong>"{{ $kataKunci }}"</strong>
                                @endif
                            </span>

                            @if($adaFilter)
                                <span>
                                    <i class="bi bi-funnel-fill me-1"></i>
                                    Filter aktif
                                </span>
                            @endif

                        </div>

                    </form>

                </div>
            </div>

            <!-- DAFTAR EVENT -->
            <div class="row g-4">

                @forelse($listEvents as $event)

                    @php
                        $posterUrl = $defaultPoster;

                        if (!empty($event->poster)) {
                            if (\Illuminate\Support\Str::startsWith($event->poster, ['http://', 'https://'])) {
                                $posterUrl = $event->poster;
                            } elseif (\Illuminate\Support\Str::startsWith($event->poster, 'assetsUser/')) {
                                $posterUrl = asset($event->poster);
                            } else {
                                $posterUrl = asset('storage/' . ltrim($event->poster, '/'));
                            }
                        }
                    @endphp

                    <div class="col-md-6 col-lg-4">

                        <div class="card event-card h-100">

                            <!-- POSTER -->
                            <div class="event-poster-wrap">
                                <img
                                    src="{{ $posterUrl }}"
                                    alt="{{ $event->judul }}"
                                    class="event-poster-img"
                                    onerror="this.onerror=null;this.src='{{ $defaultPoster }}';"
                                >
                            </div>

                            <!-- DETAIL EVENT -->
                            <div class="card-body p-4 d-flex flex-column">

                                <div class="mb-2">
                                    <span class="event-category-badge">
                                        {{ $event->kategori?->nama_kategori ?? ($event->kategori?->nama ?? 'Event Kampus') }}
                                    </span>
                                </div>

                                <h3 class="event-card-title">
                                    {{ $event->judul }}
                                </h3>

                                <div class="event-meta-list">

                                    <div class="event-meta-item">
                                        <span class="event-meta-label">Tanggal</span>
                                        <span class="event-meta-value">
                                            {{ !empty($event->tanggal_event) ? \Carbon\Carbon::parse($event->tanggal_event)->translatedFormat('d M Y') : '-' }}
                                        </span>
                                    </div>

                                    <div class="event-meta-item">
                                        <span class="event-meta-label">Lokasi</span>
                                        <span class="event-meta-value">
                                            {{ $event->lokasi ?? '-' }}
                                        </span>
                                    </div>

                                    <div class="event-meta-item">
                                        <span class="event-meta-label">Penyelenggara</span>
                                        <span class="event-meta-value">
                                            {{ $event->penyelenggara ?? '-' }}
                                        </span>
                                    </div>

                                </div>

                                <!-- HARGA DAN KUOTA -->
                                <div class="event-card-footer">

                                    <div>
                                        <div class="event-price">
                                            {{ (int) $event->harga_tiket === 0 ? 'Gratis' : 'Rp ' . number_format($event->harga_tiket, 0, ',', '.') }}
                                        </div>

                                        <div class="event-quota">
                                            {{ $event->kuota > 0 ? 'Tersedia (' . $event->kuota . ')' : 'Habis' }}
                                        </div>
                                    </div>

                                    @if($event->kuota > 0)
                                        <a
                                            href="{{ route('user.transaksi.create', $event) }}"
                                            class="btn-pesan-event"
                                        >
                                            Pesan Tiket
                                        </a>
                                    @else
                                        <button
                                            type="button"
                                            class="btn-habis-event"
                                            disabled
                                        >
                                            Habis
                                        </button>
                                    @endif

                                </div>

                            </div>
                        </div>

                    </div>

                @empty

                    <!-- JIKA EVENT TIDAK DITEMUKAN -->
                    <div class="col-12">
                        <div class="events-page-header py-5 text-center">

                            @if($adaFilter)

                                <p class="events-page-subtitle mb-3">
                                    Tidak ada event yang cocok dengan pencarian atau kategori yang dipilih.
                                </p>

                                <a
                                    href="{{ route('user.events.index') }}"
                                    class="btn-pesan-event"
                                >
                                    Reset Pencarian
                                </a>

                            @else

                                <p class="events-page-subtitle mb-3">
                                    Belum ada event yang tersedia saat ini.
                                </p>

                                <a
                                    href="{{ route('user.beranda') }}"
                                    class="btn-pesan-event"
                                >
                                    Kembali ke Beranda
                                </a>

                            @endif

                        </div>
                    </div>

                @endforelse

            </div>

        </div>
    </section>
@endsection