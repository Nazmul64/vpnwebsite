<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VpnCredential extends Model
{
    use HasFactory;

    protected $table = 'vpn_credentials';

    protected $fillable = [
        'slot_name',
        'display_label',
        'username',
        'password',
        'is_active',
        'keep_old_active_until',
        'old_username',
        'old_password',
        'version',
        'usage_count',
        'last_rotated_at',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'version' => 'integer',
            'usage_count' => 'integer',
            'keep_old_active_until' => 'datetime',
            'last_rotated_at' => 'datetime',
        ];
    }

    public function history()
    {
        return $this->hasMany(CredentialHistory::class, 'credential_id')->latest();
    }

    public function isOldActive(): bool
    {
        return $this->keep_old_active_until && $this->keep_old_active_until->isFuture();
    }
}
