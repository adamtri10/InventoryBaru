@extends('layout')

@section('content')
    <section class="toolbar">
        <div>
            <span class="eyebrow">Customer</span>
            <h1>Keranjang</h1>
            <p>Update qty atau hapus produk sebelum checkout.</p>
        </div>
        <div class="actions compact">
            <a class="button" href="{{ route('customer.products.index') }}">Tambah Produk</a>
            @if ($carts->isNotEmpty())
                <a class="button primary" href="{{ route('customer.checkout.index') }}">Checkout</a>
            @endif
        </div>
    </section>

    <section class="panel">
        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($carts as $cart)
                    <tr>
                        <td>
                            <div class="table-product">
                                @if ($cart->product->image)
                                    <img class="thumb" src="{{ $cart->product->image }}" alt="{{ $cart->product->name }}">
                                @endif
                                <div>
                                    <strong>{{ $cart->product->name }}</strong><br>
                                    <span class="muted">Stok {{ $cart->product->stock }} {{ $cart->product->unit }}</span>
                                </div>
                            </div>
                        </td>
                        <td>Rp {{ number_format($cart->product->price, 0, ',', '.') }}</td>
                        <td>
                            <form method="post" action="{{ route('customer.carts.update', $cart) }}">
                                @csrf
                                @method('patch')
                                <div class="inline">
                                    <input type="number" name="qty" min="1" max="{{ $cart->product->stock }}" value="{{ $cart->qty }}" style="max-width:100px">
                                    <button class="button" type="submit">Update</button>
                                </div>
                            </form>
                        </td>
                        <td>Rp {{ number_format($cart->subtotal, 0, ',', '.') }}</td>
                        <td>
                            <form method="post" action="{{ route('customer.carts.destroy', $cart) }}" onsubmit="return confirm('Hapus produk dari keranjang?')">
                                @csrf
                                @method('delete')
                                <button class="button" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">Keranjang masih kosong.</td></tr>
                @endforelse
            </tbody>
        </table>

        @if ($carts->isNotEmpty())
            <div class="toolbar" style="margin-top:16px;margin-bottom:0">
                <strong>Total</strong>
                <strong>Rp {{ number_format($carts->sum('subtotal'), 0, ',', '.') }}</strong>
            </div>
        @endif
    </section>
@endsection
