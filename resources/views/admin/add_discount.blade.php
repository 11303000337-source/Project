@extends('layouts.admin')

@section('title', 'Admin - Add Discount')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex align-items-center mb-5">
        <a href="javascript:history.back()" class="btn btn-outline-secondary rounded-circle p-2 me-3" aria-label="Go back" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; transition: all 0.3s ease;">
            <i class="bi bi-chevron-left fs-5"></i>
        </a>
        <div>
            <h2 class="mb-1 fw-bold">Create New Discount</h2>
            <p class="text-muted mb-0">Set up a discount to boost sales on thrifting products.</p>
        </div>
    </div>

    <div class="row gx-4">
        <!-- Main Form Column -->
        <div class="col-lg-8">
            <form action="{{ route('admin.discounts.store') }}" method="POST" id="discountForm">
                @csrf

                <!-- 1. Apply Discount To -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h6 class="card-title mb-3">
                            <span class="text-dark">1. Apply Discount To</span>
                        </h6>
                        <p class="text-muted small mb-3">Choose where this discount will be applied.</p>

                        <div class="btn-group w-100 mb-4" role="group">
                            <input type="radio" class="btn-check" name="target_type" value="product" id="targetProduct" checked>
                            <label class="btn btn-outline-primary" for="targetProduct">
                                <i class="bi bi-box me-2"></i>Single Product
                            </label>

                            <input type="radio" class="btn-check" name="target_type" value="category" id="targetCategory">
                            <label class="btn btn-outline-primary" for="targetCategory">
                                <i class="bi bi-tag me-2"></i>Category
                            </label>

                            <input type="radio" class="btn-check" name="target_type" value="all" id="targetAll">
                            <label class="btn btn-outline-primary" for="targetAll">
                                <i class="bi bi-bag-check me-2"></i>All Products
                            </label>
                        </div>

                        <!-- Single Product Section -->
                        <div id="singleProductWrapper" class="target-wrapper">
                            <label class="form-label fw-semibold" id="singleProductLabel">Select Product <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <select name="target_id" id="productSelect" class="form-select">
                                    <option value="">-- Select a Product --</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->items_id }}"
                                            data-price="{{ $product->price ?? 0 }}"
                                            data-image="{{ $product->image_path ? asset('storage/' . $product->image_path) : '' }}">
                                            {{ $product->name }} - SKU: {{ $product->items_id }} • Stock: {{ $product->quantity ?? 0 }} • Price: Nu{{ number_format($product->price ?? 0, 2) }}
                                        </option>
                                    @endforeach
                                </select>
                                <button class="btn btn-outline-secondary" type="button" id="clearProductTarget">Clear</button>
                            </div>
                        </div>

                        <!-- Category Section -->
                        <div id="categoryWrapper" class="target-wrapper d-none">
                            <label class="form-label fw-semibold" id="categoryLabel">Select Category <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <select name="target_id" id="categorySelect" class="form-select">
                                    <option value="">-- Select a Category --</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->categories_id }}">
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <button class="btn btn-outline-secondary" type="button" id="clearCategoryTarget">Clear</button>
                            </div>
                        </div>

                        <!-- All Products Section -->
                        <div id="allProductsWrapper" class="target-wrapper d-none">
                            <div class="alert alert-info" role="alert">
                                <i class="bi bi-info-circle me-2"></i>
                                <strong>Discount will be applied to all products</strong>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. Discount Details -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h6 class="card-title mb-3">
                            <span class="text-dark">2. Discount Details</span>
                        </h6>

                        <div class="row gx-3 gy-3">
                            <div class="col-md-12">
                                <label class="form-label fw-semibold">Discount Title <span class="text-danger">*</span></label>
                                <input type="text" name="title" id="discountTitle" class="form-control" placeholder="Thrift Week Special – 25% OFF" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Discount Type <span class="text-danger">*</span></label>
                                <select name="type" id="discountType" class="form-select" required>
                                    <option value="percent">Percentage (%)</option>
                                    <option value="fixed">Fixed Amount</option>
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Discount Value <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" step="0.01" min="0" name="value" id="discountValue" class="form-control" placeholder="25" required>
                                    <span class="input-group-text" id="discountSuffix">%</span>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-semibold">Description <span class="text-muted">(Optional)</span></label>
                                <textarea name="description" rows="3" id="discountDescription" class="form-control" placeholder="Limited time offer on selected items. Grab your favorite thrift finds at a discount!"></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. Schedule -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h6 class="card-title mb-3">
                            <span class="text-dark">3. Schedule</span>
                        </h6>

                        <div class="row gx-3 gy-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Start Date & Time <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" name="starts_at" id="discountStartsAt" class="form-control" placeholder="dd/mm/yyyy" autocomplete="off" required>
                                    <button type="button" class="input-group-text btn btn-outline-secondary" id="startDatePicker" aria-label="Open start date picker">
                                        <i class="bi bi-calendar-event"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">End Date & Time <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" name="ends_at" id="discountEndsAt" class="form-control" placeholder="dd/mm/yyyy" autocomplete="off" required>
                                    <button type="button" class="input-group-text btn btn-outline-secondary" id="endDatePicker" aria-label="Open end date picker">
                                        <i class="bi bi-calendar-event"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div id="dateWarning" class="alert alert-warning d-none" role="alert">
                                    <i class="bi bi-exclamation-triangle me-2"></i>
                                    <strong>Warning:</strong> End date must be after the start date.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 4. Rules & Limits -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h6 class="card-title mb-3">
                            <span class="text-dark">4. Rules & Limits</span>
                            <span class="text-muted">(Optional)</span>
                        </h6>

                        <div class="row gx-3 gy-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Minimum Order Amount</label>
                                <div class="input-group">
                                    <span class="input-group-text">Nu</span>
                                    <input type="number" step="0.01" min="0" name="min_order_amount" id="minOrderAmount" class="form-control" placeholder="0.00">
                                </div>
                                <small class="text-muted">No minimum</small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Maximum Discount Amount</label>
                                <div class="input-group">
                                    <span class="input-group-text">Nu</span>
                                    <input type="number" step="0.01" min="0" name="max_discount_amount" id="maxDiscountAmount" class="form-control" placeholder="20.00">
                                </div>
                                <small class="text-muted">Max discount per order</small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Usage Limit</label>
                                <input type="number" min="0" name="usage_limit" id="usageLimit" class="form-control" placeholder="100">
                                <small class="text-muted">Total times this discount can be used</small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Usage Limit Per Customer</label>
                                <input type="number" min="0" name="usage_limit_per_customer" id="usageLimitPerCustomer" class="form-control" placeholder="1">
                                <small class="text-muted">How many times a customer can use</small>
                            </div>

                            <div class="col-md-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="first_time_only" value="1" id="firstTimeOnly">
                                    <label class="form-check-label" for="firstTimeOnly">
                                        First-time customers only
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-5">
                        <i class="bi bi-check-circle me-2"></i>Create Discount
                    </button>
                    <a href="{{ route('admin.discounts') }}" class="btn btn-secondary px-5">
                        <i class="bi bi-x-circle me-2"></i>Cancel
                    </a>
                </div>
            </form>
        </div>

        <!-- Discount Preview Column -->
        <div class="col-lg-4" id="previewColumn">
            <div class="card sticky-top" style="top: 20px;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div>
                            <h6 class="mb-1">
                                <i class="bi bi-eye me-2"></i>Discount Preview
                            </h6>
                            <p class="text-muted small mb-0">See how this discount will appear to customers.</p>
                        </div>
                        <span class="badge bg-success">Live</span>
                    </div>

                    <!-- Product Image -->
                    <div class="mb-4 text-center">
                        <div id="previewProductImage" class="bg-light rounded p-3" style="height: 200px; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='150' height='150' fill='%23ccc' viewBox='0 0 16 16'%3E%3Cpath d='M6 13a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm-3.5 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2z'/%3E%3Cpath d='M6.5 1A.5.5 0 0 0 6 1.5v3H3.802a.5.5 0 0 0-.498.625l.267 1.34a.5.5 0 0 0 .49.375H6v3H1.802a.5.5 0 0 0-.498.625l.267 1.34a.5.5 0 0 0 .49.375H6v3h3v-3h3v-3H9V4.5h3V1.5a.5.5 0 0 0-.5-.5z'/%3E%3C/svg%3E" alt="Product" class="img-fluid" style="max-height: 150px;">
                        </div>
                        <h6 class="mt-3 mb-1" id="previewProductName">Vintage Cargo Pants</h6>
                        <p class="text-muted small mb-0" id="previewProductCategory">Single Product</p>
                    </div>

                    <!-- Price Display -->
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted">Original Price</span>
                            <span id="previewOriginalPrice" class="fw-semibold">Nu29.99</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-danger" id="previewDiscountLabel">Discount (0%)</span>
                            <span id="previewDiscountValue" class="text-danger fw-semibold">-Nu0.00</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold">Final Price</span>
                            <span id="previewFinalPrice" class="text-success fw-bold fs-5">Nu22.49</span>
                        </div>
                    </div>

                    <!-- Savings Badge -->
                    <div class="alert alert-success mb-4" role="alert">
                        <i class="bi bi-check-circle me-2"></i>
                        <strong>You Save</strong>
                        <span id="previewSavings" class="float-end fw-bold">Nu7.50 (25% OFF)</span>
                    </div>

                    <!-- How It Works -->
                    <div class="mb-4">
                        <h6 class="mb-3">
                            <i class="bi bi-question-circle me-2"></i>How it works for customers
                        </h6>
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <i class="bi bi-check-circle text-success me-2"></i>
                                <small>Customers will see the original price struck through</small>
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check-circle text-success me-2"></i>
                                <small>The discount will be applied at checkout</small>
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check-circle text-success me-2"></i>
                                <small>Limited to 1 use per customer</small>
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check-circle text-success me-2"></i>
                                <small id="previewValidityText">Valid from May 25, 2025 to May 31, 2025</small>
                            </li>
                        </ul>
                    </div>

                    <!-- Tips -->
                    <div class="alert alert-light border" role="alert">
                        <h6 class="mb-2">
                            <i class="bi bi-lightbulb text-warning me-2"></i>Tips for Thriving Sales
                        </h6>
                        <p class="small mb-0">Use short, catchy titles and attractive discounts to encourage shoppers to grab more thrift deals!</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<style>
    /* Back Button Styling */
    .btn-outline-secondary {
        border: 2px solid #dee2e6;
        color: #6c757d;
    }

    a.btn-outline-secondary:hover {
        background-color: #f8f9fa;
        border-color: #495057;
        color: #495057;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    a.btn-outline-secondary:active {
        background-color: #e9ecef;
        border-color: #212529;
    }
