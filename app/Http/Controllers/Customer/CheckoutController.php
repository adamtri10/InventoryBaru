<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Item;
use App\Models\Order;
use App\Services\DokuCheckoutService;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $carts = Cart::query()
            ->where('user_id', $request->user()->id)
            ->with('product')
            ->latest('id')
            ->get();

        if ($carts->isEmpty()) {
            return redirect()->route('customer.carts.index')->withErrors('Keranjang masih kosong.');
        }

        return view('customer.checkout.index', [
            'carts' => $carts,
            'total' => $carts->sum('subtotal'),
        ]);
    }

    public function store(Request $request, DokuCheckoutService $doku): RedirectResponse
    {
        if (! $doku->isConfigured()) {
            return back()->withErrors('Konfigurasi DOKU belum lengkap: '.implode(', ', $doku->missingConfigurationKeys()).'.');
        }

        $carts = Cart::query()
            ->where('user_id', $request->user()->id)
            ->get();

        if ($carts->isEmpty()) {
            throw ValidationException::withMessages(['cart' => 'Keranjang masih kosong.']);
        }

        $products = Item::query()
            ->whereIn('id', $carts->pluck('product_id'))
            ->get()
            ->keyBy('id');

        $total = 0;
        foreach ($carts as $cart) {
            $product = $products->get($cart->product_id);

            if (! $product || $product->status !== 'aktif' || $cart->qty > $product->stock) {
                throw ValidationException::withMessages([
                    'stock' => 'Stok produk '.($product?->name ?: 'yang dipilih').' tidak mencukupi.',
                ]);
            }

            $cart->subtotal = $cart->qty * $product->price;
            $total += $cart->subtotal;
        }

        $invoiceNumber = $this->invoiceNumber();

        $order = DB::transaction(function () use ($request, $carts, $products, $total, $invoiceNumber) {
            $order = Order::query()->create([
                'invoice_number' => $invoiceNumber,
                'user_id' => $request->user()->id,
                'total' => $total,
                'payment_method' => Order::PAYMENT_METHOD_DOKU,
                'status' => Order::STATUS_PENDING,
            ]);

            foreach ($carts as $cart) {
                $product = $products->get($cart->product_id);

                $order->items()->create([
                    'product_id' => $product->id,
                    'harga' => $product->price,
                    'qty' => $cart->qty,
                    'subtotal' => $cart->subtotal,
                ]);
            }

            Cart::query()->where('user_id', $request->user()->id)->delete();

            return $order;
        });

        try {
            $doku->createPayment($order);
        } catch (RequestException $exception) {
            Log::error('DOKU checkout request failed.', [
                'order_id' => $order->id,
                'invoice_number' => $order->invoice_number,
                'response' => $exception->response?->json(),
            ]);

            return redirect()->route('customer.orders.show', $order)
                ->withErrors('Order berhasil dibuat, tetapi pembayaran DOKU belum bisa dimulai. Silakan coba dari tombol Bayar dengan DOKU.');
        } catch (\Throwable $exception) {
            Log::error('DOKU checkout initialization failed.', [
                'order_id' => $order->id,
                'invoice_number' => $order->invoice_number,
                'message' => $exception->getMessage(),
            ]);

            return redirect()->route('customer.orders.show', $order)
                ->withErrors($exception->getMessage());
        }

        return redirect()->away($order->fresh()->doku_payment_url);
    }

    private function invoiceNumber(): string
    {
        do {
            $invoice = 'INV-'.now()->format('YmdHis').'-'.Str::upper(Str::random(5));
        } while (Order::query()->where('invoice_number', $invoice)->exists());

        return $invoice;
    }
}
