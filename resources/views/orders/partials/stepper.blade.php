@php
    $checkoutSteps = [
        1 => 'Cart',
        2 => 'Shipping',
        3 => 'Payment',
        4 => 'Review',
        5 => 'Confirmation',
    ];
@endphp

<style>
    .stepper-wrapper {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 40px;
        max-width: 700px;
        width: 100%;
    }

    .stepper-item {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        position: relative;
    }

    .stepper-item::before {
        content: '';
        position: absolute;
        top: 18px;
        left: 50%;
        width: 100%;
        height: 2px;
        background-color: #e5e7eb;
        z-index: 0;
    }

    .stepper-item:last-child::before {
        display: none;
    }

    .step-counter {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background-color: #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        color: #6b7280;
        z-index: 1;
        margin-bottom: 8px;
    }

    .step-name {
        font-size: 14px;
        color: #666;
        text-align: center;
    }

    .stepper-item.completed .step-counter,
    .stepper-item.active .step-counter {
        background-color: #007bff;
        color: #fff;
    }

    .stepper-item.completed .step-name,
    .stepper-item.active .step-name {
        color: #007bff;
        font-weight: bold;
    }
</style>

<div class="stepper-wrapper">
    @foreach ($checkoutSteps as $number => $label)
        <div class="stepper-item {{ $number <= ($step ?? 1) ? 'completed' : '' }} {{ $number === ($step ?? 1) ? 'active' : '' }}">
            <div class="step-counter">{{ $number }}</div>
            <div class="step-name">{{ $label }}</div>
        </div>
    @endforeach
</div>
