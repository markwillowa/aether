<?php

namespace Tests\Feature;

use App\Models\AetherLicense;
use App\Models\AetherOrder;
use App\Models\AetherPayment;
use App\Models\AetherTheme;
use App\Models\User;
use Database\Seeders\AetherContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MarketplacePayPalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(AetherContentSeeder::class);

        Config::set('services.paypal.mode', 'sandbox');
        Config::set('services.paypal.client_id', 'sandbox-client-id');
        Config::set('services.paypal.client_secret', 'sandbox-client-secret');
        Config::set('services.paypal.webhook_id', 'WH-TEST-123');
        Config::set('services.paypal.currency', 'USD');

        Cache::forget('aether.paypal.oauth.sandbox');
    }

    public function test_marketplace_and_product_pages_render_cleanly(): void
    {
        $this->get('/themes')
            ->assertStatus(200)
            ->assertSee('Midgard Obsidian')
            ->assertSee('Aether Core');

        $this->get('/themes/midgard-obsidian')
            ->assertStatus(200)
            ->assertSee('Midgard Obsidian')
            ->assertSee('$49')
            ->assertSee('Sign In to Purchase with PayPal', false);

        $customer = User::query()->where('email', 'customer@aethercp.local')->firstOrFail();

        $this->actingAs($customer)
            ->get('/themes/midgard-obsidian')
            ->assertStatus(200)
            ->assertSee('Pay with PayPal ($49)', false);
    }

    public function test_free_theme_downloads_without_payment_and_logs_download(): void
    {
        $theme = AetherTheme::query()->where('slug', 'aether-core')->firstOrFail();

        $response = $this->get(route('themes.download', $theme));

        $response->assertStatus(200);
        $response->assertDownload('aether-core-v1.4.0.zip');

        $this->assertDatabaseHas('aether_download_logs', [
            'theme_id' => $theme->id,
            'theme_version' => 'v1.4.0',
        ]);
    }

    public function test_unpurchased_customer_cannot_download_premium_theme(): void
    {
        $customer = User::query()->where('email', 'customer@aethercp.local')->firstOrFail();
        $premium = AetherTheme::query()->where('slug', 'midgard-obsidian')->firstOrFail();

        $this->actingAs($customer)
            ->get(route('themes.download', $premium))
            ->assertStatus(403);
    }

    public function test_paypal_checkout_capture_issues_license_and_unlocks_download(): void
    {
        $customer = User::query()->where('email', 'customer@aethercp.local')->firstOrFail();
        $premium = AetherTheme::query()->where('slug', 'midgard-obsidian')->firstOrFail();

        Http::fake([
            'https://api-m.sandbox.paypal.com/v1/oauth2/token' => Http::response([
                'access_token' => 'fake-sandbox-token',
            ], 200),
            'https://api-m.sandbox.paypal.com/v2/checkout/orders' => Http::response([
                'id' => 'PP-ORDER-999',
                'status' => 'CREATED',
                'links' => [
                    ['rel' => 'approve', 'href' => 'https://www.sandbox.paypal.com/checkoutnow?token=PP-ORDER-999'],
                ],
            ], 201),
            'https://api-m.sandbox.paypal.com/v2/checkout/orders/PP-ORDER-999/capture' => Http::response([
                'id' => 'PP-ORDER-999',
                'status' => 'COMPLETED',
                'purchase_units' => [
                    [
                        'payments' => [
                            'captures' => [
                                [
                                    'id' => 'PP-CAPTURE-777',
                                    'status' => 'COMPLETED',
                                    'amount' => [
                                        'currency_code' => 'USD',
                                        'value' => '49.00',
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ], 201),
        ]);

        // Step 1: Create PayPal checkout order
        $this->actingAs($customer)
            ->post(route('checkout.paypal.create', $premium))
            ->assertRedirect('https://www.sandbox.paypal.com/checkoutnow?token=PP-ORDER-999');

        $order = AetherOrder::query()->where('gateway_order_id', 'PP-ORDER-999')->firstOrFail();
        $this->assertSame('pending', $order->status);
        $this->assertSame(4900, $order->total_cents);

        // Step 2: Return from PayPal -> server captures & verifies
        $this->actingAs($customer)
            ->get(route('checkout.paypal.return', ['token' => 'PP-ORDER-999']))
            ->assertRedirect(route('customer.dashboard'));

        $order->refresh();
        $this->assertSame('paid', $order->status);

        $this->assertDatabaseHas('aether_payments', [
            'order_id' => $order->id,
            'gateway_transaction_id' => 'PP-CAPTURE-777',
            'status' => 'completed',
            'amount_cents' => 4900,
        ]);

        $license = AetherLicense::query()
            ->where('user_id', $customer->id)
            ->where('theme_id', $premium->id)
            ->firstOrFail();

        $this->assertStringStartsWith('AETH-', $license->license_key);
        $this->assertSame('active', $license->status);

        // Idempotency: hitting return again does not create duplicate license or payment
        $this->actingAs($customer)
            ->get(route('checkout.paypal.return', ['token' => 'PP-ORDER-999']))
            ->assertRedirect(route('customer.dashboard'));

        $this->assertSame(1, AetherLicense::query()->where('user_id', $customer->id)->where('theme_id', $premium->id)->count());
        $this->assertSame(1, AetherPayment::query()->where('order_id', $order->id)->count());

        // Step 3: Customer can now download the private package
        $download = $this->actingAs($customer)->get(route('themes.download', $premium));
        $download->assertStatus(200);
        $download->assertDownload('midgard-obsidian-v2.1.0.zip');
    }

    public function test_paypal_rejects_mismatched_payment_amount(): void
    {
        $customer = User::query()->where('email', 'customer@aethercp.local')->firstOrFail();
        $premium = AetherTheme::query()->where('slug', 'midgard-obsidian')->firstOrFail();

        $order = AetherOrder::query()->create([
            'order_number' => 'AETH-TEST-AMT',
            'user_id' => $customer->id,
            'status' => 'pending',
            'payment_gateway' => 'paypal',
            'currency' => 'USD',
            'subtotal_cents' => 4900,
            'total_cents' => 4900,
            'gateway_order_id' => 'PP-ORDER-BADAMT',
        ]);

        $order->items()->create([
            'theme_id' => $premium->id,
            'theme_name' => $premium->name,
            'theme_version' => $premium->version,
            'unit_price_cents' => 4900,
            'quantity' => 1,
        ]);

        Http::fake([
            'https://api-m.sandbox.paypal.com/v1/oauth2/token' => Http::response(['access_token' => 'tok'], 200),
            'https://api-m.sandbox.paypal.com/v2/checkout/orders/PP-ORDER-BADAMT/capture' => Http::response([
                'id' => 'PP-ORDER-BADAMT',
                'status' => 'COMPLETED',
                'purchase_units' => [[
                    'payments' => ['captures' => [[
                        'id' => 'PP-CAP-BAD',
                        'status' => 'COMPLETED',
                        'amount' => ['currency_code' => 'USD', 'value' => '1.00'],
                    ]]],
                ]],
            ], 201),
        ]);

        $this->actingAs($customer)
            ->get(route('checkout.paypal.return', ['token' => 'PP-ORDER-BADAMT']))
            ->assertRedirect(route('customer.dashboard'));

        $this->assertSame('pending', $order->fresh()->status);
        $this->assertSame(0, AetherLicense::query()->where('user_id', $customer->id)->count());
    }

    public function test_paypal_webhook_verifies_signature_and_fulfills_order(): void
    {
        $customer = User::query()->where('email', 'customer@aethercp.local')->firstOrFail();
        $premium = AetherTheme::query()->where('slug', 'celestial-sanctum')->firstOrFail();

        $order = AetherOrder::query()->create([
            'order_number' => 'AETH-TEST-WH',
            'user_id' => $customer->id,
            'status' => 'pending',
            'payment_gateway' => 'paypal',
            'currency' => 'USD',
            'subtotal_cents' => 6900,
            'total_cents' => 6900,
            'gateway_order_id' => 'PP-ORDER-WH-1',
        ]);

        $order->items()->create([
            'theme_id' => $premium->id,
            'theme_name' => $premium->name,
            'theme_version' => $premium->version,
            'unit_price_cents' => 6900,
            'quantity' => 1,
        ]);

        Http::fake([
            'https://api-m.sandbox.paypal.com/v1/oauth2/token' => Http::response(['access_token' => 'tok'], 200),
            'https://api-m.sandbox.paypal.com/v1/notifications/verify-webhook-signature' => Http::response([
                'verification_status' => 'SUCCESS',
            ], 200),
            'https://api-m.sandbox.paypal.com/v2/checkout/orders/PP-ORDER-WH-1/capture' => Http::response([
                'id' => 'PP-ORDER-WH-1',
                'status' => 'COMPLETED',
                'purchase_units' => [[
                    'payments' => ['captures' => [[
                        'id' => 'PP-CAP-WH-1',
                        'status' => 'COMPLETED',
                        'amount' => ['currency_code' => 'USD', 'value' => '69.00'],
                    ]]],
                ]],
            ], 201),
        ]);

        // Missing PayPal signature headers -> 401
        $this->postJson('/webhooks/paypal', ['event_type' => 'PAYMENT.CAPTURE.COMPLETED'])
            ->assertStatus(401);

        // Valid signature headers -> fulfilled
        $this->withHeaders([
            'PAYPAL-AUTH-ALGO' => 'SHA256withRSA',
            'PAYPAL-CERT-URL' => 'https://api.sandbox.paypal.com/cert.pem',
            'PAYPAL-TRANSMISSION-ID' => 'trans-123',
            'PAYPAL-TRANSMISSION-SIG' => 'sig-123',
            'PAYPAL-TRANSMISSION-TIME' => now()->toIso8601String(),
        ])->postJson('/webhooks/paypal', [
            'event_type' => 'PAYMENT.CAPTURE.COMPLETED',
            'resource' => [
                'id' => 'PP-CAP-WH-1',
                'supplementary_data' => [
                    'related_ids' => [
                        'order_id' => 'PP-ORDER-WH-1',
                    ],
                ],
            ],
        ])->assertStatus(200)->assertJson(['status' => 'fulfilled']);

        $this->assertSame('paid', $order->fresh()->status);
        $this->assertNotNull($customer->activeLicenseFor($premium));
    }

    public function test_customer_can_register_and_admin_can_revoke_license(): void
    {
        $this->post('/register', [
            'name' => 'New Guild Leader',
            'email' => 'guild@example.com',
            'password' => 'StrongPass!123',
            'password_confirmation' => 'StrongPass!123',
        ])->assertRedirect(route('customer.dashboard'));

        $user = User::query()->where('email', 'guild@example.com')->firstOrFail();
        $premium = AetherTheme::query()->where('slug', 'midgard-obsidian')->firstOrFail();

        $license = AetherLicense::query()->create([
            'license_key' => 'AETH-TEST-REVK-0001',
            'user_id' => $user->id,
            'theme_id' => $premium->id,
            'status' => 'active',
            'allowed_installations' => 1,
            'version_compatibility' => 'AetherCP 2.2+',
            'purchased_at' => now(),
        ]);

        $admin = User::query()->where('email', 'admin@aethercp.local')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.orders.index'))
            ->assertStatus(200)
            ->assertSee('AETH-TEST-REVK-0001');

        $this->actingAs($admin)
            ->patch(route('admin.licenses.toggle', $license))
            ->assertRedirect(route('admin.orders.index'));

        $this->assertSame('revoked', $license->fresh()->status);

        $this->actingAs($user)
            ->get(route('themes.download', $premium))
            ->assertStatus(403);
    }
}
