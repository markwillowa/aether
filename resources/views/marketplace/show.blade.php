@extends('layouts.app')

@section('title', $theme->name . ' — Aether Theme Marketplace')

@section('content')
    <section class="bg-[#08090D] py-12 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-6 flex items-center gap-2 text-xs text-slate-400">
                <a href="{{ route('themes.index') }}" class="hover:text-white">Marketplace</a>
                <span>/</span>
                <span class="text-slate-200">{{ $theme->name }}</span>
            </div>

            @if (session('status'))
                <div class="mb-6 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="grid grid-cols-1 gap-10 lg:grid-cols-12">
                {{-- Preview Image & Details --}}
                <div class="lg:col-span-7">
                    <div class="overflow-hidden rounded-2xl border border-white/10 bg-[#0F1219]">
                        <img src="{{ asset($theme->image_path) }}" alt="{{ $theme->name }} preview" class="aspect-video w-full object-cover">
                    </div>

                    <div class="mt-6 rounded-2xl border border-white/[0.08] bg-[#0F1219] p-6">
                        <h2 class="font-display text-lg font-semibold text-white">Highlights &amp; Included Modules</h2>
                        <ul class="mt-4 space-y-2.5">
                            @foreach ($theme->highlights ?? [] as $item)
                                <li class="flex items-start gap-2.5 text-sm text-slate-300">
                                    <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-blue-400"></span>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>

                        @if ($theme->update_notes)
                            <div class="mt-6 border-t border-white/[0.07] pt-5">
                                <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-400">Latest Update Notes</h3>
                                <p class="mt-2 whitespace-pre-line text-sm text-slate-300">{{ $theme->update_notes }}</p>
                            </div>
                        @endif

                        @if (($theme->isFree() || $license) && $theme->install_instructions)
                            <div class="mt-6 border-t border-white/[0.07] pt-5">
                                <h3 class="text-xs font-semibold uppercase tracking-wider text-emerald-300">Installation Instructions</h3>
                                <p class="mt-2 whitespace-pre-line font-mono text-xs leading-relaxed text-slate-300">{{ $theme->install_instructions }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Purchase / Download Card --}}
                <div class="lg:col-span-5">
                    <div class="sticky top-24 rounded-2xl border border-white/10 bg-[#0F1219] p-6 sm:p-7">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span class="rounded-full px-3 py-0.5 text-xs font-semibold {{ $theme->isPremium() ? 'border border-amber-400/30 bg-amber-500/15 text-amber-300' : 'border border-emerald-400/30 bg-emerald-500/15 text-emerald-300' }}">
                                {{ $theme->isPremium() ? 'Premium Theme' : 'Free Theme' }}
                            </span>
                            <span class="text-xs text-blue-300">{{ $theme->category }}</span>
                        </div>

                        <h1 class="mt-3 font-display text-2xl font-bold text-white sm:text-3xl">{{ $theme->name }}</h1>
                        <p class="mt-3 text-sm leading-relaxed text-slate-300">{{ $theme->description }}</p>

                        <div class="mt-6 grid grid-cols-2 gap-3 border-y border-white/[0.07] py-4 text-xs">
                            <div>
                                <div class="text-slate-500">Price</div>
                                <div class="mt-0.5 font-display text-xl font-bold {{ $theme->isPremium() ? 'text-amber-300' : 'text-emerald-300' }}">
                                    {{ $theme->formattedPrice() }}
                                </div>
                            </div>
                            <div>
                                <div class="text-slate-500">Version</div>
                                <div class="mt-0.5 font-mono text-sm text-white">{{ $theme->version }}</div>
                            </div>
                            <div>
                                <div class="text-slate-500">AetherCP Support</div>
                                <div class="mt-0.5 font-mono text-sm text-blue-300">{{ $theme->aethercp_support }}</div>
                            </div>
                            <div>
                                <div class="text-slate-500">Installations</div>
                                <div class="mt-0.5 text-sm text-white">
                                    {{ $theme->isFree() ? 'Unlimited' : $theme->allowed_installations . ' server(s)' }}
                                </div>
                            </div>
                        </div>

                        @if ($theme->isFree())
                            <div class="mt-6 space-y-3">
                                <a
                                    href="{{ route('themes.download', $theme) }}"
                                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-500"
                                >
                                    Download Free Theme ({{ $theme->version }})
                                </a>
                                <p class="text-center text-xs text-slate-400">
                                    No payment required. Delivered directly from Aether private storage.
                                </p>
                            </div>
                        @elseif ($license)
                            <div class="mt-6 space-y-4">
                                <div class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 p-4">
                                    <div class="text-xs font-semibold text-emerald-300">Active License Owned</div>
                                    <div class="mt-1 font-mono text-sm font-bold text-white">{{ $license->license_key }}</div>
                                </div>
                                <a
                                    href="{{ route('themes.download', $theme) }}"
                                    class="flex w-full items-center justify-center rounded-xl bg-gradient-to-r from-violet-600 to-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:brightness-110"
                                >
                                    Download Licensed Package
                                </a>
                                <a href="{{ route('customer.dashboard') }}" class="block text-center text-xs text-blue-300 hover:underline">
                                    View all licenses in Customer Dashboard &rarr;
                                </a>
                            </div>
                        @else
                            <div class="mt-6 space-y-4">
                                @auth
                                    <form method="POST" action="{{ route('checkout.paypal.create', $theme) }}">
                                        @csrf
                                        <button
                                            type="submit"
                                            class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-[#0070BA] px-5 py-3 text-sm font-semibold text-white shadow-lg transition hover:bg-[#005ea6]"
                                        >
                                            <span>Pay with PayPal ({{ $theme->formattedPrice() }})</span>
                                        </button>
                                    </form>
                                @else
                                    <a
                                        href="{{ route('login') }}"
                                        class="flex w-full items-center justify-center rounded-xl bg-gradient-to-r from-violet-600 to-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:brightness-110"
                                    >
                                        Sign In to Purchase with PayPal
                                    </a>
                                    <p class="text-center text-xs text-slate-400">
                                        New to Aether? <a href="{{ route('register') }}" class="text-blue-300 hover:underline">Create a customer account</a> to receive your license key and downloads.
                                    </p>
                                @endauth

                                <div class="rounded-xl border border-white/[0.07] bg-black/25 p-3.5 text-xs leading-relaxed text-slate-400">
                                    <div class="flex items-center justify-between text-slate-300">
                                        <span class="font-medium">PayPal Gateway Mode</span>
                                        <span class="rounded border border-blue-400/30 bg-blue-500/10 px-2 py-0.5 font-mono text-[10px] uppercase text-blue-300">{{ $paypalMode }}</span>
                                    </div>
                                    <p class="mt-1.5">
                                        Payments are verified server-side via PayPal Orders API &amp; webhooks before issuing your license key and unlocking downloads.
                                    </p>
                                    @if (! $paypalConfigured)
                                        <p class="mt-1.5 text-amber-300">
                                            Notice: PayPal Sandbox credentials are not set in <code>.env</code> yet.
                                        </p>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
