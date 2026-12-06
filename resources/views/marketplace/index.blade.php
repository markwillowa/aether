@extends('layouts.app')

@section('title', 'Theme Marketplace — Aether')

@section('content')
    <section class="border-b border-white/[0.06] bg-[#0B0D13] py-14 aether-grid-bg">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-widest text-blue-400">Theme Marketplace</span>
                    <h1 class="mt-2 font-display text-3xl font-bold tracking-tight text-white sm:text-4xl">
                        Ragnarok Online Themes for AetherCP
                    </h1>
                    <p class="mt-3 max-w-2xl text-sm leading-relaxed text-slate-300">
                        Download free starter themes immediately or purchase premium editions via PayPal for instant licensing and private package downloads.
                    </p>
                </div>

                <form method="GET" action="{{ route('themes.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <input type="hidden" name="tier" value="{{ $activeTier }}">
                    <input
                        type="search"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Search themes or categories..."
                        class="w-full rounded-xl border border-white/10 bg-[#08090D] px-4 py-2 text-sm text-white placeholder-slate-500 focus:border-violet-500 focus:outline-none sm:w-64"
                    >
                    <button type="submit" class="cursor-pointer rounded-xl border border-white/15 bg-white/[0.04] px-4 py-2 text-sm font-medium text-white hover:bg-white/[0.08]">
                        Search
                    </button>
                </form>
            </div>

            <div class="mt-8 flex flex-wrap items-center gap-2">
                @foreach (['all' => 'All Themes', 'free' => 'Free Themes', 'premium' => 'Premium Themes'] as $key => $label)
                    <a
                        href="{{ route('themes.index', array_filter(['tier' => $key === 'all' ? null : $key, 'q' => $search ?: null])) }}"
                        class="rounded-xl border px-4 py-2 text-xs font-semibold transition {{ $activeTier === $key ? 'border-violet-500/40 bg-violet-500/15 text-white' : 'border-white/10 bg-white/[0.02] text-slate-400 hover:text-white' }}"
                    >
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-[#08090D] py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                @forelse ($themes as $theme)
                    <article class="flex flex-col overflow-hidden rounded-2xl border border-white/[0.08] bg-[#11141D] transition hover:border-white/20">
                        <a href="{{ route('themes.show', $theme) }}" class="relative aspect-video overflow-hidden border-b border-white/[0.07] bg-[#08090D]">
                            <img src="{{ asset($theme->image_path) }}" alt="{{ $theme->name }}" class="h-full w-full object-cover transition duration-500 hover:scale-[1.02]">
                            <div class="absolute left-3.5 top-3.5 flex items-center gap-2">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold backdrop-blur-md {{ $theme->isPremium() ? 'border border-amber-400/40 bg-black/75 text-amber-300' : 'border border-emerald-400/40 bg-black/75 text-emerald-300' }}">
                                    {{ $theme->isPremium() ? 'Premium' : 'Free' }}
                                </span>
                                <span class="rounded-full border border-white/15 bg-black/70 px-2.5 py-0.5 font-mono text-[11px] text-slate-300 backdrop-blur-md">
                                    {{ $theme->version }}
                                </span>
                            </div>
                        </a>

                        <div class="flex flex-1 flex-col justify-between p-6">
                            <div>
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <span class="text-xs font-medium text-blue-300">{{ $theme->category }}</span>
                                        <h2 class="mt-1 font-display text-xl font-bold text-white">
                                            <a href="{{ route('themes.show', $theme) }}" class="hover:text-violet-300">{{ $theme->name }}</a>
                                        </h2>
                                    </div>
                                    <div class="text-right">
                                        <span class="font-display text-lg font-bold {{ $theme->isPremium() ? 'text-amber-300' : 'text-emerald-300' }}">
                                            {{ $theme->formattedPrice() }}
                                        </span>
                                        <div class="text-[11px] text-slate-500">{{ $theme->aethercp_support }}</div>
                                    </div>
                                </div>
                                <p class="mt-3 text-sm leading-relaxed text-slate-400">{{ $theme->description }}</p>
                            </div>

                            <div class="mt-6 flex items-center gap-3 border-t border-white/[0.07] pt-5">
                                <a href="{{ route('themes.show', $theme) }}" class="flex-1 rounded-xl border border-white/15 bg-white/[0.03] px-4 py-2.5 text-center text-sm font-medium text-slate-100 transition hover:bg-white/[0.07]">
                                    View Details
                                </a>
                                @if ($theme->isFree())
                                    <a href="{{ route('themes.download', $theme) }}" class="flex-1 rounded-xl bg-blue-600/90 px-4 py-2.5 text-center text-sm font-semibold text-white transition hover:bg-blue-500">
                                        Download Free
                                    </a>
                                @else
                                    <a href="{{ route('themes.show', $theme) }}" class="flex-1 rounded-xl bg-gradient-to-r from-violet-600 to-blue-600 px-4 py-2.5 text-center text-sm font-semibold text-white transition hover:brightness-110">
                                        Buy with PayPal
                                    </a>
                                @endif
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="rounded-2xl border border-white/[0.08] bg-[#11141D] p-10 text-center text-sm text-slate-400 md:col-span-2">
                        No themes matched your filter.
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
