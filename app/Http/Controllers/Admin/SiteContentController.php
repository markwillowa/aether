<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AetherSiteSetting;
use App\Services\AetherContentService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SiteContentController extends Controller
{
    public function edit(Request $request): View
    {
        $groupLabels = [
            'brand' => 'Brand & Contact',
            'hero' => 'Hero Section',
            'aethercp' => 'AetherCP Spotlight',
            'sections' => 'Section Headings',
            'about' => 'About Section',
            'cta' => 'Call to Action',
            'resources' => 'Footer & Info Modals',
        ];

        $settingsByGroup = AetherSiteSetting::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->groupBy('group');

        $activeGroup = $request->query('group', 'all');

        return view('admin.content.edit', [
            'groupLabels' => $groupLabels,
            'settingsByGroup' => $settingsByGroup,
            'activeGroup' => array_key_exists($activeGroup, $groupLabels) ? $activeGroup : 'all',
        ]);
    }

    public function update(Request $request, AetherContentService $contentService): RedirectResponse
    {
        $validated = $request->validate([
            'settings' => ['required', 'array'],
            'settings.*' => ['nullable', 'string', 'max:4000'],
        ]);

        $validKeys = AetherSiteSetting::query()->pluck('key')->flip();

        foreach ($validated['settings'] as $key => $value) {
            if (! $validKeys->has($key)) {
                continue;
            }

            AetherSiteSetting::query()
                ->where('key', $key)
                ->update(['value' => trim((string) ($value ?? ''))]);
        }

        $contentService->clearCache();

        return redirect()
            ->route('admin.content.edit', ['group' => $request->input('active_group', 'all')])
            ->with('status', 'Website content updated successfully.');
    }
}
