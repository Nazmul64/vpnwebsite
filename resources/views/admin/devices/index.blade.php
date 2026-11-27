@extends('layouts.admin')

@section('title', 'Registered Devices & HWID')

@section('content')
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1">Registered Devices & HWID</h3>
        <p class="text-secondary small mb-0">Monitor mobile client hardware identifiers, block malicious abusers, or assign VIP status.</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-secondary small fw-semibold">Total Devices</div>
                    <div class="fs-3 fw-bold text-white">{{ $devices->total() }}</div>
                </div>
                <div class="stat-icon bg-primary-subtle text-primary">
                    <i class="fa-solid fa-mobile-screen"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-secondary small fw-semibold">VIP Devices</div>
                    <div class="fs-3 fw-bold text-warning">{{ $totalVip }}</div>
                </div>
                <div class="stat-icon bg-warning-subtle text-warning">
                    <i class="fa-solid fa-crown"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-secondary small fw-semibold">Blocked Devices</div>
                    <div class="fs-3 fw-bold text-danger">{{ $totalBlocked }}</div>
                </div>
                <div class="stat-icon bg-danger-subtle text-danger">
                    <i class="fa-solid fa-ban"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card bg-body-tertiary border-secondary-subtle shadow-sm">
    <div class="card-header bg-transparent border-secondary-subtle py-3">
        <h6 class="mb-0 fw-bold"><i class="fa-solid fa-fingerprint me-2"></i>Device Registry & Session Status</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark text-secondary small text-uppercase">
                <tr>
                    <th>Hardware ID (HWID)</th>
                    <th>Model & OS</th>
                    <th>Last Known IP</th>
                    <th>Remaining Time</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($devices as $d)
                    <tr>
                        <td>
                            <span class="font-monospace fw-bold text-info">{{ $d->hwid }}</span>
                            @if($d->is_vip)
                                <span class="badge bg-warning text-dark ms-2"><i class="fa-solid fa-crown me-1"></i>VIP</span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $d->device_model ?: 'Android Device' }}</div>
                            <div class="text-secondary small">{{ $d->os_version ?: 'Android OS' }}</div>
                        </td>
                        <td>
                            <code>{{ $d->last_ip ?: '-' }}</code>
                        </td>
                        <td>
                            @php
                                $secs = $d->session?->remaining_seconds ?? 0;
                                $hrs = round($secs / 3600, 1);
                            @endphp
                            <span class="fw-bold text-success">{{ $hrs }} Hours</span>
                            <div class="text-secondary small">({{ number_format($secs) }} sec)</div>
                        </td>
                        <td>
                            @if($d->is_blocked)
                                <span class="badge bg-danger">BLOCKED</span>
                            @else
                                <span class="badge bg-success">ACTIVE</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <form action="{{ route('admin.devices.toggle-vip', $d) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-sm {{ $d->is_vip ? 'btn-warning' : 'btn-outline-warning' }}" title="Toggle VIP">
                                    <i class="fa-solid fa-crown"></i>
                                </button>
                            </form>
                            <form action="{{ route('admin.devices.toggle-block', $d) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-sm {{ $d->is_blocked ? 'btn-danger' : 'btn-outline-danger' }}" title="Toggle Block">
                                    <i class="fa-solid fa-ban"></i>
                                </button>
                            </form>
                            <form action="{{ route('admin.devices.add-time', $d) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="hours" value="24">
                                <button class="btn btn-sm btn-outline-success" title="+24 Hours Time Bonus">
                                    <i class="fa-solid fa-plus"></i> 24h
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-secondary">No devices registered yet. Devices register upon opening the Flutter app.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($devices->hasPages())
        <div class="card-footer border-secondary-subtle py-3">
            {{ $devices->links() }}
        </div>
    @endif
</div>
@endsection
