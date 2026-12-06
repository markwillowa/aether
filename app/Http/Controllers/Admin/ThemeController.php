<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AetherTheme;
use App\Services\AetherContentService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ThemeController extends Controller
{
    public function index(): View
    {
        $themes = AetherTheme::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.themes.index', [
            'themes' => $themes,
        ]);
    }

    public function create(): View
    {
        return view('admin.themes.form', [
            'theme' => new AetherTheme([
                'tier' => 'free',
                'price_label' => 'Free',
                'price_cents' => 0,
                'currency' => 'USD',
                'version' => 'v1.0.0',
                'aethercp_support' => 'AetherCP 2.x+',
                'image_path' => 'images/themes/aether-core.jpg',
                'allowed_installations' => 1,
                'sort_order' => 1,
                'is_active' => true,
            ]),
            'isEditing' => false,
        ]);
    }

    public function store(Request $request, AetherContentService $contentService): RedirectResponse
    {
        $data = $this->validateTheme($request);
        $data['image_path'] = $this->resolveImagePath($request, $data['image_path'] ?? 'images/themes/aether-core.jpg');

        if ($request->hasFile('package_file')) {
            $disk = config('aether.storage_disk', 'local');
            $data['package_disk'] = $disk;
            $data['package_path'] = $request->file('package_file')->store('themes/packages', $disk);
        }

        AetherTheme::query()->create($data);
        $contentService->clearCache();

        return redirect()->route('admin.themes.index')->with('status', 'Theme added to showcase.');
    }

    public function edit(AetherTheme $theme): View
    {
        return view('admin.themes.form', [
            'theme' => $theme,
            'isEditing' => true,
        ]);
    }

    public function update(Request $request, AetherTheme $theme, AetherContentService $contentService): RedirectResponse
    {
        $data = $this->validateTheme($request, $theme->id);
        $previousImage = $theme->image_path;
        $data['image_path'] = $this->resolveImagePath($request, $data['image_path'] ?? $previousImage);

        if ($request->hasFile('package_file')) {
            $disk = config('aether.storage_disk', 'local');
            $previousPackage = $theme->package_path;
            $previousDisk = $theme->package_disk ?: $disk;

            $data['package_disk'] = $disk;
            $data['package_path'] = $request->file('package_file')->store('themes/packages', $disk);

            if (! empty($previousPackage)) {
                Storage::disk($previousDisk)->delete($previousPackage);
            }
        }

        $theme->update($data);

        if ($request->hasFile('image_file') && str_starts_with($previousImage, 'uploads/themes/')) {
            Storage::disk('theme_previews')->delete(Str::after($previousImage, 'uploads/themes/'));
        }

        $contentService->clearCache();

        return redirect()->route('admin.themes.index')->with('status', 'Theme updated successfully.');
    }

    public function destroy(AetherTheme $theme, AetherContentService $contentService): RedirectResponse
    {
        if (str_starts_with($theme->image_path, 'uploads/themes/')) {
            Storage::disk('theme_previews')->delete(Str::after($theme->image_path, 'uploads/themes/'));
        }

        if (! empty($theme->package_path)) {
            Storage::disk($theme->package_disk ?: 'local')->delete($theme->package_path);
        }

        $theme->delete();
        $contentService->clearCache();

        return redirect()->route('admin.themes.index')->with('status', 'Theme removed from showcase.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateTheme(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => [
                'nullable',
                'string',
                'max:120',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('aether_themes', 'slug')->ignore($ignoreId),
            ],
            'tier' => ['required', Rule::in(['free', 'premium'])],
            'price_label' => ['required', 'string', 'max:40'],
            'price_usd' => ['nullable', 'numeric', 'min:0', 'max:9999'],
            'category' => ['required', 'string', 'max:100'],
            'version' => ['required', 'string', 'max:40'],
            'aethercp_support' => ['required', 'string', 'max:80'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'package_file' => ['nullable', 'file', 'mimes:zip', 'max:51200'],
            'description' => ['required', 'string', 'max:1500'],
            'install_instructions' => ['nullable', 'string', 'max:4000'],
            'update_notes' => ['nullable', 'string', 'max:2000'],
            'allowed_installations' => ['nullable', 'integer', 'min:1', 'max:100'],
            'highlights_text' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
        ]);

        $slug = trim((string) ($validated['slug'] ?? ''));
        if ($slug === '') {
            $slug = Str::slug($validated['name']);
        }

        $highlights = collect(preg_split('/\r\n|\r|\n/', (string) ($validated['highlights_text'] ?? '')))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();

        $priceCents = 0;
        if ($validated['tier'] === 'premium') {
            if (isset($validated['price_usd']) && $validated['price_usd'] !== '') {
                $priceCents = (int) round(((float) $validated['price_usd']) * 100);
            } else {
                $numeric = (float) preg_replace('/[^0-9.]/', '', (string) $validated['price_label']);
                $priceCents = (int) round($numeric * 100);
            }
        }

        return [
            'name' => $validated['name'],
            'slug' => $slug,
            'tier' => $validated['tier'],
            'price_label' => $validated['tier'] === 'free' ? 'Free' : $validated['price_label'],
            'price_cents' => $priceCents,
            'currency' => config('services.paypal.currency', 'USD'),
            'category' => $validated['category'],
            'version' => $validated['version'],
            'aethercp_support' => $validated['aethercp_support'],
            'image_path' => trim((string) ($validated['image_path'] ?? '')),
            'description' => $validated['description'],
            'install_instructions' => $validated['install_instructions'] ?? null,
            'update_notes' => $validated['update_notes'] ?? null,
            'allowed_installations' => (int) ($validated['allowed_installations'] ?? 1),
            'highlights' => $highlights,
            'sort_order' => (int) $validated['sort_order'],
            'is_active' => $request->boolean('is_active'),
        ];
    }

    private function resolveImagePath(Request $request, string $fallbackPath): string
    {
        if ($request->hasFile('image_file')) {
            $stored = $request->file('image_file')->store('', 'theme_previews');

            return 'uploads/themes/' . $stored;
        }

        $clean = ltrim(trim($fallbackPath), '/');

        return $clean !== '' ? $clean : 'images/themes/aether-core.jpg';
    }
}
