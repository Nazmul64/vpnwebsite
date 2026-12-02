<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServerDnsMode extends Model
{
    use HasFactory;

    protected $table = 'server_dns_modes';

    protected $fillable = [
        'mode_name',
        'target_cname_or_ip',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
