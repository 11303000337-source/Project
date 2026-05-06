@extends('layouts.seller')

@section('title', 'Payout Detail')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-1">Payout Detail</h3>
        <p class="text-muted mb-0">Review payout breakdown, order details, and transfer status.</p>
    </div>
    <div>
        <a href="{{ route('seller.payouts') }}" class="btn btn-secondary btn-sm">Back to Payouts</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card p-4">
            <h5 class="mb-3">Payout Summary</h5>
            <div class="mb-2"><strong>Payout ID:</strong> #{{ $payout->seller_payouts_id }}</div>
            <div class="mb-2"><strong>Status:</strong>
                @if($payout->status === 'released')
                    <span class="badge bg-success">Paid</span>
                @elseif($payout->status === 'pending')
                    <span class="badge bg-warning text-dark">Pending</span>
                @else
                    <span class="badge bg-secondary">{{ ucfirst($payout->status) }}</span>
                @endif
            </div>
            <div class="mb-2"><strong>Date:</strong> {{ $payout->created_at ? \Carbon\Carbon::parse($payout->created_at)->format('d/m/Y') : 'N/A' }}</div>
            <div class="mb-2"><strong>Transfer Date:</strong> {{ $payout->released_at ? \Carbon\Carbon::parse($payout->released_at)->format('d/m/Y') : 'N/A' }}</div>
            <hr />
            <div class="mb-2"><strong>Gross Amount:</strong> Nu. {{ number_format($payout->gross_amount, 2) }}</div>
            <div class="mb-2"><strong>Commission:</strong> Nu. {{ number_format($payout->commission_amount, 2) }}</div>
            <div class="mb-2"><strong>Net Amount:</strong> Nu. {{ number_format($payout->net_amount, 2) }}</div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card p-4">
            <h5 class="mb-3">Order & Customer</h5>
            <div class="mb-2"><strong>Order Number:</strong> {{ $payout->order_number ?? 'N/A' }}</div>
            <div class="mb-2"><strong>Order Date:</strong> {{ $payout->order_date ? \Carbon\Carbon::parse($payout->order_date)->format('d/m/Y') : 'N/A' }}</div>
            <div class="mb-2"><strong>Order Total:</strong> Nu. {{ number_format($payout->order_total ?? 0, 2) }}</div>
            <div class="mb-2"><strong>Payment Status:</strong> {{ ucfirst($payout->payment_status ?? 'N/A') }}</div>
            <div class="mb-2"><strong>Delivery Method:</strong> {{ ucfirst($payout->delivery_method ?? 'N/A') }}</div>
            <hr />
            <div class="mb-2"><strong>Customer:</strong> {{ trim(($payout->customer_first_name ?? '') . ' ' . ($payout->customer_last_name ?? '')) ?: 'N/A' }}</div>
            <div class="mb-2"><strong>Email:</strong> {{ $payout->customer_email ?? 'N/A' }}</div>
        </div>
    </div>
</div>

<div class="card mt-4 p-4">
    <h5 class="mb-3">Item & Payout Breakdown</h5>
    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="text-muted">Item</div>
            <div>{{ $payout->item_name ?? 'N/A' }}</div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="text-muted">Quantity</div>
            <div>{{ $payout->quantity ?? 'N/A' }}</div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="text-muted">Unit Price</div>
            <div>Nu. {{ number_format($payout->unit_price ?? 0, 2) }}</div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="text-muted">Line Total</div>
            <div>Nu. {{ number_format($payout->line_total ?? 0, 2) }}</div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="text-muted">Tracking Charge</div>
            <div>Nu. {{ number_format($payout->tracking_charge ?? 0, 2) }}</div>
        </div>
    </div>
</div>
@endsection