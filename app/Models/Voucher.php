<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'duration_minutes',
        'max_uses',
        'used_count',
        'expires_at',
        'status',
        'note',
    ];

    protected $casts = [
        'duration_minutes' => 'integer',
        'max_uses' => 'integer',
        'used_count' => 'integer',
        'expires_at' => 'datetime',
    ];

    public function isValid(): bool
    {
        if ($this->status !== 'active') {
            return false;
        }
        if ($this->expires_at && $this->expires_at->isPast()) {
            return false;
        }
        if ($this->used_count >= $this->max_uses) {
            return false;
        }
        return true;
    }

    public static function generateCode(string $prefix = 'XJ'): string
    {
        return strtoupper($prefix . '-' . substr(md5(uniqid((string)mt_rand(), true)), 0, 4) . '-' . substr(md5(uniqid((string)mt_rand(), true)), 4, 4));
    }
}
