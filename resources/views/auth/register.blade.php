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
                <span class="eyebrow">Customer</span>
                <h1>Temukan produk gudang yang tersedia.</h1>
                <p>Akun customer dapat melihat produk, mengelola keranjang, checkout, dan memantau riwayat order.</p>
            </div>
        </div>

        <div class="login-card">
            <div>
                <span class="eyebrow">Registrasi</span>
                <h1>Buat Akun</h1>
                <p>Daftar sebagai customer untuk mulai membuat pesanan.</p>
            </div>

            <form method="post" action="{{ route('register.store') }}">
                @csrf
                <label>Nama
                    <input name="name" value="{{ old('name') }}" autocomplete="name" required>
                </label>
                <label>Email
                    <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
                </label>
                <label>Password
                    <input type="password" name="password" autocomplete="new-password" required>
                </label>
                <label>Konfirmasi Password
                    <input type="password" name="password_confirmation" autocomplete="new-password" required>
                </label>
                <button class="button primary" type="submit">Daftar Customer</button>
                <a class="button" href="{{ route('login') }}">Kembali Login</a>
            </form>
        </div>
    </section>
@endsection
