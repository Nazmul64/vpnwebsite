<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrafficStatistic extends Model
{
    use HasFactory;

    protected $table = 'traffic_statistics';

    protected $fillable = [
        'server_id',
        'country_code',
        'upload_bytes',
        'download_bytes',
        'total_bytes',
        'active_sessions',
        'recorded_date',
    ];

    protected function casts(): array
    {
        return [
            'upload_bytes' => 'integer',
            'download_bytes' => 'integer',
            'total_bytes' => 'integer',
            'active_sessions' => 'integer',
            'recorded_date' => 'date',
        ];
    }

    public function server()
    {
        return $this->belongsTo(Server::class, 'server_id');
    }
}
