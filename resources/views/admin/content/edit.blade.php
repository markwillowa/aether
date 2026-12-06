@extends('admin.layouts.app')

@section('title', 'Edit Website Content — Aether Admin')
@section('heading', 'Site Content Editor')

@section('content')
    <div class="mb-6 flex flex-wrap items-center gap-2">
        <a
            href="{{ route('admin.content.edit', ['group' => 'all']) }}"
            class="rounded-lg border px-3 py-1.5 text-xs font-medium transition {{ $activeGroup === 'all' ? 'border-violet-500/40 bg-violet-500/15 text-white' : 'border-white/10 bg-white/[0.02] text-slate-400 hover:text-white' }}"
        >
            All Sections
        </a>
        @foreach ($groupLabels as $key => $label)
            <a
                href="{{ route('admin.content.edit', ['group' => $key]) }}"
                class="rounded-lg border px-3 py-1.5 text-xs font-medium transition {{ $activeGroup === $key ? 'border-violet-500/40 bg-violet-500/15 text-white' : 'border-white/10 bg-white/[0.02] text-slate-400 hover:text-white' }}"
            >
                {{ $label }}
            </a>
        @endforeach
    </div>

    <form method="POST" action="{{ route('admin.content.update') }}" class="space-y-6">
        @csrf
        @method('PUT')
        <input type="hidden" name="active_group" value="{{ $activeGroup }}">

        @foreach ($groupLabels as $groupKey => $groupLabel)
            @if ($activeGroup === 'all' || $activeGroup === $groupKey)
                @php $items = $settingsByGroup->get($groupKey, collect()); @endphp
                @if ($items->isNotEmpty())
                    <section class="rounded-2xl border border-white/[0.08] bg-[#0F1219] p-6">
                        <h2 class="font-display text-base font-semibold text-white">{{ $groupLabel }}</h2>
                        <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2">
                            @foreach ($items as $setting)
                                <div class="{{ $setting->type === 'textarea' ? 'md:col-span-2' : '' }}">
                                    <label for="setting-{{ $setting->key }}" class="block text-xs font-medium text-slate-300">
                                        {{ $setting->label }}
                                    </label>
                                    @if ($setting->type === 'textarea')
                                        <textarea
                                            id="setting-{{ $setting->key }}"
                                            name="settings[{{ $setting->key }}]"
                                            rows="3"
                                            class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#08090D] px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:border-violet-500 focus:outline-none"
                                        >{{ old('settings.' . $setting->key, $setting->value) }}</textarea>
                                    @else
                                        <input
                                            id="setting-{{ $setting->key }}"
                                            type="text"
                                            name="settings[{{ $setting->key }}]"
                                            value="{{ old('settings.' . $setting->key, $setting->value) }}"
                                            class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#08090D] px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:border-violet-500 focus:outline-none"
                                        >
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif
            @endif
        @endforeach

        <div class="sticky bottom-4 flex items-center justify-end gap-3 rounded-2xl border border-white/10 bg-[#0B0D13]/95 p-4 backdrop-blur-md">
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="rounded-xl border border-white/10 px-4 py-2 text-xs font-medium text-slate-300 hover:bg-white/5">
                Preview Live Site ↗
            </a>
            <button
                type="submit"
                class="cursor-pointer rounded-xl bg-gradient-to-r from-violet-600 to-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-violet-950/40 transition hover:brightness-110"
            >
                Save Website Changes
            </button>
        </div>
    </form>
@endsection
