<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TrafficStatistic;
use App\Models\Server;
use App\Models\ApiLog;

class AnalyticsController extends Controller
{
    public function index()
    {
        $servers = Server::all();
        $trafficStats = TrafficStatistic::where('country_code', 'ALL')
            ->orderBy('recorded_date', 'asc')
            ->take(14)
            ->get();

        $dailyLabels = [];
        $dailyUpload = [];
        $dailyDownload = [];
        $dailySessions = [];

        foreach ($trafficStats as $stat) {
            $dailyLabels[] = \Carbon\Carbon::parse($stat->recorded_date)->format('M d');
            $dailyUpload[] = round($stat->upload_bytes / 1073741824, 2);
            $dailyDownload[] = round($stat->download_bytes / 1073741824, 2);
            $dailySessions[] = $stat->active_sessions;
        }

        $countryTraffic = $servers->groupBy('country')->map(function ($items) {
            return [
                'count' => $items->count(),
                'bandwidth' => $items->sum('bandwidth_usage'),
                'users' => $items->sum('active_users'),
            ];
        });

        $totalBandwidth = $servers->sum('bandwidth_usage');
        $apiRequests24h = ApiLog::where('created_at', '>=', now()->subDay())->count();

        return view('admin.analytics.index', compact(
            'servers',
            'dailyLabels',
            'dailyUpload',
            'dailyDownload',
            'dailySessions',
            'countryTraffic',
            'totalBandwidth',
            'apiRequests24h'
        ));
    }
}
