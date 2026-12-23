<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AppSettingMaster;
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
        $settings = AppSettingMaster::getActiveSettings();

        // Also ensure AppConfig is aligned
        $config = AppConfig::first();

        return view('admin.ads.index', compact('settings', 'config'));
    }

    public function update(Request $request)
    {
        $settings = AppSettingMaster::getActiveSettings();

        $admobStatus = $request->input('admob_status', 'enabled') === 'enabled' ? 'enabled' : 'disabled';
        $startioStatus = $request->input('startio_status', 'disabled') === 'enabled' ? 'enabled' : 'disabled';
        $admobOn = ($admobStatus === 'enabled');
        $startioOn = ($startioStatus === 'enabled');
        $activeAdNetwork = ($admobOn && $startioOn)
            ? 'both'
            : ($startioOn ? 'startio' : ($admobOn ? 'admob' : 'none'));

        // Increment version number e.g. 1.2.94
        $versionParts = explode('.', $settings->config_version);
        if (count($versionParts) === 3) {
            $versionParts[2] = (int)$versionParts[2] + 1;
            $newVersion = implode('.', $versionParts);
        } else {
            $newVersion = '1.2.' . (intval(substr($settings->config_version, -2)) + 1);
        }

        $delaySeconds = max(1, min(15, (int) $request->input('ad_delay_seconds', 3)));
        $rewardMinutes = (int) $request->input('reward_minutes', 300);

        $settings->update([
            'config_version' => $newVersion,
            'admob_app_id' => $request->input('admob_app_id'),
            'admob_banner_id' => $request->input('admob_banner_id'),
            'admob_interstitial_id' => $request->input('admob_interstitial_id'),
            'admob_rewarded_id' => $request->input('admob_rewarded_id'),
            'admob_native_id' => $request->input('admob_native_id'),
            'admob_app_open_id' => $request->input('admob_app_open_id'),
            'admob_status' => $admobStatus,
            'admob_banner_enabled' => $request->boolean('banner_enabled'),
            'admob_interstitial_enabled' => $request->boolean('interstitial_enabled'),
            'admob_rewarded_enabled' => $request->boolean('rewarded_enabled'),
            'admob_native_enabled' => $request->boolean('native_enabled'),
            'admob_app_open_enabled' => $request->boolean('app_open_enabled'),
            'ad_delay_seconds' => $delaySeconds,
            'reward_ad_add_minutes' => $rewardMinutes,
            'reward_add_seconds' => $rewardMinutes * 60,
        ]);

        // Keep AppConfig updated (stores both AdMob & Start.io dynamic controls)
        $adsData = [
            'active_ad_network' => $activeAdNetwork,
            'admob_status' => $admobStatus,
            'ads_enabled' => ($admobOn || $startioOn),
            'admob_app_id' => $request->input('admob_app_id'),
            'admob_banner_id' => $request->input('admob_banner_id'),
            'admob_interstitial_id' => $request->input('admob_interstitial_id'),
            'admob_rewarded_interstitial_id' => $request->input('admob_rewarded_interstitial_id', 'ca-app-pub-7123383137224753/6065920595'),
            'admob_rewarded_id' => $request->input('admob_rewarded_id'),
            'admob_native_id' => $request->input('admob_native_id'),
            'admob_app_open_id' => $request->input('admob_app_open_id'),
            'banner_enabled' => $request->boolean('banner_enabled'),
            'interstitial_enabled' => $request->boolean('interstitial_enabled'),
            'rewarded_interstitial_enabled' => $request->boolean('rewarded_interstitial_enabled'),
            'rewarded_enabled' => $request->boolean('rewarded_enabled'),
            'native_enabled' => $request->boolean('native_enabled'),
            'app_open_enabled' => $request->boolean('app_open_enabled'),

            // Start.io settings
            'startio_status' => $startioStatus,
            'startio_app_id' => trim((string) $request->input('startio_app_id', '211827781')),
            'startio_account_id' => trim((string) $request->input('startio_account_id', '192444746')),
            'startio_test_ads' => $request->boolean('startio_test_ads'),
            'startio_banner_enabled' => $request->boolean('startio_banner_enabled'),
            'startio_interstitial_enabled' => $request->boolean('startio_interstitial_enabled'),
            'startio_rewarded_enabled' => $request->boolean('startio_rewarded_enabled'),
            'startio_return_ads_enabled' => $request->boolean('startio_return_ads_enabled'),

            'ad_delay_seconds' => $delaySeconds,
            'reward_minutes' => $rewardMinutes,
            'show_on_connect' => $request->boolean('interstitial_enabled') || $request->boolean('startio_interstitial_enabled'),
        ];

        $this->configService->updateAdsConfig(
            $adsData,
            auth('admin')->user()?->username ?? 'admin'
        );

        SystemLog::log('admin', "Ad settings updated (Network: {$activeAdNetwork}, AdMob: {$admobStatus}, Start.io: {$startioStatus}). Config v{$newVersion}.", 'info');

        return redirect()->route('admin.ads.index')
            ->with('success', "Ad settings saved and published! Active Network: " . strtoupper($activeAdNetwork) . " (Config v{$newVersion}, Ad Delay: {$delaySeconds}s)");
    }
}
