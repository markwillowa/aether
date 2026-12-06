<?php

namespace App\Http\Controllers\Checkout;

use App\Http\Controllers\Controller;
use App\Models\AetherOrder;
use App\Models\AetherOrderItem;
use App\Models\AetherPayment;
use App\Models\AetherTheme;
use App\Services\Payments\OrderFulfillmentService;
use App\Services\Payments\PaymentGatewayManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class PayPalCheckoutController extends Controller
{
    public function create(Request $request, AetherTheme $theme, PaymentGatewayManager $gateways): RedirectResponse
    {
        $user = $request->user();

        if (! $theme->is_active) {
            abort(404);
        }

        if ($theme->isFree()) {
            return redirect()->route('themes.show', $theme)
                ->with('status', 'This theme is free and does not require payment.');
        }

        if ($user->activeLicenseFor($theme)) {
            return redirect()->route('customer.dashboard')
                ->with('status', "You already own an active license for {$theme->name}.");
        }

        $paypal = $gateways->driver('paypal');

        if (! $paypal->isConfigured()) {
            return redirect()->route('themes.show', $theme)
                ->withErrors(['payment' => 'PayPal credentials are not configured yet. Please add PAYPAL_CLIENT_ID and PAYPAL_CLIENT_SECRET in .env to test PayPal Sandbox checkout.']);
        }

        $order = DB::transaction(function () use ($user, $theme): AetherOrder {
            $orderNumber = 'AETH-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));

            $order = AetherOrder::query()->create([
                'order_number' => $orderNumber,
                'user_id' => $user->id,
                'status' => 'pending',
                'payment_gateway' => 'paypal',
                'currency' => $theme->currency ?: 'USD',
                'subtotal_cents' => $theme->price_cents,
                'total_cents' => $theme->price_cents,
            ]);

            AetherOrderItem::query()->create([
                'order_id' => $order->id,
                'theme_id' => $theme->id,
                'theme_name' => $theme->name,
                'theme_version' => $theme->version,
                'unit_price_cents' => $theme->price_cents,
                'quantity' => 1,
            ]);

            return $order;
        });

        try {
            $result = $paypal->createOrder(
                $order,
                route('checkout.paypal.return'),
                route('checkout.paypal.cancel', ['order' => $order->order_number])
            );

            $order->update(['gateway_order_id' => $result['gateway_order_id']]);

            AetherPayment::query()->create([
                'order_id' => $order->id,
                'gateway' => 'paypal',
                'gateway_order_id' => $result['gateway_order_id'],
                'idempotency_key' => $order->order_number . '-init',
                'status' => 'created',
                'amount_cents' => $order->total_cents,
                'currency' => $order->currency,
                'raw_payload' => $result['raw'],
            ]);

            return redirect()->away($result['approval_url']);
        } catch (Throwable $e) {
            $order->update(['status' => 'failed']);

            return redirect()->route('themes.show', $theme)
                ->withErrors(['payment' => 'Unable to start PayPal checkout: ' . $e->getMessage()]);
        }
    }

    public function return(
        Request $request,
        PaymentGatewayManager $gateways,
        OrderFulfillmentService $fulfillment
    ): RedirectResponse {
        $gatewayOrderId = trim((string) $request->query('token', ''));
        if ($gatewayOrderId === '') {
            return redirect()->route('themes.index')
                ->withErrors(['payment' => 'Missing PayPal order token.']);
        }

        $order = AetherOrder::query()
            ->where('gateway_order_id', $gatewayOrderId)
            ->where('user_id', $request->user()->id)
            ->first();

        if (! $order) {
            return redirect()->route('customer.dashboard')
                ->withErrors(['payment' => 'Order record not found for this account.']);
        }

        if ($order->isPaid()) {
            return redirect()->route('customer.dashboard')
                ->with('status', "Order {$order->order_number} is already verified. Your download is ready below.");
        }

        $paypal = $gateways->driver('paypal');

        try {
            $verification = $paypal->captureAndVerifyOrder($gatewayOrderId);

            if (! ($verification['verified'] ?? false)) {
                $order->update(['status' => 'failed']);

                return redirect()->route('customer.dashboard')
                    ->withErrors(['payment' => 'PayPal payment could not be verified as completed.']);
            }

            $fulfillment->fulfillVerifiedPayment($order, $gatewayOrderId, $verification);

            return redirect()->route('customer.dashboard')
                ->with('status', "Payment verified! License issued for order {$order->order_number}.");
        } catch (Throwable $e) {
            return redirect()->route('customer.dashboard')
                ->withErrors(['payment' => 'Payment verification error: ' . $e->getMessage()]);
        }
    }

    public function cancel(Request $request): RedirectResponse
    {
        $orderNumber = (string) $request->query('order', '');
        $gatewayOrderId = (string) $request->query('token', '');

        $order = AetherOrder::query()
            ->where('user_id', $request->user()->id)
            ->where('status', 'pending')
            ->when($orderNumber !== '', fn ($q) => $q->where('order_number', $orderNumber))
            ->when($orderNumber === '' && $gatewayOrderId !== '', fn ($q) => $q->where('gateway_order_id', $gatewayOrderId))
            ->with('items.theme')
            ->first();

        if ($order) {
            $order->update(['status' => 'cancelled']);
            $theme = $order->items->first()?->theme;

            if ($theme) {
                return redirect()->route('themes.show', $theme)
                    ->with('status', 'PayPal checkout was cancelled. No charges were made.');
            }
        }

        return redirect()->route('themes.index')
            ->with('status', 'PayPal checkout was cancelled.');
    }
}
