@extends('layouts.delivery')

@section('title', 'Staff Details')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Staff Information</h5>
            </div>
            <div class="card-body text-center">
                <img src="https://via.placeholder.com/100" class="rounded-circle mb-3" alt="Profile">
                <h6>{{ $staffMember->first_name }} {{ $staffMember->last_name }}</h6>
                <p class="text-muted">{{ $staffMember->email }}</p>
                <p class="text-muted">{{ $staffMember->phone ?? 'No phone' }}</p>
                <span class="badge bg-{{ $staffMember->is_online ? 'success' : 'secondary' }} fs-6">
                    {{ $staffMember->is_online ? 'Online' : 'Offline' }}
                </span>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0">Performance Metrics</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <div class="p-2">
                            <h4 class="text-primary">{{ $performance->total_deliveries }}</h4>
                            <small>Total</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2">
                            <h4 class="text-success">{{ $performance->completed }}</h4>
                            <small>Completed</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2">
                            <h4 class="text-danger">{{ $performance->failed }}</h4>
                            <small>Failed</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2">
                            <h4 class="text-info">{{ $performance->avg_time ? round($performance->avg_time) . 'm' : 'N/A' }}</h4>
                            <small>Avg Time</small>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="text-center">
                    <strong>Success Rate:</strong>
                    <div class="progress mt-2">
                        @php $successRate = $performance->total_deliveries > 0 ? ($performance->completed / $performance->total_deliveries) * 100 : 0; @endphp
                        <div class="progress-bar bg-success" style="width: {{ $successRate }}%">{{ round($successRate, 1) }}%</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Recent Deliveries</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Time Taken</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentDeliveries as $delivery)
                                <tr>
                                    <td>{{ $delivery->order_number }}</td>
                                    <td>{{ $delivery->customer_name ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge bg-{{ $delivery->status === 'Delivered' ? 'success' : ($delivery->status === 'Returned' ? 'danger' : 'warning') }}">
                                            {{ $delivery->status }}
                                        </span>
                                    </td>
                                    <td>{{ $delivery->updated_at ? \Carbon\Carbon::parse($delivery->updated_at)->format('d/m/Y') : 'N/A' }}</td>
                                    <td>
                                        @if($delivery->status === 'Delivered' && $delivery->created_at && $delivery->updated_at)
                                            {{ \Carbon\Carbon::parse($delivery->created_at)->diffInMinutes(\Carbon\Carbon::parse($delivery->updated_at)) }} min
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">No recent deliveries.</td>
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