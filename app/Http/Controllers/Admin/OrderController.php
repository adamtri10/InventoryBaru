<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\DokuCheckoutService;
use App\Services\OrderPaymentService;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = Order::query()
            ->with('user')
            ->withCount('items')
            ->when(
                $request->filled('status'),
                fn ($query) => $query->where('status', (string) $request->string('status')),
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'statuses' => Order::STATUSES,
        ]);
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'items.product']);

        return view('admin.orders.show', [
            'order' => $order,
            'statuses' => Order::STATUSES,
        ]);
    }

    public function updateStatus(Request $request, Order $order, OrderPaymentService $payments): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(Order::STATUSES)],
        ]);

        if ($order->status !== Order::STATUS_PAID && $validated['status'] === Order::STATUS_PAID) {
            $payments->markPaid($order, $request->user()?->name ?: 'Admin');

            return back()->with('status', 'Status order berhasil diperbarui dan Barang Keluar otomatis dicatat.');
        }

        DB::transaction(function () use ($request, $order, $validated): void {
            $order = Order::query()
                ->whereKey($order->id)
                ->with(['items.product'])
                ->lockForUpdate()
                ->firstOrFail();

            $previousStatus = $order->status;
            $nextStatus = $validated['status'];

            if ($previousStatus === Order::STATUS_PAID && $nextStatus !== Order::STATUS_PAID) {
                foreach ($order->items as $item) {
                    if (! $item->product) {
                        continue;
                    }

                    $item->product->increment('stock', $item->qty);
                    $item->product->movements()->create([
                        'type' => 'in',
                        'quantity' => $item->qty,
                        'description' => 'Pembatalan status paid order '.$order->invoice_number,
                        'created_by' => $request->user()?->name,
                    ]);
                }
            }

            $order->update([
                'status' => $nextStatus,
                'paid_at' => $nextStatus === Order::STATUS_PAID ? ($order->paid_at ?: now()) : null,
            ]);
        });

        return back()->with('status', 'Status order berhasil diperbarui.');
    }

    public function syncPayment(Order $order, DokuCheckoutService $doku, OrderPaymentService $payments): RedirectResponse
    {
        try {
            $payload = $doku->checkStatus($order);
            $payments->applyDokuStatus($order, $payload);
        } catch (ValidationException $exception) {
            return back()->withErrors($exception->errors());
        } catch (RequestException $exception) {
            Log::error('DOKU admin status check failed.', [
                'order_id' => $order->id,
                'invoice_number' => $order->invoice_number,
                'response' => $exception->response?->json(),
            ]);

            return back()->withErrors('Status pembayaran DOKU belum bisa dicek.');
        } catch (\Throwable $exception) {
            Log::error('DOKU admin status check initialization failed.', [
                'order_id' => $order->id,
                'invoice_number' => $order->invoice_number,
                'message' => $exception->getMessage(),
            ]);

            return back()->withErrors($exception->getMessage());
        }

        return back()->with('status', 'Status pembayaran berhasil disinkronkan dari DOKU.');
    }
}
