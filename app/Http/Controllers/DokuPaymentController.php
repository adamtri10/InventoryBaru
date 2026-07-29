<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\DokuCheckoutService;
use App\Services\OrderPaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class DokuPaymentController extends Controller
{
    public function notification(Request $request, DokuCheckoutService $doku, OrderPaymentService $payments): JsonResponse
    {
        $rawBody = $request->getContent();
        $headers = $request->headers->all();

        if (! $doku->verifyNotification($rawBody, $headers, '/payments/doku/notification')) {
            Log::warning('DOKU notification rejected because signature verification failed.', [
                'invoice' => data_get($request->json()->all(), 'order.invoice_number'),
            ]);

            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $payload = $request->json()->all();
        $invoice = data_get($payload, 'order.invoice_number');
        $requestId = $doku->notificationRequestId($headers);

        if (! $invoice) {
            return response()->json(['message' => 'Invoice number is required'], 422);
        }

        $order = Order::query()->where('invoice_number', $invoice)->first();
        if (! $order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        if ($requestId && $order->doku_notification_id === $requestId) {
            return response()->json(['message' => 'Notification already processed']);
        }

        try {
            $payments->applyDokuStatus($order, $payload, $requestId);
        } catch (ValidationException $exception) {
            Log::error('DOKU payment could not be applied.', [
                'invoice' => $invoice,
                'errors' => $exception->errors(),
            ]);

            return response()->json([
                'message' => 'Payment notification could not be applied',
                'errors' => $exception->errors(),
            ], 422);
        }

        return response()->json(['message' => 'Payment notification processed']);
    }

    public function return(Request $request, DokuCheckoutService $doku, OrderPaymentService $payments): RedirectResponse
    {
        $invoice = $request->query('invoice');
        $order = $invoice ? Order::query()->where('invoice_number', $invoice)->first() : null;

        if (! $order) {
            return redirect()->route('login')->withErrors('Order DOKU tidak ditemukan.');
        }

        try {
            $payload = $doku->checkStatus($order);
            $payments->applyDokuStatus($order, $payload);
            $order->refresh();
        } catch (ValidationException $exception) {
            Log::error('DOKU return status could not be applied.', [
                'order_id' => $order->id,
                'invoice_number' => $order->invoice_number,
                'errors' => $exception->errors(),
            ]);
        } catch (\Throwable $exception) {
            Log::info('DOKU return status check skipped.', [
                'order_id' => $order->id,
                'invoice_number' => $order->invoice_number,
                'message' => $exception->getMessage(),
            ]);
        }

        if ($request->user()?->role === 'admin') {
            return redirect()->route('admin.orders.show', $order);
        }

        if ($request->user()?->id === $order->user_id) {
            return redirect()->route('customer.orders.show', $order)
                ->with('status', 'Pembayaran sedang diverifikasi. Status akan diperbarui setelah notifikasi DOKU diterima.');
        }

        return redirect()->route('login')
            ->with('status', 'Pembayaran sedang diverifikasi. Silakan login untuk melihat order.');
    }
}
