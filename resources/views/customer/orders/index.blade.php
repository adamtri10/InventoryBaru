@extends('layout')

@section('content')
    <section class="toolbar">
        <div>
            <span class="eyebrow">Customer</span>
            <h1>Riwayat Order</h1>
            <p>Daftar order yang pernah dibuat.</p>
        </div>
    </section>

    <section class="panel">
        <table>
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Tanggal</th>
                    <th>Item</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td><strong>{{ $order->invoice_number }}</strong></td>
                        <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $order->items_count }}</td>
                        <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        <td><x-status-badge :status="$order->status" /></td>
                        <td><a class="button" href="{{ route('customer.orders.show', $order) }}">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6">Belum ada order.</td></tr>
                @endforelse
            </tbody>
        </table>

        {{ $orders->links() }}
    </section>
@endsection
