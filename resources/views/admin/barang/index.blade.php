@extends('layout')

@section('content')
    <section class="toolbar">
        <div>
            <span class="eyebrow">Admin</span>
            <h1>CRUD Barang</h1>
            <p>Kelola data produk, stok, status, harga, dan gambar Cloudinary.</p>
        </div>
        <a class="button primary" href="{{ route('admin.barang.create') }}">Tambah Barang</a>
    </section>

    <section class="panel">
        <form class="filter-form" method="get" action="{{ route('admin.barang.index') }}">
            <label>Search
                <input name="search" value="{{ request('search') }}" placeholder="Kode, nama, kategori">
            </label>
            <label>Status
                <select name="status">
                    <option value="">Semua</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </label>
            <button class="button" type="submit">Filter</button>
        </form>

        <table style="margin-top:14px">
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td>
                            <div class="table-product">
                                @if ($item->image)
                                    <img class="thumb" src="{{ $item->image }}" alt="{{ $item->name }}">
                                @endif
                                <div>
                                    <strong>{{ $item->name }}</strong><br>
                                    <span class="muted">{{ $item->sku }}</span>
                                </div>
                            </div>
                        </td>
                        <td>{{ $item->category ?: '-' }}</td>
                        <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td>{{ $item->stock }} {{ $item->unit }}</td>
                        <td><x-status-badge :status="$item->status" /></td>
                        <td>
                            <div class="actions compact">
                                <a class="button" href="{{ route('admin.barang.show', $item) }}">Detail</a>
                                <a class="button" href="{{ route('admin.barang.edit', $item) }}">Edit</a>
                                <form class="inline" method="post" action="{{ route('admin.barang.destroy', $item) }}" onsubmit="return confirm('Hapus barang ini?')">
                                    @csrf
                                    @method('delete')
                                    <button class="button" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">Belum ada barang.</td></tr>
                @endforelse
            </tbody>
        </table>

        {{ $items->links() }}
    </section>
@endsection
