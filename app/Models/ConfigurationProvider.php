<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ConfigurationProvider extends Model
{
    protected $table = 'configuration_providers';

    protected $fillable = [
        'provider_name',
        'provider_slug',
        'api_url',
        'authentication_type',
        'api_key',
        'sync_interval_minutes',
        'status',
        'cached_configs_count',
        'last_synced_at',
    ];

    protected $casts = [
        'last_synced_at' => 'datetime',
    ];

    public function configurations(): HasMany
    {
        return $this->hasMany(VpnConfiguration::class, 'provider_id');
    }

    public function syncLogs(): HasMany
    {
        return $this->hasMany(ApiSyncLog::class, 'provider_id');
    }
}
