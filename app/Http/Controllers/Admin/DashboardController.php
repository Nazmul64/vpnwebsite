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

class DashboardController extends Controller
{
    public function index()
    {
        $servers = Server::all();
        $totalServers = $servers->count();
        $onlineServers = $servers->where('status', 'online')->count();
        $offlineServers = $servers->where('status', 'offline')->count();
        $installingServers = $servers->where('status', 'installing')->count();

        $totalUsers = $servers->where('status', 'online')->sum('active_users');
        $totalBandwidthBytes = $servers->sum('bandwidth_usage');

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

    public function stats()
    {
        $servers = Server::all();
        $onlineServers = $servers->where('status', 'online')->count();
        $totalUsers = $servers->where('status', 'online')->sum('active_users');
        $totalBandwidth = $servers->sum('bandwidth_usage');

        return response()->json([
            'online_users' => $totalUsers,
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
            'IN' => ['lat' => 20.5937, 'lng' => 78.9629, 'country' => 'India'],
            'AE' => ['lat' => 25.2048, 'lng' => 55.2708, 'country' => 'UAE'],
            'FR' => ['lat' => 48.8566, 'lng' => 2.3522, 'country' => 'France'],
            'JP' => ['lat' => 35.6762, 'lng' => 139.6503, 'country' => 'Japan'],
            'CA' => ['lat' => 43.6532, 'lng' => -79.3832, 'country' => 'Canada'],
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
