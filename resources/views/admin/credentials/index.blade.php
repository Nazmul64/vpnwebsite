@extends('layouts.admin')

@section('title', 'Free Access Account Management')

@section('content')
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1">Free Access Shared Accounts</h3>
        <p class="text-secondary small mb-0">Section 4.4: Centralized shared credentials with graceful transition and dual-login retention.</p>
    </div>
</div>

<!-- Account Cards (Default, Backup 1, Backup 2) -->
<div class="row g-3 mb-4">
    @foreach($credentials as $cred)
        <div class="col-12 col-md-4">
            <div class="card bg-body-tertiary border-secondary-subtle h-100 shadow-sm">
                <div class="card-header bg-transparent border-secondary-subtle d-flex justify-content-between align-items-center py-3">
                    <span class="badge bg-primary-subtle text-primary text-uppercase fw-bold">{{ $cred->slot_name }}</span>
                    @if($cred->is_active)
                        <span class="badge bg-success-subtle text-success"><i class="fa-solid fa-check me-1"></i> Active</span>
                    @else
                        <span class="badge bg-secondary-subtle text-secondary">Inactive</span>
                    @endif
                </div>
                <div class="card-body">
                    <h5 class="fw-bold text-white mb-2">{{ $cred->display_label }}</h5>

                    <div class="p-3 border rounded-3 bg-dark-subtle mb-3">
                        <div class="small text-secondary mb-1">Current Active Login:</div>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="text-secondary small">User:</span>
                            <span class="text-white font-monospace fw-bold">{{ $cred->username }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-secondary small">Password:</span>
                            <span class="text-white font-monospace fw-bold">{{ $cred->password }}</span>
                        </div>
                    </div>

                    <!-- 1-Hour Grace Period Status -->
                    @if($cred->isOldActive())
                        <div class="alert alert-warning py-2 px-3 small mb-3">
                            <div class="fw-bold"><i class="fa-solid fa-clock-rotate-left me-1"></i> Keep Old Login Active (1 Hour)</div>
                            <div class="text-white-50 mt-1">
                                Old credentials remain valid until: <strong>{{ $cred->keep_old_active_until->format('H:i:s') }}</strong>
                            </div>
                            <div class="font-monospace text-white small mt-1">
                                Old: {{ $cred->old_username }} / {{ $cred->old_password }}
                            </div>
                        </div>
                    @else
                        <div class="text-secondary small mb-3">
                            <i class="fa-solid fa-circle-check text-success me-1"></i> Credential Version: <strong>v{{ $cred->version }}</strong>
                        </div>
                    @endif

                    <div class="small text-secondary mb-3">
                        Total Sessions Handled: <strong>{{ number_format($cred->usage_count) }}</strong><br>
                        Last Rotated: <strong>{{ $cred->last_rotated_at ? $cred->last_rotated_at->diffForHumans() : 'Never' }}</strong>
                    </div>

                    <div class="d-flex gap-2">
                        <button class="btn btn-sm btn-warning w-100" data-bs-toggle="modal" data-bs-target="#rotateModal{{ $cred->id }}">
                            <i class="fa-solid fa-arrows-rotate me-1"></i> Rotate Account
                        </button>
                        <form action="{{ route('admin.credentials.toggle', $cred) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm {{ $cred->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}" title="Toggle Status">
                                <i class="fa-solid fa-power-off"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rotate Modal for this Credential -->
        <div class="modal fade" id="rotateModal{{ $cred->id }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content bg-body-tertiary border-secondary-subtle">
                    <div class="modal-header border-secondary-subtle">
                        <h5 class="modal-title fw-bold">Rotate: {{ $cred->display_label }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('admin.credentials.rotate', $cred) }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-secondary">New Username <span class="text-danger">*</span></label>
                                <input type="text" name="username" class="form-control" value="{{ $cred->username }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-secondary">New Password <span class="text-danger">*</span></label>
                                <input type="text" name="password" class="form-control" placeholder="Enter new strong password" required>
                            </div>

                            <!-- "Keep old login active for 1 hour" checkbox from SRS Section 4.4 -->
                            <div class="p-3 border rounded-3 bg-dark-subtle mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="keep_old_active" id="keepOldCheck{{ $cred->id }}" value="1" checked>
                                    <label class="form-check-label fw-semibold text-white small" for="keepOldCheck{{ $cred->id }}">
                                        ☑ Keep old login active for 1 hour
                                    </label>
                                    <small class="text-secondary d-block mt-1">
                                        Allows active mobile sessions a configurable grace period (60 minutes) to update without sudden disconnection.
                                    </small>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer border-secondary-subtle">
                            <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-sm btn-warning">Apply Credential Rotation</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>

<!-- Credential Rotation Audit Trail (Section 4.4) -->
<div class="card bg-body-tertiary border-secondary-subtle shadow-sm">
    <div class="card-header bg-transparent border-secondary-subtle py-3">
        <h6 class="mb-0 fw-bold"><i class="fa-solid fa-clock-rotate-left text-primary me-2"></i>Credential Rotation Audit Trail</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-dark">
                    <tr>
                        <th>Date & Time</th>
                        <th>Slot</th>
                        <th>Previous Credentials</th>
                        <th>New Credentials</th>
                        <th>Dual-Auth Grace</th>
                        <th>Admin</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($history as $item)
                        <tr>
                            <td class="text-secondary" style="font-size: 0.75rem;">
                                {{ $item->created_at->format('Y-m-d H:i:s') }}
                            </td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary">{{ $item->credential?->display_label ?? 'Unknown' }}</span>
                            </td>
                            <td class="font-monospace text-secondary">
                                {{ $item->old_username }} / {{ $item->old_password }}
                            </td>
                            <td class="font-monospace text-white fw-bold">
                                {{ $item->new_username }} / {{ $item->new_password }}
                            </td>
                            <td>
                                @if($item->keep_old_active_duration_minutes > 0)
                                    <span class="badge bg-warning-subtle text-warning">{{ $item->keep_old_active_duration_minutes }} Minutes</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary">Instant</span>
                                @endif
                            </td>
                            <td class="text-secondary">
                                {{ $item->rotated_by ?? 'admin' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-secondary">
                                No credential rotation history recorded.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
