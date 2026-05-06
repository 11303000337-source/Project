@extends('layouts.seller')

@section('title', 'Customer Detail')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3>{{ $customer->first_name ?? 'Customer' }} {{ $customer->last_name ?? '' }}</h3>
        <p class="text-muted mb-0">Customer profile and order history for your store.</p>
    </div>
    <div>
        <a href="{{ route('seller.members') }}" class="btn btn-outline-secondary btn-sm">Back to Buyers</a>
    </div>
</div>

<div class="row gy-4">
    <div class="col-lg-4">
        <div class="card p-3 mb-3">
            <h5>Customer Summary</h5>
            <p class="mb-2"><strong>Name:</strong> {{ $customer->first_name }} {{ $customer->last_name }}</p>
            <p class="mb-2"><strong>Email:</strong> {{ $customer->email }}</p>
            <p class="mb-2"><strong>Phone:</strong> {{ $customer->phone ?? '-' }}</p>
            <p class="mb-2"><strong>Joined:</strong> {{ \Carbon\Carbon::parse($customer->created_at)->format('d M Y') }}</p>
            <p class="mb-2"><strong>First purchase:</strong> {{ \Carbon\Carbon::parse($firstPurchaseDate)->format('d M Y') }}</p>
            <p class="mb-2"><strong>Last order:</strong> {{ \Carbon\Carbon::parse($lastOrderDate)->format('d M Y') }}</p>
            <p class="mb-2"><strong>Status:</strong> {{ $activityStatus }}</p>
            <p class="mb-2"><strong>Total spent:</strong> Nu. {{ number_format($totalSpent, 2) }}</p>
            <p class="mb-2"><strong>Orders:</strong> {{ $orderCount }}</p>
        </div>
        <div class="card p-3">
            <h5>Communication</h5>
            <p class="text-muted mb-3">Messaging is not enabled in this release. Use the admin support channel for customer follow-up.</p>
            <button class="btn btn-outline-secondary btn-sm w-100" disabled>Message customer</button>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card mb-3 p-3">
            <h5>Purchase History</h5>
            @if($customerOrders->isEmpty())
                <p class="mb-0 text-muted">No order history for this customer.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Order</th>
                                <th>Item</th>
                                <th>Status</th>
                                <th>Qty</th>
                                <th>Amount</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($customerOrders as $order)
                                <tr>
                                    <td>{{ $order->order_number }}</td>
                                    <td>{{ $order->item_name }}</td>
                                    <td>{{ ucfirst($order->fulfillment_status) }}</td>
                                    <td>{{ $order->quantity }}</td>
                                    <td>Nu. {{ number_format($order->line_total, 2) }}</td>
                                    <td>{{ \Carbon\Carbon::parse($order->created_at)->format('d/m/Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="card p-3">
            <h5>Customer Reviews</h5>
            @if($customerReviews->isEmpty())
                <p class="mb-0 text-muted">This customer has not left any reviews for your items.</p>
            @else
                @foreach($customerReviews as $review)
                    <div class="border-bottom pb-3 mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <strong>{{ $review->item_name }}</strong>
                                <div class="text-muted small">Rating: {{ number_format($review->rating, 1) }}/5</div>
                            </div>
                            <small class="text-muted">{{ \Carbon\Carbon::parse($review->created_at)->format('d M Y') }}</small>
                        </div>
                        <p class="mb-1">{{ $review->comment }}</p>
                        <span class="badge bg-info text-dark">Review ID: {{ $review->reviews_id }}</span>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</div>
@endsection