@extends('layouts.admin')

@section('title', 'SlowDNS Resolvers')

@section('content')
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
    <div>
        <h3 class="fw-bold mb-1">SlowDNS Resolvers Management</h3>
        <p class="text-secondary small mb-0">Maintain working DNS resolver IPs (UDP Port 53) by country and mobile operator.</p>
    </div>
    <div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAddResolver">
            <i class="fa-solid fa-plus me-1"></i> Add DNS Resolver
        </button>
    </div>
</div>

<div class="card bg-body-tertiary border-secondary-subtle shadow-sm">
    <div class="card-header bg-transparent border-secondary-subtle py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold"><i class="fa-solid fa-server text-info me-2"></i>SlowDNS Nameservers & Ping Latency</h6>
        <code>GET /api/v1/tools/slowdns-list</code>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark text-secondary small text-uppercase">
                <tr>
                    <th>Operator Name</th>
                    <th>Country</th>
                    <th>Resolver IP (Port 53)</th>
                    <th>Latency</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($resolvers as $r)
                    <tr>
                        <td class="fw-bold text-white">{{ $r->operator_name }}</td>
                        <td>
                            <span class="badge bg-dark-subtle text-white border border-secondary-subtle">{{ $r->country_code }}</span>
                        </td>
                        <td>
                            <code class="text-success fs-6">{{ $r->resolver_ip }}</code>
                        </td>
                        <td>
                            <span class="text-info fw-semibold">{{ $r->latency_ms }} ms</span>
                        </td>
                        <td>
                            <span class="badge {{ $r->is_working ? 'bg-success' : 'bg-danger' }}">
                                {{ $r->is_working ? 'Working' : 'Offline' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <form action="{{ route('admin.dns-resolvers.toggle', $r) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-sm {{ $r->is_working ? 'btn-outline-warning' : 'btn-outline-success' }}" title="Toggle Status">
                                    <i class="fa-solid fa-power-off"></i>
                                </button>
                            </form>
                            <form action="{{ route('admin.dns-resolvers.destroy', $r) }}" method="POST" class="d-inline" onsubmit="return confirm('Remove resolver?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-secondary">No SlowDNS resolvers added yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Add Resolver -->
<div class="modal fade" id="modalAddResolver" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.dns-resolvers.store') }}" method="POST" class="modal-content bg-body-tertiary">
            @csrf
            <div class="modal-header border-secondary-subtle">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-plus me-2 text-primary"></i>Add DNS Resolver</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Operator / Provider Name</label>
                    <input type="text" name="operator_name" class="form-control" placeholder="e.g. Mobily SA, STC, Zain" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Country Code</label>
                    <input type="text" name="country_code" class="form-control" value="SA" maxlength="10" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Resolver IP (IPv4)</label>
                    <input type="text" name="resolver_ip" class="form-control font-monospace" placeholder="e.g. 8.8.8.8" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Estimated Latency (ms)</label>
                    <input type="number" name="latency_ms" class="form-control" value="20" min="1">
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_working" id="workSw" value="1" checked>
                    <label class="form-check-label small fw-semibold" for="workSw">Resolver active & operational</label>
                </div>
            </div>
            <div class="modal-footer border-secondary-subtle">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary fw-bold">Save Resolver</button>
            </div>
        </form>
    </div>
</div>
@endsection
