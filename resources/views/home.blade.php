@extends('layouts.app')

@section('title', ($settings['brand_name'] ?? 'Aether') . ' — Ragnarok Online Control Panel & Theme Studio')

@section('content')
    {{-- HERO SECTION --}}
    <section id="hero" class="relative overflow-hidden border-b border-white/[0.06] aether-grid-bg">
        <div class="pointer-events-none absolute inset-0 aether-radial-glow" aria-hidden="true"></div>

        <div class="relative mx-auto max-w-7xl px-4 pb-20 pt-16 sm:px-6 sm:pt-20 lg:px-8 lg:pb-28 lg:pt-24">
            <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12 lg:gap-10">
                {{-- Hero Copy --}}
                <div class="lg:col-span-6">
                    <div class="inline-flex items-center gap-2 rounded-full border border-violet-500/30 bg-violet-500/10 px-3.5 py-1 text-xs font-medium text-violet-200">
                        <span class="h-1.5 w-1.5 rounded-full bg-blue-400"></span>
                        {{ $settings['hero_badge'] }}
                    </div>

                    <h1 class="mt-6 font-display text-4xl font-bold tracking-tight text-white sm:text-5xl lg:text-[3.35rem] lg:leading-[1.08]">
                        {{ $settings['hero_headline'] }}
                    </h1>

                    <p class="mt-5 max-w-xl text-base leading-relaxed text-slate-300 sm:text-lg">
                        {{ $settings['hero_description'] }}
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3.5">
                        <a
                            href="#themes"
                            class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-violet-600 to-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-violet-950/50 transition hover:brightness-110"
                        >
                            {{ $settings['hero_primary_cta'] }}
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </a>
                        <a
                            href="#aethercp"
                            class="inline-flex items-center gap-2 rounded-xl border border-white/15 bg-white/[0.04] px-6 py-3 text-sm font-semibold text-slate-100 transition hover:border-white/25 hover:bg-white/[0.08]"
                        >
                            {{ $settings['hero_secondary_cta'] }}
                        </a>
                    </div>

                    <div class="mt-10 grid grid-cols-3 gap-4 border-t border-white/[0.08] pt-6 sm:max-w-lg">
                        <div>
                            <div class="font-display text-xl font-bold text-white">{{ $settings['hero_stat_1_title'] }}</div>
                            <div class="mt-0.5 text-xs text-slate-400">{{ $settings['hero_stat_1_sub'] }}</div>
                        </div>
                        <div>
                            <div class="font-display text-xl font-bold text-white">{{ $settings['hero_stat_2_title'] }}</div>
                            <div class="mt-0.5 text-xs text-slate-400">{{ $settings['hero_stat_2_sub'] }}</div>
                        </div>
                        <div>
                            <div class="font-display text-xl font-bold text-white">{{ $settings['hero_stat_3_title'] }}</div>
                            <div class="mt-0.5 text-xs text-slate-400">{{ $settings['hero_stat_3_sub'] }}</div>
                        </div>
                    </div>
                </div>

                {{-- Hero Interactive Visual Preview --}}
                <div class="lg:col-span-6">
                    <div class="relative rounded-2xl border border-white/10 bg-[#0E1017]/95 p-3 shadow-2xl shadow-black/70">
                        <div class="pointer-events-none absolute -inset-px rounded-2xl bg-gradient-to-br from-violet-500/20 via-transparent to-blue-500/20 opacity-70" aria-hidden="true"></div>

                        <div class="relative overflow-hidden rounded-xl border border-white/[0.07] bg-[#0A0C11]">
                            {{-- Window Bar --}}
                            <div class="flex items-center justify-between border-b border-white/[0.07] bg-[#11141D] px-4 py-2.5">
                                <div class="flex items-center gap-1.5">
                                    <span class="h-2.5 w-2.5 rounded-full bg-white/15"></span>
                                    <span class="h-2.5 w-2.5 rounded-full bg-white/15"></span>
                                    <span class="h-2.5 w-2.5 rounded-full bg-white/15"></span>
                                </div>
                                <div class="rounded-md border border-white/[0.06] bg-black/30 px-3 py-0.5 font-mono text-[11px] text-slate-400">
                                    panel.your-ro-server.net
                                </div>
                                <span class="inline-flex items-center gap-1.5 text-[11px] font-medium text-emerald-400">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                    Online
                                </span>
                            </div>

                            {{-- Console Tabs --}}
                            <div class="flex items-center justify-between border-b border-white/[0.06] px-4 py-2">
                                <div class="flex items-center gap-1" role="tablist" aria-label="AetherCP console preview">
                                    <button
                                        type="button"
                                        role="tab"
                                        aria-selected="true"
                                        data-console-tab="overview"
                                        class="cursor-pointer rounded-md bg-white/10 px-2.5 py-1 text-xs font-medium text-white transition"
                                    >
                                        Overview
                                    </button>
                                    <button
                                        type="button"
                                        role="tab"
                                        aria-selected="false"
                                        data-console-tab="themes"
                                        class="cursor-pointer rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white"
                                    >
                                        Theme Engine
                                    </button>
                                    <button
                                        type="button"
                                        role="tab"
                                        aria-selected="false"
                                        data-console-tab="realm"
                                        class="cursor-pointer rounded-md px-2.5 py-1 text-xs font-medium text-slate-400 transition hover:text-white"
                                    >
                                        Realm Health
                                    </button>
                                </div>
                                <span class="font-mono text-[11px] text-slate-500">AetherCP 2.4</span>
                            </div>

                            {{-- Tab 1: Overview --}}
                            <div data-console-panel="overview" class="p-4 sm:p-5">
                                <div class="flex items-center justify-between rounded-xl border border-white/[0.07] bg-[#121520] p-3.5">
                                    <div>
                                        <div class="text-[11px] uppercase tracking-wider text-slate-400">Active Storefront Theme</div>
                                        <div class="mt-1 flex items-center gap-2">
                                            <span id="console-active-theme-name" class="font-display text-sm font-semibold text-white">Midgard Obsidian</span>
                                            <span id="console-active-theme-tier" class="rounded-full border border-amber-400/30 bg-amber-500/15 px-2 py-0.5 text-[10px] font-medium text-amber-300">Premium</span>
                                        </div>
                                    </div>
                                    <div id="console-active-accent" class="h-8 w-20 rounded-lg border border-white/10" style="background: linear-gradient(135deg, #7C3AED, #EAB308);"></div>
                                </div>

                                <div class="mt-3.5 grid grid-cols-2 gap-3 sm:grid-cols-3">
                                    <div class="rounded-xl border border-white/[0.06] bg-white/[0.02] p-3">
                                        <div class="text-[11px] text-slate-400">Online Players</div>
                                        <div class="mt-1 font-display text-lg font-bold text-white">1,482</div>
                                        <div class="mt-0.5 text-[11px] text-emerald-400">+12.4% peak</div>
                                    </div>
                                    <div class="rounded-xl border border-white/[0.06] bg-white/[0.02] p-3">
                                        <div class="text-[11px] text-slate-400">WoE Status</div>
                                        <div class="mt-1 font-display text-lg font-bold text-white">Sat 20:00</div>
                                        <div class="mt-0.5 text-[11px] text-blue-400">Prontera &amp; Payon</div>
                                    </div>
                                    <div class="col-span-2 rounded-xl border border-white/[0.06] bg-white/[0.02] p-3 sm:col-span-1">
                                        <div class="text-[11px] text-slate-400">Server Uptime</div>
                                        <div class="mt-1 font-display text-lg font-bold text-white">99.98%</div>
                                        <div class="mt-0.5 text-[11px] text-slate-400">Zero DB lag</div>
                                    </div>
                                </div>

                                <div class="mt-4">
                                    <div class="mb-2 flex items-center justify-between text-[11px] text-slate-400">
                                        <span>Quick Theme Preview Switcher</span>
                                        <span class="font-mono text-slate-500">1-Click Swap</span>
                                    </div>
                                    <div class="grid grid-cols-3 gap-2">
                                        <button
                                            type="button"
                                            data-preview-skin
                                            data-skin-name="Midgard Obsidian"
                                            data-skin-tier="Premium"
                                            data-skin-accent="linear-gradient(135deg, #7C3AED, #EAB308)"
                                            class="cursor-pointer rounded-lg border border-blue-500/60 bg-blue-500/10 px-2.5 py-2 text-left text-xs font-medium text-white transition"
                                        >
                                            Obsidian
                                        </button>
                                        <button
                                            type="button"
                                            data-preview-skin
                                            data-skin-name="Celestial Sanctum"
                                            data-skin-tier="Premium"
                                            data-skin-accent="linear-gradient(135deg, #3B82F6, #8B5CF6)"
                                            class="cursor-pointer rounded-lg border border-white/10 bg-white/[0.02] px-2.5 py-2 text-left text-xs font-medium text-slate-300 transition hover:border-white/20"
                                        >
                                            Celestial
                                        </button>
                                        <button
                                            type="button"
                                            data-preview-skin
                                            data-skin-name="Aether Core"
                                            data-skin-tier="Free"
                                            data-skin-accent="linear-gradient(135deg, #2563EB, #06B6D4)"
                                            class="cursor-pointer rounded-lg border border-white/10 bg-white/[0.02] px-2.5 py-2 text-left text-xs font-medium text-slate-300 transition hover:border-white/20"
                                        >
                                            Core Free
                                        </button>
                                    </div>
                                </div>
                            </div>

                            {{-- Tab 2: Theme Engine --}}
                            <div data-console-panel="themes" class="hidden p-4 sm:p-5">
                                <div class="space-y-3">
                                    <div class="flex items-center justify-between rounded-xl border border-white/[0.07] bg-[#121520] px-4 py-3">
                                        <div>
                                            <div class="text-sm font-semibold text-white">Modular Layout Tokens</div>
                                            <div class="text-xs text-slate-400">Accent palette, hero layout, and navigation blocks</div>
                                        </div>
                                        <span class="rounded-md bg-emerald-500/15 px-2 py-0.5 font-mono text-[11px] text-emerald-300">Synced</span>
                                    </div>
                                    <div class="flex items-center justify-between rounded-xl border border-white/[0.07] bg-[#121520] px-4 py-3">
                                        <div>
                                            <div class="text-sm font-semibold text-white">Server Rate &amp; Episode Cards</div>
                                            <div class="text-xs text-slate-400">Auto-reads rates &amp; patch versions from AetherCP config</div>
                                        </div>
                                        <span class="rounded-md bg-blue-500/15 px-2 py-0.5 font-mono text-[11px] text-blue-300">Active</span>
                                    </div>
                                    <div class="flex items-center justify-between rounded-xl border border-white/[0.07] bg-[#121520] px-4 py-3">
                                        <div>
                                            <div class="text-sm font-semibold text-white">Safe Upgrade Isolation</div>
                                            <div class="text-xs text-slate-400">Theme overrides stay separated from core panel routes</div>
                                        </div>
                                        <span class="rounded-md bg-violet-500/15 px-2 py-0.5 font-mono text-[11px] text-violet-300">Protected</span>
                                    </div>
                                </div>
                            </div>

                            {{-- Tab 3: Realm Health --}}
                            <div data-console-panel="realm" class="hidden p-4 sm:p-5">
                                <div class="space-y-2.5 font-mono text-xs">
                                    <div class="flex items-center justify-between rounded-lg border border-white/[0.06] bg-white/[0.02] px-3.5 py-2.5">
                                        <span class="text-slate-300">login-server</span>
                                        <span class="text-emerald-400">HEALTHY &bull; 9ms</span>
                                    </div>
                                    <div class="flex items-center justify-between rounded-lg border border-white/[0.06] bg-white/[0.02] px-3.5 py-2.5">
                                        <span class="text-slate-300">char-server</span>
                                        <span class="text-emerald-400">HEALTHY &bull; 11ms</span>
                                    </div>
                                    <div class="flex items-center justify-between rounded-lg border border-white/[0.06] bg-white/[0.02] px-3.5 py-2.5">
                                        <span class="text-slate-300">map-server</span>
                                        <span class="text-emerald-400">HEALTHY &bull; 14ms</span>
                                    </div>
                                    <div class="flex items-center justify-between rounded-lg border border-white/[0.06] bg-white/[0.02] px-3.5 py-2.5">
                                        <span class="text-slate-300">rAthena SQL Bridge</span>
                                        <span class="text-blue-400">READ/WRITE ISOLATED</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- AETHERCP PRODUCT SPOTLIGHT --}}
    <section id="aethercp" class="border-b border-white/[0.06] bg-[#0B0D13]">
        <div class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12">
                <div class="lg:col-span-5">
                    <span class="text-xs font-semibold uppercase tracking-widest text-blue-400">{{ $settings['aethercp_eyebrow'] }}</span>
                    <h2 class="mt-3 font-display text-3xl font-bold tracking-tight text-white sm:text-4xl">
                        {{ $settings['aethercp_heading'] }}
                    </h2>
                    <p class="mt-4 text-sm leading-relaxed text-slate-300 sm:text-base">
                        {{ $settings['aethercp_description'] }}
                    </p>
                    <ul class="mt-6 space-y-3 text-sm text-slate-300">
                        <li class="flex items-start gap-3">
                            <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-violet-400"></span>
                            <span>{{ $settings['aethercp_bullet_1'] }}</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-blue-400"></span>
                            <span>{{ $settings['aethercp_bullet_2'] }}</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-amber-400"></span>
                            <span>{{ $settings['aethercp_bullet_3'] }}</span>
                        </li>
                    </ul>
                </div>

                <div class="lg:col-span-7">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl border border-white/[0.08] bg-[#11141D] p-6">
                            <div class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-blue-500/25 bg-blue-500/10 font-mono text-sm font-semibold text-blue-300">
                                01
                            </div>
                            <h3 class="mt-4 font-display text-lg font-semibold text-white">Clean Game DB Isolation</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-400">
                                Web themes and portal features stay decoupled from sensitive Ragnarok Online game tables so updates never risk core server data.
                            </p>
                        </div>
                        <div class="rounded-2xl border border-white/[0.08] bg-[#11141D] p-6">
                            <div class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-violet-500/25 bg-violet-500/10 font-mono text-sm font-semibold text-violet-300">
                                02
                            </div>
                            <h3 class="mt-4 font-display text-lg font-semibold text-white">Theme-Ready Architecture</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-400">
                                Every Aether theme follows consistent component contracts for server status, rate cards, rankings, and player onboarding.
                            </p>
                        </div>
                        <div class="rounded-2xl border border-white/[0.08] bg-[#11141D] p-6">
                            <div class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-amber-500/25 bg-amber-500/10 font-mono text-sm font-semibold text-amber-300">
                                03
                            </div>
                            <h3 class="mt-4 font-display text-lg font-semibold text-white">Security-First Foundation</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-400">
                                CSRF protection, strict request validation, parameterized queries, and secure session handling built into every route.
                            </p>
                        </div>
                        <div class="rounded-2xl border border-white/[0.08] bg-[#11141D] p-6">
                            <div class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-emerald-500/25 bg-emerald-500/10 font-mono text-sm font-semibold text-emerald-300">
                                04
                            </div>
                            <h3 class="mt-4 font-display text-lg font-semibold text-white">Built to Scale With You</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-400">
                                Launch quickly with a free starter theme and upgrade seamlessly to premium guild, wiki, or seasonal editions as your community grows.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- FEATURES SECTION --}}
    <section id="features" class="border-b border-white/[0.06] bg-[#08090D]">
        <div class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <span class="text-xs font-semibold uppercase tracking-widest text-violet-400">{{ $settings['features_eyebrow'] }}</span>
                <h2 class="mt-3 font-display text-3xl font-bold tracking-tight text-white sm:text-4xl">
                    {{ $settings['features_heading'] }}
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-400 sm:text-base">
                    {{ $settings['features_description'] }}
                </p>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($features as $feature)
                    <div class="group rounded-2xl border border-white/[0.08] bg-[#0F1118] p-6 transition hover:border-white/20 hover:bg-[#131620]">
                        <div class="flex items-center justify-between">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl border border-white/10 bg-white/[0.03]">
                                <x-feature-icon :name="$feature['icon']" />
                            </div>
                            <span class="rounded-full border border-white/[0.07] bg-white/[0.02] px-2.5 py-0.5 text-[11px] font-medium text-slate-400">
                                {{ $feature['tag'] }}
                            </span>
                        </div>
                        <h3 class="mt-5 font-display text-lg font-semibold text-white">
                            {{ $feature['title'] }}
                        </h3>
                        <p class="mt-2.5 text-sm leading-relaxed text-slate-400">
                            {{ $feature['description'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- THEME SHOWCASE SECTION --}}
    <section id="themes" class="border-b border-white/[0.06] bg-[#0B0D13]">
        <div class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end">
                <div class="max-w-2xl">
                    <span class="text-xs font-semibold uppercase tracking-widest text-blue-400">{{ $settings['themes_eyebrow'] }}</span>
                    <h2 class="mt-3 font-display text-3xl font-bold tracking-tight text-white sm:text-4xl">
                        {{ $settings['themes_heading'] }}
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-400 sm:text-base">
                        {{ $settings['themes_description'] }}
                    </p>
                </div>

                {{-- Filter Pills --}}
                <div class="inline-flex self-start rounded-xl border border-white/10 bg-[#11141D] p-1" role="group" aria-label="Filter themes">
                    <button
                        type="button"
                        data-theme-filter="all"
                        class="cursor-pointer rounded-lg border border-white/20 bg-white/10 px-3.5 py-1.5 text-xs font-semibold text-white transition"
                    >
                        All Themes
                    </button>
                    <button
                        type="button"
                        data-theme-filter="free"
                        class="cursor-pointer rounded-lg border border-transparent px-3.5 py-1.5 text-xs font-semibold text-slate-400 transition hover:text-white"
                    >
                        Free
                    </button>
                    <button
                        type="button"
                        data-theme-filter="premium"
                        class="cursor-pointer rounded-lg border border-transparent px-3.5 py-1.5 text-xs font-semibold text-slate-400 transition hover:text-white"
                    >
                        Premium
                    </button>
                </div>
            </div>

            <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2">
                @foreach ($themes as $theme)
                    @php
                        $modalPayload = json_encode([
                            'slug' => $theme['slug'],
                            'name' => $theme['name'],
                            'tier' => $theme['tier'],
                            'tierLabel' => $theme['tier_label'],
                            'price' => $theme['price'],
                            'category' => $theme['category'],
                            'version' => $theme['version'],
                            'support' => $theme['aethercp_support'],
                            'image' => asset($theme['image']),
                            'url' => route('themes.show', $theme['slug']),
                            'downloadUrl' => route('themes.download', $theme['slug']),
                            'description' => $theme['description'],
                            'highlights' => $theme['highlights'],
                        ], JSON_HEX_APOS | JSON_HEX_QUOT);
                    @endphp
                    <article
                        data-theme-card
                        data-theme-tier="{{ $theme['tier'] }}"
                        class="flex flex-col overflow-hidden rounded-2xl border border-white/[0.08] bg-[#11141D] transition hover:border-white/20"
                    >
                        <div class="relative aspect-video overflow-hidden border-b border-white/[0.07] bg-[#08090D]">
                            <img
                                src="{{ asset($theme['image']) }}"
                                alt="{{ $theme['name'] }} Ragnarok Online theme preview"
                                loading="lazy"
                                class="h-full w-full object-cover transition duration-500 hover:scale-[1.02]"
                            >
                            <div class="absolute left-3.5 top-3.5 flex items-center gap-2">
                                @if ($theme['tier'] === 'premium')
                                    <span class="rounded-full border border-amber-400/40 bg-black/75 px-2.5 py-0.5 text-xs font-semibold text-amber-300 backdrop-blur-md">
                                        Premium
                                    </span>
                                @else
                                    <span class="rounded-full border border-emerald-400/40 bg-black/75 px-2.5 py-0.5 text-xs font-semibold text-emerald-300 backdrop-blur-md">
                                        Free
                                    </span>
                                @endif
                                <span class="rounded-full border border-white/15 bg-black/70 px-2.5 py-0.5 font-mono text-[11px] text-slate-300 backdrop-blur-md">
                                    {{ $theme['version'] }}
                                </span>
                            </div>
                        </div>

                        <div class="flex flex-1 flex-col justify-between p-6">
                            <div>
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <span class="text-xs font-medium text-blue-300">{{ $theme['category'] }}</span>
                                        <h3 class="mt-1 font-display text-xl font-bold text-white">{{ $theme['name'] }}</h3>
                                    </div>
                                    <div class="text-right">
                                        <span class="font-display text-lg font-bold {{ $theme['tier'] === 'premium' ? 'text-amber-300' : 'text-emerald-300' }}">
                                            {{ $theme['price'] }}
                                        </span>
                                        <div class="text-[11px] text-slate-500">{{ $theme['aethercp_support'] }}</div>
                                    </div>
                                </div>

                                <p class="mt-3 text-sm leading-relaxed text-slate-400">
                                    {{ $theme['description'] }}
                                </p>
                            </div>

                            <div class="mt-6 flex items-center gap-3 border-t border-white/[0.07] pt-5">
                                <button
                                    type="button"
                                    data-open-theme="{{ $modalPayload }}"
                                    class="flex-1 cursor-pointer rounded-xl border border-white/15 bg-white/[0.03] px-4 py-2.5 text-sm font-medium text-slate-100 transition hover:border-white/25 hover:bg-white/[0.07]"
                                >
                                    Preview
                                </button>
                                <a
                                    href="{{ route('themes.show', $theme['slug']) }}"
                                    class="flex-1 rounded-xl px-4 py-2.5 text-center text-sm font-semibold text-white transition {{ $theme['tier'] === 'premium' ? 'bg-gradient-to-r from-violet-600 to-blue-600 hover:brightness-110' : 'bg-blue-600/90 hover:bg-blue-500' }}"
                                >
                                    {{ $theme['tier'] === 'premium' ? 'Purchase Theme' : 'Download Free' }}
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ABOUT SECTION --}}
    <section id="about" class="border-b border-white/[0.06] bg-[#08090D]">
        <div class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-10 rounded-3xl border border-white/[0.08] bg-gradient-to-br from-[#11141D] via-[#0D1017] to-[#0B0D13] p-8 sm:p-12 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-7">
                    <span class="text-xs font-semibold uppercase tracking-widest text-violet-400">{{ $settings['about_eyebrow'] }}</span>
                    <h2 class="mt-3 font-display text-3xl font-bold tracking-tight text-white">
                        {{ $settings['about_heading'] }}
                    </h2>
                    <p class="mt-4 text-sm leading-relaxed text-slate-300 sm:text-base">
                        {{ $settings['about_paragraph_1'] }}
                    </p>
                    <p class="mt-3 text-sm leading-relaxed text-slate-400">
                        {{ $settings['about_paragraph_2'] }}
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:col-span-5">
                    <div class="rounded-2xl border border-white/[0.07] bg-black/25 p-5">
                        <div class="font-display text-2xl font-bold text-white">AetherCP</div>
                        <p class="mt-1.5 text-xs leading-relaxed text-slate-400">
                            Flagship control panel foundation designed for clean server management.
                        </p>
                    </div>
                    <div class="rounded-2xl border border-white/[0.07] bg-black/25 p-5">
                        <div class="font-display text-2xl font-bold text-white">Theme Store</div>
                        <p class="mt-1.5 text-xs leading-relaxed text-slate-400">
                            Free starter skins and licensed premium themes tailored for RO servers.
                        </p>
                    </div>
                    <div class="rounded-2xl border border-white/[0.07] bg-black/25 p-5 sm:col-span-2">
                        <div class="text-xs font-semibold uppercase tracking-wider text-blue-300">{{ $settings['about_commitment_title'] }}</div>
                        <p class="mt-1.5 text-xs leading-relaxed text-slate-300">
                            {{ $settings['about_commitment_text'] }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CALL TO ACTION --}}
    <section class="relative overflow-hidden bg-[#08090D]">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(50%_80%_at_50%_100%,rgba(59,130,246,0.14),transparent)]" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-4xl px-4 py-20 text-center sm:px-6 lg:px-8">
            <h2 class="font-display text-3xl font-bold tracking-tight text-white sm:text-4xl">
                {{ $settings['cta_heading'] }}
            </h2>
            <p class="mx-auto mt-4 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base">
                {{ $settings['cta_description'] }}
            </p>
            <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                <a
                    href="#themes"
                    class="rounded-xl bg-gradient-to-r from-violet-600 to-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-violet-950/50 transition hover:brightness-110"
                >
                    {{ $settings['cta_primary_cta'] }}
                </a>
                <a
                    href="#aethercp"
                    class="rounded-xl border border-white/15 bg-white/[0.04] px-6 py-3 text-sm font-semibold text-slate-100 transition hover:border-white/25 hover:bg-white/[0.08]"
                >
                    {{ $settings['cta_secondary_cta'] }}
                </a>
            </div>
        </div>
    </section>
@endsection
