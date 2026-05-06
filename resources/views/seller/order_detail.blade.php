@extends('layouts.seller')

@section('title', 'Order Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-0">Order Details</h3>
        <p class="text-muted mb-0">Order #{{ $orderItem->order_number }}</p>
    </div>
    <a href="{{ route('seller.orders') }}" class="btn btn-outline-secondary">← Back to Orders</a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Order Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Order Date</h6>
                        <p>{{ \Carbon\Carbon::parse($orderItem->order_date)->format('d M Y, H:i') }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6>Order Status</h6>
                        <span class="badge bg-{{ strtolower($orderItem->order_status) === 'delivered' ? 'success' : (in_array(strtolower($orderItem->order_status), ['placed', 'processing']) ? 'warning' : (strtolower($orderItem->order_status) === 'shipped' ? 'info' : 'secondary')) }}">
                            {{ ucfirst($orderItem->order_status) }}
                        </span>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-6">
                        <h6>Delivery Method</h6>
                        <p>{{ ucfirst(str_replace('_', ' ', $orderItem->delivery_method)) }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6>Tracking Charge</h6>
                        <p>Nu. {{ number_format($orderItem->tracking_charge, 2) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Product Details</h5>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center">
                    @if($orderItem->image_path)
                        <img src="{{ asset('storage/' . $orderItem->image_path) }}" alt="{{ $orderItem->item_name }}" class="img-thumbnail me-3" style="width: 80px; height: 80px; object-fit: cover;">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center me-3" style="width: 80px; height: 80px; border-radius: 8px;">
                            <i class="fas fa-image text-muted"></i>
                        </div>
                    @endif
                    <div class="flex-grow-1">
                        <h6 class="mb-1">{{ $orderItem->item_name }}</h6>
                        <p class="text-muted mb-1">Quantity: {{ $orderItem->quantity }}</p>
                        <p class="mb-0">
                            <strong>Unit Price: Nu. {{ number_format($orderItem->unit_price, 2) }}</strong>
                        </p>
                        <p class="mb-0">
                            <strong>Total: Nu. {{ number_format($orderItem->line_total, 2) }}</strong>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        @if($deliveryTracking)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Delivery Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Status</h6>
                        <span class="badge bg-primary">{{ ucfirst(str_replace('_', ' ', $deliveryTracking->status)) }}</span>
                    </div>
                    <div class="col-md-6">
                        <h6>Driver</h6>
                        <p>{{ $deliveryTracking->driver_name ?? 'Not assigned' }}</p>
                    </div>
                </div>
                @if($deliveryTracking->vehicle_number)
                <div class="row mt-2">
                    <div class="col-md-6">
                        <h6>Vehicle</h6>
                        <p>{{ $deliveryTracking->vehicle_number }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
        @endif
    </div>

    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Customer Information</h5>
            </div>
            <div class="card-body">
                <h6>{{ $orderItem->first_name }} {{ $orderItem->last_name }}</h6>
                <p class="text-muted mb-1">{{ $orderItem->email }}</p>
                <p class="text-muted mb-0">{{ $orderItem->phone }}</p>
            </div>
        </div>

        @if($payment)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Payment Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6">
                        <small class="text-muted">Gross Amount</small>
                        <p class="mb-1">Nu. {{ number_format($payment->gross_amount, 2) }}</p>
                    </div>
                    <div class="col-6">
                        <small class="text-muted">Commission (15%)</small>
                        <p class="mb-1">Nu. {{ number_format($payment->commission_amount, 2) }}</p>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-6">
                        <small class="text-muted">You Receive</small>
                        <p class="mb-0"><strong>Nu. {{ number_format($payment->net_amount, 2) }}</strong></p>
                    </div>
                    <div class="col-6">
                        <small class="text-muted">Status</small>
                        <p class="mb-0">
                            <span class="badge bg-{{ $payment->status === 'released' ? 'success' : 'warning' }}">
                                {{ ucfirst($payment->status) }}
                            </span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection