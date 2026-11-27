<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DnsRecord;
use App\Models\Domain;
use App\Models\Server;
use App\Models\CloudflareSetting;
use App\Services\CloudflareDnsService;

class DnsController extends Controller
{
    protected CloudflareDnsService $dnsService;

    public function __construct(CloudflareDnsService $dnsService)
    {
        $this->dnsService = $dnsService;
    }

    public function index(Request $request)
    {
        $records = DnsRecord::with('server')->latest()->paginate(15);
        $domains = Domain::all();
        $servers = Server::all();
        $settings = CloudflareSetting::first();

        return view('admin.dns.index', compact('records', 'domains', 'servers', 'settings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'hostname' => 'required|string|max:15|regex:/^[a-zA-Z0-9\-]+$/',
            'ip_address' => 'required|ip',
            'domain' => 'required|string',
            'proxied' => 'nullable|boolean',
            'server_id' => 'nullable|exists:servers,id',
        ]);

        $record = $this->dnsService->createOrUpdateRecord(
            $request->domain,
            $request->hostname,
            $request->ip_address,
            $request->boolean('proxied'),
            $request->server_id ? (int) $request->server_id : null
        );

        return redirect()->route('admin.dns.index')
            ->with('success', "DNS Record '{$record->fqdn}' created successfully.");
    }

    public function update(Request $request, DnsRecord $dnsRecord)
    {
        $request->validate([
            'ip_address' => 'required|ip',
            'proxied' => 'nullable|boolean',
        ]);

        $dnsRecord->update([
            'ip_address' => $request->ip_address,
            'proxied' => $request->boolean('proxied'),
            'last_checked_at' => now(),
        ]);

        return redirect()->route('admin.dns.index')
            ->with('success', "DNS Record '{$dnsRecord->fqdn}' updated.");
    }

    public function destroy(DnsRecord $dnsRecord)
    {
        $fqdn = $dnsRecord->fqdn;
        $this->dnsService->deleteRecord($dnsRecord);

        return redirect()->route('admin.dns.index')
            ->with('success', "DNS Record '{$fqdn}' removed.");
    }

    public function bulkDestroy(Request $request)
    {
        if ($request->isMethod('get')) {
            return redirect()->route('admin.dns.index');
        }

        $ids = $request->input('dns_ids', []);
        if (!is_array($ids) || empty($ids)) {
            return redirect()->route('admin.dns.index')
                ->with('error', 'কোনো DNS রেকর্ড সিলেক্ট করা হয়নি!');
        }

        $count = 0;
        foreach ($ids as $id) {
            $record = DnsRecord::find($id);
            if ($record) {
                $this->dnsService->deleteRecord($record);
                $count++;
            }
        }

        return redirect()->route('admin.dns.index')
            ->with('success', "{$count} টি DNS রেকর্ড সফলভাবে রিমুভ করা হয়েছে!");
    }

    public function checkPropagation(Request $request)
    {
        $fqdn = $request->query('fqdn');
        if (!$fqdn) {
            return response()->json(['error' => 'FQDN required'], 422);
        }

        $result = $this->dnsService->checkPropagation($fqdn);
        return response()->json($result);
    }

    public function checkPort(Request $request)
    {
        $host = $request->query('host');
        $port = (int) $request->query('port', 443);

        if (!$host) {
            return response()->json(['error' => 'Host required'], 422);
        }

        $result = $this->dnsService->checkPort($host, $port);
        return response()->json($result);
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'api_token' => 'required|string',
            'zone_id' => 'required|string',
            'default_domain' => 'nullable|string',
            'auto_sync' => 'nullable|boolean',
        ]);

        $validated['auto_sync'] = $request->boolean('auto_sync');

        $settings = CloudflareSetting::first() ?? new CloudflareSetting();
        $settings->fill($validated);
        $settings->save();

        if ($request->filled('default_domain')) {
            Domain::firstOrCreate(
                ['domain_name' => $request->default_domain],
                ['zone_id' => $request->zone_id, 'is_active' => true]
            );
        }

        return redirect()->route('admin.dns.index')
            ->with('success', 'Cloudflare API credentials updated successfully.');
    }
}
