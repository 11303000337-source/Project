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

    .shipping-wrapper {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 30px;
        align-items: start;
    }

    @media (max-width: 968px) {
        .shipping-wrapper {
            grid-template-columns: 1fr;
        }
    }

    .shipping-card {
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
        margin-bottom: 24px;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }

    @media (max-width: 640px) {
        .form-row {
            grid-template-columns: 1fr;
        }
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .form-label {
        font-weight: 600;
        color: #374151;
        font-size: 0.95rem;
    }

    .form-control {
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

    .form-control-full {
        grid-column: 1 / -1;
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
        transition: all 0.2s;
    }

    .btn-secondary:hover {
        border-color: #3f2a20;
        background: #faf9f7;
    }

    .validation-error {
        color: #ef4444;
        font-size: 0.85rem;
        margin-top: 4px;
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

    .section-label {
        margin: 2px 0 14px;
        font-size: 1rem;
        font-weight: 700;
        color: #3f2a20;
    }

    .helper-text {
        margin-top: 6px;
        font-size: 0.86rem;
        color: #6b7280;
        line-height: 1.4;
    }

    .example-box {
        margin-top: 10px;
        padding: 12px 14px;
        border-radius: 10px;
        background: #faf7f3;
        border: 1px dashed #d7c7bc;
        color: #5b4639;
        font-size: 0.92rem;
        line-height: 1.5;
    }

    /* Multi-Seller Specific Styles */
    .multi-seller-alert {
        background: #fef3c7;
        border: 1px solid #fcd34d;
        border-radius: 8px;
        padding: 12px 16px;
        margin-bottom: 24px;
        color: #92400e;
        font-size: 0.95rem;
        display: flex;
        gap: 12px;
    }

    .seller-section {
        background: linear-gradient(135deg, #fef7f0 0%, #faf6f1 100%);
        border: 2px solid #e5d4c1;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
    }

    .seller-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 2px solid #d1c0b3;
    }

    .seller-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        background: #3f2a20;
        color: white;
        border-radius: 50%;
        font-weight: 700;
        font-size: 1.1rem;
    }

    .seller-info h4 {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 4px;
    }

    .seller-info p {
        font-size: 0.9rem;
        color: #6b7280;
    }

    .seller-items {
        background: white;
        border-radius: 8px;
        padding: 12px;
        margin-bottom: 16px;
    }

    .seller-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 0;
        border-bottom: 1px solid #e5e7eb;
    }

    .seller-item:last-child {
        border-bottom: none;
    }

    .seller-item-qty {
        background: #f3f4f6;
        color: #6b7280;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 0.85rem;
        font-weight: 600;
        min-width: 35px;
        text-align: center;
    }

    .seller-item-name {
        flex: 1;
        font-weight: 500;
        color: #1f2937;
    }

    .seller-delivery-methods {
        display: grid;
        grid-template-columns: 1fr;
        gap: 12px;
    }

    .delivery-method-option {
        background: white;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 16px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .delivery-method-option:hover {
        border-color: #2563eb;
        background: #f0f9ff;
    }

    .delivery-method-option.selected {
        border-color: #2563eb;
        background: #eff6ff;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .delivery-method-option input[type="radio"] {
        margin-right: 12px;
        accent-color: #2563eb;
    }

    .delivery-method-label {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        cursor: pointer;
    }

    .pickup-schedule {
        display: none;
        background: #f9fafb;
        border-radius: 10px;
        padding: 12px;
        margin-top: 12px;
    }

    .pickup-schedule.show {
        display: block;
    }

    .schedule-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }

    @media (max-width: 640px) {
        .schedule-row {
            grid-template-columns: 1fr;
        }
    }

    .error-message {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #ef4444;
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 0.95rem;
    }
</style>

<div class="shipping-container">
    <div class="page-header">
        <h1 class="page-title">Delivery Information</h1>
        <p class="page-subtitle">Complete your delivery details and choose shipping for each seller</p>
    </div>

    @include('orders.partials.stepper', ['step' => 2])

    @if ($errors->any())
        <div class="error-message">
            <strong>Please fix the following errors:</strong>
            <ul style="margin-top: 8px; margin-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($hasMultipleSellers)
        <div class="multi-seller-alert">
            <span>ℹ️</span>
            <div>You have items from {{ count($sellerGroups) }} different sellers. Please select shipping method and schedule for <strong>each seller</strong>.</div>
        </div>
    @endif

    <form action="{{ route('orders.store_shipping') }}" method="POST" id="shippingForm">
        @csrf

        <div class="shipping-wrapper">
            <div class="shipping-left">
                <!-- Delivery Information -->
                <div class="shipping-card">
                    <h3 class="card-title">📍 Delivery Information</h3>

                    <div class="section-label">Personal Details</div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">First Name *</label>
                            <input type="text" name="first_name" class="form-control" value="{{ old('first_name', $customer->first_name ?? '') }}" required>
                            @error('first_name')<span class="validation-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Last Name *</label>
                            <input type="text" name="last_name" class="form-control" value="{{ old('last_name', $customer->last_name ?? '') }}" required>
                            @error('last_name')<span class="validation-error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Phone Number *</label>
                            <input type="tel" name="phone_number" class="form-control" value="{{ old('phone_number', $customer->phone ?? '') }}" placeholder="17XXXXXXX" required>
                            @error('phone_number')<span class="validation-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email Address *</label>
                            <input type="email" name="email_address" class="form-control" value="{{ old('email_address', $customer->email ?? '') }}" required>
                            @error('email_address')<span class="validation-error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="section-label">Location Details</div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Dzongkhag (District) *</label>
                            <select name="dzongkhag" class="form-control" id="dzongkhag" required onchange="updateGewogs()">
                                <option value="">Select Dzongkhag</option>
                                @foreach($dzongkhags as $dzongkhag)
                                    <option value="{{ $dzongkhag->id }}" {{ old('dzongkhag', $selectedDzongkhag ?? '') == $dzongkhag->id ? 'selected' : '' }}>
                                        {{ $dzongkhag->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('dzongkhag')<span class="validation-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Gewog (Sub-district) *</label>
                            <select name="gewog" class="form-control" id="gewog" required>
                                <option value="">Select Gewog</option>
                                @if(old('dzongkhag', $selectedDzongkhag ?? ''))
                                    @foreach($dzongkhags as $dzongkhag)
                                        @if($dzongkhag->id == old('dzongkhag', $selectedDzongkhag ?? ''))
                                            @foreach($dzongkhag->gewogs as $gewog)
                                                <option value="{{ $gewog->id }}" {{ old('gewog') == $gewog->id ? 'selected' : '' }}>
                                                    {{ $gewog->name }}
                                                </option>
                                            @endforeach
                                        @endif
                                    @endforeach
                                @endif
                            </select>
                            @error('gewog')<span class="validation-error">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="section-label">Address Details</div>

                    <div class="form-group form-control-full">
                        <label class="form-label">Full Address *</label>
                        <textarea name="full_address" class="form-control" placeholder="Street / House Number / Landmark / Description" rows="3" required>{{ old('full_address') }}</textarea>
                        <div class="helper-text">👉 Include nearby landmarks such as taxi park, bus park, school, etc.</div>
                        <div class="example-box">
                            Example:<br>
                            Near the school, House No. 12, blue gate
                        </div>
                        @error('full_address')<span class="validation-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <!-- Per-Seller Shipping Methods -->
                <h3 style="font-size: 1.2rem; font-weight: 700; color: #1f2937; margin-bottom: 24px; margin-top: 40px;">🚚 Shipping Method Per Seller</h3>

                @foreach ($sellerGroups as $index => $seller)
                    <div class="seller-section">
                        <div class="seller-header">
                            <div class="seller-number">{{ $index + 1 }}</div>
                            <div class="seller-info">
                                <h4>{{ $seller['seller_name'] }}</h4>
                                <p>📍 {{ $seller['seller_address'] }}</p>
                            </div>
                        </div>

                        <!-- Items from this seller -->
                        <div class="seller-items">
                            @foreach ($seller['items'] as $item)
                                <div class="seller-item">
                                    <span class="seller-item-qty">{{ $item->quantity }}x</span>
                                    <span class="seller-item-name">{{ $item->name }}</span>
                                </div>
                            @endforeach
                        </div>

                        <!-- Delivery Method Selection for this Seller -->
                        <div class="seller-delivery-methods">
                            <!-- Platform Delivery Option -->
                            <div class="delivery-method-option" onclick="toggleDeliveryMethod(this, {{ $seller['seller_id'] }}, 'platform_delivery')">
                                <label class="delivery-method-label">
                                    <input type="radio" 
                                           name="delivery_method[{{ $seller['seller_id'] }}]" 
                                           value="platform_delivery"
                                           onchange="updatePickupScheduleVisibility({{ $seller['seller_id'] }})">
                                    <div class="method-info">
                                        <div class="method-name">🚚 Delivery by System</div>
                                        <div class="method-desc">A driver will pick up from the seller and deliver to you</div>
                                        <div class="method-desc" style="font-size: 0.85rem;">Estimated time: 3-5 business days</div>
                                    </div>
                                </label>
                            </div>

                            <!-- Self Pickup Option -->
                            <div class="delivery-method-option" onclick="toggleDeliveryMethod(this, {{ $seller['seller_id'] }}, 'self_pickup')">
                                <label class="delivery-method-label">
                                    <input type="radio" 
                                           name="delivery_method[{{ $seller['seller_id'] }}]" 
                                           value="self_pickup"
                                           onchange="updatePickupScheduleVisibility({{ $seller['seller_id'] }})">
                                    <div class="method-info">
                                        <div class="method-name">🏪 Self Pickup</div>
                                        <div class="method-desc">Pick up items from seller's location</div>
                                        <div class="method-desc" style="font-size: 0.85rem; color: #2563eb;">Free (no delivery fee)</div>
                                    </div>
                                </label>

                                <!-- Pickup Schedule for Self Pickup -->
                                <div class="pickup-schedule" id="pickup-schedule-{{ $seller['seller_id'] }}">
                                    <div class="schedule-row">
                                        <div class="form-group">
                                            <label class="form-label">Pickup Date *</label>
                                            <input type="date" 
                                                   name="pickup_date[{{ $seller['seller_id'] }}]" 
                                                   class="form-control" 
                                                   value="{{ old('pickup_date.' . $seller['seller_id']) }}"
                                                   min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                                            @error('pickup_date.' . $seller['seller_id'])<span class="validation-error">{{ $message }}</span>@enderror
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">Pickup Time Slot *</label>
                                            <select name="pickup_time[{{ $seller['seller_id'] }}]" class="form-control">
                                                <option value="">Select Time</option>
                                                <option value="09:00-12:00" {{ old('pickup_time.' . $seller['seller_id']) === '09:00-12:00' ? 'selected' : '' }}>
                                                    09:00 AM - 12:00 PM
                                                </option>
                                                <option value="12:00-15:00" {{ old('pickup_time.' . $seller['seller_id']) === '12:00-15:00' ? 'selected' : '' }}>
                                                    12:00 PM - 03:00 PM
                                                </option>
                                                <option value="15:00-18:00" {{ old('pickup_time.' . $seller['seller_id']) === '15:00-18:00' ? 'selected' : '' }}>
                                                    03:00 PM - 06:00 PM
                                                </option>
                                            </select>
                                            @error('pickup_time.' . $seller['seller_id'])<span class="validation-error">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="info-box" style="margin-top: 16px; margin-bottom: 0;">
                            <strong>💡 Seller Subtotal:</strong> Nu. {{ number_format($seller['subtotal'], 2) }}
                        </div>
                    </div>
                @endforeach

                <button type="submit" class="btn-primary">Continue to Payment →</button>
            </div>

            <!-- Right Side - Summary -->
            <div class="summary-card">
                <h3 class="summary-title">Order Summary</h3>

                <div class="summary-row">
                    <span>Subtotal</span>
                    <span class="summary-value">Nu. {{ number_format($subtotal, 2) }}</span>
                </div>

                <div class="summary-row" id="delivery-fee-row">
                    <span>Delivery Fee</span>
                    <span class="summary-value" id="delivery-fee-value">Nu. 0.00</span>
                </div>

                <div class="summary-row total">
                    <span>Total</span>
                    <span class="total-value" id="total-value">Nu. {{ number_format($subtotal, 2) }}</span>
                </div>

                <div class="info-box">
                    <strong>ℹ️ How it works:</strong>
                    <ul style="margin-top: 8px; margin-left: 16px; font-size: 0.85rem;">
                        <li>Each seller section must have a shipping method selected</li>
                        <li>Delivery fee applies only for "Delivery by System"</li>
                        <li>Self Pickup requires date & time selection</li>
                    </ul>
                </div>

                <a href="{{ route('cart.index') }}" class="btn-secondary" style="display: block; text-align: center; text-decoration: none;">← Back to Cart</a>
            </div>
        </div>
    </form>
</div>

<script>
    const dzongkhags = @json($dzongkhags->toArray());
    const selectedDzongkhag = @json($selectedDzongkhag ?? old('dzongkhag') ?? '');

    function updateGewogs() {
        const dzongkhagSelect = document.getElementById('dzongkhag');
        const gewogSelect = document.getElementById('gewog');
        const selectedDzongkhag = dzongkhagSelect.value;

        gewogSelect.innerHTML = '<option value="">Select Gewog</option>';

        if (selectedDzongkhag) {
            // Fetch gewogs from API
            fetch(`/api/gewogs/${selectedDzongkhag}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Failed to fetch gewogs');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success && data.data.length > 0) {
                        data.data.forEach(gewog => {
                            const option = document.createElement('option');
                            option.value = gewog.id;
                            option.textContent = gewog.name;
                            gewogSelect.appendChild(option);
                        });
                    } else {
                        const option = document.createElement('option');
                        option.value = '';
                        option.textContent = 'No gewogs available';
                        option.disabled = true;
                        gewogSelect.appendChild(option);
                    }
                })
                .catch(error => {
                    console.error('Error fetching gewogs:', error);
                    const option = document.createElement('option');
                    option.value = '';
                    option.textContent = 'Error loading gewogs';
                    option.disabled = true;
                    gewogSelect.appendChild(option);
                });
        }

        updateDeliveryFee();
    }

    function toggleDeliveryMethod(element, sellerId, method) {
        const radio = element.querySelector('input[type="radio"]');
        radio.checked = true;
        updatePickupScheduleVisibility(sellerId);
        updateDeliveryFee();
    }

    function updatePickupScheduleVisibility(sellerId) {
        const schedule = document.getElementById(`pickup-schedule-${sellerId}`);
        const radioSelfPickup = document.querySelector(`input[name="delivery_method[${sellerId}]"][value="self_pickup"]`);
        
        if (radioSelfPickup.checked) {
            schedule.classList.add('show');
        } else {
            schedule.classList.remove('show');
        }
    }

    function updateDeliveryFee() {
        const dzongkhag = document.getElementById('dzongkhag').value;
        let totalFee = 0;

        // Calculate fees for each seller
        const sellers = @json($sellerGroups);
        sellers.forEach(seller => {
            const radio = document.querySelector(`input[name="delivery_method[${seller.seller_id}]"]:checked`);
            if (radio && radio.value === 'platform_delivery' && dzongkhag && dzongkhags[dzongkhag]) {
                totalFee += dzongkhags[dzongkhag].delivery_fee;
            }
        });

        const subtotal = {{ $subtotal }};
        const total = subtotal + totalFee;

        document.getElementById('delivery-fee-value').textContent = 'Nu. ' + totalFee.toFixed(2);
        document.getElementById('total-value').textContent = 'Nu. ' + total.toFixed(2);
    }

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        if (selectedDzongkhag && dzongkhags[selectedDzongkhag]) {
            const dzongkhagSelect = document.getElementById('dzongkhag');
            if (dzongkhagSelect) {
                dzongkhagSelect.value = selectedDzongkhag;
            }
        }
        updateGewogs();

        // Set initial visibility of pickup schedules
        const initialSellers = @json($sellerGroups);
        initialSellers.forEach(seller => {
            const radio = document.querySelector(`input[name="delivery_method[${seller.seller_id}]"]:checked`);
            if (!radio) {
                // If no selection, default to platform delivery
                document.querySelector(`input[name="delivery_method[${seller.seller_id}]"][value="platform_delivery"]`).checked = true;
            }
            updatePickupScheduleVisibility(seller.seller_id);
        });

        updateDeliveryFee();
    });
</script>
@endsection
