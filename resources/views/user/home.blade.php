@extends('layout.user')

@section('title', 'Beranda - CAMPUS TIX')

@section('content')
    <style>
        .ct-hero-v2 {
            background: linear-gradient(135deg, #2b124c 0%, #4c1d95 52%, #f3e8ff 100%);
            padding: 80px 0 72px;
            color: #ffffff;
        }

        .ct-hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.28);
            color: #fbcfe8;
            font-size: 0.76rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            padding: 6px 14px;
            border-radius: 999px;
            margin-bottom: 16px;
        }

        .ct-hero-title {
            font-size: clamp(2rem, 4vw, 3.05rem);
            font-weight: 800;
            line-height: 1.15;
            color: #ffffff;
            margin-bottom: 14px;
        }

        .ct-hero-desc {
            color: rgba(255, 255, 255, 0.88);
            font-size: 1rem;
            line-height: 1.7;
            max-width: 560px;
            margin-bottom: 24px;
        }

        .ct-search-box {
            background: #ffffff;
            border-radius: 14px;
            padding: 8px;
            box-shadow: 0 14px 32px rgba(24, 10, 48, 0.22);
            max-width: 640px;
        }

        .ct-search-box .form-control,
        .ct-search-box .form-select {
            border: none;
            box-shadow: none;
            font-size: 0.92rem;
            padding: 10px 14px;
            color: #0f172a;
            background: transparent;
        }

        .ct-search-box .form-select {
            border-left: 1px solid #e2e8f0;
            border-radius: 0;
        }

        .ct-btn-search {
            background: linear-gradient(135deg, #ec4899 0%, #7c3aed 100%);
            color: #ffffff !important;
            border: none;
            border-radius: 10px;
            padding: 11px 20px;
            font-weight: 600;
            font-size: 0.9rem;
            white-space: nowrap;
        }

        /* CAMPUS TIX - HERO ANIMATION */
        .hero-animation {
            position: relative;
            width: 100%;
            max-width: 540px;
            height: 390px;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: center;
            isolation: isolate;
        }

        .glow {
            position: absolute;
            border-radius: 50%;
            filter: blur(45px);
            z-index: -1;
            animation: glowMove 5s ease-in-out infinite alternate;
        }

        .glow-one {
            width: 190px;
            height: 190px;
            background: #e34fc5;
            top: 20px;
            right: 20px;
            opacity: .55;
        }

        .glow-two {
            width: 170px;
            height: 170px;
            background: #7451ff;
            bottom: 20px;
            left: 20px;
            opacity: .7;
        }

        .event-visual {
            width: 88%;
            max-width: 440px;
            padding: 20px;
            border-radius: 25px;
            background: linear-gradient(145deg, #ffffff, #f5edff);
            box-shadow: 0 25px 65px rgba(25, 8, 60, .28);
            animation: cardFloat 4s ease-in-out infinite;
            position: relative;
            z-index: 2;
        }

        .visual-label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 13px;
            border-radius: 30px;
            background: #eee4ff;
            color: #6324b7;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 15px;
        }

        .stage {
            height: 190px;
            border-radius: 18px;
            position: relative;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #32105f, #7025bd 60%, #c13f9c);
        }

        .stage-light {
            position: absolute;
            width: 230px;
            height: 230px;
            top: -125px;
            background: #f7c9ff;
            opacity: .5;
            filter: blur(30px);
            border-radius: 50%;
            animation: lightPulse 3s ease-in-out infinite alternate;
        }

        .stage-circle {
            position: absolute;
            width: 160px;
            height: 160px;
            border: 1px solid rgba(255,255,255,.35);
            border-radius: 50%;
            animation: circleRotate 15s linear infinite;
        }

        .stage-content {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            color: white;
        }

        .stage-content i {
            font-size: 55px;
            animation: iconFloat 2.5s ease-in-out infinite;
        }

        .stage-content span {
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 3px;
        }

        .audience {
            position: absolute;
            bottom: -13px;
            left: 0;
            width: 100%;
            text-align: center;
            color: rgba(255,255,255,.23);
            font-size: 70px;
        }

        .event-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 17px 4px 2px;
            color: #261443;
        }

        .event-info small {
            color: #8750c8;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .event-info h3 {
            font-size: 18px;
            font-weight: 800;
            margin: 5px 0;
        }

        .event-info p {
            color: #80748f;
            font-size: 11px;
            margin: 0;
        }

        .event-icon {
            width: 43px;
            height: 43px;
            border-radius: 13px;
            background: #eee4ff;
            color: #7135c5;
            display: grid;
            place-items: center;
            font-size: 22px;
        }

        .floating-ticket {
            position: absolute;
            z-index: 3;
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 13px 16px;
            border-radius: 13px;
            background: white;
            color: #55228f;
            font-size: 10px;
            font-weight: 800;
            box-shadow: 0 12px 30px rgba(25, 8, 60, .2);
        }

        .floating-ticket i {
            font-size: 20px;
            color: #a13fdb;
        }

        .ticket-one {
            top: 38px;
            left: 0;
            animation: ticketFloat 4s ease-in-out infinite;
        }

        .ticket-two {
            bottom: 40px;
            right: 0;
            animation: ticketFloat 4s ease-in-out infinite reverse;
        }

        .floating-dot {
            position: absolute;
            width: 11px;
            height: 11px;
            border-radius: 50%;
            background: #f5a9e8;
            animation: dotFloat 3s ease-in-out infinite;
        }

        .dot-one {
            top: 20px;
            left: 45%;
        }

        .dot-two {
            right: 10px;
            top: 45%;
            background: #c5a4ff;
            animation-delay: .8s;
        }

        .dot-three {
            bottom: 15px;
            left: 22%;
            animation-delay: 1.5s;
        }

        @keyframes cardFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-12px); }
        }

        @keyframes ticketFloat {
            0%, 100% { transform: translateY(0) rotate(-3deg); }
            50% { transform: translateY(-15px) rotate(3deg); }
        }

        @keyframes iconFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        @keyframes glowMove {
            from { transform: scale(.9); }
            to { transform: scale(1.15); }
        }

        @keyframes lightPulse {
            from { opacity: .25; }
            to { opacity: .65; }
        }

        @keyframes circleRotate {
            to { transform: rotate(360deg); }
        }

        @keyframes dotFloat {
            0%, 100% { transform: translateY(0); opacity: .5; }
            50% { transform: translateY(-13px); opacity: 1; }
        }

        .ct-section {
            padding: 64px 0;
        }

        .ct-section-soft {
            background: #f6f3fc;
        }

        .ct-heading {
            font-size: 1.55rem;
            font-weight: 700;
            color: #1e1b4b;
            margin-bottom: 4px;
        }

        .ct-sub {
            color: #64748b;
            font-size: 0.94rem;
            margin-bottom: 0;
        }

        .ct-cat-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #ffffff;
            border: 1px solid rgba(109, 40, 217, 0.14);
            border-radius: 14px;
            padding: 16px 18px;
            text-decoration: none;
            color: #1e1b4b;
            transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
            height: 100%;
        }

        .ct-cat-card:hover {
            transform: translateY(-3px);
            border-color: #7c3aed;
            box-shadow: 0 10px 24px rgba(109, 40, 217, 0.12);
            color: #4c1d95;
        }

        .ct-event-card {
            background: #ffffff;
            border: 1px solid rgba(109, 40, 217, 0.12);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 24px rgba(30, 27, 75, 0.06);
            display: flex;
            flex-direction: column;
            height: 100%;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .ct-event-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 32px rgba(76, 29, 149, 0.14);
        }

        .ct-event-poster {
            width: 100%;
            aspect-ratio: 16 / 10;
            object-fit: cover;
            display: block;
            background: #ede9fe;
        }

        .ct-event-body {
            padding: 18px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .ct-event-badge {
            display: inline-block;
            background: #ede9fe;
            color: #5b21b6;
            font-size: 0.74rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 999px;
        }

        .ct-event-title {
            font-size: 1.08rem;
            font-weight: 700;
            color: #0f172a;
            margin: 10px 0;
            line-height: 1.35;
        }

        .ct-event-meta {
            font-size: 0.84rem;
            color: #475569;
            margin-bottom: 14px;
        }

        .ct-event-footer {
            margin-top: auto;
            padding-top: 12px;
            border-top: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .ct-step-card {
            background: #ffffff;
            border: 1px solid rgba(109, 40, 217, 0.12);
            border-radius: 16px;
            padding: 22px;
            height: 100%;
        }

        .ct-step-num {
            width: 34px;
            height: 34px;
            border-radius: 999px;
            background: #6d28d9;
            color: #ffffff;
            font-weight: 700;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
        }

        @media (max-width: 768px) {
            .ct-search-box .form-select {
                border-left: none;
                border-top: 1px solid #e2e8f0;
            }

            .hero-animation {
                height: 330px;
                margin-top: 25px;
            }

            .event-visual {
                width: 85%;
                padding: 14px;
            }

            .stage {
                height: 155px;
            }

            .ticket-one {
                left: 0;
                top: 15px;
            }

            .ticket-two {
                right: 0;
                bottom: 15px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .hero-animation *,
            .hero-animation *::before,
            .hero-animation *::after {
                animation: none !important;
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

    <section class="ct-hero-v2">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="ct-hero-badge">Platform Event Kampus</span>
                    <h1 class="ct-hero-title">Temukan Event Kampus Terbaik di Satu Tempat</h1>
                    <p class="ct-hero-desc">
                        Jelajahi seminar, workshop, kompetisi, talkshow, dan kegiatan mahasiswa dengan kuota tiket terpantau serta riwayat pemesanan tersimpan.
                    </p>

                    <form action="{{ route('user.beranda') }}#katalog-event" method="GET" class="ct-search-box">
                        <div class="row g-0 align-items-center">
                            <div class="col-md-5">
                                <input
                                    type="text"
                                    name="q"
                                    value="{{ $kataKunci }}"
                                    class="form-control"
                                    placeholder="Cari event kampus..."
                                    aria-label="Cari event kampus"
                                >
                            </div>
                            <div class="col-md-4">
                                <select name="kategori_id" class="form-select" aria-label="Pilih kategori">
                                    <option value="">Semua Kategori</option>
                                    @foreach ($kategoris ?? [] as $kategori)
                                        <option
                                            value="{{ $kategori->id }}"
                                            {{ (string) $kategoriTerpilih === (string) $kategori->id ? 'selected' : '' }}
                                        >
                                            {{ $kategori->nama_kategori ?? ($kategori->nama ?? 'Kategori #' . $kategori->id) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 d-grid p-1">
                                <button type="submit" class="ct-btn-search">Cari</button>
                            </div>
                        </div>
                    </form>

                    @if ($adaFilter)
                        <div class="mt-3 small" style="color: #fbcfe8;">
                            Filter aktif: <strong>{{ $kataKunci ?: 'Kategori terpilih' }}</strong> ·
                            <a href="{{ route('user.beranda') }}#katalog-event" class="text-white text-decoration-underline">Reset</a>
                        </div>
                    @endif
                </div>

                <div class="col-lg-5">
                    <div class="hero-animation">
                        <div class="glow glow-one"></div>
                        <div class="glow glow-two"></div>

                        <div class="floating-ticket ticket-one">
                            <i class="bi bi-ticket-perforated-fill"></i>
                            <span>EVENT PASS</span>
                        </div>

                        <div class="event-visual">
                            <div class="visual-label">
                                <i class="bi bi-stars"></i>
                                CAMPUS EVENT
                            </div>

                            <div class="stage">
                                <div class="stage-light"></div>
                                <div class="stage-circle"></div>
                                <div class="stage-content">
                                    <i class="bi bi-mortarboard-fill"></i>
                                    <span>LET'S CONNECT</span>
                                </div>
                                <div class="audience">
                                    <i class="bi bi-people-fill"></i>
                                </div>
                            </div>

                            <div class="event-info">
                                <div>
                                    <small>DISCOVER YOUR NEXT EVENT</small>
                                    <h3>Campus Experience</h3>
                                    <p>Seminar · Workshop · Festival</p>
                                </div>
                                <div class="event-icon">
                                    <i class="bi bi-ticket-perforated-fill"></i>
                                </div>
                            </div>
                        </div>

                        <div class="floating-ticket ticket-two">
                            <i class="bi bi-calendar-check-fill"></i>
                            <span>EVENT READY</span>
                        </div>

                        <div class="floating-dot dot-one"></div>
                        <div class="floating-dot dot-two"></div>
                        <div class="floating-dot dot-three"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="ct-section">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
                <div>
                    <h2 class="ct-heading">Jelajahi Berdasarkan Kategori</h2>
                    <p class="ct-sub">Pilih kategori kegiatan untuk menyaring event kampus.</p>
                </div>
                <a href="{{ route('user.events.index') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                    Semua Event
                </a>
            </div>

            <div class="row g-3">
                @forelse ($kategoris ?? [] as $kategori)
                    @php
                        $namaKat = $kategori->nama_kategori ?? ($kategori->nama ?? 'Kategori');
                        $jumlahEventKat = $kategori->events_count ?? null;
                    @endphp
                    <div class="col-6 col-md-4 col-lg">
                        <a
                            href="{{ route('user.beranda', ['kategori_id' => $kategori->id]) }}#katalog-event"
                            class="ct-cat-card"
                        >
                            <div>
                                <div class="fw-semibold small">{{ $namaKat }}</div>
                                <div class="text-muted" style="font-size: 0.76rem;">
                                    @if (!is_null($jumlahEventKat))
                                        {{ $jumlahEventKat }} event
                                    @else
                                        Lihat event
                                    @endif
                                </div>
                            </div>
                            <i class="fa fa-angle-right text-muted" aria-hidden="true"></i>
                        </a>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="ct-sub">Kategori event belum tersedia.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section id="katalog-event" class="ct-section ct-section-soft">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
                <div>
                    <h2 class="ct-heading">Event Pilihan</h2>
                    <p class="ct-sub">Acara kampus yang tersedia saat ini di CAMPUS TIX.</p>
                </div>
                <a href="{{ route('user.events.index') }}" class="btn btn-outline-primary rounded-pill px-4">
                    Lihat Semua Event
                </a>
            </div>

            @if ($listEvents->isNotEmpty())
                <div class="row g-4">
                    @foreach ($listEvents as $event)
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
                            <div class="ct-event-card">
                                <img
                                    src="{{ $posterUrl }}"
                                    alt="{{ $event->judul }}"
                                    class="ct-event-poster"
                                    onerror="this.onerror=null;this.src='{{ $defaultPoster }}';"
                                >
                                <div class="ct-event-body">
                                    <div>
                                        <span class="ct-event-badge">
                                            {{ $event->kategori?->nama_kategori ?? ($event->kategori?->nama ?? 'Event Kampus') }}
                                        </span>
                                        <h3 class="ct-event-title">{{ $event->judul }}</h3>
                                        <div class="ct-event-meta">
                                            @if (!empty($event->tanggal_event))
                                                <div><i class="fa fa-calendar me-1" aria-hidden="true"></i> {{ \Carbon\Carbon::parse($event->tanggal_event)->translatedFormat('d M Y') }}</div>
                                            @endif
                                            @if (!empty($event->lokasi))
                                                <div class="mt-1"><i class="fa fa-map-marker me-1" aria-hidden="true"></i> {{ $event->lokasi }}</div>
                                            @endif
                                            <div class="mt-1"><i class="fa fa-users me-1" aria-hidden="true"></i> Kuota: <strong>{{ $event->kuota }}</strong></div>
                                        </div>
                                    </div>

                                    <div class="ct-event-footer">
                                        <span class="fw-bold" style="color: #6d28d9;">
                                            {{ (int) $event->harga_tiket === 0 ? 'Gratis' : 'Rp ' . number_format($event->harga_tiket, 0, ',', '.') }}
                                        </span>
                                        @if ($event->kuota > 0)
                                            <a href="{{ route('user.transaksi.create', $event) }}" class="btn btn-sm btn-primary rounded-pill px-3">
                                                Lihat Detail
                                            </a>
                                        @else
                                            <span class="badge bg-secondary">Penuh</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="ct-step-card text-center py-5">
                    <p class="ct-sub mb-3">
                        {{ $adaFilter ? 'Tidak ada event yang sesuai dengan pencarian atau kategori.' : 'Belum ada event tersedia.' }}
                    </p>
                    @if ($adaFilter)
                        <a href="{{ route('user.beranda') }}#katalog-event" class="btn btn-primary rounded-pill px-4">Reset Filter</a>
                    @endif
                </div>
            @endif
        </div>
    </section>

    <section class="ct-section">
        <div class="container">
            <h2 class="ct-heading mb-4">Cara Menggunakan CAMPUS TIX</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="ct-step-card">
                        <span class="ct-step-num">1</span>
                        <h3 class="h6 fw-bold mb-2">Temukan event yang diinginkan</h3>
                        <p class="ct-sub">Cari seminar, workshop, atau lomba kampus berdasarkan kata kunci maupun kategori.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="ct-step-card">
                        <span class="ct-step-num">2</span>
                        <h3 class="h6 fw-bold mb-2">Periksa informasi dan detail acara</h3>
                        <p class="ct-sub">Cek tanggal pelaksanaan, lokasi, harga tiket, serta sisa kuota yang tersedia.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="ct-step-card">
                        <span class="ct-step-num">3</span>
                        <h3 class="h6 fw-bold mb-2">Lakukan pemesanan tiket</h3>
                        <p class="ct-sub">Pesan tiket dengan akunmu dan pantau riwayat transaksi secara otomatis.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection