@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold">{{ $category->name }} Items</h1>
            <p class="small-muted">Showing items in category: <strong>{{ $category->name }}</strong></p>
        </div>
        <a href="{{ route('home') }}" class="btn btn-outline-secondary">Back to Home</a>
    </div>

    <div class="row">
        <aside class="col-xl-3 mb-4">
            <div class="card p-3 sticky-top" style="top: 108px;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Filters</h5>
                    <a href="{{ route('categories.show', ['slug' => $category->slug]) }}" class="btn btn-sm btn-outline-secondary">Clear</a>
                </div>
                <form method="GET" action="{{ route('categories.show', ['slug' => $category->slug]) }}">
                    <div class="mb-3">
                        <label class="form-label">Search</label>
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search items" />
                    </div>

                    <div class="mb-3 position-relative">
                        <label class="form-label">Size</label>
                        @php
                            $standardSizes = ['xs', 's', 'm', 'l', 'xl', 'xxl'];
                            $selectedSizes = array_filter((array) request('size'));
                        @endphp
                        <button type="button" class="form-control dropdown-toggle text-start" id="sizeDropdownToggle" aria-expanded="false" style="cursor:pointer;">
                            <span id="sizeDropdownLabel">{{ count($selectedSizes) ? implode(', ', array_map('strtoupper', $selectedSizes)) : 'All sizes' }}</span>
                        </button>
                        <div id="sizeDropdownMenu" class="border bg-white rounded shadow-sm p-3" style="position:absolute; z-index: 30; width:100%; display:none; max-height:260px; overflow:auto;">
                            <label class="form-check d-flex align-items-center mb-2">
                                <input class="form-check-input all-size-checkbox me-2" type="checkbox" value="all" {{ empty($selectedSizes) ? 'checked' : '' }}>
                                <span class="form-check-label">All sizes</span>
                            </label>
                            <hr class="my-2" />
                            @foreach($standardSizes as $size)
                                <label class="form-check d-flex align-items-center mb-2">
                                    <input class="form-check-input size-checkbox me-2" type="checkbox" name="size[]" value="{{ $size }}" {{ in_array($size, $selectedSizes) ? 'checked' : '' }}>
                                    <span class="form-check-label">{{ strtoupper($size) }}</span>
                                </label>
                            @endforeach
                            @foreach($sizes as $size)
                                @if(!in_array(strtolower($size), $standardSizes))
                                    <label class="form-check d-flex align-items-center mb-2">
                                        <input class="form-check-input size-checkbox me-2" type="checkbox" name="size[]" value="{{ $size }}" {{ in_array($size, $selectedSizes) ? 'checked' : '' }}>
                                        <span class="form-check-label">{{ ucfirst($size) }}</span>
                                    </label>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    <div class="mb-3 position-relative">
                        <label class="form-label">Condition</label>
                        @php
                            $selectedConditions = array_filter((array) request('condition'));
                        @endphp
                        <button type="button" class="form-control dropdown-toggle text-start" id="conditionDropdownToggle" aria-expanded="false" style="cursor:pointer;">
                            <span id="conditionDropdownLabel">{{ count($selectedConditions) ? implode(', ', $selectedConditions) : 'All conditions' }}</span>
                        </button>
                        <div id="conditionDropdownMenu" class="border bg-white rounded shadow-sm p-3" style="position:absolute; z-index: 30; width:100%; display:none; max-height:260px; overflow:auto;">
                            <label class="form-check d-flex align-items-center mb-2">
                                <input class="form-check-input all-condition-checkbox me-2" type="checkbox" value="all" {{ empty($selectedConditions) ? 'checked' : '' }}>
                                <span class="form-check-label">All conditions</span>
                            </label>
                            <hr class="my-2" />
                            @foreach(['Like New', 'Excellent', 'Good', 'Fair'] as $conditionOption)
                                <label class="form-check d-flex align-items-center mb-2">
                                    <input class="form-check-input condition-checkbox me-2" type="checkbox" name="condition[]" value="{{ $conditionOption }}" {{ in_array($conditionOption, $selectedConditions) ? 'checked' : '' }}>
                                    <span class="form-check-label">{{ $conditionOption }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Price range</label>
                        <div class="input-group">
                            <input type="number" name="min_price" class="form-control" placeholder="Min" value="{{ request('min_price') }}" min="0" />
                            <input type="number" name="max_price" class="form-control" placeholder="Max" value="{{ request('max_price') }}" min="0" />
                        </div>
                    </div>

                    <div class="mb-4 position-relative">
                        <label class="form-label">Color</label>
                        @php
                            $selectedColors = array_filter((array) request('color'));
                        @endphp
                        <button type="button" class="form-control dropdown-toggle text-start" id="colorDropdownToggle" aria-expanded="false" style="cursor:pointer;">
                            <span id="colorDropdownLabel">{{ count($selectedColors) ? implode(', ', array_map('ucfirst', $selectedColors)) : 'All colors' }}</span>
                        </button>
                        <div id="colorDropdownMenu" class="border bg-white rounded shadow-sm p-3" style="position:absolute; z-index: 30; width:100%; display:none; max-height:260px; overflow:auto;">
                            <label class="form-check d-flex align-items-center mb-2">
                                <input class="form-check-input all-color-checkbox me-2" type="checkbox" value="all" {{ empty($selectedColors) ? 'checked' : '' }}>
                                <span class="form-check-label">All colors</span>
                            </label>
                            <hr class="my-2" />
                            @foreach($colors as $color)
                                <label class="form-check d-flex align-items-center mb-2">
                                    <input class="form-check-input color-checkbox me-2" type="checkbox" name="color[]" value="{{ $color }}" {{ in_array($color, $selectedColors) ? 'checked' : '' }}>
                                    <span class="form-check-label">{{ ucfirst($color) }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Apply Filters</button>
                </form>
            </div>
        </aside>

        <div class="col-xl-9">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span>Showing {{ $items->firstItem() ?: 0 }} - {{ $items->lastItem() ?: 0 }} of {{ $items->total() }}</span>
                <form method="GET" action="{{ route('categories.show', ['slug' => $category->slug]) }}" class="d-flex gap-2">
                    @foreach(request()->except('sort', 'page') as $k => $v)
                        @if(is_array($v))
                            @foreach($v as $vv)
                                <input type="hidden" name="{{ $k }}[]" value="{{ $vv }}" />
                            @endforeach
                        @else
                            <input type="hidden" name="{{ $k }}" value="{{ $v }}" />
                        @endif
                    @endforeach
                    <select name="sort" class="form-select" onchange="this.form.submit();" style="width: 175px;">
                        <option value="newest" {{ request('sort', 'newest') === 'newest' ? 'selected' : '' }}>Newest</option>
                        <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Oldest</option>
                        <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Price low to high</option>
                        <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Price high to low</option>
                    </select>
                </form>
            </div>

            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        @forelse($items as $item)
            <div class="col">
                <div class="thrift-item-card h-100">
                    <div class="thrift-item-image-wrap position-relative">
                        <button class="wishlist-icon btn btn-sm btn-light rounded-circle" data-item-id="{{ $item->items_id ?? $item->id ?? 0 }}" title="Add to Wishlist">
                            <i class="bi bi-heart"></i>
                        </button>
                        @if($item->image_path)
                            <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->name }}" class="thrift-item-image">
                        @else
                            <div class="text-muted" style="font-size:0.85rem;">No image available</div>
                        @endif
                    </div>
                    <div class="p-4 d-flex flex-column h-100">
                        <h5 class="mb-2 fw-semibold">{{ $item->name }}</h5>
                        <p class="small-muted mb-1">Size: {{ $item->size ?? 'N/A' }} • Condition: {{ $item->condition ?? 'N/A' }}</p>
                        <p class="small-muted mb-3">{{ $item->category_name }} | {{ $item->location }}</p>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold" style="color:#0056d2;">
                                    @if(!empty($item->has_discount))
                                        <span style="text-decoration:line-through; color:#8b96ad; font-weight:500; margin-right:6px;">Nu. {{ number_format($item->original_price, 2) }}</span>
                                        Nu. {{ number_format($item->final_price, 2) }}
                                    @else
                                        Nu. {{ number_format($item->final_price ?? $item->price, 2) }}
                                    @endif
                                </span>
                                <span class="rating-stars"><i class="bi bi-star-fill"></i> 4.5</span>
                            </div>
                        </div>
                        <div class="item-button-group">
                            <a class="btn btn-primary" href="{{ route('items.show', $item->items_id) }}">View Item</a>
                            @if(session('auth_role') === 'customer')
                                @php $cartId = $item->items_id ?? $item->id ?? 0; @endphp
                                <form method="POST" action="@if(session()->has('auth_id') && session('auth_id')){{ route('cart.store', $cartId) }}@else{{ route('cart.store.guest', $cartId) }}@endif" style="flex: 1; margin: 0;" @if(!session()->has('auth_id') || !session('auth_id')) class="guest-add-form" data-item-id="{{ $cartId }}" data-item-price="{{ $item->final_price ?? $item->price ?? 0 }}" @endif>
                                    @csrf
                                    <input type="hidden" name="quantity" value="1">
                                    <button class="btn btn-outline-primary" style="width: 100%;">Add To Cart</button>
                                </form>
                            @else
                                <a class="btn btn-outline-primary" href="{{ route('cart.guest') }}">Add To Cart</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">No items found in this category.</div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $items->withQueryString()->onEachSide(2)->links() }}
    </div>
</div>

<script>
    (function () {
        const dropdown = document.getElementById('sizeDropdownToggle');
        const menu = document.getElementById('sizeDropdownMenu');
        const label = document.getElementById('sizeDropdownLabel');
        const allCheckbox = menu?.querySelector('.all-size-checkbox');
        const options = Array.from(menu?.querySelectorAll('.size-checkbox') || []);

        if (!dropdown || !menu || !label || !allCheckbox) {
            return;
        }

        const updateLabel = () => {
            const checked = options.filter(cb => cb.checked).map(cb => cb.value.toUpperCase());
            if (checked.length === 0) {
                label.textContent = 'All sizes';
                allCheckbox.checked = true;
            } else {
                label.textContent = checked.join(', ');
                allCheckbox.checked = false;
            }
        };

        const syncAllCheckbox = () => {
            if (allCheckbox.checked) {
                options.forEach(cb => cb.checked = false);
                label.textContent = 'All sizes';
            }
        };

        dropdown.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();
            menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
        });

        menu.addEventListener('click', function (event) {
            event.stopPropagation();
        });

        document.addEventListener('click', function (event) {
            if (!dropdown.contains(event.target) && !menu.contains(event.target)) {
                menu.style.display = 'none';
            }
        });

        allCheckbox.addEventListener('change', function () {
            if (this.checked) {
                syncAllCheckbox();
            }
        });

        options.forEach(cb => {
            cb.addEventListener('change', function () {
                if (this.checked) {
                    allCheckbox.checked = false;
                }
                updateLabel();
            });
        });

        updateLabel();
    })();

    // Condition Dropdown Handler
    (function () {
        const dropdown = document.getElementById('conditionDropdownToggle');
        const menu = document.getElementById('conditionDropdownMenu');
        const label = document.getElementById('conditionDropdownLabel');
        const allCheckbox = menu?.querySelector('.all-condition-checkbox');
        const options = Array.from(menu?.querySelectorAll('.condition-checkbox') || []);

        if (!dropdown || !menu || !label || !allCheckbox) {
            return;
        }

        const updateLabel = () => {
            const checked = options.filter(cb => cb.checked).map(cb => cb.value);
            if (checked.length === 0) {
                label.textContent = 'All conditions';
                allCheckbox.checked = true;
            } else {
                label.textContent = checked.join(', ');
                allCheckbox.checked = false;
            }
        };

        const syncAllCheckbox = () => {
            if (allCheckbox.checked) {
                options.forEach(cb => cb.checked = false);
                label.textContent = 'All conditions';
            }
        };

        dropdown.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();
            menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
        });

        menu.addEventListener('click', function (event) {
            event.stopPropagation();
        });

        document.addEventListener('click', function (event) {
            if (!dropdown.contains(event.target) && !menu.contains(event.target)) {
                menu.style.display = 'none';
            }
        });

        allCheckbox.addEventListener('change', function () {
            if (this.checked) {
                syncAllCheckbox();
            }
        });

        options.forEach(cb => {
            cb.addEventListener('change', function () {
                if (this.checked) {
                    allCheckbox.checked = false;
                }
                updateLabel();
            });
        });

        updateLabel();
    })();

    // Color Dropdown Handler
    (function () {
        const dropdown = document.getElementById('colorDropdownToggle');
        const menu = document.getElementById('colorDropdownMenu');
        const label = document.getElementById('colorDropdownLabel');
        const allCheckbox = menu?.querySelector('.all-color-checkbox');
        const options = Array.from(menu?.querySelectorAll('.color-checkbox') || []);

        if (!dropdown || !menu || !label || !allCheckbox) {
            return;
        }

        const updateLabel = () => {
            const checked = options.filter(cb => cb.checked).map(cb => {
                const val = cb.value;
                return val.charAt(0).toUpperCase() + val.slice(1).toLowerCase();
            });
            if (checked.length === 0) {
                label.textContent = 'All colors';
                allCheckbox.checked = true;
            } else {
                label.textContent = checked.join(', ');
                allCheckbox.checked = false;
            }
        };

        const syncAllCheckbox = () => {
            if (allCheckbox.checked) {
                options.forEach(cb => cb.checked = false);
                label.textContent = 'All colors';
            }
        };

        dropdown.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();
            menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
        });

        menu.addEventListener('click', function (event) {
            event.stopPropagation();
        });

        document.addEventListener('click', function (event) {
            if (!dropdown.contains(event.target) && !menu.contains(event.target)) {
                menu.style.display = 'none';
            }
        });

        allCheckbox.addEventListener('change', function () {
            if (this.checked) {
                syncAllCheckbox();
            }
        });

        options.forEach(cb => {
            cb.addEventListener('change', function () {
                if (this.checked) {
                    allCheckbox.checked = false;
                }
                updateLabel();
            });
        });

        updateLabel();
    })();
</script>
@endsection
