<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApiLog extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $table = 'api_logs';

    protected $fillable = [
        'endpoint',
        'method',
        'ip_address',
        'user_agent',
        'status_code',
        'response_time_ms',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'status_code' => 'integer',
            'response_time_ms' => 'float',
            'created_at' => 'datetime',
        ];
    }
}
