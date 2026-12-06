@extends('layouts.app')

@section('title', 'Create Customer Account — Aether')

@section('content')
    <section class="flex min-h-[70vh] items-center justify-center bg-[#08090D] px-4 py-14 aether-grid-bg">
        <div class="w-full max-w-md rounded-2xl border border-white/10 bg-[#0F1219] p-7 shadow-2xl">
            <h1 class="font-display text-2xl font-bold text-white">Create Customer Account</h1>
            <p class="mt-1 text-sm text-slate-400">Register to purchase premium themes and manage your Aether licenses.</p>

            @if ($errors->any())
                <div class="mt-4 rounded-xl border border-rose-500/30 bg-rose-500/10 px-3.5 py-2.5 text-xs text-rose-200">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="name" class="block text-xs font-medium text-slate-300">Full Name</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#08090D] px-3.5 py-2.5 text-sm text-white focus:border-violet-500 focus:outline-none">
                </div>
                <div>
                    <label for="email" class="block text-xs font-medium text-slate-300">Email Address</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#08090D] px-3.5 py-2.5 text-sm text-white focus:border-violet-500 focus:outline-none">
                </div>
                <div>
                    <label for="password" class="block text-xs font-medium text-slate-300">Password (min 8 characters)</label>
                    <input id="password" name="password" type="password" required class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#08090D] px-3.5 py-2.5 text-sm text-white focus:border-violet-500 focus:outline-none">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-xs font-medium text-slate-300">Confirm Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#08090D] px-3.5 py-2.5 text-sm text-white focus:border-violet-500 focus:outline-none">
                </div>
                <button type="submit" class="w-full cursor-pointer rounded-xl bg-gradient-to-r from-violet-600 to-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:brightness-110">
                    Create Account
                </button>
            </form>

            <div class="mt-6 border-t border-white/[0.07] pt-4 text-center text-xs text-slate-400">
                Already have an account? <a href="{{ route('login') }}" class="font-medium text-blue-300 hover:underline">Sign in</a>
            </div>
        </div>
    </section>
@endsection
