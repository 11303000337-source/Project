@extends('layouts.seller')

@section('title', 'Dashboard - Seller Portal')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-xl-12">
            <div class="row g-3 mb-4">
                <div class="col-md-3 col-sm-6">
                    <div class="card-stats p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-uppercase fw-bold accent-blue">Total Products</small>
                                <div class="h4 fw-bold mt-2" style="color:#5e2f24;">{{ $totalProducts }}</div>
                                <small class="text-muted">+3 new this week</small>
                            </div>
                            <span class="rounded-circle p-3" style="background:#fff4ee;"><i class="fas fa-box" style="color:#5e2f24; font-size:1.2rem;"></i></span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card-stats p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-uppercase fw-bold accent-accent">Pending Approval</small>
                                <div class="h4 fw-bold mt-2" style="color:#d8973a;">{{ $pendingApproval }}</div>
                                <small class="text-muted">Waiting for admin</small>
                            </div>
                            <span class="rounded-circle p-3" style="background:#fff6e8;"><i class="fas fa-hourglass-half" style="color:#d8973a; font-size:1.2rem;"></i></span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card-stats p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-uppercase fw-bold accent-blue">Orders Received</small>
                                <div class="h4 fw-bold mt-2" style="color:#5e2f24;">{{ $totalSales }}</div>
                                <small class="text-muted">{{ $totalSales > 0 ? $totalSales .' need action' : 'no pending orders' }}</small>
                            </div>
                            <span class="rounded-circle p-3" style="background:#fff4ee;"><i class="fas fa-shopping-cart" style="color:#5e2f24; font-size:1.2rem;"></i></span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card-stats p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-uppercase fw-bold accent-accent">Available Balance</small>
                                <div class="h4 fw-bold mt-2" style="color:#d8973a;">Nu. {{ number_format($availableBalance ?? 0,2) }}</div>
                                <small class="text-muted">Payout on May 20</small>
                            </div>
                            <span class="rounded-circle p-3" style="background:#fff6e8;"><i class="fas fa-wallet" style="color:#d8973a; font-size:1.2rem;"></i></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-12">
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="card shadow mb-4 border-0 rounded-lg">
                        <div class="card-header py-3 bg-white border-bottom-0">
                            <h6 class="m-0 font-weight-bold text-primary">Recent Products</h6>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Category</th>
                                            <th>Price</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($recentProducts as $product)
                                        <tr>
                                            <td>{{ Str::limit($product->name, 25) }}</td>
                                            <td>{{ $product->category_name }}</td>
                                            <td>Nu. {{ number_format($product->price, 2) }}</td>
                                            <td>
                                                @if($product->status == 'approved')
                                                    <span class="badge bg-success">Approved</span>
                                                @elseif($product->status == 'pending')
                                                    <span class="badge bg-warning text-dark">Pending</span>
                                                @else
                                                    <span class="badge bg-danger">Rejected</span>
                                                @endif
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-3 text-muted">No products found.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 mb-4">
                    <div class="card shadow mb-4 border-0 rounded-lg">
                        <div class="card-header py-3 bg-white border-bottom-0">
                            <h6 class="m-0 font-weight-bold text-primary">Recent Orders</h6>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>Order #</th>
                                            <th>Item</th>
                                            <th>Earnings</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($recentOrders as $order)
                                        <tr>
                                            <td>{{ $order->order_number }}</td>
                                            <td>{{ Str::limit($order->item_name, 20) }}</td>
                                            <td>Nu. {{ number_format($order->seller_receivable, 2) }}</td>
                                            <td>
                                                @if($order->status == 'delivered')
                                                    <span class="badge bg-success">Delivered</span>
                                                @elseif($order->status == 'pending')
                                                    <span class="badge bg-warning text-dark">Pending</span>
                                                @else
                                                    <span class="badge bg-info">{{ ucfirst($order->status) }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-3 text-muted">No orders yet.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
