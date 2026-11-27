<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomServer extends Model
{
    use HasFactory;

    protected $fillable = [
        'hwid',
        'name',
        'ip',
        'port',
        'protocol',
        'payload',
        'sni',
        'config_data',
    ];

    protected $casts = [
        'port' => 'integer',
    ];
}
