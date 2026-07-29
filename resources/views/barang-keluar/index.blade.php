@extends('layout')

@section('content')
    @php
        $badge = [
            'Menunggu Persetujuan' => 'bg-warning',
            'Disetujui' => 'bg-primary',
            'Ditolak' => 'bg-danger',
            'Selesai' => 'bg-success',
        ];
        $moduleFallback = asset(config('assets.fallbacks.barang_keluar'));
        $moduleImage = filled(config('assets.images.barang_keluar')) ? config('assets.images.barang_keluar') : $moduleFallback;
    @endphp

    <section class="module-intro">
        <div class="module-copy">
            <span class="eyebrow">Barang Keluar</span>
            <h1>Monitoring Barang Keluar</h1>
            <p>Buat permintaan barang keluar, kelola persetujuan, dan kurangi stok saat barang benar-benar keluar.</p>
        </div>
        <div class="module-visual">
            <img src="{{ $moduleImage }}" alt="Monitoring status barang keluar" onerror="this.onerror=null;this.src='{{ $moduleFallback }}';">
        </div>
    </section>

    <section class="panel" style="margin-bottom:18px">
            <h2>Tambah Barang Keluar</h2>
            <form method="post" action="{{ route('barang-keluar.store') }}">
                @csrf
                <label>Barang
                    <select name="item_id" required>
                        <option value="">Pilih barang</option>
                        @foreach ($items as $item)
                            <option value="{{ $item->id }}" @selected(old('item_id') == $item->id)>
                                {{ $item->name }} ({{ $item->sku }}) - stok {{ $item->stock }} {{ $item->unit }}
                            </option>
                        @endforeach
                    </select>
                </label>
                <div class="row">
                    <label>Jumlah <input type="number" min="1" name="quantity" value="{{ old('quantity', 1) }}" required></label>
                    <label>Pemohon <input name="requester" value="{{ old('requester') }}"></label>
                </div>
                <label>Catatan <textarea name="description">{{ old('description') }}</textarea></label>
                <button class="button primary" type="submit">Simpan Barang Keluar</button>
            </form>
    </section>

    <section class="panel">
        <div class="toolbar">
            <h2>Daftar Barang Keluar</h2>
            <form class="filter-form" method="get" action="{{ route('barang-keluar.index') }}">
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
                    <th>Pemohon</th>
                    <th>Status</th>
                    <th>Status Berubah</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($barangKeluar as $row)
                    <tr>
                        <td>{{ $row->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <strong>{{ $row->item->name }}</strong><br>
                            <span class="muted">{{ $row->item->sku }} / stok {{ $row->item->stock }} {{ $row->item->unit }}</span>
                        </td>
                        <td>{{ $row->quantity }} {{ $row->item->unit }}</td>
                        <td>
                            {{ $row->requester ?: '-' }}
                            @if ($row->order)
                                <br><span class="muted">{{ $row->order->invoice_number }}</span>
                            @endif
                        </td>
                        <td><span class="badge {{ $badge[$row->status] ?? 'bg-primary' }}">{{ $row->status }}</span></td>
                        <td>{{ $row->status_changed_at?->format('d/m/Y H:i') ?: '-' }}</td>
                        <td>
                            <form class="inline" method="post" action="{{ route('barang-keluar.status', $row) }}">
                                @csrf
                                @method('patch')
                                <select name="status" aria-label="Ubah status">
                                    @foreach ($statuses as $status)
                                        <option value="{{ $status }}" @selected($row->status === $status)>{{ $status }}</option>
                                    @endforeach
                                </select>
                                <button class="button" type="submit">Ubah</button>
                                <a class="button" href="{{ route('barang-keluar.show', $row) }}">Detail</a>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">Belum ada transaksi barang keluar.</td></tr>
                @endforelse
            </tbody>
        </table>

        {{ $barangKeluar->links() }}
    </section>
@endsection
