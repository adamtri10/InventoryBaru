<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\DokuCheckoutService;
use App\Services\OrderPaymentService;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = Order::query()
            ->where('user_id', $request->user()->id)
            ->withCount('items')
            ->latest()
            ->paginate(10);

        return view('customer.orders.index', [
            'orders' => $orders,
        ]);
    }

    public function show(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        $order->load(['items.product']);

        return view('customer.orders.show', [
            'order' => $order,
        ]);
    }

    public function pay(Request $request, Order $order, DokuCheckoutService $doku): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        if ($order->status !== Order::STATUS_PENDING) {
            return redirect()->route('customer.orders.show', $order)
                ->withErrors('Order ini sudah tidak bisa dibayar ulang.');
        }

        if (! $doku->isConfigured()) {
            return redirect()->route('customer.orders.show', $order)
                ->withErrors('Konfigurasi DOKU belum lengkap: '.implode(', ', $doku->missingConfigurationKeys()).'.');
        }

        if (filled($order->doku_payment_url) && (! $order->doku_expired_at || $order->doku_expired_at->isFuture())) {
            return redirect()->away($order->doku_payment_url);
        }

        try {
            $doku->createPayment($order);
        } catch (RequestException $exception) {
            Log::error('DOKU checkout retry failed.', [
                'order_id' => $order->id,
                'invoice_number' => $order->invoice_number,
                'response' => $exception->response?->json(),
            ]);

            return redirect()->route('customer.orders.show', $order)
                ->withErrors('Pembayaran DOKU belum bisa dimulai. Silakan coba beberapa saat lagi.');
        } catch (\Throwable $exception) {
            Log::error('DOKU checkout retry initialization failed.', [
                'order_id' => $order->id,
                'invoice_number' => $order->invoice_number,
                'message' => $exception->getMessage(),
            ]);

            return redirect()->route('customer.orders.show', $order)
                ->withErrors($exception->getMessage());
        }

        return redirect()->away($order->fresh()->doku_payment_url);
    }

    public function syncPayment(Request $request, Order $order, DokuCheckoutService $doku, OrderPaymentService $payments): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        try {
            $payload = $doku->checkStatus($order);
            $payments->applyDokuStatus($order, $payload);
        } catch (ValidationException $exception) {
            return back()->withErrors($exception->errors());
        } catch (RequestException $exception) {
            Log::error('DOKU customer status check failed.', [
                'order_id' => $order->id,
                'invoice_number' => $order->invoice_number,
                'response' => $exception->response?->json(),
            ]);

            return back()->withErrors('Status pembayaran belum bisa dicek. Silakan coba beberapa saat lagi.');
        } catch (\Throwable $exception) {
            Log::error('DOKU customer status check initialization failed.', [
                'order_id' => $order->id,
                'invoice_number' => $order->invoice_number,
                'message' => $exception->getMessage(),
            ]);

            return back()->withErrors($exception->getMessage());
        }

        return back()->with('status', 'Status pembayaran berhasil disinkronkan dari DOKU.');
    }
}
