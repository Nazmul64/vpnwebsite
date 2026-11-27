<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemLog extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $table = 'system_logs';

    protected $fillable = [
        'category',
        'level',
        'message',
        'context_json',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'context_json' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public static function log(string $category, string $message, string $level = 'info', array $context = []): void
    {
        try {
            static::create([
                'category' => $category,
                'level' => $level,
                'message' => $message,
                'context_json' => $context,
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {
            // Fail safe
        }
    }
}
