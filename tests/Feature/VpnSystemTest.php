<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Admin;
use App\Models\AppConfig;
use App\Models\Server;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Testing\RefreshDatabase;

class VpnSystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_root_redirects_to_login(): void
    {
        $response = $this->get('/');
        $response->assertStatus(302);
        $response->assertRedirect(route('login'));
    }

    public function test_login_page_renders_successfully(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Central Admin Panel');
    }

    public function test_admin_can_authenticate_and_access_dashboard(): void
    {
        $admin = Admin::create([
            'username' => 'testadmin',
            'name' => 'Test Admin',
            'email' => 'testadmin@vpn.com',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $response = $this->post('/login', [
            'login' => 'testadmin',
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin, 'admin');

        $dashResponse = $this->actingAs($admin, 'admin')->get('/dashboard');
        $dashResponse->assertStatus(200);
        $dashResponse->assertSee('Infrastructure Overview');
    }

    public function test_mobile_api_config_endpoint(): void
    {
        AppConfig::create([
            'app_name' => 'XJ Tunnel VPN',
            'app_version' => '1.0.0',
            'min_version' => '1.0.0',
            'latest_version' => '1.0.0',
            'maintenance_mode' => false,
            'features_json' => ['server_selection' => true],
            'version_number' => 1,
        ]);

        $response = $this->get('/api/v1/mobile/config');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                'config_version',
                'app_name',
                'maintenance_mode',
                'minimum_version',
                'latest_version',
                'servers',
                'features',
                'credentials',
            ],
        ]);
    }

    public function test_mobile_api_servers_endpoint(): void
    {
        Server::create([
            'name' => 'Test Node',
            'ip_address' => '1.2.3.4',
            'ssh_port' => 22,
            'ssh_username' => 'root',
            'ssh_auth_type' => 'password',
            'os' => 'ubuntu-22.04',
            'protocol' => 'OPENVPN WS',
            'country' => 'Saudi Arabia',
            'country_code' => 'SA',
            'status' => 'online',
        ]);

        $response = $this->get('/api/v1/mobile/servers');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'total',
            'servers',
        ]);
    }

    public function test_bulk_delete_servers(): void
    {
        $admin = Admin::create([
            'username' => 'testadmin_srv',
            'name' => 'Admin Server',
            'email' => 'admin_srv@vpn.com',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $s1 = Server::create([
            'name' => 'Bulk-1',
            'ip_address' => '10.0.0.1',
            'ssh_port' => 22,
            'ssh_username' => 'root',
            'ssh_auth_type' => 'password',
            'os' => 'ubuntu-22.04',
            'protocol' => 'OPENVPN WS',
            'country' => 'Singapore',
            'country_code' => 'SG',
            'status' => 'online',
        ]);
        $s2 = Server::create([
            'name' => 'Bulk-2',
            'ip_address' => '10.0.0.2',
            'ssh_port' => 22,
            'ssh_username' => 'root',
            'ssh_auth_type' => 'password',
            'os' => 'ubuntu-22.04',
            'protocol' => 'OPENVPN WS',
            'country' => 'Singapore',
            'country_code' => 'SG',
            'status' => 'online',
        ]);

        $response = $this->actingAs($admin, 'admin')->post('/panel-serve/bulk-delete', [
            'server_ids' => [$s1->id, $s2->id],
        ]);

        $response->assertRedirect('/panel-serve');
        $this->assertDatabaseMissing('servers', ['id' => $s1->id]);
        $this->assertDatabaseMissing('servers', ['id' => $s2->id]);

        // GET request to bulk-delete route should redirect back to servers index safely
        $getRes = $this->actingAs($admin, 'admin')->get('/panel-serve/bulk-delete');
        $getRes->assertRedirect('/panel-serve');
    }

    public function test_bulk_delete_dns_records(): void
    {
        $admin = Admin::create([
            'username' => 'testadmin_dns',
            'name' => 'Admin DNS',
            'email' => 'admin_dns@vpn.com',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $d1 = \App\Models\DnsRecord::create([
            'hostname' => 'test-dns-1',
            'domain' => 'mktunnelvpn.xyz',
            'fqdn' => 'test-dns-1.mktunnelvpn.xyz',
            'ip_address' => '10.0.0.3',
            'type' => 'A',
            'proxied' => false,
            'status' => 'operational',
        ]);
        $d2 = \App\Models\DnsRecord::create([
            'hostname' => 'test-dns-2',
            'domain' => 'mktunnelvpn.xyz',
            'fqdn' => 'test-dns-2.mktunnelvpn.xyz',
            'ip_address' => '10.0.0.4',
            'type' => 'A',
            'proxied' => false,
            'status' => 'operational',
        ]);

        $response = $this->actingAs($admin, 'admin')->post('/panel-dns/bulk-delete', [
            'dns_ids' => [$d1->id, $d2->id],
        ]);

        $response->assertRedirect('/panel-dns');
        $this->assertDatabaseMissing('dns_records', ['id' => $d1->id]);
        $this->assertDatabaseMissing('dns_records', ['id' => $d2->id]);

        // GET request to bulk-delete route should redirect back to dns index safely
        $getDnsRes = $this->actingAs($admin, 'admin')->get('/panel-dns/bulk-delete');
        $getDnsRes->assertRedirect('/panel-dns');
    }
}
