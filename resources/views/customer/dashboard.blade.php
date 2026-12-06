@extends('layouts.app')

@section('title', 'Customer Dashboard — Aether')

@section('content')
    <section class="bg-[#08090D] py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-4 border-b border-white/[0.07] pb-6 sm:flex-row sm:items-center">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-widest text-blue-400">Customer Portal</span>
                    <h1 class="mt-1 font-display text-2xl font-bold text-white sm:text-3xl">Welcome, {{ $user->name }}</h1>
                    <p class="mt-1 text-sm text-slate-400">{{ $user->email }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('themes.index') }}" class="rounded-xl border border-white/15 bg-white/[0.03] px-4 py-2 text-xs font-semibold text-white hover:bg-white/[0.07]">
                        Browse Marketplace
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="cursor-pointer rounded-xl border border-white/10 px-4 py-2 text-xs font-medium text-slate-300 hover:bg-white/5">
                            Sign Out
                        </button>
                    </form>
                </div>
            </div>

            @if (session('status'))
                <div class="mt-6 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-6 rounded-xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- Purchased Themes & Licenses --}}
            <div class="mt-8">
                <h2 class="font-display text-lg font-semibold text-white">Purchased Themes &amp; Licenses</h2>
                <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2">
                    @forelse ($licenses as $license)
                        <div class="rounded-2xl border border-white/[0.08] bg-[#0F1219] p-5">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <h3 class="font-display text-base font-bold text-white">{{ $license->theme?->name ?? 'Theme' }}</h3>
                                    <div class="mt-1 font-mono text-xs text-blue-300">{{ $license->license_key }}</div>
                                </div>
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $license->isActive() ? 'border border-emerald-400/30 bg-emerald-500/15 text-emerald-300' : 'border border-rose-400/30 bg-rose-500/15 text-rose-300' }}">
                                    {{ ucfirst($license->status) }}
                                </span>
                            </div>

                            <div class="mt-4 grid grid-cols-3 gap-2 text-xs text-slate-400">
                                <div>
                                    <div class="text-slate-500">Purchased</div>
                                    <div class="mt-0.5 text-slate-200">{{ $license->purchased_at?->format('M d, Y') }}</div>
                                </div>
                                <div>
                                    <div class="text-slate-500">Compatibility</div>
                                    <div class="mt-0.5 font-mono text-slate-200">{{ $license->version_compatibility }}</div>
                                </div>
                                <div>
                                    <div class="text-slate-500">Installs</div>
                                    <div class="mt-0.5 text-slate-200">{{ $license->allowed_installations }} server(s)</div>
                                </div>
                            </div>

                            @if ($license->theme && $license->isActive())
                                <div class="mt-4 flex items-center gap-3 border-t border-white/[0.07] pt-4">
                                    <a href="{{ route('themes.download', $license->theme) }}" class="rounded-xl bg-gradient-to-r from-violet-600 to-blue-600 px-4 py-2 text-xs font-semibold text-white hover:brightness-110">
                                        Download Package ({{ $license->theme->version }})
                                    </a>
                                    <a href="{{ route('themes.show', $license->theme) }}" class="text-xs text-slate-400 hover:text-white">
                                        Install Guide &rarr;
                                    </a>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="rounded-2xl border border-white/[0.08] bg-[#0F1219] p-6 text-sm text-slate-400 md:col-span-2">
                            You have not purchased any premium themes yet. <a href="{{ route('themes.index') }}" class="text-blue-300 hover:underline">Explore the Theme Marketplace</a>.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Order History & Download Logs --}}
            <div class="mt-10 grid grid-cols-1 gap-6 lg:grid-cols-12">
                <div class="rounded-2xl border border-white/[0.08] bg-[#0F1219] p-6 lg:col-span-7">
                    <h2 class="font-display text-base font-semibold text-white">Purchase History</h2>
                    <div class="mt-4 overflow-x-auto">
                        <table class="min-w-full divide-y divide-white/[0.07] text-left text-xs">
                            <thead class="text-slate-400">
                                <tr>
                                    <th class="pb-3">Order</th>
                                    <th class="pb-3">Theme</th>
                                    <th class="pb-3">Total</th>
                                    <th class="pb-3">Status</th>
                                    <th class="pb-3">Date</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/[0.06]">
                                @forelse ($orders as $order)
                                    <tr>
                                        <td class="py-3 font-mono text-slate-200">{{ $order->order_number }}</td>
                                        <td class="py-3 text-slate-300">{{ $order->items->pluck('theme_name')->implode(', ') }}</td>
                                        <td class="py-3 text-white">{{ $order->formattedTotal() }}</td>
                                        <td class="py-3">
                                            <span class="rounded-full px-2 py-0.5 text-[11px] font-medium {{ $order->isPaid() ? 'bg-emerald-500/15 text-emerald-300' : 'bg-white/5 text-slate-400' }}">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </td>
                                        <td class="py-3 text-slate-400">{{ $order->created_at?->format('M d, Y') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-6 text-center text-slate-500">No orders yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="rounded-2xl border border-white/[0.08] bg-[#0F1219] p-6 lg:col-span-5">
                    <h2 class="font-display text-base font-semibold text-white">Download History</h2>
                    <div class="mt-4 space-y-3">
                        @forelse ($downloads as $log)
                            <div class="flex items-center justify-between rounded-xl border border-white/[0.06] bg-white/[0.02] px-3.5 py-2.5 text-xs">
                                <div>
                                    <div class="font-medium text-white">{{ $log->theme?->name ?? 'Theme' }}</div>
                                    <div class="font-mono text-[11px] text-slate-500">{{ $log->theme_version }}</div>
                                </div>
                                <div class="text-right text-[11px] text-slate-400">
                                    {{ $log->downloaded_at?->diffForHumans() }}
                                </div>
                            </div>
                        @empty
                            <p class="py-6 text-center text-xs text-slate-500">No downloads recorded yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
