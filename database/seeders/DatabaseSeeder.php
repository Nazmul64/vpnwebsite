<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use App\Models\AdminLoginLog;
use App\Models\Server;
use App\Models\Domain;
use App\Models\CloudflareSetting;
use App\Models\DnsRecord;
use App\Models\VpnCredential;
use App\Models\AppConfig;
use App\Models\AppConfigVersion;
use App\Models\AppSetting;
use App\Models\SystemLog;
use App\Models\TrafficStatistic;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Admin Account
        $admin = Admin::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'System Administrator',
                'email' => 'admin@vpn.com',
                'password' => Hash::make('password'),
                'role' => 'superadmin',
                'is_active' => true,
            ]
        );

        // 2. Initial Admin Login Log
        AdminLoginLog::create([
            'admin_id' => $admin->id,
            'username' => 'admin',
            'ip_address' => '127.0.0.1',
            'browser' => 'Chrome / Windows 11',
            'os' => 'Windows 11',
            'status' => 'success',
            'login_at' => now()->subHours(2),
        ]);

        // 3. Free Access Shared VPN Credentials (Section 4.4)
        $defaultCred = VpnCredential::updateOrCreate(
            ['slot_name' => 'default'],
            [
                'display_label' => 'Default Shared Account',
                'username' => 'free_user',
                'password' => 'vpnpass2026',
                'is_active' => true,
                'version' => 1,
                'usage_count' => 12450,
                'last_rotated_at' => now()->subDays(3),
            ]
        );

        $backup1Cred = VpnCredential::updateOrCreate(
            ['slot_name' => 'backup_1'],
            [
                'display_label' => 'Backup 1 Account',
                'username' => 'backup_user1',
                'password' => 'vpnbackup2026_1',
                'is_active' => true,
                'version' => 1,
                'usage_count' => 5820,
                'last_rotated_at' => now()->subDays(5),
            ]
        );

        $backup2Cred = VpnCredential::updateOrCreate(
            ['slot_name' => 'backup_2'],
            [
                'display_label' => 'Backup 2 Account',
                'username' => 'backup_user2',
                'password' => 'vpnbackup2026_2',
                'is_active' => true,
                'version' => 1,
                'usage_count' => 2340,
                'last_rotated_at' => now()->subDays(7),
            ]
        );

        // 4. Managed Domain & Cloudflare
        Domain::updateOrCreate(
            ['domain_name' => '27sep.ggff.net'],
            [
                'zone_id' => '023e105f4ecef8ad9ca31a8372d0c353',
                'is_active' => true,
            ]
        );

        CloudflareSetting::updateOrCreate(
            ['id' => 1],
            [
                'api_token' => 'cf_demo_token_vpn_network_management_2026',
                'zone_id' => '023e105f4ecef8ad9ca31a8372d0c353',
                'default_domain' => '27sep.ggff.net',
                'auto_sync' => true,
            ]
        );

        // 5. Servers (All supported configuration profiles from Section 5.2)
        $server1 = Server::updateOrCreate(
            ['ip_address' => '158.101.12.34'],
            [
                'name' => 'KSA-Mobily-01',
                'ssh_port' => 22,
                'ssh_username' => 'root',
                'ssh_password' => 'VpsSecretPass2026!',
                'ssh_auth_type' => 'password',
                'os' => 'ubuntu-22.04',
                'protocol' => 'OPENVPN WS',
                'country' => 'Saudi Arabia',
                'country_code' => 'SA',
                'auto_dns' => true,
                'domain' => '27sep.ggff.net',
                'hostname' => 'sa-mobily-1',
                'status' => 'online',
                'cpu_usage' => 18.5,
                'ram_usage' => 34.2,
                'disk_usage' => 24.1,
                'bandwidth_usage' => 1073741824 * 145, // 145 GB
                'active_users' => 142,
                'last_checked_at' => now(),
            ]
        );

        $server2 = Server::updateOrCreate(
            ['ip_address' => '158.101.45.67'],
            [
                'name' => 'KSA-STC-Fast',
                'ssh_port' => 22,
                'ssh_username' => 'root',
                'ssh_password' => 'VpsSecretPass2026!',
                'ssh_auth_type' => 'password',
                'os' => 'ubuntu-22.04',
                'protocol' => 'XRAY WS',
                'country' => 'Saudi Arabia',
                'country_code' => 'SA',
                'auto_dns' => true,
                'domain' => '27sep.ggff.net',
                'hostname' => 'sa-stc-1',
                'status' => 'online',
                'cpu_usage' => 22.4,
                'ram_usage' => 41.5,
                'disk_usage' => 28.0,
                'bandwidth_usage' => 1073741824 * 210, // 210 GB
                'active_users' => 189,
                'last_checked_at' => now(),
            ]
        );

        $server3 = Server::updateOrCreate(
            ['ip_address' => '128.199.200.15'],
            [
                'name' => 'SG-Singapore-01',
                'ssh_port' => 22,
                'ssh_username' => 'root',
                'ssh_password' => 'VpsSecretPass2026!',
                'ssh_auth_type' => 'password',
                'os' => 'ubuntu-24.04',
                'protocol' => 'HYSTERIA',
                'country' => 'Singapore',
                'country_code' => 'SG',
                'auto_dns' => true,
                'domain' => '27sep.ggff.net',
                'hostname' => 'sg-node-1',
                'status' => 'online',
                'cpu_usage' => 12.3,
                'ram_usage' => 29.8,
                'disk_usage' => 21.0,
                'bandwidth_usage' => 1073741824 * 98,
                'active_users' => 95,
                'last_checked_at' => now(),
            ]
        );

        $server4 = Server::updateOrCreate(
            ['ip_address' => '167.99.140.22'],
            [
                'name' => 'DE-Frankfurt-01',
                'ssh_port' => 22,
                'ssh_username' => 'root',
                'ssh_password' => 'VpsSecretPass2026!',
                'ssh_auth_type' => 'password',
                'os' => 'debian-12',
                'protocol' => 'OPENCONNECT WS',
                'country' => 'Germany',
                'country_code' => 'DE',
                'auto_dns' => true,
                'domain' => '27sep.ggff.net',
                'hostname' => 'de-node-1',
                'status' => 'online',
                'cpu_usage' => 14.8,
                'ram_usage' => 31.0,
                'disk_usage' => 19.5,
                'bandwidth_usage' => 1073741824 * 85,
                'active_users' => 78,
                'last_checked_at' => now(),
            ]
        );

        $server5 = Server::updateOrCreate(
            ['ip_address' => '143.198.88.90'],
            [
                'name' => 'US-NewYork-01',
                'ssh_port' => 22,
                'ssh_username' => 'root',
                'ssh_password' => 'VpsSecretPass2026!',
                'ssh_auth_type' => 'password',
                'os' => 'ubuntu-22.04',
                'protocol' => 'XRAY GRPC',
                'country' => 'United States',
                'country_code' => 'US',
                'auto_dns' => true,
                'domain' => '27sep.ggff.net',
                'hostname' => 'us-node-1',
                'status' => 'offline',
                'cpu_usage' => 0,
                'ram_usage' => 0,
                'disk_usage' => 0,
                'bandwidth_usage' => 1073741824 * 42,
                'active_users' => 0,
                'last_checked_at' => now()->subMinutes(15),
            ]
        );

        // 6. DNS Records
        DnsRecord::updateOrCreate(
            ['hostname' => 'sa-mobily-1', 'domain' => '27sep.ggff.net'],
            [
                'server_id' => $server1->id,
                'fqdn' => 'sa-mobily-1.27sep.ggff.net',
                'ip_address' => '158.101.12.34',
                'record_type' => 'A',
                'ttl' => 1,
                'proxied' => false,
                'cloudflare_record_id' => 'cf_rec_sa_mobily_1',
                'status' => 'operational',
                'last_checked_at' => now(),
            ]
        );

        DnsRecord::updateOrCreate(
            ['hostname' => 'sa-stc-1', 'domain' => '27sep.ggff.net'],
            [
                'server_id' => $server2->id,
                'fqdn' => 'sa-stc-1.27sep.ggff.net',
                'ip_address' => '158.101.45.67',
                'record_type' => 'A',
                'ttl' => 1,
                'proxied' => false,
                'cloudflare_record_id' => 'cf_rec_sa_stc_1',
                'status' => 'operational',
                'last_checked_at' => now(),
            ]
        );

        DnsRecord::updateOrCreate(
            ['hostname' => 'sg-node-1', 'domain' => '27sep.ggff.net'],
            [
                'server_id' => $server3->id,
                'fqdn' => 'sg-node-1.27sep.ggff.net',
                'ip_address' => '128.199.200.15',
                'record_type' => 'A',
                'ttl' => 1,
                'proxied' => false,
                'cloudflare_record_id' => 'cf_rec_sg_node_1',
                'status' => 'operational',
                'last_checked_at' => now(),
            ]
        );

        // 7. App Remote Configuration (Section 7 & 16)
        $features = [
            'server_selection' => true,
            'auto_reconnect' => true,
            'split_tunneling' => true,
            'configuration_refresh' => true,
            'custom_setup' => true,
            'kill_switch' => true,
            'speed_test' => true,
        ];

        $appConfig = AppConfig::updateOrCreate(
            ['id' => 1],
            [
                'app_name' => 'XJ Tunnel VPN',
                'app_version' => '1.0.0',
                'min_version' => '1.0.0',
                'latest_version' => '1.0.0',
                'download_link' => 'https://27sep.ggff.net/download/app-release.apk',
                'force_update' => false,
                'maintenance_mode' => false,
                'announcement' => 'Welcome to XJ Tunnel VPN! Super fast secure nodes in KSA, Singapore & Germany are online.',
                'features_json' => $features,
                'is_active' => true,
                'version_number' => 1,
            ]
        );

        // Initial config version
        AppConfigVersion::create([
            'version_number' => 1,
            'config_payload_json' => [
                'config_version' => 1,
                'app_name' => 'XJ Tunnel VPN',
                'maintenance_mode' => false,
                'minimum_version' => '1.0.0',
                'latest_version' => '1.0.0',
                'announcement' => 'Welcome to XJ Tunnel VPN!',
                'features' => $features,
            ],
            'change_description' => 'Initial system configuration release',
            'updated_by' => 'admin',
            'is_active' => true,
            'created_at' => now(),
        ]);

        // 8. App Settings
        AppSetting::set('system_name', 'XJ VPN Network Administration', 'general');
        AppSetting::set('app_name', 'XJ Tunnel VPN', 'general');
        AppSetting::set('default_timezone', 'Asia/Riyadh', 'general');
        AppSetting::set('maintenance_mode', '0', 'general');
        AppSetting::set('session_timeout', '120', 'security');
        AppSetting::set('login_attempt_limits', '5', 'security');
        AppSetting::set('api_rate_limits', '60', 'security');

        // 9. Traffic Statistics (past 7 days for charts)
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $up = rand(45, 95) * 1073741824;
            $down = rand(120, 240) * 1073741824;
            TrafficStatistic::updateOrCreate(
                ['recorded_date' => $date, 'country_code' => 'ALL'],
                [
                    'upload_bytes' => $up,
                    'download_bytes' => $down,
                    'total_bytes' => $up + $down,
                    'active_sessions' => rand(400, 580),
                ]
            );
        }

        // 10. Sample System Logs
        SystemLog::log('system', 'VPN Administration Platform initialized successfully', 'success');
        SystemLog::log('dns', 'Cloudflare DNS zones synchronized: 27sep.ggff.net', 'info');
        SystemLog::log('vps', 'Automated health-check completed: 4 servers healthy, 1 server offline', 'info');
    }
}
