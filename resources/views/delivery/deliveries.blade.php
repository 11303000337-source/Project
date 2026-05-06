@extends('layouts.delivery')

@section('title', 'Deliveries Management')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Deliveries Management</h5>
                <div>
                    <a href="{{ route('delivery.deliveries.active') }}" class="btn btn-sm btn-primary">Active Deliveries</a>
                    <a href="{{ route('delivery.deliveries.completed') }}" class="btn btn-sm btn-success">Completed</a>
                    <a href="{{ route('delivery.deliveries.failed') }}" class="btn btn-sm btn-danger">Failed/Returned</a>
                </div>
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
                                <th>Assigned Date</th>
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
                                        <span class="badge bg-{{ $delivery->status === 'Delivered' ? 'success' : ($delivery->status === 'Returned' ? 'danger' : ($delivery->status === 'Out for Delivery' ? 'info' : 'warning')) }}">
                                            {{ $delivery->status }}
                                        </span>
                                    </td>
                                    <td>{{ ucfirst(str_replace('_', ' ', $delivery->delivery_method)) }}</td>
                                    <td>{{ $delivery->created_at ? \Carbon\Carbon::parse($delivery->created_at)->format('d/m/Y') : 'N/A' }}</td>
                                    <td>
                                        <a href="#updateModal{{ $delivery->deliveries_id }}" class="btn btn-sm btn-primary" data-bs-toggle="modal">Update Status</a>
                                        @if($delivery->proof_of_delivery)
                                            <a href="{{ asset($delivery->proof_of_delivery) }}" target="_blank" class="btn btn-sm btn-info">View Proof</a>
                                        @endif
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
                                                        <select class="form-select" name="status" required onchange="toggleFailedReason(this)">
                                                            <option value="Picked Up" {{ $delivery->status == 'Picked Up' ? 'selected' : '' }}>Picked Up</option>
                                                            <option value="In Transit" {{ $delivery->status == 'In Transit' ? 'selected' : '' }}>In Transit</option>
                                                            <option value="Out for Delivery" {{ $delivery->status == 'Out for Delivery' ? 'selected' : '' }}>Out for Delivery</option>
                                                            <option value="Delivered" {{ $delivery->status == 'Delivered' ? 'selected' : '' }}>Delivered</option>
                                                            <option value="Returned" {{ $delivery->status == 'Returned' ? 'selected' : '' }}>Returned</option>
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
                                                    <div class="mb-3" id="failed-reason-{{ $delivery->deliveries_id }}" style="display: {{ $delivery->status == 'Returned' ? 'block' : 'none' }};">
                                                        <label class="form-label">Failure Reason</label>
                                                        <select class="form-select" name="failed_reason">
                                                            <option value="">Select reason</option>
                                                            <option value="Customer not home">Customer not home</option>
                                                            <option value="Phone unreachable">Phone unreachable</option>
                                                            <option value="Wrong address">Wrong address</option>
                                                            <option value="Customer refused">Customer refused</option>
                                                            <option value="Reschedule delivery">Reschedule delivery</option>
                                                            <option value="Other">Other</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3" id="proof-upload-{{ $delivery->deliveries_id }}" style="display: {{ $delivery->status == 'Delivered' ? 'block' : 'none' }};">
                                                        <label class="form-label">Proof of Delivery</label>
                                                        <input type="file" class="form-control" name="proof_of_delivery" accept="image/*">
                                                        <small class="text-muted">Upload photo proof of delivery</small>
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
                                    <td colspan="7" class="text-center text-muted">No deliveries found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleFailedReason(select) {
    var deliveryId = select.closest('.modal').querySelector('[name="status"]').getAttribute('data-delivery-id') || select.closest('tr').querySelector('form').action.split('/').pop();
    var failedReasonDiv = document.getElementById('failed-reason-' + deliveryId);
    var proofUploadDiv = document.getElementById('proof-upload-' + deliveryId);
    if (select.value === 'Returned') {
        if (failedReasonDiv) failedReasonDiv.style.display = 'block';
        if (proofUploadDiv) proofUploadDiv.style.display = 'none';
    } else if (select.value === 'Delivered') {
        if (failedReasonDiv) failedReasonDiv.style.display = 'none';
        if (proofUploadDiv) proofUploadDiv.style.display = 'block';
    } else {
        if (failedReasonDiv) failedReasonDiv.style.display = 'none';
        if (proofUploadDiv) proofUploadDiv.style.display = 'none';
    }
}
</script>
@endsection