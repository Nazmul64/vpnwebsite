<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServerInstallLog extends Model
{
    use HasFactory;

    protected $table = 'server_install_logs';

    protected $fillable = [
        'job_id',
        'server_id',
        'stage',
        'message',
        'level',
    ];

    public function job()
    {
        return $this->belongsTo(ServerInstallJob::class, 'job_id');
    }

    public function server()
    {
        return $this->belongsTo(Server::class, 'server_id');
    }
}
