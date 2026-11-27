<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomPayloadTemplate extends Model
{
    use HasFactory;

    protected $table = 'custom_payload_templates';

    protected $fillable = [
        'name',
        'protocol',
        'payload_mode',
        'request_method',
        'injection_method',
        'template',
        'supported_options',
        'compatibility_rules',
        'is_active',
    ];

    protected $casts = [
        'supported_options' => 'array',
        'compatibility_rules' => 'array',
        'is_active' => 'boolean',
    ];
}
