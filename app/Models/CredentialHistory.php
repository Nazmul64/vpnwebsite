<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CredentialHistory extends Model
{
    use HasFactory;

    protected $table = 'credential_history';

    protected $fillable = [
        'credential_id',
        'old_username',
        'old_password',
        'new_username',
        'new_password',
        'rotated_by',
        'keep_old_active_duration_minutes',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'keep_old_active_duration_minutes' => 'integer',
            'expires_at' => 'datetime',
        ];
    }

    public function credential()
    {
        return $this->belongsTo(VpnCredential::class, 'credential_id');
    }
}
