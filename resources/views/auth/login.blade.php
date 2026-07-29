@extends('layout')

@php
    $fallbackImage = asset(config('assets.fallbacks.login'));
    $image = filled($loginImage) ? $loginImage : $fallbackImage;
    $isAdmin = ($mode ?? 'customer') === 'admin';
@endphp

@section('content')
    <section class="login-shell">
        <div class="login-visual">
            <img src="{{ $image }}" alt="Ilustrasi gudang dan inventory" onerror="this.onerror=null;this.src='{{ $fallbackImage }}';">
            <div class="login-visual-copy">
                <span class="eyebrow">{{ $isAdmin ? 'Admin Inventory' : 'Customer' }}</span>
                <h1>{{ $isAdmin ? 'Kelola stok, laporan, dan transaksi gudang dalam satu sistem.' : 'Masuk cepat untuk melihat produk dan membuat pesanan.' }}</h1>
                <p>{{ $isAdmin ? 'Admin hanya dapat masuk melalui Google OAuth dengan akun super admin.' : 'Customer dapat masuk untuk melihat produk, mengelola keranjang, dan membuat pesanan.' }}</p>
            </div>
        </div>

        <div class="login-card">
            <div>
                <span class="eyebrow">{{ $isAdmin ? 'Secure Access' : 'Email Access' }}</span>
                <h1>{{ $isAdmin ? 'Login Admin' : 'Login Customer' }}</h1>
                <p>{{ $isAdmin ? 'Gunakan Google OAuth dengan akun super admin yang telah ditentukan.' : 'Masuk dengan akun Google apa pun, atau gunakan email dan password customer.' }}</p>
            </div>

            @if ($googleConfigured)
                <a class="button primary google-button" href="{{ $isAdmin ? route('admin.auth.google.redirect') : route('auth.google.redirect') }}">
                    <span class="google-mark">G</span>
                    {{ $isAdmin ? 'Login Admin dengan Google' : 'Login Customer dengan Google' }}
                </a>
            @else
                <div class="status" style="margin:0;background:#fff8e1;border-color:#f2d27c;color:#7a4d00">
                    Google OAuth belum dikonfigurasi.
                </div>
            @endif

            @if ($isAdmin)
                <p class="muted">Hanya akun Google super admin yang dapat melanjutkan ke dashboard admin.</p>
                <a class="button" href="{{ route('login') }}">Masuk sebagai Customer</a>
            @else
                @if ($googleConfigured)
                    <div class="auth-divider"><span>atau email dan password</span></div>
                @endif
                <form method="post" action="{{ route('login.authenticate') }}">
                    @csrf
                    <label>Email
                        <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
                    </label>
                    <label>Password
                        <input type="password" name="password" autocomplete="current-password" required>
                    </label>
                    <button class="button primary" type="submit">Masuk Customer</button>
                    <a class="button" href="{{ route('register') }}">Daftar Customer</a>
                    <a class="button" href="{{ route('admin.login') }}">Login Admin</a>
                </form>
            @endif
        </div>
    </section>
@endsection
