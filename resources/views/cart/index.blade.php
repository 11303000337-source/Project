@extends('layouts.app')

@section('content')
@php $isCustomer = session('auth_role') === 'customer'; @endphp
<style>
    .cart-items-panel {
        border: none;
        border-radius: 0;
        overflow: visible;
        box-shadow: none;
        background: transparent;
        padding: 0;
    }
    .cart-list-head {
        border-bottom: 1px solid transparent;
        background: transparent;
        color: #607086;
        font-size: 1.08rem;
        font-weight: 600;
        padding: 8px 0 12px 0;
    }
    .cart-item-card {
        background: #fff;
        border: 1px solid #e8ecf1;
        border-radius: 22px;
        padding: 26px;
        margin-bottom: 16px;
        display: grid;
        grid-template-columns: 140px minmax(0, 1fr) 300px;
        gap: 18px;
        align-items: center;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.06);
    }
    .cart-item-image {
        width: 120px;
        height: 96px;
        object-fit: cover;
        border-radius: 12px;
        border: 1px solid #d4dbe4;
        display: block;
        margin: 0 auto;
        background: #f7f8fa;
    }
    .cart-item-name {
        font-size: 2.15rem;
        line-height: 1.1;
        font-weight: 800;
        color: #111827;
        margin-bottom: 10px;
    }
    .cart-item-meta {
        margin: 0 0 8px;
        color: #4b5563;
        font-size: 1.03rem;
        line-height: 1.45;
    }
    .cart-item-price-col {
        text-align: right;
        position: relative;
        padding-right: 8px;
    }
    .cart-delete-btn {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        border: 0;
        background: #ea4d3d;
        color: #fff;
        font-size: 1.6rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 18px;
    }
    .cart-delete-btn:hover {
        background: #da3b2e;
        color: #fff;
    }
    .price-label {
        margin: 0;
        color: #4b5563;
        font-size: 1rem;
    }
    .unit-price-value {
        color: #1656bf;
        font-size: 1.85rem;
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 10px;
    }
    .unit-price-value .strike-price {
        color: #8892a3;
        text-decoration: line-through;
        font-size: 0.64em;
        font-weight: 600;
        margin-right: 8px;
    }
    .cart-qty-form {
        justify-content: flex-end;
        margin: 8px 0 12px;
    }
    .qty-btn {
        width: 54px;
        height: 50px;
        border-radius: 12px;
        border: 2px solid #8792a2;
        background: #fff;
        color: #556173;
        font-size: 1.6rem;
        line-height: 1;
        padding: 0;
    }
    .cart-qty-input {
        width: 112px !important;
        height: 50px;
        border-radius: 12px;
        border: 2px solid #d4dbe4;
        text-align: center;
        font-size: 1.52rem;
        color: #111827;
    }
    .cart-qty-input::-webkit-outer-spin-button,
    .cart-qty-input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    .cart-qty-input[type=number] {
        -moz-appearance: textfield;
    }
    .line-total-label {
        margin: 0;
        color: #4b5563;
        font-size: 1rem;
    }
    .item-line-total {
        color: #1656bf;
        font-size: 1.95rem;
        font-weight: 800;
        margin: 2px 0 0;
    }
    .order-summary-card {
        border-radius: 16px;
        border: 1px solid #e8e2d9;
        box-shadow: 0 10px 28px rgba(41, 26, 17, 0.08);
    }
    .order-summary-title {
        font-size: 2rem;
        font-weight: 800;
        color: #111827;
        margin-bottom: 10px;
    }
    .order-summary-subtotal {
        font-size: 1.15rem;
        margin-bottom: 16px;
        color: #1f2937;
    }
    .order-summary-subtotal strong {
        font-size: 1.05em;
        color: #111827;
    }
    .delivery-location-label {
        color: #374151;
        font-weight: 600;
        margin-bottom: 8px;
    }
    .dzongkhag-select-wrap {
        position: relative;
    }
    .dzongkhag-select-wrap i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #6b7280;
        font-size: 1.15rem;
        pointer-events: none;
    }
    .dzongkhag-select {
        border: 1px solid #d8dbe1;
        border-radius: 10px;
        height: 52px;
        padding-left: 42px;
        font-size: 1rem;
        color: #374151;
        background-color: #fff;
    }
    .delivery-fee-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        color: #1f2937;
        margin: 12px 0;
        font-size: 1.05rem;
    }
    .delivery-fee-value {
        color: #f08c36;
        font-weight: 600;
        text-align: right;
    }
    .total-amount-row {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        margin: 10px 0 18px;
        gap: 10px;
    }
    .total-amount-row .label {
        font-size: 2.05rem;
        font-weight: 800;
        line-height: 1.15;
        color: #111827;
    }
    .total-amount-row .value {
        font-size: 2.05rem;
        font-weight: 800;
        color: #2563eb;
        line-height: 1.15;
        text-align: right;
    }
    .checkout-btn {
        margin-top: 14px;
        border: 0;
        border-radius: 10px;
        height: 56px;
        font-size: 1.12rem;
        font-weight: 700;
        background: linear-gradient(90deg, #3f2a20 0%, #4f3428 100%);
    }
    .delivery-note {
        margin-top: 12px;
        border-radius: 10px;
        border: 1px solid #ccd9ff;
        background: #eff4ff;
        color: #2f4ea4;
        padding: 14px;
        font-size: 1rem;
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }
    .delivery-note i {
        font-size: 1.2rem;
        margin-top: 1px;
    }
    .confirm-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.38);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 18px;
        z-index: 1050;
    }
    .confirm-modal {
        width: min(520px, 100%);
        background: #fff;
        border-radius: 22px;
        box-shadow: 0 18px 50px rgba(15, 23, 42, 0.18);
        padding: 28px 26px;
        text-align: left;
    }
    .confirm-modal h5 {
        margin: 0 0 10px;
        font-size: 1.55rem;
        color: #111827;
        font-weight: 800;
    }
    .confirm-modal-message {
        margin: 0 0 24px;
        color: #4b5563;
        line-height: 1.7;
        font-size: 1rem;
    }
    .confirm-modal-footer {
        display: flex;
        gap: 12px;
        justify-content: flex-end;
        flex-wrap: wrap;
    }
    .confirm-modal-btn {
        min-width: 120px;
        border: 0;
        border-radius: 12px;
        padding: 12px 18px;
        font-size: 1rem;
        font-weight: 700;
        cursor: pointer;
        transition: transform 0.18s ease, opacity 0.18s ease;
    }
    .confirm-modal-btn:hover {
        transform: translateY(-1px);
    }
    .confirm-modal-btn.cancel {
        background: #f3f4f6;
        color: #374151;
    }
    .confirm-modal-btn.confirm {
        background: #dc2626;
        color: #fff;
    }
    .modal-hidden {
        display: none !important;
    }
    @media (max-width: 575.98px) {
        .order-summary-title,
        .total-amount-row .label,
        .total-amount-row .value {
            font-size: 1.65rem;
        }
        .cart-item-card {
            grid-template-columns: 1fr;
            text-align: left;
            padding: 16px;
        }
        .cart-item-image {
            margin: 0;
        }
        .cart-item-name {
            font-size: 1.55rem;
        }
        .cart-item-price-col {
            text-align: left;
        }
        .cart-qty-form {
            justify-content: flex-start;
        }
        .item-line-total,
        .unit-price-value {
            font-size: 1.45rem;
        }
    }
