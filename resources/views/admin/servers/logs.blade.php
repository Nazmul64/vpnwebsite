@extends('layouts.admin')

@section('title', 'Server Installation Logs')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="fw-bold mb-1">Server Installation Logs</h3>
        <p class="text-secondary small mb-0">Section 5.7: Detailed chronological execution logs from background deployment jobs.</p>
    </div>
    <a href="{{ route('admin.servers.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="fa-solid fa-arrow-left me-1"></i> Back to Servers
    </a>
</div>

<div class="card bg-body-tertiary border-secondary-subtle shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-dark">
                    <tr>
                        <th>Date & Time</th>
                        <th>Server</th>
                        <th>Stage</th>
                        <th>Message</th>
                        <th>Result</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td class="text-secondary" style="font-size: 0.75rem;">
                                {{ $log->created_at->format('Y-m-d H:i:s') }}
                            </td>
                            <td>
                                @if($log->server)
                                    <a href="{{ route('admin.servers.show', $log->server) }}" class="fw-semibold text-white text-decoration-none">
                                        {{ $log->server->name }}
                                    </a>
                                    <div class="text-secondary" style="font-size: 0.7rem;"><code>{{ $log->server->ip_address }}</code></div>
                                @else
                                    <span class="text-secondary">Unknown Node</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-secondary-subtle text-white border border-secondary-subtle">{{ $log->stage }}</span>
                            </td>
                            <td class="font-monospace" style="font-size: 0.8rem;">
                                {{ $log->message }}
                            </td>
                            <td>
                                @if($log->level === 'success')
                                    <span class="badge bg-success-subtle text-success">Success</span>
                                @elseif($log->level === 'error')
                                    <span class="badge bg-danger-subtle text-danger">Failed</span>
                                @elseif($log->level === 'warning')
                                    <span class="badge bg-warning-subtle text-warning">Warning</span>
                                @else
                                    <span class="badge bg-info-subtle text-info">Info</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-secondary">
                                No installation logs recorded. Run a server deployment to generate log history.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($logs->hasPages())
        <div class="card-footer bg-transparent border-secondary-subtle">
            {{ $logs->links() }}
        </div>
    @endif
</div>
@endsection
