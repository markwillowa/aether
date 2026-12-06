@extends('admin.layouts.app')

@section('title', ($isEditing ? 'Edit Theme' : 'New Theme') . ' — Aether Admin')
@section('heading', $isEditing ? 'Edit Theme: ' . $theme->name : 'Add Theme to Showcase')

@section('content')
    <form
        method="POST"
        action="{{ $isEditing ? route('admin.themes.update', $theme) : route('admin.themes.store') }}"
        enctype="multipart/form-data"
        class="max-w-3xl space-y-5 rounded-2xl border border-white/[0.08] bg-[#0F1219] p-6"
    >
        @csrf
        @if ($isEditing)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="name" class="block text-xs font-medium text-slate-300">Theme Name</label>
                <input id="name" name="name" type="text" required value="{{ old('name', $theme->name) }}" class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#08090D] px-3.5 py-2.5 text-sm text-white focus:border-violet-500 focus:outline-none">
            </div>
            <div>
                <label for="slug" class="block text-xs font-medium text-slate-300">URL Slug (optional)</label>
                <input id="slug" name="slug" type="text" value="{{ old('slug', $theme->slug) }}" placeholder="auto-generated-from-name" class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#08090D] px-3.5 py-2.5 font-mono text-sm text-white focus:border-violet-500 focus:outline-none">
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-5">
            <div>
                <label for="tier" class="block text-xs font-medium text-slate-300">Tier</label>
                <select id="tier" name="tier" class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#08090D] px-3.5 py-2.5 text-sm text-white focus:border-violet-500 focus:outline-none">
                    <option value="free" @selected(old('tier', $theme->tier) === 'free')>Free</option>
                    <option value="premium" @selected(old('tier', $theme->tier) === 'premium')>Premium</option>
                </select>
            </div>
            <div>
                <label for="price_label" class="block text-xs font-medium text-slate-300">Display Price</label>
                <input id="price_label" name="price_label" type="text" required value="{{ old('price_label', $theme->price_label) }}" placeholder="Free or $49" class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#08090D] px-3.5 py-2.5 text-sm text-white focus:border-violet-500 focus:outline-none">
            </div>
            <div>
                <label for="price_usd" class="block text-xs font-medium text-slate-300">PayPal USD</label>
                <input id="price_usd" name="price_usd" type="number" step="0.01" min="0" value="{{ old('price_usd', number_format(($theme->price_cents ?? 0) / 100, 2, '.', '')) }}" class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#08090D] px-3.5 py-2.5 font-mono text-sm text-white focus:border-violet-500 focus:outline-none">
            </div>
            <div>
                <label for="version" class="block text-xs font-medium text-slate-300">Version</label>
                <input id="version" name="version" type="text" required value="{{ old('version', $theme->version) }}" class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#08090D] px-3.5 py-2.5 font-mono text-sm text-white focus:border-violet-500 focus:outline-none">
            </div>
            <div>
                <label for="sort_order" class="block text-xs font-medium text-slate-300">Sort Order</label>
                <input id="sort_order" name="sort_order" type="number" min="0" max="999" required value="{{ old('sort_order', $theme->sort_order ?? 1) }}" class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#08090D] px-3.5 py-2.5 text-sm text-white focus:border-violet-500 focus:outline-none">
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div>
                <label for="category" class="block text-xs font-medium text-slate-300">Category</label>
                <input id="category" name="category" type="text" required value="{{ old('category', $theme->category) }}" placeholder="Flagship / Guild & WoE" class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#08090D] px-3.5 py-2.5 text-sm text-white focus:border-violet-500 focus:outline-none">
            </div>
            <div>
                <label for="aethercp_support" class="block text-xs font-medium text-slate-300">AetherCP Compatibility</label>
                <input id="aethercp_support" name="aethercp_support" type="text" required value="{{ old('aethercp_support', $theme->aethercp_support) }}" class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#08090D] px-3.5 py-2.5 font-mono text-sm text-white focus:border-violet-500 focus:outline-none">
            </div>
            <div>
                <label for="allowed_installations" class="block text-xs font-medium text-slate-300">Allowed Installs</label>
                <input id="allowed_installations" name="allowed_installations" type="number" min="1" max="100" value="{{ old('allowed_installations', $theme->allowed_installations ?? 1) }}" class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#08090D] px-3.5 py-2.5 text-sm text-white focus:border-violet-500 focus:outline-none">
            </div>
        </div>

        <div class="rounded-xl border border-white/[0.07] bg-[#08090D] p-4">
            <div class="grid grid-cols-1 items-center gap-4 sm:grid-cols-12">
                <div class="sm:col-span-5">
                    <img src="{{ asset($theme->image_path) }}" alt="Current preview" class="aspect-video w-full rounded-lg border border-white/10 object-cover">
                </div>
                <div class="space-y-3 sm:col-span-7">
                    <div>
                        <label for="image_file" class="block text-xs font-medium text-slate-300">Upload New Preview Image (JPG, PNG, WEBP up to 4MB)</label>
                        <input id="image_file" name="image_file" type="file" accept=".jpg,.jpeg,.png,.webp" class="mt-1.5 block w-full text-xs text-slate-300 file:mr-3 file:rounded-lg file:border file:border-white/10 file:bg-white/5 file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-white hover:file:bg-white/10">
                    </div>
                    <div>
                        <label for="image_path" class="block text-xs font-medium text-slate-400">Or Existing Asset Path</label>
                        <input id="image_path" name="image_path" type="text" value="{{ old('image_path', $theme->image_path) }}" class="mt-1 w-full rounded-lg border border-white/10 bg-[#0F1219] px-3 py-1.5 font-mono text-xs text-slate-200 focus:border-violet-500 focus:outline-none">
                    </div>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-white/[0.07] bg-[#08090D] p-4">
            <label for="package_file" class="block text-xs font-medium text-slate-300">Private Theme Package (.zip up to 50MB — stored privately)</label>
            <input id="package_file" name="package_file" type="file" accept=".zip" class="mt-1.5 block w-full text-xs text-slate-300 file:mr-3 file:rounded-lg file:border file:border-white/10 file:bg-white/5 file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-white hover:file:bg-white/10">
            @if ($theme->package_path)
                <p class="mt-2 font-mono text-[11px] text-emerald-300">Current private archive: {{ $theme->package_path }}</p>
            @endif
        </div>

        <div>
            <label for="description" class="block text-xs font-medium text-slate-300">Description</label>
            <textarea id="description" name="description" rows="3" required class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#08090D] px-3.5 py-2.5 text-sm text-white focus:border-violet-500 focus:outline-none">{{ old('description', $theme->description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="install_instructions" class="block text-xs font-medium text-slate-300">Installation Instructions</label>
                <textarea id="install_instructions" name="install_instructions" rows="4" class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#08090D] px-3.5 py-2.5 text-xs text-white focus:border-violet-500 focus:outline-none">{{ old('install_instructions', $theme->install_instructions) }}</textarea>
            </div>
            <div>
                <label for="update_notes" class="block text-xs font-medium text-slate-300">Update Notes</label>
                <textarea id="update_notes" name="update_notes" rows="4" class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#08090D] px-3.5 py-2.5 text-xs text-white focus:border-violet-500 focus:outline-none">{{ old('update_notes', $theme->update_notes) }}</textarea>
            </div>
        </div>

        <div>
            <label for="highlights_text" class="block text-xs font-medium text-slate-300">Package Highlights (one bullet per line)</label>
            <textarea id="highlights_text" name="highlights_text" rows="4" class="mt-1.5 w-full rounded-xl border border-white/10 bg-[#08090D] px-3.5 py-2.5 text-sm text-white focus:border-violet-500 focus:outline-none">{{ old('highlights_text', implode("\n", $theme->highlights ?? [])) }}</textarea>
        </div>

        <label class="flex items-center gap-2.5 text-sm text-slate-300">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $theme->is_active ?? true)) class="rounded border-white/20 bg-[#08090D] text-violet-600 focus:ring-violet-500">
            Show this theme on the public homepage &amp; marketplace
        </label>

        <div class="flex items-center justify-end gap-3 border-t border-white/[0.07] pt-5">
            <a href="{{ route('admin.themes.index') }}" class="rounded-xl border border-white/10 px-4 py-2 text-xs font-medium text-slate-300 hover:bg-white/5">Cancel</a>
            <button type="submit" class="cursor-pointer rounded-xl bg-gradient-to-r from-violet-600 to-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:brightness-110">
                {{ $isEditing ? 'Update Theme' : 'Save Theme' }}
            </button>
        </div>
    </form>
@endsection
