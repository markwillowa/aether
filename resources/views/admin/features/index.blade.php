@extends('admin.layouts.app')

@section('title', 'Features Manager — Aether Admin')
@section('heading', 'Features Section')

@section('content')
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <p class="text-sm text-slate-400">Manage the feature cards displayed in the homepage Capabilities grid.</p>
        <a
            href="{{ route('admin.features.create') }}"
            class="inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-violet-600 to-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:brightness-110"
        >
            + Add Feature
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-white/[0.08] bg-[#0F1219]">
        <table class="min-w-full divide-y divide-white/[0.07] text-left text-sm">
            <thead class="bg-white/[0.02] text-xs uppercase tracking-wider text-slate-400">
                <tr>
                    <th class="px-5 py-3.5">Order</th>
                    <th class="px-5 py-3.5">Feature</th>
                    <th class="px-5 py-3.5">Tag</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/[0.06]">
                @forelse ($features as $feature)
                    <tr>
                        <td class="px-5 py-4 font-mono text-xs text-slate-400">{{ $feature->sort_order }}</td>
                        <td class="px-5 py-4">
                            <div class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-white/10 bg-white/[0.03]">
                                    <x-feature-icon :name="$feature->icon" />
                                </span>
                                <div>
                                    <div class="font-semibold text-white">{{ $feature->title }}</div>
                                    <div class="mt-0.5 max-w-md text-xs text-slate-400">{{ $feature->description }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4 text-xs text-slate-300">{{ $feature->tag }}</td>
                        <td class="px-5 py-4">
                            @if ($feature->is_active)
                                <span class="rounded-full border border-emerald-400/30 bg-emerald-500/15 px-2.5 py-0.5 text-xs font-medium text-emerald-300">Active</span>
                            @else
                                <span class="rounded-full border border-white/10 bg-white/5 px-2.5 py-0.5 text-xs font-medium text-slate-400">Hidden</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('admin.features.edit', $feature) }}" class="rounded-lg border border-white/10 px-3 py-1.5 text-xs text-slate-200 hover:bg-white/5">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.features.destroy', $feature) }}" onsubmit="return confirm('Delete this feature?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="cursor-pointer rounded-lg border border-rose-500/20 px-3 py-1.5 text-xs text-rose-300 hover:bg-rose-500/10">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-sm text-slate-400">No features configured yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
