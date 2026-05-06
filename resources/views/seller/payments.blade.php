@extends('layouts.seller')

@section('title', 'Payments & Earnings')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Payments & Earnings</h3>
    <form method="POST" action="{{ route('seller.payments.request-early-payout') }}" class="d-inline">
        @csrf
        <button type="submit" class="btn btn-sm btn-outline-primary">Request Early Payout</button>
    </form>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card p-3">
            <h6 class="text-muted">Available Balance</h6>
            <h3>Nu. {{ number_format($availableBalance ?? 0, 2) }}</h3>
            <small class="text-muted">Ready for withdrawal</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <h6 class="text-muted">Next Payout</h6>
            <h3>{{ $nextPayoutDate ?? 'N/A' }}</h3>
            <small class="text-muted">Automatic payout date</small>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-3">
            <div class="d-flex justify-content-between">
                <div>
                    <h6 class="text-muted">Statement</h6>
                    <p class="text-muted mb-0">Latest 30 days</p>
                </div>
                <a href="{{ route('seller.payments.download-statement') }}" class="btn btn-sm btn-outline-secondary">Download Statement</a>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Amount</th>
                    <th>Fee (15%)</th>
                    <th>You Receive</th>
                    <th>Refund</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                    <tr>
                        <td>{{ $payment->order_date ? \Carbon\Carbon::parse($payment->order_date)->format('d M Y') : '-' }}</td>
                        <td>{{ $payment->order_number }}</td>
                        <td>{{ $payment->customer_name ?? '-' }}</td>
                        <td>Nu. {{ number_format($payment->gross_amount, 2) }}</td>
                        <td>Nu. {{ number_format($payment->commission_amount, 2) }}</td>
                        <td>Nu. {{ number_format($payment->net_amount, 2) }}</td>
                        <td>
                            @php
                                // Simple refund logic - check if order was cancelled
                                $refundStatus = 'None';
                                if (strtolower($payment->order_status) === 'cancelled') {
                                    $refundStatus = 'Full';
                                }
                            @endphp
                            <span class="badge bg-{{ $refundStatus === 'None' ? 'success' : ($refundStatus === 'Partial' ? 'warning' : 'danger') }}">
                                {{ $refundStatus }}
                            </span>
                        </td>
                        <td>
                            @php
                                $status = strtolower($payment->status);
                                $badgeClass = 'bg-secondary';
                                $label = ucfirst($status);
                                
                                if ($status === 'pending') {
                                    $badgeClass = 'bg-warning text-dark';
                                    $label = 'Pending';
                                } elseif ($status === 'processing') {
                                    $badgeClass = 'bg-info';
                                    $label = 'Processing';
                                } elseif ($status === 'released') {
                                    $badgeClass = 'bg-success';
                                    $label = 'Paid';
                                } elseif ($status === 'on_hold') {
                                    $badgeClass = 'bg-danger';
                                    $label = 'On Hold';
                                } elseif ($status === 'refunded') {
                                    $badgeClass = 'bg-secondary';
                                    $label = 'Refunded';
                                }
                            @endphp
                            <span class="badge {{ $badgeClass }}">{{ $label }}</span>
                        </td>
                        <td>
                            <a href="{{ route('seller.order.detail', ['orderItemId' => $payment->order_item_id]) }}" class="btn btn-sm btn-outline-info">
                                👁️ View Order
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center">No payments yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection