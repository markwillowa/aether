<?php

namespace Database\Seeders;

use App\Models\AetherFeature;
use App\Models\AetherSiteSetting;
use App\Models\AetherTheme;
use App\Models\User;
use App\Services\AetherContentService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class AetherContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedUsers();
        $this->seedSiteSettings();
        $this->seedFeatures();
        $this->seedThemes();

        app(AetherContentService::class)->clearCache();
    }

    private function seedUsers(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@aethercp.local'],
            [
                'name' => 'Aether Administrator',
                'password' => Hash::make('AetherAdmin!2026'),
                'is_admin' => true,
            ]
        );

        User::query()->firstOrCreate(
            ['email' => 'customer@aethercp.local'],
            [
                'name' => 'Sample Server Owner',
                'password' => Hash::make('CustomerPass!2026'),
                'is_admin' => false,
            ]
        );
    }

    private function seedSiteSettings(): void
    {
        $defaults = app(AetherContentService::class)->defaultSettings();

        $meta = [
            'brand_name' => ['group' => 'brand', 'label' => 'Brand Name', 'type' => 'text'],
            'brand_subtitle' => ['group' => 'brand', 'label' => 'Navbar Subtitle', 'type' => 'text'],
            'support_email' => ['group' => 'brand', 'label' => 'Support Email', 'type' => 'text'],
            'hero_badge' => ['group' => 'hero', 'label' => 'Hero Eyebrow Badge', 'type' => 'text'],
            'hero_headline' => ['group' => 'hero', 'label' => 'Hero Headline', 'type' => 'text'],
            'hero_description' => ['group' => 'hero', 'label' => 'Hero Description', 'type' => 'textarea'],
            'hero_primary_cta' => ['group' => 'hero', 'label' => 'Primary Button Label', 'type' => 'text'],
            'hero_secondary_cta' => ['group' => 'hero', 'label' => 'Secondary Button Label', 'type' => 'text'],
            'hero_stat_1_title' => ['group' => 'hero', 'label' => 'Hero Stat 1 Title', 'type' => 'text'],
            'hero_stat_1_sub' => ['group' => 'hero', 'label' => 'Hero Stat 1 Subtitle', 'type' => 'text'],
            'hero_stat_2_title' => ['group' => 'hero', 'label' => 'Hero Stat 2 Title', 'type' => 'text'],
            'hero_stat_2_sub' => ['group' => 'hero', 'label' => 'Hero Stat 2 Subtitle', 'type' => 'text'],
            'hero_stat_3_title' => ['group' => 'hero', 'label' => 'Hero Stat 3 Title', 'type' => 'text'],
            'hero_stat_3_sub' => ['group' => 'hero', 'label' => 'Hero Stat 3 Subtitle', 'type' => 'text'],
            'aethercp_eyebrow' => ['group' => 'aethercp', 'label' => 'AetherCP Eyebrow', 'type' => 'text'],
            'aethercp_heading' => ['group' => 'aethercp', 'label' => 'AetherCP Heading', 'type' => 'text'],
            'aethercp_description' => ['group' => 'aethercp', 'label' => 'AetherCP Description', 'type' => 'textarea'],
            'aethercp_bullet_1' => ['group' => 'aethercp', 'label' => 'AetherCP Highlight 1', 'type' => 'text'],
            'aethercp_bullet_2' => ['group' => 'aethercp', 'label' => 'AetherCP Highlight 2', 'type' => 'text'],
            'aethercp_bullet_3' => ['group' => 'aethercp', 'label' => 'AetherCP Highlight 3', 'type' => 'text'],
            'features_eyebrow' => ['group' => 'sections', 'label' => 'Features Eyebrow', 'type' => 'text'],
            'features_heading' => ['group' => 'sections', 'label' => 'Features Heading', 'type' => 'text'],
            'features_description' => ['group' => 'sections', 'label' => 'Features Description', 'type' => 'textarea'],
            'themes_eyebrow' => ['group' => 'sections', 'label' => 'Themes Eyebrow', 'type' => 'text'],
            'themes_heading' => ['group' => 'sections', 'label' => 'Themes Heading', 'type' => 'text'],
            'themes_description' => ['group' => 'sections', 'label' => 'Themes Description', 'type' => 'textarea'],
            'about_eyebrow' => ['group' => 'about', 'label' => 'About Eyebrow', 'type' => 'text'],
            'about_heading' => ['group' => 'about', 'label' => 'About Heading', 'type' => 'text'],
            'about_paragraph_1' => ['group' => 'about', 'label' => 'About Paragraph 1', 'type' => 'textarea'],
            'about_paragraph_2' => ['group' => 'about', 'label' => 'About Paragraph 2', 'type' => 'textarea'],
            'about_commitment_title' => ['group' => 'about', 'label' => 'Commitment Box Title', 'type' => 'text'],
            'about_commitment_text' => ['group' => 'about', 'label' => 'Commitment Box Description', 'type' => 'textarea'],
            'cta_heading' => ['group' => 'cta', 'label' => 'Call to Action Heading', 'type' => 'text'],
            'cta_description' => ['group' => 'cta', 'label' => 'Call to Action Description', 'type' => 'textarea'],
            'cta_primary_cta' => ['group' => 'cta', 'label' => 'CTA Primary Button', 'type' => 'text'],
            'cta_secondary_cta' => ['group' => 'cta', 'label' => 'CTA Secondary Button', 'type' => 'text'],
            'footer_tagline' => ['group' => 'resources', 'label' => 'Footer Description', 'type' => 'textarea'],
            'footer_disclaimer' => ['group' => 'resources', 'label' => 'Footer Business Note', 'type' => 'text'],
            'docs_summary' => ['group' => 'resources', 'label' => 'Documentation Modal Content', 'type' => 'textarea'],
            'support_summary' => ['group' => 'resources', 'label' => 'Support Modal Content', 'type' => 'textarea'],
            'terms_summary' => ['group' => 'resources', 'label' => 'Terms & Conditions Modal Content', 'type' => 'textarea'],
            'privacy_summary' => ['group' => 'resources', 'label' => 'Privacy Policy Modal Content', 'type' => 'textarea'],
        ];

        $order = 1;
        foreach ($defaults as $key => $value) {
            $config = $meta[$key] ?? ['group' => 'general', 'label' => $key, 'type' => 'text'];

            AetherSiteSetting::query()->firstOrCreate(
                ['key' => $key],
                [
                    'group' => $config['group'],
                    'label' => $config['label'],
                    'type' => $config['type'],
                    'value' => $value,
                    'sort_order' => $order++,
                ]
            );
        }
    }

    private function seedFeatures(): void
    {
        if (AetherFeature::query()->count() > 0) {
            return;
        }

        foreach (config('aether.features', []) as $index => $feature) {
            AetherFeature::query()->create([
                'title' => $feature['title'],
                'description' => $feature['description'],
                'icon' => $feature['icon'],
                'tag' => $feature['tag'],
                'sort_order' => $index + 1,
                'is_active' => true,
            ]);
        }
    }

    private function seedThemes(): void
    {
        $marketplaceDefaults = [
            'aether-core' => [
                'price_cents' => 0,
                'install_instructions' => "1. Extract the package into your AetherCP themes directory (resources/themes/aether-core).\n2. Open AetherCP Admin -> Appearance -> Themes and activate Aether Core.\n3. Configure your server rates and Discord invite inside theme.json.",
                'update_notes' => 'v1.4.0 — Added responsive server status pill and updated Tailwind v4 layout tokens.',
                'allowed_installations' => 1,
            ],
            'valhalla-minimal' => [
                'price_cents' => 0,
                'install_instructions' => "1. Extract into resources/themes/valhalla-minimal.\n2. Activate Valhalla Minimal in AetherCP Appearance settings.\n3. Update WoE castle schedule entries in config/woe.php.",
                'update_notes' => 'v1.2.1 — Improved mobile WoE schedule table spacing and patch note badges.',
                'allowed_installations' => 1,
            ],
            'midgard-obsidian' => [
                'price_cents' => 4900,
                'install_instructions' => "1. Download your licensed package from the Aether Customer Dashboard.\n2. Upload into resources/themes/midgard-obsidian and enter your AETH-* license key in AetherCP.\n3. Configure castle emblems, WoE timers, and guild ranking cache interval.",
                'update_notes' => 'v2.1.0 — Added Episode 18.1 telemetry bar, castle status badges, and faster guild leaderboard queries.',
                'allowed_installations' => 2,
            ],
            'celestial-sanctum' => [
                'price_cents' => 6900,
                'install_instructions' => "1. Download the Celestial Sanctum archive from your Aether Customer Dashboard.\n2. Extract into resources/themes/celestial-sanctum and bind your license key.\n3. Customize accent gradients and player/guild ranking widgets via theme.json.",
                'update_notes' => 'v2.0.3 — Enhanced glassmorphic panel contrast and added dual ranking widget presets.',
                'allowed_installations' => 2,
            ],
        ];

        if (AetherTheme::query()->count() === 0) {
            foreach (config('aether.themes', []) as $index => $theme) {
                $slug = $theme['slug'];
                $extra = $marketplaceDefaults[$slug] ?? [
                    'price_cents' => $theme['tier'] === 'premium' ? 4900 : 0,
                    'install_instructions' => 'Extract into AetherCP resources/themes/ and activate in Appearance settings.',
                    'update_notes' => $theme['version'] . ' — Initial release.',
                    'allowed_installations' => 1,
                ];

                $packagePath = $this->ensureStarterPackage($slug, $theme['name'], $theme['version'], $extra['install_instructions']);

                AetherTheme::query()->create([
                    'slug' => $slug,
                    'name' => $theme['name'],
                    'tier' => $theme['tier'],
                    'price_label' => $theme['price'],
                    'price_cents' => $extra['price_cents'],
                    'currency' => 'USD',
                    'category' => $theme['category'],
                    'version' => $theme['version'],
                    'aethercp_support' => $theme['aethercp_support'],
                    'image_path' => $theme['image'],
                    'package_disk' => 'local',
                    'package_path' => $packagePath,
                    'description' => $theme['description'],
                    'install_instructions' => $extra['install_instructions'],
                    'update_notes' => $extra['update_notes'],
                    'allowed_installations' => $extra['allowed_installations'],
                    'highlights' => $theme['highlights'],
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]);
            }

            return;
        }

        // Backfill newly added marketplace columns on existing seeded rows
        foreach (AetherTheme::query()->get() as $existing) {
            $extra = $marketplaceDefaults[$existing->slug] ?? null;
            $updates = [];

            if ($existing->tier === 'premium' && $existing->price_cents === 0) {
                $numeric = (int) preg_replace('/[^0-9]/', '', (string) $existing->price_label);
                $updates['price_cents'] = $extra['price_cents'] ?? ($numeric > 0 ? $numeric * 100 : 4900);
            }

            if (empty($existing->install_instructions)) {
                $updates['install_instructions'] = $extra['install_instructions']
                    ?? 'Extract into your AetherCP themes directory and activate from Appearance settings.';
            }

            if (empty($existing->update_notes)) {
                $updates['update_notes'] = $extra['update_notes'] ?? ($existing->version . ' — Latest stable package.');
            }

            if (empty($existing->package_path)) {
                $updates['package_disk'] = 'local';
                $updates['package_path'] = $this->ensureStarterPackage(
                    $existing->slug,
                    $existing->name,
                    $existing->version,
                    $updates['install_instructions'] ?? $existing->install_instructions
                );
            }

            if ($extra !== null && $existing->allowed_installations === 1) {
                $updates['allowed_installations'] = $extra['allowed_installations'];
            }

            if ($updates !== []) {
                $existing->update($updates);
            }
        }
    }

    private function ensureStarterPackage(string $slug, string $name, string $version, string $instructions): string
    {
        $relativePath = "themes/packages/{$slug}-{$version}.zip";
        $disk = Storage::disk('local');

        if ($disk->exists($relativePath)) {
            return $relativePath;
        }

        $fullPath = $disk->path($relativePath);
        $dir = dirname($fullPath);
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        if (class_exists(ZipArchive::class)) {
            $zip = new ZipArchive();
            if ($zip->open($fullPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
                $zip->addFromString('README.txt', "{$name} ({$version})\n\nInstallation:\n{$instructions}\n");
                $zip->addFromString('theme.json', json_encode([
                    'name' => $name,
                    'slug' => $slug,
                    'version' => $version,
                    'provider' => 'Aether',
                ], JSON_PRETTY_PRINT));
                $zip->close();

                return $relativePath;
            }
        }

        $disk->put($relativePath, "Aether Theme Package: {$name} ({$version})\n{$instructions}\n");

        return $relativePath;
    }
}
