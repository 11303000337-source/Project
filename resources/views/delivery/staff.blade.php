@extends('layouts.delivery')

@section('title', 'Delivery Staff Management')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Delivery Staff</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Status</th>
                                <th>Total Deliveries</th>
                                <th>Success Rate</th>
                                <th>Avg Time</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($staff as $member)
                                <tr>
                                    <td>{{ $member->first_name }} {{ $member->last_name }}</td>
                                    <td>{{ $member->email }}</td>
                                    <td>{{ $member->phone ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge bg-{{ $member->is_online ? 'success' : 'secondary' }}">
                                            {{ $member->is_online ? 'Online' : 'Offline' }}
                                        </span>
                                    </td>
                                    <td>{{ $member->total_deliveries }}</td>
                                    <td>
                                        @if($member->total_deliveries > 0)
                                            {{ round(($member->completed_deliveries / $member->total_deliveries) * 100, 1) }}%
                                        @else
                                            0%
                                        @endif
                                    </td>
                                    <td>{{ $member->avg_delivery_time ? round($member->avg_delivery_time) . ' min' : 'N/A' }}</td>
                                    <td>
                                        <a href="{{ route('delivery.staff.detail', $member->delivery_staff_id) }}" class="btn btn-sm btn-info">View Details</a>
                                        <form method="POST" action="{{ route('delivery.staff.availability', $member->delivery_staff_id) }}" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="is_online" value="{{ $member->is_online ? '0' : '1' }}">
                                            <button type="submit" class="btn btn-sm btn-{{ $member->is_online ? 'warning' : 'success' }}">
                                                {{ $member->is_online ? 'Set Offline' : 'Set Online' }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted">No delivery staff found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Staff Availability</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <div class="p-3">
                            <h4 class="text-success">{{ $staff->where('is_online', true)->count() }}</h4>
                            <small>Online</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3">
                            <h4 class="text-secondary">{{ $staff->where('is_online', false)->count() }}</h4>
                            <small>Offline</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Performance Overview</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-4">
                        <div class="p-3">
                            <h4 class="text-primary">{{ $staff->sum('total_deliveries') }}</h4>
                            <small>Total Deliveries</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3">
                            <h4 class="text-success">{{ $staff->sum('completed_deliveries') }}</h4>
                            <small>Completed</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3">
                            <h4 class="text-warning">{{ $staff->avg('avg_delivery_time') ? round($staff->avg('avg_delivery_time')) . 'm' : 'N/A' }}</h4>
                            <small>Avg Time</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection