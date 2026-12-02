<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PresetConfig extends Model
{
    use HasFactory;

    protected $table = 'preset_configs';

    protected $fillable = [
        'title',
        'subtitle',
        'icon',
        'icon_url',
        'required_mode',
        'target_protocol',
        'protocol_method',
        'connection_mode',
        'operator_name',
        'country_code',
        'is_local',
        'payload_encrypted',
        'sni_host_encrypted',
        'proxy_host',
        'proxy_ip',
        'proxy_port',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'proxy_port' => 'integer',
        'sort_order' => 'integer',
    ];
}
