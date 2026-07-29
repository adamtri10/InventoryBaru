<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class DokuCheckoutService
{
    private const PAYMENT_TARGET = '/checkout/v1/payment';
    private const STATUS_TARGET = '/orders/v1/status/';

    public function createPayment(Order $order): array
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Konfigurasi DOKU belum lengkap.');
        }

        $order->loadMissing(['user', 'items.product']);

        $requestId = (string) Str::uuid();
        $timestamp = now('UTC')->format('Y-m-d\TH:i:s\Z');
        $body = $this->paymentPayload($order);
        // DOKU verifies the SHA-256 digest against the exact bytes received.
        // Send the same JSON string used to create the signature; passing the
        // array to Laravel's HTTP client may serialize it differently.
        $jsonBody = json_encode($body, JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);

        $response = Http::withHeaders([
            'Client-Id' => config('services.doku.client_id'),
            'Request-Id' => $requestId,
            'Request-Timestamp' => $timestamp,
            'Signature' => $this->signature($requestId, $timestamp, self::PAYMENT_TARGET, $jsonBody),
        ])
            ->acceptJson()
            ->withBody($jsonBody)
            ->post(rtrim(config('services.doku.base_url'), '/').self::PAYMENT_TARGET)
            ->throw();

        $payload = $response->json();
        $payment = data_get($payload, 'response.payment', []);
        $responseOrder = data_get($payload, 'response.order', []);

        if (! filled($payment['url'] ?? null)) {
            throw new RuntimeException('DOKU tidak mengembalikan URL pembayaran.');
        }

        $order->update([
            'payment_method' => Order::PAYMENT_METHOD_DOKU,
            'payment_reference' => $payment['token_id'] ?? $order->payment_reference,
            'doku_request_id' => $requestId,
            'doku_session_id' => $responseOrder['session_id'] ?? null,
            'doku_token_id' => $payment['token_id'] ?? null,
            'doku_payment_url' => $payment['url'],
            'doku_expired_at' => $this->parseExpiredDate($payment['expired_date'] ?? null),
            'doku_response' => $payload,
        ]);

        return $payload;
    }

    public function checkStatus(Order $order): array
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Konfigurasi DOKU belum lengkap.');
        }

        $identifier = $order->invoice_number ?: $order->doku_request_id;
        if (! $identifier) {
            throw new RuntimeException('Invoice DOKU tidak ditemukan.');
        }

        $requestId = (string) Str::uuid();
        $timestamp = now('UTC')->format('Y-m-d\TH:i:s\Z');
        $target = self::STATUS_TARGET.rawurlencode($identifier);

        return Http::withHeaders([
            'Client-Id' => config('services.doku.client_id'),
            'Request-Id' => $requestId,
            'Request-Timestamp' => $timestamp,
            'Signature' => $this->signature($requestId, $timestamp, $target, ''),
        ])
            ->acceptJson()
            ->get(rtrim(config('services.doku.base_url'), '/').$target)
            ->throw()
            ->json();
    }

    public function verifyNotification(string $rawBody, array $headers, string $targetPath): bool
    {
        if (! $this->isConfigured()) {
            return false;
        }

        $clientId = $headers['client-id'][0] ?? $headers['Client-Id'][0] ?? null;
        $requestId = $headers['request-id'][0] ?? $headers['Request-Id'][0] ?? null;
        $timestamp = $headers['request-timestamp'][0] ?? $headers['Request-Timestamp'][0] ?? null;
        $signature = $headers['signature'][0] ?? $headers['Signature'][0] ?? null;

        if ($clientId !== config('services.doku.client_id') || ! $requestId || ! $timestamp || ! $signature) {
            return false;
        }

        return hash_equals(
            $this->signature($requestId, $timestamp, $targetPath, $rawBody),
            $signature,
        );
    }

    public function notificationRequestId(array $headers): ?string
    {
        return $headers['request-id'][0] ?? $headers['Request-Id'][0] ?? null;
    }

    public function isConfigured(): bool
    {
        return $this->missingConfigurationKeys() === [];
    }

    public function missingConfigurationKeys(): array
    {
        return array_keys(array_filter([
            'DOKU_CLIENT_ID' => blank(config('services.doku.client_id')),
            'DOKU_SECRET_KEY' => blank(config('services.doku.secret_key')),
            'DOKU_BASE_URL' => blank(config('services.doku.base_url')),
        ]));
    }

    private function paymentPayload(Order $order): array
    {
        $payload = [
            'order' => [
                'amount' => $order->total,
                'invoice_number' => $order->invoice_number,
                'currency' => 'IDR',
                'callback_url' => route('payments.doku.return', ['invoice' => $order->invoice_number]),
                'callback_url_result' => route('payments.doku.return', ['invoice' => $order->invoice_number]),
                'auto_redirect' => true,
                'line_items' => $order->items->map(fn ($item) => [
                    'id' => (string) $item->product_id,
                    'name' => $item->product?->name ?: 'Produk',
                    'quantity' => $item->qty,
                    'price' => $item->harga,
                    'sku' => $item->product?->sku ?: (string) $item->product_id,
                    'category' => $item->product?->category ?: 'retail',
                ])->values()->all(),
            ],
            'payment' => [
                'payment_due_date' => (int) config('services.doku.payment_due_date', 60),
            ],
            'customer' => [
                'id' => (string) $order->user_id,
                'name' => $order->user?->name ?: 'Customer',
                'email' => $order->user?->email,
            ],
            'additional_info' => [
                'override_notification_url' => route('payments.doku.notification'),
            ],
        ];

        $methods = config('services.doku.payment_method_types', []);
        if ($methods) {
            $payload['payment']['payment_method_types'] = $methods;
        }

        return $payload;
    }

    private function signature(string $requestId, string $timestamp, string $target, string $body): string
    {
        $digest = base64_encode(hash('sha256', $body, true));
        $component = implode("\n", [
            'Client-Id:'.config('services.doku.client_id'),
            'Request-Id:'.$requestId,
            'Request-Timestamp:'.$timestamp,
            'Request-Target:'.$target,
            'Digest:'.$digest,
        ]);

        return 'HMACSHA256='.base64_encode(hash_hmac('sha256', $component, config('services.doku.secret_key'), true));
    }

    private function parseExpiredDate(?string $value): ?string
    {
        if (! $value) {
            return null;
        }

        return rescue(
            fn () => \Carbon\Carbon::createFromFormat('YmdHis', $value, 'Asia/Jakarta')->timezone(config('app.timezone')),
            null,
            false,
        );
    }
}
