<x-guest-layout>
    <div class="brand">
        <div class="brand-icon">
            <i class="bi bi-ticket-perforated-fill"></i>
        </div>
        <h1 class="brand-name">CAMPUS TIX</h1>
        <p class="brand-caption">Temukan pengalaman dan kegiatan kampusmu.</p>
    </div>

    <div class="auth-card">
        <h2 class="auth-title">Selamat Datang!</h2>
        <p class="auth-description">
            Masuk untuk melanjutkan pengalaman event kampusmu.
        </p>

        @if (session('status'))
            <div class="alert alert-success small">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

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
                    autofocus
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
                    placeholder="Masukkan password"
                    required
                    autocomplete="current-password"
                >

                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input
                        id="remember_me"
                        type="checkbox"
                        name="remember"
                        class="form-check-input"
                    >
                    <label for="remember_me" class="form-check-label">
                        Ingat saya
                    </label>
                </div>

                @if (Route::has('password.request'))
                    <a class="auth-link" href="{{ route('password.request') }}">
                        Lupa password?
                    </a>
                @endif
            </div>

            <button type="submit" class="btn btn-auth">
                <i class="bi bi-box-arrow-in-right me-2"></i>
                Masuk
            </button>
        </form>

        <div class="text-center mt-4">
            <span class="text-muted small">Belum punya akun?</span>
            <a href="{{ route('register') }}" class="auth-link ms-1">
                Daftar sekarang
            </a>
        </div>
    </div>
</x-guest-layout>