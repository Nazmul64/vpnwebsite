<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Server;
use App\Models\VpnCredential;
use App\Models\AdminLoginLog;
use App\Models\TrafficStatistic;
use App\Models\SystemLog;
use App\Models\ApiLog;
use App\Models\DeviceUser;
use App\Services\VpsAutomationService;

class DashboardController extends Controller
{
    private const DUMMY_SEEDER_IPS = [
        '158.101.12.34',
        '158.101.45.67',
        '128.199.200.15',
        '167.99.140.22',
        '143.198.88.90',
    ];

    /**
     * Remove legacy demo seeder servers and ensure at least the real Germany VPS exists.
     * Admin Panel keeps ONLY real physical VPS servers; all 195 world countries are dynamically
     * served to the mobile app via VlessServerApiController + WorldCountriesCatalog.
     */
    private function ensureRealServersOnly(VpsAutomationService $vpsService, bool $forcePoll = false)
    {
        Server::whereIn('ip_address', self::DUMMY_SEEDER_IPS)->delete();

        $servers = Server::orderBy('sort_order', 'asc')->orderBy('id', 'asc')->get();
        if ($servers->isEmpty()) {
            $real = Server::updateOrCreate(
                ['host' => 'de.mktunnelvpn.xyz'],
                [
                    'name' => 'Germany - DE',
                    'server_name' => 'Germany - DE',
                    'host' => 'de.mktunnelvpn.xyz',
                    'host_ip' => 'de.mktunnelvpn.xyz',
                    'ip_address' => 'de.mktunnelvpn.xyz',
                    'port' => 443,
                    'wss_port' => 443,
                    'uuid' => '9bc6973e-70ff-494f-85d1-b89e0883a97f',
                    'ws_path' => '/mktunnel',
                    'sni' => 'de.mktunnelvpn.xyz',
                    'security' => 'tls',
                    'protocol' => 'vless',
                    'protocol_category' => 'V2RAY',
                    'mode_type' => 'V2RAY',
                    'badge_label' => 'VIP',
                    'sub_label' => 'Ultra Fast',
                    'country' => 'Germany',
                    'country_code' => 'DE',
                    'flag_icon' => '🇩🇪',
                    'domain' => 'mktunnelvpn.xyz',
                    'hostname' => 'de',
                    'status' => 'online',
                    'is_active' => true,
                    'is_auto_select' => true,
                    'is_auto_eligible' => true,
                ]
            );
            $servers = collect([$real]);
        }

        // Deduplicate polling by underlying host/ip
        $polledHosts = [];
        foreach ($servers as $server) {
            $hostKey = strtolower(trim((string) ($server->ip_address ?: $server->host)));
            if (isset($polledHosts[$hostKey])) {
                $primary = $polledHosts[$hostKey];
                $server->update([
                    'status' => $primary->status,
                    'cpu_usage' => $primary->cpu_usage,
                    'ram_usage' => $primary->ram_usage,
                    'disk_usage' => $primary->disk_usage,
                    'last_checked_at' => $primary->last_checked_at,
                ]);
                continue;
            }

            $isStale = !$server->last_checked_at || $server->last_checked_at->lt(now()->subMinutes(2));
            if ($forcePoll || $isStale) {
                try {
                    $vpsService->pollServerMetrics($server);
                    $server->refresh();
                } catch (\Throwable $e) {
                }
            }
            $polledHosts[$hostKey] = $server;
        }

        return Server::orderBy('sort_order', 'asc')->orderBy('id', 'asc')->get();
    }

