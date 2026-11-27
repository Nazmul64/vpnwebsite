<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DnsRecord extends Model
{
    use HasFactory;

    protected $table = 'dns_records';

    protected $fillable = [
        'server_id',
        'domain',
        'hostname',
        'fqdn',
        'ip_address',
        'record_type',
        'ttl',
        'proxied',
        'cloudflare_record_id',
        'status',
        'last_checked_at',
    ];

    protected function casts(): array
    {
        return [
            'proxied' => 'boolean',
            'ttl' => 'integer',
            'last_checked_at' => 'datetime',
        ];
    }

    public function server()
    {
        return $this->belongsTo(Server::class, 'server_id');
    }
}
