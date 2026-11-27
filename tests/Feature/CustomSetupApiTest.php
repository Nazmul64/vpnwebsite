<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Server;
use App\Models\CustomVpnConfiguration;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CustomSetupApiTest extends TestCase
{
    use RefreshDatabase;
    public function test_get_options_returns_protocols_and_dns_modes(): void
    {
        $response = $this->getJson('/api/custom-setup/options');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'protocols',
                'dns_modes',
                'request_methods',
                'injection_methods',
                'extra_headers',
                'templates',
            ]);
    }

    public function test_generate_payload_returns_structured_http_request(): void
    {
        $response = $this->postJson('/api/custom-setup/generate-payload', [
            'payload_mode' => 'NORMAL',
            'request_method' => 'CONNECT',
            'injection_method' => 'NORMAL',
            'url_host' => 'mobily.com.sa',
            'online_host_enabled' => true,
            'keep_alive_enabled' => true,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'method' => 'CONNECT',
                'host' => 'mobily.com.sa',
                'valid' => true,
            ]);

        $this->assertStringContainsString('CONNECT [host_port]', $response->json('payload'));
        $this->assertStringContainsString('Host: mobily.com.sa', $response->json('payload'));
        $this->assertStringContainsString('X-Online-Host: mobily.com.sa', $response->json('payload'));
    }

    public function test_store_and_list_custom_configurations(): void
    {
        $response = $this->postJson('/api/custom-setup/configurations', [
            'name' => 'Test HTTP Direct Config',
            'protocol' => 'http_direct',
            'payload_mode' => 'normal',
            'payload' => 'CONNECT [host_port] HTTP/1.1[crlf]Host: test.com[crlf][crlf]',
            'url_host' => 'test.com',
            'request_method' => 'CONNECT',
            'is_active' => true,
            'hwid' => 'TEST-HWID-9999',
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
            ]);

        $configId = $response->json('data.id');

        // Test list
        $listResponse = $this->getJson('/api/custom-setup/configurations?hwid=TEST-HWID-9999');
        $listResponse->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertTrue(collect($listResponse->json('configurations'))->contains('id', $configId));

        // Test Share & Import
        $shareRes = $this->postJson('/api/custom-setup/share', [
            'configuration_id' => $configId,
        ]);
        $shareRes->assertStatus(200)
            ->assertJsonStructure(['success', 'share_string', 'share_data']);

        $importRes = $this->postJson('/api/custom-setup/import', [
            'share_string' => $shareRes->json('share_string'),
            'hwid' => 'TEST-HWID-9999',
        ]);
        $importRes->assertStatus(200)
            ->assertJson(['success' => true]);

        // Clean up
        $this->deleteJson("/api/custom-setup/configurations/{$configId}")
            ->assertStatus(200);
    }
}
