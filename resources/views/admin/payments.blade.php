@extends('layouts.admin')

@section('title', 'Payments Dashboard')

@section('content')
<div class="container-fluid">
    <div class="row g-3 mb-4">
        <div class="col-12">
            <h4 class="mb-3">Payments & Revenue</h4>
        </div>

        <div class="col-md-3">
            <div class="card p-3" style="border-left: 4px solid #28a745;">
                <div class="small text-muted">Total Revenue</div>
                <div class="h4 mb-0">Nu. {{ number_format($totalRevenue, 2) }}</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3" style="border-left: 4px solid #007bff;">
                <div class="small text-muted">Today Revenue</div>
                <div class="h4 mb-0">Nu. {{ number_format($todayRevenue, 2) }}</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3" style="border-left: 4px solid #ffc107;">
                <div class="small text-muted">Monthly Revenue</div>
                <div class="h4 mb-0">Nu. {{ number_format($monthlyRevenue, 2) }}</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3" style="border-left: 4px solid #6f42c1;">
                <div class="small text-muted">Platform Commission</div>
                <div class="h4 mb-0">Nu. {{ number_format($platformCommission, 2) }}</div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card p-3">
                <div class="small text-muted">Pending</div>
                <div class="h4 mb-0 text-warning">{{ number_format($pendingPayments) }}</div>
                <div class="small text-muted">Including COD not delivered</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3" style="border-left: 4px solid #28a745;">
                <div class="small text-muted">Paid</div>
                <div class="h4 mb-0 text-success">{{ number_format($paidPayments) }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3" style="border-left: 4px solid #dc3545;">
                <div class="small text-muted">Failed</div>
                <div class="h4 mb-0 text-danger">{{ number_format($failedPayments) }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3" style="border-left: 4px solid #17a2b8;">
                <div class="small text-muted">Refunded</div>
                <div class="h4 mb-0 text-info">{{ number_format($refundedPayments) }}</div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Transaction List</h5>
            <div class="d-flex gap-2">
                <input id="paymentsSearch" class="form-control form-control-sm" placeholder="Search by Transaction ID, Order ID, Customer or Date" style="min-width:220px;" />
                <select id="paymentsStatus" class="form-select form-select-sm">
                    <option value="all">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="paid">Paid</option>
                    <option value="failed">Failed</option>
                    <option value="refunded">Refunded</option>
                </select>
                <select id="paymentsMethod" class="form-select form-select-sm">
                    <option value="all">All Methods</option>
                    <option value="cod">COD</option>
                    <option value="mbob">mBoB</option>
                    <option value="bank_transfer">Bank Transfer</option>
                    
                </select>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="paymentsTable" class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Transaction ID</th>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Payment Method</th>
                            <th>Proof</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentPayments as $payment)
                            @php
                                $orderNumber = $payment->order_number ?? '—';
                                $customerName = trim(($payment->customer_name ?? '') ?: '—');
                                $amount = number_format($payment->amount, 2);
                                $method = $payment->payment_method;
                                $methodLabel = $method === 'cash' ? 'COD' : ucfirst(str_replace('_', ' ', $method));
                                $isCod = $method === 'cash';
                                $delivered = strtolower($payment->fulfillment_status ?? '') === 'delivered';
                                $isRefunded = strtolower($payment->status ?? '') === 'refunded' || strtolower($payment->order_status ?? '') === 'cancelled';
                                if ($isRefunded) {
                                    $statusLabel = 'Refunded';
                                    $badgeClass = 'bg-info';
                                } elseif ($isCod && ! $delivered) {
                                    $statusLabel = 'Pending (Cash on Delivery)';
                                    $badgeClass = 'bg-warning text-dark';
                                } elseif ($isCod && $delivered) {
                                    $statusLabel = 'Paid';
                                    $badgeClass = 'bg-success';
                                } elseif (strtolower($payment->status ?? '') === 'verified') {
                                    $statusLabel = 'Paid';
                                    $badgeClass = 'bg-success';
                                } elseif (strtolower($payment->status ?? '') === 'submitted') {
                                    $statusLabel = 'Pending';
                                    $badgeClass = 'bg-warning text-dark';
                                } elseif (strtolower($payment->status ?? '') === 'rejected') {
                                    $statusLabel = 'Failed';
                                    $badgeClass = 'bg-danger';
                                } else {
                                    $statusLabel = ucfirst(strtolower($payment->status ?? 'pending'));
                                    $badgeClass = 'bg-secondary';
                                }
                            @endphp
                            <tr data-status="{{ strtolower(strpos($statusLabel, 'pending') !== false ? 'pending' : (strpos($statusLabel, 'paid') !== false ? 'paid' : strtolower($statusLabel))) }}" data-method="{{ $isCod ? 'cod' : $method }}">
                                <td>{{ $payment->payment_reference ?? 'PMT-' . $payment->payments_id }}</td>
                                <td>
                                    @if(!empty($payment->order_id))
                                        <a href="{{ route('admin.orders.show', $payment->order_id) }}">{{ $orderNumber }}</a>
                                    @else
                                        {{ $orderNumber }}
                                    @endif
                                </td>
                                <td>{{ $customerName }}</td>
                                <td>Nu. {{ $amount }}</td>
                                <td>{{ $methodLabel }}</td>
                                <td>
                                    @if(!empty($payment->payment_screenshot))
                                        <a href="{{ asset('storage/' . $payment->payment_screenshot) }}" target="_blank" class="btn btn-sm btn-outline-primary">View</a>
                                    @else
                                        <span class="text-muted">No proof</span>
                                    @endif
                                </td>
                                <td><span class="badge {{ $badgeClass }}">{{ $statusLabel }}</span></td>
                                <td>{{ \Carbon\Carbon::parse($payment->created_at)->format('d/m/Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-light">
            <h5 class="mb-0">Refunds</h5>
            <div class="small text-muted">Recently refunded payments and refund details</div>
        </div>
        <div class="card-body">
            @if($refundPayments->isEmpty())
                <div class="text-muted">No refunded payments found.</div>
            @else
                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Transaction</th>
                                <th>Order</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Refund Date</th>
                                <th>Reason</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($refundPayments as $refund)
                                @php
                                    $method = $refund->payment_method;
                                    $methodLabel = $method === 'cash' ? 'COD' : ucfirst(str_replace('_', ' ', $method));
                                    $refundDate = !empty($refund->order_refunded_at) ? $refund->order_refunded_at : $refund->refund_date;
                                @endphp
                                <tr>
                                    <td>{{ $refund->payment_reference ?? 'PMT-' . $refund->payments_id }}</td>
                                    <td>
                                        @if(!empty($refund->order_id))
                                            <a href="{{ route('admin.orders.show', $refund->order_id) }}">{{ $refund->order_number }}</a>
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td>{{ trim(($refund->customer_name ?? '') ?: '—') }}</td>
                                    <td>Nu. {{ number_format($refund->amount, 2) }}</td>
                                    <td>{{ $methodLabel }}</td>
                                    <td>{{ $refundDate ? \Carbon\Carbon::parse($refundDate)->format('d/m/Y H:i') : 'Not recorded' }}</td>
                                    <td>{{ $refund->refund_reason ?? 'Not recorded' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    (function () {
        const searchEl = document.getElementById('paymentsSearch');
        const statusEl = document.getElementById('paymentsStatus');
        const methodEl = document.getElementById('paymentsMethod');
        const table = document.getElementById('paymentsTable');
        if (!table) return;

        const tbody = table.tBodies[0];

        function normalizeText(value) {
            return (value || '').toString().toLowerCase();
        }

        function applyFilter() {
            const query = normalizeText(searchEl ? searchEl.value : '');
            const status = statusEl ? statusEl.value : 'all';
            const method = methodEl ? methodEl.value : 'all';

            for (const row of tbody.rows) {
                const cells = row.cells;
                const transactionId = normalizeText(cells[0]?.innerText);
                const orderId = normalizeText(cells[1]?.innerText);
                const customer = normalizeText(cells[2]?.innerText);
                const date = normalizeText(cells[6]?.innerText);
                const rowStatus = normalizeText(row.getAttribute('data-status')) || 'all';
                const rowMethod = normalizeText(row.getAttribute('data-method')) || 'all';

                const matchesSearch = !query || [transactionId, orderId, customer, date].some(value => value.indexOf(query) !== -1);
                const matchesStatus = status === 'all' || rowStatus === status;
                const matchesMethod = method === 'all' || rowMethod === method;
                row.style.display = matchesSearch && matchesStatus && matchesMethod ? '' : 'none';
            }
        }

        if (searchEl) searchEl.addEventListener('input', applyFilter);
        if (statusEl) statusEl.addEventListener('change', applyFilter);
        if (methodEl) methodEl.addEventListener('change', applyFilter);
    })();
</script>

@endsection
