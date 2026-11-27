<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CloudflareSetting extends Model
{
    use HasFactory;

    protected $table = 'cloudflare_settings';

    protected $fillable = [
        'api_token',
        'zone_id',
        'default_domain',
        'auto_sync',
    ];

    protected function casts(): array
    {
        return [
            'auto_sync' => 'boolean',
        ];
    }
}
