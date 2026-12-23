@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1">Infrastructure Overview</h3>
        <p class="text-secondary small mb-0">Centralized monitoring of remote VPN servers, DNS records, and active sessions.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <button id="refreshStatsBtn" class="btn btn-sm btn-outline-secondary">
            <i class="fa-solid fa-arrows-rotate me-1"></i> Refresh Live Data
        </button>
        <a href="{{ route('admin.servers.create') }}" class="btn btn-sm btn-success">
            <i class="fa-solid fa-server me-1"></i> Add Server
        </a>
    </div>
</div>

<!-- 4.1 Four Core Statistics Cards -->
<div class="row g-3 mb-4">
    <!-- Live Users -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card d-flex align-items-center justify-content-between">
            <div>
                <span class="text-secondary small fw-semibold text-uppercase">Online Users</span>
                <h3 class="fw-bold my-1 text-white" id="onlineUsersCount">{{ number_format($totalUsers) }}</h3>
                <span class="text-success small fw-medium">
                    <i class="fa-solid fa-bolt me-1"></i> Live • Total App Users: <strong id="totalAppUsersCount">{{ number_format($totalAppUsers ?? 0) }}</strong>
                </span>
            </div>
            <div class="stat-icon bg-success-subtle text-success">
                <i class="fa-solid fa-users"></i>
            </div>
        </div>
    </div>

    <!-- Total Bandwidth -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card d-flex align-items-center justify-content-between">
            <div>
                <span class="text-secondary small fw-semibold text-uppercase">Bandwidth Usage</span>
                <h3 class="fw-bold my-1 text-white" id="bandwidthUsageValue">
                    @if($totalBandwidthBytes >= 1073741824)
                        {{ number_format($totalBandwidthBytes / 1073741824, 2) }} <span class="fs-6 text-secondary">GB</span>
                    @else
                        {{ number_format($totalBandwidthBytes / 1048576, 1) }} <span class="fs-6 text-secondary">MB</span>
                    @endif
                </h3>
                <span class="text-info small fw-medium">
                    <i class="fa-solid fa-arrows-up-down me-1"></i> Total upload & download
                </span>
            </div>
            <div class="stat-icon bg-info-subtle text-info">
                <i class="fa-solid fa-network-wired"></i>
            </div>
        </div>
    </div>

    <!-- Active Servers -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card d-flex align-items-center justify-content-between">
            <div>
                <span class="text-secondary small fw-semibold text-uppercase">Servers Online</span>
                <h3 class="fw-bold my-1 text-white" id="onlineServersCount">{{ $onlineServers }} <span class="fs-6 text-secondary">/ {{ $totalServers }}</span></h3>
                <span class="text-success small fw-medium">
                    <i class="fa-solid fa-circle-check me-1"></i> Fully operational nodes
                </span>
            </div>
            <div class="stat-icon bg-success-subtle text-success">
                <i class="fa-solid fa-server"></i>
            </div>
        </div>
    </div>

    <!-- Offline Servers -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card d-flex align-items-center justify-content-between">
            <div>
                <span class="text-secondary small fw-semibold text-uppercase">Servers Offline</span>
                <h3 class="fw-bold my-1 text-white" id="offlineServersCount">{{ $offlineServers }}</h3>
                <span class="{{ $offlineServers > 0 ? 'text-danger' : 'text-secondary' }} small fw-medium">
                    <i class="fa-solid fa-circle-exclamation me-1"></i> Requiring attention
                </span>
            </div>
            <div class="stat-icon {{ $offlineServers > 0 ? 'bg-danger-subtle text-danger' : 'bg-secondary-subtle text-secondary' }}">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
        </div>
    </div>
</div>

