<?php

namespace App\Services;

use App\Models\AetherFeature;
use App\Models\AetherSiteSetting;
use App\Models\AetherTheme;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class AetherContentService
{
    public const CACHE_KEY = 'aether.homepage.content';

    /**
     * Load all homepage settings, active features, and active themes with caching.
     *
     * @return array{settings: array<string, string>, features: array<int, array<string, mixed>>, themes: array<int, array<string, mixed>>}
     */
    public function getHomepageData(): array
    {
        return Cache::remember(self::CACHE_KEY, now()->addMinutes(30), function (): array {
            return [
                'settings' => $this->loadSettings(),
                'features' => $this->loadFeatures(),
                'themes' => $this->loadThemes(),
            ];
        });
    }

    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * @return array<string, string>
     */
    private function loadSettings(): array
    {
        $defaults = $this->defaultSettings();

        if (! Schema::hasTable('aether_site_settings')) {
            return $defaults;
        }

        $stored = AetherSiteSetting::query()
            ->pluck('value', 'key')
            ->map(fn ($value) => (string) ($value ?? ''))
            ->all();

        return array_merge($defaults, $stored);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function loadFeatures(): array
    {
        if (! Schema::hasTable('aether_features')) {
            return config('aether.features', []);
        }

        $rows = AetherFeature::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        if ($rows->isEmpty() && AetherFeature::query()->count() === 0) {
            return config('aether.features', []);
        }

        return $rows->map(fn (AetherFeature $feature) => [
            'id' => $feature->id,
            'title' => $feature->title,
            'description' => $feature->description,
            'icon' => $feature->icon,
            'tag' => $feature->tag,
        ])->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function loadThemes(): array
    {
        if (! Schema::hasTable('aether_themes')) {
            return config('aether.themes', []);
        }

        $rows = AetherTheme::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        if ($rows->isEmpty() && AetherTheme::query()->count() === 0) {
            return config('aether.themes', []);
        }

        return $rows->map(fn (AetherTheme $theme) => [
            'id' => $theme->id,
            'slug' => $theme->slug,
            'name' => $theme->name,
            'tier' => $theme->tier,
            'tier_label' => $theme->tier === 'premium' ? 'Premium' : 'Free',
            'price' => $theme->formattedPrice(),
            'price_cents' => $theme->price_cents,
            'currency' => $theme->currency,
            'category' => $theme->category,
            'version' => $theme->version,
            'aethercp_support' => $theme->aethercp_support,
            'image' => $theme->image_path,
            'description' => $theme->description,
            'install_instructions' => $theme->install_instructions,
            'update_notes' => $theme->update_notes,
            'highlights' => $theme->highlights ?? [],
        ])->all();
    }

    /**
     * @return array<string, string>
     */
    public function defaultSettings(): array
    {
        return [
            'brand_name' => 'Aether',
            'brand_subtitle' => 'AetherCP & Themes',
            'support_email' => 'support@aethercp.example',
            'hero_badge' => 'AetherCP & Ragnarok Online Theme Studio',
            'hero_headline' => 'Power Your Ragnarok Online Server with Aether.',
            'hero_description' => 'Build, customize, and manage your Ragnarok Online server with powerful control panel solutions and professionally designed themes.',
            'hero_primary_cta' => 'Explore Themes',
            'hero_secondary_cta' => 'Discover AetherCP',
            'hero_stat_1_title' => 'AetherCP',
            'hero_stat_1_sub' => 'Modern PHP/Laravel Core',
            'hero_stat_2_title' => 'Free & Pro',
            'hero_stat_2_sub' => 'Curated RO Themes',
            'hero_stat_3_title' => 'Mobile-First',
            'hero_stat_3_sub' => 'Responsive By Default',
            'aethercp_eyebrow' => 'AetherCP Platform',
            'aethercp_heading' => 'A modern control panel engineered for serious Ragnarok Online servers.',
            'aethercp_description' => 'AetherCP replaces aging control panel templates with a structured Laravel architecture, crisp administrative tools, and native theme modularity—giving players and staff a fast, dependable experience from day one.',
            'aethercp_bullet_1' => 'Account management, character inspection, guild & WoE visibility, and clean role permissions.',
            'aethercp_bullet_2' => 'Drop-in compatibility with both free starter themes and flagship premium theme suites.',
            'aethercp_bullet_3' => 'Built strictly as software and design infrastructure—bring your own hosting and domain.',
            'features_eyebrow' => 'Capabilities',
            'features_heading' => 'Everything server owners need to launch and operate cleanly.',
            'features_description' => 'Designed like modern SaaS infrastructure so your Ragnarok Online community gets clarity, speed, and polish on every device.',
            'themes_eyebrow' => 'Theme Showcase',
            'themes_heading' => 'Free and premium themes crafted for AetherCP.',
            'themes_description' => 'Start with a free open layout or choose a flagship premium theme with War of Emperium leaderboards, glassmorphic telemetry, and priority updates.',
            'about_eyebrow' => 'About Aether',
            'about_heading' => 'Focused software craftsmanship for Ragnarok Online communities.',
            'about_paragraph_1' => 'Aether is the creator and maintainer of AetherCP and an expanding library of free and premium Ragnarok Online website themes. Our focus is straightforward: give server administrators reliable control panel tooling and cohesive web storefronts without outdated templates or fragile hacks.',
            'about_paragraph_2' => 'We specialize exclusively in control panel software and digital website themes—we do not sell domain names or generic hosting bundles—so every engineering cycle goes directly into performance, security, and visual craft.',
            'about_commitment_title' => 'Commitment to Server Owners',
            'about_commitment_text' => 'Clean codebases, non-destructive upgrades, responsive layouts, and long-term compatibility with evolving Ragnarok Online episodes.',
            'cta_heading' => 'Ready to elevate your Ragnarok Online server presence?',
            'cta_description' => 'Browse our curated free and premium themes or explore how AetherCP powers modern server administration.',
            'cta_primary_cta' => 'Explore Themes',
            'cta_secondary_cta' => 'Discover AetherCP',
            'footer_tagline' => 'Software and website theme studio dedicated to Ragnarok Online server owners. Creator of AetherCP and curated free and premium themes.',
            'footer_disclaimer' => 'Software & digital themes only — Aether does not sell domain names.',
            'docs_summary' => 'Aether documentation covers AetherCP installation, server database bridge setup, theme structure, and template customization guides. Full searchable documentation will be linked in the upcoming release.',
            'support_summary' => 'Need help configuring AetherCP or installing a theme? Customer Support tickets and assistance are included in the Customer Portal phase. Contact: support@aethercp.example.',
            'terms_summary' => 'Aether digital theme licenses grant usage rights per authorized server deployment. Redistribution or resale of theme source packages is prohibited. Free themes are provided under their respective open usage terms.',
            'privacy_summary' => 'Aether collects only the minimum account and order information required to deliver purchased theme packages, manage license keys, and provide customer support.',
        ];
    }
}
