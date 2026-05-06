@extends('layouts.admin')

@section('title', 'Edit Product')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Edit Product</h5>
        <div>
            <a href="{{ route('admin.product.verify', ['itemId' => $item->items_id]) }}" class="btn btn-sm btn-outline-secondary">Back to Product</a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.product.update', ['itemId' => $item->items_id]) }}">
                @csrf

                <div class="row mb-3">
                    <div class="col-md-8">
                        <label class="form-label">Name</label>
                        <input name="name" class="form-control form-control-lg" value="{{ old('name', $item->name) }}" required />
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Price</label>
                        <input name="price" class="form-control" value="{{ old('price', $item->price) }}" required />
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Category</label>
                        <input name="category" class="form-control" value="{{ old('category', $item->category_name ?? '') }}" placeholder="Type or paste category" />
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Location</label>
                        <input name="location" class="form-control" value="{{ old('location', $item->location) }}" />
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4">{{ old('description', $item->description) }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Condition</label>
                        <input name="condition" class="form-control" value="{{ old('condition', $item->condition) }}" />
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Size</label>
                        <input name="size" class="form-control" value="{{ old('size', $item->size) }}" />
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Color</label>
                        <input name="color" class="form-control" value="{{ old('color', $item->color) }}" />
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Quantity</label>
                        <input name="quantity" type="number" class="form-control" value="{{ old('quantity', $item->quantity) }}" />
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-primary">Save Changes</button>
                    <a href="{{ route('admin.products.pending') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
