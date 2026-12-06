@extends('admin.layouts.app')

@section('title', 'Dashboard — Aether Admin')
@section('heading', 'Admin Overview')

@section('content')
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-2xl border border-white/[0.08] bg-[#0F1219] p-5">
            <div class="text-xs font-medium text-slate-400">Editable Copy Fields</div>
            <div class="mt-2 font-display text-2xl font-bold text-white">{{ $stats['settings_count'] }}</div>
            <a href="{{ route('admin.content.edit') }}" class="mt-3 inline-block text-xs text-blue-400 hover:underline">Edit website copy &rarr;</a>
        </div>
        <div class="rounded-2xl border border-white/[0.08] bg-[#0F1219] p-5">
            <div class="text-xs font-medium text-slate-400">Active Themes</div>
            <div class="mt-2 font-display text-2xl font-bold text-white">{{ $stats['themes_total'] }}</div>
            <div class="mt-1 text-xs text-slate-400">{{ $stats['themes_free'] }} Free &bull; {{ $stats['themes_premium'] }} Premium</div>
        </div>
        <div class="rounded-2xl border border-white/[0.08] bg-[#0F1219] p-5">
            <div class="text-xs font-medium text-slate-400">Active Features</div>
            <div class="mt-2 font-display text-2xl font-bold text-white">{{ $stats['features_active'] }}</div>
            <a href="{{ route('admin.features.index') }}" class="mt-3 inline-block text-xs text-blue-400 hover:underline">Manage features &rarr;</a>
        </div>
        <div class="rounded-2xl border border-white/[0.08] bg-[#0F1219] p-5">
            <div class="text-xs font-medium text-slate-400">Quick Action</div>
            <div class="mt-2 text-sm font-semibold text-white">Add Showcase Theme</div>
            <a href="{{ route('admin.themes.create') }}" class="mt-3 inline-flex rounded-lg bg-violet-600/90 px-3 py-1.5 text-xs font-semibold text-white hover:bg-violet-500">
                + New Theme
            </a>
        </div>
    </div>

    <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-12">
        <div class="rounded-2xl border border-white/[0.08] bg-[#0F1219] p-6 lg:col-span-7">
            <div class="flex items-center justify-between">
                <h2 class="font-display text-base font-semibold text-white">Showcase Themes</h2>
                <a href="{{ route('admin.themes.index') }}" class="text-xs text-blue-400 hover:underline">Manage all</a>
            </div>
            <div class="mt-4 divide-y divide-white/[0.06]">
                @forelse ($recentThemes as $theme)
                    <div class="flex items-center justify-between gap-4 py-3">
                        <div class="flex items-center gap-3">
                            <img src="{{ asset($theme->image_path) }}" alt="{{ $theme->name }}" class="h-11 w-16 rounded-lg border border-white/10 object-cover">
                            <div>
                                <div class="text-sm font-semibold text-white">{{ $theme->name }}</div>
                                <div class="text-xs text-slate-400">{{ $theme->category }} &bull; {{ $theme->price_label }}</div>
                            </div>
                        </div>
                        <a href="{{ route('admin.themes.edit', $theme) }}" class="rounded-lg border border-white/10 px-3 py-1.5 text-xs text-slate-200 hover:bg-white/5">
                            Edit
                        </a>
                    </div>
                @empty
                    <p class="py-4 text-sm text-slate-400">No themes found.</p>
                @endforelse
            </div>
        </div>

        <div class="rounded-2xl border border-white/[0.08] bg-[#0F1219] p-6 lg:col-span-5">
            <h2 class="font-display text-base font-semibold text-white">Jump to Homepage Sections</h2>
            <p class="mt-1 text-xs text-slate-400">Edit headlines, descriptions, buttons, and legal modal copy directly.</p>
            <div class="mt-4 grid grid-cols-1 gap-2">
                @foreach ([
                    'brand' => 'Brand & Support Email',
                    'hero' => 'Hero Headline, CTAs & Stats',
                    'aethercp' => 'AetherCP Product Spotlight',
                    'sections' => 'Features & Themes Headings',
                    'about' => 'About Aether & Commitment',
                    'cta' => 'Call to Action Banner',
                    'resources' => 'Footer & Docs/Legal Modals',
                ] as $groupKey => $groupLabel)
                    <a
                        href="{{ route('admin.content.edit', ['group' => $groupKey]) }}"
                        class="flex items-center justify-between rounded-xl border border-white/[0.07] bg-white/[0.02] px-4 py-2.5 text-xs font-medium text-slate-200 transition hover:border-white/20 hover:bg-white/[0.05]"
                    >
                        <span>{{ $groupLabel }}</span>
                        <span class="text-slate-500">&rarr;</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
@endsection
