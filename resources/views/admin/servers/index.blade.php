@extends('layouts.admin')

@section('title', 'Servers - Manage your servers')

@section('content')
<!-- Page Header -->
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1">Servers</h3>
        <p class="text-secondary small mb-0">Manage your servers</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.servers.create') }}" class="btn btn-sm btn-success fw-semibold">
            <i class="fa-solid fa-plus me-1"></i> Add VLESS Server
        </a>
        <a href="{{ route('admin.servers.logs') }}" class="btn btn-sm btn-outline-secondary">
            <i class="fa-solid fa-file-waveform me-1"></i> Logs
        </a>
    </div>
</div>

<!-- 1. Install Server Card (Matching deeptun.xyz screenshot exactly) -->
<div class="card bg-body-tertiary border-secondary-subtle shadow-sm mb-4">
    <div class="card-header bg-transparent border-secondary-subtle py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold"><i class="fa-solid fa-bolt text-warning me-2"></i>Install</h6>
        <span class="badge bg-purple-subtle text-white border border-secondary-subtle px-2 py-1" style="background: rgba(124, 58, 237, 0.2); color: #a78bfa !important;">
            ⚡ 0 / 3
        </span>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('admin.servers.store') }}" method="POST" id="installServerForm">
            @csrf
            <input type="hidden" name="domain" value="mktunnelvpn.xyz">
            <input type="hidden" name="os" value="ubuntu-22.04">
            <input type="hidden" name="ssh_auth_type" value="password">
            <div class="row g-3">
                <!-- Name -->
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label small fw-semibold text-secondary mb-0">Name</label>
                        <span class="text-secondary small" style="font-size: 0.72rem;" id="nameCounter">0 / 15</span>
                    </div>
                    <input type="text" name="name" id="serverNameInput" class="form-control" maxlength="15" placeholder="e.g. saudi-node-1" required>
                </div>

                <!-- IP & Port -->
                <div class="col-12 col-md-9">
                    <label class="form-label small fw-semibold text-secondary">IP address</label>
                    <input type="text" name="ip_address" class="form-control font-monospace" placeholder="192.168.1.1" required>
                </div>
                <div class="col-12 col-md-3">
                    <label class="form-label small fw-semibold text-secondary">Port</label>
                    <input type="number" name="ssh_port" class="form-control font-monospace" value="22" required>
                </div>

                <!-- User -->
                <div class="col-12">
                    <label class="form-label small fw-semibold text-secondary">User</label>
                    <input type="text" name="ssh_username" class="form-control font-monospace" value="root" required>
                </div>

                <!-- Password -->
                <div class="col-12">
                    <label class="form-label small fw-semibold text-secondary">Password</label>
                    <div class="input-group">
                        <input type="password" name="ssh_password" id="serverPassInput" class="form-control font-monospace" placeholder="Enter root password" required>
                        <button class="btn btn-outline-secondary border-secondary-subtle" type="button" id="togglePassBtn">
                            <i class="fa-solid fa-eye" id="passEyeIcon"></i>
                        </button>
                    </div>
                    <small class="text-secondary" style="font-size: 0.75rem;">Please avoid special characters like $%&*!~</small>
                </div>

                <!-- Protocol Dropdown (All 10 protocols from user screenshot) -->
                <div class="col-12">
                    <label class="form-label small fw-semibold text-secondary">Protocol</label>
                    <select name="protocol" class="form-select font-monospace" required>
                        <option value="OPENVPN WS" selected>OPENVPN WS</option>
                        <option value="OPENVPN HTTP">OPENVPN HTTP</option>
                        <option value="OPENVPN3 WS">OPENVPN3 WS</option>
                        <option value="OPENVPN3 HTTP">OPENVPN3 HTTP</option>
                        <option value="OPENCONNECT WS">OPENCONNECT WS</option>
                        <option value="HYSTERIA">HYSTERIA</option>
                        <option value="XRAY WS">XRAY WS</option>
                        <option value="XRAY XHTTP">XRAY XHTTP</option>
                        <option value="XRAY WSXHTTP">XRAY WSXHTTP</option>
                        <option value="XRAY GRPC">XRAY GRPC</option>
                    </select>
                </div>

                <!-- Auto-create DNS record -->
                <div class="col-12">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="auto_dns" id="autoDnsCheck" value="1" checked>
                        <label class="form-check-label small text-white" for="autoDnsCheck">
                            Auto-create dns record
                        </label>
                    </div>
                </div>

                <!-- Actions: Install (Purple) & Reset -->
                <div class="col-12 d-flex gap-2 mt-3">
                    <button type="submit" class="btn text-white px-4 fw-bold shadow-sm" style="background-color: #7c3aed; border-color: #7c3aed;">
                        Install
                    </button>
                    <button type="reset" class="btn btn-secondary px-4">
                        Reset
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- 2. OpenVPN Configs Card (for your appdev) -->
<div class="card bg-body-tertiary border-secondary-subtle shadow-sm mb-4">
    <div class="card-body p-4 text-center">
        <h6 class="text-secondary small fw-semibold mb-3">OpenVPN Configs <span class="text-white-50">(for your appdev)</span></h6>
        <div class="d-grid gap-2 col-12 col-md-10 mx-auto">
            <button type="button" class="btn text-white py-2 fw-semibold" style="background-color: #6d28d9; border-radius: 8px;" id="btnOldConfig">
                OpenVPN old config
            </button>
            <button type="button" class="btn text-white py-2 fw-semibold" style="background-color: #6d28d9; border-radius: 8px;" id="btnCore3Config">
                OpenVPN Core3 config
            </button>
        </div>
    </div>
