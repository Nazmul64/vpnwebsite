<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppConfigVersion extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $table = 'app_config_versions';

    protected $fillable = [
        'version_number',
        'config_payload_json',
        'change_description',
        'updated_by',
        'is_active',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'version_number' => 'integer',
            'config_payload_json' => 'array',
            'is_active' => 'boolean',
            'created_at' => 'datetime',
        ];
    }
}