    public function index(VpsAutomationService $vpsService)
    {
        $servers = $this->ensureRealServersOnly($vpsService, false);
        $totalServers = $servers->count();
        $onlineServers = $servers->where('status', 'online')->count();
        $offlineServers = $servers->where('status', 'offline')->count();
        $installingServers = $servers->where('status', 'installing')->count();

        $sshUsers = (int) $servers->where('status', 'online')->sum('active_users');
        $activeConnectedDevices = DeviceUser::where('last_connected_at', '>=', now()->subMinutes(2))->count();
        $activeRecentDevices = DeviceUser::where('last_active_at', '>=', now()->subMinutes(2))->count();
        $totalUsers = max($sshUsers, $activeConnectedDevices, $activeRecentDevices);
        $totalAppUsers = DeviceUser::count();

        $serverBandwidth = (int) $servers->sum('bandwidth_usage');
        $trafficBandwidth = (int) (TrafficStatistic::where('country_code', 'ALL')
            ->selectRaw('COALESCE(SUM(upload_bytes + download_bytes), 0) as total')
            ->value('total') ?? 0);
        $totalBandwidthBytes = max($serverBandwidth, $trafficBandwidth);

        $avgCpu = $servers->where('status', 'online')->avg('cpu_usage') ?: 0;
        $avgRam = $servers->where('status', 'online')->avg('ram_usage') ?: 0;
        $avgDisk = $servers->where('status', 'online')->avg('disk_usage') ?: 0;

        // Credentials
        $credentials = VpnCredential::all();

        // Recent Logins
        $recentLogins = AdminLoginLog::latest('login_at')->take(10)->get();

        // Country Distribution
        $countryDistribution = $servers->groupBy('country')->map->count();

        // Traffic Stats for Chart (last 7 days)
        $trafficStats = TrafficStatistic::where('country_code', 'ALL')
            ->orderBy('recorded_date', 'asc')
            ->take(7)
            ->get();

        $chartLabels = [];
        $chartUpload = [];
        $chartDownload = [];

        foreach ($trafficStats as $stat) {
            $chartLabels[] = \Carbon\Carbon::parse($stat->recorded_date)->format('M d');
            $chartUpload[] = round($stat->upload_bytes / 1073741824, 2); // In GB
            $chartDownload[] = round($stat->download_bytes / 1073741824, 2); // In GB
        }

        // Map data with coordinates
        $mapLocations = $this->getMapLocations($servers);

        // API metrics
        $apiRequestsCount = ApiLog::count();
        $recentSystemLogs = SystemLog::latest()->take(6)->get();

        return view('admin.dashboard.index', compact(
            'servers',
            'totalServers',
            'onlineServers',
            'offlineServers',
            'installingServers',
            'totalUsers',
            'totalAppUsers',
            'totalBandwidthBytes',
            'avgCpu',
            'avgRam',
            'avgDisk',
            'credentials',
            'recentLogins',
            'countryDistribution',
            'chartLabels',
            'chartUpload',
            'chartDownload',
            'mapLocations',
            'apiRequestsCount',
            'recentSystemLogs'
        ));
    }

    public function stats(VpsAutomationService $vpsService)
    {
        $servers = $this->ensureRealServersOnly($vpsService, true);
        $onlineServers = $servers->where('status', 'online')->count();

        $sshUsers = (int) $servers->where('status', 'online')->sum('active_users');
        $activeConnectedDevices = DeviceUser::where('last_connected_at', '>=', now()->subMinutes(2))->count();
        $activeRecentDevices = DeviceUser::where('last_active_at', '>=', now()->subMinutes(2))->count();
        $totalUsers = max($sshUsers, $activeConnectedDevices, $activeRecentDevices);
        $totalAppUsers = DeviceUser::count();

        $serverBandwidth = (int) $servers->sum('bandwidth_usage');
        $trafficBandwidth = (int) (TrafficStatistic::where('country_code', 'ALL')
            ->selectRaw('COALESCE(SUM(upload_bytes + download_bytes), 0) as total')
            ->value('total') ?? 0);
        $totalBandwidth = max($serverBandwidth, $trafficBandwidth);

        return response()->json([
            'online_users' => $totalUsers,
            'total_app_users' => DeviceUser::count(),
            'online_servers' => $onlineServers,
            'offline_servers' => $servers->where('status', 'offline')->count(),
            'total_bandwidth' => $totalBandwidth,
            'avg_cpu' => round($servers->where('status', 'online')->avg('cpu_usage') ?: 0, 1),
            'avg_ram' => round($servers->where('status', 'online')->avg('ram_usage') ?: 0, 1),
            'avg_disk' => round($servers->where('status', 'online')->avg('disk_usage') ?: 0, 1),
            'timestamp' => now()->format('H:i:s'),
        ]);
    }

