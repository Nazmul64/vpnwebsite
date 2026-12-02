<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApiSyncLog extends Model
{
    protected $table = 'api_sync_logs';

    protected $fillable = [
        'provider_id',
        'sync_type',
        'status',
        'response_summary',
        'synced_at',
    ];

    protected $casts = [
        'synced_at' => 'datetime',
    ];

    public function provider(): BelongsTo
    {
        return $this->belongsTo(ConfigurationProvider::class, 'provider_id');
    }
}
