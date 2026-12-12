<x-guest-layout>
    <div class="brand">
        <div class="brand-icon">
            <i class="bi bi-ticket-perforated-fill"></i>
        </div>
        <h1 class="brand-name">CAMPUS TIX</h1>
        <p class="brand-caption">Bergabung dan temukan event kampus favoritmu.</p>
    </div>

    <div class="auth-card">
        <h2 class="auth-title">Buat Akun</h2>
        <p class="auth-description">
            Daftarkan dirimu untuk mulai menjelajahi event kampus.
        </p>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Nama Lengkap</label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    class="form-control @error('name') is-invalid @enderror"
                    placeholder="Masukkan nama lengkap"
                    required
                    autofocus
                    autocomplete="name"
                >

                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="form-control @error('email') is-invalid @enderror"
                    placeholder="Masukkan email"
                    required
                    autocomplete="username"
                >

                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="Buat password"
                    required
                    autocomplete="new-password"
                >

                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="form-label">
                    Konfirmasi Password
                </label>
                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    class="form-control"
                    placeholder="Ulangi password"
                    required
                    autocomplete="new-password"
                >
            </div>

            <button type="submit" class="btn btn-auth">
                <i class="bi bi-person-plus-fill me-2"></i>
                Daftar Sekarang
            </button>
        </form>

        <div class="text-center mt-4">
            <span class="text-muted small">Sudah punya akun?</span>
            <a href="{{ route('login') }}" class="auth-link ms-1">
                Masuk
            </a>
        </div>
    </div>
</x-guest-layout>