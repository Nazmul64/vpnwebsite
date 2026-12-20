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
                'email' => 'admin@gmail.com',
                'password' => Hash::make('admin@gmail.com'),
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
            ['domain_name' => 'mktunnelvpn.xyz'],
            [
                'zone_id' => '',
                'is_active' => true,
            ]
        );

        CloudflareSetting::updateOrCreate(
            ['id' => 1],
            [
                'api_token' => '',
                'zone_id' => '',
                'default_domain' => 'mktunnelvpn.xyz',
                'auto_sync' => false,
            ]
        );

        // 5. Real Production Cloudflare-Proxied VLESS Server (no raw VPS IPs or dummy servers)
        Server::whereIn('ip_address', [
            '158.101.12.34',
            '158.101.45.67',
            '128.199.200.15',
            '167.99.140.22',
            '143.198.88.90',
            '89.116.28.187',
        ])->delete();

        $this->call(VlessServerSeeder::class);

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

        // 10. System Log
        SystemLog::log('system', 'MK Tunnel VPN Administration Platform initialized with Contabo VPS (89.116.28.187)', 'success');
    }
}
