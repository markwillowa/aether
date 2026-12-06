<?php

namespace Tests\Feature;

use App\Models\AetherFeature;
use App\Models\AetherTheme;
use App\Models\User;
use Database\Seeders\AetherContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AetherContentSeeder::class);
    }

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/content')->assertRedirect(route('admin.login'));
        $this->get('/admin/themes')->assertRedirect(route('admin.login'));
    }

    public function test_non_admin_user_cannot_access_admin_panel(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)
            ->get('/admin')
            ->assertStatus(403);
    }

    public function test_admin_can_login_and_edit_site_content_reflected_on_homepage(): void
    {
        $response = $this->post('/admin/login', [
            'email' => 'admin@aethercp.local',
            'password' => 'AetherAdmin!2026',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();

        $this->put('/admin/content', [
            'active_group' => 'hero',
            'settings' => [
                'hero_headline' => 'Custom Headline From Aether Admin.',
            ],
        ])->assertRedirect(route('admin.content.edit', ['group' => 'hero']));

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Custom Headline From Aether Admin.');
    }

    public function test_admin_can_create_update_and_delete_themes(): void
    {
        $admin = User::query()->where('email', 'admin@aethercp.local')->firstOrFail();

        $this->actingAs($admin)->post('/admin/themes', [
            'name' => 'Prontera Dawn',
            'slug' => 'prontera-dawn',
            'tier' => 'premium',
            'price_label' => '$59',
            'category' => 'Classic / Siege',
            'version' => 'v1.0.0',
            'aethercp_support' => 'AetherCP 2.4+',
            'image_path' => 'images/themes/midgard-obsidian.jpg',
            'description' => 'Warm obsidian theme crafted for classic servers.',
            'highlights_text' => "Fast WoE layout\nClean player rankings",
            'sort_order' => 5,
            'is_active' => '1',
        ])->assertRedirect(route('admin.themes.index'));

        $theme = AetherTheme::query()->where('slug', 'prontera-dawn')->firstOrFail();

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Prontera Dawn')
            ->assertSee('$59');

        $this->actingAs($admin)->put("/admin/themes/{$theme->id}", [
            'name' => 'Prontera Dawn Pro',
            'slug' => 'prontera-dawn',
            'tier' => 'premium',
            'price_label' => '$79',
            'category' => 'Classic / Siege',
            'version' => 'v1.1.0',
            'aethercp_support' => 'AetherCP 2.4+',
            'image_path' => 'images/themes/midgard-obsidian.jpg',
            'description' => 'Updated classic siege edition.',
            'highlights_text' => 'Updated layout',
            'sort_order' => 5,
            'is_active' => '1',
        ])->assertRedirect(route('admin.themes.index'));

        $this->get('/')->assertSee('Prontera Dawn Pro')->assertSee('$79');

        $this->actingAs($admin)->delete("/admin/themes/{$theme->id}")
            ->assertRedirect(route('admin.themes.index'));

        $this->assertDatabaseMissing('aether_themes', ['id' => $theme->id]);
    }

    public function test_admin_can_manage_features(): void
    {
        $admin = User::query()->where('email', 'admin@aethercp.local')->firstOrFail();

        $this->actingAs($admin)->post('/admin/features', [
            'title' => 'Automated Patch Notes',
            'tag' => 'Publishing',
            'icon' => 'sparkles',
            'description' => 'Publish server maintenance updates right from AetherCP.',
            'sort_order' => 10,
            'is_active' => '1',
        ])->assertRedirect(route('admin.features.index'));

        $feature = AetherFeature::query()->where('title', 'Automated Patch Notes')->firstOrFail();

        $this->get('/')->assertSee('Automated Patch Notes');

        $this->actingAs($admin)->delete("/admin/features/{$feature->id}")
            ->assertRedirect(route('admin.features.index'));

        $this->assertDatabaseMissing('aether_features', ['id' => $feature->id]);
    }

    public function test_admin_can_upload_theme_preview_image(): void
    {
        Storage::fake('theme_previews');
        $admin = User::query()->where('email', 'admin@aethercp.local')->firstOrFail();

        $file = UploadedFile::fake()->image('preview.png', 1280, 720);

        $this->actingAs($admin)->post('/admin/themes', [
            'name' => 'Geffen Twilight',
            'slug' => 'geffen-twilight',
            'tier' => 'free',
            'price_label' => 'Free',
            'category' => 'Starter',
            'version' => 'v1.0.0',
            'aethercp_support' => 'AetherCP 2.4+',
            'image_file' => $file,
            'description' => 'Twilight palette theme.',
            'highlights_text' => 'Responsive grid',
            'sort_order' => 6,
            'is_active' => '1',
        ])->assertRedirect(route('admin.themes.index'));

        $theme = AetherTheme::query()->where('slug', 'geffen-twilight')->firstOrFail();
        $this->assertStringStartsWith('uploads/themes/', $theme->image_path);
        Storage::disk('theme_previews')->assertExists(str_replace('uploads/themes/', '', $theme->image_path));
    }
}
