@extends('layouts.admin')

@section('title', 'Add Remote VPS')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="fw-bold mb-1">Add VPS Instance</h3>
        <p class="text-secondary small mb-0">Section 5.1: Register a new remote server, test SSH, and configure DNS.</p>
    </div>
    <a href="{{ route('admin.servers.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="fa-solid fa-arrow-left me-1"></i> Back to Servers
    </a>
</div>

<div class="row">
    <div class="col-12 col-xl-9">
        <div class="card bg-body-tertiary border-secondary-subtle shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('admin.servers.store') }}" method="POST" id="serverForm">
                    @csrf

                    <h5 class="fw-bold mb-3 text-white border-bottom border-secondary-subtle pb-2">
                        <i class="fa-solid fa-server text-success me-2"></i>1. Server & Location Metadata
                    </h5>

                    <div class="row g-3 mb-4">
                        <!-- Server Name -->
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Server Name (Max 15 Chars) <span class="text-danger">*</span></label>
                            <input type="text" name="name" maxlength="15" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="e.g. KSA-Mobily-02" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Public IP -->
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Public IPv4 Address <span class="text-danger">*</span></label>
                            <input type="text" name="ip_address" id="ipAddressInput" class="form-control @error('ip_address') is-invalid @enderror" value="{{ old('ip_address') }}" placeholder="158.101.x.x" required>
                            @error('ip_address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Country -->
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Country Name <span class="text-danger">*</span></label>
                            <select name="country" id="countrySelect" class="form-select" required>
                                <option value="Saudi Arabia" data-code="SA" selected>Saudi Arabia (🇸🇦)</option>
                                <option value="Singapore" data-code="SG">Singapore (🇸🇬)</option>
                                <option value="Germany" data-code="DE">Germany (🇩🇪)</option>
                                <option value="United States" data-code="US">United States (🇺🇸)</option>
                                <option value="United Kingdom" data-code="GB">United Kingdom (🇬🇧)</option>
                                <option value="Canada" data-code="CA">Canada (🇨🇦)</option>
                                <option value="France" data-code="FR">France (🇫🇷)</option>
                                <option value="Bangladesh" data-code="BD">Bangladesh (🇧🇩)</option>
                                <option value="India" data-code="IN">India (🇮🇳)</option>
                                <option value="United Arab Emirates" data-code="AE">United Arab Emirates (🇦🇪)</option>
                            </select>
                            <input type="hidden" name="country_code" id="countryCodeInput" value="SA">
                        </div>

                        <!-- OS -->
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Operating System <span class="text-danger">*</span></label>
                            <select name="os" class="form-select" required>
                                <option value="ubuntu-22.04" selected>Ubuntu 22.04 LTS (Recommended)</option>
                                <option value="ubuntu-24.04">Ubuntu 24.04 LTS</option>
                                <option value="debian-12">Debian 12 (Bookworm)</option>
                                <option value="debian-11">Debian 11 (Bullseye)</option>
                            </select>
                        </div>
                    </div>

                    <h5 class="fw-bold mb-3 text-white border-bottom border-secondary-subtle pb-2">
                        <i class="fa-solid fa-key text-warning me-2"></i>2. SSH Access & Authentication
                    </h5>

                    <div class="row g-3 mb-4">
                        <!-- Port -->
                        <div class="col-6 col-md-4">
                            <label class="form-label small fw-semibold text-secondary">SSH Port <span class="text-danger">*</span></label>
                            <input type="number" name="ssh_port" id="sshPortInput" class="form-control" value="{{ old('ssh_port', 22) }}" required>
                        </div>

                        <!-- Username -->
                        <div class="col-6 col-md-4">
                            <label class="form-label small fw-semibold text-secondary">SSH Username <span class="text-danger">*</span></label>
                            <input type="text" name="ssh_username" id="sshUserInput" class="form-control" value="{{ old('ssh_username', 'root') }}" required>
                        </div>

                        <!-- Auth Method -->
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-semibold text-secondary">Auth Method</label>
                            <select name="ssh_auth_type" id="sshAuthTypeSelect" class="form-select">
                                <option value="password" selected>Password Authentication</option>
                                <option value="key">Private Key Authentication</option>
                            </select>
                        </div>

                        <!-- Password -->
                        <div class="col-12 col-md-6" id="passwordFieldGroup">
                            <label class="form-label small fw-semibold text-secondary">SSH Password</label>
                            <input type="password" name="ssh_password" id="sshPassInput" class="form-control" placeholder="Enter root/sudo password">
                        </div>

                        <!-- Private Key -->
                        <div class="col-12" id="keyFieldGroup" style="display: none;">
                            <label class="form-label small fw-semibold text-secondary">SSH Private Key (OpenSSH / RSA)</label>
                            <textarea name="ssh_private_key" class="form-control font-monospace" rows="4" placeholder="-----BEGIN OPENSSH PRIVATE KEY-----"></textarea>
                        </div>
                    </div>

                    <h5 class="fw-bold mb-3 text-white border-bottom border-secondary-subtle pb-2">
                        <i class="fa-solid fa-layer-group text-info me-2"></i>3. Protocol Configuration & Auto DNS
                    </h5>

                    <div class="row g-3 mb-4">
                        <!-- Protocol (Section 5.2) -->
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Supported Profile <span class="text-danger">*</span></label>
                            <select name="protocol" class="form-select" required>
                                @foreach($protocols as $p)
                                    <option value="{{ $p }}" {{ $p === 'OPENVPN WS' ? 'selected' : '' }}>{{ $p }}</option>
                                @endforeach
                            </select>
                            <small class="text-secondary d-block mt-1">Section 5.2 configuration template</small>
                        </div>

                        <!-- Auto DNS Toggle -->
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Cloudflare DNS Integration</label>
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" name="auto_dns" id="autoDnsToggle" value="1" checked>
                                <label class="form-check-label small" for="autoDnsToggle">Auto-create Cloudflare DNS Record</label>
                            </div>
                        </div>

                        <!-- Domain & Subdomain -->
                        <div class="col-12 col-md-6 dns-fields">
                            <label class="form-label small fw-semibold text-secondary">Managed Domain</label>
                            <select name="domain" class="form-select">
                                @forelse($domains as $d)
                                    <option value="{{ $d->domain_name }}">{{ $d->domain_name }}</option>
                                @empty
                                    <option value="mktunnelvpn.xyz">mktunnelvpn.xyz</option>
                                @endforelse
                            </select>
                        </div>

                        <div class="col-12 col-md-6 dns-fields">
                            <label class="form-label small fw-semibold text-secondary">Hostname / Subdomain (Max 15 Chars)</label>
                            <input type="text" name="hostname" maxlength="15" class="form-control" placeholder="e.g. sa-node-2">
                            <small class="text-secondary">Will generate: <code>hostname.mktunnelvpn.xyz</code></small>
                        </div>
                    </div>

                    <!-- Auto Install Option -->
                    <div class="p-3 border rounded-3 bg-dark-subtle mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="auto_install" id="autoInstallCheck" value="1" checked>
                            <label class="form-check-label fw-semibold text-white" for="autoInstallCheck">
                                <i class="fa-solid fa-wand-magic-sparkles text-success me-1"></i>
                                Start automated deployment immediately after saving
                            </label>
                            <small class="text-secondary d-block">
                                The system will launch the background installation job without blocking your browser.
                            </small>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-3">
                        <button type="submit" class="btn btn-success px-4">
                            <i class="fa-solid fa-check me-1"></i> Register & Deploy Server
                        </button>
                        <a href="{{ route('admin.servers.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Handle country code change
    document.getElementById('countrySelect').addEventListener('change', function() {
        const selected = this.options[this.selectedIndex];
        document.getElementById('countryCodeInput').value = selected.dataset.code || 'SA';
    });

    // Handle SSH Auth type toggle
    document.getElementById('sshAuthTypeSelect').addEventListener('change', function() {
        const isKey = this.value === 'key';
        document.getElementById('keyFieldGroup').style.display = isKey ? 'block' : 'none';
        document.getElementById('passwordFieldGroup').style.display = isKey ? 'none' : 'block';
    });

    // Handle Auto DNS fields toggle
    document.getElementById('autoDnsToggle').addEventListener('change', function() {
        document.querySelectorAll('.dns-fields').forEach(el => {
            el.style.display = this.checked ? 'block' : 'none';
        });
    });
</script>
@endsection
