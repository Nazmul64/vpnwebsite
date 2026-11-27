@extends('layouts.admin')

@section('title', 'System Settings')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="fw-bold mb-1">Platform Settings</h3>
        <p class="text-secondary small mb-0">Section 8: Global configuration, security policies, and mobile app parameters.</p>
    </div>
</div>

<div class="row g-3">
    <!-- General & Security Settings Form -->
    <div class="col-12 col-xl-8">
        <div class="card bg-body-tertiary border-secondary-subtle shadow-sm mb-4">
            <div class="card-header bg-transparent border-secondary-subtle py-3">
                <h6 class="mb-0 fw-bold"><i class="fa-solid fa-sliders text-success me-2"></i>General & Security Policies</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.settings.update') }}" method="POST">
                    @csrf

                    <!-- 8.1 General Settings -->
                    <h6 class="fw-bold text-white mb-3">General Settings</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-secondary">System Platform Name</label>
                            <input type="text" name="system_name" class="form-control" value="{{ $settings['system_name'] ?? 'XJ VPN Network Administration' }}">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Default Timezone</label>
                            <select name="default_timezone" class="form-select">
                                <option value="Asia/Riyadh" selected>Asia/Riyadh (UTC+3)</option>
                                <option value="Asia/Dhaka">Asia/Dhaka (UTC+6)</option>
                                <option value="Europe/Berlin">Europe/Berlin (UTC+1)</option>
                                <option value="UTC">UTC</option>
                            </select>
                        </div>
                    </div>

                    <!-- 8.2 Security Settings -->
                    <h6 class="fw-bold text-white mb-3">Security & Session Parameters</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold text-secondary">Session Timeout (Minutes)</label>
                            <input type="number" name="session_timeout" class="form-control" value="{{ $settings['session_timeout'] ?? 120 }}">
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold text-secondary">Max Login Attempts</label>
                            <input type="number" name="login_attempt_limits" class="form-control" value="{{ $settings['login_attempt_limits'] ?? 5 }}">
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold text-secondary">API Rate Limit (Req/min)</label>
                            <input type="number" name="api_rate_limits" class="form-control" value="{{ $settings['api_rate_limits'] ?? 60 }}">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Save Platform Policies
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Admin Password Change Form (Section 8.2) -->
    <div class="col-12 col-xl-4">
        <div class="card bg-body-tertiary border-secondary-subtle shadow-sm mb-4">
            <div class="card-header bg-transparent border-secondary-subtle py-3">
                <h6 class="mb-0 fw-bold"><i class="fa-solid fa-lock text-warning me-2"></i>Change Admin Password</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.settings.password') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Current Password</label>
                        <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                        @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">New Password (Min 8 chars)</label>
                        <input type="password" name="new_password" class="form-control @error('new_password') is-invalid @enderror" required>
                        @error('new_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold text-secondary">Confirm New Password</label>
                        <input type="password" name="new_password_confirmation" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-warning w-100">
                        <i class="fa-solid fa-key me-1"></i> Update Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
