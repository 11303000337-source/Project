@extends('layouts.delivery')

@section('title', 'Active Deliveries')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Active Deliveries</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Dzongkhag</th>
                                <th>Status</th>
                                <th>Delivery Method</th>
                                <th>Last Update</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($deliveries as $delivery)
                                <tr>
                                    <td>{{ $delivery->order_number }}</td>
                                    <td>{{ $delivery->customer_name }}</td>
                                    <td>{{ $delivery->dzongkhag ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge bg-{{ $delivery->status === 'Out for Delivery' ? 'info' : 'warning' }}">
                                            {{ $delivery->status }}
                                        </span>
                                    </td>
                                    <td>{{ ucfirst(str_replace('_', ' ', $delivery->delivery_method)) }}</td>
                                    <td>{{ $delivery->updated_at ? \Carbon\Carbon::parse($delivery->updated_at)->format('d/m/Y H:i') : 'N/A' }}</td>
                                    <td>
                                        <a href="#updateModal{{ $delivery->deliveries_id }}" class="btn btn-sm btn-primary" data-bs-toggle="modal">Update Status</a>
                                        <a href="{{ route('delivery.tracking') }}" class="btn btn-sm btn-info">Track</a>
                                    </td>
                                </tr>

                                <!-- Update Status Modal -->
                                <div class="modal fade" id="updateModal{{ $delivery->deliveries_id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Update Delivery Status - {{ $delivery->order_number }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form method="POST" action="{{ route('delivery.status.update', $delivery->deliveries_id) }}" enctype="multipart/form-data">
                                                @csrf
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label">Status</label>
                                                        <select class="form-select" name="status" required>
                                                            <option value="In Transit" {{ $delivery->status == 'In Transit' ? 'selected' : '' }}>In Transit</option>
                                                            <option value="Out for Delivery" {{ $delivery->status == 'Out for Delivery' ? 'selected' : '' }}>Out for Delivery</option>
                                                            <option value="Delivered">Delivered</option>
                                                            <option value="Returned">Returned</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Driver Name</label>
                                                        <input type="text" class="form-control" name="driver_name" value="{{ $delivery->driver_name ?? '' }}">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Vehicle Number</label>
                                                        <input type="text" class="form-control" name="vehicle_number" value="{{ $delivery->vehicle_number ?? '' }}">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Pickup Location</label>
                                                        <input type="text" class="form-control" name="pickup_location" value="{{ $delivery->pickup_location ?? '' }}">
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-primary">Update Status</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">No active deliveries found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection