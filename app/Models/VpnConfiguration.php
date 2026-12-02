<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VpnConfiguration extends Model
{
    protected $table = 'vpn_configurations';

    protected $fillable = [
        'provider_id',
        'configuration_name',
        'subtitle',
        'country_code',
        'operator_name',
        'mcc',
        'mnc',
        'protocol',
        'configuration_reference',
        'payload_data',
        'sni_host',
        'proxy_host',
        'proxy_port',
        'is_local',
        'status',
        'sort_order',
        'expires_at',
        'last_verified_at',
    ];

    protected $casts = [
        'is_local' => 'boolean',
        'expires_at' => 'datetime',
        'last_verified_at' => 'datetime',
    ];

    public function provider(): BelongsTo
    {
        return $this->belongsTo(ConfigurationProvider::class, 'provider_id');
    }
}
