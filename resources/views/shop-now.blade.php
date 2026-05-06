@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div>
            <h1 class="fw-bold">Discounted Products</h1>
            <p class="text-muted mb-0">Browse all products with active discounts. Limited time offers, prices updated instantly so you can shop now.</p>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="{{ route('explore.collection') }}" class="btn btn-outline-secondary">Explore Collection</a>
        </div>
    </div>

    @if($items->isEmpty())
        <div class="alert alert-info">There are no discounted items available right now. Check back soon for new sale items.</div>
    @else
        <style>
            .product-card { background: transparent; border: 1px solid rgba(57, 42, 35, 0.08); }
            .product-card .card-body { background: transparent; padding: 1rem 1.1rem 1.25rem; }
            .product-image-wrap { position: relative; overflow: hidden; border-radius: 1.25rem 1.25rem 0 0; }
            .product-image-wrap img { width: 100%; height: 220px; object-fit: cover; display: block; }
            .product-image-fallback { width: 100%; height: 220px; background: #e9e6e2; display: flex; align-items: center; justify-content: center; color: #8f826f; }
            .product-badge { position: absolute; top: 14px; right: 14px; background: #ef4444; color: #fff; border-radius: 999px; padding: 0.55rem 0.9rem; font-weight: 700; font-size: 0.75rem; box-shadow: 0 10px 24px rgba(237, 73, 86, 0.18); }
            .heart-btn { position: absolute; right: 12px; top: 12px; width: 36px; height: 36px; background: rgba(255,255,255,0.96); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; color: #6b5a4f; border: 1px solid rgba(0, 0, 0, 0.05); box-shadow: 0 8px 22px rgba(15, 31, 58, 0.08); }
            .cart-fab { position: absolute; right: 12px; bottom: 12px; background: linear-gradient(180deg, #ff6b6b, #ef4444); color: #fff; width: 44px; height: 44px; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; box-shadow: 0 12px 28px rgba(220, 38, 38, 0.18); border: none; text-decoration: none; }
            .product-title { font-weight: 700; color: #3d2c22; margin-bottom: 0.5rem; font-size: 1.25rem; line-height: 1.25; }
            .product-meta { color: #736158; font-size: 0.9rem; margin-bottom: 1rem; }
            .product-price-row { display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem; }
            .product-price-row .price-original { text-decoration: line-through; color: #8e7f72; font-size: 0.95rem; }
            .product-price-row .price-final { color: #0f7d3f; font-weight: 800; font-size: 1.08rem; }
            .add-to-cart-link { display: inline-flex; align-items: center; gap: 0.5rem; color: #3d2c22; font-weight: 700; text-decoration: none; }
            .add-to-cart-link i { font-size: 1rem; }
        </style>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
            @foreach($items as $item)
                <div class="col">
                    <div class="card product-card h-100 shadow-sm border-0 rounded-4 overflow-hidden">
                        <div class="product-image-wrap">
                            <a href="{{ route('items.show', ['id' => $item->items_id]) }}">
                                @php $imageSource = $item->image_path ?: ($item->fallback_image ?? null); @endphp
                                @if($imageSource)
                                    <img src="{{ asset('storage/' . $imageSource) }}" alt="{{ $item->name }}">
                                @else
                                    <div class="product-image-fallback">No image available</div>
                                @endif
                            </a>
                            @if(!empty($item->has_discount))
                                <div class="product-badge">-{{ round($item->discount_amount / max($item->original_price, 1) * 100) }}%</div>
                            @endif
                            <button type="button" class="heart-btn wishlist-icon" data-item-id="{{ $item->items_id ?? $item->id ?? 0 }}" title="Save to wishlist"><i class="bi bi-heart"></i></button>
                            @if(session('auth_role') === 'customer')
                                @php $cartId = $item->items_id ?? $item->id ?? 0; @endphp
                                <form method="POST" action="@if(session()->has('auth_id') && session('auth_id')){{ route('cart.store', $cartId) }}@else{{ route('cart.store.guest', $cartId) }}@endif" class="position-absolute" style="right:12px;bottom:12px;" @if(!session()->has('auth_id') || !session('auth_id')) data-item-id="{{ $cartId }}" data-item-price="{{ $item->final_price ?? $item->price ?? 0 }}" class="guest-add-form position-absolute" @endif>
                                    @csrf
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="cart-fab" title="Add to cart"><i class="bi bi-cart-fill"></i></button>
                                </form>
                            @else
                                <a href="{{ route('cart.guest') }}" class="cart-fab" title="Add to cart"><i class="bi bi-cart-fill"></i></a>
                            @endif
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="product-title">{{ Str::limit($item->name, 40) }}</h5>
                            <p class="product-meta">{{ $item->category_name }} • {{ $item->location ?? 'Bhutan' }}</p>
                            <div class="product-price-row">
                                @if(!empty($item->has_discount))
                                    <div class="price-original">Nu. {{ number_format($item->original_price, 2) }}</div>
                                @endif
                                <div class="price-final">Nu. {{ number_format($item->final_price ?? $item->price, 2) }}</div>
                            </div>
                            <div class="mt-auto">
                                <a href="{{ session('auth_role') === 'customer' ? route('items.show', ['id' => $item->items_id]) : route('cart.guest') }}" class="add-to-cart-link">
                                    <i class="bi bi-cart3"></i>
                                    Add to Cart
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
