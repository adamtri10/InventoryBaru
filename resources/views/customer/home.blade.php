@extends('layout')

@php
    $dashboardFallback = asset(config('assets.fallbacks.dashboard'));
    $dashboardImage = filled($images['dashboard'] ?? null) ? $images['dashboard'] : $dashboardFallback;
@endphp

@section('content')
    <section class="hero-banner">
        <img src="{{ $dashboardImage }}" alt="Daftar produk inventory" onerror="this.onerror=null;this.src='{{ $dashboardFallback }}';">
        <div class="hero-copy">
            <span class="eyebrow">Customer</span>
            <h1>Home Produk</h1>
            <p>Lihat barang aktif, masukkan ke keranjang, lalu checkout untuk membuat order.</p>
            <div class="actions">
                <a class="button primary" href="{{ route('customer.products.index') }}">Lihat Produk</a>
                <a class="button" href="{{ route('customer.carts.index') }}">Keranjang</a>
            </div>
        </div>
    </section>

    <section class="toolbar">
        <div>
            <span class="eyebrow">Produk Terbaru</span>
            <h2>Daftar Produk</h2>
        </div>
    </section>

    <section class="product-grid">
        @forelse ($items as $item)
            <x-product-card :item="$item" :route="route('customer.products.show', $item)" />
        @empty
            <div class="panel">Belum ada produk aktif.</div>
        @endforelse
    </section>
@endsection
