@extends('layout')

@section('content')
    <section class="toolbar">
        <div>
            <span class="eyebrow">Detail Produk</span>
            <h1>{{ $item->name }}</h1>
            <p>{{ $item->sku }}</p>
        </div>
        <a class="button" href="{{ route('customer.products.index') }}">Kembali</a>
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
                <div class="detail-item"><div class="detail-label">Harga</div><div class="detail-value">Rp {{ number_format($item->price, 0, ',', '.') }}</div></div>
                <div class="detail-item"><div class="detail-label">Stok</div><div class="detail-value">{{ $item->stock }} {{ $item->unit }}</div></div>
                <div class="detail-item"><div class="detail-label">Berat</div><div class="detail-value">{{ number_format($item->weight, 0, ',', '.') }} gram</div></div>
            </div>
            <h2 style="margin-top:18px">Deskripsi</h2>
            <p>{{ $item->description ?: '-' }}</p>
            <form method="post" action="{{ route('customer.carts.store', $item) }}" style="margin-top:18px">
                @csrf
                <div class="inline">
                    <label>Qty
                        <input type="number" name="qty" min="1" max="{{ $item->stock }}" value="1">
                    </label>
                    <button class="button primary" type="submit" @disabled($item->stock < 1)>Tambah ke Keranjang</button>
                </div>
            </form>
        </div>
    </section>
@endsection
