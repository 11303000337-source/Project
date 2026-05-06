@extends('layouts.admin')

@section('title', 'Deliveries')

@section('content')
<div class="container-fluid">
    <div class="row g-3 mb-3">
        <div class="col-6 col-md-2">
            <div class="card p-3">
                <div class="small text-muted">Picked Up</div>
                <div class="h4 mb-0">{{ number_format($deliveryCounts['picked_up'] ?? 0) }}</div>
            </div>
        </div>
        <div class="col-6 col-md-2">
            <div class="card p-3">
                <div class="small text-muted">In Transit</div>
                <div class="h4 mb-0">{{ number_format($deliveryCounts['in_transit'] ?? 0) }}</div>
            </div>
        </div>
        <div class="col-6 col-md-2">
            <div class="card p-3">
                <div class="small text-muted">Out for Delivery</div>
                <div class="h4 mb-0">{{ number_format($deliveryCounts['out_for_delivery'] ?? 0) }}</div>
            </div>
        </div>
        <div class="col-6 col-md-2">
            <div class="card p-3">
                <div class="small text-muted">Delivered</div>
                <div class="h4 mb-0">{{ number_format($deliveryCounts['delivered'] ?? 0) }}</div>
            </div>
        </div>
        <div class="col-6 col-md-2">
            <div class="card p-3">
                <div class="small text-muted">Returned</div>
                <div class="h4 mb-0">{{ number_format($deliveryCounts['returned'] ?? 0) }}</div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12">
            <div class="card mb-3">
                <div class="card-body">
                    <form method="get" class="row gx-3 gy-3 align-items-end">
                        <div class="col-12 col-md-2">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status">
                                <option value="all"{{ $status === 'all' ? ' selected' : '' }}>All</option>
                                @foreach($deliveryStatuses as $option)
                                    <option value="{{ $option }}"{{ $status === $option ? ' selected' : '' }}>{{ $option }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-2">
                            <label class="form-label">Dzongkhag</label>
                            <select class="form-select" name="dzongkhag">
                                <option value="">Any</option>
                                @foreach($dzongkhags as $key => $name)
                                    <option value="{{ $key }}"{{ $dzongkhag === $key ? ' selected' : '' }}>{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-5">
                            <label class="form-label">Search</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Order, customer, location...">
                            </div>
                        </div>
                        <div class="col-12 col-md-3 d-flex gap-2">
                            <button type="submit" class="btn btn-primary flex-grow-1">Filter</button>
                            <a href="{{ route('admin.deliveries') }}" class="btn btn-outline-secondary flex-grow-1">Reset</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-9">
            <div class="card mt-3">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Delivery</th>
                                    <th>Order</th>
                                    <th>Customer</th>
                                    <th>Dzongkhag</th>
                                    <th>Staff</th>
                                    <th class="text-nowrap">Pickup / Drop</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($deliveries as $delivery)
                                    <tr>
                                        <td>#{{ $delivery->deliveries_id }}</td>
                                        <td>{{ $delivery->order_number ?? ('ORD-' . $delivery->order_id) }}</td>
                                        <td>{{ trim($delivery->customer_name) ?: 'Guest' }}</td>
                                        <td>{{ $delivery->dzongkhag ?? '—' }}</td>
                                        <td>{{ trim($delivery->staff_name) ?: 'Unassigned' }}</td>
                                        <td>
                                            <div>{{ $delivery->pickup_location ?: '—' }}</div>
                                            <div class="text-muted small">→ {{ $delivery->delivery_location ?: '—' }}</div>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $delivery->status === 'Delivered' ? 'success' : ($delivery->status === 'Returned' ? 'danger' : ($delivery->status === 'Out for Delivery' ? 'info' : 'secondary')) }}">
                                                {{ $delivery->status }}
                                            </span>
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($delivery->created_at)->format('d/m/Y H:i') }}</td>
                                        <td class="text-nowrap">
                                            <a href="{{ route('admin.deliveries.show', $delivery->deliveries_id) }}" class="btn btn-sm btn-outline-primary">Details</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="9" class="text-center">No deliveries found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-3">
            <div class="card mb-3">
                <div class="card-header bg-light">
                    <h6 class="mb-0">Dzongkhag Delivery Load</h6>
                </div>
                <div class="card-body">
                    @forelse($dzongkhagCounts as $location => $count)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span>{{ $location ? ucfirst($location) : 'Unknown' }}</span>
                            <strong>{{ $count }}</strong>
                        </div>
                    @empty
                        <div class="text-muted">No delivery assignments found.</div>
                    @endforelse
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-light">
                    <h6 class="mb-0">Delivery Staff</h6>
                </div>
                <div class="card-body">
                    @forelse($deliveryStaff as $staff)
                        <div class="mb-2">
                            <strong>{{ $staff->full_name }}</strong>
                            <div class="text-muted small">ID: {{ $staff->delivery_staff_id }}</div>
                        </div>
                    @empty
                        <div class="text-muted">No active riders available.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection