@extends('layouts.admin')

@section('title', 'Admin - Discounts')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style>
    .discount-card,
    .discount-table-card {
        border: 1px solid rgba(222,226,230,.8);
        border-radius: 1rem;
        box-shadow: 0 1px 18px rgba(48,63,72,.06);
    }
    .discount-toggle-group {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
    }
    .discount-toggle {
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.9rem 1rem;
        border: 1px solid #dee2e6;
        border-radius: 0.85rem;
        background: #fff;
        cursor: pointer;
        transition: border-color .2s, background .2s, color .2s;
        user-select: none;
    }
    .discount-toggle input {
        display: none;
    }
    .discount-toggle.active {
        border-color: #0d6efd;
        background: rgba(13,110,253,.1);
        color: #0d6efd;
    }
    .discount-preview-card {
        background: #f7fdff;
        border: 1px solid rgba(88,186,255,.25);
    }
    .preview-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.9rem;
    }
    .preview-label {
        color: #6c757d;
        font-size: 0.9rem;
    }
    .preview-value {
        font-weight: 700;
        font-size: 1rem;
    }
    .preview-divider {
        border-top: 1px solid rgba(22,22,22,.08);
        margin: 1rem 0;
    }
    .discount-table-header {
        border-bottom: 1px solid rgba(222,226,230,.9);
        padding-bottom: 1.1rem;
    }
    .admin-discount-table {
        border-collapse: separate;
        border-spacing: 0 12px;
        width: 100%;
    }
    .admin-discount-table thead th {
        border-bottom: none;
        font-size: 0.9rem;
        color: #ffffff !important;
    }
    .admin-discount-table tbody tr.discount-row {
        background: #ffffff;
        box-shadow: 0 0 0 1px rgba(222,226,230,.7);
        border-radius: 1rem;
    }
    .admin-discount-table tbody tr.discount-row td {
        padding: 1.25rem 1rem;
        vertical-align: middle;
        border-top: none;
        border-bottom: none;
    }
    .admin-discount-table tbody tr.collapse-row td {
        padding: 0;
        border: none;
        background: transparent;
    }
    .admin-discount-table tbody tr.discount-row:hover {
        background: #f8f9fa;
    }
    .discount-table-card .btn {
        min-width: 120px;
    }
