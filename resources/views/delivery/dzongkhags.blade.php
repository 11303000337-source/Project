@extends('layouts.delivery')

@section('title', 'Dzongkhag Management')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Dzongkhag Management</h5>
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addDzongkhagModal">Add Dzongkhag</button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Coverage Area</th>
                                <th>Total Deliveries</th>
                                <th>Success Rate</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dzongkhags as $dzongkhag)
                                @php
                                    $deliveries = DB::table('orders')
                                        ->join('deliveries', 'orders.orders_id', '=', 'deliveries.order_id')
                                        ->where('orders.dzongkhag', $dzongkhag->name)
                                        ->selectRaw('COUNT(*) as total, COUNT(CASE WHEN deliveries.status = "Delivered" THEN 1 END) as completed')
                                        ->first();
                                @endphp
                                <tr>
                                    <td>{{ $dzongkhag->name }}</td>
                                    <td>{{ $dzongkhag->coverage_areas ?? 'N/A' }}</td>
                                    <td>{{ $deliveries->total ?? 0 }}</td>
                                    <td>
                                        @if(($deliveries->total ?? 0) > 0)
                                            {{ round(($deliveries->completed / $deliveries->total) * 100, 1) }}%
                                        @else
                                            0%
                                        @endif
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editDzongkhagModal{{ $dzongkhag->id }}">Edit</button>
                                        <form method="POST" action="{{ route('delivery.dzongkhags.destroy', $dzongkhag->id) }}" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>

                                <!-- Edit Modal -->
                                <div class="modal fade" id="editDzongkhagModal{{ $dzongkhag->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Dzongkhag</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form method="POST" action="{{ route('delivery.dzongkhags.update', $dzongkhag->id) }}">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label">Name</label>
                                                        <input type="text" class="form-control" name="name" value="{{ $dzongkhag->name }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Coverage Area</label>
                                                        <textarea class="form-control" name="coverage_areas" rows="3">{{ $dzongkhag->coverage_areas }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-primary">Update</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">No dzongkhags found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Dzongkhag Modal -->
<div class="modal fade" id="addDzongkhagModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Dzongkhag</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('delivery.dzongkhags.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Coverage Area</label>
                        <textarea class="form-control" name="coverage_areas" rows="3" placeholder="Describe the coverage area..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Dzongkhag</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection