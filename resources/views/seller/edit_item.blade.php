@extends('layouts.seller')

@section('title', 'Edit Product')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Edit Product</h3>
    <a href="{{ route('seller.products') }}" class="btn btn-outline-secondary">Back to My Products</a>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">Current Side Images</div>
            <div class="card-body">
                <div class="row g-2 mb-3">
                    @forelse($images as $img)
                        <div class="col-6">
                            <img src="{{ asset('storage/' . $img->image_url) }}" class="img-fluid rounded" />
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="text-muted">No side images uploaded yet.</div>
                        </div>
                    @endforelse
                </div>
                <label class="form-label">Upload Additional Pictures</label>
                <input type="file" class="form-control mb-3" name="images[]" multiple accept="image/*" form="editProductForm">

                <label class="form-label">Upload/Replace Video</label>
                <input type="file" class="form-control" name="video" accept="video/*" form="editProductForm">
                @if($video)
                    <div class="mt-2">
                        <small class="text-success">Existing video attached:</small>
                        <video controls width="100%" style="max-height: 220px;">
                            <source src="{{ asset('storage/' . $video) }}" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">Product Basic Data</div>
            <div class="card-body">
                <form id="editProductForm" method="POST" action="{{ route('seller.items.update', $item->items_id) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Product Name</label>
                            <input type="text" name="name" class="form-control" value="{{ $item->name }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Category</label>
                            <input list="categoryOptions" name="category" class="form-control" placeholder="Type or select a category" value="{{ old('category', optional($categories->firstWhere('categories_id', $item->category_id))->name) }}" required>
                            <datalist id="categoryOptions">
                                @foreach($categories as $category)
                                    <option value="{{ $category->name }}"></option>
                                @endforeach
                            </datalist>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Size</label>
                            <select name="size" class="form-select">
                                <option value="" {{ empty($item->size) ? 'selected' : '' }}>Select size</option>
                                <option value="XS" {{ $item->size == 'XS' ? 'selected' : '' }}>XS</option>
                                <option value="S" {{ $item->size == 'S' ? 'selected' : '' }}>S</option>
                                <option value="M" {{ $item->size == 'M' ? 'selected' : '' }}>M</option>
                                <option value="L" {{ $item->size == 'L' ? 'selected' : '' }}>L</option>
                                <option value="XL" {{ $item->size == 'XL' ? 'selected' : '' }}>XL</option>
                                <option value="XXL" {{ $item->size == 'XXL' ? 'selected' : '' }}>XXL</option>
                                <option value="XXXL" {{ $item->size == 'XXXL' ? 'selected' : '' }}>XXXL</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Color</label>
                            <input type="text" name="color" class="form-control" value="{{ $item->color }}" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Condition</label>
                            <select name="condition" class="form-select" required>
                                <option value="New" {{ $item->condition == 'New' ? 'selected' : '' }}>New</option>
                                <option value="Good" {{ $item->condition == 'Good' ? 'selected' : '' }}>Good</option>
                                <option value="Fair" {{ $item->condition == 'Fair' ? 'selected' : '' }}>Fair</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Location</label>
                            <input type="text" name="location" class="form-control" value="{{ $item->location }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Price</label>
                            <input type="number" step="0.01" min="1" name="price" class="form-control" value="{{ $item->price }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Quantity</label>
                            <input type="number" min="1" name="quantity" class="form-control" value="{{ $item->quantity }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="4" required>{{ $item->description }}</textarea>
                        </div>
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-success">Update Product</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection