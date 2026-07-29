@extends('layout')

@section('content')
    @php
        $moduleFallback = asset(config('assets.fallbacks.laporan'));
        $moduleImage = filled(config('assets.images.laporan')) ? config('assets.images.laporan') : $moduleFallback;
    @endphp

    <section class="module-intro">
        <div class="module-copy">
            <span class="eyebrow">Analisis</span>
            <h1>Cetak Laporan</h1>
            <p>Ringkasan stok, dokumen laporan, grafik operasional, dan analisis data inventory untuk keputusan gudang.</p>
        </div>
        <div class="module-visual">
            <img src="{{ $moduleImage }}" alt="Ilustrasi laporan inventory" onerror="this.onerror=null;this.src='{{ $moduleFallback }}';">
        </div>
    </section>

    <div class="cards">
        <div class="card"><div class="metric">{{ $totalItems }}</div><div class="muted">Jenis barang</div></div>
        <div class="card"><div class="metric">{{ $totalStock }}</div><div class="muted">Total stok</div></div>
        <div class="card"><div class="metric {{ $lowStockCount ? 'danger' : '' }}">{{ $lowStockCount }}</div><div class="muted">Stok menipis</div></div>
    </div>

    <div class="actions">
        <a class="button primary" href="{{ route('laporan.csv') }}">Unduh CSV</a>
        <button class="button" onclick="window.print()">Cetak</button>
    </div>

    <section class="panel">
        <h2>Laporan Stok</h2>
        <table>
            <thead><tr><th>SKU</th><th>Nama</th><th>Kategori</th><th>Stok</th><th>Lokasi</th></tr></thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td>{{ $item->sku }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->category ?: '-' }}</td>
                        <td class="{{ $item->isLowStock() ? 'danger' : '' }}">{{ $item->stock }} / min {{ $item->minimum_stock }} {{ $item->unit }}</td>
                        <td>{{ $item->location ?: '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5">Belum ada barang untuk dilaporkan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>

    <section class="panel" style="margin-top:18px">
        <h2>Mutasi Terbaru</h2>
        <table>
            <thead><tr><th>Waktu</th><th>Barang</th><th>Jenis</th><th>Jumlah</th><th>Petugas</th></tr></thead>
            <tbody>
                @forelse ($movements as $movement)
                    <tr>
                        <td>{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $movement->item->name }}</td>
                        <td>{{ $movement->type === 'in' ? 'Masuk' : 'Keluar' }}</td>
                        <td>{{ $movement->quantity }}</td>
                        <td>{{ $movement->created_by ?: '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5">Belum ada mutasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection
