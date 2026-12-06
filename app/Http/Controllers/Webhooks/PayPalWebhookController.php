<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Models\AetherOrder;
use App\Services\Payments\OrderFulfillmentService;
use App\Services\Payments\PaymentGatewayManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class PayPalWebhookController extends Controller
{
    public function handle(
        Request $request,
        PaymentGatewayManager $gateways,
        OrderFulfillmentService $fulfillment
    ): JsonResponse {
        $paypal = $gateways->driver('paypal');
        $rawBody = $request->getContent();

        if (! $paypal->verifyWebhookSignature($request->headers->all(), $rawBody)) {
            return response()->json(['error' => 'Invalid PayPal webhook signature.'], 401);
        }

        $payload = json_decode($rawBody, true);
        if (! is_array($payload)) {
            return response()->json(['error' => 'Malformed JSON payload.'], 400);
        }

        $eventType = (string) ($payload['event_type'] ?? '');
        $resource = $payload['resource'] ?? [];

        if (! in_array($eventType, ['PAYMENT.CAPTURE.COMPLETED', 'CHECKOUT.ORDER.APPROVED'], true)) {
            return response()->json(['status' => 'ignored', 'event' => $eventType]);
        }

        $gatewayOrderId = (string) (
            $resource['supplementary_data']['related_ids']['order_id']
            ?? ($eventType === 'CHECKOUT.ORDER.APPROVED' ? ($resource['id'] ?? '') : '')
        );

        $customId = (string) ($resource['custom_id'] ?? $resource['purchase_units'][0]['custom_id'] ?? '');

        $order = AetherOrder::query()
            ->when($gatewayOrderId !== '', fn ($q) => $q->where('gateway_order_id', $gatewayOrderId))
            ->when($gatewayOrderId === '' && $customId !== '', fn ($q) => $q->where('order_number', $customId))
            ->first();

        if (! $order) {
            return response()->json(['status' => 'order_not_found'], 200);
        }

        if ($order->isPaid()) {
            return response()->json(['status' => 'already_fulfilled']);
        }

        try {
            $orderIdToVerify = $gatewayOrderId !== '' ? $gatewayOrderId : (string) $order->gateway_order_id;
            $verification = $paypal->captureAndVerifyOrder($orderIdToVerify);

            if (! ($verification['verified'] ?? false)) {
                return response()->json(['status' => 'verification_pending'], 202);
            }

            $fulfillment->fulfillVerifiedPayment($order, $orderIdToVerify, $verification);

            return response()->json(['status' => 'fulfilled']);
        } catch (Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }
}
