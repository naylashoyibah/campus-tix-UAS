<aside class="app-sidebar">
    <div class="sidebar-brand">
        <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-3 text-decoration-none">
            <div class="brand-logo">
                <i class="bi bi-ticket-perforated-fill"></i>
            </div>
            <div class="brand-text">
                <div class="fw-bold" style="font-size: 15px; color: var(--text-dark); line-height: 1.1;">CAMPUS TIX</div>
                <div style="font-size: 9.5px; font-weight: 700; letter-spacing: 1px; color: var(--text-muted); margin-top: 3px;">
                    EVENT MANAGEMENT
                </div>
            </div>
        </a>
    </div>

    <div class="sidebar-wrapper">
        <div class="sidebar-label">MAIN MENU</div>

        <nav class="nav flex-column sidebar-menu">
            <a href="{{ route('admin.dashboard') }}"
               class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-fill"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.events.index') }}"
               class="nav-link {{ request()->routeIs('admin.events.*') ? 'active' : '' }}">
                <i class="bi bi-calendar-event"></i>
                <span>Data Event</span>
            </a>

            <a href="{{ route('admin.kategori.index') }}"
               class="nav-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                <i class="bi bi-tags"></i>
                <span>Data Kategori</span>
            </a>

            <a href="{{ route('admin.transactions.index') }}"
               class="nav-link {{ request()->routeIs('admin.transactions.*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i>
                <span>Transaksi</span>
            </a>
        </nav>

        <div class="sidebar-label mt-4">SYSTEM</div>

        <div class="px-2 py-2 rounded-3" style="background: rgba(255, 255, 255, 0.55); border: 1px solid var(--sidebar-border);">
            <div class="fw-semibold text-truncate" style="font-size: 12px; color: var(--text-dark);">
                {{ Auth::user()?->name ?? 'Administrator' }}
            </div>
            <div class="text-truncate" style="font-size: 11px; color: var(--text-muted);">
                {{ Auth::user()?->email ?? 'Admin CAMPUS TIX' }}
            </div>
        </div>
    </div>
</aside>