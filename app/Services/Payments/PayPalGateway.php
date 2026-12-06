<?php

namespace App\Services\Payments;

use App\Contracts\PaymentGatewayInterface;
use App\Models\AetherOrder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class PayPalGateway implements PaymentGatewayInterface
{
    public function name(): string
    {
        return 'paypal';
    }

    public function mode(): string
    {
        return config('services.paypal.mode', 'sandbox') === 'live' ? 'live' : 'sandbox';
    }

    public function isConfigured(): bool
    {
        return filled(config('services.paypal.client_id'))
            && filled(config('services.paypal.client_secret'));
    }

    public function baseUrl(): string
    {
        return $this->mode() === 'live'
            ? 'https://api-m.paypal.com'
            : 'https://api-m.sandbox.paypal.com';
    }

    public function createOrder(AetherOrder $order, string $returnUrl, string $cancelUrl): array
    {
        $order->loadMissing('items');
        $token = $this->getAccessToken();

        $amountValue = number_format($order->total_cents / 100, 2, '.', '');
        $description = $order->items->pluck('theme_name')->implode(', ') ?: 'Aether Theme Purchase';

        $response = Http::withToken($token)
            ->acceptJson()
            ->post($this->baseUrl() . '/v2/checkout/orders', [
                'intent' => 'CAPTURE',
                'purchase_units' => [
                    [
                        'reference_id' => $order->order_number,
                        'custom_id' => $order->order_number,
                        'invoice_id' => $order->order_number,
                        'description' => mb_substr('Aether Theme: ' . $description, 0, 127),
                        'amount' => [
                            'currency_code' => $order->currency,
                            'value' => $amountValue,
                        ],
                    ],
                ],
                'application_context' => [
                    'brand_name' => 'Aether',
                    'landing_page' => 'LOGIN',
                    'shipping_preference' => 'NO_SHIPPING',
                    'user_action' => 'PAY_NOW',
                    'return_url' => $returnUrl,
                    'cancel_url' => $cancelUrl,
                ],
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('PayPal order creation failed: ' . $response->body());
        }

        $payload = $response->json();
        $approvalUrl = collect($payload['links'] ?? [])
            ->firstWhere('rel', 'approve')['href'] ?? '';

        if (empty($payload['id']) || $approvalUrl === '') {
            throw new RuntimeException('PayPal did not return an order ID and approval URL.');
        }

        return [
            'gateway_order_id' => (string) $payload['id'],
            'approval_url' => (string) $approvalUrl,
            'raw' => is_array($payload) ? $payload : [],
        ];
    }

    public function captureAndVerifyOrder(string $gatewayOrderId): array
    {
        $token = $this->getAccessToken();

        $response = Http::withToken($token)
            ->acceptJson()
            ->withBody('{}', 'application/json')
            ->post($this->baseUrl() . "/v2/checkout/orders/{$gatewayOrderId}/capture");

        if ($response->status() === 422 && str_contains($response->body(), 'ORDER_ALREADY_CAPTURED')) {
            $response = Http::withToken($token)
                ->acceptJson()
                ->get($this->baseUrl() . "/v2/checkout/orders/{$gatewayOrderId}");
        }

        if (! $response->successful()) {
            throw new RuntimeException('PayPal verification failed: ' . $response->body());
        }

        $payload = $response->json();
        $unit = $payload['purchase_units'][0] ?? [];
        $capture = $unit['payments']['captures'][0] ?? null;

        $captureStatus = (string) ($capture['status'] ?? $payload['status'] ?? '');
        $amountValue = (string) ($capture['amount']['value'] ?? $unit['amount']['value'] ?? '0');
        $currency = (string) ($capture['amount']['currency_code'] ?? $unit['amount']['currency_code'] ?? 'USD');
        $transactionId = isset($capture['id']) ? (string) $capture['id'] : null;
        $customId = isset($capture['custom_id'])
            ? (string) $capture['custom_id']
            : (isset($unit['custom_id']) ? (string) $unit['custom_id'] : null);

        return [
            'verified' => $captureStatus === 'COMPLETED' && $transactionId !== null,
            'status' => $captureStatus,
            'transaction_id' => $transactionId,
            'amount_cents' => (int) round(((float) $amountValue) * 100),
            'currency' => strtoupper($currency),
            'custom_id' => $customId,
            'raw' => is_array($payload) ? $payload : [],
        ];
    }

    public function verifyWebhookSignature(array $headers, string $rawBody): bool
    {
        $webhookId = (string) config('services.paypal.webhook_id');
        if ($webhookId === '' || ! $this->isConfigured()) {
            return false;
        }

        $normalized = [];
        foreach ($headers as $key => $value) {
            $normalized[strtolower((string) $key)] = is_array($value) ? ($value[0] ?? '') : (string) $value;
        }

        $required = [
            'paypal-auth-algo',
            'paypal-cert-url',
            'paypal-transmission-id',
            'paypal-transmission-sig',
            'paypal-transmission-time',
        ];

        foreach ($required as $header) {
            if (empty($normalized[$header])) {
                return false;
            }
        }

        $event = json_decode($rawBody, true);
        if (! is_array($event)) {
            return false;
        }

        $token = $this->getAccessToken();

        $response = Http::withToken($token)
            ->acceptJson()
            ->post($this->baseUrl() . '/v1/notifications/verify-webhook-signature', [
                'auth_algo' => $normalized['paypal-auth-algo'],
                'cert_url' => $normalized['paypal-cert-url'],
                'transmission_id' => $normalized['paypal-transmission-id'],
                'transmission_sig' => $normalized['paypal-transmission-sig'],
                'transmission_time' => $normalized['paypal-transmission-time'],
                'webhook_id' => $webhookId,
                'webhook_event' => $event,
            ]);

        if (! $response->successful()) {
            return false;
        }

        return ($response->json('verification_status') ?? '') === 'SUCCESS';
    }

    private function getAccessToken(): string
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('PayPal credentials are not configured.');
        }

        $cacheKey = 'aether.paypal.oauth.' . $this->mode();

        return Cache::remember($cacheKey, now()->addMinutes(45), function (): string {
            $response = Http::withBasicAuth(
                (string) config('services.paypal.client_id'),
                (string) config('services.paypal.client_secret')
            )
                ->asForm()
                ->acceptJson()
                ->post($this->baseUrl() . '/v1/oauth2/token', [
                    'grant_type' => 'client_credentials',
                ]);

            if (! $response->successful() || empty($response->json('access_token'))) {
                throw new RuntimeException('Unable to obtain PayPal access token.');
            }

            return (string) $response->json('access_token');
        });
    }
}
