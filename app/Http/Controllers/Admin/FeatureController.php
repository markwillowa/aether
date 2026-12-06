<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AetherFeature;
use App\Services\AetherContentService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FeatureController extends Controller
{
    private const ICON_OPTIONS = [
        'terminal' => 'Terminal (Control Panel)',
        'palette' => 'Palette (Customizable Themes)',
        'devices' => 'Devices (Responsive Layouts)',
        'sliders' => 'Sliders (Administration)',
        'layers' => 'Layers (Theme Customization)',
        'sparkles' => 'Sparkles (Improvements)',
    ];

    public function index(): View
    {
        $features = AetherFeature::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.features.index', [
            'features' => $features,
        ]);
    }

    public function create(): View
    {
        return view('admin.features.form', [
            'feature' => new AetherFeature(['icon' => 'terminal', 'sort_order' => 1, 'is_active' => true]),
            'iconOptions' => self::ICON_OPTIONS,
            'isEditing' => false,
        ]);
    }

    public function store(Request $request, AetherContentService $contentService): RedirectResponse
    {
        $data = $this->validateFeature($request);
        AetherFeature::query()->create($data);
        $contentService->clearCache();

        return redirect()->route('admin.features.index')->with('status', 'Feature created successfully.');
    }

    public function edit(AetherFeature $feature): View
    {
        return view('admin.features.form', [
            'feature' => $feature,
            'iconOptions' => self::ICON_OPTIONS,
            'isEditing' => true,
        ]);
    }

    public function update(Request $request, AetherFeature $feature, AetherContentService $contentService): RedirectResponse
    {
        $data = $this->validateFeature($request);
        $feature->update($data);
        $contentService->clearCache();

        return redirect()->route('admin.features.index')->with('status', 'Feature updated successfully.');
    }

    public function destroy(AetherFeature $feature, AetherContentService $contentService): RedirectResponse
    {
        $feature->delete();
        $contentService->clearCache();

        return redirect()->route('admin.features.index')->with('status', 'Feature deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateFeature(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'tag' => ['required', 'string', 'max:60'],
            'icon' => ['required', Rule::in(array_keys(self::ICON_OPTIONS))],
            'description' => ['required', 'string', 'max:1000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
