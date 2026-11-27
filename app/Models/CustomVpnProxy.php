<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomVpnProxy extends Model
{
    use HasFactory;

    protected $table = 'custom_vpn_proxies';

    protected $fillable = [
        'user_id',
        'device_hwid',
        'custom_configuration_id',
        'proxy_type',
        'proxy_host',
        'proxy_port',
        'username',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'proxy_port' => 'integer',
        'password' => 'encrypted',
    ];

    public function configuration(): BelongsTo
    {
        return $this->belongsTo(CustomVpnConfiguration::class, 'custom_configuration_id');
    }
}
