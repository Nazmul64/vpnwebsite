<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServerMetric extends Model
{
    use HasFactory;

    protected $table = 'server_metrics';

    protected $fillable = [
        'server_id',
        'cpu_percent',
        'ram_percent',
        'disk_percent',
        'bandwidth_bytes',
        'active_connections',
        'recorded_at',
    ];

    protected function casts(): array
    {
        return [
            'cpu_percent' => 'float',
            'ram_percent' => 'float',
            'disk_percent' => 'float',
            'bandwidth_bytes' => 'integer',
            'active_connections' => 'integer',
            'recorded_at' => 'datetime',
        ];
    }

    public function server()
    {
        return $this->belongsTo(Server::class, 'server_id');
    }
}
