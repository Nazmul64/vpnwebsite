@extends('layouts.admin')

@section('title', 'Server Details: ' . $server->name)

@section('content')
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <h3 class="fw-bold mb-0">{{ $server->name }}</h3>
            @if($server->status === 'online')
                <span class="badge-status online"><i class="fa-solid fa-circle-check me-1"></i>Online</span>
            @elseif($server->status === 'installing')
                <span class="badge-status installing"><i class="fa-solid fa-spinner fa-spin me-1"></i>Installing</span>
            @elseif($server->status === 'error')
                <span class="badge-status error"><i class="fa-solid fa-circle-exclamation me-1"></i>Error</span>
            @else
                <span class="badge-status offline"><i class="fa-solid fa-circle-xmark me-1"></i>Offline</span>
            @endif
        </div>
        <p class="text-secondary small mb-0"><code>{{ $server->ip_address }}</code> — {{ $server->country }} ({{ $server->country_code }})</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <form action="{{ route('admin.servers.install', $server) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-sm btn-warning">
                <i class="fa-solid fa-bolt me-1"></i> Reinstall / Deploy
            </button>
        </form>
        <form action="{{ route('admin.servers.restart', $server) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-success">
                <i class="fa-solid fa-arrows-rotate me-1"></i> Restart Service
            </button>
        </form>
        <a href="{{ route('admin.servers.edit', $server) }}" class="btn btn-sm btn-outline-secondary">
            <i class="fa-solid fa-pen-to-square me-1"></i> Edit
        </a>
        <a href="{{ route('admin.servers.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="fa-solid fa-arrow-left me-1"></i> All Servers
        </a>
    </div>
</div>

<!-- Resource Metrics (Section 5.6) -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <span class="text-secondary small fw-semibold">CPU LOAD</span>
            <h4 class="fw-bold my-1 text-white">{{ round($server->cpu_usage, 1) }}%</h4>
            <div class="progress" style="height: 6px;">
                <div class="progress-bar bg-success" style="width: {{ $server->cpu_usage }}%"></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <span class="text-secondary small fw-semibold">MEMORY LOAD</span>
            <h4 class="fw-bold my-1 text-white">{{ round($server->ram_usage, 1) }}%</h4>
            <div class="progress" style="height: 6px;">
                <div class="progress-bar bg-info" style="width: {{ $server->ram_usage }}%"></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <span class="text-secondary small fw-semibold">DISK USAGE</span>
            <h4 class="fw-bold my-1 text-white">{{ round($server->disk_usage, 1) }}%</h4>
            <div class="progress" style="height: 6px;">
                <div class="progress-bar bg-warning" style="width: {{ $server->disk_usage }}%"></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <span class="text-secondary small fw-semibold">ACTIVE SESSIONS</span>
            <h4 class="fw-bold my-1 text-white">{{ $server->active_users }}</h4>
            <span class="text-secondary small">Traffic: {{ $server->formatted_bandwidth }}</span>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <!-- Server Specifications -->
    <div class="col-12 col-lg-6">
        <div class="card bg-body-tertiary border-secondary-subtle h-100 shadow-sm">
            <div class="card-header bg-transparent border-secondary-subtle py-3">
                <h6 class="mb-0 fw-bold"><i class="fa-solid fa-circle-info text-primary me-2"></i>Node Specifications</h6>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless text-white small mb-0">
                    <tr>
                        <td class="text-secondary w-50">Config Profile:</td>
                        <td><span class="badge bg-success-subtle text-success">{{ $server->protocol }}</span></td>
                    </tr>
                    <tr>
                        <td class="text-secondary">Operating System:</td>
                        <td>{{ $server->os }}</td>
                    </tr>
                    <tr>
                        <td class="text-secondary">Public IP Address:</td>
                        <td><code>{{ $server->ip_address }}</code></td>
                    </tr>
                    <tr>
                        <td class="text-secondary">SSH Port / User:</td>
                        <td>{{ $server->ssh_port }} / {{ $server->ssh_username }}</td>
                    </tr>
                    <tr>
                        <td class="text-secondary">SSH Authentication:</td>
                        <td>{{ ucfirst($server->ssh_auth_type) }}</td>
                    </tr>
                    <tr>
                        <td class="text-secondary">Hostname:</td>
                        <td>{{ $server->hostname ?: 'None' }}</td>
                    </tr>
                    <tr>
                        <td class="text-secondary">Managed Domain:</td>
                        <td>{{ $server->domain ?: 'None' }}</td>
                    </tr>
                    <tr>
                        <td class="text-secondary">Registered:</td>
                        <td>{{ $server->created_at->format('M d, Y H:i:s') }}</td>
                    </tr>
                    <tr>
                        <td class="text-secondary">Last Health Poll:</td>
                        <td>{{ $server->last_checked_at ? $server->last_checked_at->diffForHumans() : 'Never' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <!-- Linked DNS Records -->
    <div class="col-12 col-lg-6">
        <div class="card bg-body-tertiary border-secondary-subtle h-100 shadow-sm">
            <div class="card-header bg-transparent border-secondary-subtle d-flex justify-content-between align-items-center py-3">
                <h6 class="mb-0 fw-bold"><i class="fa-solid fa-cloud text-info me-2"></i>Linked DNS Records</h6>
                <a href="{{ route('admin.dns.index') }}" class="small text-decoration-none">DNS Manager</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-dark">
                            <tr>
                                <th>FQDN</th>
                                <th>Type</th>
                                <th>Proxied</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($server->dnsRecords as $dns)
                                <tr>
                                    <td><code>{{ $dns->fqdn }}</code></td>
                                    <td>{{ $dns->record_type }}</td>
                                    <td>
                                        @if($dns->proxied)
                                            <span class="badge bg-warning-subtle text-warning">Proxied</span>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary">DNS Only</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-success-subtle text-success">{{ $dns->status }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-secondary py-3">No DNS records linked to this server.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Installation History & Logs (Section 5.7) -->
<div class="card bg-body-tertiary border-secondary-subtle shadow-sm mb-4">
    <div class="card-header bg-transparent border-secondary-subtle py-3">
        <h6 class="mb-0 fw-bold"><i class="fa-solid fa-list-check text-warning me-2"></i>Deployment Logs & History</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-dark">
                    <tr>
                        <th>Time</th>
                        <th>Stage</th>
                        <th>Message</th>
                        <th>Level</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentLogs as $log)
                        <tr>
                            <td class="text-secondary" style="font-size: 0.72rem;">{{ $log->created_at->format('H:i:s') }}</td>
                            <td><span class="badge bg-secondary-subtle text-white">{{ $log->stage }}</span></td>
                            <td class="font-monospace">{{ $log->message }}</td>
                            <td>
                                @if($log->level === 'success')
                                    <span class="badge bg-success-subtle text-success">Success</span>
                                @elseif($log->level === 'error')
                                    <span class="badge bg-danger-subtle text-danger">Error</span>
                                @else
                                    <span class="badge bg-info-subtle text-info">Info</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-secondary py-3">No installation logs recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
