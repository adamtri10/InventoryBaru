@extends('layout')

@section('content')
    @php
        $moduleFallback = asset(config('assets.fallbacks.pencatatan'));
        $moduleImage = filled(config('assets.images.pencatatan')) ? config('assets.images.pencatatan') : $moduleFallback;
    @endphp

    <section class="module-intro">
        <div class="module-copy">
            <span class="eyebrow">Pencatatan</span>
            <h1>Pencatatan Barang</h1>
            <p>Kelola master barang, aktivitas stok masuk, stok keluar, barcode, clipboard inventory, dan histori mutasi gudang.</p>
        </div>
        <div class="module-visual">
            <img src="{{ $moduleImage }}" alt="Ilustrasi pencatatan barang" onerror="this.onerror=null;this.src='{{ $moduleFallback }}';">
        </div>
    </section>

    <section class="grid">
        <div class="panel">
            <h2>Tambah Barang</h2>
            <form method="post" action="{{ route('pencatatan.store') }}">
                @csrf
                <div class="row">
                    <label>SKU <input name="sku" value="{{ old('sku') }}" required></label>
                    <label>Nama <input name="name" value="{{ old('name') }}" required></label>
                </div>
                <div class="row">
                    <label>Kategori <input name="category" value="{{ old('category') }}"></label>
                    <label>Satuan <input name="unit" value="{{ old('unit', 'pcs') }}" required></label>
                </div>
                <div class="row">
                    <label>Stok Awal <input type="number" min="0" name="stock" value="{{ old('stock', 0) }}" required></label>
                    <label>Minimum Stok <input type="number" min="0" name="minimum_stock" value="{{ old('minimum_stock', 5) }}" required></label>
                </div>
                <label>Lokasi <input name="location" value="{{ old('location') }}"></label>
                <button class="button primary" type="submit">Simpan Barang</button>
            </form>
        </div>

        <div class="panel">
            <h2>Daftar Barang</h2>
            <table>
                <thead>
                    <tr>
                        <th>Barang</th>
                        <th>Stok</th>
                        <th>Mutasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td>
                                <strong>{{ $item->name }}</strong><br>
                                <span class="muted">{{ $item->sku }} / {{ $item->category ?: '-' }} / {{ $item->location ?: '-' }}</span>
                            </td>
                            <td>
                                <span class="{{ $item->isLowStock() ? 'danger' : '' }}">{{ $item->stock }} {{ $item->unit }}</span><br>
                                <span class="muted">Min. {{ $item->minimum_stock }}</span>
                            </td>
                            <td>
                                <form class="inline" method="post" action="{{ route('pencatatan.movement', $item) }}">
                                    @csrf
                                    <select name="type" aria-label="Jenis mutasi">
                                        <option value="in">Masuk</option>
                                        <option value="out">Keluar</option>
                                    </select>
                                    <input type="number" min="1" name="quantity" value="1" aria-label="Jumlah">
                                    <input name="description" placeholder="Catatan" aria-label="Catatan">
                                    <button class="button" type="submit">Simpan</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3">Belum ada barang.</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $items->links() }}
        </div>
    </section>

    <section class="panel" style="margin-top:18px">
        <h2>Mutasi Terakhir</h2>
        <table>
            <thead><tr><th>Waktu</th><th>Barang</th><th>Jenis</th><th>Jumlah</th><th>Catatan</th></tr></thead>
            <tbody>
                @forelse ($movements as $movement)
                    <tr>
                        <td>{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $movement->item->name }}</td>
                        <td><span class="pill">{{ $movement->type === 'in' ? 'Masuk' : 'Keluar' }}</span></td>
                        <td>{{ $movement->quantity }}</td>
                        <td>{{ $movement->description ?: '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5">Belum ada mutasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection
