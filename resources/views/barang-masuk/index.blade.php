@extends('layout')

@section('content')
    @php
        $badge = [
            'Menunggu' => 'bg-warning',
            'Diproses' => 'bg-primary',
            'Diterima' => 'bg-success',
            'Dibatalkan' => 'bg-danger',
        ];
        $moduleFallback = asset(config('assets.fallbacks.barang_masuk'));
        $moduleImage = filled(config('assets.images.barang_masuk')) ? config('assets.images.barang_masuk') : $moduleFallback;
    @endphp

    <section class="module-intro">
        <div class="module-copy">
            <span class="eyebrow">Barang Masuk</span>
            <h1>Monitoring Barang Masuk</h1>
            <p>Buat pengajuan barang masuk, pantau pemeriksaan petugas, dan terima stok saat transaksi sudah selesai.</p>
        </div>
        <div class="module-visual">
            <img src="{{ $moduleImage }}" alt="Monitoring status barang masuk" onerror="this.onerror=null;this.src='{{ $moduleFallback }}';">
        </div>
    </section>

    <section class="panel" style="margin-bottom:18px">
            <h2>Tambah Barang Masuk</h2>
            <form method="post" action="{{ route('barang-masuk.store') }}">
                @csrf
                <label>Barang
                    <select name="item_id" required>
                        <option value="">Pilih barang</option>
                        @foreach ($items as $item)
                            <option value="{{ $item->id }}" @selected(old('item_id') == $item->id)>
                                {{ $item->name }} ({{ $item->sku }})
                            </option>
                        @endforeach
                    </select>
                </label>
                <div class="row">
                    <label>Jumlah <input type="number" min="1" name="quantity" value="{{ old('quantity', 1) }}" required></label>
                    <label>Supplier <input name="supplier" value="{{ old('supplier') }}"></label>
                </div>
                <label>Catatan <textarea name="description">{{ old('description') }}</textarea></label>
                <button class="button primary" type="submit">Simpan Barang Masuk</button>
            </form>
    </section>

    <section class="panel">
        <div class="toolbar">
            <h2>Daftar Barang Masuk</h2>
            <form class="filter-form" method="get" action="{{ route('barang-masuk.index') }}">
                <label>Status
                    <select name="status">
                        <option value="">Semua Status</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" @selected($selectedStatus === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </label>
                <button class="button" type="submit">Filter</button>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Barang</th>
                    <th>Jumlah</th>
                    <th>Supplier</th>
                    <th>Status</th>
                    <th>Status Berubah</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($barangMasuk as $row)
                    <tr>
                        <td>{{ $row->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <strong>{{ $row->item->name }}</strong><br>
                            <span class="muted">{{ $row->item->sku }}</span>
                        </td>
                        <td>{{ $row->quantity }} {{ $row->item->unit }}</td>
                        <td>{{ $row->supplier ?: '-' }}</td>
                        <td><span class="badge {{ $badge[$row->status] ?? 'bg-primary' }}">{{ $row->status }}</span></td>
                        <td>{{ $row->status_changed_at?->format('d/m/Y H:i') ?: '-' }}</td>
                        <td>
                            <form class="inline" method="post" action="{{ route('barang-masuk.status', $row) }}">
                                @csrf
                                @method('patch')
                                <select name="status" aria-label="Ubah status">
                                    @foreach ($statuses as $status)
                                        <option value="{{ $status }}" @selected($row->status === $status)>{{ $status }}</option>
                                    @endforeach
                                </select>
                                <button class="button" type="submit">Ubah</button>
                                <a class="button" href="{{ route('barang-masuk.show', $row) }}">Detail</a>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">Belum ada transaksi barang masuk.</td></tr>
                @endforelse
            </tbody>
        </table>

        {{ $barangMasuk->links() }}
    </section>
@endsection
