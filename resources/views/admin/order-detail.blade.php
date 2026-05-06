@extends('layouts.admin')

@section('title', 'Order Details - ' . ($order->order_number ?? 'ORD-' . $order->orders_id))

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3>Order #{{ $order->order_number ?? ('ORD-' . $order->orders_id) }}</h3>
                <a href="{{ route('admin.orders') }}" class="btn btn-secondary btn-sm">Back to Orders</a>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <!-- Order Summary -->
        <div class="col-12 col-md-8">
            <div class="card mb-3">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Order Information</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Order Number:</strong></p>
                            <p>{{ $order->order_number ?? ('ORD-' . $order->orders_id) }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Order Date:</strong></p>
                            <p>{{ \Carbon\Carbon::parse($order->created_at)->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Status:</strong></p>
                            <p>
                                @php $st = strtolower($order->fulfillment_status ?? 'placed'); @endphp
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
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Total Amount:</strong></p>
                            <p><strong>Nu. {{ number_format($order->total_amount, 2) }}</strong></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Items Ordered -->
            <div class="card mb-3">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Items Ordered</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Product</th>
                                <th>Seller</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($items as $item)
                                <tr>
                                    <td>{{ $item->name }}</td>
                                    <td>
                                        <div>
                                            <strong>{{ $item->seller_name ?? 'N/A' }}</strong>
                                            @if($item->seller_email)
                                                <br><small class="text-muted">{{ $item->seller_email }}</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td>Nu. {{ number_format($item->price, 2) }}</td>
                                    <td>{{ $item->quantity ?? 1 }}</td>
                                    <td class="text-end">Nu. {{ number_format(($item->price * ($item->quantity ?? 1)), 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">No items found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Payment Information -->
            <div class="card mb-3">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Payment Information</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Payment Method:</strong></p>
                            <p>
                                @if($order->payment_method === 'cash_on_delivery')
                                    <span class="badge bg-info">Cash on Delivery</span>
                                @elseif($order->payment_method === 'online_payment')
                                    <span class="badge bg-primary">Online Payment</span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', $order->payment_method ?? 'unknown')) }}</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Payment Status:</strong></p>
                            <p>
                                @php $paymentStatus = strtolower($order->payment_status ?? 'pending'); @endphp
                                @if($paymentStatus === 'paid')
                                    <span class="badge bg-success">Paid</span>
                                @elseif($paymentStatus === 'failed')
                                    <span class="badge bg-danger">Failed</span>
                                @else
                                    <span class="badge bg-warning">Pending</span>
                                @endif
                            </p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Total Amount:</strong></p>
                            <p><strong>Nu. {{ number_format($order->total_amount, 2) }}</strong></p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Delivery Fee:</strong></p>
                            <p>Nu. {{ number_format($order->delivery_fee ?? 0, 2) }}</p>
                        </div>
                    </div>
                    @if(!empty($payment->payment_screenshot))
                        <div class="mt-4">
                            <p class="mb-1"><strong>Payment Screenshot</strong></p>
                            <a href="{{ asset('storage/' . $payment->payment_screenshot) }}" target="_blank">
                                <img src="{{ asset('storage/' . $payment->payment_screenshot) }}" alt="Payment Screenshot" class="img-fluid rounded" style="max-height: 320px; object-fit: contain; width: 100%;" />
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar: Customer & Shipping Info -->
        <div class="col-12 col-md-4">
            <!-- Customer Information -->
            <div class="card mb-3">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Customer Information</h5>
                </div>
                <div class="card-body">
                    <p class="mb-2">
                        <strong>Name:</strong><br>
                        {{ $order->customer_name ?? 'N/A' }}
                    </p>
                    <p class="mb-2">
                        <strong>Email:</strong><br>
                        <a href="mailto:{{ $order->customer_email }}">{{ $order->customer_email ?? 'N/A' }}</a>
                    </p>
                    <p class="mb-2">
                        <strong>Phone:</strong><br>
                        {{ $order->customer_phone ?? 'N/A' }}
                    </p>
                    <p class="mb-0">
                        <strong>Address:</strong><br>
                        {{ $order->customer_address ?? 'N/A' }}
                    </p>
                </div>
            </div>

            <!-- Delivery Information -->
            <div class="card mb-3">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Delivery Information</h5>
                </div>
                <div class="card-body">
                    <p class="mb-2">
                        <strong>Recipient Name:</strong><br>
                        {{ ($order->first_name ?? '') . ' ' . ($order->last_name ?? '') ?: 'Not specified' }}
                    </p>
                    <p class="mb-2">
                        <strong>Phone:</strong><br>
                        {{ $order->phone_number ?? 'Not specified' }}
                    </p>
                    <p class="mb-2">
                        <strong>Email:</strong><br>
                        {{ $order->email_address ?? 'Not specified' }}
                    </p>
                    <p class="mb-2">
                        <strong>Address:</strong><br>
                        {{ $order->full_address ?? 'Not specified' }}
                    </p>
                    @if($order->dzongkhag || $order->gewog)
                        <p class="mb-0">
                            <strong>Location:</strong><br>
                            {{ $order->dzongkhag ?? '' }} {{ $order->gewog ? ', ' . $order->gewog : '' }}
                        </p>
                    @endif
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Actions</h5>
                </div>
                <div class="card-body">
                    <button type="button" class="btn btn-warning btn-sm w-100 mb-2" data-bs-toggle="modal" data-bs-target="#statusModal">
                        <i class="bi bi-arrow-repeat"></i> Change Status
                    </button>
                    <button type="button" class="btn btn-info btn-sm w-100 mb-2" data-bs-toggle="modal" data-bs-target="#refundModal">
                        <i class="bi bi-arrow-counterclockwise"></i> Refund Order
                    </button>
                    <button type="button" class="btn btn-danger btn-sm w-100 mb-2" data-bs-toggle="modal" data-bs-target="#cancelModal">
                        <i class="bi bi-x-circle"></i> Cancel Order
                    </button>
                    <button type="button" class="btn btn-secondary btn-sm w-100" data-bs-toggle="modal" data-bs-target="#disputeModal">
                        <i class="bi bi-exclamation-triangle"></i> Mark Disputed
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Status Update Modal -->
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Change Order Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.orders.update-status', $order->orders_id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">New Status</label>
                        <select name="status" class="form-select form-select-sm" required>
                            <option value="">Select status</option>
                            <option value="placed" {{ ($order->fulfillment_status ?? 'placed') === 'placed' ? 'selected' : '' }}>Placed</option>
                            <option value="processing" {{ ($order->fulfillment_status ?? 'placed') === 'processing' ? 'selected' : '' }}>Processing</option>
                            <option value="shipped" {{ ($order->fulfillment_status ?? 'placed') === 'shipped' ? 'selected' : '' }}>Shipped</option>
                            <option value="delivered" {{ ($order->fulfillment_status ?? 'placed') === 'delivered' ? 'selected' : '' }}>Delivered</option>
                            <option value="cancelled" {{ ($order->fulfillment_status ?? 'placed') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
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
<div class="modal fade" id="cancelModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cancel Order</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.orders.cancel', $order->orders_id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Reason for cancellation</label>
                        <textarea name="reason" class="form-control form-control-sm" rows="3" placeholder="Enter reason..." required></textarea>
                    </div>
                    <div class="alert alert-danger alert-sm mb-0">
                        <small>⚠️ This action will mark the order as cancelled. This cannot be undone.</small>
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

<!-- Refund Order Modal -->
<div class="modal fade" id="refundModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Refund Order</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.orders.refund', $order->orders_id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Refund Reason</label>
                        <textarea name="reason" class="form-control form-control-sm" rows="3" placeholder="Enter reason for refund..." required></textarea>
                    </div>
                    <div class="alert alert-warning alert-sm mb-0">
                        <small>⚠️ This will process a refund of Nu. {{ number_format($order->total_amount, 2) }} to the customer.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-info btn-sm">Process Refund</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Dispute Modal -->
<div class="modal fade" id="disputeModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Mark Order as Disputed</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.orders.dispute', $order->orders_id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Issue Description</label>
                        <textarea name="issue" class="form-control form-control-sm" rows="3" placeholder="Describe the issue..." required></textarea>
                    </div>
                    <div class="alert alert-warning alert-sm mb-0">
                        <small>⚠️ This will mark the order as disputed for investigation.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-warning btn-sm">Mark Disputed</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
