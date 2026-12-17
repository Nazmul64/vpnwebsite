<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\AppSettingMaster;
use App\Models\Server;
use App\Models\PresetConfig;
use App\Models\ServerDnsMode;
use App\Models\DeviceUser;
use App\Models\Voucher;
use App\Models\VoucherLog;
use App\Models\Notification;
use App\Models\SystemLog;

class MkTunnelApiController extends Controller
{
    /**
     * 8.1 POST /api/v1/init or /api/v1/app/handshake
     * Device registration & Initialization handshake
     */
    public function init(Request $request): JsonResponse
    {
        $deviceUuid = $request->input('device_uuid') ?: $request->header('X-HWID') ?: 'ANONYMOUS-' . substr(md5($request->ip()), 0, 10);
        $deviceModel = $request->input('device_model', 'Android Device');
        $currentConfigVersion = $request->input('current_config_version', '1.0.0');

        $settings = AppSettingMaster::getActiveSettings();

        // Register or retrieve device
        $device = DeviceUser::firstOrCreate(
            ['device_uuid' => $deviceUuid],
            [
                'device_id' => $deviceUuid,
                'device_model' => $deviceModel,
                'remaining_seconds' => $settings->initial_free_seconds ?: 1560,
                'total_ads_watched' => 0,
                'last_active_at' => now(),
                'is_blocked' => false,
                'is_banned' => false,
            ]
        );

        // Update activity
        $device->update([
            'last_active_at' => now(),
            'device_model' => $deviceModel,
        ]);

        $needsUpdate = version_compare($settings->config_version, $currentConfigVersion, '>');

        return response()->json([
            'success' => true,
            'config_version' => $settings->config_version,
            'remaining_seconds' => $device->remaining_seconds,
            'needs_config_update' => $needsUpdate,
            'force_update' => (bool) $settings->force_update,
            'update_url' => $settings->update_url,
            'admob' => (function () use ($settings) {
                $appAds = \App\Models\AppConfig::first()?->ads_config ?? [];
                return [
                    'app_id' => $settings->admob_app_id,
                    'banner' => $settings->admob_banner_id,
                    'interstitial' => $settings->admob_interstitial_id,
                    'rewarded_interstitial' => $appAds['admob_rewarded_interstitial_id'] ?? 'ca-app-pub-7123383137224753/6065920595',
                    'rewarded' => $settings->admob_rewarded_id,
                    'native' => $settings->admob_native_id,
                    'app_open' => $settings->admob_app_open_id,
                    'status' => $settings->admob_status,
                    'admob_status' => $settings->admob_status,
                    'banner_enabled' => (bool) $settings->admob_banner_enabled,
                    'interstitial_enabled' => (bool) $settings->admob_interstitial_enabled,
                    'rewarded_interstitial_enabled' => (bool) ($appAds['rewarded_interstitial_enabled'] ?? false),
                    'rewarded_enabled' => (bool) $settings->admob_rewarded_enabled,
                    'native_enabled' => (bool) $settings->admob_native_enabled,
                    'app_open_enabled' => (bool) $settings->admob_app_open_enabled,
                    'ad_delay_seconds' => $settings->ad_delay_seconds ?: 3,
                ];
            })(),
            'telegram' => [
                'channel' => $settings->telegram_channel_url,
                'group' => $settings->telegram_group_url,
            ],
        ]);
    }

    /**
     * 8.2 GET /api/v1/config/sync or /api/v1/app/config
     * Complete Encrypted Configuration Download
     */
    public function syncConfig(Request $request): JsonResponse
    {
        $settings = AppSettingMaster::getActiveSettings();

        // 1. Servers grouped by protocol category
        $allServers = Server::where('is_active', true)
            ->where('status', 'online')
            ->orderBy('sort_order', 'asc')
            ->get();

        $ovpnServers = [];
        $sshServers = [];
        $v2rayServers = [];
        $slowdnsServers = [];

        foreach ($allServers as $s) {
            $category = strtoupper($s->protocol_category ?: $s->mode_type ?: 'OVPN');
            $serverData = [
                'id' => (string) $s->id,
                'server_name' => $s->server_name ?: $s->name,
                'country' => $s->country,
                'country_code' => $s->country_code,
                'flag_icon' => $s->flag_icon ?: $this->getFlagEmoji($s->country_code),
                'host_ip' => $s->host_ip ?: $s->ip_address,
                'protocol_category' => $category,
                'mode_type' => $s->mode_type ?: $category,
                'badge_label' => $s->badge_label ?: $category,
                'sub_label' => $s->sub_label ?: ($s->country . ' Node'),
                'ssh_port' => $s->ssh_port ?: 22,
                'ws_port' => $s->ws_port ?: 80,
                'wss_port' => $s->wss_port ?: 443,
                'proxy_port' => $s->proxy_port ?: 3128,
                'udpgw_port' => $s->udpgw_port ?: 7300,
                'ports_json' => $s->ports_json ?: [
                    'ssh' => $s->ssh_port ?: 22,
                    'ws' => $s->ws_port ?: 80,
                    'wss' => $s->wss_port ?: 443,
                    'ovpn_tcp' => 110,
                    'ovpn_udp' => 1194,
                    'proxy' => $s->proxy_port ?: 3128,
                    'udpgw' => $s->udpgw_port ?: 7300,
                ],
                'ovpn_config_encrypted' => $s->ovpn_config_encrypted,
                'ovpn_cert_encrypted' => $s->ovpn_cert_encrypted,
                'v2ray_config_json' => $s->v2ray_config_json,
                'slowdns_pubkey' => $s->slowdns_pubkey,
                'slowdns_nameserver' => $s->slowdns_nameserver ?: $s->slowdns_ns,
                'is_auto_select' => (bool) $s->is_auto_select,
                'is_auto_eligible' => (bool) $s->is_auto_eligible,
                'load_percentage' => $s->load_percentage ?: rand(15, 45),
            ];

            if ($category === 'OVPN') {
                $ovpnServers[] = $serverData;
            } elseif ($category === 'SSH_WS') {
                $sshServers[] = $serverData;
            } elseif ($category === 'V2RAY') {
                $v2rayServers[] = $serverData;
            } elseif ($category === 'SLOWDNS') {
                $slowdnsServers[] = $serverData;
            } else {
                $ovpnServers[] = $serverData;
            }
        }

        // 2. Preset configs (for Custom Setup OFF mode - Dynamic SIM Packages from Database)
        $presets = PresetConfig::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get()
            ->map(fn($p) => [
                'id' => (string) $p->id,
                'title' => $p->title,
                'name' => $p->title,
                'subtitle' => $p->subtitle,
                'icon' => $p->icon ?: 'sim5g',
                'icon_type' => $p->icon ?: 'sim5g',
                'operator' => $p->operator_name ?: 'Universal',
                'operator_name' => $p->operator_name ?: 'Universal',
                'network_tag' => strtolower($p->operator_name ?: 'net') . ' [' . ($p->country_code ?: 'BD') . ']',
                'country_code' => $p->country_code ?: 'BD',
                'is_local' => (bool) $p->is_local,
                'required_mode' => $p->required_mode ?: 'OVPN',
                'target_protocol' => $p->target_protocol,
                'connection_mode' => $p->connection_mode,
                'payload_encrypted' => $p->payload_encrypted,
                'sni_host_encrypted' => $p->sni_host_encrypted,
            ]);

        // 3. DNS / CDN modes
        $dnsModes = ServerDnsMode::where('is_active', true)->get();

        return response()->json([
            'success' => true,
            'config_version' => $settings->config_version,
            'min_app_version' => $settings->min_app_version,
            'force_update' => (bool) $settings->force_update,
            'update_url' => $settings->update_url,
            'servers' => [
                'all' => $allServers->map(fn($s) => [
                    'id' => (string) $s->id,
                    'name' => $s->server_name ?: $s->name,
                    'host' => $s->host_ip ?: $s->ip_address,
                    'country' => $s->country,
                    'country_code' => $s->country_code,
                    'flag_emoji' => $this->getFlagEmoji($s->country_code),
                    'category' => $s->protocol_category ?: 'OVPN',
                    'badge' => $s->badge_label ?: 'VPN',
                    'sub_label' => $s->sub_label,
                    'is_auto_select' => (bool) $s->is_auto_select,
                    'load' => $s->load_percentage ?: 20,
                ]),
                'ovpn' => $ovpnServers,
                'ssh_ws' => $sshServers,
                'v2ray' => $v2rayServers,
                'slowdns' => $slowdnsServers,
            ],
            'preset_configs' => $presets,
            'dns_modes' => $dnsModes,
            'admob' => (function () use ($settings) {
                $appAds = \App\Models\AppConfig::first()?->ads_config ?? [];
                return [
                    'status' => $settings->admob_status,
                    'admob_status' => $settings->admob_status,
                    'app_id' => $settings->admob_app_id,
                    'banner_id' => $settings->admob_banner_id,
                    'interstitial_id' => $settings->admob_interstitial_id,
                    'rewarded_interstitial_id' => $appAds['admob_rewarded_interstitial_id'] ?? 'ca-app-pub-7123383137224753/6065920595',
                    'rewarded_id' => $settings->admob_rewarded_id,
                    'native_id' => $settings->admob_native_id,
                    'app_open_id' => $settings->admob_app_open_id,
                    'banner_enabled' => (bool) $settings->admob_banner_enabled,
                    'interstitial_enabled' => (bool) $settings->admob_interstitial_enabled,
                    'rewarded_interstitial_enabled' => (bool) ($appAds['rewarded_interstitial_enabled'] ?? false),
                    'rewarded_enabled' => (bool) $settings->admob_rewarded_enabled,
                    'native_enabled' => (bool) $settings->admob_native_enabled,
                    'app_open_enabled' => (bool) $settings->admob_app_open_enabled,
                    'ad_delay_seconds' => $settings->ad_delay_seconds ?: 3,
                    'reward_add_seconds' => $settings->reward_add_seconds ?: 18000,
                ];
            })(),
            'telegram' => [
                'channel' => $settings->telegram_channel_url,
                'group' => $settings->telegram_group_url,
            ],
        ]);
    }

    /**
     * 8.3 POST /api/v1/time/add-reward or /api/v1/time/reward-ad
     * Add rewarded ad time credit (18000s / 5 hours)
     */
    public function addReward(Request $request): JsonResponse
    {
        $deviceUuid = $request->input('device_uuid') ?: $request->header('X-HWID');
        if (!$deviceUuid) {
            return response()->json(['success' => false, 'message' => 'device_uuid is required'], 400);
        }

        $settings = AppSettingMaster::getActiveSettings();
        $addSeconds = $settings->reward_add_seconds ?: 18000; // 5 hours

        $device = DeviceUser::firstOrCreate(
            ['device_uuid' => $deviceUuid],
            ['remaining_seconds' => $settings->initial_free_seconds ?: 3600]
        );

        if ($device->is_blocked || $device->is_banned) {
            return response()->json(['success' => false, 'message' => 'Device is blocked.'], 403);
        }

        $device->increment('remaining_seconds', $addSeconds);
        $device->increment('total_ads_watched');
        $device->update(['last_active_at' => now()]);

        SystemLog::log('api', "Rewarded ad bonus of {$addSeconds}s added to device {$deviceUuid}.", 'info');

        return response()->json([
            'success' => true,
            'added_seconds' => $addSeconds,
            'remaining_seconds' => $device->remaining_seconds,
            'message' => '5 Hours Added Successfully',
        ]);
    }

    /**
     * 8.4 POST /api/v1/voucher/redeem or /api/v1/time/redeem-voucher
     * Redeem voucher code
     */
    public function redeemVoucher(Request $request): JsonResponse
    {
        $deviceUuid = $request->input('device_uuid') ?: $request->header('X-HWID');
        $voucherCode = strtoupper(trim((string) $request->input('voucher_code', '')));

        if (!$deviceUuid || empty($voucherCode)) {
            return response()->json(['success' => false, 'message' => 'Device UUID and voucher code are required.'], 400);
        }

        $voucher = Voucher::where(function ($q) use ($voucherCode) {
            $q->where('code', $voucherCode)->orWhere('voucher_code', $voucherCode);
        })->first();

        if (!$voucher) {
            return response()->json(['success' => false, 'message' => 'Invalid voucher code.'], 404);
        }

        if (!$voucher->isValid()) {
            return response()->json(['success' => false, 'message' => 'Voucher is expired or fully redeemed.'], 400);
        }

        // Prevent same device from redeeming the same voucher twice
        $alreadyRedeemed = VoucherLog::where('voucher_id', $voucher->id)
            ->where('device_uuid', $deviceUuid)
            ->exists();

        if ($alreadyRedeemed) {
            return response()->json(['success' => false, 'message' => 'This voucher has already been used on this device.'], 409);
        }

        $addSeconds = $voucher->add_seconds ?: ($voucher->duration_minutes * 60);

        // Record log
        VoucherLog::create([
            'voucher_id' => $voucher->id,
            'device_uuid' => $deviceUuid,
            'redeemed_at' => now(),
        ]);

        $voucher->increment('used_count');
        $voucher->increment('current_redemptions');

        // Update device
        $device = DeviceUser::firstOrCreate(
            ['device_uuid' => $deviceUuid],
            ['remaining_seconds' => 3600]
        );
        $device->increment('remaining_seconds', $addSeconds);
        $device->update(['last_active_at' => now()]);

        return response()->json([
            'success' => true,
            'added_seconds' => $addSeconds,
            'remaining_seconds' => $device->remaining_seconds,
            'message' => 'Voucher redeemed successfully! Time added.',
        ]);
    }

