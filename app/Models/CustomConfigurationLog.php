<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomConfigurationLog extends Model
{
    use HasFactory;

    protected $table = 'custom_configuration_logs';

    protected $fillable = [
        'user_id',
        'device_hwid',
        'configuration_id',
        'action',
        'status',
        'message',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    public function configuration(): BelongsTo
    {
        return $this->belongsTo(CustomVpnConfiguration::class, 'configuration_id');
    }

    public static function record(string $action, string $status, string $message, array $metadata = [], ?string $hwid = null, ?int $userId = null, ?int $configId = null): self
    {
        return self::create([
            'user_id' => $userId,
            'device_hwid' => $hwid,
            'configuration_id' => $configId,
            'action' => $action,
            'status' => $status,
            'message' => $message,
            'metadata' => $metadata,
        ]);
    }
}
