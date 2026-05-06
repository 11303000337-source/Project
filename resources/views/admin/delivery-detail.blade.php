@extends('layouts.admin')

@section('title', 'Delivery #' . ($delivery->deliveries_id ?? 'Details'))

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h3>Delivery #{{ $delivery->deliveries_id }}</h3>
                    <div class="text-muted">Order: {{ $delivery->order_number ?? ('ORD-' . $delivery->order_id) }}</div>
                </div>
                <a href="{{ route('admin.deliveries') }}" class="btn btn-secondary btn-sm">Back to Deliveries</a>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-xl-8">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-sm-6 col-lg-3">
                            <p class="mb-1 text-muted">Status</p>
                            <p><strong>{{ $delivery->status }}</strong></p>
                        </div>
                        <div class="col-sm-6 col-lg-3">
                            <p class="mb-1 text-muted">Assigned Rider</p>
                            <p>{{ $delivery->staff_name ?: 'Unassigned' }}</p>
                        </div>
                        <div class="col-sm-6 col-lg-3">
                            <p class="mb-1 text-muted">Pickup</p>
                            <p>{{ $delivery->pickup_location ?: 'N/A' }}</p>
                        </div>
                        <div class="col-sm-6 col-lg-3">
                            <p class="mb-1 text-muted">Destination</p>
                            <p>{{ $delivery->delivery_location ?: 'N/A' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Order and Customer Summary</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Customer</strong></p>
                            <p>{{ $delivery->customer_name ?: 'Guest' }}</p>
                            <p class="text-muted small">{{ $delivery->customer_email ?? 'No email' }}</p>
                            <p class="text-muted small">{{ $delivery->customer_phone ?? 'No phone' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Delivery Address</strong></p>
                            <p>{{ $delivery->full_address ?: 'Not specified' }}</p>
                            <p class="text-muted small">{{ $delivery->dzongkhag ? ucfirst($delivery->dzongkhag) : 'Dzongkhag unknown' }}</p>
                            <p class="text-muted small">{{ $delivery->gewog ?: '' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Delivery Tracking</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Driver</th>
                                <th>Vehicle</th>
                                <th>Location</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tracking as $track)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($track->created_at)->format('d/m/Y H:i') }}</td>
                                    <td>{{ $track->status }}</td>
                                    <td>{{ $track->driver_name ?: '—' }}</td>
                                    <td>{{ $track->vehicle_number ?: '—' }}</td>
                                    <td>{{ $track->pickup_location ?: '—' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">No tracking updates yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Items on Order</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Item</th>
                                <th>Qty</th>
                                <th>Price</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($items as $item)
                                <tr>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->quantity ?? 1 }}</td>
                                    <td>Nu. {{ number_format($item->price, 2) }}</td>
                                    <td class="text-end">Nu. {{ number_format(($item->price * ($item->quantity ?? 1)), 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">No items available.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-4">
            <div class="card mb-3">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Update Assignment</h5>
                </div>
                <div class="card-body">
                    <form method="post" action="{{ route('admin.deliveries.assign', $delivery->deliveries_id) }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Delivery Staff</label>
                            <select class="form-select" name="delivery_staff_id">
                                <option value="">Unassigned</option>
                                @foreach($deliveryStaff as $staff)
                                    <option value="{{ $staff->delivery_staff_id }}"{{ $delivery->delivery_staff_id === $staff->delivery_staff_id ? ' selected' : '' }}>{{ $staff->full_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Save Assignment</button>
                    </form>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Update Delivery Status</h5>
                </div>
                <div class="card-body">
                    <form method="post" action="{{ route('admin.deliveries.update-status', $delivery->deliveries_id) }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status">
                                @foreach($deliveryStatuses as $statusOption)
                                    <option value="{{ $statusOption }}"{{ $delivery->status === $statusOption ? ' selected' : '' }}>{{ $statusOption }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Driver Name</label>
                            <input type="text" name="driver_name" class="form-control" value="{{ old('driver_name', $delivery->staff_name) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Vehicle Number</label>
                            <input type="text" name="vehicle_number" class="form-control" value="{{ old('vehicle_number', $delivery->vehicle_number) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Pickup Location</label>
                            <input type="text" name="pickup_location" class="form-control" value="{{ old('pickup_location', $delivery->pickup_location) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Assign Rider</label>
                            <select class="form-select" name="delivery_staff_id">
                                <option value="">Keep current</option>
                                @foreach($deliveryStaff as $staff)
                                    <option value="{{ $staff->delivery_staff_id }}"{{ $delivery->delivery_staff_id === $staff->delivery_staff_id ? ' selected' : '' }}>{{ $staff->full_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Update Status</button>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Order Payment</h5>
                </div>
                <div class="card-body">
                    <p class="mb-1"><strong>Payment Method:</strong></p>
                    <p>{{ ucwords(str_replace('_', ' ', $delivery->payment_method ?? 'unknown')) }}</p>
                    <p class="mb-1"><strong>Payment Status:</strong></p>
                    <p>{{ ucfirst($delivery->payment_status ?? 'pending') }}</p>
                    <p class="mb-1"><strong>Delivery Fee:</strong></p>
                    <p>Nu. {{ number_format($delivery->delivery_fee ?? 0, 2) }}</p>
                    <p class="mb-1"><strong>Total Amount:</strong></p>
                    <p>Nu. {{ number_format($delivery->total_amount ?? 0, 2) }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection