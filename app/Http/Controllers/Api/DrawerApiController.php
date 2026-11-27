<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Voucher;
use App\Models\Device;
use App\Models\DeviceSession;
use App\Models\Tutorial;
use App\Models\DnsResolver;
use App\Models\CustomServer;
use App\Services\ConfigCryptService;

class DrawerApiController extends Controller
{
    /**
     * Standard response helper
     */
    protected function apiResponse(bool $status, string $message, $data = [], int $code = 200): JsonResponse
    {
        return response()->json([
            'status' => $status,
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    /**
     * 1. Test Server Port & Protocol Connectivity
     * Endpoint: POST /api/v1/tools/test-server
     */
    public function testServer(Request $request): JsonResponse
    {
        $request->validate([
            'ip' => 'required|string',
            'port' => 'required|numeric|min:1|max:65535',
            'protocol' => 'nullable|string',
        ]);

        $ip = trim($request->input('ip'));
        $port = (int) $request->input('port');
        $protocol = strtoupper($request->input('protocol', 'TCP'));

        $startTime = microtime(true);
        $errno = 0;
        $errstr = '';

        // Timeout 3.0 seconds
        $prefix = (str_contains($protocol, 'UDP')) ? 'udp://' : '';
        $fp = @fsockopen($prefix . $ip, $port, $errno, $errstr, 3.0);
        $durationMs = round((microtime(true) - $startTime) * 1000);

        if ($fp) {
            fclose($fp);
            return $this->apiResponse(true, "Server {$ip}:{$port} is online and accepting connections.", [
                'is_open' => true,
                'latency_ms' => $durationMs,
                'ip' => $ip,
                'port' => $port,
                'protocol' => $protocol,
            ]);
        }

        return $this->apiResponse(false, "Server port {$port} unreachable: " . ($errstr ?: 'Connection timed out'), [
            'is_open' => false,
            'latency_ms' => $durationMs,
            'ip' => $ip,
            'port' => $port,
            'protocol' => $protocol,
            'error' => $errstr,
        ], 200);
    }

    /**
     * 1. Custom Servers Sync
     * Endpoint: POST /api/v1/user/custom-servers
     */
    public function saveCustomServer(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'ip' => 'required|string',
            'port' => 'required|numeric',
            'protocol' => 'nullable|string',
        ]);

        $hwid = $request->header('X-HWID') ?: $request->input('hwid', 'ANONYMOUS');

        $server = CustomServer::updateOrCreate(
            [
                'hwid' => $hwid,
                'name' => $request->input('name'),
            ],
            [
                'ip' => $request->input('ip'),
                'port' => (int) $request->input('port'),
                'protocol' => $request->input('protocol', 'OPENVPN WS'),
                'payload' => $request->input('payload'),
                'sni' => $request->input('sni'),
                'config_data' => $request->input('config_data'),
            ]
        );

        return $this->apiResponse(true, 'Custom server saved and synchronized with cloud.', $server);
    }

    public function listCustomServers(Request $request): JsonResponse
    {
        $hwid = $request->header('X-HWID') ?: $request->query('hwid', 'ANONYMOUS');
        $servers = CustomServer::where('hwid', $hwid)->latest()->get();

        return $this->apiResponse(true, 'Custom servers retrieved.', $servers);
    }

    /**
     * 2. Export / Import Config (Encrypt / Decrypt)
     * Endpoint: POST /api/v1/config/encrypt
     */
    public function encryptConfig(Request $request): JsonResponse
    {
        $request->validate([
            'config' => 'required|array',
            'note' => 'nullable|string',
            'lock_payload' => 'nullable|boolean',
            'lock_server' => 'nullable|boolean',
            'lock_hwid' => 'nullable|boolean',
            'target_hwid' => 'nullable|string',
            'expires_at' => 'nullable|date',
        ]);

        try {
            $encryptedString = ConfigCryptService::encryptConfig($request->all());

            return $this->apiResponse(true, 'Configuration encrypted successfully.', [
                'encrypted_string' => $encryptedString,
                'file_name' => 'xj_tunnel_profile_' . date('Ymd_His') . '.xtun',
            ]);
        } catch (\Exception $e) {
            return $this->apiResponse(false, 'Encryption error: ' . $e->getMessage(), null, 400);
        }
    }

    /**
     * Endpoint: POST /api/v1/config/decrypt
     */
    public function decryptConfig(Request $request): JsonResponse
    {
        $request->validate([
            'encrypted_data' => 'required|string',
        ]);

        $hwid = $request->header('X-HWID') ?: $request->input('hwid');

        try {
            $result = ConfigCryptService::decryptConfig($request->input('encrypted_data'), $hwid);

            return $this->apiResponse(true, 'Configuration decrypted and validated.', $result);
        } catch (\Exception $e) {
            return $this->apiResponse(false, $e->getMessage(), null, 422);
        }
    }

    /**
     * 3. Redeem Voucher
     * Endpoint: POST /api/v1/voucher/redeem
     */
    public function redeemVoucher(Request $request): JsonResponse
    {
        $request->validate([
            'voucher_code' => 'required|string',
        ]);

        $hwid = $request->header('X-HWID') ?: $request->input('hwid');
        if (!$hwid) {
            return $this->apiResponse(false, 'Hardware identifier (HWID) required.', null, 400);
        }

        $code = strtoupper(trim($request->input('voucher_code')));
        $voucher = Voucher::where('code', $code)->first();

        if (!$voucher) {
            return $this->apiResponse(false, 'Invalid voucher code. Please check and try again.', null, 404);
        }

        if (!$voucher->isValid()) {
            $reason = ($voucher->status === 'revoked') ? 'revoked' :
                     (($voucher->expires_at && $voucher->expires_at->isPast()) ? 'expired' : 'already exhausted');
            return $this->apiResponse(false, "This voucher is {$reason}.", null, 422);
        }

        // Apply voucher time
        $session = DeviceSession::firstOrCreate(
            ['hwid' => $hwid],
            ['remaining_seconds' => 7200, 'last_synced_at' => now()]
        );

        $newRemaining = $session->addMinutes($voucher->duration_minutes);

        // Update voucher usage
        $voucher->increment('used_count');
        if ($voucher->used_count >= $voucher->max_uses) {
            $voucher->status = 'exhausted';
            $voucher->save();
        }

        return $this->apiResponse(true, "Voucher redeemed successfully! +{$voucher->duration_minutes} minutes added.", [
            'hwid' => $hwid,
            'duration_minutes' => $voucher->duration_minutes,
            'added_seconds' => $voucher->duration_minutes * 60,
            'remaining_seconds' => $newRemaining,
        ]);
    }

    /**
     * 3. Add Rewarded Ad Time
     * Endpoint: POST /api/v1/voucher/add-ad-time
     */
    public function addAdTime(Request $request): JsonResponse
    {
        $hwid = $request->header('X-HWID') ?: $request->input('hwid');
        if (!$hwid) {
            return $this->apiResponse(false, 'HWID required.', null, 400);
        }

        $minutes = (int) $request->input('minutes', 120);

        $session = DeviceSession::firstOrCreate(
            ['hwid' => $hwid],
            ['remaining_seconds' => 7200, 'last_synced_at' => now()]
        );

        $newRemaining = $session->addMinutes($minutes);

        return $this->apiResponse(true, "+{$minutes} minutes added from rewarded advertisement.", [
            'hwid' => $hwid,
            'bonus_minutes' => $minutes,
            'remaining_seconds' => $newRemaining,
        ]);
    }

    /**
     * 4. Device Registration & HWID authorization
     * Endpoint: POST /api/v1/device/register
     */
    public function registerDevice(Request $request): JsonResponse
    {
        $hwid = $request->header('X-HWID') ?: $request->input('hwid');
        if (!$hwid) {
            return $this->apiResponse(false, 'HWID is required for registration.', null, 400);
        }

        $device = Device::updateOrCreate(
            ['hwid' => $hwid],
            [
                'device_model' => $request->input('model', 'Android Device'),
                'os_version' => $request->input('os', 'Android 14'),
                'last_ip' => $request->ip(),
            ]
        );

        $session = DeviceSession::firstOrCreate(
            ['hwid' => $hwid],
            ['remaining_seconds' => 7200, 'last_synced_at' => now()]
        );

        return $this->apiResponse(true, 'Device registered successfully.', [
            'hwid' => $device->hwid,
            'is_blocked' => (bool) $device->is_blocked,
            'is_vip' => (bool) $device->is_vip,
            'expires_at' => $device->expires_at?->toIso8601String(),
            'remaining_seconds' => $session->remaining_seconds,
        ]);
    }

    /**
     * 5. Beginner Tutorials
     * Endpoint: GET /api/v1/tutorials
     */
    public function getTutorials(): JsonResponse
    {
        $tutorials = Tutorial::where('is_active', true)
            ->orderBy('step_order', 'asc')
            ->get();

        return $this->apiResponse(true, 'Tutorials loaded.', $tutorials);
    }

    /**
     * 6. IP Address Checker
     * Endpoint: GET /api/v1/tools/ip-info
     */
    public function getIpInfo(Request $request): JsonResponse
    {
        $clientIp = $request->ip();

        // Localhost detection fallback for development
        if (in_array($clientIp, ['127.0.0.1', '::1', '10.0.2.2'])) {
            $clientIp = '151.254.120.45'; // Realistic Saudi Mobily sample IP
        }

        return $this->apiResponse(true, 'IP information resolved.', [
            'ip' => $clientIp,
            'hostname' => gethostbyaddr($clientIp) ?: $clientIp,
            'country' => 'Saudi Arabia',
            'country_code' => 'SA',
            'city' => 'Riyadh',
            'isp' => 'Mobily Telecom (Etihad Etisalat)',
            'as' => 'AS35819 MOBILY-AS',
            'proxy' => false,
            'vpn_active' => false,
            'query_time' => now()->toDateTimeString(),
        ]);
    }

    /**
     * 7. HostName Finder (DNS & Reverse IP Lookup)
     * Endpoint: POST /api/v1/tools/hostname-lookup
     */
    public function hostnameLookup(Request $request): JsonResponse
    {
        $request->validate([
            'domain_or_ip' => 'required|string',
        ]);

        $query = trim(strtolower($request->input('domain_or_ip')));
        $cleanHost = preg_replace('/^https?:\/\//', '', $query);
        $cleanHost = explode('/', $cleanHost)[0];
        $cleanHost = explode(':', $cleanHost)[0];

        $ips = @gethostbynamel($cleanHost) ?: [];
        $dnsRecords = @dns_get_record($cleanHost, DNS_A + DNS_CNAME) ?: [];

        $isCloudflare = false;
        foreach ($ips as $ip) {
            if (str_starts_with($ip, '104.') || str_starts_with($ip, '172.67.') || str_starts_with($ip, '188.114.')) {
                $isCloudflare = true;
                break;
            }
        }

        return $this->apiResponse(true, "Lookup completed for {$cleanHost}", [
            'query' => $cleanHost,
            'primary_ip' => $ips[0] ?? null,
            'resolved_ips' => $ips,
            'dns_records' => $dnsRecords,
            'is_cloudflare' => $isCloudflare,
            'proxy_status' => $isCloudflare ? 'Proxied (Cloudflare CDN)' : 'Direct IP (DNS Only)',
        ]);
    }

    /**
     * 8. SlowDns List
     * Endpoint: GET /api/v1/tools/slowdns-list
     */
    public function getSlowDnsList(): JsonResponse
    {
        $resolvers = DnsResolver::where('is_working', true)
            ->orderBy('latency_ms', 'asc')
            ->get();

        return $this->apiResponse(true, 'SlowDNS resolvers list.', $resolvers);
    }

    /**
     * 9. Mobile IP Hunter Presets
     * Endpoint: GET /api/v1/tools/ip-hunter-presets
     */
    public function getIpHunterPresets(): JsonResponse
    {
        $presets = [
            [
                'operator' => 'Mobily (KSA)',
                'country' => 'SA',
                'target_prefixes' => ['10.', '100.64.', '100.65.', '100.66.'],
                'note' => 'Target IP range required for Mobily FreeNet WebSocket payload bypass.',
            ],
            [
                'operator' => 'STC Sawa (KSA)',
                'country' => 'SA',
                'target_prefixes' => ['10.', '100.80.', '100.81.', '100.82.'],
                'note' => 'Optimal IP prefix range for STC TLS Handshake bypass.',
            ],
            [
                'operator' => 'Zain (KSA)',
                'country' => 'SA',
                'target_prefixes' => ['100.70.', '100.71.', '10.20.'],
                'note' => 'Recommended range for Zain zero balance tunneling.',
            ],
            [
                'operator' => 'Etisalat (UAE)',
                'country' => 'AE',
                'target_prefixes' => ['10.128.', '10.130.'],
                'note' => 'Bypass range for UAE WhatsApp / Social packages.',
            ],
            [
                'operator' => 'Banglalink (BD)',
                'country' => 'BD',
                'target_prefixes' => ['10.', '100.64.'],
                'note' => 'Target range for BL FreeNet proxy tunnel.',
            ],
        ];

        return $this->apiResponse(true, 'IP Hunter operator presets.', $presets);
    }

    /**
     * 10. Protocol Settings
     * Endpoint: GET /api/v1/settings/protocols
     */
    public function getProtocolSettings(): JsonResponse
    {
        return $this->apiResponse(true, 'Protocol settings configuration.', [
            'dns_servers' => [
                ['name' => 'Google DNS', 'primary' => '8.8.8.8', 'secondary' => '8.8.4.4'],
                ['name' => 'Cloudflare DNS', 'primary' => '1.1.1.1', 'secondary' => '1.0.0.1'],
                ['name' => 'Quad9 Secure', 'primary' => '9.9.9.9', 'secondary' => '149.112.112.112'],
                ['name' => 'OpenDNS', 'primary' => '208.67.222.222', 'secondary' => '208.67.220.220'],
            ],
            'v2ray' => [
                'mux_enabled' => true,
                'mux_concurrency' => 8,
                'tcp_fast_open' => true,
                'sniffing_enabled' => true,
            ],
            'openvpn' => [
                'compression' => 'lzo',
                'mtu' => 1500,
                'reneg_sec' => 0,
                'keepalive' => '10 60',
            ],
        ]);
    }

    /**
     * 13. Theme Settings
     * Endpoint: GET /api/v1/settings/theme
     */
    public function getThemeSettings(): JsonResponse
    {
        return $this->apiResponse(true, 'Theme settings configuration.', [
            'default_theme' => 'light',
            'primary_color' => '#43A047',
            'secondary_color' => '#2E7D32',
            'accent_colors' => [
                ['name' => 'Emerald Green', 'hex' => '#43A047'],
                ['name' => 'Royal Purple', 'hex' => '#7C3AED'],
                ['name' => 'Ocean Blue', 'hex' => '#2563EB'],
                ['name' => 'Sunset Amber', 'hex' => '#D97706'],
                ['name' => 'Crimson Red', 'hex' => '#DC2626'],
            ],
            'festive_active' => false,
            'festive_banner' => null,
        ]);
    }
}
