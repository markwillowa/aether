@extends('layouts.app')

@section('title', 'Password Recovery — Aether')

@section('content')
    <section class="flex min-h-[70vh] items-center justify-center bg-[#08090D] px-4 py-14 aether-grid-bg">
        <div class="w-full max-w-md rounded-2xl border border-white/10 bg-[#0F1219] p-7 shadow-2xl">
            <h1 class="font-display text-2xl font-bold text-white">Reset Your Password</h1>
            <p class="mt-1 text-sm text-slate-400">Enter your email address and we will send a password recovery link.</p>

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

            <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-medium text-slate-300">Email Address</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#08090D] px-3.5 py-2.5 text-sm text-white focus:border-violet-500 focus:outline-none">
                </div>
                <button type="submit" class="w-full cursor-pointer rounded-xl bg-gradient-to-r from-violet-600 to-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:brightness-110">
                    Send Reset Link
                </button>
            </form>

            <div class="mt-6 border-t border-white/[0.07] pt-4 text-center text-xs">
                <a href="{{ route('login') }}" class="text-slate-400 hover:text-white">&larr; Back to Sign In</a>
            </div>
        </div>
    </section>
@endsection
