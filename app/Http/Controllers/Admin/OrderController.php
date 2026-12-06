<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AetherLicense;
use App\Models\AetherOrder;
use App\Models\AetherPayment;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class OrderController extends Controller
{
    public function index(): View
    {
        return view('admin.orders.index', [
            'orders' => AetherOrder::query()
                ->with(['user', 'items.theme', 'payments'])
                ->latest('id')
                ->take(50)
                ->get(),
            'licenses' => AetherLicense::query()
                ->with(['user', 'theme'])
                ->latest('id')
                ->take(50)
                ->get(),
            'stats' => [
                'paid_orders' => AetherOrder::query()->where('status', 'paid')->count(),
                'revenue_cents' => (int) AetherOrder::query()->where('status', 'paid')->sum('total_cents'),
                'active_licenses' => AetherLicense::query()->where('status', 'active')->count(),
                'payments_verified' => AetherPayment::query()->whereNotNull('verified_at')->count(),
            ],
            'paypal' => [
                'mode' => config('services.paypal.mode', 'sandbox'),
                'configured' => filled(config('services.paypal.client_id')) && filled(config('services.paypal.client_secret')),
                'webhook_configured' => filled(config('services.paypal.webhook_id')),
                'currency' => config('services.paypal.currency', 'USD'),
            ],
        ]);
    }

    public function toggleLicense(AetherLicense $license): RedirectResponse
    {
        $license->update([
            'status' => $license->status === 'active' ? 'revoked' : 'active',
        ]);

        return redirect()->route('admin.orders.index')
            ->with('status', "License {$license->license_key} status updated to {$license->status}.");
    }
}
