<?php

namespace App\Services;

use App\Models\AppConfig;
use App\Models\AppConfigVersion;
use App\Models\Server;
use App\Models\VpnCredential;
use App\Models\SystemLog;

class RemoteConfigService
{
    /**
     * Default AdMob & Google Mobile Ads configuration matching UI specification
     */
    public static function getDefaultAdsConfig(): array
    {
        return [
            'active_ad_network' => 'admob', // 'admob', 'startio', 'both', 'none'
            'admob_status' => 'enabled', // 'enabled' or 'disabled'
            'ads_enabled' => true,

            // Real Production AdMob IDs
            'admob_app_id' => 'ca-app-pub-7123383137224753~6165158796',
            'admob_banner_id' => 'ca-app-pub-7123383137224753/9602354272',
            'admob_interstitial_id' => 'ca-app-pub-7123383137224753/2226572923',
            'admob_rewarded_interstitial_id' => 'ca-app-pub-7123383137224753/6065920595',
            'admob_rewarded_id' => 'ca-app-pub-7123383137224753/9989512873',
            'admob_native_id' => 'ca-app-pub-7123383137224753/5319815139',
            'admob_app_open_id' => 'ca-app-pub-7123383137224753/3623590080',

            // Specific granular toggles for EACH AdMob ad type (Video Ad ON by default)
            'banner_enabled' => false,
            'interstitial_enabled' => false,
            'rewarded_interstitial_enabled' => false,
            'rewarded_enabled' => true,
            'native_enabled' => false,
            'app_open_enabled' => false,

            // Start.io Configuration
            'startio_status' => 'disabled', // 'enabled' or 'disabled'
            'startio_app_id' => '211827781',
            'startio_account_id' => '192444746',
            'startio_test_ads' => false,
            'startio_banner_enabled' => true,
            'startio_interstitial_enabled' => true,
            'startio_rewarded_enabled' => true,
            'startio_return_ads_enabled' => false,

            // Triggers
            'show_on_connect' => true,
            'show_on_disconnect' => true,
            'show_on_server_switch' => true,
            'connect_ad_type' => 'rewarded', // 'interstitial', 'rewarded', 'rewarded_interstitial'
            'reward_minutes' => 300,

            // Aliases
            'banner_ad_unit_id' => 'ca-app-pub-7123383137224753/9602354272',
            'interstitial_ad_unit_id' => 'ca-app-pub-7123383137224753/2226572923',
            'rewarded_video_ad_unit_id' => 'ca-app-pub-7123383137224753/9989512873',
            'app_open_ad_unit_id' => 'ca-app-pub-7123383137224753/3623590080',
            'native_ad_unit_id' => 'ca-app-pub-7123383137224753/5319815139',
        ];
    }

    public static function getDefaultPrivacyPolicy(): string
    {
        return "MK Tunnel VPN Privacy Policy\n\n"
            . "1. Zero-Log Policy: We do not track, collect, or store your browsing history, DNS queries, traffic destination, or data content.\n\n"
            . "2. Device Identifiers: We utilize an anonymous Hardware ID (HWID) strictly to manage authorized access slots, voucher redemptions, and prevent unauthorized account abuse.\n\n"
            . "3. Advertisements: Our mobile application integrates Google AdMob to deliver banner, interstitial, and rewarded video ads. Google AdMob may use standard device advertising IDs in accordance with Google Play Developer policies.\n\n"
            . "4. Data Security: All VPN traffic is encrypted with industry standard AES-256-GCM / ChaCha20-Poly1305 protocols.\n\n"
            . "Last Updated: 2026. For inquiries, contact support@mrtunnelvpn.com.";
    }

    public static function getDefaultTerms(): string
    {
        return "MK Tunnel VPN Terms and Conditions\n\n"
            . "1. Acceptable Use: You agree to use MK Tunnel VPN for lawful personal browsing, security enhancement, and privacy protection.\n\n"
            . "2. Prohibited Activities: You must not use our service for spamming, DDoS attacks, unauthorized network infiltration, or illegal distribution.\n\n"
            . "3. Service Availability: We strive for 99.9% network uptime across our global VPS server nodes, though temporary maintenance may occur.\n\n"
            . "4. Vouchers & Rewards: Vouchers grant temporary high-speed access in accordance with duration granted.";
    }

