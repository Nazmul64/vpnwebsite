<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeviceSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'hwid',
        'remaining_seconds',
        'last_synced_at',
    ];

    protected $casts = [
        'remaining_seconds' => 'integer',
        'last_synced_at' => 'datetime',
    ];

    public function addMinutes(int $minutes): int
    {
        $this->remaining_seconds += ($minutes * 60);
        $this->last_synced_at = now();
        $this->save();
        return $this->remaining_seconds;
    }
}
