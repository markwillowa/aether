@php
    $brandName = $settings['brand_name'] ?? 'Aether';
    $brandSubtitle = $settings['brand_subtitle'] ?? 'AetherCP & Themes';
    $primaryCta = $settings['hero_primary_cta'] ?? 'Explore Themes';
    $docsSummary = $settings['docs_summary'] ?? '';
    $supportSummary = $settings['support_summary'] ?? '';
@endphp

<header class="sticky top-0 z-40 border-b border-white/[0.07] bg-[#08090D]/85 backdrop-blur-xl">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}#hero" class="flex items-center gap-3 group">
            <span class="flex h-9 w-9 items-center justify-center rounded-lg border border-white/10 bg-gradient-to-br from-violet-600/25 via-blue-600/20 to-transparent shadow-inner transition group-hover:border-violet-400/40">
                <svg class="h-5 w-5 text-violet-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3L4 19h4.2l1.6-3.4h4.4L15.8 19H20L12 3z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.4 12.6L12 9.2l1.6 3.4h-3.2z" />
                </svg>
            </span>
            <div class="flex flex-col">
                <span class="font-display text-base font-bold tracking-tight text-white">{{ $brandName }}</span>
                <span class="text-[10px] font-medium uppercase tracking-widest text-slate-400">{{ $brandSubtitle }}</span>
            </div>
        </a>

        <nav class="hidden items-center gap-7 text-sm font-medium text-slate-300 md:flex" aria-label="Primary navigation">
            <a href="{{ route('home') }}#aethercp" class="transition hover:text-white">AetherCP</a>
            <a href="{{ route('home') }}#features" class="transition hover:text-white">Features</a>
            <a href="{{ route('themes.index') }}" class="transition hover:text-white {{ request()->routeIs('themes.*') ? 'text-white' : '' }}">Marketplace</a>
            <a href="{{ route('home') }}#about" class="transition hover:text-white">About</a>
            <button
                type="button"
                data-info-modal
                data-info-title="Documentation"
                data-info-badge="AetherCP Docs"
                data-info-body="{{ $docsSummary }}"
                class="cursor-pointer transition hover:text-white"
            >
                Documentation
            </button>
            <button
                type="button"
                data-info-modal
                data-info-title="Customer Support"
                data-info-badge="Support"
                data-info-body="{{ $supportSummary }}"
                class="cursor-pointer transition hover:text-white"
            >
                Support
            </button>
        </nav>

        <div class="hidden items-center gap-3 md:flex">
            @auth
                <a href="{{ route('customer.dashboard') }}" class="rounded-lg border border-white/10 bg-white/[0.03] px-3.5 py-2 text-sm font-medium text-slate-200 transition hover:border-white/20 hover:bg-white/[0.06] hover:text-white">
                    My Account
                </a>
            @else
                <a href="{{ route('login') }}" class="rounded-lg border border-white/10 bg-white/[0.03] px-3.5 py-2 text-sm font-medium text-slate-200 transition hover:border-white/20 hover:bg-white/[0.06] hover:text-white">
                    Sign In
                </a>
            @endauth
            <a href="{{ route('themes.index') }}" class="rounded-lg bg-gradient-to-r from-violet-600 to-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-violet-950/40 transition hover:brightness-110">
                {{ $primaryCta }}
            </a>
        </div>

        <button
            id="mobile-nav-toggle"
            type="button"
            aria-expanded="false"
            aria-controls="mobile-nav-menu"
            aria-label="Toggle navigation menu"
            class="inline-flex items-center justify-center rounded-lg border border-white/10 bg-white/[0.03] p-2 text-slate-300 transition hover:bg-white/[0.08] hover:text-white md:hidden"
        >
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
    </div>

    <div id="mobile-nav-menu" class="hidden border-t border-white/[0.07] bg-[#0B0D13] px-4 py-4 md:hidden">
        <div class="flex flex-col gap-3 text-sm font-medium text-slate-300">
            <a href="{{ route('home') }}#aethercp" class="rounded-md px-2 py-1.5 hover:bg-white/5 hover:text-white">AetherCP</a>
            <a href="{{ route('home') }}#features" class="rounded-md px-2 py-1.5 hover:bg-white/5 hover:text-white">Features</a>
            <a href="{{ route('themes.index') }}" class="rounded-md px-2 py-1.5 hover:bg-white/5 hover:text-white">Marketplace</a>
            <a href="{{ route('home') }}#about" class="rounded-md px-2 py-1.5 hover:bg-white/5 hover:text-white">About</a>
            <button
                type="button"
                data-info-modal
                data-info-title="Documentation"
                data-info-badge="AetherCP Docs"
                data-info-body="{{ $docsSummary }}"
                class="rounded-md px-2 py-1.5 text-left hover:bg-white/5 hover:text-white"
            >
                Documentation
            </button>
            <button
                type="button"
                data-info-modal
                data-info-title="Customer Support"
                data-info-badge="Support"
                data-info-body="{{ $supportSummary }}"
                class="rounded-md px-2 py-1.5 text-left hover:bg-white/5 hover:text-white"
            >
                Support
            </button>
            <div class="mt-2 grid grid-cols-2 gap-2 border-t border-white/[0.07] pt-3">
                @auth
                    <a href="{{ route('customer.dashboard') }}" class="rounded-lg border border-white/10 bg-white/[0.03] px-3 py-2 text-center text-xs font-medium text-slate-200">
                        My Account
                    </a>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg border border-white/10 bg-white/[0.03] px-3 py-2 text-center text-xs font-medium text-slate-200">
                        Sign In
                    </a>
                @endauth
                <a href="{{ route('themes.index') }}" class="rounded-lg bg-gradient-to-r from-violet-600 to-blue-600 px-3 py-2 text-center text-xs font-semibold text-white">
                    {{ $primaryCta }}
                </a>
            </div>
        </div>
    </div>
</header>