</style>

<script>
    // Wait for DOM to be ready
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize date pickers with Flatpickr
        const startPicker = flatpickr('#discountStartsAt', {
            enableTime: true,
            dateFormat: 'd/m/Y h:i K',
            time_24hr: false,
            placeholder: 'dd/mm/yyyy',
        });

        const endPicker = flatpickr('#discountEndsAt', {
            enableTime: true,
            dateFormat: 'd/m/Y h:i K',
            time_24hr: false,
            placeholder: 'dd/mm/yyyy',
        });

        // Handle calendar button clicks
        const startDatePicker = document.getElementById('startDatePicker');
        const endDatePicker = document.getElementById('endDatePicker');

        if (startDatePicker) {
            startDatePicker.addEventListener('click', function(e) {
                e.preventDefault();
                startPicker.open();
            });
        }

        if (endDatePicker) {
            endDatePicker.addEventListener('click', function(e) {
                e.preventDefault();
                endPicker.open();
            });
        }
    });

    // Update preview when discount details change
    const discountForm = document.getElementById('discountForm');
    const discountValue = document.getElementById('discountValue');
    const discountType = document.getElementById('discountType');
    const discountTitle = document.getElementById('discountTitle');
    const productSelect = document.getElementById('productSelect');
    const categorySelect = document.getElementById('categorySelect');
    const startsAt = document.getElementById('discountStartsAt');
    const endsAt = document.getElementById('discountEndsAt');
    const previewImage = document.querySelector('#previewProductImage img');
    const defaultPreviewImage = previewImage ? previewImage.src : '';

    // Handle target type change
    const targetTypeRadios = document.querySelectorAll('input[name="target_type"]');
    const singleProductWrapper = document.getElementById('singleProductWrapper');
    const categoryWrapper = document.getElementById('categoryWrapper');
    const allProductsWrapper = document.getElementById('allProductsWrapper');
    const previewColumn = document.getElementById('previewColumn');

    function updateTargetTypeVisibility() {
        const selectedType = document.querySelector('input[name="target_type"]:checked').value;
        
        // Hide all wrappers first
        singleProductWrapper.classList.add('d-none');
        categoryWrapper.classList.add('d-none');
        allProductsWrapper.classList.add('d-none');

        // Show the appropriate wrapper
        if (selectedType === 'product') {
            singleProductWrapper.classList.remove('d-none');
            previewColumn.classList.remove('d-none');
        } else if (selectedType === 'category') {
            categoryWrapper.classList.remove('d-none');
            previewColumn.classList.add('d-none');
        } else if (selectedType === 'all') {
            allProductsWrapper.classList.remove('d-none');
            previewColumn.classList.add('d-none');
        }

        updatePreview();
    }

    // Add event listeners to radio buttons
    targetTypeRadios.forEach(radio => {
        radio.addEventListener('change', updateTargetTypeVisibility);
    });

    // Clear buttons
    const clearProductBtn = document.getElementById('clearProductTarget');
    const clearCategoryBtn = document.getElementById('clearCategoryTarget');

    if (clearProductBtn) {
        clearProductBtn.addEventListener('click', function() {
            productSelect.value = '';
            updatePreview();
        });
    }

    if (clearCategoryBtn) {
        clearCategoryBtn.addEventListener('click', function() {
            categorySelect.value = '';
            updatePreview();
        });
    }

    function formatDateForDatabase(dateStr) {
        if (!dateStr || !dateStr.includes('/')) {
            return dateStr;
        }

        const parts = dateStr.trim().split(' ');
        const dateParts = parts[0].split('/');
        const timeParts = parts[1] ? parts[1].split(':') : ['00', '00'];
        const period = parts[2] ? parts[2].toUpperCase() : 'AM';

        let day = parseInt(dateParts[0], 10);
        let month = parseInt(dateParts[1], 10);
        let year = parseInt(dateParts[2], 10);
        let hours = parseInt(timeParts[0], 10);
        let minutes = parseInt(timeParts[1], 10) || 0;

        if (period === 'PM' && hours !== 12) {
            hours += 12;
        } else if (period === 'AM' && hours === 12) {
            hours = 0;
        }

        const pad = (value) => String(value).padStart(2, '0');
        return `${year}-${pad(month)}-${pad(day)} ${pad(hours)}:${pad(minutes)}:00`;
    }

    // Update form submission to use the correct select field
    discountForm.addEventListener('submit', function(e) {
        const selectedType = document.querySelector('input[name="target_type"]:checked').value;

        const startsAtField = document.getElementById('discountStartsAt');
        const endsAtField = document.getElementById('discountEndsAt');
        if (startsAtField && startsAtField.value) {
            startsAtField.value = formatDateForDatabase(startsAtField.value);
        }
        if (endsAtField && endsAtField.value) {
            endsAtField.value = formatDateForDatabase(endsAtField.value);
        }

        // Clear target_id field first
        let targetIdField = discountForm.querySelector('input[name="target_id"]');
        if (!targetIdField) {
            targetIdField = document.createElement('input');
            targetIdField.type = 'hidden';
            targetIdField.name = 'target_id';
            discountForm.appendChild(targetIdField);
        }

        // Set the target_id based on the selected type
        if (selectedType === 'product') {
            targetIdField.value = productSelect.value;
        } else if (selectedType === 'category') {
            targetIdField.value = categorySelect.value;
        } else if (selectedType === 'all') {
            targetIdField.value = ''; // No target_id for all products
        }

        if (discountForm.getAttribute('data-invalid-dates') === 'true') {
            e.preventDefault();
            alert('Please ensure the end date is after the start date.');
        }
    });

    function validateDates() {
        const dateWarning = document.getElementById('dateWarning');
        
        if (startsAt.value && endsAt.value) {
            // Parse dates from d/m/Y h:i K format (e.g., "04/05/2026 12:30 PM")
            const parseDate = (dateStr) => {
                const parts = dateStr.split(' ');
                const dateParts = parts[0].split('/');
                const timeParts = parts[1] ? parts[1].split(':') : [0, 0];
                const period = parts[2] || 'AM'; // AM or PM
                
                let day = parseInt(dateParts[0], 10);
                let month = parseInt(dateParts[1], 10) - 1; // Month is 0-indexed
                let year = parseInt(dateParts[2], 10);
                let hours = parseInt(timeParts[0], 10);
                let minutes = parseInt(timeParts[1], 10);
                
                // Convert to 24-hour format
                if (period.toUpperCase() === 'PM' && hours !== 12) {
                    hours += 12;
                } else if (period.toUpperCase() === 'AM' && hours === 12) {
                    hours = 0;
                }
                
                return new Date(year, month, day, hours, minutes);
            };

            const startDate = parseDate(startsAt.value);
            const endDate = parseDate(endsAt.value);

            // Check if end date is after start date
            if (endDate <= startDate) {
                dateWarning.classList.remove('d-none');
                discountForm.setAttribute('data-invalid-dates', 'true');
                return false;
            } else {
                dateWarning.classList.add('d-none');
                discountForm.removeAttribute('data-invalid-dates');
                return true;
            }
        }
        return true;
    }

    function updatePreview() {
        const selectedType = document.querySelector('input[name="target_type"]:checked').value;
        let previewProductName = 'Product';
        let previewProductCategory = '';
        let originalPrice = 29.99;

        if (selectedType === 'product') {
            if (productSelect.value) {
                const selectedOption = productSelect.options[productSelect.selectedIndex];
                previewProductName = selectedOption.text.split(' - ')[0] || 'Vintage Cargo Pants';
                const priceData = selectedOption.getAttribute('data-price');
                originalPrice = priceData ? parseFloat(priceData) : 29.99;
                previewProductCategory = 'Single Product';

                const imageUrl = selectedOption.getAttribute('data-image');
                if (previewImage) {
                    previewImage.src = imageUrl || defaultPreviewImage;
                    previewImage.alt = previewProductName;
                }
            } else {
                previewProductName = '-- Select a Product --';
                previewProductCategory = 'Single Product';
                originalPrice = 29.99;
                if (previewImage) {
                    previewImage.src = defaultPreviewImage;
                    previewImage.alt = 'Product';
                }
            }
        } else if (selectedType === 'category') {
            const selectedOption = categorySelect.options[categorySelect.selectedIndex];
            previewProductName = selectedOption.text || 'Category';
            previewProductCategory = 'Category Discount';
            if (previewImage) {
                previewImage.src = defaultPreviewImage;
                previewImage.alt = 'Product';
            }
        } else if (selectedType === 'all') {
            previewProductName = 'All Products';
            previewProductCategory = 'Store-wide Discount';
            if (previewImage) {
                previewImage.src = defaultPreviewImage;
                previewImage.alt = 'Product';
            }
        }

        const discount = parseFloat(discountValue.value) || 0;
        const type = discountType.value;

        let discountAmount = 0;
        if (type === 'percent') {
            discountAmount = (originalPrice * discount) / 100;
        } else {
            discountAmount = discount;
        }

        const finalPrice = originalPrice - discountAmount;

        document.getElementById('previewProductName').textContent = previewProductName;
        document.getElementById('previewProductCategory').textContent = previewProductCategory;
        document.getElementById('previewOriginalPrice').textContent = 'Nu' + originalPrice.toFixed(2);
        document.getElementById('previewFinalPrice').textContent = 'Nu' + finalPrice.toFixed(2);
        document.getElementById('previewDiscountValue').textContent = '-Nu' + discountAmount.toFixed(2);
        document.getElementById('previewSavings').textContent = 'Nu' + discountAmount.toFixed(2) + (type === 'percent' ? ' (' + discount + '% OFF)' : ' OFF');
        const previewDiscountLabel = document.getElementById('previewDiscountLabel');
        if (previewDiscountLabel) {
            previewDiscountLabel.textContent = type === 'percent'
                ? `Discount (${discount}%)`
                : `Discount (Nu ${discount.toFixed(2)})`;
        }
        
        if (startsAt.value && endsAt.value) {
            // Parse dates from d/m/Y h:i K format (e.g., "04/05/2026 12:30 PM")
            const parseDate = (dateStr) => {
                const parts = dateStr.split(' ');
                const dateParts = parts[0].split('/');
                const day = parseInt(dateParts[0], 10);
                const month = parseInt(dateParts[1], 10) - 1; // Month is 0-indexed
                const year = parseInt(dateParts[2], 10);
                return new Date(year, month, day);
            };

            const startDate = parseDate(startsAt.value);
            const endDate = parseDate(endsAt.value);

            // Format dates as "May 25, 2025"
            const formatDateForPreview = (date) => {
                const monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 
                                   'July', 'August', 'September', 'October', 'November', 'December'];
                return `${monthNames[date.getMonth()]} ${date.getDate()}, ${date.getFullYear()}`;
            };

            const startFormatted = formatDateForPreview(startDate);
            const endFormatted = formatDateForPreview(endDate);

            document.getElementById('previewValidityText').textContent = `Valid from ${startFormatted} to ${endFormatted}`;
        }

        // Validate dates
        validateDates();
    }

    discountValue.addEventListener('input', updatePreview);
    discountType.addEventListener('change', updatePreview);
    productSelect.addEventListener('change', updatePreview);
    categorySelect.addEventListener('change', updatePreview);
    startsAt.addEventListener('change', updatePreview);
    endsAt.addEventListener('change', updatePreview);

    // Prevent form submission if dates are invalid
    // (handled in form submit event above)

    // Update suffix based on discount type
    discountType.addEventListener('change', function() {
        const suffix = this.value === 'percent' ? '%' : 'Nu';
        const suffixElement = document.getElementById('discountSuffix');
        if (suffixElement) {
            suffixElement.textContent = suffix;
        }
        updatePreview();
    });

    // Initialize preview on page load
    updateTargetTypeVisibility();
</script>
@endsection