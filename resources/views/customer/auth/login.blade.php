@extends('layouts.app')

@section('title', 'Customer Sign In — Aether')

@section('content')
    <section class="flex min-h-[70vh] items-center justify-center bg-[#08090D] px-4 py-14 aether-grid-bg">
        <div class="w-full max-w-md rounded-2xl border border-white/10 bg-[#0F1219] p-7 shadow-2xl">
            <h1 class="font-display text-2xl font-bold text-white">Customer Sign In</h1>
            <p class="mt-1 text-sm text-slate-400">Access your purchased themes, license keys, and download history.</p>

            @if (session('status'))
                <div class="mt-4 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-3.5 py-2.5 text-xs text-emerald-200">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-4 rounded-xl border border-rose-500/30 bg-rose-500/10 px-3.5 py-2.5 text-xs text-rose-200">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-medium text-slate-300">Email Address</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#08090D] px-3.5 py-2.5 text-sm text-white focus:border-violet-500 focus:outline-none">
                </div>
                <div>
                    <div class="flex items-center justify-between">
                        <label for="password" class="block text-xs font-medium text-slate-300">Password</label>
                        <a href="{{ route('password.request') }}" class="text-xs text-blue-400 hover:underline">Forgot password?</a>
                    </div>
                    <input id="password" name="password" type="password" required class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#08090D] px-3.5 py-2.5 text-sm text-white focus:border-violet-500 focus:outline-none">
                </div>
                <label class="flex items-center gap-2 text-xs text-slate-400">
                    <input type="checkbox" name="remember" class="rounded border-white/20 bg-[#08090D] text-violet-600">
                    Remember me
                </label>
                <button type="submit" class="w-full cursor-pointer rounded-xl bg-gradient-to-r from-violet-600 to-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:brightness-110">
                    Sign In
                </button>
            </form>

            <div class="mt-6 border-t border-white/[0.07] pt-4 text-center text-xs text-slate-400">
                Don't have an account? <a href="{{ route('register') }}" class="font-medium text-blue-300 hover:underline">Register here</a>
            </div>
        </div>
    </section>
@endsection