</style>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="mb-1">Discount Management</h5>
            <p class="text-muted mb-0">Set up a new discount for products, categories or your entire store.</p>
        </div>
        <a href="{{ route('admin.discounts.add') }}" class="btn btn-primary">Add Discount</a>
    </div>

    

    <div class="card discount-table-card">
        <div class="card-body">
            <div class="discount-table-header d-flex flex-column flex-md-row justify-content-between align-items-start gap-3 mb-3">
                <div>
                    <h6 class="mb-1">Manage Product Discounts</h6>
                    <p class="text-muted small mb-0">View and manage all product discounts in one place.</p>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="search" class="form-control" placeholder="Search discounts...">
                    </div>
                    <button type="button" class="btn btn-outline-secondary btn-sm">Filters</button>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-borderless align-middle admin-discount-table">
                    <thead class="text-muted">
                        <tr>
                            <th class="ps-0">Product / Target</th>
                            <th>Type</th>
                            <th>Value</th>
                            <th>Starts At</th>
                            <th>Ends At</th>
                            <th>Status</th>
                            <th class="text-end pe-0">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($discounts as $discount)
                            @php
                                $now = \Carbon\Carbon::now();
                                $startsAt = $discount->starts_at ? \Carbon\Carbon::parse($discount->starts_at) : null;
                                $endsAt = $discount->ends_at ? \Carbon\Carbon::parse($discount->ends_at) : null;
                                if (!$discount->is_active) {
                                    $statusText = 'Inactive';
                                    $statusClass = 'bg-secondary';
                                } elseif ($startsAt && $startsAt->isFuture()) {
                                    $statusText = 'Scheduled';
                                    $statusClass = 'bg-info text-white';
                                } elseif ($endsAt && $endsAt->isPast()) {
                                    $statusText = 'Expired';
                                    $statusClass = 'bg-danger text-white';
                                } else {
                                    $statusText = 'Active';
                                    $statusClass = 'bg-success text-white';
                                }
                            @endphp
                            <tr class="discount-row">
                                <td class="ps-0">
                                    <div class="fw-semibold">{{ $discount->title }}</div>
                                    <div class="text-muted small">{{ $discount->description ?: 'No description provided' }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark text-uppercase" style="font-size:0.78rem; letter-spacing:0.04em;">{{ $discount->type }}</span>
                                </td>
                                <td>
                                    @if($discount->type === 'percent')
                                        <span class="fw-semibold text-danger">{{ number_format($discount->value, 0) }}%</span>
                                    @else
                                        <span class="fw-semibold text-danger">Nu. {{ number_format($discount->value, 2) }}</span>
                                    @endif
                                </td>
                                <td>{{ $discount->starts_at ? \Carbon\Carbon::parse($discount->starts_at)->format('d M, Y') : 'Now' }}</td>
                                <td>{{ $discount->ends_at ? \Carbon\Carbon::parse($discount->ends_at)->format('d M, Y') : 'No end' }}</td>
                                <td><span class="badge rounded-pill {{ $statusClass }}">{{ $statusText }}</span></td>
                                <td class="text-end pe-0">
                                    <button class="btn btn-sm btn-outline-primary me-2" type="button" data-bs-toggle="collapse" data-bs-target="#editDiscount{{ $discount->discounts_id }}" aria-expanded="false" aria-controls="editDiscount{{ $discount->discounts_id }}">Edit</button>
                                    <form action="{{ route('admin.discounts.delete', $discount->discounts_id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Delete this discount?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            <tr class="collapse-row">
                                <td colspan="7" class="p-0">
                                    <div class="collapse" id="editDiscount{{ $discount->discounts_id }}">
                                        <div class="card bg-light border-0 shadow-sm rounded-3 mb-3">
                                            <div class="card-body py-3">
                                                <form action="{{ route('admin.discounts.update', $discount->discounts_id) }}" method="POST" class="row g-2 align-items-end">
                                                    @csrf
                                                    <div class="col-md-3">
                                                        <label class="form-label small mb-1">Title</label>
                                                        <input type="text" name="title" value="{{ $discount->title }}" class="form-control form-control-sm" required>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <label class="form-label small mb-1">Type</label>
                                                        <select name="type" class="form-select form-select-sm">
                                                            <option value="percent" {{ $discount->type === 'percent' ? 'selected' : '' }}>Percent</option>
                                                            <option value="fixed" {{ $discount->type === 'fixed' ? 'selected' : '' }}>Fixed</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <label class="form-label small mb-1">Value</label>
                                                        <input type="number" step="0.01" min="0" name="value" value="{{ $discount->value }}" class="form-control form-control-sm" required>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="form-check mt-1">
                                                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="active-{{ $discount->discounts_id }}" {{ $discount->is_active ? 'checked' : '' }}>
                                                            <label class="form-check-label small" for="active-{{ $discount->discounts_id }}">Active</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3 text-end">
                                                        <button type="submit" class="btn btn-sm btn-success">Save Changes</button>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="form-label small mb-1">Starts At</label>
                                                        <div class="input-group input-group-sm">
                                                            <input type="text" name="starts_at" value="{{ $discount->starts_at ? \Carbon\Carbon::parse($discount->starts_at)->format('Y-m-d') : '' }}" class="form-control js-discount-date" placeholder="dd/mm/yyyy" autocomplete="off">
                                                            <button type="button" class="input-group-text js-date-open" aria-label="Open start date picker">
                                                                <i class="bi bi-calendar-event"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="form-label small mb-1">Ends At</label>
                                                        <div class="input-group input-group-sm">
                                                            <input type="text" name="ends_at" value="{{ $discount->ends_at ? \Carbon\Carbon::parse($discount->ends_at)->format('Y-m-d') : '' }}" class="form-control js-discount-date" placeholder="dd/mm/yyyy" autocomplete="off">
                                                            <button type="button" class="input-group-text js-date-open" aria-label="Open end date picker">
                                                                <i class="bi bi-calendar-event"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <label class="form-label small mb-1">Description</label>
                                                        <textarea name="description" rows="2" class="form-control form-control-sm">{{ $discount->description }}</textarea>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">No discounts created yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    (function () {
        if (!window.flatpickr) return;

        const targetRadios = document.querySelectorAll('input[name="target_type"]');
        const targetSelect = document.getElementById('discountTargetSelect');
        const targetLabel = document.getElementById('discountTargetLabel');
        const previewTargetLabel = document.getElementById('previewTargetLabel');
        const previewTargetType = document.getElementById('previewTargetType');
        const discountType = document.getElementById('discountType');
        const discountValue = document.getElementById('discountValue');
        const previewDiscountValue = document.getElementById('previewDiscountValue');
        const previewFinalPrice = document.getElementById('previewFinalPrice');
        const discountSuffix = document.getElementById('discountSuffix');
        const clearTarget = document.getElementById('clearTarget');

        const products = @json($products->map(function ($item) {
            return ['id' => $item->items_id, 'label' => $item->name];
        }));
        const categories = @json($categories->map(function ($item) {
            return ['id' => $item->categories_id, 'label' => $item->name];
        }));
        const originalPrice = 199.99;

        function renderOptions(items) {
            targetSelect.innerHTML = items.map(function (item) {
                return '<option value="' + item.id + '">' + item.label + '</option>';
            }).join('');
        }

        function updateTargetSelector() {
            const selectedType = document.querySelector('input[name="target_type"]:checked').value;
            document.querySelectorAll('.discount-toggle').forEach(function (toggle) {
                toggle.classList.toggle('active', toggle.querySelector('input').checked);
            });

            if (selectedType === 'product') {
                targetLabel.textContent = 'Select Product';
                renderOptions(products);
                targetSelect.disabled = false;
                previewTargetType.textContent = 'Single Product';
            } else if (selectedType === 'category') {
                targetLabel.textContent = 'Select Category';
                renderOptions(categories);
                targetSelect.disabled = false;
                previewTargetType.textContent = 'Category';
            } else {
                targetLabel.textContent = 'All Products';
                targetSelect.innerHTML = '<option value="">All Products</option>';
                targetSelect.disabled = true;
                previewTargetType.textContent = 'All Products';
            }
            updatePreviewTarget();
        }

        function updatePreviewTarget() {
            const selectedOption = targetSelect.options[targetSelect.selectedIndex];
            previewTargetLabel.textContent = selectedOption ? selectedOption.text : 'All Products';
        }

        function updatePreviewPrice() {
            const value = parseFloat(discountValue.value) || 0;
            const type = discountType.value;
            let discountAmount = 0;
            if (type === 'percent') {
                discountAmount = originalPrice * (value / 100);
                discountSuffix.textContent = '%';
            } else {
                discountAmount = value;
                discountSuffix.textContent = 'Nu.';
            }
            discountAmount = Math.min(discountAmount, originalPrice);
            const finalPrice = Math.max(originalPrice - discountAmount, 0);
            previewDiscountValue.textContent = '- $' + discountAmount.toFixed(2) + ' (' + (type === 'percent' ? value.toFixed(0) + '%' : 'Nu. ' + value.toFixed(2)) + ')';
            previewFinalPrice.textContent = '$' + finalPrice.toFixed(2);
        }

        document.querySelectorAll('.js-discount-date').forEach(function (input) {
            flatpickr(input, {
                dateFormat: 'Y-m-d',
                altInput: true,
                altFormat: 'd/m/Y',
                allowInput: false,
                monthSelectorType: 'dropdown'
            });
        });

        document.querySelectorAll('.js-date-open').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const wrapper = btn.closest('.input-group');
                if (!wrapper) return;
                const input = wrapper.querySelector('.js-discount-date');
                if (!input || !input._flatpickr) return;
                input._flatpickr.open();
            });
        });

        targetRadios.forEach(function (radio) {
            radio.addEventListener('change', updateTargetSelector);
        });

        clearTarget.addEventListener('click', function () {
            targetSelect.selectedIndex = 0;
            updatePreviewTarget();
        });

        targetSelect.addEventListener('change', updatePreviewTarget);
        discountType.addEventListener('change', function () {
            updatePreviewPrice();
            document.getElementById('discountSuffix').textContent = discountType.value === 'fixed' ? 'Nu.' : '%';
        });
        discountValue.addEventListener('input', updatePreviewPrice);

        updateTargetSelector();
        updatePreviewPrice();
    })();
</script>
@endsection
