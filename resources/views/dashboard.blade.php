@extends('layout')

@php
    $dashboardFallback = asset(config('assets.fallbacks.dashboard'));
    $dashboardImage = filled($images['dashboard'] ?? null) ? $images['dashboard'] : $dashboardFallback;
@endphp

@section('content')
    <section class="hero-banner">
        <img src="{{ $dashboardImage }}" alt="Inventory management dashboard" onerror="this.onerror=null;this.src='{{ $dashboardFallback }}';">
        <div class="hero-copy">
            <span class="eyebrow">Dashboard</span>
            <h1>Inventory Barang</h1>
            <p>Sistem terpadu untuk pencatatan barang, pemantauan stok, laporan, dan komunikasi operasional gudang.</p>
        </div>
    </section>

    <section class="cards">
        <div class="card">
            <span class="eyebrow">Admin</span>
            <div class="metric">{{ $adminStats['total_barang'] }}</div>
            <p>Total Barang</p>
        </div>
        <div class="card">
            <span class="eyebrow">Admin</span>
            <div class="metric">{{ $adminStats['total_customer'] }}</div>
            <p>Total Customer</p>
        </div>
        <div class="card">
            <span class="eyebrow">Admin</span>
            <div class="metric">{{ $adminStats['total_order'] }}</div>
            <p>Total Order</p>
        </div>
        <div class="card">
            <span class="eyebrow">Admin</span>
            <div class="metric">{{ $adminStats['order_pending'] }}</div>
            <p>Order Pending</p>
        </div>
        <div class="card">
            <span class="eyebrow">Barang Masuk</span>
            <div class="metric">{{ $statusStats['barang_masuk_menunggu'] }}</div>
            <p>Menunggu</p>
        </div>
        <div class="card">
            <span class="eyebrow">Barang Masuk</span>
            <div class="metric">{{ $statusStats['barang_masuk_diterima'] }}</div>
            <p>Diterima</p>
        </div>
        <div class="card">
            <span class="eyebrow">Barang Keluar</span>
            <div class="metric">{{ $statusStats['barang_keluar_menunggu_persetujuan'] }}</div>
            <p>Menunggu Persetujuan</p>
        </div>
        <div class="card">
            <span class="eyebrow">Barang Keluar</span>
            <div class="metric">{{ $statusStats['barang_keluar_selesai'] }}</div>
            <p>Selesai</p>
        </div>
    </section>

    <section class="feature-grid">
        <x-feature-card
            title="CRUD Barang"
            description="Tambah, edit, hapus, cari, filter, dan kelola gambar produk."
            :image="$images['pencatatan'] ?? null"
            route="admin.barang.index"
        />
        <x-feature-card
            title="Daftar Order"
            description="Pantau transaksi customer, status pembayaran, dan detail item order."
            :image="$images['laporan'] ?? null"
            route="admin.orders.index"
        />
        <x-feature-card
            title="Data Customer"
            description="Lihat customer terdaftar beserta jumlah order dan total belanja."
            :image="$images['dashboard'] ?? null"
            route="admin.customers.index"
        />
        <x-feature-card
            title="Pencatatan Barang"
            description="Kelola master barang, stok masuk, stok keluar, barcode, dan catatan mutasi harian."
            :image="$images['pencatatan'] ?? null"
            route="pencatatan.index"
        />
        <x-feature-card
            title="Barang Masuk"
            description="Pantau status barang masuk dari menunggu, diproses, diterima, hingga dibatalkan."
            :image="$images['barang_masuk'] ?? null"
            route="barang-masuk.index"
        />
        <x-feature-card
            title="Barang Keluar"
            description="Kelola persetujuan barang keluar sampai transaksi selesai dan stok berkurang."
            :image="$images['barang_keluar'] ?? null"
            route="barang-keluar.index"
        />
        <x-feature-card
            title="Cetak Laporan"
            description="Lihat ringkasan stok, grafik operasional, analisis inventory, dan unduh laporan CSV."
            :image="$images['laporan'] ?? null"
            route="laporan.index"
        />
        <x-feature-card
            title="Notifikasi & Komunikasi"
            description="Pantau notifikasi stok menipis, pesan koordinasi, dan komunikasi antar pengguna."
            :image="$images['notifikasi'] ?? null"
            route="komunikasi.index"
        />
    </section>
@endsection
