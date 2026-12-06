<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Sign In — Aether</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-[#08090D] p-4 text-slate-100 antialiased aether-grid-bg">
    <div class="w-full max-w-md rounded-2xl border border-white/10 bg-[#0E1118]/95 p-7 shadow-2xl">
        <div class="flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl border border-white/10 bg-gradient-to-br from-violet-600/30 via-blue-600/20 to-transparent">
                <svg class="h-5 w-5 text-violet-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3L4 19h4.2l1.6-3.4h4.4L15.8 19H20L12 3z" />
                </svg>
            </span>
            <div>
                <h1 class="font-display text-lg font-bold text-white">Aether Admin Panel</h1>
                <p class="text-xs text-slate-400">Sign in to manage website content &amp; themes</p>
            </div>
        </div>

        @if (session('status'))
            <div class="mt-5 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-3.5 py-2.5 text-xs text-emerald-200">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-5 rounded-xl border border-rose-500/30 bg-rose-500/10 px-3.5 py-2.5 text-xs text-rose-200">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.attempt') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-medium text-slate-300">Administrator Email</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="email"
                    class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#08090D] px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:border-violet-500 focus:outline-none"
                    placeholder="admin@aethercp.local"
                >
            </div>

            <div>
                <label for="password" class="block text-xs font-medium text-slate-300">Password</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    autocomplete="current-password"
                    class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#08090D] px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:border-violet-500 focus:outline-none"
                >
            </div>

            <label class="flex items-center gap-2 text-xs text-slate-400">
                <input type="checkbox" name="remember" class="rounded border-white/20 bg-[#08090D] text-violet-600 focus:ring-violet-500">
                Keep me signed in on this device
            </label>

            <button
                type="submit"
                class="w-full cursor-pointer rounded-xl bg-gradient-to-r from-violet-600 to-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-violet-950/40 transition hover:brightness-110"
            >
                Sign In to Admin Panel
            </button>
        </form>

        <div class="mt-6 border-t border-white/[0.07] pt-4 text-center">
            <a href="{{ route('home') }}" class="text-xs text-slate-400 transition hover:text-white">
                &larr; Back to Aether Homepage
            </a>
        </div>
    </div>
</body>
</html>
