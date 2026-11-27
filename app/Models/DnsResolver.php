<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DnsResolver extends Model
{
    use HasFactory;

    protected $fillable = [
        'operator_name',
        'country_code',
        'resolver_ip',
        'is_working',
        'latency_ms',
    ];

    protected $casts = [
        'is_working' => 'boolean',
        'latency_ms' => 'integer',
    ];
}
