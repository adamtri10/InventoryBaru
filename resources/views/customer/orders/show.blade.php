@extends('layout')

@section('content')
    <section class="toolbar">
        <div>
            <span class="eyebrow">Detail Order</span>
            <h1>{{ $order->invoice_number }}</h1>
            <p>Dibuat {{ $order->created_at->format('d/m/Y H:i') }}</p>
        </div>
        <a class="button" href="{{ route('customer.orders.index') }}">Kembali</a>
    </section>

    <section class="panel">
        <div class="detail-list">
            <div class="detail-item"><div class="detail-label">Status</div><div class="detail-value"><x-status-badge :status="$order->status" /></div></div>
            <div class="detail-item"><div class="detail-label">Metode Pembayaran</div><div class="detail-value">{{ str_replace('_', ' ', ucfirst($order->payment_method)) }}</div></div>
            <div class="detail-item"><div class="detail-label">Referensi</div><div class="detail-value">{{ $order->payment_reference ?: '-' }}</div></div>
            <div class="detail-item"><div class="detail-label">Expired DOKU</div><div class="detail-value">{{ $order->doku_expired_at?->format('d/m/Y H:i') ?: '-' }}</div></div>
            <div class="detail-item"><div class="detail-label">Dibayar</div><div class="detail-value">{{ $order->paid_at?->format('d/m/Y H:i') ?: '-' }}</div></div>
        </div>

        @if ($order->status === \App\Models\Order::STATUS_PENDING)
            <div class="inline" style="margin-top:18px">
                <form method="post" action="{{ route('customer.orders.pay', $order) }}">
                    @csrf
                    <button class="button primary" type="submit">Bayar dengan DOKU</button>
                </form>
                <form method="post" action="{{ route('customer.orders.sync-payment', $order) }}">
                    @csrf
                    <button class="button" type="submit">Cek Status DOKU</button>
                </form>
            </div>
        @endif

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
        <div class="toolbar" style="margin-top:16px;margin-bottom:0">
            <strong>Total</strong>
            <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong>
        </div>
    </section>
@endsection
