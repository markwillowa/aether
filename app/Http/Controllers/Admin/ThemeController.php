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
                'version' => 'v1.0.0',
                'aethercp_support' => 'AetherCP 2.x+',
                'image_path' => 'images/themes/aether-core.jpg',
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
            'category' => ['required', 'string', 'max:100'],
            'version' => ['required', 'string', 'max:40'],
            'aethercp_support' => ['required', 'string', 'max:80'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'description' => ['required', 'string', 'max:1500'],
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

        return [
            'name' => $validated['name'],
            'slug' => $slug,
            'tier' => $validated['tier'],
            'price_label' => $validated['price_label'],
            'category' => $validated['category'],
            'version' => $validated['version'],
            'aethercp_support' => $validated['aethercp_support'],
            'image_path' => trim((string) ($validated['image_path'] ?? '')),
            'description' => $validated['description'],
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
