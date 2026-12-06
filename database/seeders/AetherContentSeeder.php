<?php

namespace Database\Seeders;

use App\Models\AetherFeature;
use App\Models\AetherSiteSetting;
use App\Models\AetherTheme;
use App\Models\User;
use App\Services\AetherContentService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AetherContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedAdminUser();
        $this->seedSiteSettings();
        $this->seedFeatures();
        $this->seedThemes();

        app(AetherContentService::class)->clearCache();
    }

    private function seedAdminUser(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@aethercp.local'],
            [
                'name' => 'Aether Administrator',
                'password' => Hash::make('AetherAdmin!2026'),
                'is_admin' => true,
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
        if (AetherTheme::query()->count() > 0) {
            return;
        }

        foreach (config('aether.themes', []) as $index => $theme) {
            AetherTheme::query()->create([
                'slug' => $theme['slug'],
                'name' => $theme['name'],
                'tier' => $theme['tier'],
                'price_label' => $theme['price'],
                'category' => $theme['category'],
                'version' => $theme['version'],
                'aethercp_support' => $theme['aethercp_support'],
                'image_path' => $theme['image'],
                'description' => $theme['description'],
                'highlights' => $theme['highlights'],
                'sort_order' => $index + 1,
                'is_active' => true,
            ]);
        }
    }
}
