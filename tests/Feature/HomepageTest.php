<?php

namespace Tests\Feature;

use Database\Seeders\AetherContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomepageTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_required_aether_sections_and_content(): void
    {
        $this->seed(AetherContentSeeder::class);

        $response = $this->get('/');

        $response->assertStatus(200);

        // Hero requirements
        $response->assertSee('Power Your Ragnarok Online Server with Aether.');
        $response->assertSee('Build, customize, and manage your Ragnarok Online server with powerful control panel solutions and professionally designed themes.');
        $response->assertSee('Explore Themes');
        $response->assertSee('Discover AetherCP');

        // Features section
        $response->assertSee('Modern Ragnarok Control Panel');
        $response->assertSee('Customizable Themes');
        $response->assertSee('Responsive Layouts');
        $response->assertSee('User-Friendly Administration');
        $response->assertSee('Theme Customization');
        $response->assertSee('Continuous Improvements');

        // Theme showcase (free & premium)
        $response->assertSee('Aether Core');
        $response->assertSee('Valhalla Minimal');
        $response->assertSee('Midgard Obsidian');
        $response->assertSee('Celestial Sanctum');
        $response->assertSee('$49');
        $response->assertSee('$69');

        // About & business distinction
        $response->assertSee('About Aether');
        $response->assertSee('does not sell domain names');

        // Footer links
        $response->assertSee('Documentation');
        $response->assertSee('Support');
        $response->assertSee('Theme Marketplace');
        $response->assertSee('Terms and Conditions');
        $response->assertSee('Privacy Policy');
    }
}
