<?php

namespace App\Contracts;

use App\Models\AetherOrder;

interface PaymentGatewayInterface
{
    public function name(): string;

    public function isConfigured(): bool;

    /**
     * Create a checkout order on the external payment provider.
     *
     * @return array{gateway_order_id: string, approval_url: string, raw: array<string, mixed>}
     */
    public function createOrder(AetherOrder $order, string $returnUrl, string $cancelUrl): array;

    /**
     * Capture or retrieve and verify an order server-side.
     *
     * @return array{
     *     verified: bool,
     *     status: string,
     *     transaction_id: ?string,
     *     amount_cents: int,
     *     currency: string,
     *     custom_id: ?string,
     *     raw: array<string, mixed>
     * }
     */
    public function captureAndVerifyOrder(string $gatewayOrderId): array;

    /**
     * Verify an incoming webhook request signature server-side.
     *
     * @param  array<string, mixed>  $headers
     */
    public function verifyWebhookSignature(array $headers, string $rawBody): bool;
}
