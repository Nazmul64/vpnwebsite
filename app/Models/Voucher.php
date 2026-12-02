<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'voucher_code',
        'duration_minutes',
        'add_seconds',
        'max_uses',
        'max_redemptions',
        'used_count',
        'current_redemptions',
        'expires_at',
        'is_active',
        'status',
        'note',
    ];

    protected $casts = [
        'duration_minutes' => 'integer',
        'add_seconds' => 'integer',
        'max_uses' => 'integer',
        'max_redemptions' => 'integer',
        'used_count' => 'integer',
        'current_redemptions' => 'integer',
        'is_active' => 'boolean',
        'expires_at' => 'datetime',
    ];

    public function logs()
    {
        return $this->hasMany(VoucherLog::class, 'voucher_id');
    }

    public function isValid(): bool
    {
        if ($this->status !== 'active' || !$this->is_active) {
            return false;
        }
        if ($this->expires_at && $this->expires_at->isPast()) {
            return false;
        }
        $max = $this->max_redemptions ?: $this->max_uses;
        $current = $this->current_redemptions ?: $this->used_count;
        if ($current >= $max) {
            return false;
        }
        return true;
    }

    public static function generateCode(string $prefix = 'MK'): string
    {
        return strtoupper($prefix . '-' . substr(md5(uniqid((string)mt_rand(), true)), 0, 4) . '-' . substr(md5(uniqid((string)mt_rand(), true)), 4, 4));
    }
}
