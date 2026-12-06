@extends('admin.layouts.app')

@section('title', ($isEditing ? 'Edit Feature' : 'New Feature') . ' — Aether Admin')
@section('heading', $isEditing ? 'Edit Feature' : 'Add Feature')

@section('content')
    <form
        method="POST"
        action="{{ $isEditing ? route('admin.features.update', $feature) : route('admin.features.store') }}"
        class="max-w-2xl space-y-5 rounded-2xl border border-white/[0.08] bg-[#0F1219] p-6"
    >
        @csrf
        @if ($isEditing)
            @method('PUT')
        @endif

        <div>
            <label for="title" class="block text-xs font-medium text-slate-300">Title</label>
            <input id="title" name="title" type="text" required value="{{ old('title', $feature->title) }}" class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#08090D] px-3.5 py-2.5 text-sm text-white focus:border-violet-500 focus:outline-none">
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div>
                <label for="tag" class="block text-xs font-medium text-slate-300">Badge Tag</label>
                <input id="tag" name="tag" type="text" required value="{{ old('tag', $feature->tag) }}" class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#08090D] px-3.5 py-2.5 text-sm text-white focus:border-violet-500 focus:outline-none">
            </div>
            <div>
                <label for="icon" class="block text-xs font-medium text-slate-300">Icon</label>
                <select id="icon" name="icon" class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#08090D] px-3.5 py-2.5 text-sm text-white focus:border-violet-500 focus:outline-none">
                    @foreach ($iconOptions as $iconKey => $iconLabel)
                        <option value="{{ $iconKey }}" @selected(old('icon', $feature->icon) === $iconKey)>{{ $iconLabel }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="sort_order" class="block text-xs font-medium text-slate-300">Sort Order</label>
                <input id="sort_order" name="sort_order" type="number" min="0" max="999" required value="{{ old('sort_order', $feature->sort_order ?? 1) }}" class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#08090D] px-3.5 py-2.5 text-sm text-white focus:border-violet-500 focus:outline-none">
            </div>
        </div>

        <div>
            <label for="description" class="block text-xs font-medium text-slate-300">Description</label>
            <textarea id="description" name="description" rows="4" required class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#08090D] px-3.5 py-2.5 text-sm text-white focus:border-violet-500 focus:outline-none">{{ old('description', $feature->description) }}</textarea>
        </div>

        <label class="flex items-center gap-2.5 text-sm text-slate-300">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $feature->is_active ?? true)) class="rounded border-white/20 bg-[#08090D] text-violet-600 focus:ring-violet-500">
            Show this feature on the public homepage
        </label>

        <div class="flex items-center justify-end gap-3 border-t border-white/[0.07] pt-5">
            <a href="{{ route('admin.features.index') }}" class="rounded-xl border border-white/10 px-4 py-2 text-xs font-medium text-slate-300 hover:bg-white/5">Cancel</a>
            <button type="submit" class="cursor-pointer rounded-xl bg-gradient-to-r from-violet-600 to-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:brightness-110">
                {{ $isEditing ? 'Update Feature' : 'Create Feature' }}
            </button>
        </div>
    </form>
@endsection
