@extends('layout')

@section('content')
    <section class="toolbar">
        <div>
            <span class="eyebrow">Detail Barang</span>
            <h1>{{ $item->name }}</h1>
            <p>{{ $item->sku }}</p>
        </div>
        <div class="actions">
            <a class="button" href="{{ route('admin.barang.edit', $item) }}">Edit</a>
            <a class="button" href="{{ route('admin.barang.index') }}">Kembali</a>
        </div>
    </section>

    <section class="grid">
        <div class="panel">
            @if ($item->image)
                <img class="detail-image" src="{{ $item->image }}" alt="{{ $item->name }}">
            @else
                <div class="detail-image empty">Tidak ada gambar</div>
            @endif
        </div>
        <div class="panel">
            <div class="detail-list">
                <div class="detail-item"><div class="detail-label">Kategori</div><div class="detail-value">{{ $item->category ?: '-' }}</div></div>
                <div class="detail-item"><div class="detail-label">Status</div><div class="detail-value"><x-status-badge :status="$item->status" /></div></div>
                <div class="detail-item"><div class="detail-label">Harga</div><div class="detail-value">Rp {{ number_format($item->price, 0, ',', '.') }}</div></div>
                <div class="detail-item"><div class="detail-label">Stok</div><div class="detail-value">{{ $item->stock }} {{ $item->unit }}</div></div>
                <div class="detail-item"><div class="detail-label">Berat</div><div class="detail-value">{{ number_format($item->weight, 0, ',', '.') }} gram</div></div>
                <div class="detail-item"><div class="detail-label">Dibuat</div><div class="detail-value">{{ $item->created_at?->format('d/m/Y H:i') }}</div></div>
            </div>
            <h2 style="margin-top:18px">Deskripsi</h2>
            <p>{{ $item->description ?: '-' }}</p>
        </div>
    </section>
@endsection
