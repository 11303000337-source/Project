@extends('layouts.admin')

@section('title', 'Orders Dashboard')

@section('content')
<div class="container-fluid">

    <div class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="p-3" style="border-radius:12px; background:#fff;">
                <div class="small text-muted">Total Revenue</div>
                <div class="h4 mb-0">Nu. {{ number_format($totalRevenue,2) }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-3" style="border-radius:12px; background:#fff;">
                <div class="small text-muted">Total Orders</div>
                <div class="h4 mb-0">{{ $totalOrders }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-3" style="border-radius:12px; background:#fff;">
                <div class="small text-muted">Pending Orders</div>
                <div class="h4 mb-0">{{ $pendingOrders }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-3" style="border-radius:12px; background:#fff;">
                <div class="small text-muted">Avg Order Value</div>
                <div class="h4 mb-0">Nu. {{ number_format($avgOrderValue,2) }}</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.orders') }}" class="mb-3">
                <div class="row g-2 mb-3">
                    <div class="col-12 col-md-4">
                        <input name="search" type="text" class="form-control form-control-sm" placeholder="Search orders, customers, or emails..." value="{{ $search }}" />
                    </div>
                    <div class="col-12 col-md-2">
                        <button type="submit" class="btn btn-primary btn-sm w-100">Search</button>
                    </div>
                    @if($search)
                        <div class="col-12 col-md-2">
                            <a href="{{ route('admin.orders') }}" class="btn btn-secondary btn-sm w-100">Clear</a>
                        </div>
                    @endif
                </div>
            </form>

            <div class="table-responsive">
                <table id="ordersTable" class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Order Number</th>
                            <th>Customer</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Payment</th>
                            <th>Items</th>
                            <th class="text-end">Amount</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders as $o)
                            @php
                                $itemsCount = DB::table('order_items')->where('order_id', $o->orders_id)->count();
                                $email = DB::table('customers')->where('customer_id', $o->customer_id)->value('email');
                                $payment = DB::table('payments')->where('order_id', $o->orders_id)->first();
                                $paymentStatus = $payment ? $payment->status : 'unpaid';
                            @endphp
                            <tr data-status="{{ strtolower($o->fulfillment_status ?? 'placed') }}">
                                <td><strong>{{ $o->order_number ?? ('ORD-' . $o->orders_id) }}</strong></td>
                                <td>{{ $o->customer_name ?? '—' }}</td>
                                <td class="text-muted">{{ $email ?? '—' }}</td>
                                <td>
                                    @php $st = strtolower($o->fulfillment_status ?? 'placed'); @endphp
                                    @if($st === 'completed' || $st === 'delivered')
                                        <span class="badge" style="background:#dff7e6;color:#1f8f3e;">{{ ucfirst($st) }}</span>
                                    @elseif($st === 'processing' || $st === 'shipped')
                                        <span class="badge" style="background:#e6f2ff;color:#0d6efd;">{{ ucfirst($st) }}</span>
                                    @elseif($st === 'placed')
                                        <span class="badge" style="background:#fff7e6;color:#f39c12;">{{ ucfirst($st) }}</span>
                                    @elseif($st === 'cancelled' || $st === 'refunded')
                                        <span class="badge bg-danger">{{ ucfirst($st) }}</span>
                                    @elseif($st === 'disputed')
                                        <span class="badge bg-warning">{{ ucfirst($st) }}</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($st) }}</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $paymentMethod = $o->payment_method ?? 'cash_on_delivery';
                                        $paymentStatus = strtolower($o->payment_status ?? 'pending');
                                    @endphp
                                    @if($paymentStatus === 'paid')
                                        <span class="badge bg-success">{{ ucfirst($paymentMethod === 'cash_on_delivery' ? 'COD' : 'Online') }} - Paid</span>
                                    @elseif($paymentStatus === 'failed')
                                        <span class="badge bg-danger">{{ ucfirst($paymentMethod === 'cash_on_delivery' ? 'COD' : 'Online') }} - Failed</span>
                                    @else
                                        <span class="badge bg-warning">{{ ucfirst($paymentMethod === 'cash_on_delivery' ? 'COD' : 'Online') }} - Pending</span>
                                    @endif
                                </td>
                                <td>{{ $itemsCount }}</td>
                                <td class="text-end"><strong>Nu. {{ number_format($o->total_amount,2) }}</strong></td>
                                <td>{{ \Carbon\Carbon::parse($o->created_at)->format('d/m/Y') }}</td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('admin.orders.show', $o->orders_id) }}" class="btn btn-outline-primary" title="View Details">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <button type="button" class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#statusModal{{ $o->orders_id }}" title="Change Status">
                                            <i class="bi bi-arrow-repeat"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#cancelModal{{ $o->orders_id }}" title="Cancel Order">
                                            <i class="bi bi-x-circle"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Status Update Modal -->
                            <div class="modal fade" id="statusModal{{ $o->orders_id }}" tabindex="-1">
                                <div class="modal-dialog modal-sm">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Change Order Status</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('admin.orders.update-status', $o->orders_id) }}" method="POST">
                                            @csrf
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label">New Status</label>
                                                    <select name="status" class="form-select form-select-sm" required>
                                                        <option value="">Select status</option>
                                                        <option value="placed" {{ ($o->fulfillment_status ?? 'placed') === 'placed' ? 'selected' : '' }}>Placed</option>
                                                        <option value="processing" {{ ($o->fulfillment_status ?? 'placed') === 'processing' ? 'selected' : '' }}>Processing</option>
                                                        <option value="shipped" {{ ($o->fulfillment_status ?? 'placed') === 'shipped' ? 'selected' : '' }}>Shipped</option>
                                                        <option value="delivered" {{ ($o->fulfillment_status ?? 'placed') === 'delivered' ? 'selected' : '' }}>Delivered</option>
                                                        <option value="cancelled" {{ ($o->fulfillment_status ?? 'placed') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-primary btn-sm">Update</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Cancel Order Modal -->
                            <div class="modal fade" id="cancelModal{{ $o->orders_id }}" tabindex="-1">
                                <div class="modal-dialog modal-sm">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Cancel Order</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('admin.orders.cancel', $o->orders_id) }}" method="POST">
                                            @csrf
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label">Reason for cancellation</label>
                                                    <textarea name="reason" class="form-control form-control-sm" rows="3" placeholder="Enter reason..." required></textarea>
                                                </div>
                                                <div class="alert alert-warning alert-sm mb-0">
                                                    <small>This action will mark the order as cancelled.</small>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-danger btn-sm">Confirm Cancel</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
                @if($search && count($recentOrders) === 0)
                    <div class="text-center py-4 text-muted">
                        <p>No orders found for "<strong>{{ $search }}</strong>"</p>
                    </div>
                @elseif($search)
                    <div class="text-muted small mt-2">
                        Found {{ count($recentOrders) }} order(s) matching your search
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
