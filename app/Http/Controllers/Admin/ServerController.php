<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Server;
use App\Models\ServerInstallJob;
use App\Models\ServerInstallLog;
use App\Models\Domain;
use App\Models\DnsRecord;
use App\Services\VpsAutomationService;
use App\Services\CloudflareDnsService;
use App\Models\SystemLog;

class ServerController extends Controller
{
    protected VpsAutomationService $vpsService;
    protected CloudflareDnsService $dnsService;

    public function __construct(VpsAutomationService $vpsService, CloudflareDnsService $dnsService)
    {
        $this->vpsService = $vpsService;
        $this->dnsService = $dnsService;
    }

    public function index(Request $request)
    {
        $query = Server::query();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('country')) {
            $query->where('country_code', $request->country);
        }

        if ($request->filled('protocol')) {
            $query->where('protocol', $request->protocol);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('ip_address', 'like', "%{$search}%")
                  ->orWhere('hostname', 'like', "%{$search}%");
            });
        }

        $servers = $query->latest()->paginate(15)->withQueryString();
        $domains = Domain::where('is_active', true)->get();

        $protocols = [
            'OPENVPN WS',
            'OPENVPN HTTP',
            'OPENVPN3 WS',
            'OPENVPN3 HTTP',
            'OPENCONNECT WS',
            'HYSTERIA',
            'XRAY WS',
            'XRAY XHTTP',
            'XRAY WSXHTTP',
            'XRAY GRPC',
        ];

        return view('admin.servers.index', compact('servers', 'domains', 'protocols'));
    }

    public function create()
    {
        $domains = Domain::where('is_active', true)->get();
        $protocols = [
            'vless',
            'OPENVPN WS',
            'OPENVPN HTTP',
            'OPENVPN3 WS',
            'OPENVPN3 HTTP',
            'OPENCONNECT WS',
            'HYSTERIA',
            'XRAY WS',
            'XRAY XHTTP',
            'XRAY WSXHTTP',
            'XRAY GRPC',
        ];

        return view('admin.servers.create', compact('domains', 'protocols'));
    }

    public function store(Request $request)
    {
        $isVless = strtolower((string) $request->input('protocol')) === 'vless' || $request->filled('uuid');

        $validated = $request->validate([
            'name' => 'required|string|max:60',
            'host' => $isVless ? 'required|string|max:150' : 'nullable|string|max:150',
            'ip_address' => $isVless ? 'nullable|string|max:150' : 'required|ip|unique:servers,ip_address',
            'port' => 'nullable|integer|min:1|max:65535',
            'uuid' => $isVless ? 'required|string|max:64' : 'nullable|string|max:64',
            'ws_path' => 'nullable|string|max:120',
            'sni' => 'nullable|string|max:150',
            'security' => 'nullable|string|max:30',
            'is_active' => 'nullable|boolean',
            'ssh_port' => 'nullable|integer|min:1|max:65535',
            'ssh_username' => 'nullable|string|max:50',
            'ssh_password' => 'nullable|string',
            'ssh_auth_type' => 'nullable|in:password,key',
            'ssh_private_key' => 'nullable|string',
            'os' => 'nullable|string',
            'protocol' => 'nullable|string',
            'country' => 'nullable|string',
            'country_code' => 'nullable|string|max:5',
            'auto_dns' => 'nullable|boolean',
            'domain' => 'nullable|string',
            'hostname' => 'nullable|string|max:30|regex:/^[a-zA-Z0-9\-]+$/',
        ]);

        $validated['server_name'] = $validated['name'];
        $validated['ssh_port'] = $validated['ssh_port'] ?? 22;
        $validated['ssh_username'] = $validated['ssh_username'] ?? 'root';
        $validated['ssh_auth_type'] = $validated['ssh_auth_type'] ?? 'password';
        $validated['os'] = $validated['os'] ?? 'ubuntu-24.04';
        $validated['protocol'] = $validated['protocol'] ?? ($isVless ? 'vless' : 'OPENVPN WS');
        $validated['domain'] = $validated['domain'] ?? 'mktunnelvpn.xyz';
        $validated['auto_dns'] = $request->boolean('auto_dns', !$isVless);
        $validated['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : true;

        if ($isVless) {
            $host = trim((string) ($validated['host'] ?? $validated['ip_address']));
            $validated['host'] = $host;
            $validated['host_ip'] = $host;
            $validated['ip_address'] = $host;
            $validated['port'] = (int) ($validated['port'] ?? 443);
            $validated['wss_port'] = $validated['port'];
            $validated['ws_path'] = '/' . ltrim(trim((string) ($validated['ws_path'] ?? '/mktunnel')), '/');
            $validated['sni'] = trim((string) ($validated['sni'] ?: $host));
            $validated['security'] = trim((string) ($validated['security'] ?? 'tls'));
            $validated['protocol_category'] = 'V2RAY';
            $validated['mode_type'] = 'V2RAY';
            $validated['badge_label'] = 'VIP';
            $validated['sub_label'] = 'Ultra Fast';
            $validated['status'] = $validated['is_active'] ? 'online' : 'offline';
            $validated['country'] = $validated['country'] ?: 'Germany';
            $validated['country_code'] = strtoupper($validated['country_code'] ?: 'DE');
            $validated['is_auto_eligible'] = true;

            $server = Server::create($validated);
            SystemLog::log('vps', "New VLESS server added: '{$server->name}' [{$server->country_code}]", 'success');

            return redirect()->route('admin.servers.index')
                ->with('success', "VLESS server '{$server->name}' added and live in the app immediately!");
        }

        if (empty($validated['country']) || empty($validated['country_code'])) {
            $geo = $this->detectCountryByIp($validated['ip_address']);
            $validated['country'] = $geo['country'];
            $validated['country_code'] = $geo['country_code'];
        }

        if (empty($validated['hostname'])) {
            $validated['hostname'] = strtolower(Str::slug($validated['name']));
        }

        $server = Server::create($validated);

        SystemLog::log('vps', "New server registered: '{$server->name}' ({$server->ip_address}) [{$validated['country']}]", 'info');

        // Automatically start installation
        $this->install($server);

        return redirect()->route('admin.servers.index')
            ->with('success', "সার্ভার '{$server->name}' ({$server->ip_address}) সফলভাবে যোগ করা হয়েছে এবং স্বয়ংক্রিয় ইনস্টলেশন শুরু হয়েছে!");
    }

    private function detectCountryByIp(string $ip): array
    {
        try {
            $ctx = stream_context_create(['http' => ['timeout' => 3]]);
            $json = @file_get_contents("http://ip-api.com/json/{$ip}?fields=country,countryCode", false, $ctx);
            if ($json) {
                $data = json_decode($json, true);
                if (!empty($data['country']) && !empty($data['countryCode'])) {
                    return [
                        'country' => $data['country'],
                        'country_code' => strtoupper($data['countryCode']),
                    ];
                }
            }
        } catch (\Throwable $e) {}

        return [
            'country' => 'Singapore',
            'country_code' => 'SG',
        ];
    }

    public function show(Server $server)
    {
        $server->load(['dnsRecords', 'installJobs.logs', 'metrics']);
        $recentLogs = ServerInstallLog::where('server_id', $server->id)->latest()->take(20)->get();

        return view('admin.servers.show', compact('server', 'recentLogs'));
    }

    public function edit(Server $server)
    {
        $domains = Domain::where('is_active', true)->get();
        $protocols = [
            'vless',
            'OPENVPN WS',
            'OPENVPN HTTP',
            'OPENVPN3 WS',
            'OPENVPN3 HTTP',
            'OPENCONNECT WS',
            'HYSTERIA',
            'XRAY WS',
            'XRAY XHTTP',
            'XRAY WSXHTTP',
            'XRAY GRPC',
        ];

        return view('admin.servers.edit', compact('server', 'domains', 'protocols'));
    }

    public function update(Request $request, Server $server)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:60',
            'host' => 'nullable|string|max:150',
            'port' => 'nullable|integer|min:1|max:65535',
            'uuid' => 'nullable|string|max:64',
            'ws_path' => 'nullable|string|max:120',
            'sni' => 'nullable|string|max:150',
            'security' => 'nullable|string|max:30',
            'is_active' => 'nullable|boolean',
            'ssh_port' => 'nullable|integer|min:1|max:65535',
            'ssh_username' => 'nullable|string|max:50',
            'ssh_password' => 'nullable|string',
            'ssh_auth_type' => 'nullable|in:password,key',
            'ssh_private_key' => 'nullable|string',
            'os' => 'nullable|string',
            'protocol' => 'required|string',
            'country' => 'required|string',
            'country_code' => 'required|string|max:5',
            'auto_dns' => 'nullable|boolean',
            'domain' => 'nullable|string',
            'hostname' => 'nullable|string|max:30',
        ]);

        $validated['server_name'] = $validated['name'];
        $validated['auto_dns'] = $request->boolean('auto_dns');
        $validated['is_active'] = $request->boolean('is_active', true);

        if (!empty($validated['host'])) {
            $host = trim($validated['host']);
            $validated['host'] = $host;
            $validated['host_ip'] = $host;
            $validated['ip_address'] = $host;
        }
        if (!empty($validated['ws_path'])) {
            $validated['ws_path'] = '/' . ltrim(trim($validated['ws_path']), '/');
        }
        if (empty($validated['uuid'])) {
            unset($validated['uuid']);
        }
        if (empty($validated['ssh_password'])) {
            unset($validated['ssh_password']);
        }
        if (strtolower($validated['protocol']) === 'vless') {
            $validated['status'] = $validated['is_active'] ? 'online' : 'offline';
        }

        $server->update($validated);

        return redirect()->route('admin.servers.show', $server)
            ->with('success', "Server '{$server->name}' updated successfully.");
    }

    public function destroy(Server $server)
    {
        $name = $server->name;
        $server->delete();

        SystemLog::log('vps', "Server '{$name}' deleted from administration panel.", 'warning');

        return redirect()->route('admin.servers.index')
            ->with('success', "Server '{$name}' removed successfully.");
    }

    public function bulkDestroy(Request $request)
    {
        if ($request->isMethod('get')) {
            return redirect()->route('admin.servers.index');
        }

        $ids = $request->input('server_ids', []);
        if (!is_array($ids) || empty($ids)) {
            return redirect()->route('admin.servers.index')
                ->with('error', 'কোনো সার্ভার সিলেক্ট করা হয়নি!');
        }

        $count = 0;
        foreach ($ids as $id) {
            $server = Server::find($id);
            if ($server) {
                $name = $server->name;
                $server->delete();
                SystemLog::log('vps', "Server '{$name}' bulk deleted from administration panel.", 'warning');
                $count++;
            }
        }

        return redirect()->route('admin.servers.index')
            ->with('success', "{$count} টি সার্ভার সফলভাবে রিমুভ করা হয়েছে!");
    }

    /**
     * Start Background Server Installation Job
     */
    public function install(Server $server)
    {
        $server->update(['status' => 'installing']);

        $job = ServerInstallJob::create([
            'server_id' => $server->id,
            'job_uuid' => (string) Str::uuid(),
            'configuration_profile' => $server->protocol,
            'status' => 'pending',
            'current_task' => 'Queueing deployment task...',
            'progress_percent' => 5,
        ]);

        // Execute installation via service
        $this->vpsService->executeInstallation($server, $job);

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'job_uuid' => $job->job_uuid,
                'message' => "Installation initiated for '{$server->name}'",
            ]);
        }

        return redirect()->route('admin.servers.show', $server)
            ->with('info', "Installation job initiated for '{$server->name}'.");
    }

    /**
     * AJAX endpoint to poll installation job progress and logs
     */
    public function jobStatus(string $jobUuid)
    {
        $job = ServerInstallJob::where('job_uuid', $jobUuid)->firstOrFail();
        $logs = $job->logs()->latest()->take(20)->get();

        return response()->json([
            'job_id' => $job->id,
            'job_uuid' => $job->job_uuid,
            'status' => $job->status,
            'current_task' => $job->current_task,
            'progress_percent' => $job->progress_percent,
            'error_details' => $job->error_details,
            'started_at' => $job->started_at?->format('H:i:s'),
            'completed_at' => $job->completed_at?->format('H:i:s'),
            'logs' => $logs->map(fn($l) => [
                'time' => $l->created_at->format('H:i:s'),
                'stage' => $l->stage,
                'message' => $l->message,
                'level' => $l->level,
            ]),
        ]);
    }

    public function testConnection(Server $server)
    {
        $result = $this->vpsService->testConnection($server);
        return response()->json($result);
    }

    public function restart(Server $server)
    {
        $this->vpsService->restartService($server);
        return back()->with('success', "Service restart command dispatched to '{$server->name}'.");
    }

    public function stop(Server $server)
    {
        $this->vpsService->stopService($server);
        return back()->with('warning', "Service stop command dispatched to '{$server->name}'.");
    }

    public function checkHealth(Server $server)
    {
        $metrics = $this->vpsService->pollServerMetrics($server);
        return response()->json([
            'success' => true,
            'message' => "Health check completed for '{$server->name}'",
            'metrics' => $metrics,
        ]);
    }

    public function logs()
    {
        $logs = ServerInstallLog::with(['server', 'job'])->latest()->paginate(25);
        $servers = Server::all();
        return view('admin.servers.logs', compact('logs', 'servers'));
    }

    public function syncFreeServers(\App\Services\FreePublicServerSyncService $syncService)
    {
        $result = $syncService->sync();
        return back()->with('success', "সফলভাবে {$result['total_synced']}টি ফ্রি পাবলিক ভিপিএন সার্ভার (বাংলাদেশ, জাপান, আমেরিকা, যুক্তরাজ্য ইত্যাদি) সিঙ্ক সম্পন্ন হয়েছে!");
    }
}
