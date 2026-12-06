<?php

namespace App\Http\Controllers;

use App\Models\AetherDownloadLog;
use App\Models\AetherTheme;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ThemeMarketplaceController extends Controller
{
    public function index(Request $request): View
    {
        $tier = $request->query('tier', 'all');
        $search = trim((string) $request->query('q', ''));

        $query = AetherTheme::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id');

        if (in_array($tier, ['free', 'premium'], true)) {
            $query->where('tier', $tier);
        } else {
            $tier = 'all';
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        return view('marketplace.index', [
            'themes' => $query->get(),
            'activeTier' => $tier,
            'search' => $search,
        ]);
    }

    public function show(Request $request, AetherTheme $theme): View
    {
        if (! $theme->is_active && ! $request->user()?->is_admin) {
            abort(404);
        }

        $license = $request->user()?->activeLicenseFor($theme);

        return view('marketplace.show', [
            'theme' => $theme,
            'license' => $license,
            'paypalConfigured' => filled(config('services.paypal.client_id')) && filled(config('services.paypal.client_secret')),
            'paypalMode' => config('services.paypal.mode', 'sandbox'),
        ]);
    }

    public function download(Request $request, AetherTheme $theme): StreamedResponse|RedirectResponse
    {
        $user = $request->user();

        if (! $theme->is_active && ! $user?->is_admin) {
            abort(404);
        }

        $license = null;

        if ($theme->isPremium()) {
            if (! $user) {
                return redirect()->guest(route('login'))
                    ->with('status', 'Please sign in to access your purchased theme downloads.');
            }

            if (! $user->is_admin) {
                $license = $user->activeLicenseFor($theme);
                if (! $license) {
                    abort(403, 'A verified purchase and active license are required to download this premium theme.');
                }
            }
        }

        $diskName = $theme->package_disk ?: config('aether.storage_disk', 'local');
        $packagePath = $theme->package_path;

        if (empty($packagePath) || ! Storage::disk($diskName)->exists($packagePath)) {
            return redirect()
                ->route('themes.show', $theme)
                ->withErrors(['download' => 'Theme archive package is not yet uploaded. Please contact support.']);
        }

        AetherDownloadLog::query()->create([
            'user_id' => $user?->id,
            'theme_id' => $theme->id,
            'license_id' => $license?->id,
            'theme_version' => $theme->version,
            'ip_address' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 255),
            'downloaded_at' => now(),
        ]);

        if ($diskName === 's3') {
            $presignedUrl = Storage::disk('s3')->temporaryUrl(
                $packagePath,
                now()->addMinutes(5),
                ['ResponseContentDisposition' => 'attachment; filename="' . $theme->slug . '-' . $theme->version . '.zip"']
            );

            return redirect()->away($presignedUrl);
        }

        $filename = $theme->slug . '-' . $theme->version . '.zip';

        return Storage::disk($diskName)->download($packagePath, $filename);
    }
}
