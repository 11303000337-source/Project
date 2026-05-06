@extends('layouts.delivery')

@section('title', 'Daily Route Plan')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Daily Route Plan</h5>
                <form method="GET" class="d-flex gap-2">
                    <input type="date" name="date" value="{{ $date }}" class="form-control form-control-sm" style="width: auto;">
                    <button type="submit" class="btn btn-sm btn-primary">Update</button>
                </form>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-3">
                        <div class="p-3 bg-light rounded text-center">
                            <h4 class="text-primary">{{ $routePlan->count() }}</h4>
                            <small>Total Deliveries</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 bg-success rounded text-center text-white">
                            <h4>{{ $routePlan->where('status', 'Delivered')->count() }}</h4>
                            <small>Completed</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 bg-warning rounded text-center">
                            <h4>{{ $routePlan->whereIn('status', ['In Transit', 'Out for Delivery'])->count() }}</h4>
                            <small>In Progress</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 bg-info rounded text-center text-white">
                            <h4>{{ $routePlan->where('status', 'Picked Up')->count() }}</h4>
                            <small>Ready</small>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Time Slot</th>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Dzongkhag</th>
                                <th>Address</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $timeSlots = ['09:00', '10:00', '11:00', '12:00', '14:00', '15:00', '16:00', '17:00'];
                            @endphp
                            @foreach($timeSlots as $slot)
                                @php
                                    $slotDeliveries = $routePlan->filter(function($delivery) use ($slot) {
                                        $createdHour = \Carbon\Carbon::parse($delivery->created_at)->format('H');
                                        return $createdHour == substr($slot, 0, 2);
                                    });
                                @endphp
                                @if($slotDeliveries->count() > 0)
                                    @foreach($slotDeliveries as $delivery)
                                        <tr>
                                            <td>{{ $slot }}</td>
                                            <td>{{ $delivery->order_number }}</td>
                                            <td>{{ $delivery->customer_name }}</td>
                                            <td>{{ $delivery->dzongkhag ?? 'N/A' }}</td>
                                            <td>{{ $delivery->full_address ?: 'N/A' }}</td>
                                            <td>
                                                <span class="badge bg-{{ $delivery->status === 'Delivered' ? 'success' : ($delivery->status === 'Out for Delivery' ? 'info' : 'warning') }}">
                                                    {{ $delivery->status }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('delivery.status.update', $delivery->deliveries_id) }}" class="btn btn-sm btn-primary">Update</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td>{{ $slot }}</td>
                                        <td colspan="6" class="text-muted">No deliveries scheduled</td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection