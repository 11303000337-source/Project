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

    .payment-container {
        max-width: 900px;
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

    .payment-layout {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 30px;
        align-items: start;
    }

    @media (max-width: 768px) {
        .payment-layout {
            grid-template-columns: 1fr;
        }
    }

    .payment-card {
        background: white;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
    }

    .card-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 24px;
    }

    .payment-methods {
        display: grid;
        grid-template-columns: 1fr;
        gap: 16px;
    }

    .method-card {
        background: white;
        border: 2px solid #e5e7eb;
        border-radius: 16px;
        padding: 20px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .method-card:hover {
        border-color: #2563eb;
        background: #f0f9ff;
    }

    .method-card.active {
        border-color: #2563eb;
        background: #eff6ff;
    }

    .method-card input[type="radio"] {
        margin-right: 12px;
        accent-color: #2563eb;
    }

    .method-card label {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        cursor: pointer;
    }

    .method-info {
        flex: 1;
    }

    .method-name {
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 4px;
    }

    .method-desc {
        color: #6b7280;
        font-size: 0.9rem;
    }

    .method-content {
        display: none;
        background: #f9fafb;
        border-radius: 12px;
        padding: 16px;
        margin-top: 12px;
    }

    .method-content.show {
        display: block;
    }

    .form-group {
        margin-bottom: 16px;
    }

    .form-label {
        display: block;
        font-weight: 600;
        color: #374151;
        margin-bottom: 6px;
        font-size: 0.95rem;
    }

    .form-control {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 1rem;
        font-family: inherit;
        transition: all 0.2s;
    }

    .form-control:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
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

    .qr-section {
        text-align: center;
        padding: 24px;
        background: #f9fafb;
        border-radius: 12px;
        margin-bottom: 16px;
    }

    .qr-image {
        width: 280px;
        height: 280px;
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 10px;
        margin: 0 auto 12px;
    }

    .qr-label {
        font-size: 0.9rem;
        color: #6b7280;
        margin-bottom: 8px;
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

    .btn-primary:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none;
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
</style>

<div class="payment-container">
    <div class="page-header">
        <h1 class="page-title">Payment</h1>
        <p class="page-subtitle">Select your preferred payment method</p>
    </div>

    @include('orders.partials.stepper', ['step' => 3])

    <form action="{{ route('orders.place') }}" method="POST" enctype="multipart/form-data">
        @csrf

        @if ($errors->any())
            <div style="color: #ef4444; margin-bottom: 20px; padding: 12px; background: #fef2f2; border-radius: 8px; border: 1px solid #fecaca;">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="payment-layout">
            <div>
                <!-- Payment Methods -->
                <div class="payment-card">
                    <h3 class="card-title">💳 Payment Method</h3>

                    <div class="payment-methods">
                        <!-- Cash on Delivery -->
                        <div class="method-card" id="cod-card">
                            <label>
                                <input type="radio" name="payment_method" value="cash_on_delivery" {{ old('payment_method') === 'cash_on_delivery' || old('payment_method') === null ? 'checked' : '' }} onchange="updatePaymentMethod()">
                                <div class="method-info">
                                    <div class="method-name">💵 Cash on Delivery</div>
                                    <div class="method-desc">Pay when the item is delivered</div>
                                </div>
                            </label>
                        </div>

                        <!-- Online Payment -->
                        <div class="method-card" id="online-card">
                            <label>
                                <input type="radio" name="payment_method" value="online_payment" {{ old('payment_method') === 'online_payment' ? 'checked' : '' }} onchange="updatePaymentMethod()">
                                <div class="method-info">
                                    <div class="method-name">📱 Online Payment</div>
                                    <div class="method-desc">Pay now using mobile banking or QR code</div>
                                </div>
                            </label>
                            <div class="method-content" id="online-content">
                                <div class="form-group">
                                    <label class="form-label">Payment Method *</label>
                                    <select name="payment_method_type" class="form-control">
                                        <option value="">Select Payment Method</option>
                                        <option value="mbob" {{ old('payment_method_type') === 'mbob' ? 'selected' : '' }}>mBOB (Mobile BOB)</option>
                                        <option value="bank_transfer" {{ old('payment_method_type') === 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                        <option value="wallet" {{ old('payment_method_type') === 'wallet' ? 'selected' : '' }}>Digital Wallet</option>
                                    </select>
                                </div>

                                <div class="qr-section">
                                    <div class="qr-label">Scan to Pay</div>
                                    <div class="qr-image">
                                        <img src="{{ asset('images/ODAccount-.jpg') }}" alt="Online payment QR code" style="width:100%;height:100%;object-fit:contain;">
                                    </div>
                                    <div class="qr-label">or upload screenshot</div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Payment Screenshot</label>
                                    <input type="file" name="payment_screenshot" class="form-control" accept="image/*">
                                    <small style="color: #6b7280;">Optional: Upload proof of payment</small>
                                </div>

                                <div class="info-box">
                                    <strong>ℹ️ Payment Instructions:</strong>
                                    1. Scan the QR code with your banking app<br>
                                    2. Enter the amount and confirm<br>
                                    3. Take a screenshot and upload (optional)<br>
                                    4. Click "Complete Payment"
                                </div>
                            </div>
                        </div>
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

                <div class="info-box" style="margin-top: 20px;">
                    <strong>📍 Delivering to:</strong><br>
                    {{ $shippingInfo['dzongkhag'] }}<br>
                    <small>{{ $shippingInfo['full_address'] }}</small>
                </div>

                <button type="submit" class="btn-primary">Complete Payment</button>
                <a href="{{ route('cart.index') }}" class="btn-secondary">← Back to Cart</a>
            </div>
        </div>
    </form>
</div>

<script>
    function updatePaymentMethod() {
        const method = document.querySelector('input[name="payment_method"]:checked').value;
        const codCard = document.getElementById('cod-card');
        const onlineCard = document.getElementById('online-card');
        const onlineContent = document.getElementById('online-content');

        if (method === 'cash_on_delivery') {
            codCard.classList.add('active');
            onlineCard.classList.remove('active');
            onlineContent.classList.remove('show');
        } else {
            codCard.classList.remove('active');
            onlineCard.classList.add('active');
            onlineContent.classList.add('show');
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        updatePaymentMethod();
    });
</script>
@endsection
