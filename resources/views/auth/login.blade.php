@extends('layout')

@php
    $fallbackImage = asset(config('assets.fallbacks.login'));
    $image = filled($loginImage) ? $loginImage : $fallbackImage;
@endphp

@section('content')
    <section class="login-shell">
        <div class="login-visual">
            <img src="{{ $image }}" alt="Ilustrasi gudang dan inventory" onerror="this.onerror=null;this.src='{{ $fallbackImage }}';">
            <div class="login-visual-copy">
                <span class="eyebrow">Inventory Barang</span>
                <h1>Kelola stok, laporan, dan komunikasi gudang dalam satu sistem.</h1>
                <p>Masuk dengan akun Google untuk memantau pencatatan barang, laporan stok, dan notifikasi tim secara aman.</p>
            </div>
        </div>

        <div class="login-card">
            <div>
                <span class="eyebrow">Secure Access</span>
                <h1>Login</h1>
                <p>Gunakan Google OAuth untuk masuk ke dashboard inventory.</p>
            </div>

            @if ($googleConfigured)
                <a class="button primary google-button" href="{{ route('auth.google.redirect') }}">
                    <span class="google-mark">G</span>
                    Login dengan Google
                </a>
            @else
                <div class="status" style="margin:0;background:#fff8e1;border-color:#f2d27c;color:#7a4d00">
                    Google OAuth belum dikonfigurasi.
                </div>
            @endif

            <div class="auth-divider"><span>atau akun admin lokal</span></div>

            <form method="post" action="{{ route('login.authenticate') }}">
                @csrf
                <label>Email
                    <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
                </label>
                <label>Password
                    <input type="password" name="password" autocomplete="current-password" required>
                </label>
                <label class="checkline">
                    <input type="checkbox" name="remember" value="1">
                    Ingat saya
                </label>
                <button class="button" type="submit">Login Admin</button>
            </form>
        </div>
    </section>
@endsection
