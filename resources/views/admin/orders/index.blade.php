@extends('layout')

@section('content')
    <section class="toolbar">
        <div>
            <span class="eyebrow">Admin</span>
            <h1>Daftar Order</h1>
            <p>Filter order berdasarkan status pembayaran.</p>
        </div>
    </section>

    <section class="panel">
        <form class="filter-form" method="get" action="{{ route('admin.orders.index') }}">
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
                    <th>Invoice</th>
                    <th>Customer</th>
                    <th>Item</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td>
                            <strong>{{ $order->invoice_number }}</strong><br>
                            <span class="muted">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                        </td>
                        <td>{{ $order->user?->name ?: '-' }}</td>
                        <td>{{ $order->items_count }}</td>
                        <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        <td><x-status-badge :status="$order->status" /></td>
                        <td><a class="button" href="{{ route('admin.orders.show', $order) }}">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6">Belum ada order.</td></tr>
                @endforelse
            </tbody>
        </table>

        {{ $orders->links() }}
    </section>
@endsection
