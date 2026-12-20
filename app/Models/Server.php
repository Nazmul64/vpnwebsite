<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Server extends Model
{
    use HasFactory;

    protected $table = 'servers';

    protected $fillable = [
        'name',
        'server_name',
        'ip_address',
        'host_ip',
        'ssh_port',
        'ws_port',
        'wss_port',
        'proxy_port',
        'udpgw_port',
        'ports_json',
        'ssh_username',
        'ssh_password',
        'ssh_auth_type',
        'ssh_private_key',
        'os',
        'protocol',
        'protocol_category',
        'mode_type',
        'badge_label',
        'sub_label',
        'host',
        'port',
        'uuid',
        'ws_path',
        'sni',
        'security',
        'country',
        'country_code',
        'flag_icon',
        'auto_dns',
        'domain',
        'hostname',
        'status',
        'ovpn_config_encrypted',
        'ovpn_cert_encrypted',
        'v2ray_config_json',
        'v2ray_config_encrypted',
        'slowdns_pubkey',
        'slowdns_nameserver',
        'slowdns_ns',
        'auth_username',
        'auth_password',
        'vpn_username',
        'vpn_password',
        'is_auto_select',
        'is_auto_eligible',
        'load_percentage',
        'sort_order',
        'is_active',
        'cpu_usage',
        'ram_usage',
        'disk_usage',
        'bandwidth_usage',
        'active_users',
        'last_checked_at',
    ];

    protected $hidden = [
        'uuid',
        'ssh_password',
        'ssh_private_key',
        'ip_address',
        'host_ip',
        'auth_password',
        'vpn_password',
    ];

    protected function casts(): array
    {
        return [
            'port' => 'integer',
            'ssh_port' => 'integer',
            'ws_port' => 'integer',
            'wss_port' => 'integer',
            'proxy_port' => 'integer',
            'udpgw_port' => 'integer',
            'ports_json' => 'array',
            'v2ray_config_json' => 'array',
            'is_auto_select' => 'boolean',
            'is_auto_eligible' => 'boolean',
            'is_active' => 'boolean',
            'load_percentage' => 'integer',
            'sort_order' => 'integer',
            'auto_dns' => 'boolean',
            'cpu_usage' => 'float',
            'ram_usage' => 'float',
            'disk_usage' => 'float',
            'bandwidth_usage' => 'integer',
            'active_users' => 'integer',
            'last_checked_at' => 'datetime',
        ];
    }

    public function installJobs()
    {
        return $this->hasMany(ServerInstallJob::class, 'server_id');
    }

    public function metrics()
    {
        return $this->hasMany(ServerMetric::class, 'server_id');
    }

    public function dnsRecords()
    {
        return $this->hasMany(DnsRecord::class, 'server_id');
    }

    public function latestInstallJob()
    {
        return $this->hasOne(ServerInstallJob::class, 'server_id')->latestOfMany();
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->server_name ?: $this->name;
    }

    public function getEffectiveHostAttribute(): string
    {
        return $this->host ?: ($this->host_ip ?: $this->ip_address);
    }

    /**
     * Dynamically construct a standard VLESS + WS + TLS URI for this server.
     */
    public function buildVlessUri(): string
    {
        $host = trim((string) ($this->host ?: $this->domain));
        $port = (int) ($this->port ?: 443);
        $security = trim((string) ($this->security ?: 'tls'));
        $sni = trim((string) ($this->sni ?: $host));
        $wsPath = trim((string) ($this->ws_path ?: '/mktunnel'));
        if (!str_starts_with($wsPath, '/')) {
            $wsPath = '/' . $wsPath;
        }
        $name = trim((string) ($this->server_name ?: $this->name));

        return sprintf(
            'vless://%s@%s:%d?encryption=none&security=%s&sni=%s&fp=chrome&type=ws&host=%s&path=%s#%s',
            rawurlencode(trim((string) $this->uuid)),
            $host,
            $port,
            rawurlencode($security),
            rawurlencode($sni),
            rawurlencode($host),
            rawurlencode($wsPath),
            rawurlencode($name)
        );
    }

    public function getFormattedBandwidthAttribute(): string
    {
        $bytes = $this->bandwidth_usage;
        if ($bytes >= 1073741824 * 1024) {
            return number_format($bytes / (1073741824 * 1024), 2) . ' TB';
        }
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        }
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }
        return number_format($bytes / 1024, 2) . ' KB';
    }
}
