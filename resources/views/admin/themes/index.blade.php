@extends('admin.layouts.app')

@section('title', 'Themes Manager — Aether Admin')
@section('heading', 'Theme Showcase')

@section('content')
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <p class="text-sm text-slate-400">Add, edit, reorder, or hide Free and Premium themes shown on the homepage.</p>
        <a
            href="{{ route('admin.themes.create') }}"
            class="inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-violet-600 to-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:brightness-110"
        >
            + Add Theme
        </a>
    </div>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        @forelse ($themes as $theme)
            <div class="overflow-hidden rounded-2xl border border-white/[0.08] bg-[#0F1219]">
                <div class="relative aspect-video border-b border-white/[0.07] bg-[#08090D]">
                    <img src="{{ asset($theme->image_path) }}" alt="{{ $theme->name }}" class="h-full w-full object-cover">
                    <div class="absolute left-3 top-3 flex items-center gap-2">
                        <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold backdrop-blur-md {{ $theme->tier === 'premium' ? 'border border-amber-400/40 bg-black/75 text-amber-300' : 'border border-emerald-400/40 bg-black/75 text-emerald-300' }}">
                            {{ ucfirst($theme->tier) }} &bull; {{ $theme->price_label }}
                        </span>
                        @if (! $theme->is_active)
                            <span class="rounded-full border border-white/20 bg-black/80 px-2.5 py-0.5 text-xs text-slate-300">Hidden</span>
                        @endif
                    </div>
                </div>
                <div class="p-5">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="text-xs text-blue-300">{{ $theme->category }}</div>
                            <h3 class="mt-0.5 font-display text-lg font-bold text-white">{{ $theme->name }}</h3>
                        </div>
                        <span class="font-mono text-xs text-slate-400">#{{ $theme->sort_order }} &bull; {{ $theme->version }}</span>
                    </div>
                    <p class="mt-2 line-clamp-2 text-xs leading-relaxed text-slate-400">{{ $theme->description }}</p>

                    <div class="mt-4 flex items-center justify-between border-t border-white/[0.07] pt-4">
                        <span class="font-mono text-[11px] text-slate-500">{{ $theme->aethercp_support }}</span>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.themes.edit', $theme) }}" class="rounded-lg border border-white/10 px-3 py-1.5 text-xs font-medium text-slate-200 hover:bg-white/5">
                                Edit
                            </a>
                            <form method="POST" action="{{ route('admin.themes.destroy', $theme) }}" onsubmit="return confirm('Remove this theme from the showcase?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="cursor-pointer rounded-lg border border-rose-500/20 px-3 py-1.5 text-xs text-rose-300 hover:bg-rose-500/10">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="rounded-2xl border border-white/[0.08] bg-[#0F1219] p-8 text-center text-sm text-slate-400 md:col-span-2">
                No themes in the showcase yet.
            </div>
        @endforelse
    </div>
@endsection
