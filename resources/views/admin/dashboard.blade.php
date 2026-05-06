@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="container-fluid">
        <div class="row g-3">
            <div class="col-12 col-md-3">
                <div class="p-3 bg-white card-stats">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-uppercase" style="font-weight:700; font-size:0.85rem; color:#6d4b42;">Total Products</div>
                            <div style="font-weight:800; font-size:1.6rem;">{{ number_format($totalProducts) }}</div>
                            <small class="text-success">{{ $totalProducts > 0 ? '+'.min(99, round($totalProducts * 0.03)).' new this week' : '+0 new this week' }}</small>
                        </div>
                            <div class="rounded-circle" style="background:#efe7e3; width:56px; height:56px; display:flex; align-items:center; justify-content:center;">
                                <i class="fas fa-box-open accent-blue" style="font-size:20px;"></i>
                            </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-3">
                <div class="p-3 bg-white card-stats" style="background: linear-gradient(180deg, rgba(243,139,31,0.06), rgba(255,255,255,0.02));">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-uppercase" style="font-weight:700; font-size:0.85rem; color:#8b5a3a;">Pending Approval</div>
                            <div style="font-weight:800; font-size:1.6rem;">{{ number_format($pendingApprovals) }}</div>
                            <small class="text-muted">Waiting for admin</small>
                        </div>
                        <div class="rounded-circle" style="background:#efe7e3; width:56px; height:56px; display:flex; align-items:center; justify-content:center;">
                            <i class="fas fa-hourglass-half accent-accent" style="font-size:20px;"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-3">
                <div class="p-3 bg-white card-stats" style="background: linear-gradient(180deg, rgba(24,119,242,0.04), rgba(255,255,255,0.02));">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-uppercase" style="font-weight:700; font-size:0.85rem; color:#6d4b42;">Orders Received</div>
                            <div style="font-weight:800; font-size:1.6rem;">{{ number_format($ordersReceived) }}</div>
                            <small class="text-muted">no pending orders</small>
                        </div>
                        <div class="rounded-circle" style="background:#efe7e3; width:56px; height:56px; display:flex; align-items:center; justify-content:center;">
                            <i class="fas fa-shopping-cart" style="font-size:20px; color:#5e2f24;"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-3">
                <div class="p-3 bg-white card-stats" style="background: linear-gradient(180deg, rgba(46,200,125,0.04), rgba(255,255,255,0.02));">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-uppercase" style="font-weight:700; font-size:0.85rem; color:#6d4b42;">Completed Sales</div>
                            <div style="font-weight:800; font-size:1.6rem;">Nu. {{ number_format($completedSales, 2) }}</div>
                            <small class="text-success">+12% vs last month</small>
                        </div>
                        <div class="rounded-circle" style="background:#efe7e3; width:56px; height:56px; display:flex; align-items:center; justify-content:center;">
                            <i class="fas fa-check-circle" style="font-size:20px; color:#5e2f24;"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 mt-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Recent Orders</h5>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Order #</th>
                                        <th>Item</th>
                                        <th>Customer</th>
                                        <th>Earnings</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentOrders as $order)
                                        <tr>
                                            <td>{{ $order->order_number }}</td>
                                            <td>{{ $order->first_item_name ?? '—' }}</td>
                                            <td>{{ $order->customer_name ?? '—' }}</td>
                                            <td>Nu. {{ number_format($order->total_amount, 2) }}</td>
                                            <td>{{ ucfirst(str_replace('_', ' ', $order->status ?? $order->fulfillment_status ?? 'unknown')) }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="5">No recent orders</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 mt-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title mb-0">Smart Review Queue</h5>
                            <a href="{{ route('admin.reviews') }}" class="btn btn-sm btn-outline-primary">Open Moderation Queue</a>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-6 col-md-3">
                                <div class="p-3 rounded" style="background:#fff7ea; border:1px solid #f3d7a9;">
                                    <div class="text-muted small">Pending Reviews</div>
                                    <div style="font-weight:800; font-size:1.5rem;">{{ number_format($reviewStats['pending'] ?? 0) }}</div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="p-3 rounded" style="background:#fff1f1; border:1px solid #f3c0c0;">
                                    <div class="text-muted small">Flagged</div>
                                    <div style="font-weight:800; font-size:1.5rem;">{{ number_format($reviewStats['flagged'] ?? 0) }}</div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="p-3 rounded" style="background:#eef9ff; border:1px solid #bddff3;">
                                    <div class="text-muted small">Reported</div>
                                    <div style="font-weight:800; font-size:1.5rem;">{{ number_format($reviewStats['reported'] ?? 0) }}</div>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="p-3 rounded" style="background:#f0fff3; border:1px solid #bfe7c8;">
                                    <div class="text-muted small">Auto Approved</div>
                                    <div style="font-weight:800; font-size:1.5rem;">{{ number_format($reviewStats['auto_approved'] ?? 0) }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Priority</th>
                                        <th>Item</th>
                                        <th>Reviewer</th>
                                        <th>Rating</th>
                                        <th>Status</th>
                                        <th>Reason</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($priorityReviewQueue as $review)
                                        <tr>
                                            <td>
                                                @if((int) $review->moderation_priority === 1)
                                                    <span class="badge bg-danger">P1</span>
                                                @elseif((int) $review->moderation_priority === 2)
                                                    <span class="badge bg-warning text-dark">P2</span>
                                                @else
                                                    <span class="badge bg-secondary">P3</span>
                                                @endif
                                            </td>
                                            <td>{{ $review->item_name }}</td>
                                            <td>{{ $review->customer_name }}</td>
                                            <td>{{ (int) $review->rating }}/5</td>
                                            <td>
                                                <span class="badge {{ $review->moderation_status === 'flagged' ? 'bg-danger' : 'bg-warning text-dark' }}">
                                                    {{ ucfirst($review->moderation_status) }}
                                                </span>
                                            </td>
                                            <td>{{ $review->moderation_reason ?: '—' }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="6">No pending or flagged reviews right now.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
