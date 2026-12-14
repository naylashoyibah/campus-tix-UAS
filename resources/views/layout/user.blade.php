<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'CAMPUS TIX')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <style>
        body {
            background-color: #f8fafc;
            color: #0f172a;
            font-family: Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        main {
            flex: 1;
        }

        /* NAVBAR */
        .ct-navbar {
            background: linear-gradient(100deg, #2b124c 0%, #4c1d95 65%, #6425a8 100%);
            min-height: 72px;
            padding: 10px 0;
            box-shadow: 0 4px 18px rgba(30, 15, 56, 0.16);
        }

        .ct-navbar .navbar-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #ffffff !important;
            font-size: 1.2rem;
            font-weight: 800;
            letter-spacing: 0.04em;
            margin: 0;
        }

        .ct-navbar .navbar-brand i {
            color: #e7c5ff;
            font-size: 1.6rem;
        }

        .ct-navbar .nav-link {
            color: rgba(255, 255, 255, 0.88) !important;
            font-size: 0.88rem;
            font-weight: 600;
            padding: 9px 14px !important;
            border-radius: 999px;
            white-space: nowrap;
            transition: all 0.2s ease;
        }

        .ct-navbar .nav-link:hover,
        .ct-navbar .nav-link.active {
            background: rgba(255, 255, 255, 0.16);
            color: #ffffff !important;
        }

        .ct-navbar .nav-link i {
            font-size: 0.95rem;
        }

        .ct-navbar .navbar-toggler {
            border-color: rgba(255, 255, 255, 0.3);
        }

        .ct-navbar .navbar-toggler:focus {
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.15);
        }

        .ct-user-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.22);
            color: #ffffff;
            font-size: 0.82rem;
            font-weight: 600;
            padding: 7px 13px;
            border-radius: 999px;
            max-width: 175px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .ct-login-btn {
            background: #ffffff;
            color: #4c1d95;
            border: none;
            font-size: 0.85rem;
            font-weight: 700;
            padding: 8px 20px;
            white-space: nowrap;
            transition: all 0.2s ease;
        }

        .ct-login-btn:hover {
            background: #f0e6ff;
            color: #4c1d95;
            transform: translateY(-1px);
        }

        .ct-logout-btn {
            font-size: 0.82rem;
            font-weight: 600;
            padding: 7px 14px;
            white-space: nowrap;
        }

        /* FOOTER MODERN */
        .ct-footer {
            background: linear-gradient(180deg, #1b0b33 0%, #110722 100%);
            color: #e2e8f0;
            padding: 56px 0 28px;
            margin-top: 64px;
            border-top: 3px solid #6d28d9;
        }

        .ct-footer-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-weight: 800;
            color: #ffffff;
            font-size: 1.3rem;
            letter-spacing: 0.03em;
            margin-bottom: 14px;
        }

        .ct-footer-brand i {
            color: #c084fc;
            font-size: 1.5rem;
        }

        .ct-footer-desc {
            color: #cbd5e1;
            font-size: 0.94rem;
            line-height: 1.7;
            max-width: 380px;
        }

        .ct-footer-heading {
            font-weight: 700;
            color: #d8b4fe;
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-bottom: 16px;
        }

        .ct-footer-links {
            display: flex;
            flex-direction: column;
            gap: 11px;
            font-size: 0.94rem;
        }

        .ct-footer a {
            color: #f1f5f9;
            text-decoration: none;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .ct-footer a:hover {
            color: #d8b4fe;
            transform: translateX(3px);
        }

        .ct-footer-info {
            display: flex;
            flex-direction: column;
            gap: 12px;
            font-size: 0.94rem;
            color: #e2e8f0;
        }

        .ct-footer-info-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            line-height: 1.5;
        }

        .ct-footer-info-item i {
            color: #c084fc;
            font-size: 1.05rem;
            margin-top: 2px;
        }

        .ct-footer-divider {
            border: 0;
            border-top: 1px solid rgba(255, 255, 255, 0.14);
            margin: 40px 0 22px;
        }

        .ct-footer-bottom {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            font-size: 0.88rem;
            color: #cbd5e1;
        }

        /* RESPONSIVE */
        @media (max-width: 991px) {
            .ct-navbar .navbar-collapse {
                padding-top: 14px;
            }

            .ct-navbar .navbar-nav {
                align-items: stretch !important;
                gap: 6px;
            }

            .ct-navbar .nav-link {
                padding: 10px 13px !important;
            }

            .ct-navbar .nav-item {
                margin-left: 0 !important;
                margin-top: 4px !important;
            }

            .ct-user-pill {
                max-width: 100%;
                width: fit-content;
            }

            .ct-navbar .nav-item form {
                display: inline-block;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top ct-navbar">
        <div class="container">

            <!-- Logo -->
            <a class="navbar-brand" href="{{ route('user.beranda') }}">
                <i class="bi bi-ticket-perforated-fill"></i>
                <span>CAMPUS TIX</span>
            </a>

            <!-- Tombol Menu Mobile -->
            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#ctNavMenu"
                    aria-controls="ctNavMenu"
                    aria-expanded="false"
                    aria-label="Toggle navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navigasi -->
            <div class="collapse navbar-collapse" id="ctNavMenu">

                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">

                    <!-- Beranda -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.beranda') ? 'active' : '' }}"
                           href="{{ route('user.beranda') }}">
                            <i class="bi bi-house-door me-1"></i>
                            Beranda
                        </a>
                    </li>

                    <!-- Daftar Event -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.events.*') ? 'active' : '' }}"
                           href="{{ route('user.events.index') }}">
                            <i class="bi bi-calendar-event me-1"></i>
                            Daftar Event
                        </a>
                    </li>

                    @auth

                        <!-- Riwayat Transaksi -->
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('user.transaksi.*') ? 'active' : '' }}"
                               href="{{ route('user.transaksi.index') }}">
                                <i class="bi bi-receipt me-1"></i>
                                Riwayat Transaksi
                            </a>
                        </li>

                        @if (auth()->user()?->isAdmin())
                            <li class="nav-item ms-lg-1">
                                <a href="{{ route('admin.dashboard') }}"
                                   class="btn btn-sm btn-outline-light rounded-pill px-3 py-1">
                                    <i class="bi bi-speedometer2 me-1"></i>
                                    Panel Admin
                                </a>
                            </li>
                        @endif

                        <!-- Nama Pengguna -->
                        <li class="nav-item ms-lg-1">
                            <a href="{{ route('profile.edit') }}"
                            class="ct-user-pill text-decoration-none"
                            title="Edit Profil ({{ auth()->user()->name }})">
                                <i class="bi bi-person-circle"></i>
                                <span>{{ auth()->user()->name }}</span>
                            </a>
                        </li>

                        <!-- Logout -->
                        <li class="nav-item ms-lg-1">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf

                                <button type="submit"
                                        class="btn btn-outline-light rounded-pill ct-logout-btn">
                                    <i class="bi bi-box-arrow-right me-1"></i>
                                    Logout
                                </button>
                            </form>
                        </li>

                    @else

                        <!-- Daftar / Register -->
                        <li class="nav-item ms-lg-2">
                            <a href="{{ route('register') }}"
                               class="btn btn-outline-light rounded-pill ct-logout-btn">
                                <i class="bi bi-person-plus me-1"></i>
                                Daftar
                            </a>
                        </li>

                        <!-- Login -->
                        <li class="nav-item ms-lg-1">
                            <a href="{{ route('login') }}"
                               class="btn rounded-pill ct-login-btn">
                                <i class="bi bi-box-arrow-in-right me-1"></i>
                                Login
                            </a>
                        </li>

                    @endauth

                </ul>
            </div>
        </div>
    </nav>

    <!-- KONTEN HALAMAN -->
    <main>
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="ct-footer">
        <div class="container">

            <div class="row g-5 align-items-start">

                <div class="col-lg-5 col-md-6">
                    <div class="ct-footer-brand">
                        <i class="bi bi-ticket-perforated-fill"></i>
                        <span>CAMPUS TIX</span>
                    </div>

                    <p class="ct-footer-desc mb-0">
                        Platform resmi pemesanan tiket kegiatan kampus. Temukan seminar, workshop, dan konser mahasiswa dengan kuota real-time serta riwayat transaksi yang rapi.
                    </p>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h6 class="ct-footer-heading">Navigasi</h6>

                    <div class="ct-footer-links">
                        <a href="{{ route('user.beranda') }}">
                            <i class="bi bi-chevron-right small text-secondary"></i>
                            Beranda
                        </a>
                        <a href="{{ route('user.events.index') }}">
                            <i class="bi bi-chevron-right small text-secondary"></i>
                            Daftar Event
                        </a>

                        @auth
                            <a href="{{ route('user.transaksi.index') }}">
                                <i class="bi bi-chevron-right small text-secondary"></i>
                                Riwayat Transaksi
                            </a>
                        @else
                            <a href="{{ route('login') }}">
                                <i class="bi bi-chevron-right small text-secondary"></i>
                                Login Akun
                            </a>
                            <a href="{{ route('register') }}">
                                <i class="bi bi-chevron-right small text-secondary"></i>
                                Daftar Akun
                            </a>
                        @endauth
                    </div>
                </div>

                <div class="col-lg-4 col-md-12">
                    <h6 class="ct-footer-heading">Informasi Kampus</h6>

                    <div class="ct-footer-info">
                        <div class="ct-footer-info-item">
                            <i class="bi bi-geo-alt-fill"></i>
                            <span>Pusat Kegiatan Mahasiswa · Kawasan Kampus Utama</span>
                        </div>

                        <div class="ct-footer-info-item">
                            <i class="bi bi-envelope-fill"></i>
                            <a href="mailto:info@campustix.test">info@campustix.id</a>
                        </div>

                        <div class="ct-footer-info-item">
                            <i class="bi bi-clock-fill"></i>
                            <span>Layanan Bantuan: Senin – Jumat, 08.00 – 16.00 WIB</span>
                        </div>
                    </div>
                </div>

            </div>

            <hr class="ct-footer-divider">

            <div class="ct-footer-bottom">
                <span>&copy; {{ date('Y') }} <strong>CAMPUS TIX</strong>. Seluruh hak cipta dilindungi.</span>
                <span>Sistem Manajemen Event &amp; Tiket Kampus</span>
            </div>

        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>