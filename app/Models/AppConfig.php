<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppConfig extends Model
{
    use HasFactory;

    protected $table = 'app_configs';

    protected $fillable = [
        'app_name',
        'app_version',
        'min_version',
        'latest_version',
        'download_link',
        'force_update',
        'maintenance_mode',
        'announcement',
        'privacy_policy',
        'terms_conditions',
        'theme_color',
        'theme_dark_mode',
        'developer_name',
        'developer_facebook',
        'admin_whatsapp',
        'admin_telegram',
        'admin_email',
        'features_json',
        'ads_json',
        'is_active',
        'version_number',
    ];

    protected function casts(): array
    {
        return [
            'force_update' => 'boolean',
            'maintenance_mode' => 'boolean',
            'is_active' => 'boolean',
            'version_number' => 'integer',
            'features_json' => 'array',
            'ads_json' => 'array',
        ];
    }
}
