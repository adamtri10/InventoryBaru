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
                <p>{{ $isAdmin ? 'Admin dapat masuk dengan akun lokal atau Google OAuth yang terdaftar.' : 'Customer dapat masuk untuk melihat produk, mengelola keranjang, dan membuat pesanan.' }}</p>
            </div>
        </div>

        <div class="login-card">
            <div>
                <span class="eyebrow">{{ $isAdmin ? 'Secure Access' : 'Email Access' }}</span>
                <h1>{{ $isAdmin ? 'Login Admin' : 'Login Customer' }}</h1>
                <p>{{ $isAdmin ? 'Gunakan email admin dan kata sandi, atau Google OAuth admin.' : 'Masuk dengan akun Google apa pun, atau gunakan email dan password customer.' }}</p>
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

            @if ($isAdmin || $googleConfigured)
                <div class="auth-divider"><span>{{ $isAdmin ? 'atau akun lokal' : 'atau email dan password' }}</span></div>
            @endif

            <form method="post" action="{{ $isAdmin ? route('admin.login.authenticate') : route('login.authenticate') }}">
                @csrf
                <label>Email
                    <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
                </label>
                <label>Password
                    <input type="password" name="password" autocomplete="current-password" required>
                </label>
                @if ($isAdmin)
                    <label class="checkline">
                        <input type="checkbox" name="remember" value="1">
                        Ingat saya
                    </label>
                @endif
                <button class="button {{ $isAdmin ? '' : 'primary' }}" type="submit">{{ $isAdmin ? 'Login Admin' : 'Masuk Customer' }}</button>
                @unless ($isAdmin)
                    <a class="button" href="{{ route('register') }}">Daftar Customer</a>
                @endunless
                <a class="button" href="{{ $isAdmin ? route('login') : route('admin.login') }}">
                    {{ $isAdmin ? 'Masuk sebagai Customer' : 'Login Admin' }}
                </a>
            </form>
        </div>
    </section>
@endsection
