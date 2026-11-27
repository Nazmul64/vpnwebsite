@extends('layouts.admin')

@section('title', 'System Logs & Monitoring')

@section('content')
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1">Logs & Monitoring Center</h3>
        <p class="text-secondary small mb-0">Section 9: Centralized audit logs for admin logins, deployment jobs, API requests, and system events.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <form action="{{ route('admin.logs.clear') }}" method="POST" onsubmit="return confirm('Clear these logs?')">
            @csrf
            <input type="hidden" name="type" value="{{ $tab }}">
            <button type="submit" class="btn btn-sm btn-outline-danger">
                <i class="fa-solid fa-trash me-1"></i> Clear {{ ucfirst($tab) }} Logs
            </button>
        </form>
    </div>
</div>

<!-- Tabs for Log Categories -->
<ul class="nav nav-pills mb-3" id="logTabs">
    <li class="nav-item">
        <a class="nav-link {{ $tab === 'system' ? 'active' : '' }}" href="{{ route('admin.logs.index', ['tab' => 'system']) }}">
            <i class="fa-solid fa-server me-1"></i> System Logs
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $tab === 'login' ? 'active' : '' }}" href="{{ route('admin.logs.index', ['tab' => 'login']) }}">
            <i class="fa-solid fa-user-lock me-1"></i> Admin Login Logs
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $tab === 'install' ? 'active' : '' }}" href="{{ route('admin.logs.index', ['tab' => 'install']) }}">
            <i class="fa-solid fa-wrench me-1"></i> Installation Logs
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $tab === 'api' ? 'active' : '' }}" href="{{ route('admin.logs.index', ['tab' => 'api']) }}">
            <i class="fa-solid fa-network-wired me-1"></i> API Request Logs
        </a>
    </li>
</ul>

<div class="card bg-body-tertiary border-secondary-subtle shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            @if($tab === 'system')
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-dark">
                        <tr>
                            <th>Time</th>
                            <th>Category</th>
                            <th>Level</th>
                            <th>Message</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($systemLogs as $log)
                            <tr>
                                <td class="text-secondary" style="font-size: 0.75rem;">{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                                <td><span class="badge bg-secondary-subtle text-white text-uppercase">{{ $log->category }}</span></td>
                                <td>
                                    @if($log->level === 'success')
                                        <span class="badge bg-success-subtle text-success">Success</span>
                                    @elseif($log->level === 'error')
                                        <span class="badge bg-danger-subtle text-danger">Error</span>
                                    @elseif($log->level === 'warning')
                                        <span class="badge bg-warning-subtle text-warning">Warning</span>
                                    @else
                                        <span class="badge bg-info-subtle text-info">Info</span>
                                    @endif
                                </td>
                                <td class="text-white">{{ $log->message }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center py-4 text-secondary">No system logs recorded.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                @if($systemLogs->hasPages())
                    <div class="card-footer bg-transparent border-secondary-subtle">{{ $systemLogs->links() }}</div>
                @endif

            @elseif($tab === 'login')
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-dark">
                        <tr>
                            <th>Time</th>
                            <th>Username</th>
                            <th>IP Address</th>
                            <th>Browser</th>
                            <th>Operating System</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($loginLogs as $login)
                            <tr>
                                <td class="text-secondary" style="font-size: 0.75rem;">{{ $login->login_at->format('Y-m-d H:i:s') }}</td>
                                <td class="fw-bold text-white">{{ $login->username }}</td>
                                <td><code>{{ $login->ip_address }}</code></td>
                                <td>{{ $login->browser }}</td>
                                <td>{{ $login->os }}</td>
                                <td>
                                    @if($login->status === 'success')
                                        <span class="badge bg-success-subtle text-success">Success</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger">Failed</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center py-4 text-secondary">No login logs recorded.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                @if($loginLogs->hasPages())
                    <div class="card-footer bg-transparent border-secondary-subtle">{{ $loginLogs->links() }}</div>
                @endif

            @elseif($tab === 'install')
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-dark">
                        <tr>
                            <th>Time</th>
                            <th>Server</th>
                            <th>Stage</th>
                            <th>Message</th>
                            <th>Level</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($installLogs as $ilog)
                            <tr>
                                <td class="text-secondary" style="font-size: 0.75rem;">{{ $ilog->created_at->format('Y-m-d H:i:s') }}</td>
                                <td>{{ $ilog->server?->name ?? 'Server' }}</td>
                                <td><span class="badge bg-secondary-subtle text-white">{{ $ilog->stage }}</span></td>
                                <td class="font-monospace text-white">{{ $ilog->message }}</td>
                                <td><span class="badge bg-info-subtle text-info">{{ $ilog->level }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center py-4 text-secondary">No installation logs recorded.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                @if($installLogs->hasPages())
                    <div class="card-footer bg-transparent border-secondary-subtle">{{ $installLogs->links() }}</div>
                @endif

            @elseif($tab === 'api')
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-dark">
                        <tr>
                            <th>Time</th>
                            <th>Endpoint</th>
                            <th>Method</th>
                            <th>IP</th>
                            <th>Status</th>
                            <th>Duration</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($apiLogs as $api)
                            <tr>
                                <td class="text-secondary" style="font-size: 0.75rem;">{{ $api->created_at->format('Y-m-d H:i:s') }}</td>
                                <td><code>/{{ $api->endpoint }}</code></td>
                                <td><span class="badge bg-primary-subtle text-primary">{{ $api->method }}</span></td>
                                <td><code>{{ $api->ip_address }}</code></td>
                                <td>
                                    @if($api->status_code < 400)
                                        <span class="badge bg-success-subtle text-success">{{ $api->status_code }}</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger">{{ $api->status_code }}</span>
                                    @endif
                                </td>
                                <td>{{ $api->response_time_ms }} ms</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center py-4 text-secondary">No API request logs recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                @if($apiLogs->hasPages())
                    <div class="card-footer bg-transparent border-secondary-subtle">{{ $apiLogs->links() }}</div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
