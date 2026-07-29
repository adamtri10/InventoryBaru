<?php

namespace App\Services;

use App\Models\BarangKeluar;
use App\Models\Communication;
use App\Models\Item;
use App\Models\Order;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderPaymentService
{
    public function applyDokuStatus(Order $order, array $payload, ?string $notificationId = null): Order
    {
        $status = data_get($payload, 'transaction.status');

        if ($status === 'SUCCESS') {
            return $this->markPaid($order, 'DOKU', $payload, $notificationId);
        }

        if ($status === 'EXPIRED') {
            return $this->recordExpired($order, $payload, $notificationId);
        }

        return $this->recordDokuPayload($order, $payload, $notificationId);
    }

    public function markPaid(Order $order, ?string $source = null, array $notificationPayload = [], ?string $notificationId = null): Order
    {
        return DB::transaction(function () use ($order, $source, $notificationPayload, $notificationId): Order {
            $order = Order::query()
                ->whereKey($order->id)
                ->with(['user', 'items.product'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->status !== Order::STATUS_PAID) {
                foreach ($order->items as $orderItem) {
                    if (! $orderItem->product || $orderItem->qty > $orderItem->product->stock) {
                        throw ValidationException::withMessages([
                            'payment' => 'Stok produk '.$orderItem->product?->name.' tidak mencukupi.',
                        ]);
                    }
                }

                foreach ($order->items as $orderItem) {
                    $product = Item::query()->lockForUpdate()->findOrFail($orderItem->product_id);
                    $product->decrement('stock', $orderItem->qty);

                    StockMovement::query()->create([
                        'item_id' => $product->id,
                        'type' => 'out',
                        'quantity' => $orderItem->qty,
                        'description' => 'Order paid '.$order->invoice_number,
                        'created_by' => $source ?: 'DOKU',
                    ]);

                    $barangKeluar = BarangKeluar::query()->firstOrCreate(
                        ['order_item_id' => $orderItem->id],
                        [
                            'order_id' => $order->id,
                            'item_id' => $product->id,
                            'quantity' => $orderItem->qty,
                            'requester' => $order->user?->name,
                            'description' => 'Otomatis dari order '.$order->invoice_number,
                            'status' => BarangKeluar::STATUS_SELESAI,
                            'status_changed_at' => now(),
                            'created_by' => $source ?: 'DOKU',
                        ],
                    );

                    if ($barangKeluar->wasRecentlyCreated) {
                        $barangKeluar->activityLogs()->create([
                            'event' => 'status_changed',
                            'description' => 'Barang Keluar otomatis dibuat dari pembayaran order '.$order->invoice_number,
                            'properties' => [
                                'old_status' => null,
                                'new_status' => BarangKeluar::STATUS_SELESAI,
                                'order_id' => $order->id,
                            ],
                        ]);
                    }

                    $freshProduct = $product->fresh();
                    if ($freshProduct->isLowStock()) {
                        Communication::query()->create([
                            'item_id' => $freshProduct->id,
                            'type' => 'notification',
                            'subject' => 'Stok menipis: '.$freshProduct->name,
                            'body' => 'Stok '.$freshProduct->sku.' saat ini '.$freshProduct->stock.' '.$freshProduct->unit.', minimum '.$freshProduct->minimum_stock.'.',
                            'recipient' => 'Tim Gudang',
                        ]);
                    }
                }
            }

            $order->update([
                'status' => Order::STATUS_PAID,
                'paid_at' => $order->paid_at ?: now(),
                'doku_notification_id' => $notificationId ?: $order->doku_notification_id,
                'doku_notification_payload' => $notificationPayload ?: $order->doku_notification_payload,
            ]);

            if ($order->wasChanged('status')) {
                Communication::query()->create([
                    'type' => 'notification',
                    'subject' => 'Pembayaran DOKU berhasil: '.$order->invoice_number,
                    'body' => 'Pembayaran order '.$order->invoice_number.' sebesar Rp '.number_format($order->total, 0, ',', '.').' berhasil diterima dari DOKU.',
                    'recipient' => 'Admin',
                ]);
            }

            return $order->fresh(['items.product']);
        });
    }

    private function recordExpired(Order $order, array $payload, ?string $notificationId = null): Order
    {
        return DB::transaction(function () use ($order, $payload, $notificationId): Order {
            $order = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($order->status !== Order::STATUS_PAID) {
                $order->status = Order::STATUS_EXPIRED;
                $order->paid_at = null;
            }

            $order->doku_notification_id = $notificationId ?: $order->doku_notification_id;
            $order->doku_notification_payload = $payload ?: $order->doku_notification_payload;
            $order->save();

            return $order->fresh(['items.product']);
        });
    }

    private function recordDokuPayload(Order $order, array $payload, ?string $notificationId = null): Order
    {
        return DB::transaction(function () use ($order, $payload, $notificationId): Order {
            $order = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();

            $order->update([
                'doku_notification_id' => $notificationId ?: $order->doku_notification_id,
                'doku_notification_payload' => $payload ?: $order->doku_notification_payload,
            ]);

            return $order->fresh(['items.product']);
        });
    }
}