    private function getMapLocations($servers): array
    {
        $coords = [
            'SA' => ['lat' => 24.7136, 'lng' => 46.6753, 'country' => 'Saudi Arabia'],
            'SG' => ['lat' => 1.3521, 'lng' => 103.8198, 'country' => 'Singapore'],
            'DE' => ['lat' => 50.1109, 'lng' => 8.6821, 'country' => 'Germany'],
            'US' => ['lat' => 40.7128, 'lng' => -74.0060, 'country' => 'United States'],
            'GB' => ['lat' => 51.5074, 'lng' => -0.1278, 'country' => 'United Kingdom'],
            'BD' => ['lat' => 23.8103, 'lng' => 90.4125, 'country' => 'Bangladesh'],
            'IN' => ['lat' => 19.0760, 'lng' => 72.8777, 'country' => 'India'],
            'PK' => ['lat' => 24.8607, 'lng' => 67.0011, 'country' => 'Pakistan'],
            'NP' => ['lat' => 27.7172, 'lng' => 85.3240, 'country' => 'Nepal'],
            'ID' => ['lat' => -6.2088, 'lng' => 106.8456, 'country' => 'Indonesia'],
            'IT' => ['lat' => 45.4642, 'lng' => 9.1900, 'country' => 'Italy'],
            'TR' => ['lat' => 41.0082, 'lng' => 28.9784, 'country' => 'Turkey'],
            'RU' => ['lat' => 55.7558, 'lng' => 37.6173, 'country' => 'Russia'],
            'CN' => ['lat' => 31.2304, 'lng' => 121.4737, 'country' => 'China'],
            'AE' => ['lat' => 25.2048, 'lng' => 55.2708, 'country' => 'Dubai (UAE)'],
            'MY' => ['lat' => 3.1390, 'lng' => 101.6869, 'country' => 'Malaysia'],
            'QA' => ['lat' => 25.2854, 'lng' => 51.5310, 'country' => 'Qatar'],
            'OM' => ['lat' => 23.5880, 'lng' => 58.3829, 'country' => 'Oman'],
            'KW' => ['lat' => 29.3759, 'lng' => 47.9774, 'country' => 'Kuwait'],
            'FR' => ['lat' => 48.8566, 'lng' => 2.3522, 'country' => 'France'],
            'NL' => ['lat' => 52.3676, 'lng' => 4.9041, 'country' => 'Netherlands'],
            'JP' => ['lat' => 35.6762, 'lng' => 139.6503, 'country' => 'Japan'],
            'CA' => ['lat' => 43.6532, 'lng' => -79.3832, 'country' => 'Canada'],
            'AU' => ['lat' => -33.8688, 'lng' => 151.2093, 'country' => 'Australia'],
            'BR' => ['lat' => -23.5505, 'lng' => -46.6333, 'country' => 'Brazil'],
        ];

        $markers = [];
        foreach ($servers as $s) {
            $code = strtoupper($s->country_code);
            $c = $coords[$code] ?? ['lat' => 20.0, 'lng' => 0.0, 'country' => $s->country];
            $markers[] = [
                'id' => $s->id,
                'name' => $s->name,
                'ip' => $s->ip_address,
                'lat' => $c['lat'] + (rand(-10, 10) / 100),
                'lng' => $c['lng'] + (rand(-10, 10) / 100),
                'country' => $s->country,
                'country_code' => $code,
                'protocol' => $s->protocol,
                'status' => $s->status,
                'users' => $s->active_users,
                'cpu' => $s->cpu_usage,
                'ram' => $s->ram_usage,
            ];
        }

        return $markers;
    }
}
