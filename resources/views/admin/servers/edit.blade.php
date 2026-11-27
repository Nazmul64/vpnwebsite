@extends('layouts.admin')

@section('title', 'Edit Server: ' . $server->name)

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="fw-bold mb-1">Edit VPS: {{ $server->name }}</h3>
        <p class="text-secondary small mb-0">Update metadata, SSH credentials, and protocol template.</p>
    </div>
    <a href="{{ route('admin.servers.show', $server) }}" class="btn btn-sm btn-outline-secondary">
        <i class="fa-solid fa-arrow-left me-1"></i> Back to Server Details
    </a>
</div>

<div class="row">
    <div class="col-12 col-xl-9">
        <div class="card bg-body-tertiary border-secondary-subtle shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('admin.servers.update', $server) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3 mb-4">
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Server Name</label>
                            <input type="text" name="name" maxlength="15" class="form-control" value="{{ old('name', $server->name) }}" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-secondary">IP Address (Read-only)</label>
                            <input type="text" class="form-control" value="{{ $server->ip_address }}" disabled>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Country</label>
                            <input type="text" name="country" class="form-control" value="{{ old('country', $server->country) }}" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Country Code (2 Letters)</label>
                            <input type="text" name="country_code" maxlength="5" class="form-control" value="{{ old('country_code', $server->country_code) }}" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Operating System</label>
                            <select name="os" class="form-select" required>
                                <option value="ubuntu-22.04" {{ $server->os === 'ubuntu-22.04' ? 'selected' : '' }}>Ubuntu 22.04 LTS</option>
                                <option value="ubuntu-24.04" {{ $server->os === 'ubuntu-24.04' ? 'selected' : '' }}>Ubuntu 24.04 LTS</option>
                                <option value="debian-12" {{ $server->os === 'debian-12' ? 'selected' : '' }}>Debian 12</option>
                                <option value="debian-11" {{ $server->os === 'debian-11' ? 'selected' : '' }}>Debian 11</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Protocol Profile</label>
                            <select name="protocol" class="form-select" required>
                                @foreach($protocols as $p)
                                    <option value="{{ $p }}" {{ $server->protocol === $p ? 'selected' : '' }}>{{ $p }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-6 col-md-4">
                            <label class="form-label small fw-semibold text-secondary">SSH Port</label>
                            <input type="number" name="ssh_port" class="form-control" value="{{ old('ssh_port', $server->ssh_port) }}" required>
                        </div>

                        <div class="col-6 col-md-4">
                            <label class="form-label small fw-semibold text-secondary">SSH Username</label>
                            <input type="text" name="ssh_username" class="form-control" value="{{ old('ssh_username', $server->ssh_username) }}" required>
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold text-secondary">Auth Type</label>
                            <select name="ssh_auth_type" class="form-select">
                                <option value="password" {{ $server->ssh_auth_type === 'password' ? 'selected' : '' }}>Password</option>
                                <option value="key" {{ $server->ssh_auth_type === 'key' ? 'selected' : '' }}>Private Key</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-secondary">New SSH Password (Leave blank to keep current)</label>
                            <input type="password" name="ssh_password" class="form-control" placeholder="••••••••">
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Hostname / Subdomain</label>
                            <input type="text" name="hostname" class="form-control" value="{{ old('hostname', $server->hostname) }}">
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-3">
                        <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                        <a href="{{ route('admin.servers.show', $server) }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
