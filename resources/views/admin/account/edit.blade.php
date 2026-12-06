@extends('admin.layouts.app')

@section('title', 'Admin Account — Aether Admin')
@section('heading', 'Admin Account & Security')

@section('content')
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <form method="POST" action="{{ route('admin.account.profile') }}" class="space-y-4 rounded-2xl border border-white/[0.08] bg-[#0F1219] p-6">
            @csrf
            @method('PUT')
            <h2 class="font-display text-base font-semibold text-white">Profile Details</h2>

            <div>
                <label for="name" class="block text-xs font-medium text-slate-300">Name</label>
                <input id="name" name="name" type="text" required value="{{ old('name', $user->name) }}" class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#08090D] px-3.5 py-2.5 text-sm text-white focus:border-violet-500 focus:outline-none">
            </div>

            <div>
                <label for="email" class="block text-xs font-medium text-slate-300">Email Address</label>
                <input id="email" name="email" type="email" required value="{{ old('email', $user->email) }}" class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#08090D] px-3.5 py-2.5 text-sm text-white focus:border-violet-500 focus:outline-none">
            </div>

            <div class="pt-2">
                <button type="submit" class="cursor-pointer rounded-xl bg-gradient-to-r from-violet-600 to-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:brightness-110">
                    Update Profile
                </button>
            </div>
        </form>

        <form method="POST" action="{{ route('admin.account.password') }}" class="space-y-4 rounded-2xl border border-white/[0.08] bg-[#0F1219] p-6">
            @csrf
            @method('PUT')
            <h2 class="font-display text-base font-semibold text-white">Change Password</h2>

            <div>
                <label for="current_password" class="block text-xs font-medium text-slate-300">Current Password</label>
                <input id="current_password" name="current_password" type="password" required class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#08090D] px-3.5 py-2.5 text-sm text-white focus:border-violet-500 focus:outline-none">
            </div>

            <div>
                <label for="password" class="block text-xs font-medium text-slate-300">New Password (min 8 chars)</label>
                <input id="password" name="password" type="password" required class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#08090D] px-3.5 py-2.5 text-sm text-white focus:border-violet-500 focus:outline-none">
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-medium text-slate-300">Confirm New Password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#08090D] px-3.5 py-2.5 text-sm text-white focus:border-violet-500 focus:outline-none">
            </div>

            <div class="pt-2">
                <button type="submit" class="cursor-pointer rounded-xl border border-white/15 bg-white/[0.05] px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/[0.1]">
                    Update Password
                </button>
            </div>
        </form>
    </div>
@endsection
