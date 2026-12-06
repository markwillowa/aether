<?php

namespace App\Services\Payments;

use App\Models\AetherLicense;
use App\Models\AetherOrder;
use App\Models\AetherPayment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class OrderFulfillmentService
{
    /**
     * Record a verified payment, mark the order paid, and issue theme licenses idempotently.
     *
     * @param  array{
     *     verified: bool,
     *     status: string,
     *     transaction_id: ?string,
     *     amount_cents: int,
     *     currency: string,
     *     custom_id: ?string,
     *     raw: array<string, mixed>
     * }  $verification
     */
    public function fulfillVerifiedPayment(AetherOrder $order, string $gatewayOrderId, array $verification): AetherOrder
    {
        if (! ($verification['verified'] ?? false) || empty($verification['transaction_id'])) {
            throw new RuntimeException('Payment has not been verified as completed.');
        }

        if ($verification['amount_cents'] !== $order->total_cents
            || strtoupper($verification['currency']) !== strtoupper($order->currency)) {
            throw new RuntimeException('Verified payment amount or currency does not match order total.');
        }

        return DB::transaction(function () use ($order, $gatewayOrderId, $verification): AetherOrder {
            /** @var AetherOrder $lockedOrder */
            $lockedOrder = AetherOrder::query()
                ->with(['items.theme', 'items.license'])
                ->lockForUpdate()
                ->findOrFail($order->id);

            $transactionId = (string) $verification['transaction_id'];

            // Guard against duplicate transaction IDs across different orders
            $existingOther = AetherPayment::query()
                ->where('gateway_transaction_id', $transactionId)
                ->where('order_id', '!=', $lockedOrder->id)
                ->exists();

            if ($existingOther) {
                throw new RuntimeException('Duplicate gateway transaction ID detected.');
            }

            $payment = AetherPayment::query()
                ->where('order_id', $lockedOrder->id)
                ->where('gateway', $lockedOrder->payment_gateway)
                ->latest('id')
                ->first();

            if ($payment) {
                $payment->update([
                    'gateway_order_id' => $gatewayOrderId,
                    'gateway_transaction_id' => $transactionId,
                    'status' => 'completed',
                    'amount_cents' => $verification['amount_cents'],
                    'currency' => strtoupper($verification['currency']),
                    'raw_payload' => $verification['raw'],
                    'verified_at' => $payment->verified_at ?? now(),
                ]);
            } else {
                AetherPayment::query()->create([
                    'order_id' => $lockedOrder->id,
                    'gateway' => $lockedOrder->payment_gateway,
                    'gateway_order_id' => $gatewayOrderId,
                    'gateway_transaction_id' => $transactionId,
                    'idempotency_key' => $lockedOrder->order_number . '-' . Str::random(10),
                    'status' => 'completed',
                    'amount_cents' => $verification['amount_cents'],
                    'currency' => strtoupper($verification['currency']),
                    'raw_payload' => $verification['raw'],
                    'verified_at' => now(),
                ]);
            }

            if (! $lockedOrder->isPaid()) {
                $lockedOrder->update([
                    'status' => 'paid',
                    'gateway_order_id' => $gatewayOrderId,
                    'paid_at' => now(),
                ]);
            }

            foreach ($lockedOrder->items as $item) {
                if ($item->license !== null) {
                    continue;
                }

                $theme = $item->theme;

                AetherLicense::query()->create([
                    'license_key' => $this->generateUniqueLicenseKey(),
                    'user_id' => $lockedOrder->user_id,
                    'theme_id' => $item->theme_id,
                    'order_item_id' => $item->id,
                    'status' => 'active',
                    'allowed_installations' => $theme ? max(1, (int) $theme->allowed_installations) : 1,
                    'version_compatibility' => $theme?->aethercp_support ?? 'AetherCP 2.x+',
                    'purchased_at' => $lockedOrder->paid_at ?? now(),
                    'expires_at' => null,
                ]);
            }

            return $lockedOrder->fresh(['items.license', 'payments']);
        });
    }

    private function generateUniqueLicenseKey(): string
    {
        do {
            $segments = [];
            for ($i = 0; $i < 4; $i++) {
                $segments[] = strtoupper(Str::random(4));
            }
            $candidate = 'AETH-' . implode('-', $segments);
        } while (AetherLicense::query()->where('license_key', $candidate)->exists());

        return $candidate;
    }
}
