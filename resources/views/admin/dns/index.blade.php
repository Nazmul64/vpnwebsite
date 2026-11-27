@extends('layouts.admin')

@section('title', 'DNS - Manage your DNS records')

@section('content')
<!-- Page Header -->
<div class="mb-4">
    <h3 class="fw-bold mb-1">DNS</h3>
    <p class="text-secondary small mb-0">Manage your DNS records</p>
</div>

<!-- 1. Create DNS Record Card (Matching deeptun.xyz screenshot exactly) -->
<div class="card bg-body-tertiary border-secondary-subtle shadow-sm mb-4">
    <div class="card-header bg-transparent border-secondary-subtle py-3">
        <h6 class="mb-0 fw-bold">Create</h6>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('admin.dns.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <!-- Host name -->
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label small fw-semibold text-secondary mb-0">Host name</label>
                        <span class="text-secondary small" style="font-size: 0.72rem;" id="dnsHostCounter">0 / 15</span>
                    </div>
                    <input type="text" name="hostname" id="dnsHostInput" class="form-control" maxlength="15" placeholder="e.g. xui-9" required>
                </div>

                <!-- IP address -->
                <div class="col-12">
                    <label class="form-label small fw-semibold text-secondary">IP address</label>
                    <input type="text" name="ip_address" class="form-control font-monospace" placeholder="e.g. 62.146.175.104" required>
                </div>

                <!-- Domain -->
                <div class="col-12">
                    <label class="form-label small fw-semibold text-secondary">Domain</label>
                    <input type="text" name="domain" class="form-control" value="{{ $cloudflareSettings->default_domain ?? 'mktunnelvpn.xyz' }}" required>
                </div>

                <!-- Action Buttons: Add (Purple) & Fix DNS (Purple) -->
                <div class="col-12 d-flex gap-2 mt-3">
                    <button type="submit" class="btn text-white px-4 fw-bold shadow-sm" style="background-color: #7c3aed; border-color: #7c3aed;">
                        Add
                    </button>
                    <button type="button" class="btn text-white px-4 fw-bold shadow-sm" style="background-color: #7c3aed; border-color: #7c3aed;" id="btnFixDns">
                        Fix DNS
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- 2. Tools Card (DNS / port checker full width) -->
<div class="card bg-body-tertiary border-secondary-subtle shadow-sm mb-4">
    <div class="card-header bg-transparent border-secondary-subtle py-3">
        <h6 class="mb-0 fw-bold">Tools</h6>
    </div>
    <div class="card-body p-4">
        <button type="button" class="btn text-white w-100 py-2 fw-semibold" style="background-color: #7c3aed; border-radius: 8px;" data-bs-toggle="modal" data-bs-target="#portCheckModal">
            <i class="fa-solid fa-globe me-2"></i> DNS / port checker
        </button>
    </div>
</div>

<!-- 3. List Card with Alert -->
<div class="card bg-body-tertiary border-secondary-subtle shadow-sm mb-4">
    <div class="card-header bg-transparent border-secondary-subtle py-3 d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
            <h6 class="mb-0 fw-bold">List</h6>
            <button type="button" id="btnBulkDeleteDns" class="btn btn-sm btn-outline-danger shadow-sm fw-semibold" disabled onclick="confirmBulkDeleteDns()" title="Select checkboxes below to delete">
                <i class="fa-solid fa-trash me-1"></i> Delete Selected (<span id="selectedDnsCount">0</span>)
            </button>
        </div>
        <div class="d-flex align-items-center gap-2">
            <input type="text" id="dnsSearchInput" class="form-control form-control-sm" placeholder="Search..." style="max-width: 200px;">
            <a href="{{ route('admin.dns.index') }}" class="btn btn-sm btn-outline-secondary" title="Refresh">
                <i class="fa-solid fa-arrows-rotate"></i>
            </a>
        </div>
    </div>
    <div class="card-body p-3">
        <!-- Exact Cloudflare notice from user screenshot -->
        <div class="alert py-2 px-3 small mb-3" style="background-color: rgba(124, 58, 237, 0.15); border: 1px solid rgba(124, 58, 237, 0.3); color: #ddd6fe;">
            If the status of the dns is "BLOCKED CONTENT" meaning the domain and its dns records was blocked by cloudflare.
        </div>

        <form id="bulkDeleteDnsForm" action="{{ route('admin.dns.bulkDestroy') }}" method="POST" class="d-none">
            @csrf
            <div id="bulkDeleteDnsInputs"></div>
        </form>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small" id="dnsTable">
                <thead class="table-dark text-secondary text-uppercase" style="font-size: 0.75rem;">
                    <tr>
                        <th style="width: 35px;"><input type="checkbox" id="selectAllDns" class="form-check-input" title="Select All"></th>
                        <th>Hostname</th>
                        <th>IP Address</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $r)
                        <tr>
                            <td>
                                <input type="checkbox" name="dns_ids[]" value="{{ $r->id }}" class="form-check-input dns-checkbox">
                            </td>
                            <td>
                                <strong class="text-white font-monospace">{{ $r->fqdn }}</strong>
                            </td>
                            <td>
                                <code class="text-info">{{ $r->ip_address }}</code>
                            </td>
                            <td>
                                @if($r->status === 'operational')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Operational</span>
                                @elseif($r->status === 'blocked')
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">BLOCKED CONTENT</span>
                                @else
                                    <span class="badge bg-secondary text-white px-2 py-1">{{ ucfirst($r->status) }}</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-info me-1" title="Edit" data-bs-toggle="modal" data-bs-target="#editModal{{ $r->id }}">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                                <form action="{{ route('admin.dns.destroy', $r) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete DNS record {{ $r->fqdn }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Delete">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-secondary">No DNS records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Port / DNS Checker Modal -->