    /**
     * 8.5 GET /api/v1/ip-info or /api/v1/tools/ip-check
     * Public IP and location check
     */
    public function ipInfo(Request $request): JsonResponse
    {
        $ip = $request->header('CF-Connecting-IP')
            ?: $request->header('X-Forwarded-For')
            ?: $request->ip();

        if (str_contains($ip, ',')) {
            $ip = trim(explode(',', $ip)[0]);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'ip' => $ip,
                'isp' => 'MK Tunnel High Speed Transit',
                'org' => 'MK Tunnel Networks Ltd.',
                'country' => 'Bangladesh',
                'country_code' => 'BD',
                'state' => 'Dhaka',
                'city' => 'Dhaka',
            ],
        ]);
    }

    /**
     * GET /api/v1/notifications
     */
    public function notifications(): JsonResponse
    {
        $notifications = Notification::where('is_active', true)->latest()->get();
        return response()->json([
            'success' => true,
            'data' => $notifications,
        ]);
    }

    /**
     * POST /api/v1/app/heartbeat
     */
    public function heartbeat(Request $request): JsonResponse
    {
        $deviceUuid = $request->input('device_uuid') ?: $request->header('X-HWID');
        if ($deviceUuid) {
            $device = DeviceUser::where('device_uuid', $deviceUuid)->first();
            if ($device) {
                // Decrement if connected
                if ($request->boolean('is_connected') && $device->remaining_seconds > 0) {
                    $secondsToDeduct = min($device->remaining_seconds, 60);
                    $device->decrement('remaining_seconds', $secondsToDeduct);
                }
                $device->update(['last_active_at' => now()]);

                return response()->json([
                    'success' => true,
                    'remaining_seconds' => $device->remaining_seconds,
                    'is_blocked' => (bool) $device->is_blocked,
                ]);
            }
        }

        return response()->json(['success' => true]);
    }

    /**
     * POST /api/v1/vpn/connect
     */
    public function vpnConnect(Request $request): JsonResponse
    {
        $serverId = $request->input('server_id');
        if ($serverId) {
            Server::where('id', $serverId)->increment('active_users');
        }

        $deviceUuid = $request->input('device_uuid') ?: $request->header('X-HWID');
        if ($deviceUuid) {
            DeviceUser::where('device_uuid', $deviceUuid)->update(['last_connected_at' => now()]);
        }

        return response()->json(['success' => true, 'message' => 'Session started']);
    }

    /**
     * POST /api/v1/vpn/disconnect
     */
    public function vpnDisconnect(Request $request): JsonResponse
    {
        $serverId = $request->input('server_id');
        if ($serverId) {
            Server::where('id', $serverId)->where('active_users', '>', 0)->decrement('active_users');
        }

        return response()->json(['success' => true, 'message' => 'Session terminated']);
    }

    /**
     * GET /api/v1/server/status
     */
    public function serverStatus(): JsonResponse
    {
        $totalServers = Server::count();
        $onlineServers = Server::where('status', 'online')->count();

        return response()->json([
            'success' => true,
            'total_servers' => $totalServers,
            'online_servers' => $onlineServers,
            'contabo_node' => [
                'ip' => '89.116.28.187',
                'status' => 'online',
                'health' => 'optimal',
                'latency' => rand(30, 80) . 'ms',
            ],
        ]);
    }

    /**
     * Helper to return country flag emoji
     */
    private function getFlagEmoji(string $countryCode): string
    {
        $code = strtoupper($countryCode);
        return match ($code) {
            'DE' => '🇩🇪',
            'AU' => '🇦🇺',
            'GB' => '🇬🇧',
            'SG' => '🇸🇬',
            'MA' => '🇲🇦',
            'BD' => '🇧🇩',
            'SA' => '🇸🇦',
            'US' => '🇺🇸',
            'FR' => '🇫🇷',
            'CA' => '🇨🇦',
            'AE' => '🇦🇪',
            default => '🌐',
        };
    }
}
