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

    .review-container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 40px 20px;
    }

    .page-header {
        margin-bottom: 40px;
    }

    .page-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 8px;
    }

    .page-subtitle {
        color: #6b7280;
        font-size: 1rem;
    }

    .review-layout {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 30px;
        align-items: start;
    }

    @media (max-width: 768px) {
        .review-layout {
            grid-template-columns: 1fr;
        }
    }

    .review-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
        margin-bottom: 24px;
    }

    .card-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 20px;
    }

    .item-card {
        display: grid;
        grid-template-columns: 80px 1fr auto;
        gap: 16px;
        align-items: center;
        padding: 16px;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        margin-bottom: 12px;
    }

    .item-image {
        width: 80px;
        height: 80px;
        border-radius: 8px;
        overflow: hidden;
        background: #f3f4f6;
    }

    .item-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .item-details {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .item-name {
        font-weight: 700;
        color: #1f2937;
    }

    .item-price {
        color: #2563eb;
        font-weight: 600;
    }

    .item-qty {
        color: #6b7280;
        font-size: 0.9rem;
    }

    .section-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 16px 0;
        border-bottom: 1px solid #e5e7eb;
    }

    .section-row:last-child {
        border-bottom: none;
    }

    .section-label {
        color: #6b7280;
        font-weight: 600;
    }

    .section-value {
        color: #1f2937;
        text-align: right;
    }

    .section-value.highlight {
        color: #2563eb;
        font-weight: 700;
    }

    .summary-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 20px;
        padding: 24px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
        position: sticky;
        top: 20px;
    }

    .summary-title {
        font-size: 1.15rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 20px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
        font-size: 0.95rem;
        color: #6b7280;
    }

    .summary-value {
        font-weight: 600;
        color: #1f2937;
    }

    .summary-row.total {
        margin-top: 16px;
        padding-top: 16px;
        border-top: 2px solid #e5e7eb;
        color: #1f2937;
        font-weight: 700;
        font-size: 1.1rem;
    }

    .total-value {
        color: #2563eb;
        font-weight: 700;
    }

    .btn-primary {
        width: 100%;
        padding: 14px;
        margin-top: 24px;
        background: linear-gradient(135deg, #3f2a20 0%, #4f3428 100%);
        color: #fff;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(63, 42, 32, 0.3);
    }

    .btn-secondary {
        padding: 12px 24px;
        background: white;
        color: #3f2a20;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        display: block;
        width: 100%;
        text-align: center;
        text-decoration: none;
        transition: all 0.2s;
        margin-top: 12px;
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

    .edit-link {
        color: #2563eb;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .edit-link:hover {
        text-decoration: underline;
    }

    .seller-section {
        background: linear-gradient(135deg, #fef7f0 0%, #faf6f1 100%);
        border: 2px solid #e5d4c1;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 16px;
    }

    .seller-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 1px solid #d1c0b3;
    }

    .seller-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        background: #3f2a20;
        color: white;
        border-radius: 50%;
        font-weight: 700;
        font-size: 1rem;
    }

    .seller-info h5 {
        font-size: 1rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 2px;
    }

    .seller-info p {
        font-size: 0.85rem;
        color: #6b7280;
    }

    .seller-shipping-method {
        background: white;
        border-radius: 8px;
        padding: 12px;
        margin-top: 12px;
        font-size: 0.9rem;
    }

    .shipping-method-label {
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 4px;
    }

    .shipping-method-value {
        color: #2563eb;
    }
</style>

<div class="review-container">
    <div class="page-header">
        <h1 class="page-title">Review Your Order</h1>
        <p class="page-subtitle">Please verify all details before placing your order</p>
    </div>

    @include('orders.partials.stepper', ['step' => 4])

    <form action="{{ route('orders.place') }}" method="POST">
        @csrf
        <input type="hidden" name="payment_method" value="cash_on_delivery">

        <div class="review-layout">
            <div>
                <!-- Items Review by Seller -->
                <div class="review-card">
                    <div class="card-title">📦 Order Items</div>

                    @foreach($sellerGroups as $index => $seller)
                        <div class="seller-section">
                            <div class="seller-header">
                                <div class="seller-number">{{ $index + 1 }}</div>
                                <div class="seller-info">
                                    <h5>{{ $seller['seller_name'] }}</h5>
                                    <p>📍 {{ $seller['seller_address'] }}</p>
                                </div>
                            </div>

                            @foreach($seller['items'] as $item)
                                <div class="item-card" style="margin-bottom: 8px; padding: 12px;">
                                    <div class="item-image">
                                        <img src="{{ $item->image_url }}" alt="{{ $item->name }}">
                                    </div>
                                    <div class="item-details">
                                        <div class="item-name">{{ $item->name }}</div>
                                        <div class="item-price">Nu. {{ number_format($item->final_price, 2) }}</div>
                                        <div class="item-qty">Quantity: {{ $item->quantity }}</div>
                                    </div>
                                    <div style="text-align: right;">
                                        <div style="font-weight: 700; color: #1f2937;">Nu. {{ number_format($item->quantity * $item->final_price, 2) }}</div>
                                    </div>
                                </div>
                            @endforeach

                            <div class="seller-shipping-method">
                                <div class="shipping-method-label">Shipping Method:</div>
                                <div class="shipping-method-value">
                                    @php
                                        $sellerId = $seller['seller_id'];
                                        $shippingSchedule = $shippingInfo['seller_shipping'][$sellerId] ?? [];
                                    @endphp

                                    @if($shippingSchedule['delivery_method'] === 'platform_delivery')
                                        🚚 Delivery by System (Est. 3-5 business days)
                                    @else
                                        🏪 Self Pickup
                                        @if($shippingSchedule['pickup_date'])
                                            on {{ \Carbon\Carbon::parse($shippingSchedule['pickup_date'])->format('M d, Y') }}
                                            @if($shippingSchedule['pickup_time'])
                                                at {{ $shippingSchedule['pickup_time'] }}
                                            @endif
                                        @endif
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <p style="color: #6b7280;">No items found</p>
                    @endforelse
                </div>

                <!-- Delivery Address Review -->
                <div class="review-card">
                    <div class="card-title">📍 Delivery Address</div>

                    <div class="section-row">
                        <span class="section-label">Name</span>
                        <span class="section-value">{{ $shippingInfo['first_name'] }} {{ $shippingInfo['last_name'] }}</span>
                    </div>

                    <div class="section-row">
                        <span class="section-label">Phone</span>
                        <span class="section-value">{{ $shippingInfo['phone_number'] }}</span>
                    </div>

                    <div class="section-row">
                        <span class="section-label">Email</span>
                        <span class="section-value">{{ $shippingInfo['email_address'] }}</span>
                    </div>

                    <div class="section-row">
                        <span class="section-label">Dzongkhag</span>
                        <span class="section-value">{{ $shippingInfo['dzongkhag'] }}</span>
                    </div>

                    <div class="section-row">
                        <span class="section-label">Gewog</span>
                        <span class="section-value">{{ $shippingInfo['gewog'] }}</span>
                    </div>

                    <div class="section-row">
                        <span class="section-label">Full Address</span>
                        <span class="section-value">{{ $shippingInfo['full_address'] }}</span>
                    </div>

                    <div style="margin-top: 16px;">
                        <a href="{{ route('checkout.shipping') }}" class="edit-link">✏️ Edit Address</a>
                    </div>
                </div>
            </div>

            <!-- Right Side - Summary -->
            <div class="summary-card">
                <h3 class="summary-title">Order Summary</h3>

                <div class="summary-row">
                    <span>Subtotal</span>
                    <span class="summary-value">Nu. {{ number_format($subtotal, 2) }}</span>
                </div>

                <div class="summary-row">
                    <span>Delivery Fee</span>
                    <span class="summary-value">Nu. {{ number_format($deliveryFee, 2) }}</span>
                </div>

                <div class="summary-row total">
                    <span>Total Amount</span>
                    <span class="total-value">Nu. {{ number_format($totalAmount, 2) }}</span>
                </div>

                <div class="info-box">
                    <strong>ℹ️ Payment Method:</strong><br>
                    Cash on Delivery<br>
                    <small>Pay when the item arrives</small>
                </div>

                <button type="submit" class="btn-primary">✓ Place Order</button>
                <a href="{{ route('checkout.shipping') }}" class="btn-secondary">← Back</a>
            </div>
        </div>
    </form>
</div>
@endsection
