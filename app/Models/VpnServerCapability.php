<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VpnServerCapability extends Model
{
    use HasFactory;

    protected $table = 'vpn_server_capabilities';

    protected $fillable = [
        'vpn_server_id',
        'protocol',
        'transport',
        'dns_modes',
        'supported_ports',
        'supports_payload',
        'supports_websocket',
        'supports_ssl',
        'supports_proxy',
        'supports_split',
        'supports_dual_connect',
        'is_active',
    ];

    protected $casts = [
        'dns_modes' => 'array',
        'supported_ports' => 'array',
        'supports_payload' => 'boolean',
        'supports_websocket' => 'boolean',
        'supports_ssl' => 'boolean',
        'supports_proxy' => 'boolean',
        'supports_split' => 'boolean',
        'supports_dual_connect' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function server(): BelongsTo
    {
        return $this->belongsTo(Server::class, 'vpn_server_id');
    }
}
