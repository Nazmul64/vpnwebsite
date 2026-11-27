<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\RemoteConfigService;
use App\Models\Server;
use App\Models\AppConfig;
use App\Models\SystemLog;

class MobileApiController extends Controller
{
    protected RemoteConfigService $configService;

    public function __construct(RemoteConfigService $configService)
    {
        $this->configService = $configService;
    }

    /**
     * GET /api/v1/mobile/config
     * Primary endpoint consumed by the Flutter application
     */
    public function config()
    {
        $config = $this->configService->getMobileConfig();
        return response()->json($config);
    }

    /**
     * GET /api/v1/mobile/servers
     * Live servers list
     */
    public function servers()
    {
        $servers = Server::where('status', 'online')->get()->map(function (Server $s) {
            return [
                'id' => (string) $s->id,
                'name' => $s->name,
                'ip_address' => $s->ip_address,
                'hostname' => $s->hostname ? ($s->hostname . '.' . $s->domain) : $s->ip_address,
                'port' => 443,
                'country' => $s->country,
                'country_code' => $s->country_code,
                'flag_emoji' => $this->getFlagEmoji($s->country_code),
                'protocol' => $s->protocol,
                'status' => $s->status,
                'ping_ms' => rand(40, 160),
                'active_users' => $s->active_users,
            ];
        });

        return response()->json([
            'success' => true,
            'total' => $servers->count(),
            'servers' => $servers,
        ]);
    }

    /**
     * GET /api/v1/mobile/app-version
     */
    public function appVersion()
    {
        $config = AppConfig::first();

        return response()->json([
            'success' => true,
            'app_name' => $config?->app_name ?? 'XJ Tunnel VPN',
            'latest_version' => $config?->latest_version ?? '1.0.0',
            'minimum_version' => $config?->min_version ?? '1.0.0',
            'download_link' => $config?->download_link ?? 'https://mktunnelvpn.xyz/download/app-release.apk',
            'force_update' => (bool) $config?->force_update,
        ]);
    }

    /**
     * GET /api/v1/mobile/announcement
     */
    public function announcement()
    {
        $config = AppConfig::first();

        return response()->json([
            'success' => true,
            'announcement' => $config?->announcement,
            'maintenance_mode' => (bool) $config?->maintenance_mode,
        ]);
    }

    /**
     * GET /api/v1/mobile/status
     */
    public function status()
    {
        $config = AppConfig::first();

        return response()->json([
            'success' => true,
            'system_operational' => true,
            'maintenance_mode' => (bool) $config?->maintenance_mode,
            'time' => now()->toIso8601String(),
        ]);
    }

    /**
     * POST /api/v1/mobile/feedback
     */
    public function feedback(Request $request)
    {
        $request->validate([
            'feedback' => 'required|string|max:1000',
            'app_version' => 'nullable|string',
            'device_info' => 'nullable|string',
        ]);

        SystemLog::log('api', 'User feedback received: ' . substr($request->feedback, 0, 100), 'info', [
            'app_version' => $request->app_version,
            'device_info' => $request->device_info,
            'ip' => $request->ip(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Thank you for your feedback!',
        ]);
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
            'BD' => '🇧🇩',
            'IN' => '🇮🇳',
            'AE' => '🇦🇪',
            default => '🌐',
        };
    }
}
