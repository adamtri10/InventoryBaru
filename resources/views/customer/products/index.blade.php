@extends('layout')

@section('content')
    <section class="toolbar">
        <div>
            <span class="eyebrow">Customer</span>
            <h1>Daftar Produk</h1>
            <p>Produk aktif yang dapat dilihat customer.</p>
        </div>
        <form class="filter-form" method="get" action="{{ route('customer.products.index') }}">
            <label>Search
                <input name="search" value="{{ request('search') }}" placeholder="Nama, kode, kategori">
            </label>
            <button class="button" type="submit">Cari</button>
        </form>
    </section>

    <section class="product-grid">
        @forelse ($items as $item)
            <x-product-card :item="$item" :route="route('customer.products.show', $item)" />
        @empty
            <div class="panel">Produk tidak ditemukan.</div>
        @endforelse
    </section>

    {{ $items->links() }}
@endsection
