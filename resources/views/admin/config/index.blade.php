@extends('layouts.admin')

@section('title', 'Remote JSON Configuration')

@section('content')
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1">Remote JSON Configuration</h3>
        <p class="text-secondary small mb-0">Route: <code>/panel-json</code> — Dynamic mobile settings, versioning, feature flags, and instant rollback.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.config.download') }}" class="btn btn-sm btn-outline-info">
            <i class="fa-solid fa-download me-1"></i> Download JSON
        </a>
        <a href="/api/v1/mobile/config" target="_blank" class="btn btn-sm btn-outline-success">
            <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> Open Live API
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <!-- Form to Edit Remote Configuration -->
    <div class="col-12 col-xl-7">
        <div class="card bg-body-tertiary border-secondary-subtle h-100 shadow-sm">
            <div class="card-header bg-transparent border-secondary-subtle py-3 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-sliders text-success"></i>
                    <h6 class="mb-0 fw-bold">Active Mobile Configuration (v{{ $config->version_number }})</h6>
                </div>
                <span class="badge bg-success-subtle text-success">Live Version</span>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.config.update') }}" method="POST">
                    @csrf

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Application Name</label>
                            <input type="text" name="app_name" class="form-control form-control-sm" value="{{ old('app_name', $config->app_name) }}" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Download APK Link</label>
                            <input type="url" name="download_link" class="form-control form-control-sm" value="{{ old('download_link', $config->download_link) }}" placeholder="https://...">
                        </div>

                        <div class="col-4">
                            <label class="form-label small fw-semibold text-secondary">Current Version</label>
                            <input type="text" name="app_version" class="form-control form-control-sm" value="{{ old('app_version', $config->app_version) }}" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label small fw-semibold text-secondary">Latest Version</label>
                            <input type="text" name="latest_version" class="form-control form-control-sm" value="{{ old('latest_version', $config->latest_version) }}" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label small fw-semibold text-secondary">Min Required Version</label>
                            <input type="text" name="min_version" class="form-control form-control-sm" value="{{ old('min_version', $config->min_version) }}" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-semibold text-secondary">Application Announcement Banner</label>
                            <textarea name="announcement" class="form-control form-control-sm" rows="2" placeholder="Leave empty for no announcement">{{ old('announcement', $config->announcement) }}</textarea>
                        </div>
                    </div>

                    <!-- Mode Toggles -->
                    <div class="row g-3 mb-3 p-3 border rounded-3 bg-dark-subtle">
                        <div class="col-6">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="force_update" id="forceUpdateToggle" value="1" {{ $config->force_update ? 'checked' : '' }}>
                                <label class="form-check-label small fw-semibold text-white" for="forceUpdateToggle">Force App Update</label>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="maintenance_mode" id="maintenanceToggle" value="1" {{ $config->maintenance_mode ? 'checked' : '' }}>
                                <label class="form-check-label small fw-semibold text-warning" for="maintenanceToggle">Maintenance Mode</label>
                            </div>
                        </div>
                    </div>

                    <!-- Remote Feature Flags -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase text-secondary mb-2">Remote Feature Flags</label>
                        <div class="row g-2">
                            @php
                                $features = $config->features_json ?? [];
                            @endphp
                            <div class="col-6 col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="feature_server_selection" id="f1" value="1" {{ !empty($features['server_selection']) ? 'checked' : '' }}>
                                    <label class="form-check-label small" for="f1">Server Selection</label>
                                </div>
                            </div>
                            <div class="col-6 col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="feature_auto_reconnect" id="f2" value="1" {{ !empty($features['auto_reconnect']) ? 'checked' : '' }}>
                                    <label class="form-check-label small" for="f2">Auto Reconnect</label>
                                </div>
                            </div>
                            <div class="col-6 col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="feature_split_tunneling" id="f3" value="1" {{ !empty($features['split_tunneling']) ? 'checked' : '' }}>
                                    <label class="form-check-label small" for="f3">Split Tunneling</label>
                                </div>
                            </div>
                            <div class="col-6 col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="feature_configuration_refresh" id="f4" value="1" {{ !empty($features['configuration_refresh']) ? 'checked' : '' }}>
                                    <label class="form-check-label small" for="f4">Remote Refresh</label>
                                </div>
                            </div>
                            <div class="col-6 col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="feature_custom_setup" id="f5" value="1" {{ !empty($features['custom_setup']) ? 'checked' : '' }}>
                                    <label class="form-check-label small" for="f5">Custom Setup</label>
                                </div>
                            </div>
                            <div class="col-6 col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="feature_kill_switch" id="f6" value="1" {{ !empty($features['kill_switch']) ? 'checked' : '' }}>
                                    <label class="form-check-label small" for="f6">Kill Switch</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Change Note / Description</label>
                        <input type="text" name="change_description" class="form-control form-control-sm" placeholder="e.g. Updated server list & announcement">
                    </div>

                    <button type="submit" class="btn btn-sm btn-success px-4">
                        <i class="fa-solid fa-cloud-arrow-up me-1"></i> Publish New Configuration Version
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Live JSON Response Preview -->
    <div class="col-12 col-xl-5">
        <div class="card bg-body-tertiary border-secondary-subtle h-100 shadow-sm">
            <div class="card-header bg-transparent border-secondary-subtle py-3 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-file-code text-info"></i>
                    <h6 class="mb-0 fw-bold">Live API Output Preview</h6>
                </div>
                <code>GET /api/v1/mobile/config</code>
            </div>
            <div class="card-body p-0">
                <pre class="m-0 p-3 bg-dark text-success font-monospace small" style="max-height: 480px; overflow-y: auto; border-radius: 0 0 10px 10px;">{{ $compiledJson }}</pre>
            </div>
        </div>
    </div>
</div>

<!-- Configuration Version History & Rollback (Section 7.2) -->
<div class="card bg-body-tertiary border-secondary-subtle shadow-sm">
    <div class="card-header bg-transparent border-secondary-subtle py-3">
        <h6 class="mb-0 fw-bold"><i class="fa-solid fa-clock-rotate-left text-warning me-2"></i>Configuration Version History & Rollback</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-dark">
                    <tr>
                        <th>Version</th>
                        <th>Change Description</th>
                        <th>Updated By</th>
                        <th>Published At</th>
                        <th class="text-end">Rollback Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($versions as $ver)
                        <tr>
                            <td>
                                <span class="badge bg-primary-subtle text-primary fw-bold">v{{ $ver->version_number }}</span>
                                @if($ver->version_number == $config->version_number)
                                    <span class="badge bg-success-subtle text-success ms-1">Active</span>
                                @endif
                            </td>
                            <td>{{ $ver->change_description ?? 'Configuration snapshot' }}</td>
                            <td>{{ $ver->updated_by ?? 'admin' }}</td>
                            <td class="text-secondary">{{ $ver->created_at->format('Y-m-d H:i:s') }}</td>
                            <td class="text-end">
                                @if($ver->version_number != $config->version_number)
                                    <form action="{{ route('admin.config.rollback', $ver->id) }}" method="POST" onsubmit="return confirm('Rollback live configuration to v{{ $ver->version_number }}?')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-warning">
                                            <i class="fa-solid fa-rotate-left me-1"></i> Rollback to v{{ $ver->version_number }}
                                        </button>
                                    </form>
                                @else
                                    <span class="text-secondary small">Current Version</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-secondary">No previous versions archived yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
