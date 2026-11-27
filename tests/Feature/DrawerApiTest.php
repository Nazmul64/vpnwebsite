<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Voucher;
use App\Models\Tutorial;
use App\Models\DnsResolver;

class DrawerApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Voucher::create([
            'code' => 'TEST-VOUCHER-120',
            'duration_minutes' => 120,
            'max_uses' => 1,
            'used_count' => 0,
            'status' => 'active',
        ]);

        Tutorial::create([
            'title' => 'Test Tutorial',
            'description' => 'Test guide',
            'step_order' => 1,
            'is_active' => true,
        ]);

        DnsResolver::create([
            'operator_name' => 'Mobily SA',
            'country_code' => 'SA',
            'resolver_ip' => '8.8.8.8',
            'is_working' => true,
            'latency_ms' => 20,
        ]);
    }

    public function test_device_register_endpoint()
    {
        $response = $this->postJson('/api/v1/device/register', [
            'hwid' => 'HWID-TEST-12345',
            'model' => 'Samsung Galaxy S24',
            'os' => 'Android 14',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('status', true)
            ->assertJsonPath('data.hwid', 'HWID-TEST-12345')
            ->assertJsonPath('data.is_blocked', false);
    }

    public function test_voucher_redeem_endpoint()
    {
        $response = $this->postJson('/api/v1/voucher/redeem', [
            'hwid' => 'HWID-TEST-12345',
            'voucher_code' => 'TEST-VOUCHER-120',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('status', true)
            ->assertJsonPath('data.duration_minutes', 120);
    }

    public function test_config_encrypt_and_decrypt()
    {
        $encryptResponse = $this->postJson('/api/v1/config/encrypt', [
            'config' => [
                'server' => '1.2.3.4',
                'port' => 443,
                'protocol' => 'V2RAY',
            ],
            'note' => 'Encrypted test',
            'lock_hwid' => true,
            'target_hwid' => 'HWID-MY-PHONE',
        ]);

        $encryptResponse->assertStatus(200)
            ->assertJsonPath('status', true);

        $encryptedString = $encryptResponse->json('data.encrypted_string');
        $this->assertNotEmpty($encryptedString);

        // Decrypt with correct HWID
        $decryptResponse = $this->postJson('/api/v1/config/decrypt', [
            'encrypted_data' => $encryptedString,
            'hwid' => 'HWID-MY-PHONE',
        ]);

        $decryptResponse->assertStatus(200)
            ->assertJsonPath('status', true)
            ->assertJsonPath('data.config.server', '1.2.3.4');
    }

    public function test_tools_ip_info_and_presets()
    {
        $response = $this->getJson('/api/v1/tools/ip-info');
        $response->assertStatus(200)
            ->assertJsonPath('status', true)
            ->assertJsonStructure(['status', 'data' => ['ip', 'country', 'isp']]);

        $presetsResponse = $this->getJson('/api/v1/tools/ip-hunter-presets');
        $presetsResponse->assertStatus(200)
            ->assertJsonPath('status', true);
    }

    public function test_tutorials_and_slowdns_endpoints()
    {
        $tutResponse = $this->getJson('/api/v1/tutorials');
        $tutResponse->assertStatus(200)
            ->assertJsonPath('status', true);

        $dnsResponse = $this->getJson('/api/v1/tools/slowdns-list');
        $dnsResponse->assertStatus(200)
            ->assertJsonPath('status', true);
    }

    public function test_public_legal_pages_and_admin_theme_update()
    {
        $privacyResponse = $this->get('/privacy-policy');
        $privacyResponse->assertStatus(200)
            ->assertSee('Privacy Policy');

        $termsResponse = $this->get('/terms-and-conditions');
        $termsResponse->assertStatus(200)
            ->assertSee('Terms');

        // Admin authentication
        $admin = \App\Models\Admin::create([
            'username' => 'testadmin',
            'name' => 'Test Admin',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
        ]);

        $updateResponse = $this->actingAs($admin, 'admin')->post('/legal-management', [
            'privacy_policy' => 'Updated privacy policy statement',
            'terms_conditions' => 'Updated terms statement',
            'theme_color' => '#7C3AED',
            'theme_dark_mode' => true,
        ]);

        $updateResponse->assertRedirect(route('admin.legal.index'));
        $this->assertDatabaseHas('app_configs', [
            'theme_color' => '#7C3AED',
        ]);

        // Test Developer & Support Contacts endpoint
        $supportPageResponse = $this->actingAs($admin, 'admin')->get('/developer-support');
        $supportPageResponse->assertStatus(200)
            ->assertSee('Developer Profile');

        $supportUpdateResponse = $this->actingAs($admin, 'admin')->post('/developer-support', [
            'developer_name' => 'Nazmul Dev',
            'developer_facebook' => 'https://facebook.com/nazmul.dev',
            'admin_whatsapp' => '+8801711223344',
            'admin_telegram' => 'https://t.me/nazmul_vpn',
            'admin_email' => 'dev@mrtunnelvpn.com',
        ]);
        $supportUpdateResponse->assertRedirect(route('admin.support.index'));
        $this->assertDatabaseHas('app_configs', [
            'developer_name' => 'Nazmul Dev',
            'developer_facebook' => 'https://facebook.com/nazmul.dev',
        ]);
    }
}
