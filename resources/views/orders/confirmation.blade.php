@extends('layouts.app')

@section('content')
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        background-color: #f5f1ed;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
    }

    .confirmation-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 40px 20px;
    }

    .success-header {
        text-align: center;
        margin-bottom: 40px;
    }

    .success-icon {
        font-size: 5rem;
        margin-bottom: 16px;
    }

    .success-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 8px;
    }

    .success-subtitle {
        color: #6b7280;
        font-size: 1rem;
    }

    .confirmation-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
        margin-bottom: 24px;
    }

    .card-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 14px 0;
        border-bottom: 1px solid #e5e7eb;
        font-size: 0.95rem;
    }

    .detail-row:last-child {
        border-bottom: none;
    }

    .detail-label {
        color: #6b7280;
        font-weight: 500;
    }

    .detail-value {
        color: #1f2937;
        font-weight: 600;
    }

    .order-id {
        background: #eff6ff;
        border: 2px solid #2563eb;
        border-radius: 8px;
        padding: 16px;
        text-align: center;
        margin-bottom: 20px;
    }

    .order-id-label {
        color: #6b7280;
        font-size: 0.9rem;
        margin-bottom: 4px;
    }

    .order-id-value {
        font-size: 1.5rem;
        font-weight: 700;
        color: #2563eb;
        font-family: monospace;
    }

    .item-card {
        display: grid;
        grid-template-columns: 60px 1fr auto;
        gap: 12px;
        align-items: center;
        padding: 12px;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        margin-bottom: 10px;
    }

    .item-image {
        width: 60px;
        height: 60px;
        border-radius: 6px;
        overflow: hidden;
        background: #f3f4f6;
    }

    .item-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .item-info {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .item-name {
        font-weight: 600;
        color: #1f2937;
        font-size: 0.9rem;
    }

    .item-qty {
        color: #6b7280;
        font-size: 0.85rem;
    }

    .item-price {
        font-weight: 600;
        color: #2563eb;
    }

    .timeline {
        margin-top: 20px;
    }

    .timeline-item {
        display: flex;
        gap: 16px;
        padding-bottom: 20px;
        position: relative;
        padding-left: 0;
    }

    .timeline-item:not(:last-child)::after {
        content: '';
        position: absolute;
        left: 16px;
        top: 36px;
        height: calc(100% + 20px);
        width: 2px;
        background: #e5e7eb;
    }

    .timeline-dot {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: white;
        border: 2px solid #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
        position: relative;
        z-index: 1;
    }

    .timeline-dot.completed {
        background: #10b981;
        border-color: #10b981;
        color: white;
    }

    .timeline-dot.active {
        background: #2563eb;
        border-color: #2563eb;
        color: white;
    }

    .timeline-content {
        padding-top: 4px;
    }

    .timeline-title {
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 2px;
    }

    .timeline-desc {
        color: #6b7280;
        font-size: 0.9rem;
    }

    .action-buttons {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-top: 30px;
    }

    @media (max-width: 640px) {
        .action-buttons {
            grid-template-columns: 1fr;
        }
    }

    .btn {
        padding: 14px 24px;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-primary {
        background: linear-gradient(135deg, #3f2a20 0%, #4f3428 100%);
        color: white;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(63, 42, 32, 0.3);
    }

    .btn-secondary {
        background: white;
        color: #3f2a20;
        border: 2px solid #e5e7eb;
    }

    .btn-secondary:hover {
        border-color: #3f2a20;
        background: #faf9f7;
    }

    .info-box {
        background: #eff6ff;
        border-left: 4px solid #2563eb;
        padding: 12px 16px;
        border-radius: 6px;
        margin-bottom: 16px;
        font-size: 0.9rem;
        color: #1e40af;
    }

    .info-box strong {
        display: block;
        margin-bottom: 4px;
    }
</style>

<div class="confirmation-container">
    <!-- Success Header -->
    <div class="success-header">
        <div class="success-icon">✅</div>
        <h1 class="success-title">Order Placed Successfully!</h1>
        <p class="success-subtitle">Your thrift items are on their way to you</p>
    </div>

    @include('orders.partials.stepper', ['step' => 5])

    <!-- Order Details -->
    <div class="confirmation-card">
        <div class="order-id">
            <div class="order-id-label">Order Number</div>
            <div class="order-id-value">{{ $order->order_number }}</div>
        </div>

        <div class="detail-row">
            <span class="detail-label">Order Date</span>
            <span class="detail-value">{{ \Carbon\Carbon::parse($order->created_at)->format('M d, Y • h:i A') }}</span>
        </div>

        <div class="detail-row">
            <span class="detail-label">Total Amount</span>
            <span class="detail-value" style="color: #2563eb; font-size: 1.1rem;">Nu. {{ number_format($order->total_amount, 2) }}</span>
        </div>

        <div class="detail-row">
            <span class="detail-label">Payment Status</span>
            <span class="detail-value">
                @if($order->payment_status === 'pending')
                    <span style="background: #fef3c7; color: #92400e; padding: 4px 12px; border-radius: 20px; font-size: 0.85rem;">Pending</span>
                @elseif($order->payment_status === 'paid')
                    <span style="background: #dcfce7; color: #15803d; padding: 4px 12px; border-radius: 20px; font-size: 0.85rem;">Paid</span>
                @elseif($order->payment_status === 'failed')
                    <span style="background: #fee2e2; color: #991b1b; padding: 4px 12px; border-radius: 20px; font-size: 0.85rem;">Failed</span>
                @else
                    <span style="background: #e5e7eb; color: #374151; padding: 4px 12px; border-radius: 20px; font-size: 0.85rem;">{{ ucfirst($order->payment_status) }}</span>
                @endif
            </span>
        </div>

        <div class="detail-row">
            <span class="detail-label">Shipping Method</span>
            <span class="detail-value">
                @if($order->delivery_method === 'platform_delivery')
                    🚚 Platform Delivery
                @else
                    🏪 Self Pickup
                @endif
            </span>
        </div>
    </div>

    <!-- Order Items -->
    <div class="confirmation-card">
        <div class="card-title">📦 Order Items</div>

        @foreach($orderItems as $item)
            <div class="item-card">
                <div class="item-image">
                    <img src="{{ $item->image_url }}" alt="{{ $item->name }}">
                </div>
                <div class="item-info">
                    <div class="item-name">{{ $item->name }}</div>
                    <div class="item-qty">Quantity: {{ $item->quantity }} × Nu. {{ number_format($item->unit_price, 2) }}</div>
                </div>
                <div class="item-price">Nu. {{ number_format($item->quantity * $item->unit_price, 2) }}</div>
            </div>
        @endforeach
    </div>

    <!-- Delivery Information -->
    <div class="confirmation-card">
        <div class="card-title">📍 Delivery Information</div>

        <div class="detail-row">
            <span class="detail-label">Recipient</span>
            <span class="detail-value">{{ $order->first_name }} {{ $order->last_name }}</span>
        </div>

        <div class="detail-row">
            <span class="detail-label">Phone</span>
            <span class="detail-value">{{ $order->phone_number }}</span>
        </div>

        <div class="detail-row">
            <span class="detail-label">Email</span>
            <span class="detail-value">{{ $order->email_address }}</span>
        </div>

        <div class="detail-row">
            <span class="detail-label">Location</span>
            <span class="detail-value">{{ $dzongkhagName }}, {{ $order->gewog }}</span>
        </div>

        <div class="detail-row">
            <span class="detail-label">Address</span>
            <span class="detail-value">{{ $order->full_address }}</span>
        </div>

        @if($order->delivery_method === 'self_pickup' && $order->pickup_date)
            <div class="detail-row">
                <span class="detail-label">Pickup Date</span>
                <span class="detail-value">{{ \Carbon\Carbon::parse($order->pickup_date)->format('M d, Y') }}</span>
            </div>
        @endif
    </div>

    <!-- Delivery Status Timeline -->
    <div class="confirmation-card">
        <div class="card-title">🚚 Delivery Status</div>

        <div class="timeline">
            <div class="timeline-item">
                <div class="timeline-dot completed">✓</div>
                <div class="timeline-content">
                    <div class="timeline-title">Order Placed</div>
                    <div class="timeline-desc">{{ \Carbon\Carbon::parse($order->created_at)->format('M d, Y • h:i A') }}</div>
                </div>
            </div>

            <div class="timeline-item">
                <div class="timeline-dot active">📦</div>
                <div class="timeline-content">
                    <div class="timeline-title">Processing</div>
                    <div class="timeline-desc">We're preparing your order for shipment</div>
                </div>
            </div>

            <div class="timeline-item">
                <div class="timeline-dot">🚚</div>
                <div class="timeline-content">
                    <div class="timeline-title">In Transit</div>
                    <div class="timeline-desc">
                        @if($order->delivery_method === 'platform_delivery')
                            Driver will be assigned and will be on their way
                        @else
                            Ready for pickup
                        @endif
                    </div>
                </div>
            </div>

            <div class="timeline-item">
                <div class="timeline-dot">📬</div>
                <div class="timeline-content">
                    <div class="timeline-title">
                        @if($order->delivery_method === 'platform_delivery')
                            Delivered
                        @else
                            Picked Up
                        @endif
                    </div>
                    <div class="timeline-desc">
                        @if($order->delivery_method === 'platform_delivery')
                            Your order will arrive within 3-5 business days
                        @else
                            Items ready for collection
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="info-box" style="margin-top: 20px;">
            <strong>💡 Order Tracking:</strong><br>
            You can track your order anytime using the order number {{ $order->order_number }}
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="action-buttons">
        <a href="{{ route('orders.track', $order->order_number) }}" class="btn btn-primary">
            📍 Track Order
        </a>
        <a href="{{ route('home') }}" class="btn btn-secondary">
            🛍️ Continue Shopping
        </a>
    </div>
</div>
@endsection