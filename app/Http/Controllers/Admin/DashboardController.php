<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AetherFeature;
use App\Models\AetherSiteSetting;
use App\Models\AetherTheme;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'themes_total' => AetherTheme::query()->count(),
                'themes_free' => AetherTheme::query()->where('tier', 'free')->where('is_active', true)->count(),
                'themes_premium' => AetherTheme::query()->where('tier', 'premium')->where('is_active', true)->count(),
                'features_active' => AetherFeature::query()->where('is_active', true)->count(),
                'settings_count' => AetherSiteSetting::query()->count(),
            ],
            'recentThemes' => AetherTheme::query()->orderBy('sort_order')->orderBy('id')->take(4)->get(),
        ]);
    }
}
