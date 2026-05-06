@extends('layouts.app')

@section('content')
<div class="row g-4">
    <div class="col-md-6">
        @php
            $mainImage = $item->image_path ?: ($images->count() ? $images->first()->image_url : null);
        @endphp
        <img src="{{ $mainImage ? asset('storage/' . $mainImage) : 'https://via.placeholder.com/800x500?text=No+Image' }}" alt="{{ $item->name }}" class="img-fluid rounded">
        @if($images->count())
            <div class="row mt-2 g-2">
                @foreach($images as $img)
                    <div class="col-4">
                        <img src="{{ asset('storage/' . $img->image_url) }}" class="img-fluid rounded" alt="item">
                    </div>
                @endforeach
            </div>
        @endif
    </div>
    <div class="col-md-6">
        <h2>{{ $item->name }}</h2>
        <p class="small-muted">Category: {{ $item->category_name }} | Seller: {{ $item->seller_name }}</p>
        <p>
            <strong>Price:</strong>
            @if(!empty($item->has_discount))
                <span style="text-decoration:line-through; color:#8b96ad; margin-right:6px;">Nu. {{ number_format($item->original_price, 2) }}</span>
                <span style="color:#0f7d3f; font-weight:700;">Nu. {{ number_format($item->final_price, 2) }}</span>
            @else
                Nu. {{ number_format($item->final_price ?? $item->price, 2) }}
            @endif
        </p>
        <p><strong>Size:</strong> {{ $item->size ?: 'N/A' }}</p>
        <p><strong>Color:</strong> {{ $item->color ?: 'N/A' }}</p>
        <p><strong>Condition:</strong> {{ $item->condition }}</p>
        <p><strong>Location:</strong> {{ $item->location }}</p>
        <p>{{ $item->description }}</p>

        @if(session('auth_role') === 'customer')
            @php $cartId = $item->items_id ?? $item->id ?? 0; @endphp
            <form method="POST" action="@if(session()->has('auth_id') && session('auth_id')){{ route('cart.store', $cartId) }}@else{{ route('cart.store.guest', $cartId) }}@endif" class="row g-2" @if(!session()->has('auth_id') || !session('auth_id')) class="guest-add-form row g-2" data-item-id="{{ $cartId }}" data-item-price="{{ $item->final_price ?? $item->price ?? 0 }}" @endif>
                @csrf
                <div class="col-4">
                    <input type="number" min="1" max="{{ $item->quantity }}" name="quantity" value="1" class="form-control">
                </div>
                <div class="col-8 d-grid">
                    <button class="btn btn-primary">Add to Cart</button>
                </div>
            </form>
        @else
            <a href="{{ route('auth.login') }}" class="btn btn-primary">Login to Order</a>
        @endif
    </div>
</div>

<div class="card mt-4">
    <div class="card-body">
        <h5 class="card-title">Reviews</h5>
        @forelse($reviews as $review)
            <div class="border-bottom py-2">
                <div><strong>{{ $review->first_name }} {{ $review->last_name }}</strong> ({{ $review->rating }}/5)</div>
                <div class="small-muted">{{ $review->comment }}</div>
            </div>
        @empty
            <p class="small-muted mb-0">No reviews yet.</p>
        @endforelse
    </div>
</div>
@endsection
