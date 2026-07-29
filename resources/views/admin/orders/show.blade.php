@extends('layout')

@section('content')
    <section class="toolbar">
        <div>
            <span class="eyebrow">Admin</span>
            <h1>{{ $order->invoice_number }}</h1>
            <p>Detail order customer dan item transaksi.</p>
        </div>
        <a class="button" href="{{ route('admin.orders.index') }}">Kembali</a>
    </section>

    <section class="panel">
        <div class="detail-list">
            <div class="detail-item"><div class="detail-label">Customer</div><div class="detail-value">{{ $order->user?->name ?: '-' }}</div></div>
            <div class="detail-item"><div class="detail-label">Email</div><div class="detail-value">{{ $order->user?->email ?: '-' }}</div></div>
            <div class="detail-item"><div class="detail-label">Status</div><div class="detail-value"><x-status-badge :status="$order->status" /></div></div>
            <div class="detail-item"><div class="detail-label">Total</div><div class="detail-value">Rp {{ number_format($order->total, 0, ',', '.') }}</div></div>
            <div class="detail-item"><div class="detail-label">Metode</div><div class="detail-value">{{ str_replace('_', ' ', ucfirst($order->payment_method)) }}</div></div>
            <div class="detail-item"><div class="detail-label">Referensi</div><div class="detail-value">{{ $order->payment_reference ?: '-' }}</div></div>
            <div class="detail-item"><div class="detail-label">DOKU Request</div><div class="detail-value">{{ $order->doku_request_id ?: '-' }}</div></div>
            <div class="detail-item"><div class="detail-label">DOKU Token</div><div class="detail-value">{{ $order->doku_token_id ?: '-' }}</div></div>
            <div class="detail-item"><div class="detail-label">Expired DOKU</div><div class="detail-value">{{ $order->doku_expired_at?->format('d/m/Y H:i') ?: '-' }}</div></div>
            <div class="detail-item"><div class="detail-label">Dibayar</div><div class="detail-value">{{ $order->paid_at?->format('d/m/Y H:i') ?: '-' }}</div></div>
        </div>

        <div class="inline" style="margin-top:14px">
            @if ($order->doku_payment_url)
                <a class="button" href="{{ $order->doku_payment_url }}" target="_blank" rel="noopener">Buka Link DOKU</a>
            @endif
            <form method="post" action="{{ route('admin.orders.sync-payment', $order) }}">
                @csrf
                <button class="button" type="submit">Cek Status DOKU</button>
            </form>
        </div>

        <form class="filter-form" method="post" action="{{ route('admin.orders.status', $order) }}" style="margin-top:18px">
            @csrf
            @method('PATCH')
            <label>Status
                <select name="status">
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(old('status', $order->status) === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </label>
            <button class="button" type="submit">Simpan Status</button>
        </form>

        <h2 style="margin-top:18px">Item Order</h2>
        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td>{{ $item->product?->name ?: 'Produk dihapus' }}</td>
                        <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td>{{ $item->qty }}</td>
                        <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
@endsection
