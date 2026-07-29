@extends('layout')

@section('content')
    <section class="toolbar">
        <div>
            <span class="eyebrow">Admin</span>
            <h1>Data Customer</h1>
            <p>Customer terdaftar beserta ringkasan order.</p>
        </div>
        <form class="filter-form" method="get" action="{{ route('admin.customers.index') }}">
            <label>Search
                <input name="search" value="{{ request('search') }}" placeholder="Nama atau email">
            </label>
            <button class="button" type="submit">Cari</button>
        </form>
    </section>

    <section class="panel">
        <table>
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Email</th>
                    <th>Total Order</th>
                    <th>Total Belanja</th>
                    <th>Terdaftar</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($customers as $customer)
                    <tr>
                        <td><strong>{{ $customer->name }}</strong></td>
                        <td>{{ $customer->email }}</td>
                        <td>{{ $customer->orders_count }}</td>
                        <td>Rp {{ number_format($customer->total_belanja ?: 0, 0, ',', '.') }}</td>
                        <td>{{ $customer->created_at->format('d/m/Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5">Belum ada customer.</td></tr>
                @endforelse
            </tbody>
        </table>

        {{ $customers->links() }}
    </section>
@endsection
