@extends('layouts.app')

@section('title', 'Set New Password — Aether')

@section('content')
    <section class="flex min-h-[70vh] items-center justify-center bg-[#08090D] px-4 py-14 aether-grid-bg">
        <div class="w-full max-w-md rounded-2xl border border-white/10 bg-[#0F1219] p-7 shadow-2xl">
            <h1 class="font-display text-2xl font-bold text-white">Choose New Password</h1>

            @if ($errors->any())
                <div class="mt-4 rounded-xl border border-rose-500/30 bg-rose-500/10 px-3.5 py-2.5 text-xs text-rose-200">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-4">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <div>
                    <label for="email" class="block text-xs font-medium text-slate-300">Email Address</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#08090D] px-3.5 py-2.5 text-sm text-white focus:border-violet-500 focus:outline-none">
                </div>
                <div>
                    <label for="password" class="block text-xs font-medium text-slate-300">New Password</label>
                    <input id="password" name="password" type="password" required class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#08090D] px-3.5 py-2.5 text-sm text-white focus:border-violet-500 focus:outline-none">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-xs font-medium text-slate-300">Confirm Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#08090D] px-3.5 py-2.5 text-sm text-white focus:border-violet-500 focus:outline-none">
                </div>
                <button type="submit" class="w-full cursor-pointer rounded-xl bg-gradient-to-r from-violet-600 to-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:brightness-110">
                    Reset Password
                </button>
            </form>
        </div>
    </section>
@endsection
