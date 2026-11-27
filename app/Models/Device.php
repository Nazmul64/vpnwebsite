<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    use HasFactory;

    protected $fillable = [
        'hwid',
        'device_model',
        'os_version',
        'is_blocked',
        'is_vip',
        'expires_at',
        'last_ip',
    ];

    protected $casts = [
        'is_blocked' => 'boolean',
        'is_vip' => 'boolean',
        'expires_at' => 'datetime',
    ];

    public function session()
    {
        return $this->hasOne(DeviceSession::class, 'hwid', 'hwid');
    }
}