    /**
     * Get compiled configuration array for the mobile app
     */
    public function getMobileConfig(): array
    {
        $config = AppConfig::first() ?? AppConfig::create([
            'app_name' => 'MK Tunnel VPN',
            'app_version' => '1.0.0',
            'min_version' => '1.0.0',
            'latest_version' => '1.0.0',
            'maintenance_mode' => false,
            'features_json' => [
                'server_selection' => true,
                'auto_reconnect' => true,
                'split_tunneling' => true,
                'configuration_refresh' => true,
                'custom_setup' => true,
            ],
            'ads_json' => self::getDefaultAdsConfig(),
            'version_number' => 1,
        ]);

        $servers = Server::where('status', 'online')
            ->orderBy('id', 'asc')
            ->get()
            ->map(function (Server $s) {
                return [
                    'id' => (string) $s->id,
                    'name' => $s->server_name ?: $s->name,
                    'port' => (int) ($s->port ?: 443),
                    'country' => $s->country,
                    'country_code' => $s->country_code,
                    'flag_emoji' => $this->getFlagEmoji($s->country_code),
                    'protocol' => $s->protocol,
                    'status' => $s->status,
                    'load_percent' => (int) round(($s->cpu_usage + $s->ram_usage) / 2),
                    'active_users' => $s->active_users,
                ];
            });

        // Free access accounts
        $credentials = [];
        $activeCreds = VpnCredential::where('is_active', true)->get();
        foreach ($activeCreds as $c) {
            $credentials[$c->slot_name] = [
                'label' => $c->display_label,
                'username' => $c->username,
                'password' => $c->password,
                'version' => $c->version,
                'has_grace_active' => $c->isOldActive(),
                'old_username' => $c->isOldActive() ? $c->old_username : null,
                'old_password' => $c->isOldActive() ? $c->old_password : null,
            ];
        }

        // Ads settings
        $ads = array_merge(self::getDefaultAdsConfig(), $config->ads_json ?: []);
        $admobOn = ($ads['admob_status'] ?? 'enabled') === 'enabled';
        $startioOn = ($ads['startio_status'] ?? 'disabled') === 'enabled';
        $ads['ads_enabled'] = $admobOn || $startioOn;
        $ads['active_ad_network'] = ($admobOn && $startioOn)
            ? 'both'
            : ($startioOn ? 'startio' : ($admobOn ? 'admob' : 'none'));

        // Ensure aliases match
        $ads['banner_ad_unit_id'] = $ads['admob_banner_id'];
        $ads['interstitial_ad_unit_id'] = $ads['admob_interstitial_id'];
        $ads['rewarded_video_ad_unit_id'] = $ads['admob_rewarded_id'];
        $ads['app_open_ad_unit_id'] = $ads['admob_app_open_id'];
        $ads['native_ad_unit_id'] = $ads['admob_native_id'];

        return [
            'success' => true,
            'data' => [
                'config_version' => $config->version_number,
                'app_name' => $config->app_name,
                'maintenance_mode' => (bool) $config->maintenance_mode,
                'minimum_version' => $config->min_version,
                'latest_version' => $config->latest_version,
                'download_link' => $config->download_link ?: 'https://mktunnelvpn.xyz/download/app-release.apk',
                'force_update' => (bool) $config->force_update,
                'announcement' => $config->announcement,
                'features' => $config->features_json ?: [
                    'server_selection' => true,
                    'auto_reconnect' => true,
                    'split_tunneling' => true,
                    'configuration_refresh' => true,
                    'custom_setup' => true,
                ],
                'privacy_policy_url' => url('/privacy-policy'),
                'terms_url' => url('/terms-and-conditions'),
                'privacy_policy' => $config->privacy_policy ?: self::getDefaultPrivacyPolicy(),
                'terms_conditions' => $config->terms_conditions ?: self::getDefaultTerms(),
                'theme' => [
                    'primary_color' => $config->theme_color ?: '#43A047',
                    'dark_mode' => (bool) $config->theme_dark_mode,
                ],
                'developer' => [
                    'name' => $config->developer_name ?: 'Nazmul Islam',
                    'facebook_url' => $config->developer_facebook ?: 'https://facebook.com',
                ],
                'contact' => [
                    'whatsapp' => $config->admin_whatsapp ?: '+8801700000000',
                    'telegram' => $config->admin_telegram ?: 'https://t.me/mrtunnelvpn',
                    'email' => $config->admin_email ?: 'support@mrtunnelvpn.com',
                ],
                'ads' => $ads,
                'servers' => $servers,
                'credentials' => $credentials,
                'generated_at' => now()->toIso8601String(),
            ],
        ];
    }

