<?php

namespace App\Services;

use App\Models\CloudflareSetting;
use App\Models\DnsRecord;
use App\Models\Domain;
use App\Models\SystemLog;
use Illuminate\Support\Facades\Http;

class CloudflareDnsService
{
    protected ?string $apiToken;
    protected ?string $zoneId;

    public function __construct()
    {
        $settings = CloudflareSetting::first();
        $this->apiToken = $settings?->api_token;
        $this->zoneId = $settings?->zone_id;
    }

    /**
     * Create or update an A record
     */
    public function createOrUpdateRecord(string $domain, string $hostname, string $ipAddress, bool $proxied = false, ?int $serverId = null): DnsRecord
    {
        $fqdn = strtolower(trim($hostname) . '.' . trim($domain));

        $record = DnsRecord::updateOrCreate(
            ['domain' => $domain, 'hostname' => $hostname],
            [
                'server_id' => $serverId,
                'fqdn' => $fqdn,
                'ip_address' => $ipAddress,
                'record_type' => 'A',
                'ttl' => 1,
                'proxied' => $proxied,
                'status' => 'operational',
                'last_checked_at' => now(),
            ]
        );

        // If Cloudflare token and zone are configured, push to Cloudflare
        if ($this->apiToken && $this->zoneId) {
            try {
                $cfResponse = $this->syncToCloudflare($fqdn, $ipAddress, $proxied);
                if ($cfResponse && isset($cfResponse['result']['id'])) {
                    $record->update([
                        'cloudflare_record_id' => $cfResponse['result']['id'],
                        'status' => 'operational',
                    ]);
                }
            } catch (\Throwable $e) {
                $record->update(['status' => 'error']);
                SystemLog::log('dns', "Failed to sync DNS record {$fqdn} to Cloudflare: " . $e->getMessage(), 'error');
            }
        }

        SystemLog::log('dns', "DNS record created: {$fqdn} -> {$ipAddress} (Proxied: " . ($proxied ? 'Yes' : 'No') . ")", 'info');

        return $record;
    }

    /**
     * Delete DNS record
     */
    public function deleteRecord(DnsRecord $record): bool
    {
        if ($this->apiToken && $this->zoneId && $record->cloudflare_record_id) {
            try {
                Http::withToken($this->apiToken)
                    ->delete("https://api.cloudflare.com/client/v4/zones/{$this->zoneId}/dns_records/{$record->cloudflare_record_id}");
            } catch (\Throwable $e) {
                // Ignore remote delete error
            }
        }

        SystemLog::log('dns', "DNS record deleted: {$record->fqdn}", 'warning');
        return $record->delete();
    }

    /**
     * Check DNS resolution / propagation
     */
    public function checkPropagation(string $fqdn): array
    {
        $resolvedIps = [];
        $status = 'not_resolved';

        try {
            $records = @dns_get_record($fqdn, DNS_A);
            if (!empty($records)) {
                foreach ($records as $r) {
                    if (isset($r['ip'])) {
                        $resolvedIps[] = $r['ip'];
                    }
                }
                $status = 'operational';
            }
        } catch (\Throwable $e) {
            $status = 'error';
        }

        if (empty($resolvedIps)) {
            // Fallback gethostbynamel
            $ips = @gethostbynamel($fqdn);
            if ($ips) {
                $resolvedIps = $ips;
                $status = 'operational';
            }
        }

        return [
            'fqdn' => $fqdn,
            'resolved' => !empty($resolvedIps),
            'ips' => $resolvedIps,
            'status' => $status,
            'checked_at' => now()->toDateTimeString(),
        ];
    }

    /**
     * Check port availability
     */
    public function checkPort(string $host, int $port, int $timeout = 3): array
    {
        $fp = @fsockopen($host, $port, $errno, $errstr, $timeout);
        $isOpen = is_resource($fp);
        if ($isOpen) {
            fclose($fp);
        }

        return [
            'host' => $host,
            'port' => $port,
            'open' => $isOpen,
            'error' => $isOpen ? null : ($errstr ?: 'Connection timed out'),
        ];
    }

    /**
     * Sync single A record to Cloudflare REST API
     */
    private function syncToCloudflare(string $fqdn, string $ip, bool $proxied): ?array
    {
        $response = Http::withToken($this->apiToken)
            ->post("https://api.cloudflare.com/client/v4/zones/{$this->zoneId}/dns_records", [
                'type' => 'A',
                'name' => $fqdn,
                'content' => $ip,
                'ttl' => 1,
                'proxied' => $proxied,
            ]);

        return $response->json();
    }
}
