@extends('layouts.admin')

@section('title', 'Traffic & Network Analytics')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="fw-bold mb-1">Traffic & Network Analytics</h3>
        <p class="text-secondary small mb-0">Section 4.5: Historical traffic patterns, active session volume, and country distribution.</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <!-- Daily Traffic Chart -->
    <div class="col-12 col-xl-8">
        <div class="card bg-body-tertiary border-secondary-subtle h-100 shadow-sm">
            <div class="card-header bg-transparent border-secondary-subtle d-flex justify-content-between align-items-center py-3">
                <h6 class="mb-0 fw-bold"><i class="fa-solid fa-chart-area text-success me-2"></i>Daily Data Transfer (GB)</h6>
                <span class="text-secondary small">14 Days Window</span>
            </div>
            <div class="card-body">
                <canvas id="analyticsChart" height="260"></canvas>
            </div>
        </div>
    </div>

    <!-- Country Breakdown -->
    <div class="col-12 col-xl-4">
        <div class="card bg-body-tertiary border-secondary-subtle h-100 shadow-sm">
            <div class="card-header bg-transparent border-secondary-subtle py-3">
                <h6 class="mb-0 fw-bold"><i class="fa-solid fa-globe text-primary me-2"></i>Country Traffic Breakdown</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-dark">
                            <tr>
                                <th>Country</th>
                                <th>Nodes</th>
                                <th>Traffic</th>
                                <th>Users</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($countryTraffic as $cName => $data)
                                <tr>
                                    <td class="fw-semibold text-white">{{ $cName }}</td>
                                    <td><span class="badge bg-secondary-subtle text-white">{{ $data['count'] }}</span></td>
                                    <td>{{ number_format($data['bandwidth'] / 1073741824, 1) }} GB</td>
                                    <td><span class="badge bg-info-subtle text-info">{{ $data['users'] }}</span></td>
                                </tr>
                            @endforeach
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
    const ctx = document.getElementById('analyticsChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($dailyLabels),
            datasets: [
                {
                    label: 'Upload (GB)',
                    data: @json($dailyUpload),
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.15)',
                    fill: true,
                    tension: 0.35,
                },
                {
                    label: 'Download (GB)',
                    data: @json($dailyDownload),
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.15)',
                    fill: true,
                    tension: 0.35,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { labels: { color: '#94a3b8' } }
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
</script>
@endsection