    /**
     * Publish a new configuration update with version increment
     */
    public function publishConfigUpdate(array $data, ?string $changeDescription = null, ?string $updatedBy = 'admin'): AppConfig
    {
        $config = AppConfig::first() ?? new AppConfig();

        $newVersionNumber = ($config->version_number ?? 0) + 1;

        $config->fill([
            'app_name' => $data['app_name'] ?? $config->app_name,
            'app_version' => $data['app_version'] ?? $config->app_version,
            'min_version' => $data['min_version'] ?? $config->min_version,
            'latest_version' => $data['latest_version'] ?? $config->latest_version,
            'download_link' => $data['download_link'] ?? $config->download_link,
            'force_update' => !empty($data['force_update']),
            'maintenance_mode' => !empty($data['maintenance_mode']),
            'announcement' => $data['announcement'] ?? $config->announcement,
            'features_json' => $data['features_json'] ?? $config->features_json,
            'ads_json' => $data['ads_json'] ?? ($config->ads_json ?: self::getDefaultAdsConfig()),
            'version_number' => $newVersionNumber,
        ]);
        $config->save();

        // Save version snapshot
        $compiled = $this->getMobileConfig();
        AppConfigVersion::create([
            'version_number' => $newVersionNumber,
            'config_payload_json' => $compiled['data'],
            'change_description' => $changeDescription ?: 'Remote configuration updated',
            'updated_by' => $updatedBy,
            'is_active' => true,
            'created_at' => now(),
        ]);

        SystemLog::log('admin', "New remote app configuration published: Version v{$newVersionNumber}", 'info');

        return $config;
    }

    /**
     * Update only Ads configuration
     */
    public function updateAdsConfig(array $adsData, ?string $updatedBy = 'admin'): AppConfig
    {
        $config = AppConfig::first() ?? new AppConfig();
        $mergedAds = array_merge(self::getDefaultAdsConfig(), $config->ads_json ?: [], $adsData);

        return $this->publishConfigUpdate(
            [
                'app_name' => $config->app_name,
                'app_version' => $config->app_version,
                'min_version' => $config->min_version,
                'latest_version' => $config->latest_version,
                'download_link' => $config->download_link,
                'force_update' => $config->force_update,
                'maintenance_mode' => $config->maintenance_mode,
                'announcement' => $config->announcement,
                'features_json' => $config->features_json,
                'ads_json' => $mergedAds,
            ],
            'Google AdMob configuration updated',
            $updatedBy
        );
    }

    /**
     * Rollback configuration to a previous version
     */
    public function rollbackVersion(int $versionId): bool
    {
        $version = AppConfigVersion::findOrFail($versionId);
        $payload = $version->config_payload_json;

        $config = AppConfig::first();
        if ($config && is_array($payload)) {
            $config->update([
                'app_name' => $payload['app_name'] ?? $config->app_name,
                'maintenance_mode' => $payload['maintenance_mode'] ?? false,
                'min_version' => $payload['minimum_version'] ?? '1.0.0',
                'latest_version' => $payload['latest_version'] ?? '1.0.0',
                'announcement' => $payload['announcement'] ?? null,
                'features_json' => $payload['features'] ?? [],
                'ads_json' => $payload['ads'] ?? self::getDefaultAdsConfig(),
                'version_number' => $config->version_number + 1,
            ]);

            SystemLog::log('admin', "Configuration rolled back to state from version {$version->version_number}", 'warning');
            return true;
        }

        return false;
    }

    private function getFlagEmoji(string $countryCode): string
    {
        $code = strtoupper($countryCode);
        return match ($code) {
            'SA' => '🇸🇦',
            'SG' => '🇸🇬',
            'DE' => '🇩🇪',
            'US' => '🇺🇸',
            'GB' => '🇬🇧',
            'CA' => '🇨🇦',
            'FR' => '🇫🇷',
            'JP' => '🇯🇵',
            'KR' => '🇰🇷',
            'TH' => '🇹🇭',
            'VN' => '🇻🇳',
            'IT' => '🇮🇹',
            'PH' => '🇵🇭',
            'BD' => '🇧🇩',
            'IN' => '🇮🇳',
            'AE' => '🇦🇪',
            default => '🌐',
        };
    }
}