</style>
<h3 class="mb-3">Shopping Cart</h3>

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-3 cart-items-panel">
            <div class="cart-list-head">Item</div>
            <div class="card-body">
                @forelse($items as $item)
                    <div class="cart-item-card">
                        <div>
                            <img src="{{ $item->image_path ? asset('storage/' . $item->image_path) : 'https://via.placeholder.com/120x96?text=No+Image' }}" alt="{{ $item->name }}" class="cart-item-image" />
                        </div>

                        <div>
                            <h5 class="cart-item-name">{{ $item->name }}</h5>
                            <p class="cart-item-meta">Size: {{ $item->size ?? 'N/A' }} • Color: {{ $item->color ?? 'N/A' }}</p>
                            <p class="cart-item-meta">Seller: {{ $item->seller_name ?? 'Unknown' }}</p>
                            <p class="cart-item-meta">{{ $item->category_name }} | {{ $item->location }}</p>
                        </div>

                        <div class="cart-item-price-col">
                            @if($isCustomer)
                                <form action="{{ route('cart.destroy', $item->cart_items_id) }}" method="POST" class="cart-delete-form d-inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button class="delete-cart-item cart-delete-btn" type="button" aria-label="Delete"><i class="bi bi-trash-fill"></i></button>
                                </form>
                            @else
                                <form action="{{ route('cart.destroy.guest', $item->items_id) }}" method="POST" class="cart-delete-form d-inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button class="delete-cart-item cart-delete-btn" type="button" aria-label="Delete"><i class="bi bi-trash-fill"></i></button>
                                </form>
                            @endif

                            <p class="price-label">Unit Price</p>
                            <p class="unit-price-value">
                                @if(!empty($item->has_discount))
                                    <span class="strike-price">Nu. {{ number_format($item->original_price, 2) }}</span>
                                    Nu. {{ number_format($item->final_price, 2) }}
                                @else
                                    Nu. {{ number_format($item->final_price ?? $item->price, 2) }}
                                @endif
                            </p>

                            @if($isCustomer)
                                <form action="{{ route('cart.update', $item->cart_items_id) }}" method="POST" class="d-flex align-items-center cart-update-form cart-qty-form">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" class="unit-price" value="{{ $item->final_price ?? $item->price }}">
                                    <button class="qty-btn" type="button" data-change="-1" aria-label="Decrease quantity">-</button>
                                    <input name="quantity" type="number" min="1" max="{{ $item->quantity }}" value="{{ $item->cart_qty ?? 1 }}" class="form-control form-control-sm mx-2 cart-qty-input" />
                                    <button class="qty-btn" type="button" data-change="1" aria-label="Increase quantity">+</button>
                                </form>
                            @else
                                <div class="d-flex align-items-center cart-update-form cart-qty-form">
                                    <input type="hidden" class="unit-price" value="{{ $item->final_price ?? $item->price }}">
                                    <button class="qty-btn" type="button" data-change="-1" aria-label="Decrease quantity">-</button>
                                    <input name="quantity" type="number" min="1" max="{{ $item->quantity }}" value="{{ $item->cart_qty ?? 1 }}" class="form-control form-control-sm mx-2 cart-qty-input" />
                                    <button class="qty-btn" type="button" data-change="1" aria-label="Increase quantity">+</button>
                                </div>
                            @endif

                            <p class="line-total-label">Total</p>
                            <p class="item-line-total" data-unit-price="{{ $item->final_price ?? $item->price }}">Nu. {{ number_format((($item->final_price ?? $item->price) * ($item->cart_qty ?? 1)), 2) }}</p>
                        </div>
                    </div>
                @empty
                    <div class="alert alert-info">Your cart is empty.</div>
                @endforelse
            </div>
            <div class="d-grid mt-2">
                <a href="{{ route('home') }}" class="btn btn-outline-secondary" style="border: 1px solid #d9e1ef;"><i class="bi bi-plus-circle me-1"></i> Add More Items</a>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3 order-summary-card">
            <div class="card-body">
                <h5 class="order-summary-title">Order Summary</h5>
                <p class="order-summary-subtotal">Subtotal (<span class="cart-item-count">{{ $items->count() }}</span> items): <strong class="cart-subtotal">Nu. {{ number_format($subtotal, 2) }}</strong></p>

                <label for="dzongkhagSelect" class="delivery-location-label">Delivery Location</label>
                <div class="dzongkhag-select-wrap mb-3">
                    <i class="bi bi-geo-alt"></i>
                    <select id="dzongkhagSelect" class="form-select dzongkhag-select" aria-label="Select dzongkhag">
                        <option value="">Select your dzongkhag</option>
                        @foreach($dzongkhags as $dzongkhag)
                            <option value="{{ $dzongkhag->id }}" {{ ($selectedDzongkhag ?? '') == $dzongkhag->id ? 'selected' : '' }}>
                                {{ $dzongkhag->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <hr>
                <div class="delivery-fee-row">
                    <span>Delivery Fee:</span>
                    <span class="delivery-fee-value" id="deliveryFeeText">Select location to see delivery fee</span>
                </div>
                <hr>
                <div class="total-amount-row">
                    <span class="label">Total Amount:</span>
                    <span class="value cart-total">Nu. {{ number_format($subtotal, 2) }}</span>
                </div>
                @if($isCustomer)
                    <a href="{{ route('checkout.shipping') }}" class="btn btn-primary w-100 checkout-btn" id="proceedToCheckoutBtn"><i class="bi bi-lock-fill me-2"></i>Proceed to Checkout</a>
                @else
                    <a href="{{ route('auth.login') }}" class="btn btn-primary w-100 checkout-btn"><i class="bi bi-lock-fill me-2"></i>Proceed to Checkout (Login Required)</a>
                @endif

                <div class="delivery-note">
                    <i class="bi bi-geo-alt-fill"></i>
                    <span>Select your delivery location to calculate delivery fee accurately.</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="deleteConfirmModal" class="confirm-modal-overlay modal-hidden" aria-hidden="true">
    <div class="confirm-modal" role="dialog" aria-modal="true" aria-labelledby="deleteConfirmTitle">
        <h5 id="deleteConfirmTitle">Remove item from cart?</h5>
        <p class="confirm-modal-message">Are you sure you want to remove this item from your cart? This will permanently remove it from your cart on this device.</p>
        <div class="confirm-modal-footer">
            <button type="button" class="confirm-modal-btn cancel" id="cancelDeleteBtn">No, keep item</button>
            <button type="button" class="confirm-modal-btn confirm" id="confirmDeleteBtn">Yes, remove item</button>
        </div>
    </div>
</div>

<script>
    const isCustomer = {{ $isCustomer ? 'true' : 'false' }};
    const dzongkhagSelect = document.getElementById('dzongkhagSelect');
    const deliveryFeeText = document.getElementById('deliveryFeeText');
    const deleteConfirmModal = document.getElementById('deleteConfirmModal');
    const cancelDeleteBtn = document.getElementById('cancelDeleteBtn');
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
    let activeDeleteForm = null;
    const freeDeliveryThreshold = 5000;

    const deliveryFeesByDzongkhag = @json(collect($dzongkhags)->mapWithKeys(fn ($dzongkhag) => [$dzongkhag->id => $dzongkhag->delivery_charge])->all());
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

    function syncDeliveryLocationToSession(dzongkhagKey) {
        return fetch('{{ route('cart.delivery-location') }}', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({ dzongkhag: dzongkhagKey || '' })
        });
    }

    function getSelectedDeliveryFee(subtotal) {
        if (subtotal >= freeDeliveryThreshold) return 0;
        if (!dzongkhagSelect || !dzongkhagSelect.value) return 0;
        return Number(deliveryFeesByDzongkhag[dzongkhagSelect.value] || 0);
    }

    function updateDeliveryFeeDisplay(subtotal, fee) {
        if (!deliveryFeeText) return;
        if (!dzongkhagSelect || !dzongkhagSelect.value) {
            deliveryFeeText.textContent = 'Select location to see delivery fee';
            return;
        }
        if (subtotal >= freeDeliveryThreshold) {
            deliveryFeeText.textContent = 'Free for orders of Nu. 5,000.00 and above';
            return;
        }
        deliveryFeeText.textContent = formatPrice(fee);
    }

    function formatPrice(value) {
        return 'Nu. ' + Number(value).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
    }

    function recalcCartSummary() {
        let subtotal = 0;
        const cartRows = document.querySelectorAll('.cart-item-card');

        cartRows.forEach(row => {
            const unitPriceInput = row.querySelector('.unit-price');
            const quantityInput = row.querySelector('.cart-qty-input');
            const lineTotalEl = row.querySelector('.item-line-total');
            const unitPrice = Number(unitPriceInput?.value || 0);
            const quantity = Math.max(1, Number(quantityInput?.value || 1));

            const itemTotal = unitPrice * quantity;
            subtotal += itemTotal;

            if (lineTotalEl) {
                lineTotalEl.textContent = formatPrice(itemTotal);
            }
        });

        const deliveryFee = getSelectedDeliveryFee(subtotal);
        const finalTotal = subtotal + deliveryFee;
        updateDeliveryFeeDisplay(subtotal, deliveryFee);

        document.querySelectorAll('.cart-subtotal').forEach(el => {
            el.textContent = formatPrice(subtotal);
        });

        document.querySelectorAll('.cart-total').forEach(el => {
            el.textContent = formatPrice(finalTotal);
        });

        const itemCountElement = document.querySelector('.cart-item-count');
        if (itemCountElement) {
            itemCountElement.textContent = cartRows.length;
        }
    }

    function recalcRowTotal(form) {
        const quantityInput = form.querySelector('.cart-qty-input');
        const unitPrice = Number(form.querySelector('.unit-price').value);
        const lineTotalEl = form.closest('.cart-item-price-col').querySelector('.item-line-total');

        let quantity = Math.max(1, Number(quantityInput.value));
        quantity = Math.min(Number(quantityInput.max || quantity), quantity);
        quantityInput.value = quantity;

        const lineTotal = unitPrice * quantity;
        lineTotalEl.textContent = formatPrice(lineTotal);
        recalcCartSummary();
    }

    document.querySelectorAll('.qty-btn').forEach(button => {
        button.addEventListener('click', function () {
            const direction = Number(this.dataset.change);
            const wrapper = this.closest('.cart-update-form');
            const qtyInput = wrapper.querySelector('.cart-qty-input');
            const min = Number(qtyInput.min || 1);
            const max = Number(qtyInput.max || 9999);
            let value = Number(qtyInput.value || 1) + direction;
            if (value < min) value = min;
            if (value > max) value = max;
            qtyInput.value = value;
            recalcRowTotal(wrapper);

            if (isCustomer) {
                const form = wrapper.closest('form');
                if (form) form.submit();
            }
        });
    });

    document.querySelectorAll('.cart-qty-input').forEach(input => {
        let debounceTimer;
        input.addEventListener('input', function () {
            const wrapper = this.closest('.cart-update-form');
            recalcRowTotal(wrapper);
            clearTimeout(debounceTimer);
            if (isCustomer) {
                const form = wrapper.closest('form');
                debounceTimer = setTimeout(() => { if (form) form.submit(); }, 600);
            }
        });
    });

    function openDeleteModal(form) {
        activeDeleteForm = form;
        deleteConfirmModal.classList.remove('modal-hidden');
        deleteConfirmModal.setAttribute('aria-hidden', 'false');
    }

    function closeDeleteModal() {
        activeDeleteForm = null;
        deleteConfirmModal.classList.add('modal-hidden');
        deleteConfirmModal.setAttribute('aria-hidden', 'true');
    }

    document.querySelectorAll('.delete-cart-item').forEach(button => {
        button.addEventListener('click', function () {
            const form = this.closest('.cart-delete-form');
            if (!form) return;
            openDeleteModal(form);
        });
    });

    if (cancelDeleteBtn) {
        cancelDeleteBtn.addEventListener('click', closeDeleteModal);
    }

    if (confirmDeleteBtn) {
        confirmDeleteBtn.addEventListener('click', function () {
            if (activeDeleteForm) {
                activeDeleteForm.submit();
            }
        });
    }

    if (deleteConfirmModal) {
        deleteConfirmModal.addEventListener('click', function (event) {
            if (event.target === deleteConfirmModal) {
                closeDeleteModal();
            }
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && deleteConfirmModal && !deleteConfirmModal.classList.contains('modal-hidden')) {
                closeDeleteModal();
            }
        });
    }

    if (dzongkhagSelect) {
        const savedDzongkhag = localStorage.getItem('selected-dzongkhag');
        if (savedDzongkhag) {
            const matchingOption = Array.from(dzongkhagSelect.options).find(option => option.value === savedDzongkhag || option.text === savedDzongkhag);
            if (matchingOption) {
                dzongkhagSelect.value = matchingOption.value;
                localStorage.setItem('selected-dzongkhag', matchingOption.value || '');
                syncDeliveryLocationToSession(matchingOption.value);
            }
        }

        dzongkhagSelect.addEventListener('change', function () {
            localStorage.setItem('selected-dzongkhag', dzongkhagSelect.value || '');
            syncDeliveryLocationToSession(dzongkhagSelect.value || '');
            recalcCartSummary();
        });
    }

    const proceedToCheckoutBtn = document.getElementById('proceedToCheckoutBtn');
    if (proceedToCheckoutBtn && dzongkhagSelect) {
        proceedToCheckoutBtn.addEventListener('click', async function (event) {
            const selectedDzongkhag = dzongkhagSelect.value || localStorage.getItem('selected-dzongkhag') || '';
            if (!selectedDzongkhag) {
                return;
            }

            event.preventDefault();

            try {
                await syncDeliveryLocationToSession(selectedDzongkhag);
            } catch (error) {
                // Continue navigation even if session sync fails; the local selection is still preserved.
            }

            window.location.href = this.href;
        });
    }

    // Initial summary compute when page loads
    recalcCartSummary();
</script>
@endsection
