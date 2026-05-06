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

    .shipping-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 20px;
        min-height: calc(100vh - 120px);
    }

    .page-title {
        font-size: 2rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 36px;
    }

    .stepper-wrapper {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 40px;
        padding: 0 12px;
        gap: 12px;
    }

    .stepper-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        flex: 1;
        text-align: center;
    }

    .stepper-item::before {
        content: '';
        position: absolute;
        top: 16px;
        left: 0;
        right: 0;
        height: 2px;
        background-color: #e5e7eb;
        z-index: 0;
    }

    .stepper-item:first-child::before {
        left: 50%;
    }

    .stepper-item:last-child::before {
        right: 50%;
    }

    .step-counter {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background-color: #e5e7eb;
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 1;
        font-weight: 700;
        color: #6b7280;
        margin-bottom: 10px;
    }

    .stepper-item.completed .step-counter {
        background-color: #2563eb;
        color: #ffffff;
    }

    .step-name {
        color: #6b7280;
        font-size: 0.9rem;
        font-weight: 600;
        letter-spacing: 0.01em;
    }

    .checkout-layout {
        display: grid;
        grid-template-columns: 320px minmax(0, 1fr) 280px;
        gap: 24px;
        align-items: start;
    }

    .summary-card,
    .shipping-panel,
    .info-card,
    .time-card,
    .pickup-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 24px;
        padding: 24px;
        box-shadow: 0 16px 48px rgba(15, 23, 42, 0.06);
    }

    .summary-title,
    .panel-title,
    .section-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #111827;
        margin-bottom: 18px;
    }

    .summary-row,
    .shipping-row,
    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 14px;
        font-size: 0.95rem;
        color: #4b5563;
    }

    .summary-row:last-child,
    .shipping-row:last-child,
    .info-row:last-child {
        margin-bottom: 0;
    }

    .summary-row.total {
        margin-top: 18px;
        padding-top: 18px;
        border-top: 1px solid #e5e7eb;
        color: #111827;
        font-size: 1.1rem;
        font-weight: 700;
    }

    .label-muted {
        color: #6b7280;
    }

    .product-meta {
        display: grid;
        grid-template-columns: 88px 1fr;
        gap: 12px;
        align-items: center;
        margin-top: 14px;
    }

    .product-image {
        width: 88px;
        height: 88px;
        border-radius: 18px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f3f4f6;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .product-details {
        display: grid;
        gap: 4px;
    }

    .product-name {
        font-weight: 700;
        color: #111827;
    }

    .product-specs {
        color: #6b7280;
        font-size: 0.9rem;
    }

    .shipping-methods {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        margin-bottom: 22px;
    }

    .method-card {
        border: 2px solid #e5e7eb;
        border-radius: 18px;
        padding: 18px 20px;
        cursor: pointer;
        transition: all 0.25s ease;
        position: relative;
    }

    .method-card.active {
        border-color: #2563eb;
        background: #eef2ff;
    }

    .method-card input[type='radio'] {
        position: absolute;
        top: 22px;
        left: 22px;
        accent-color: #2563eb;
    }

    .method-label {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-left: 24px;
    }

    .method-label .method-name {
        font-weight: 700;
        color: #111827;
        margin-bottom: 4px;
    }

    .method-desc,
    .method-price {
        color: #6b7280;
        font-size: 0.9rem;
    }

    .method-price {
        margin-top: 10px;
        font-weight: 700;
        color: #2563eb;
    }

    .alert-box {
        display: flex;
        gap: 12px;
        background: #eff6ff;
        border: 1px solid #dbeafe;
        border-radius: 16px;
        padding: 16px;
        margin-bottom: 18px;
        color: #1d4ed8;
    }

    .alert-icon {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: #dbeafe;
        display: grid;
        place-items: center;
        font-size: 0.9rem;
    }

    .calendar-grid,
    .times-grid {
        display: grid;
        gap: 14px;
    }

    .calendar-card,
    .times-card,
    .info-panel {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 20px;
        padding: 20px;
    }

    .calendar-header,
    .times-header,
    .info-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
    }

    .calendar-nav button,
    .time-slot,
    .info-link {
        border-radius: 999px;
        border: 1px solid #e5e7eb;
        background: #ffffff;
        color: #1f2937;
        cursor: pointer;
    }

    .calendar-nav button {
        width: 34px;
        height: 34px;
        font-weight: 700;
        transition: all 0.2s ease;
    }

    .calendar-nav button:hover {
        background: #f3f4f6;
    }

    .calendar-days {
        display: grid;
        grid-template-columns: repeat(7, minmax(0, 1fr));
        gap: 10px;
    }

    .calendar-day {
        width: 100%;
        aspect-ratio: 1;
        border-radius: 12px;
        border: 1px solid #e5e7eb;
        display: grid;
        place-items: center;
        font-weight: 600;
        color: #1f2937;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .calendar-day.available {
        background: #ffffff;
    }

    .calendar-day.unavailable {
        color: #9ca3af;
        border-color: #f3f4f6;
        cursor: not-allowed;
        background: #f9fafb;
    }

    .calendar-day.selected {
        background: #2563eb;
        color: #ffffff;
        border-color: #2563eb;
    }

    .calendar-day.today {
        border-color: #10b981;
    }

    .time-slot {
        padding: 16px;
        text-align: left;
        border: 1px solid #e5e7eb;
        transition: all 0.2s ease;
    }

    .time-slot:hover:not(:disabled) {
        border-color: #2563eb;
        background: #eef2ff;
    }

    .time-slot.selected {
        border-color: #2563eb;
        background: #eef2ff;
    }

    .time-slot.disabled {
        color: #9ca3af;
        border-color: #f3f4f6;
        background: #f9fafb;
        cursor: not-allowed;
    }

    .time-slot-label {
        font-weight: 700;
        color: #111827;
    }

    .time-slot-meta {
        color: #6b7280;
        font-size: 0.9rem;
    }

    .mini-card {
        border-radius: 18px;
        border: 1px solid #e5e7eb;
        padding: 16px;
        margin-bottom: 14px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        background: #ffffff;
    }

    .mini-card strong {
        color: #111827;
    }

    .mini-footer {
        display: flex;
        justify-content: space-between;
        gap: 14px;
        margin-top: 26px;
        align-items: center;
    }

    .btn-secondary,
    .btn-primary {
        border-radius: 999px;
        border: none;
        padding: 16px 26px;
        font-weight: 700;
        transition: all 0.2s ease;
    }

    .btn-secondary {
        background: #ffffff;
        color: #1f2937;
        border: 1px solid #d1d5db;
    }

    .btn-secondary:hover {
        background: #f8fafc;
    }

    .btn-primary {
        background: #1d4ed8;
        color: #ffffff;
    }

    .btn-primary:hover {
        background: #2563eb;
    }

    .info-card {
        display: grid;
        gap: 20px;
    }

    .info-panel {
        display: grid;
        gap: 18px;
    }

    .info-panel h4 {
        margin: 0;
        font-size: 1rem;
        font-weight: 700;
        color: #111827;
    }

    .info-panel p {
        margin: 0;
        color: #6b7280;
        line-height: 1.7;
    }

    .info-link {
        color: #2563eb;
        font-weight: 700;
        text-decoration: none;
        padding: 12px 16px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .legend-row {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-top: 32px;
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 16px;
        border-radius: 18px;
        border: 1px solid #e5e7eb;
        background: #ffffff;
    }

    .legend-dot {
        width: 12px;
        height: 12px;
        border-radius: 999px;
    }

    .legend-dot.available { background: #10b981; }
    .legend-dot.unavailable { background: #9ca3af; }
    .legend-dot.selected { background: #2563eb; }
    .legend-dot.today { background: #f59e0b; }

    @media (max-width: 1200px) {
        .checkout-layout {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .shipping-container {
            padding: 24px 16px;
        }

        .shipping-methods {
            grid-template-columns: 1fr;
        }

        .calendar-days {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }

        .legend-row {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="shipping-container">
    <h1 class="page-title">Select Shipping Method</h1>

    <div class="stepper-wrapper">
        <div class="stepper-item completed">
            <div class="step-counter">1</div>
            <div class="step-name">Cart</div>
        </div>
        <div class="stepper-item">
            <div class="step-counter">2</div>
            <div class="step-name">Shipping</div>
        </div>
        <div class="stepper-item">
            <div class="step-counter">3</div>
            <div class="step-name">Payment</div>
        </div>
        <div class="stepper-item">
            <div class="step-counter">4</div>
            <div class="step-name">Review</div>
        </div>
        <div class="stepper-item">
            <div class="step-counter">5</div>
            <div class="step-name">Confirmation</div>
        </div>
    </div>

    <div class="checkout-layout">
        <div class="summary-card">
            <div class="summary-title">Order Summary</div>
            <div class="summary-row">
                <span>Subtotal ({{ $cartItems->count() }} items)</span>
                <span>Nu. {{ number_format($subtotal, 2) }}</span>
            </div>
            <div class="summary-row">
                <span class="label-muted">Delivery Location</span>
                <span class="label-muted">Paro</span>
            </div>
            <div class="summary-row">
                <span class="label-muted">Delivery Fee</span>
                <span class="label-muted">Nu. 0.00</span>
            </div>
            <div class="summary-row total">
                <span>Total Amount</span>
                <span>Nu. {{ number_format($subtotal, 2) }}</span>
            </div>

            <div class="product-meta">
                <div class="product-image">
                    {{-- Replace with actual product image if available --}}
                    <img src="https://via.placeholder.com/88?text=Item" alt="Product Image">
                </div>
                <div class="product-details">
                    <div class="product-name">{{ $cartItems->first()->name ?? 'Product' }}</div>
                    <div class="product-specs">Seller: {{ $cartItems->first()->business_name ?? 'Unknown' }}</div>
                    <div class="product-specs">Qty: {{ $cartItems->first()->quantity ?? 1 }}</div>
                    <div class="product-specs">Total: Nu. {{ number_format(($cartItems->first()->final_price ?? $cartItems->first()->price) * ($cartItems->first()->quantity ?? 1), 2) }}</div>
                </div>
            </div>

            <div class="alert-box">
                <span class="alert-icon">i</span>
                <div>Delivery location is set. You can change it if needed.</div>
            </div>
        </div>

        <div class="shipping-panel">
            <div class="panel-title">Select Shipping Method</div>
            <p class="label-muted" style="margin-bottom: 18px;">Choose how you want to receive your order</p>

            <div class="shipping-methods">
                <label class="method-card active">
                    <input type="radio" name="shipping_method" value="pickup_delivery" checked>
                    <div class="method-label">
                        <div>
                            <div class="method-name">Pickup & Delivery</div>
                            <div class="method-desc">Delivery men will pickup from seller and deliver to you</div>
                        </div>
                        <div class="method-price">Nu. 159.00</div>
                    </div>
                </label>

                <label class="method-card">
                    <input type="radio" name="shipping_method" value="self_pickup">
                    <div class="method-label">
                        <div>
                            <div class="method-name">Self Pickup (From Seller)</div>
                            <div class="method-desc">You will pickup the item from the seller</div>
                        </div>
                        <div class="method-price">Nu. 0.00</div>
                    </div>
                </label>
            </div>

            <div class="alert-box">
                <span class="alert-icon">?</span>
                <div>Self Pickup allows you to collect the item from the seller at a scheduled date and time. Please choose a date and time that is convenient for both you and the seller.</div>
            </div>

            <div class="calendar-card">
                <div class="panel-title">1. Select Pickup Date</div>
                <div class="calendar-header">
                    <div class="label-muted">May 2026</div>
                    <div class="calendar-nav">
                        <button type="button">‹</button>
                        <button type="button">›</button>
                    </div>
                </div>

                <div class="calendar-days">
                    @foreach(range(1, 31) as $day)
                        @php
                            $isUnavailable = in_array($day, [1, 2, 3, 7, 8, 12, 19, 20, 22]);
                            $isSelected = $day === 6;
                        @endphp
                        <div class="calendar-day {{ $isUnavailable ? 'unavailable' : 'available' }} {{ $isSelected ? 'selected' : '' }} {{ $day === now()->day ? 'today' : '' }}">
                            {{ $day }}
                        </div>
                    @endforeach
                </div>

                <div class="mini-card" style="margin-top: 20px;">
                    <span>Selected date:</span>
                    <strong>06 May 2026</strong>
                </div>
            </div>

            <div class="times-card" style="margin-top: 24px;">
                <div class="panel-title">2. Select Pickup Time</div>
                <div class="times-grid">
                    @foreach([
                        ['10:00 AM - 11:00 AM', '2 slots left'],
                        ['11:00 AM - 12:00 PM', '2 slots left'],
                        ['02:00 PM - 03:00 PM', '1 slot left'],
                        ['03:00 PM - 04:00 PM', '2 slots left'],
                    ] as $slot)
                        <button class="time-slot" type="button">
                            <div class="time-slot-label">{{ $slot[0] }}</div>
                            <div class="time-slot-meta">{{ $slot[1] }}</div>
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="mini-footer">
                <a href="{{ url()->previous() }}" class="btn btn-secondary">← Back to Cart</a>
                <a href="{{ route('checkout.payment') }}" class="btn btn-primary">Continue to Payment →</a>
            </div>
        </div>

        <div class="info-card">
            <div class="info-panel">
                <div>
                    <h4>How it works?</h4>
                </div>
                <div>
                    <strong>We show only available dates.</strong>
                    <p class="label-muted">Unavailable dates are disabled based on the seller's schedule.</p>
                </div>
                <div>
                    <strong>Real-time availability</strong>
                    <p class="label-muted">Time slots are updated in real-time. Slots may become unavailable if another customer books before you.</p>
                </div>
                <div>
                    <strong>Secure your slot</strong>
                    <p class="label-muted">Once you place the order, the selected slot will be confirmed for you.</p>
                </div>
            </div>

            <div class="info-panel">
                <h4>Seller Information</h4>
                <p class="label-muted">Seller Store<br>Paro Town, Paro<br>Bhutan</p>
                <a href="#" class="info-link">View on Map →</a>
            </div>
        </div>
    </div>

    <div class="legend-row">
        <div class="legend-item"><span class="legend-dot unavailable"></span> Seller is not available on those dates or already has other appointments.</div>
        <div class="legend-item"><span class="legend-dot selected"></span> Grey dates: Slot is not available.</div>
        <div class="legend-item"><span class="legend-dot available"></span> Green dates: Seller is available.</div>
        <div class="legend-item"><span class="legend-dot today"></span> Time slots only available times are shown.</div>
    </div>
</div>
@endsection