</div>

<!-- 3. List Table Card -->
<div class="card bg-body-tertiary border-secondary-subtle shadow-sm mb-4">
    <div class="card-header bg-transparent border-secondary-subtle py-3 d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
            <h6 class="mb-0 fw-bold">List</h6>
            <button type="button" id="btnBulkDeleteServers" class="btn btn-sm btn-outline-danger shadow-sm fw-semibold" disabled onclick="confirmBulkDeleteServers()" title="Select checkboxes below to delete">
                <i class="fa-solid fa-trash me-1"></i> Delete Selected (<span id="selectedServerCount">0</span>)
            </button>
        </div>
        <div class="d-flex align-items-center gap-2">
            <input type="text" id="filterInput" class="form-control form-control-sm" placeholder="Search..." style="max-width: 200px;">
            <a href="{{ route('admin.servers.index') }}" class="btn btn-sm btn-outline-secondary" title="Refresh">
                <i class="fa-solid fa-arrows-rotate"></i>
            </a>
        </div>
    </div>
    <form id="bulkDeleteServersForm" action="{{ route('admin.servers.bulkDestroy') }}" method="POST" class="d-none">
        @csrf
        <div id="bulkDeleteServersInputs"></div>
    </form>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small" id="serversTable">
            <thead class="table-dark text-secondary text-uppercase" style="font-size: 0.75rem;">
                <tr>
                    <th style="width: 35px;">
                        <input type="checkbox" id="selectAllServers" class="form-check-input" title="Select All">
                    </th>
                    <th>Name</th>
                    <th>IP Address</th>
                    <th>Protocol</th>
                    <th>Status</th>
                    <th>Users</th>
                    <th>Usage</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($servers as $s)
                    <tr>
                        <td>
                            <input type="checkbox" name="server_ids[]" value="{{ $s->id }}" class="form-check-input server-checkbox">
                        </td>
                        <td>
                            <strong class="text-white">{{ $s->name }}</strong>
                            <div class="text-secondary" style="font-size: 0.7rem;">{{ $s->country }} ({{ $s->country_code }})</div>
                        </td>
                        <td>
                            <code class="text-info">{{ $s->ip_address }}</code>:{{ $s->ssh_port }}
                        </td>
                        <td>
                            <span class="badge bg-dark-subtle text-white border border-secondary-subtle font-monospace">{{ $s->protocol }}</span>
                        </td>
                        <td>
                            @if($s->status === 'online')
                                <span class="badge bg-success-subtle text-success border border-success-subtle"><i class="fa-solid fa-circle-check me-1"></i>Operational</span>
                            @elseif($s->status === 'installing')
                                <span class="badge bg-warning-subtle text-warning"><i class="fa-solid fa-spinner fa-spin me-1"></i>Installing</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger"><i class="fa-solid fa-circle-xmark me-1"></i>Offline</span>
                            @endif
                        </td>
                        <td>
                            <span class="fw-bold text-white">{{ $s->active_users }}</span>
                        </td>
                        <td>
                            <span class="text-white">{{ $s->formatted_bandwidth }}</span>
                        </td>
                        <td class="text-end">
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                    Manage
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow">
                                    <li><a class="dropdown-item" href="{{ route('admin.servers.show', $s) }}"><i class="fa-solid fa-eye me-2 text-primary"></i>Details</a></li>
                                    <li>
                                        <button class="dropdown-item btn-install-trigger" data-server-id="{{ $s->id }}" data-server-name="{{ $s->name }}">
                                            <i class="fa-solid fa-bolt me-2 text-warning"></i>Install / Reinstall
                                        </button>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="{{ route('admin.servers.destroy', $s) }}" method="POST" onsubmit="return confirm('Delete server {{ $s->name }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="dropdown-item text-danger"><i class="fa-solid fa-trash me-2"></i>Delete</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-secondary">No data available in table</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- 4. Logs Card -->
