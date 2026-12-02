<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeviceUser extends Model
{
    use HasFactory;

    protected $table = 'device_users';

    protected $fillable = [
        'device_uuid',
        'device_id',
        'device_model',
        'remaining_seconds',
        'total_ads_watched',
        'last_active_at',
        'last_connected_at',
        'is_blocked',
        'is_banned',
    ];

    protected $casts = [
        'remaining_seconds' => 'integer',
        'total_ads_watched' => 'integer',
        'is_blocked' => 'boolean',
        'is_banned' => 'boolean',
        'last_active_at' => 'datetime',
        'last_connected_at' => 'datetime',
    ];
}
