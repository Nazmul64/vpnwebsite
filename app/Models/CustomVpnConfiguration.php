<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CustomVpnConfiguration extends Model
{
    use HasFactory;

    protected $table = 'custom_vpn_configurations';

    protected $fillable = [
        'user_id',
        'device_hwid',
        'vpn_server_id',
        'name',
        'protocol',
        'payload_mode',
        'payload',
        'server_dns_mode',
        'url_host',
        'request_method',
        'injection_method',
        'rotate_enabled',
        'front_query_enabled',
        'back_query_enabled',
        'online_host_enabled',
        'forward_host_enabled',
        'reverse_proxy_enabled',
        'keep_alive_enabled',
        'user_agent_enabled',
        'user_agent_value',
        'referer_enabled',
        'referer_value',
        'raw_enabled',
        'dual_connect_enabled',
        'is_active',
    ];

    protected $casts = [
        'rotate_enabled' => 'boolean',
        'front_query_enabled' => 'boolean',
        'back_query_enabled' => 'boolean',
        'online_host_enabled' => 'boolean',
        'forward_host_enabled' => 'boolean',
        'reverse_proxy_enabled' => 'boolean',
        'keep_alive_enabled' => 'boolean',
        'user_agent_enabled' => 'boolean',
        'referer_enabled' => 'boolean',
        'raw_enabled' => 'boolean',
        'dual_connect_enabled' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function server(): BelongsTo
    {
        return $this->belongsTo(Server::class, 'vpn_server_id');
    }

    public function proxy(): HasOne
    {
        return $this->hasOne(CustomVpnProxy::class, 'custom_configuration_id');
    }
}