<div class="card bg-body-tertiary border-secondary-subtle shadow-sm">
    <div class="card-header bg-transparent border-secondary-subtle py-3">
        <h6 class="mb-0 fw-bold">Logs</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-dark text-secondary text-uppercase" style="font-size: 0.75rem;">
                <tr>
                    <th style="width: 200px;">Date</th>
                    <th style="width: 180px;">IP Address</th>
                    <th>Message</th>
                </tr>
            </thead>
            <tbody>
                @forelse(\App\Models\ServerInstallLog::latest()->take(10)->get() as $log)
                    <tr>
                        <td class="text-secondary font-monospace">{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                        <td><code>{{ $log->installJob?->server?->ip_address ?? '127.0.0.1' }}</code></td>
                        <td>
                            <span class="badge {{ $log->log_level === 'success' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-white' }} me-1">
                                {{ $log->step_name }}
                            </span>
                            {{ $log->message }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center py-4 text-secondary">No data available in table</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Real-time Install Modal Progress Stream -->
<div class="modal fade" id="installStreamModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg">
        <div class="modal-content bg-body-tertiary">
            <div class="modal-header border-secondary-subtle">
                <h5 class="modal-title fw-bold">
                    <i class="fa-solid fa-terminal text-success me-2"></i>Automated Server Deployment Stream
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" id="closeInstallModalBtn"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex justify-content-between mb-2 small">
                    <span id="installServerLabel" class="fw-semibold text-white">Target Node</span>
                    <span id="installPercentLabel" class="fw-bold text-success">0%</span>
                </div>
                <div class="progress mb-3" style="height: 10px;">
                    <div id="installProgressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-success" style="width: 0%"></div>
                </div>
                <div class="terminal-box" id="terminalLogs" style="min-height: 220px;">
                    <div class="text-secondary">> Initializing SSH automation deployment pipeline...</div>
                </div>
            </div>
            <div class="modal-footer border-secondary-subtle">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close Window</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Character counter for Name
    const nameInput = document.getElementById('serverNameInput');
    const nameCounter = document.getElementById('nameCounter');
    nameInput?.addEventListener('input', function() {
        nameCounter.textContent = `${this.value.length} / 15`;
    });

    // Password show/hide toggle
    document.getElementById('togglePassBtn')?.addEventListener('click', function() {
        const pass = document.getElementById('serverPassInput');
        const icon = document.getElementById('passEyeIcon');
        if (pass.type === 'password') {
            pass.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            pass.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    });

    // OpenVPN Config Download Alerts
    document.getElementById('btnOldConfig')?.addEventListener('click', function() {
        Swal.fire({
            icon: 'info',
            title: 'OpenVPN Standard Client Config',
            html: '<p class="small text-secondary">Exporting client ovpn profile compatible with ICS-OpenVPN and OpenVPN 2.x.</p><pre class="text-start bg-dark p-2 text-success small font-monospace">client\ndev tun\nproto tcp\nremote mktunnelvpn.xyz 443\nresolv-retry infinite\nnobind\npersist-key\npersist-tun\nauth-user-pass\ncipher AES-256-GCM\nauth SHA256</pre>',
            confirmButtonText: 'Download .OVPN',
            confirmButtonColor: '#7c3aed'
        });
    });

    document.getElementById('btnCore3Config')?.addEventListener('click', function() {
        Swal.fire({
            icon: 'success',
            title: 'OpenVPN Core3 WebSocket Profile',
            html: '<p class="small text-secondary">Optimized for OpenVPN Core 3.x and WebSocket HTTP Upgrade payload tunneling.</p><pre class="text-start bg-dark p-2 text-info small font-monospace">client\ndev tun\nproto tcp\nremote mktunnelvpn.xyz 443\nhttp-proxy mktunnelvpn.xyz 80\nhttp-proxy-option VERSION 1.1\nhttp-proxy-option CUSTOM-HEADER Host mobily.com.sa\nhttp-proxy-option CUSTOM-HEADER Upgrade websocket</pre>',
            confirmButtonText: 'Download Core3 .OVPN',
            confirmButtonColor: '#6d28d9'
        });
    });

    // Trigger Reinstall / SSH execution modal
    document.querySelectorAll('.btn-install-trigger').forEach(btn => {
        btn.addEventListener('click', function() {
            const serverId = this.dataset.serverId;
            const serverName = this.dataset.serverName;

            document.getElementById('installServerLabel').textContent = serverName;
            document.getElementById('installProgressBar').style.width = '10%';
            document.getElementById('installPercentLabel').textContent = '10%';
            document.getElementById('terminalLogs').innerHTML = `<div class="text-secondary">> Connecting to node ${serverName}...</div>`;

            const modal = new bootstrap.Modal(document.getElementById('installStreamModal'));
            modal.show();

            fetch(`/panel-serve/${serverId}/install`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ configuration_profile: 'OPENVPN WS' })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    pollJob(data.job_uuid);
                } else {
                    document.getElementById('terminalLogs').innerHTML += `<div class="text-danger">> Error: ${data.message}</div>`;
                }
            });
        });
    });

    function pollJob(jobUuid) {
        const interval = setInterval(() => {
            fetch(`/panel-serve/jobs/${jobUuid}/status`)
                .then(res => res.json())
                .then(job => {
                    document.getElementById('installProgressBar').style.width = `${job.progress_percent}%`;
                    document.getElementById('installPercentLabel').textContent = `${job.progress_percent}%`;

                    let logHtml = '';
                    job.logs.forEach(l => {
                        logHtml += `<div class="${l.log_level === 'success' ? 'text-success' : (l.log_level === 'error' ? 'text-danger' : 'text-info')} font-monospace">[${l.step_name}] ${l.message}</div>`;
                    });
                    document.getElementById('terminalLogs').innerHTML = logHtml;

                    if (job.status === 'completed' || job.status === 'failed') {
                        clearInterval(interval);
                    }
                });
        }, 1200);
    }

    // Bulk Delete Servers Logic
    const selectAllServers = document.getElementById('selectAllServers');
    const serverCheckboxes = document.querySelectorAll('.server-checkbox');
    const btnBulkDeleteServers = document.getElementById('btnBulkDeleteServers');
    const selectedServerCount = document.getElementById('selectedServerCount');

    function updateServerSelection() {
        const checked = document.querySelectorAll('.server-checkbox:checked');
        const count = checked.length;
        if (selectedServerCount) selectedServerCount.textContent = count;
        if (btnBulkDeleteServers) {
            if (count > 0) {
                btnBulkDeleteServers.disabled = false;
                btnBulkDeleteServers.className = 'btn btn-sm btn-danger shadow-sm fw-semibold';
            } else {
                btnBulkDeleteServers.disabled = true;
                btnBulkDeleteServers.className = 'btn btn-sm btn-outline-danger shadow-sm fw-semibold';
            }
        }
        if (selectAllServers && serverCheckboxes.length > 0) {
            selectAllServers.checked = (count > 0 && count === serverCheckboxes.length);
            selectAllServers.indeterminate = (count > 0 && count < serverCheckboxes.length);
        }
    }

    selectAllServers?.addEventListener('change', function() {
        serverCheckboxes.forEach(cb => {
            const tr = cb.closest('tr');
            if (tr && tr.style.display !== 'none') {
                cb.checked = selectAllServers.checked;
            }
        });
        updateServerSelection();
    });

    serverCheckboxes.forEach(cb => {
        cb.addEventListener('change', updateServerSelection);
    });

    window.confirmBulkDeleteServers = function() {
        const checked = document.querySelectorAll('.server-checkbox:checked');
        const count = checked.length;
        if (count === 0) {
            Swal.fire({
                icon: 'info',
                title: 'কোনো সার্ভার সিলেক্ট করা হয়নি',
                text: 'দয়া করে ডিলিট করার জন্য অন্তত একটি সার্ভার সিলেক্ট করুন।'
            });
            return;
        }

        Swal.fire({
            title: 'Delete Selected Servers?',
            text: `আপনি কি নিশ্চিত যে সিলেক্ট করা ${count} টি সার্ভার এক ক্লিকে রিমুভ করতে চান?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'হ্যাঁ, রিমুভ করুন!',
            cancelButtonText: 'বাতিল'
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.getElementById('bulkDeleteServersForm');
                const container = document.getElementById('bulkDeleteServersInputs');
                container.innerHTML = '';
                checked.forEach(cb => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'server_ids[]';
                    input.value = cb.value;
                    container.appendChild(input);
                });
                form.submit();
            }
        });
    };

    // Table quick search filter
    document.getElementById('filterInput')?.addEventListener('input', function() {
        const query = this.value.toLowerCase();
        document.querySelectorAll('#serversTable tbody tr').forEach(tr => {
            const text = tr.textContent.toLowerCase();
            tr.style.display = text.includes(query) ? '' : 'none';
        });
    });
</script>
@endsection
