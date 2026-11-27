<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServerInstallJob extends Model
{
    use HasFactory;

    protected $table = 'server_install_jobs';

    protected $fillable = [
        'server_id',
        'job_uuid',
        'configuration_profile',
        'status',
        'current_task',
        'progress_percent',
        'error_details',
        'started_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'progress_percent' => 'integer',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function server()
    {
        return $this->belongsTo(Server::class, 'server_id');
    }

    public function logs()
    {
        return $this->hasMany(ServerInstallLog::class, 'job_id');
    }
}
