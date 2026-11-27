<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tutorial extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'video_url',
        'thumbnail_url',
        'step_order',
        'is_active',
    ];

    protected $casts = [
        'step_order' => 'integer',
        'is_active' => 'boolean',
    ];
}