<!-- 4.3 Interactive World Map & System Resources -->
<div class="row g-3 mb-4">
    <!-- World Map -->
    <div class="col-12 col-lg-8">
        <div class="card bg-body-tertiary border-secondary-subtle h-100 shadow-sm">
            <div class="card-header bg-transparent border-secondary-subtle d-flex align-items-center justify-content-between py-3">
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-earth-americas text-success"></i>
                    <h6 class="mb-0 fw-bold">Global VPS Server Infrastructure</h6>
                </div>
                <span class="badge bg-secondary-subtle text-secondary small">Interactive Leaflet Node Map</span>
            </div>
            <div class="card-body p-0">
                <div id="vpsMap" style="height: 380px; width: 100%; border-radius: 0 0 10px 10px;"></div>
            </div>
        </div>
    </div>

    <!-- Server Overview Gauges & Country Distribution -->
    <div class="col-12 col-lg-4">
        <div class="card bg-body-tertiary border-secondary-subtle h-100 shadow-sm">
            <div class="card-header bg-transparent border-secondary-subtle py-3">
                <h6 class="mb-0 fw-bold"><i class="fa-solid fa-microchip text-primary me-2"></i>Resource Health</h6>
            </div>
            <div class="card-body d-flex flex-column justify-content-around">
                <!-- CPU -->
                <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-secondary fw-semibold">Average CPU Load</span>
                        <span class="text-white fw-bold" id="avgCpuText">{{ round($avgCpu, 1) }}%</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-success" id="avgCpuBar" style="width: {{ min(100, $avgCpu) }}%"></div>
                    </div>
                </div>

                <!-- RAM -->
                <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-secondary fw-semibold">Average Memory Usage</span>
                        <span class="text-white fw-bold" id="avgRamText">{{ round($avgRam, 1) }}%</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-info" id="avgRamBar" style="width: {{ min(100, $avgRam) }}%"></div>
                    </div>
                </div>

                <!-- Disk -->
                <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-secondary fw-semibold">Average Disk Space</span>
                        <span class="text-white fw-bold" id="avgDiskText">{{ round($avgDisk, 1) }}%</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-warning" id="avgDiskBar" style="width: {{ min(100, $avgDisk) }}%"></div>
                    </div>
                </div>

                <!-- Country Distribution Pill List -->
                <div class="border-top border-secondary-subtle pt-3">
                    <span class="text-secondary small fw-bold text-uppercase d-block mb-2">Location Distribution</span>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($countryDistribution as $country => $count)
                            <span class="badge bg-secondary-subtle text-white border border-secondary-subtle px-2 py-1">
                                {{ $country }}: <strong class="text-success">{{ $count }}</strong>
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 4.4 Free Access Account Management Section -->
<div class="card bg-body-tertiary border-secondary-subtle mb-4 shadow-sm">
    <div class="card-header bg-transparent border-secondary-subtle d-flex flex-wrap align-items-center justify-content-between py-3 gap-2">
        <div class="d-flex align-items-center gap-2">
            <i class="fa-solid fa-key text-warning"></i>
            <div>
                <h6 class="mb-0 fw-bold">Free Access Shared Credential Management</h6>
                <small class="text-secondary">Section 4.4: Centralized credentials distributed to Android clients</small>
            </div>
        </div>
        <a href="{{ route('admin.credentials.index') }}" class="btn btn-sm btn-outline-warning">
            <i class="fa-solid fa-arrows-spin me-1"></i> Manage & Rotate Credentials
        </a>
    </div>
    <div class="card-body">
        <div class="row g-3">
            @foreach($credentials as $cred)
                <div class="col-12 col-md-4">
                    <div class="p-3 border rounded-3 bg-dark-subtle position-relative">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-primary-subtle text-primary fw-bold text-uppercase">{{ $cred->slot_name }}</span>
                            @if($cred->is_active)
                                <span class="badge bg-success-subtle text-success"><i class="fa-solid fa-check me-1"></i> Active</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary">Inactive</span>
                            @endif
                        </div>

                        <h6 class="fw-bold mb-2 text-white">{{ $cred->display_label }}</h6>
                        <div class="small text-secondary mb-1">
                            User: <strong class="text-white font-monospace">{{ $cred->username }}</strong>
                        </div>
                        <div class="small text-secondary mb-2">
                            Pass: <strong class="text-white font-monospace">{{ $cred->password }}</strong>
                        </div>

                        <!-- 1 Hour Grace Period Indicator -->
                        @if($cred->isOldActive())
                            <div class="alert alert-warning py-1 px-2 small mb-2" style="font-size: 0.75rem;">
                                <i class="fa-solid fa-clock-rotate-left me-1"></i> Dual-auth grace active until:
                                <strong>{{ $cred->keep_old_active_until->format('H:i:s') }}</strong>
                                <div class="text-white-50">Old: <code>{{ $cred->old_username }}</code> / <code>{{ $cred->old_password }}</code></div>
                            </div>
                        @else
                            <div class="text-secondary small mb-2" style="font-size: 0.72rem;">
                                <i class="fa-solid fa-shield-check text-success me-1"></i> Single active credential (v{{ $cred->version }})
                            </div>
                        @endif

                        <div class="d-flex justify-content-between align-items-center border-top border-secondary-subtle pt-2 mt-2">
                            <span class="text-secondary small" style="font-size: 0.72rem;">Uses: {{ number_format($cred->usage_count) }}</span>
                            <span class="text-secondary small" style="font-size: 0.72rem;">Rotated: {{ $cred->last_rotated_at ? $cred->last_rotated_at->diffForHumans() : 'Never' }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- 4.5 Activity & Traffic Analytics + Recent Login Logs -->
<div class="row g-3">
    <!-- Traffic Chart (7 Days) -->
    <div class="col-12 col-lg-7">
        <div class="card bg-body-tertiary border-secondary-subtle h-100 shadow-sm">
            <div class="card-header bg-transparent border-secondary-subtle d-flex align-items-center justify-content-between py-3">
                <h6 class="mb-0 fw-bold"><i class="fa-solid fa-chart-column text-info me-2"></i>Traffic Analytics (Last 7 Days)</h6>
                <span class="text-secondary small">Upload & Download (GB)</span>
            </div>
            <div class="card-body">
                <canvas id="trafficChart" height="230"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Admin Login Logs (Section 3.3 & 4.5) -->
    <div class="col-12 col-lg-5">
        <div class="card bg-body-tertiary border-secondary-subtle h-100 shadow-sm">
            <div class="card-header bg-transparent border-secondary-subtle d-flex align-items-center justify-content-between py-3">
                <h6 class="mb-0 fw-bold"><i class="fa-solid fa-user-lock text-warning me-2"></i>Recent Admin Logins</h6>
                <a href="{{ route('admin.logs.index', ['tab' => 'login']) }}" class="small text-decoration-none">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-dark">
                            <tr>
                                <th>User</th>
                                <th>IP & Device</th>
                                <th>Status</th>
                                <th>Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentLogins as $login)
                                <tr>
                                    <td>
                                        <span class="fw-semibold text-white">{{ $login->username }}</span>
                                    </td>
                                    <td>
                                        <div><code>{{ $login->ip_address }}</code></div>
                                        <div class="text-secondary" style="font-size: 0.72rem;">{{ $login->browser }}</div>
                                    </td>
                                    <td>
                                        @if($login->status === 'success')
                                            <span class="badge bg-success-subtle text-success">Success</span>
                                        @else
                                            <span class="badge bg-danger-subtle text-danger">Failed</span>
                                        @endif
                                    </td>
                                    <td class="text-secondary" style="font-size: 0.72rem;">
                                        {{ $login->login_at->diffForHumans() }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-secondary py-3">No login records found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // 1. Leaflet World Map Initialization
    const map = L.map('vpsMap').setView([24.0, 45.0], 2);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 19,
    }).addTo(map);

    const locations = @json($mapLocations);

    locations.forEach(loc => {
        const isOnline = loc.status === 'online';
        const markerColor = isOnline ? '#10b981' : '#ef4444';

        const circle = L.circleMarker([loc.lat, loc.lng], {
            radius: 9,
            fillColor: markerColor,
            color: '#fff',
            weight: 2,
            opacity: 1,
            fillOpacity: 0.85
        }).addTo(map);

        circle.bindPopup(`
            <div style="font-family: inherit; font-size: 13px; line-height: 1.4;">
                <div style="font-weight: bold; font-size: 14px; margin-bottom: 4px;">${loc.name}</div>
                <div><strong>IP:</strong> <code>${loc.ip}</code></div>
                <div><strong>Country:</strong> ${loc.country} (${loc.country_code})</div>
                <div><strong>Protocol:</strong> <span style="color:#059669; font-weight:600;">${loc.protocol}</span></div>
                <div><strong>Status:</strong> <span style="color:${isOnline ? '#059669' : '#dc2626'}; font-weight:bold;">${loc.status.toUpperCase()}</span></div>
                <div><strong>Active Users:</strong> ${loc.users}</div>
                <div style="margin-top: 6px;">
                    <a href="/panel-serve/${loc.id}" style="color:#2563eb; text-decoration:none; font-weight:600;">View Node Details &rarr;</a>
                </div>
            </div>
        `);
    });

    // 2. Chart.js Traffic Analytics
    const ctx = document.getElementById('trafficChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($chartLabels),
            datasets: [
                {
                    label: 'Upload (GB)',
                    data: @json($chartUpload),
                    backgroundColor: 'rgba(16, 185, 129, 0.75)',
                    borderRadius: 6,
                },
                {
                    label: 'Download (GB)',
                    data: @json($chartDownload),
                    backgroundColor: 'rgba(59, 130, 246, 0.75)',
                    borderRadius: 6,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: { color: '#94a3b8' }
                }
            },
            scales: {
                x: {
                    grid: { color: 'rgba(255, 255, 255, 0.05)' },
                    ticks: { color: '#94a3b8' }
                },
                y: {
                    grid: { color: 'rgba(255, 255, 255, 0.05)' },
                    ticks: { color: '#94a3b8' }
                }
            }
        }
    });

    // 3. Live Stats Polling (manual + auto every 15s)
    function formatBandwidthHtml(bytes) {
        const b = Number(bytes || 0);
        if (b >= 1073741824) {
            return `${(b / 1073741824).toFixed(2)} <span class="fs-6 text-secondary">GB</span>`;
        }
        return `${(b / 1048576).toFixed(1)} <span class="fs-6 text-secondary">MB</span>`;
    }

    function fetchLiveStats(showToast = false) {
        const btn = document.getElementById('refreshStatsBtn');
        if (showToast && btn) {
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Refreshing...';
            btn.disabled = true;
        }

        fetch("{{ route('admin.dashboard.stats') }}")
            .then(res => res.json())
            .then(data => {
                document.getElementById('onlineUsersCount').textContent = Number(data.online_users).toLocaleString();
                const totalUsersEl = document.getElementById('totalAppUsersCount');
                if (totalUsersEl && data.total_app_users !== undefined) {
                    totalUsersEl.textContent = Number(data.total_app_users).toLocaleString();
                }
                const bwEl = document.getElementById('bandwidthUsageValue');
                if (bwEl && data.total_bandwidth !== undefined) {
                    bwEl.innerHTML = formatBandwidthHtml(data.total_bandwidth);
                }
                document.getElementById('onlineServersCount').innerHTML = `${data.online_servers} <span class="fs-6 text-secondary">/ ${data.online_servers + data.offline_servers}</span>`;
                document.getElementById('offlineServersCount').textContent = data.offline_servers;

                if (data.avg_cpu !== undefined) {
                    document.getElementById('avgCpuText').textContent = `${data.avg_cpu}%`;
                    document.getElementById('avgCpuBar').style.width = `${Math.min(100, data.avg_cpu)}%`;
                }
                if (data.avg_ram !== undefined) {
                    document.getElementById('avgRamText').textContent = `${data.avg_ram}%`;
                    document.getElementById('avgRamBar').style.width = `${Math.min(100, data.avg_ram)}%`;
                }
                if (data.avg_disk !== undefined) {
                    document.getElementById('avgDiskText').textContent = `${data.avg_disk}%`;
                    document.getElementById('avgDiskBar').style.width = `${Math.min(100, data.avg_disk)}%`;
                }

                if (showToast) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Live Stats Refreshed',
                        text: `Active sessions: ${data.online_users} | Online servers: ${data.online_servers}`,
                        timer: 1500,
                        showConfirmButton: false,
                    });
                }
            })
            .catch(() => {
                if (showToast) {
                    Swal.fire('Notice', 'Unable to fetch real-time metrics', 'info');
                }
            })
            .finally(() => {
                if (showToast && btn) {
                    btn.innerHTML = '<i class="fa-solid fa-arrows-rotate me-1"></i> Refresh Live Data';
                    btn.disabled = false;
                }
            });
    }

    document.getElementById('refreshStatsBtn')?.addEventListener('click', function() {
        fetchLiveStats(true);
    });

    setInterval(() => fetchLiveStats(false), 15000);
</script>
@endsection
