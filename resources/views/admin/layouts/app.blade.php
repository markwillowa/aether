<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Panel — Aether')</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#08090D] text-slate-100 antialiased">
    <div class="flex min-h-screen flex-col lg:flex-row">
        {{-- Sidebar --}}
        <aside class="w-full shrink-0 border-b border-white/[0.07] bg-[#0B0D13] lg:w-64 lg:border-b-0 lg:border-r">
            <div class="flex h-16 items-center justify-between border-b border-white/[0.07] px-5">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg border border-white/10 bg-gradient-to-br from-violet-600/30 via-blue-600/20 to-transparent">
                        <svg class="h-4 w-4 text-violet-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3L4 19h4.2l1.6-3.4h4.4L15.8 19H20L12 3z" />
                        </svg>
                    </span>
                    <div>
                        <div class="font-display text-sm font-bold text-white">Aether Admin</div>
                        <div class="text-[10px] uppercase tracking-wider text-slate-500">Content Studio</div>
                    </div>
                </a>
                <a href="{{ route('home') }}" target="_blank" rel="noopener" class="rounded-md border border-white/10 px-2 py-1 text-[11px] text-slate-300 hover:bg-white/5 lg:hidden">
                    Live Site ↗
                </a>
            </div>

            <nav class="flex flex-row gap-1 overflow-x-auto p-3 lg:flex-col" aria-label="Admin navigation">
                @php
                    $navItems = [
                        ['route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'label' => 'Overview'],
                        ['route' => 'admin.content.edit', 'active' => 'admin.content.*', 'label' => 'Site Content'],
                        ['route' => 'admin.themes.index', 'active' => 'admin.themes.*', 'label' => 'Themes'],
                        ['route' => 'admin.orders.index', 'active' => 'admin.orders.*', 'label' => 'Orders & PayPal'],
                        ['route' => 'admin.features.index', 'active' => 'admin.features.*', 'label' => 'Features'],
                        ['route' => 'admin.account.edit', 'active' => 'admin.account.*', 'label' => 'Admin Account'],
                    ];
                @endphp

                @foreach ($navItems as $item)
                    @php $isActive = request()->routeIs($item['active']); @endphp
                    <a
                        href="{{ route($item['route']) }}"
                        class="whitespace-nowrap rounded-lg px-3.5 py-2 text-sm font-medium transition {{ $isActive ? 'bg-gradient-to-r from-violet-600/20 to-blue-600/15 text-white border border-violet-500/30' : 'text-slate-400 hover:bg-white/[0.04] hover:text-white border border-transparent' }}"
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="hidden border-t border-white/[0.07] p-4 lg:mt-auto lg:block">
                <a
                    href="{{ route('home') }}"
                    target="_blank"
                    rel="noopener"
                    class="flex w-full items-center justify-between rounded-lg border border-white/10 bg-white/[0.03] px-3 py-2 text-xs font-medium text-slate-200 transition hover:bg-white/[0.07]"
                >
                    <span>View Live Website</span>
                    <span>↗</span>
                </a>
                <form method="POST" action="{{ route('admin.logout') }}" class="mt-2.5">
                    @csrf
                    <button
                        type="submit"
                        class="w-full cursor-pointer rounded-lg border border-white/[0.07] px-3 py-2 text-left text-xs font-medium text-slate-400 transition hover:border-rose-500/30 hover:bg-rose-500/10 hover:text-rose-200"
                    >
                        Sign Out ({{ auth()->user()->name }})
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1">
            <header class="flex h-16 items-center justify-between border-b border-white/[0.07] bg-[#0B0D13]/70 px-4 sm:px-8">
                <h1 class="font-display text-lg font-semibold text-white">@yield('heading', 'Dashboard')</h1>

                <div class="flex items-center gap-3">
                    <a
                        href="{{ route('home') }}"
                        target="_blank"
                        rel="noopener"
                        class="hidden rounded-lg border border-white/10 bg-white/[0.03] px-3 py-1.5 text-xs font-medium text-slate-200 transition hover:bg-white/[0.07] sm:inline-flex"
                    >
                        Open Homepage ↗
                    </a>
                    <form method="POST" action="{{ route('admin.logout') }}" class="lg:hidden">
                        @csrf
                        <button type="submit" class="rounded-lg border border-white/10 px-3 py-1.5 text-xs text-slate-300 hover:bg-white/5">
                            Sign Out
                        </button>
                    </form>
                </div>
            </header>

            <main class="mx-auto max-w-6xl p-4 sm:p-8">
                @if (session('status'))
                    <div class="mb-6 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">
                        <div class="font-semibold">Please fix the following issues:</div>
                        <ul class="mt-1 list-disc pl-5 text-xs">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
