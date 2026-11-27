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
        'ip_address',
        'ssh_port',
        'ssh_username',
        'ssh_password',
        'ssh_auth_type',
        'ssh_private_key',
        'os',
        'protocol',
        'country',
        'country_code',
        'auto_dns',
        'domain',
        'hostname',
        'status',
        'cpu_usage',
        'ram_usage',
        'disk_usage',
        'bandwidth_usage',
        'active_users',
        'last_checked_at',
    ];

    protected function casts(): array
    {
        return [
            'ssh_port' => 'integer',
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
