@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row align-items-center mb-4">
        <div class="col-md-8">
            <h1 class="fw-bold">Full Collection</h1>
            <p class="text-muted">Explore our complete product catalog including both discounted and regular-priced items. Discover categories, curated seasonal looks, and find your next favorite piece.</p>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <a href="{{ route('shop.now') }}" class="btn btn-primary">Shop Now Deals</a>
        </div>
    </div>

    <div class="mb-5">
        <div class="row g-4">
            @foreach($categories as $category)
                <div class="col-12 col-sm-6 col-lg-4">
                    <a href="{{ route('categories.show', ['slug' => $category->slug]) }}" class="text-decoration-none text-reset">
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                            <div class="card-img-top bg-secondary" style="height:200px; background-image: linear-gradient(135deg, rgba(0,0,0,0.05), rgba(0,0,0,0.15)); display:flex; align-items:center; justify-content:center; font-size:1.05rem; color:#333; font-weight:700;">
                                {{ $category->name }}
                            </div>
                            <div class="card-body">
                                <p class="mb-0 text-muted">Browse {{ Str::lower($category->name) }}s and curated looks.</p>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>

    <div class="mb-4">
        <h2 class="h4 fw-bold">Featured Products</h2>
        <p class="text-muted">Shop a selection of our latest arrivals, best sellers, and seasonal highlights.</p>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
        @foreach($items as $item)
            <div class="col">
                <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden">
                    <a href="{{ route('items.show', ['id' => $item->items_id]) }}" class="d-block">
                        @if($item->image_path)
                            <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->name }}" class="card-img-top" style="height:220px; object-fit:cover;">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center" style="height:220px;">No image available</div>
                        @endif
                    </a>
                    <div class="card-body d-flex flex-column">
                        <span class="small text-muted">{{ $item->category_name }}</span>
                        <h5 class="card-title mt-2">{{ Str::limit($item->name, 40) }}</h5>
                        <div class="mt-2 mb-3">
                            @if(!empty($item->has_discount))
                                <div class="d-flex align-items-center gap-2">
                                    <span class="text-muted text-decoration-line-through">Nu. {{ number_format($item->original_price, 2) }}</span>
                                    <span class="fw-bold text-success">Nu. {{ number_format($item->final_price, 2) }}</span>
                                </div>
                            @else
                                <span class="fw-bold">Nu. {{ number_format($item->final_price ?? $item->price, 2) }}</span>
                            @endif
                        </div>
                        <div class="mt-auto">
                            <a href="{{ route('items.show', ['id' => $item->items_id]) }}" class="btn btn-outline-primary btn-sm">View Details</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
