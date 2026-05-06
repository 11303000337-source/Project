@extends('layouts.app')

@section('content')
<style>
    body {
        background: #f5f1ed;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
    }

    .gateway-wrap {
        max-width: 760px;
        margin: 0 auto;
        padding: 56px 20px;
    }

    .gateway-card {
        background: #fff;
        border-radius: 24px;
        box-shadow: 0 18px 40px rgba(63, 42, 32, 0.08);
        padding: 32px;
        border: 1px solid #e9e1dc;
    }

    .gateway-status {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: #eff6ff;
        color: #1d4ed8;
        padding: 10px 14px;
        border-radius: 999px;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .gateway-spinner {
        width: 56px;
        height: 56px;
        border: 5px solid #dbeafe;
        border-top-color: #2563eb;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin-bottom: 18px;
    }

    @keyframes spin { to { transform: rotate(360deg); } }

    .gateway-title {
        font-size: 2rem;
        margin-bottom: 8px;
        color: #1f2937;
    }

    .gateway-copy {
        color: #6b7280;
        margin-bottom: 24px;
    }

    .gateway-meta {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }

    .meta-box {
        background: #faf7f4;
        border: 1px solid #eadfd7;
        border-radius: 16px;
        padding: 14px;
    }

    .meta-label { font-size: 0.82rem; color: #8a6f61; margin-bottom: 6px; }
    .meta-value { font-weight: 700; color: #3f2a20; }

    .progress-bar {
        height: 10px;
        background: #e5e7eb;
        border-radius: 999px;
        overflow: hidden;
        margin-bottom: 18px;
    }

    .progress-bar > div {
        height: 100%;
        width: 100%;
        background: linear-gradient(90deg, #2563eb, #14b8a6);
        animation: pulse 1.2s ease-in-out infinite;
    }

    @keyframes pulse { 0%, 100% { opacity: 0.7; } 50% { opacity: 1; } }

    .btn-linkish {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        padding: 14px;
        border-radius: 12px;
        background: #3f2a20;
        color: #fff;
        font-weight: 700;
        border: none;
        text-decoration: none;
        cursor: pointer;
    }
</style>

<div class="gateway-wrap">
    <div class="gateway-card text-center">
        <div class="gateway-status">{{ $providerLabel }} gateway</div>
        <div class="gateway-spinner mx-auto"></div>
        <h1 class="gateway-title">Processing secure payment</h1>
        <p class="gateway-copy">Your payment is being authorized. The gateway will notify the backend automatically when it succeeds.</p>

        <div class="gateway-meta">
            <div class="meta-box">
                <div class="meta-label">Order</div>
                <div class="meta-value">{{ $order->order_number }}</div>
            </div>
            <div class="meta-box">
                <div class="meta-label">Amount</div>
                <div class="meta-value">Nu. {{ number_format($order->total_amount, 2) }}</div>
            </div>
            <div class="meta-box">
                <div class="meta-label">Reference</div>
                <div class="meta-value">{{ $payment->payment_reference }}</div>
            </div>
        </div>

        <div class="progress-bar"><div></div></div>

        <button class="btn-linkish" id="gatewayButton" type="button">Complete verification</button>
        <p class="gateway-copy mt-3">If auto-verification does not complete, use the button above to finish the gateway callback.</p>
    </div>
</div>

<script>
    const webhookPayload = {
        order_id: {{ $order->orders_id }},
        payment_reference: @json($payment->payment_reference),
        provider: @json($payment->payment_method),
        status: 'success',
        amount: {{ $order->total_amount }},
        signature: @json($signature),
    };

    let gatewayCompleted = false;

    async function completeGateway() {
        if (gatewayCompleted) {
            return;
        }
        gatewayCompleted = true;

        const response = await fetch('/api/payment/webhook', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify(webhookPayload),
        });

        const result = await response.json();
        if (response.ok && result.success) {
            window.location.href = '{{ route('orders.confirmation', $order->orders_id) }}';
            return;
        }

        alert(result.message || 'Payment verification failed.');
    }

    document.getElementById('gatewayButton').addEventListener('click', completeGateway);
    window.addEventListener('load', function () {
        setTimeout(completeGateway, 1200);
    });
</script>
@endsection