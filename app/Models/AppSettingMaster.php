<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppSettingMaster extends Model
{
    use HasFactory;

    protected $table = 'app_settings_master';

    protected $fillable = [
        'config_version',
        'min_app_version',
        'app_version_code',
        'force_update',
        'update_url',
        'default_free_minutes',
        'initial_free_seconds',
        'reward_ad_add_minutes',
        'reward_add_seconds',
        'aes_secret_key',
        'encryption_key',
        'admob_app_id',
        'admob_banner_id',
        'admob_interstitial_id',
        'admob_rewarded_id',
        'admob_native_id',
        'admob_app_open_id',
        'admob_status',
        'admob_banner_enabled',
        'admob_interstitial_enabled',
        'admob_rewarded_enabled',
        'admob_native_enabled',
        'admob_app_open_enabled',
        'ad_delay_seconds',
        'telegram_channel_url',
        'telegram_group_url',
    ];

    protected $casts = [
        'force_update' => 'boolean',
        'admob_banner_enabled' => 'boolean',
        'admob_interstitial_enabled' => 'boolean',
        'admob_rewarded_enabled' => 'boolean',
        'admob_native_enabled' => 'boolean',
        'admob_app_open_enabled' => 'boolean',
        'ad_delay_seconds' => 'integer',
        'default_free_minutes' => 'integer',
        'initial_free_seconds' => 'integer',
        'reward_ad_add_minutes' => 'integer',
        'reward_add_seconds' => 'integer',
    ];

    public static function getActiveSettings(): self
    {
        return self::firstOrCreate([], [
            'config_version' => '1.2.93',
            'min_app_version' => '1.0.0',
            'app_version_code' => 1,
            'force_update' => false,
            'update_url' => 'https://mktunnelvpn.xyz/download',
            'default_free_minutes' => 26,
            'initial_free_seconds' => 1560,
            'reward_ad_add_minutes' => 300,
            'reward_add_seconds' => 18000,
            'aes_secret_key' => 'MK_TUNNEL_AES_KEY_256_SECURE_2026',
            'admob_app_id' => 'ca-app-pub-7123383137224753~6165158796',
            'admob_banner_id' => 'ca-app-pub-7123383137224753/9602354272',
            'admob_interstitial_id' => 'ca-app-pub-7123383137224753/2226572923',
            'admob_rewarded_id' => 'ca-app-pub-7123383137224753/9989512873',
            'admob_native_id' => 'ca-app-pub-7123383137224753/5319815139',
            'admob_app_open_id' => 'ca-app-pub-7123383137224753/3623590080',
            'admob_status' => 'enabled',
            'admob_banner_enabled' => false,
            'admob_interstitial_enabled' => false,
            'admob_rewarded_enabled' => true,
            'admob_native_enabled' => false,
            'admob_app_open_enabled' => false,
            'ad_delay_seconds' => 3,
            'telegram_channel_url' => 'https://t.me/mktunnelvpn',
            'telegram_group_url' => 'https://t.me/mktunnelgroup',
        ]);
    }
}
