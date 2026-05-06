@extends('layouts.admin')

@section('title', 'Seller Payouts')

@section('content')
<div class="container-fluid">
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card p-3 text-center" style="border-left: 4px solid #28a745;">
                <div class="h4 mb-1 text-success">Nu. {{ number_format($totalGross ?? 0, 2) }}</div>
                <div class="small text-muted">Total Seller Earnings</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 text-center" style="border-left: 4px solid #ffc107;">
                <div class="h4 mb-1 text-warning">{{ $pendingRequests ?? 0 }}</div>
                <div class="small text-muted">Pending Payouts</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 text-center" style="border-left: 4px solid #007bff;">
                <div class="h4 mb-1 text-primary">{{ $releasedRequests ?? 0 }}</div>
                <div class="small text-muted">Completed Payouts</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 text-center" style="border-left: 4px solid #6f42c1;">
                <div class="h4 mb-1 text-info">Nu. {{ number_format($totalCommission ?? 0, 2) }}</div>
                <div class="small text-muted">Platform Commission</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3 gap-2 flex-wrap">
                <input id="payoutsSearch" value="{{ $search ?? '' }}" class="form-control form-control-sm" placeholder="Search payout ID, order, seller, or contact" style="min-width:260px;" />
                <select id="payoutsFilter" class="form-select form-select-sm" style="max-width:180px;">
                    <option value="all"{{ ($statusFilter ?? 'all') === 'all' ? ' selected' : '' }}>All Status</option>
                    <option value="pending"{{ ($statusFilter ?? '') === 'pending' ? ' selected' : '' }}>Pending</option>
                    <option value="processing"{{ ($statusFilter ?? '') === 'processing' ? ' selected' : '' }}>Processing</option>
                    <option value="released"{{ ($statusFilter ?? '') === 'released' ? ' selected' : '' }}>Released</option>
                    <option value="rejected"{{ ($statusFilter ?? '') === 'rejected' ? ' selected' : '' }}>Rejected</option>
                </select>
            </div>

            <div class="table-responsive">
                <table id="payoutsTable" class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Seller</th>
                            <th class="text-end">Earnings</th>
                            <th class="text-end">Commission</th>
                            <th class="text-end">Net Payable</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payouts as $payout)
                            @php
                                $orderStatus = strtolower($payout->order_status ?? 'unknown');
                                $status = strtolower($payout->status ?? 'pending');
                                $statusClass = $status === 'released' ? 'bg-success' : ($status === 'processing' ? 'bg-info text-dark' : ($status === 'rejected' ? 'bg-danger' : 'bg-warning text-dark'));
                                $contact = trim(($payout->seller_phone ?? '') . ' ' . ($payout->seller_email ?? ''));
                            @endphp
                            <tr data-status="{{ $status }}" data-search="{{ strtolower($payout->seller_name . ' ' . $payout->seller_email . ' ' . $payout->seller_phone . ' ' . $payout->payout_id . ' ' . ($payout->order_number ?? '')) }}">
                                <td>
                                    <div class="fw-semibold">{{ $payout->seller_name ?? 'Seller #' . $payout->seller_id }}</div>
                                    <div class="small text-muted">ID: {{ $payout->seller_id }}</div>
                                </td>
                                <td class="text-end">Nu. {{ number_format($payout->gross_amount, 2) }}</td>
                                <td class="text-end">Nu. {{ number_format($payout->commission_amount, 2) }}</td>
                                <td class="text-end text-success fw-semibold">Nu. {{ number_format($payout->net_amount, 2) }}</td>
                                <td><span class="badge {{ $statusClass }}">{{ ucfirst($status) }}</span></td>
                                <td class="text-nowrap">
                                    <button class="btn btn-sm btn-outline-info me-1" onclick="viewPayoutDetails({{ $payout->payout_id }})">
                                        <i class="fas fa-eye"></i> View
                                    </button>
                                    @if($status === 'pending')
                                        <form method="POST" action="{{ route('admin.payouts.process', ['id' => $payout->payout_id]) }}" style="display:inline; margin-right:4px;">
                                            @csrf
                                            <button class="btn btn-sm btn-outline-primary" title="Approve Payout">
                                                <i class="fas fa-check"></i> Approve
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.payouts.reject', ['id' => $payout->payout_id]) }}" style="display:inline;">
                                            @csrf
                                            <button class="btn btn-sm btn-outline-danger" title="Reject Payout">
                                                <i class="fas fa-times"></i> Reject
                                            </button>
                                        </form>
                                    @elseif($status === 'processing')
                                        <form method="POST" action="{{ route('admin.payouts.release', ['id' => $payout->payout_id]) }}" style="display:inline; margin-right:4px;">
                                            @csrf
                                            <button class="btn btn-sm btn-success" title="Mark as Paid">
                                                <i class="fas fa-money-bill-wave"></i> Paid
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.payouts.reject', ['id' => $payout->payout_id]) }}" style="display:inline;">
                                            @csrf
                                            <button class="btn btn-sm btn-outline-danger" title="Reject Payout">
                                                <i class="fas fa-times"></i> Reject
                                            </button>
                                        </form>
                                    @elseif($status === 'released')
                                        <button class="btn btn-sm btn-outline-success" disabled>
                                            <i class="fas fa-check-circle"></i> Paid
                                        </button>
                                    @else
                                        <button class="btn btn-sm btn-outline-secondary" disabled>{{ ucfirst($status) }}</button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">No payout requests found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Payout Details Modal -->
    <div class="modal fade" id="payoutDetailsModal" tabindex="-1" aria-labelledby="payoutDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="payoutDetailsModalLabel">Payout Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="payoutDetailsContent">
                    <!-- Content will be loaded here -->
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        const searchEl = document.getElementById('payoutsSearch');
        const filterEl = document.getElementById('payoutsFilter');
        const table = document.getElementById('payoutsTable');
        if (!table) return;
        const rows = Array.from(table.tBodies[0].rows);

        function normalize(value) {
            return (value || '').toString().toLowerCase();
        }

        function updateRows() {
            const query = normalize(searchEl.value);
            const status = filterEl.value;

            rows.forEach(row => {
                const rowStatus = normalize(row.getAttribute('data-status'));
                const rowSearch = normalize(row.getAttribute('data-search'));
                const matchStatus = status === 'all' || status === rowStatus;
                const matchSearch = !query || rowSearch.indexOf(query) !== -1;
                row.style.display = matchStatus && matchSearch ? '' : 'none';
            });
        }

        searchEl.addEventListener('input', updateRows);
        filterEl.addEventListener('change', updateRows);

        // Payout details modal
        window.viewPayoutDetails = function(payoutId) {
            const modal = new bootstrap.Modal(document.getElementById('payoutDetailsModal'));
            const content = document.getElementById('payoutDetailsContent');
            const detailsUrlTemplate = '{{ route('admin.payouts.details', ['id' => 'PAYOUT_ID_PLACEHOLDER']) }}';
            const url = detailsUrlTemplate.replace('PAYOUT_ID_PLACEHOLDER', encodeURIComponent(payoutId));

            // Show loading
            content.innerHTML = '<div class="text-center"><div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div></div>';

            modal.show();

            // Fetch payout details
            fetch(url, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    return response.text().then(text => {
                        throw new Error(`Server returned ${response.status}: ${text}`);
                    });
                }
                return response.json();
            })
            .then(data => {
                if (data.error) {
                    content.innerHTML = '<div class="alert alert-danger">Error: ' + data.error + '</div>';
                    return;
                }

                const payout = data.payout;
                const totals = data.seller_totals;
                const bankInfo = data.bank_info || 'Not provided';
                const walletInfo = data.wallet_info || 'Not provided';

                content.innerHTML = `
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="border-bottom pb-2 mb-3">Seller Details</h6>
                            <p><strong>Name:</strong> ${payout.seller_name || 'Seller #' + payout.seller_id}</p>
                            <p><strong>ID:</strong> ${payout.seller_id}</p>
                            <p><strong>Bank / Wallet Info:</strong></p>
                            <p class="mb-1"><strong>Bank:</strong> ${bankInfo}</p>
                            <p><strong>Wallet:</strong> ${walletInfo}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="border-bottom pb-2 mb-3">Earnings Breakdown</h6>
                            <p><strong>Total Sales:</strong> Nu. ${parseFloat(totals.total_gross || 0).toFixed(2)}</p>
                            <p><strong>Commission:</strong> Nu. ${parseFloat(totals.total_commission || 0).toFixed(2)}</p>
                            <p><strong>Net Amount:</strong> <span class="text-success fw-semibold">Nu. ${parseFloat(totals.total_net || 0).toFixed(2)}</span></p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <h6 class="border-bottom pb-2 mb-3">Order Link</h6>
                        ${payout.order_number ? `<a href="/admin/orders?search=${payout.order_number}" class="btn btn-sm btn-outline-primary" target="_blank">View related orders</a>` : '<span class="text-muted">No related order available</span>'}
                    </div>
                `;
            })
            .catch(error => {
                console.error('Error fetching payout details:', error);
                content.innerHTML = '<div class="alert alert-danger">Error loading payout details. Please try again.</div>';
            });
        };
    })();
</script>
@endsection
