@extends('layout.user')

@section('title', 'Pesan Tiket - CAMPUS TIX')

@push('styles')
<style>
    .ct-order-section {
        padding: 48px 0 80px;
        background-color: #f8fafc;
        color: #1e293b;
    }

    .ct-order-card {
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        background: #ffffff;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
        overflow: hidden;
    }

    .ct-order-banner {
        background: linear-gradient(100deg, #2b124c 0%, #4c1d95 65%, #6d28d9 100%);
        color: #ffffff;
        padding: 24px 28px;
    }

    .ct-meta-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 10px 0;
        border-bottom: 1px dashed #e2e8f0;
    }

    .ct-meta-item:last-child {
        border-bottom: none;
    }

    .ct-meta-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: #f3e8ff;
        color: #6d28d9;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
    }

    .ct-btn-purple {
        background: linear-gradient(100deg, #4c1d95 0%, #6d28d9 100%);
        border: none;
        color: #ffffff;
        font-weight: 600;
        padding: 11px 22px;
        border-radius: 10px;
        transition: all 0.2s ease;
    }

    .ct-btn-purple:hover {
        background: linear-gradient(100deg, #3b0764 0%, #5b21b6 100%);
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(109, 40, 217, 0.25);
    }

    .ct-summary-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
</style>
@endpush

@section('content')
    <section class="ct-order-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">

                    <!-- Breadcrumb / Tombol Kembali -->
                    <div class="mb-3">
                        <a href="{{ route('user.events.index') }}" class="text-decoration-none text-secondary small fw-semibold">
                            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Event
                        </a>
                    </div>

                    <div class="ct-order-card">
                        <!-- Header Ungu -->
                        <div class="ct-order-banner">
                            <span class="badge rounded-pill bg-white text-dark fw-semibold mb-2 px-3 py-1">
                                <i class="bi bi-ticket-perforated-fill text-primary me-1"></i> Konfirmasi Pemesanan
                            </span>
                            <h1 class="h3 fw-bold mb-1">{{ $event->judul }}</h1>
                            <p class="mb-0 small text-white-50">
                                Lengkapi jumlah tiket di bawah untuk mengamankan kuota kehadiranmu.
                            </p>
                        </div>

                        <div class="p-4 p-md-5">
                            <div class="row g-4">

                                <!-- Kolom Kiri: Detail Event -->
                                <div class="col-md-7">
                                    <h2 class="h6 text-uppercase fw-bold text-muted mb-3" style="letter-spacing: 0.05em;">
                                        Detail Pelaksanaan
                                    </h2>

                                    <div class="mb-4">
                                        <div class="ct-meta-item">
                                            <span class="ct-meta-icon"><i class="bi bi-calendar-event"></i></span>
                                            <div>
                                                <div class="small text-muted">Tanggal Event</div>
                                                <div class="fw-semibold">
                                                    {{ \Carbon\Carbon::parse($event->tanggal_event)->translatedFormat('d M Y') }}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="ct-meta-item">
                                            <span class="ct-meta-icon"><i class="bi bi-geo-alt"></i></span>
                                            <div>
                                                <div class="small text-muted">Lokasi</div>
                                                <div class="fw-semibold">{{ $event->lokasi }}</div>
                                            </div>
                                        </div>

                                        @if(!empty($event->penyelenggara))
                                            <div class="ct-meta-item">
                                                <span class="ct-meta-icon"><i class="bi bi-building"></i></span>
                                                <div>
                                                    <div class="small text-muted">Penyelenggara</div>
                                                    <div class="fw-semibold">{{ $event->penyelenggara }}</div>
                                                </div>
                                            </div>
                                        @endif

                                        <div class="ct-meta-item">
                                            <span class="ct-meta-icon"><i class="bi bi-people"></i></span>
                                            <div>
                                                <div class="small text-muted">Sisa Kuota</div>
                                                <div>
                                                    @if($event->kuota > 0)
                                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                                            Tersedia {{ $event->kuota }} tiket
                                                        </span>
                                                    @else
                                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">
                                                            Kuota Habis
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    @if(!empty($event->deskripsi))
                                        <div class="bg-light border rounded-3 p-3">
                                            <div class="fw-bold small text-uppercase text-muted mb-1" style="letter-spacing: 0.04em;">
                                                Tentang Event
                                            </div>
                                            <p class="mb-0 small text-secondary" style="line-height: 1.65;">
                                                {!! nl2br(e($event->deskripsi)) !!}
                                            </p>
                                        </div>
                                    @endif
                                </div>

                                <!-- Kolom Kanan: Form Pemesanan -->
                                <div class="col-md-5">
                                    <div class="ct-summary-box h-100 d-flex flex-column justify-content-between">
                                        <div>
                                            <h2 class="h6 text-uppercase fw-bold text-muted mb-3" style="letter-spacing: 0.05em;">
                                                Ringkasan Tiket
                                            </h2>

                                            <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                                                <span class="text-muted small">Harga per Tiket</span>
                                                <span class="fw-bold fs-6" style="color: #4c1d95;">
                                                    {{ (int) $event->harga_tiket === 0 ? 'Gratis' : 'Rp ' . number_format($event->harga_tiket, 0, ',', '.') }}
                                                </span>
                                            </div>

                                            @if($errors->any())
                                                <div class="alert alert-danger py-2 px-3 small">
                                                    {{ $errors->first() }}
                                                </div>
                                            @endif

                                            @if($event->kuota > 0)
                                                <form action="{{ route('user.transaksi.store', $event) }}" method="POST">
                                                    @csrf
                                                    <div class="mb-3">
                                                        <label for="jumlah" class="form-label small fw-semibold">Jumlah Tiket</label>
                                                        <input
                                                            type="number"
                                                            name="jumlah"
                                                            id="jumlah"
                                                            class="form-control"
                                                            min="1"
                                                            max="{{ $event->kuota }}"
                                                            value="{{ old('jumlah', 1) }}"
                                                            required
                                                        >
                                                        <div class="form-text small">Maksimal {{ $event->kuota }} tiket.</div>
                                                    </div>

                                                    <div class="d-flex justify-content-between align-items-center bg-white border rounded-3 p-3 mb-3">
                                                        <span class="small fw-semibold text-muted">Total Bayar</span>
                                                        <span id="totalBayarText" class="fw-bold fs-5" style="color: #4c1d95;">
                                                            {{ (int) $event->harga_tiket === 0 ? 'Gratis' : 'Rp ' . number_format($event->harga_tiket * old('jumlah', 1), 0, ',', '.') }}
                                                        </span>
                                                    </div>

                                                    <div class="d-grid gap-2">
                                                        <button type="submit" class="btn ct-btn-purple">
                                                            <i class="bi bi-check-circle me-1"></i> Konfirmasi Pesanan
                                                        </button>
                                                        <a href="{{ route('user.events.index') }}" class="btn btn-outline-secondary rounded-3">
                                                            Batal
                                                        </a>
                                                    </div>
                                                </form>
                                            @else
                                                <div class="alert alert-warning small mb-3">
                                                    Kuota tiket untuk event ini sudah habis.
                                                </div>
                                                <div class="d-grid">
                                                    <a href="{{ route('user.events.index') }}" class="btn ct-btn-purple">
                                                        Cari Event Lain
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const inputJumlah = document.getElementById('jumlah');
        const totalText = document.getElementById('totalBayarText');
        const hargaSatuan = {{ (int) $event->harga_tiket }};

        if (inputJumlah && totalText) {
            inputJumlah.addEventListener('input', function () {
                const qty = Math.max(1, parseInt(this.value) || 1);
                if (hargaSatuan === 0) {
                    totalText.textContent = 'Gratis';
                } else {
                    const total = hargaSatuan * qty;
                    totalText.textContent = 'Rp ' + total.toLocaleString('id-ID');
                }
            });
        }
    });
</script>
@endpush