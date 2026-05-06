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

    .cart-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 20px;
        min-height: calc(100vh - 120px);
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

    .stepper {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 40px;
        max-width: 600px;
    }

    .stepper-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        flex: 1;
    }

    .stepper-item::before {
        content: '';
        position: absolute;
        top: 18px;
        left: 50%;
        right: -50%;
        height: 2px;
        background-color: #e5e7eb;
        z-index: 0;
    }

    .stepper-item:last-child::before {
        display: none;
    }

    .stepper-item.active::before {
        background-color: #2563eb;
    }

    .step-number {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background-color: #e5e7eb;
        display: flex;
        justify-content: center;
        align-items: center;
        font-weight: 700;
        color: #6b7280;
        z-index: 1;
        margin-bottom: 8px;
        font-size: 0.9rem;
    }

    .stepper-item.active .step-number {
        background-color: #2563eb;
        color: #fff;
    }

    .step-name {
        font-size: 0.85rem;
        color: #6b7280;
        font-weight: 600;
        text-align: center;
    }

    .cart-layout {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 30px;
        align-items: start;
    }

    @media (max-width: 768px) {
        .cart-layout {
            grid-template-columns: 1fr;
        }
    }

    .items-section {
        background: #fff;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
    }

    .items-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 24px;
    }

    .cart-item {
        display: grid;
        grid-template-columns: 100px 1fr auto;
        gap: 20px;
        align-items: center;
        padding: 20px;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        margin-bottom: 16px;
    }

    .item-image {
        width: 100px;
        height: 100px;
        border-radius: 12px;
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
        gap: 8px;
    }

    .item-name {
        font-weight: 700;
        color: #1f2937;
        font-size: 1rem;
    }

    .item-price {
        color: #2563eb;
        font-weight: 700;
        font-size: 1rem;
    }

    .item-qty {
        color: #6b7280;
        font-size: 0.9rem;
    }

    .item-actions {
        display: flex;
        gap: 8px;
    }

    .btn-small {
        padding: 8px 12px;
        border: 1px solid #e5e7eb;
        background: #fff;
        border-radius: 8px;
        cursor: pointer;
        font-size: 0.9rem;
        color: #6b7280;
        transition: all 0.2s;
    }

    .btn-small:hover {
        background: #f3f4f6;
        border-color: #d1d5db;
    }

    .btn-remove {
        color: #ef4444;
        border-color: #fecaca;
    }

    .btn-remove:hover {
        background: #fef2f2;
        border-color: #fca5a5;
    }

    .summary-card {
        background: #fff;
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
        margin-bottom: 14px;
        font-size: 0.95rem;
        color: #6b7280;
    }

    .summary-row.total {
        margin-top: 16px;
        padding-top: 16px;
        border-top: 2px solid #e5e7eb;
        color: #1f2937;
        font-weight: 700;
        font-size: 1.1rem;
    }

    .summary-value {
        font-weight: 600;
        color: #1f2937;
    }

    .total-value {
        color: #2563eb;
        font-weight: 700;
    }

    .btn-checkout {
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

    .btn-checkout:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(63, 42, 32, 0.3);
    }

    .empty-cart {
        text-align: center;
        padding: 60px 20px;
    }

    .empty-icon {
        font-size: 4rem;
        margin-bottom: 16px;
    }

    .empty-text {
        color: #6b7280;
        font-size: 1.1rem;
        margin-bottom: 20px;
    }

    .btn-continue-shopping {
        padding: 12px 24px;
        background: #2563eb;
        color: #fff;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
    }

    .btn-continue-shopping:hover {
        background: #1d4ed8;
    }
</style>

<div class="cart-container">
    <div class="page-header">
        <h1 class="page-title">Shopping Cart</h1>
        <p class="page-subtitle">Review your items before checkout</p>
    </div>

    @include('orders.partials.stepper', ['step' => 1])

    @if($cartItems->isEmpty())
        <div class="empty-cart">
            <div class="empty-icon">🛒</div>
            <p class="empty-text">Your cart is empty</p>
            <a href="{{ route('home') }}" class="btn-continue-shopping">Continue Shopping</a>
        </div>
    @else
        <div class="cart-layout">
            <div class="items-section">
                <h2 class="items-title">Items ({{ $cartItems->count() }})</h2>

                @foreach($cartItems as $item)
                    <div class="cart-item">
                        <div class="item-image">
                            <img src="{{ $item->image_url }}" alt="{{ $item->name }}">
                        </div>
                        <div class="item-details">
                            <div class="item-name">{{ $item->name }}</div>
                            <div class="item-price">Nu. {{ number_format($item->final_price, 2) }}</div>
                            <div class="item-qty">Quantity: {{ $item->quantity }}</div>
                        </div>
                        <div class="item-actions">
                            <form action="{{ route('cart.destroy', $item->cart_items_id) }}" method="POST" style="margin: 0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-small btn-remove">Remove</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="summary-card">
                <h3 class="summary-title">Order Summary</h3>

                <div class="summary-row">
                    <span>Subtotal</span>
                    <span class="summary-value">Nu. {{ number_format($subtotal, 2) }}</span>
                </div>

                <div class="summary-row">
                    <span>Items</span>
                    <span class="summary-value">{{ $cartItems->sum('quantity') }}</span>
                </div>

                <div class="summary-row total">
                    <span>Total</span>
                    <span class="total-value">Nu. {{ number_format($subtotal, 2) }}</span>
                </div>

                <p style="font-size: 0.85rem; color: #6b7280; margin-top: 12px;">
                    💡 Delivery fee will be calculated on the next step based on your location.
                </p>

                <a href="{{ route('checkout.shipping') }}" class="btn-checkout">Proceed to Checkout</a>
            </div>
        </div>
    @endif
</div>
@endsection