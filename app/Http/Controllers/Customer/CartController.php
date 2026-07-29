<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        return view('customer.carts.index', [
            'carts' => $this->cartQuery($request)->latest('id')->get(),
        ]);
    }

    public function store(Request $request, Item $product): RedirectResponse
    {
        abort_if($product->status !== 'aktif', 404);

        $validated = $request->validate([
            'qty' => ['required', 'integer', 'min:1'],
        ]);

        $cart = Cart::query()->firstOrNew([
            'user_id' => $request->user()->id,
            'product_id' => $product->id,
        ]);

        $qty = (int) $validated['qty'] + (int) $cart->qty;

        if ($qty > $product->stock) {
            return back()->withErrors('Qty keranjang melebihi stok tersedia.');
        }

        $cart->fill([
            'qty' => $qty,
            'subtotal' => $qty * $product->price,
        ])->save();

        return redirect()->route('customer.carts.index')->with('status', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, Cart $cart): RedirectResponse
    {
        abort_unless($cart->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'qty' => ['required', 'integer', 'min:1'],
        ]);

        $cart->load('product');
        $qty = (int) $validated['qty'];

        if ($cart->product->status !== 'aktif' || $qty > $cart->product->stock) {
            return back()->withErrors('Qty keranjang melebihi stok tersedia.');
        }

        $cart->update([
            'qty' => $qty,
            'subtotal' => $qty * $cart->product->price,
        ]);

        return back()->with('status', 'Qty keranjang berhasil diperbarui.');
    }

    public function destroy(Request $request, Cart $cart): RedirectResponse
    {
        abort_unless($cart->user_id === $request->user()->id, 403);

        $cart->delete();

        return back()->with('status', 'Produk berhasil dihapus dari keranjang.');
    }

    private function cartQuery(Request $request)
    {
        return Cart::query()
            ->where('user_id', $request->user()->id)
            ->with('product');
    }
}