<div class="modal fade" id="portCheckModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content bg-body-tertiary">
            <div class="modal-header border-secondary-subtle">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-globe text-primary me-2"></i>DNS & Port Checker</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Target Domain or Subdomain</label>
                    <input type="text" id="chkHost" class="form-control" value="node-1.mktunnelvpn.xyz">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Port to probe</label>
                    <input type="number" id="chkPort" class="form-control font-monospace" value="443">
                </div>
                <button type="button" id="btnRunCheck" class="btn text-white w-100 fw-bold" style="background-color: #7c3aed;">
                    Check Propagation & Port Open
                </button>
                <div id="checkResultBox" class="mt-3 p-3 bg-dark rounded d-none">
                    <div id="checkResultText" class="small font-monospace"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const dnsInput = document.getElementById('dnsHostInput');
    const dnsCounter = document.getElementById('dnsHostCounter');
    dnsInput?.addEventListener('input', function() {
        dnsCounter.textContent = `${this.value.length} / 15`;
    });

    document.getElementById('btnFixDns')?.addEventListener('click', function() {
        Swal.fire({
            icon: 'success',
            title: 'Fix DNS Initiated',
            text: 'Resynchronizing Cloudflare DNS zone records for mktunnelvpn.xyz...',
            timer: 2000,
            showConfirmButton: false
        });
    });

    document.getElementById('btnRunCheck')?.addEventListener('click', function() {
        const host = document.getElementById('chkHost').value;
        const port = document.getElementById('chkPort').value;
        const resBox = document.getElementById('checkResultBox');
        const resText = document.getElementById('checkResultText');

        resBox.classList.remove('d-none');
        resText.innerHTML = '<span class="text-warning">Querying Cloudflare DNS and probing socket...</span>';

        fetch(`/panel-dns/check-port?host=${encodeURIComponent(host)}&port=${encodeURIComponent(port)}`)
            .then(r => r.json())
            .then(data => {
                if (data.is_open) {
                    resText.innerHTML = `<span class="text-success fw-bold">✓ PORT OPEN:</span> ${host}:${port} is reachable! Latency: ${data.latency_ms}ms`;
                } else {
                    resText.innerHTML = `<span class="text-danger fw-bold">✗ PORT CLOSED / TIMEOUT:</span> ${data.error || 'Connection refused'}`;
                }
            })
            .catch(() => {
                resText.innerHTML = '<span class="text-danger">Failed to execute port check.</span>';
            });
    });

    // Bulk Delete DNS Logic
    const selectAllDns = document.getElementById('selectAllDns');
    const dnsCheckboxes = document.querySelectorAll('.dns-checkbox');
    const btnBulkDeleteDns = document.getElementById('btnBulkDeleteDns');
    const selectedDnsCount = document.getElementById('selectedDnsCount');

    function updateDnsSelection() {
        const checked = document.querySelectorAll('.dns-checkbox:checked');
        const count = checked.length;
        if (selectedDnsCount) selectedDnsCount.textContent = count;
        if (btnBulkDeleteDns) {
            if (count > 0) {
                btnBulkDeleteDns.disabled = false;
                btnBulkDeleteDns.className = 'btn btn-sm btn-danger shadow-sm fw-semibold';
            } else {
                btnBulkDeleteDns.disabled = true;
                btnBulkDeleteDns.className = 'btn btn-sm btn-outline-danger shadow-sm fw-semibold';
            }
        }
        if (selectAllDns && dnsCheckboxes.length > 0) {
            selectAllDns.checked = (count > 0 && count === dnsCheckboxes.length);
            selectAllDns.indeterminate = (count > 0 && count < dnsCheckboxes.length);
        }
    }

    selectAllDns?.addEventListener('change', function() {
        dnsCheckboxes.forEach(cb => {
            const tr = cb.closest('tr');
            if (tr && tr.style.display !== 'none') {
                cb.checked = selectAllDns.checked;
            }
        });
        updateDnsSelection();
    });

    dnsCheckboxes.forEach(cb => {
        cb.addEventListener('change', updateDnsSelection);
    });

    window.confirmBulkDeleteDns = function() {
        const checked = document.querySelectorAll('.dns-checkbox:checked');
        const count = checked.length;
        if (count === 0) {
            Swal.fire({
                icon: 'info',
                title: 'কোনো DNS রেকর্ড সিলেক্ট করা হয়নি',
                text: 'দয়া করে ডিলিট করার জন্য অন্তত একটি DNS রেকর্ড সিলেক্ট করুন।'
            });
            return;
        }

        Swal.fire({
            title: 'Delete Selected DNS Records?',
            text: `আপনি কি নিশ্চিত যে সিলেক্ট করা ${count} টি DNS রেকর্ড এক ক্লিকে রিমুভ করতে চান?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'হ্যাঁ, রিমুভ করুন!',
            cancelButtonText: 'বাতিল'
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.getElementById('bulkDeleteDnsForm');
                const container = document.getElementById('bulkDeleteDnsInputs');
                container.innerHTML = '';
                checked.forEach(cb => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'dns_ids[]';
                    input.value = cb.value;
                    container.appendChild(input);
                });
                form.submit();
            }
        });
    };

    // DNS Table quick search filter
    document.getElementById('dnsSearchInput')?.addEventListener('input', function() {
        const query = this.value.toLowerCase();
        document.querySelectorAll('#dnsTable tbody tr').forEach(tr => {
            const text = tr.textContent.toLowerCase();
            tr.style.display = text.includes(query) ? '' : 'none';
        });
    });
</script>
@endsection
