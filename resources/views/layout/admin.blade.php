<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin CAMPUS TIX')</title>

    {{-- AdminLTE --}}
    <link rel="stylesheet" href="{{ asset('assetsAdmin/css/adminlte.min.css') }}">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #D95D78;          /* rose-coral utama */
            --primary-hover: #C44A65;    /* hover lebih pekat */
            --primary-soft: #FFD6DF;     /* blush pill lembut */
            --primary-text: #7A1F36;     /* teks berry-rose kontras */
            --peach-accent: #F4A28C;     /* aksen peach hangat */
            --sidebar-bg: #FDECE8;       /* sidebar peach-blush */
            --sidebar-border: #F2D3CC;   /* garis pemisah sidebar */
            --sidebar-text: #634950;     /* teks menu */
            --sidebar-hover: #F8DDD7;    /* hover menu */
            --page-bg: #FCF6F5;          /* latar halaman warm blush */
            --card-border: #F1D8D2;      /* border card & tabel */
            --text-dark: #322127;        /* teks utama */
            --text-muted: #8C6E76;       /* teks sekunder */
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background: var(--page-bg) !important;
            color: var(--text-dark);
            margin: 0;
        }

        .app-wrapper {
            min-height: 100vh;
            display: flex;
        }

        /* SIDEBAR */
        .app-sidebar {
            width: 255px;
            min-width: 255px;
            min-height: 100vh;
            background: var(--sidebar-bg) !important;
            color: var(--text-dark);
            border-right: 1px solid var(--sidebar-border);
            flex-shrink: 0;
            position: relative;
            z-index: 10;
        }

        .sidebar-brand {
            height: 76px;
            padding: 0 23px;
            display: flex;
            align-items: center;
            border-bottom: 1px solid var(--sidebar-border);
        }

        .brand-logo {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #F4978E, #D95D78);
            color: #FFFFFF;
            box-shadow: 0 4px 10px rgba(217, 93, 120, 0.25);
            font-size: 19px;
        }

        .sidebar-wrapper {
            padding: 25px 15px;
        }

        .sidebar-label {
            color: #9E7C85;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            margin: 0 12px 13px;
        }

        .sidebar-menu .nav-link {
            color: var(--sidebar-text);
            padding: 12px 14px;
            margin-bottom: 7px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 13px;
            font-size: 13px;
            font-weight: 500;
            transition: .2s;
        }

        .sidebar-menu .nav-link i {
            font-size: 17px;
            color: #9E7680;
            transition: .2s;
        }

        .sidebar-menu .nav-link:hover {
            color: var(--text-dark);
            background: var(--sidebar-hover);
        }

        .sidebar-menu .nav-link:hover i {
            color: var(--primary);
        }

        .sidebar-menu .nav-link.active {
            background: linear-gradient(135deg, #E56B84, #D95D78);
            color: #FFFFFF;
            font-weight: 600;
            box-shadow: 0 6px 14px rgba(217, 93, 120, 0.28);
        }

        .sidebar-menu .nav-link.active i {
            color: #FFFFFF;
        }

        /* MAIN CONTENT */
        .app-main {
            flex: 1;
            min-width: 0;
            background: var(--page-bg);
        }

        .top-navbar {
            height: 76px;
            background: #FFFFFF;
            border-bottom: 1px solid var(--card-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
        }

        .top-navbar small {
            color: var(--text-muted);
            font-size: 12px;
        }

        .admin-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--primary-soft);
            color: var(--primary-text);
            border: 1px solid #F6B8C5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .page-content {
            padding: 30px;
        }

        .page-heading {
            font-size: 23px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 6px;
        }

        .page-subtitle {
            color: var(--text-muted);
            font-size: 13px;
        }

        /* TOMBOL & FORM SERAGAM */
        .btn-primary {
            background-color: var(--primary) !important;
            border-color: var(--primary) !important;
            color: #FFFFFF !important;
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background-color: var(--primary-hover) !important;
            border-color: var(--primary-hover) !important;
        }

        .btn-soft-pink,
        .btn-outline-primary {
            background-color: var(--primary-soft) !important;
            border-color: #F7BECA !important;
            color: var(--primary-text) !important;
            font-weight: 600;
        }

        .btn-soft-pink:hover,
        .btn-soft-pink:focus,
        .btn-outline-primary:hover,
        .btn-outline-primary:focus {
            background-color: var(--primary) !important;
            border-color: var(--primary) !important;
            color: #FFFFFF !important;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #E58297;
            box-shadow: 0 0 0 0.2rem rgba(217, 93, 120, 0.16);
        }

        /* STAT CARD */
        .stat-card {
            position: relative;
            background: #FFFFFF;
            border: 1px solid var(--card-border) !important;
            border-radius: 14px !important;
            padding: 22px;
            height: 100%;
            box-shadow: 0 4px 16px rgba(185, 95, 115, 0.06) !important;
        }

        .stat-icon {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            font-size: 20px;
            background: var(--primary-soft);
            color: var(--primary-text);
            border: 1px solid #F7BECA;
        }

        .stat-number {
            font-size: 27px;
            font-weight: 800;
            margin: 14px 0 4px;
            color: var(--text-dark);
        }

        .stat-label {
            font-size: 12px;
            color: var(--text-muted);
        }

        /* CONTENT CARD & TABEL */
        .content-card,
        .card {
            background: #FFFFFF;
            border: 1px solid var(--card-border) !important;
            border-radius: 14px !important;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(185, 95, 115, 0.06) !important;
        }

        .content-card-header,
        .card-header {
            background-color: #FFF4F2 !important;
            padding: 16px 22px !important;
            border-bottom: 1px solid var(--card-border) !important;
        }

        .content-card-title,
        .card-title {
            font-size: 15px !important;
            font-weight: 700 !important;
            margin: 0 !important;
            color: var(--text-dark) !important;
        }

        .table {
            margin: 0;
        }

        .table thead th {
            background-color: #FDECE9 !important;
            color: #7B4B56 !important;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
            border-top: none !important;
            border-bottom: 1px solid var(--card-border) !important;
            padding: 14px 16px;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 14px 16px;
            font-size: 13px;
            color: #4A373C;
            vertical-align: middle;
            border-color: #F7E5E1 !important;
        }

        .table tbody tr:nth-child(even) td {
            background-color: #FFFAF9;
        }

        .table tbody tr:hover td {
            background-color: #FFEBEF !important;
        }

        .badge-category {
            background: var(--primary-soft);
            color: var(--primary-text);
            border: 1px solid #F7BECA;
            padding: 5px 10px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 600;
            display: inline-block;
        }

        /* PAGINATION */
        .card-footer nav > div.d-sm-flex,
        .card-footer nav > div.d-sm-none {
            justify-content: center !important;
        }

        .card-footer nav > div.d-sm-flex > div:first-child {
            display: none !important;
        }

        .card-footer .pagination {
            margin-bottom: 0 !important;
        }

        .pagination .page-link {
            color: var(--text-dark);
            border-color: var(--card-border);
            background-color: #FFFFFF;
        }

        .pagination .page-link:hover {
            color: var(--primary-text);
            background-color: #FFF4F2;
            border-color: #F7BECA;
        }

        .pagination .page-item.active .page-link {
            background-color: var(--primary) !important;
            border-color: var(--primary) !important;
            color: #FFFFFF !important;
        }
        /* FOOTER */
        .footer-admin {
            padding: 20px 30px;
            color: var(--text-muted);
            font-size: 11px;
            border-top: 1px solid var(--card-border);
            background: #FFFFFF;
        }

        @media (max-width: 768px) {
            .app-sidebar {
                width: 75px;
                min-width: 75px;
            }

            .sidebar-brand {
                padding: 0;
                justify-content: center;
            }

            .sidebar-brand .brand-text,
            .sidebar-label,
            .sidebar-menu .nav-link span {
                display: none;
            }

            .sidebar-wrapper {
                padding: 20px 10px;
            }

            .sidebar-menu .nav-link {
                justify-content: center;
                padding: 13px 5px;
            }

            .page-content {
                padding: 20px 15px;
            }

            .top-navbar {
                padding: 0 15px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>
<div class="app-wrapper">

    {{-- SIDEBAR --}}
    @include('layout.sidebar-admin')

    {{-- MAIN --}}
    <main class="app-main">

        {{-- TOP NAVBAR --}}
        <header class="top-navbar">
            <div>
                <small>Campus Event Management System</small>
            </div>

            <div class="dropdown">
                <button class="btn p-0 border-0 d-flex align-items-center gap-3 bg-transparent text-start dropdown-toggle"
                    type="button" data-bs-toggle="dropdown" aria-expanded="false" id="profile-dropdown">
                    <div class="text-end d-none d-sm-block">
                        <div class="fw-semibold" style="font-size: 12px; color: var(--text-dark);">
                            {{ Auth::user()?->name ?? 'Administrator' }}
                        </div>
                        <small>{{ Auth::user()?->email ?? 'Admin CAMPUS TIX' }}</small>
                    </div>

                    <div class="admin-avatar">
                        <i class="bi bi-person-fill"></i>
                    </div>
                </button>

                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profile-dropdown">
                    <li class="dropdown-header">Halo, {{ Auth::user()?->name ?? 'Admin' }}</li>
                    <li>
                        <a class="dropdown-item" href="{{ route('profile.edit') }}">
                            <i class="bi bi-person me-2"></i>Profil Saya
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('user.beranda') }}">
                            <i class="bi bi-house me-2"></i>Lihat Website
                        </a>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </header>

        {{-- PAGE CONTENT --}}
        <section class="page-content">

            @unless (View::hasSection('hide_page_header'))
                <div class="mb-4">
                    <h1 class="page-heading">@yield('title')</h1>
                    <p class="page-subtitle">
                        @yield('subtitle', 'Selamat datang di halaman administrasi CAMPUS TIX.')
                    </p>
                </div>
            @endunless

            @yield('content')

        </section>

        {{-- FOOTER --}}
        <footer class="footer-admin">
            © {{ date('Y') }} CAMPUS TIX. All rights reserved.
        </footer>

    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('assetsAdmin/js/adminlte.min.js') }}"></script>

@stack('scripts')

</body>
</html>