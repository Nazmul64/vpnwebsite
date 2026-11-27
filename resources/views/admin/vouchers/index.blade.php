@extends('layouts.admin')

@section('title', 'Voucher & Time Management')

@section('content')
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1">RedeemTime Vouchers</h3>
        <p class="text-secondary small mb-0">Generate and manage time vouchers for Flutter mobile client users.</p>
    </div>
    <div class="d-flex gap-2">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalBulkGenerate">
            <i class="fa-solid fa-plus me-1"></i> Generate Vouchers
        </button>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-secondary small fw-semibold">Active Vouchers</div>
                    <div class="fs-3 fw-bold text-success">{{ $totalActive }}</div>
                </div>
                <div class="stat-icon bg-success-subtle text-success">
                    <i class="fa-solid fa-ticket"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-secondary small fw-semibold">Redeemed / Used</div>
                    <div class="fs-3 fw-bold text-info">{{ $totalUsed }}</div>
                </div>
                <div class="stat-icon bg-info-subtle text-info">
                    <i class="fa-solid fa-check-double"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-secondary small fw-semibold">API Endpoint</div>
                    <div class="font-monospace small text-warning">POST /api/v1/voucher/redeem</div>
                </div>
                <div class="stat-icon bg-warning-subtle text-warning">
                    <i class="fa-solid fa-bolt"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card bg-body-tertiary border-secondary-subtle shadow-sm">
    <div class="card-header bg-transparent border-secondary-subtle py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold"><i class="fa-solid fa-list me-2"></i>Generated Vouchers</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark text-secondary small text-uppercase">
                <tr>
                    <th>Voucher Code</th>
                    <th>Duration</th>
                    <th>Usage</th>
                    <th>Status</th>
                    <th>Expires At</th>
                    <th>Note</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vouchers as $v)
                    <tr>
                        <td>
                            <span class="badge bg-dark-subtle text-white font-monospace fs-6 px-3 py-2 border border-secondary-subtle">
                                {{ $v->code }}
                            </span>
                        </td>
                        <td>
                            <strong class="text-info">{{ $v->duration_minutes >= 60 ? round($v->duration_minutes/60, 1) . ' Hours' : $v->duration_minutes . ' Mins' }}</strong>
                            <div class="text-secondary small">({{ $v->duration_minutes }} minutes)</div>
                        </td>
                        <td>
                            <span class="fw-semibold">{{ $v->used_count }}</span> / {{ $v->max_uses }}
                        </td>
                        <td>
                            @if($v->status === 'active')
                                <span class="badge bg-success-subtle text-success">Active</span>
                            @elseif($v->status === 'exhausted')
                                <span class="badge bg-secondary text-white">Exhausted</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger">{{ ucfirst($v->status) }}</span>
                            @endif
                        </td>
                        <td>{{ $v->expires_at ? $v->expires_at->format('Y-m-d H:i') : 'Never' }}</td>
                        <td class="text-secondary small">{{ $v->note ?? '-' }}</td>
                        <td class="text-end">
                            @if($v->status === 'active')
                                <form action="{{ route('admin.vouchers.revoke', $v) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-warning" title="Revoke"><i class="fa-solid fa-ban"></i></button>
                                </form>
                            @endif
                            <form action="{{ route('admin.vouchers.destroy', $v) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this voucher?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-secondary">No vouchers generated yet. Click "Generate Vouchers" to create some.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($vouchers->hasPages())
        <div class="card-footer border-secondary-subtle py-3">
            {{ $vouchers->links() }}
        </div>
    @endif
</div>

<!-- Modal Bulk Generate -->
<div class="modal fade" id="modalBulkGenerate" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.vouchers.generate') }}" method="POST" class="modal-content bg-body-tertiary">
            @csrf
            <div class="modal-header border-secondary-subtle">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-wand-magic-sparkles text-primary me-2"></i>Generate Bulk Vouchers</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Quantity to Generate</label>
                    <input type="number" name="count" class="form-control" value="10" min="1" max="500" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Duration (Minutes)</label>
                    <select name="duration_minutes" class="form-select">
                        <option value="120">2 Hours (120 min)</option>
                        <option value="360">6 Hours (360 min)</option>
                        <option value="720">12 Hours (720 min)</option>
                        <option value="1440">1 Day (1440 min)</option>
                        <option value="10080">7 Days (10,080 min)</option>
                        <option value="43200" selected>30 Days (43,200 min)</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Max Uses per Voucher</label>
                    <input type="number" name="max_uses" class="form-control" value="1" min="1" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Code Prefix</label>
                    <input type="text" name="prefix" class="form-control font-monospace" value="XJ" placeholder="XJ">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Voucher Validity (Days)</label>
                    <input type="number" name="expires_days" class="form-control" value="90" placeholder="e.g. 90 days">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Campaign Note / Description</label>
                    <input type="text" name="note" class="form-control" placeholder="e.g. Saudi Mobily Promotion 2026">
                </div>
            </div>
            <div class="modal-footer border-secondary-subtle">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-success fw-bold"><i class="fa-solid fa-bolt me-1"></i>Generate Now</button>
            </div>
        </form>
    </div>
</div>
@endsection
