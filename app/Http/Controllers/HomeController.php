<?php

namespace App\Http\Controllers;

use App\Services\AetherContentService;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /**
     * Render the official Aether homepage from editable CMS content.
     */
    public function index(AetherContentService $contentService): View
    {
        $data = $contentService->getHomepageData();

        return view('home', [
            'settings' => $data['settings'],
            'features' => $data['features'],
            'themes' => $data['themes'],
        ]);
    }
}
