@extends('layout')

@section('content')
    <section class="toolbar">
        <div>
            <span class="eyebrow">Customer</span>
            <h1>Checkout</h1>
            <p>Periksa item dan pilih metode pembayaran.</p>
        </div>
        <a class="button" href="{{ route('customer.carts.index') }}">Kembali ke Keranjang</a>
    </section>

    <section class="grid">
        <div class="panel">
            <h2>Ringkasan Item</h2>
            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($carts as $cart)
                        <tr>
                            <td>{{ $cart->product->name }}</td>
                            <td>{{ $cart->qty }}</td>
                            <td>Rp {{ number_format($cart->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="toolbar" style="margin-top:16px;margin-bottom:0">
                <strong>Total</strong>
                <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
            </div>
        </div>

        <div class="panel">
            <h2>Pembayaran</h2>
            <form method="post" action="{{ route('customer.checkout.store') }}">
                @csrf
                <p class="muted">Pembayaran akan dibuka melalui DOKU Checkout sandbox. Setelah pembayaran berhasil, status order, notifikasi, stok, dan Barang Keluar admin akan diperbarui otomatis.</p>
                <button class="button primary" type="submit">Bayar dengan DOKU</button>
            </form>
        </div>
    </section>
@endsection
