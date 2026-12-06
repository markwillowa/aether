@extends('admin.layouts.app')

@section('title', 'Orders & PayPal — Aether Admin')
@section('heading', 'Orders, PayPal & Licenses')

@section('content')
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-2xl border border-white/[0.08] bg-[#0F1219] p-5">
            <div class="text-xs font-medium text-slate-400">Paid Orders</div>
            <div class="mt-2 font-display text-2xl font-bold text-white">{{ $stats['paid_orders'] }}</div>
        </div>
        <div class="rounded-2xl border border-white/[0.08] bg-[#0F1219] p-5">
            <div class="text-xs font-medium text-slate-400">Verified Revenue</div>
            <div class="mt-2 font-display text-2xl font-bold text-emerald-300">${{ number_format($stats['revenue_cents'] / 100, 2) }} {{ $paypal['currency'] }}</div>
        </div>
        <div class="rounded-2xl border border-white/[0.08] bg-[#0F1219] p-5">
            <div class="text-xs font-medium text-slate-400">Active Licenses</div>
            <div class="mt-2 font-display text-2xl font-bold text-white">{{ $stats['active_licenses'] }}</div>
        </div>
        <div class="rounded-2xl border border-white/[0.08] bg-[#0F1219] p-5">
            <div class="text-xs font-medium text-slate-400">PayPal Gateway</div>
            <div class="mt-2 flex items-center gap-2">
                <span class="rounded-full border border-blue-400/30 bg-blue-500/15 px-2.5 py-0.5 font-mono text-xs uppercase text-blue-300">{{ $paypal['mode'] }}</span>
                <span class="text-xs {{ $paypal['configured'] ? 'text-emerald-300' : 'text-amber-300' }}">
                    {{ $paypal['configured'] ? 'Credentials Set' : 'Needs .env Keys' }}
                </span>
            </div>
        </div>
    </div>

    <div class="mt-6 rounded-2xl border border-white/[0.08] bg-[#0F1219] p-5 text-xs text-slate-300">
        <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
            <div>
                <span class="font-semibold text-white">PayPal Webhook Endpoint:</span>
                <code class="ml-1 rounded bg-black/40 px-2 py-0.5 font-mono text-blue-300">{{ route('webhooks.paypal') }}</code>
            </div>
            <span class="{{ $paypal['webhook_configured'] ? 'text-emerald-300' : 'text-amber-300' }}">
                Webhook ID: {{ $paypal['webhook_configured'] ? 'Configured' : 'Not set in .env (PAYPAL_WEBHOOK_ID)' }}
            </span>
        </div>
    </div>

    <div class="mt-8 rounded-2xl border border-white/[0.08] bg-[#0F1219] p-6">
        <h2 class="font-display text-base font-semibold text-white">Recent Orders &amp; PayPal Captures</h2>
        <div class="mt-4 overflow-x-auto">
            <table class="min-w-full divide-y divide-white/[0.07] text-left text-xs">
                <thead class="text-slate-400">
                    <tr>
                        <th class="pb-3">Order</th>
                        <th class="pb-3">Customer</th>
                        <th class="pb-3">Theme</th>
                        <th class="pb-3">Amount</th>
                        <th class="pb-3">PayPal Tx ID</th>
                        <th class="pb-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[0.06]">
                    @forelse ($orders as $order)
                        @php $payment = $order->payments->firstWhere('status', 'completed') ?? $order->payments->first(); @endphp
                        <tr>
                            <td class="py-3 font-mono text-white">{{ $order->order_number }}</td>
                            <td class="py-3 text-slate-300">{{ $order->user?->email }}</td>
                            <td class="py-3 text-slate-300">{{ $order->items->pluck('theme_name')->implode(', ') }}</td>
                            <td class="py-3 text-white">{{ $order->formattedTotal() }}</td>
                            <td class="py-3 font-mono text-slate-400">{{ $payment?->gateway_transaction_id ?? $order->gateway_order_id ?? '—' }}</td>
                            <td class="py-3">
                                <span class="rounded-full px-2 py-0.5 text-[11px] font-medium {{ $order->isPaid() ? 'bg-emerald-500/15 text-emerald-300' : 'bg-white/5 text-slate-300' }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-slate-500">No orders recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-8 rounded-2xl border border-white/[0.08] bg-[#0F1219] p-6">
        <h2 class="font-display text-base font-semibold text-white">Issued Licenses</h2>
        <div class="mt-4 overflow-x-auto">
            <table class="min-w-full divide-y divide-white/[0.07] text-left text-xs">
                <thead class="text-slate-400">
                    <tr>
                        <th class="pb-3">License Key</th>
                        <th class="pb-3">Customer</th>
                        <th class="pb-3">Theme</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[0.06]">
                    @forelse ($licenses as $license)
                        <tr>
                            <td class="py-3 font-mono text-blue-300">{{ $license->license_key }}</td>
                            <td class="py-3 text-slate-300">{{ $license->user?->email }}</td>
                            <td class="py-3 text-white">{{ $license->theme?->name }}</td>
                            <td class="py-3">
                                <span class="rounded-full px-2 py-0.5 text-[11px] font-medium {{ $license->status === 'active' ? 'bg-emerald-500/15 text-emerald-300' : 'bg-rose-500/15 text-rose-300' }}">
                                    {{ ucfirst($license->status) }}
                                </span>
                            </td>
                            <td class="py-3 text-right">
                                <form method="POST" action="{{ route('admin.licenses.toggle', $license) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="cursor-pointer rounded-lg border border-white/10 px-3 py-1 text-[11px] text-slate-200 hover:bg-white/5">
                                        {{ $license->status === 'active' ? 'Revoke' : 'Activate' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 text-center text-slate-500">No licenses issued yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
