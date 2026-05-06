@extends('layouts.seller')

@section('title', 'My Products')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">My Products</h3>
    <a href="{{ route('seller.items.create') }}" class="btn btn-primary">Add New Product</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <small class="text-muted">Total Products</small>
                <h3 class="mt-2">{{ $totalProducts }}</h3>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <small class="text-muted">Revenue</small>
                <h3 class="mt-2">Nu. {{ number_format($totalRevenue, 2) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <small class="text-muted">Total Sold</small>
                <h3 class="mt-2">{{ $totalSold }}</h3>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <small class="text-muted">Best Seller</small>
                <h5 class="mt-2 mb-0">{{ $bestSelling ? $bestSelling->name : '—' }}</h5>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <div class="row g-2 align-items-center mb-3">
            <div class="col-md-5">
                <input class="form-control form-control-sm" type="text" placeholder="Search my products...">
            </div>
            <div class="col-md-2">
                <select class="form-select form-select-sm">
                    <option value="">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="rejected">Rejected</option>
                </select>
            </div>
            <div class="col-md-2">
                <select class="form-select form-select-sm">
                    <option value="">All Categories</option>
                    @foreach(DB::table('categories')->orderBy('name')->get() as $category)
                        <option value="{{ $category->categories_id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-borderless align-middle">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Sold</th>
                        <th>Revenue</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>
                                <strong>{{ $product->name }}</strong><br>
                                <small class="text-muted">{{ $product->category_name ?? 'Uncategorized' }}</small>
                            </td>
                            <td>{{ $product->category_name ?? '—' }}</td>
                            <td>Nu. {{ number_format($product->price, 2) }}</td>
                            <td>{{ $product->quantity }} @if($product->quantity <= 0)<span class="badge bg-danger ms-1">Out of stock</span>@endif</td>
                            <td>{{ $product->total_sold }}</td>
                            <td>Nu. {{ number_format($product->revenue, 2) }}</td>
                            <td>
                                @if($product->status === 'approved')
                                    <span class="badge bg-success">Approved</span>
                                @elseif($product->status === 'pending')
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @elseif($product->status === 'rejected')
                                    <span class="badge bg-danger">Rejected</span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst($product->status) }}</span>
                                @endif
                                @if($product->stock_state === 'stock_out' && $product->quantity > 0)
                                    <span class="badge bg-secondary ms-1">Hidden</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('seller.items.edit', ['itemId' => $product->items_id]) }}" class="text-secondary me-3" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('seller.items.toggle', ['itemId' => $product->items_id]) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-primary py-0 px-2" title="Toggle visibility">
                                        {{ $product->stock_state === 'stock_out' ? 'Show' : 'Hide' }}
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('seller.items.destroy', ['itemId' => $product->items_id]) }}" class="d-inline ms-1" onsubmit="return confirm('Delete this product?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center">No products found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection