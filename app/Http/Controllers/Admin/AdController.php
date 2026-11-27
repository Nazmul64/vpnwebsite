<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AppConfig;
use App\Services\RemoteConfigService;
use App\Models\SystemLog;

class AdController extends Controller
{
    protected RemoteConfigService $configService;

    public function __construct(RemoteConfigService $configService)
    {
        $this->configService = $configService;
    }

    public function index()
    {
        $config = AppConfig::first() ?? AppConfig::create([
            'app_name' => 'XJ Tunnel VPN',
            'app_version' => '1.0.0',
            'min_version' => '1.0.0',
            'latest_version' => '1.0.0',
            'maintenance_mode' => false,
            'features_json' => ['server_selection' => true],
            'ads_json' => RemoteConfigService::getDefaultAdsConfig(),
            'version_number' => 1,
        ]);

        $ads = array_merge(RemoteConfigService::getDefaultAdsConfig(), $config->ads_json ?: []);

        return view('admin.ads.index', compact('ads', 'config'));
    }

    public function update(Request $request)
    {
        $adsData = [
            'admob_status' => $request->input('admob_status', 'enabled'),
            'ads_enabled' => $request->input('admob_status') === 'enabled',
            'admob_app_id' => $request->input('admob_app_id'),
            'admob_banner_id' => $request->input('admob_banner_id'),
            'admob_interstitial_id' => $request->input('admob_interstitial_id'),
            'admob_rewarded_interstitial_id' => $request->input('admob_rewarded_interstitial_id'),
            'admob_rewarded_id' => $request->input('admob_rewarded_id'),
            'admob_native_id' => $request->input('admob_native_id'),
            'admob_app_open_id' => $request->input('admob_app_open_id'),

            // Specific On/Off toggles for each ad format
            'banner_enabled' => $request->boolean('banner_enabled'),
            'interstitial_enabled' => $request->boolean('interstitial_enabled'),
            'rewarded_interstitial_enabled' => $request->boolean('rewarded_interstitial_enabled'),
            'rewarded_enabled' => $request->boolean('rewarded_enabled'),
            'native_enabled' => $request->boolean('native_enabled'),
            'app_open_enabled' => $request->boolean('app_open_enabled'),

            // Triggers
            'show_on_connect' => $request->boolean('show_on_connect', true),
            'show_on_disconnect' => $request->boolean('show_on_disconnect', true),
            'connect_ad_type' => $request->input('connect_ad_type', 'interstitial'),
            'reward_minutes' => (int) $request->input('reward_minutes', 120),
        ];

        $updatedConfig = $this->configService->updateAdsConfig(
            $adsData,
            auth('admin')->user()?->username ?? 'admin'
        );

        SystemLog::log('admin', "Google AdMob settings updated. Status: {$adsData['admob_status']}. Mobile Config v{$updatedConfig->version_number}", 'info');

        return redirect()->route('admin.ads.index')
            ->with('success', 'Google AdMob settings saved and published to mobile application successfully!');
    }
}
