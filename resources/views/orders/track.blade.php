@extends('layouts.app')

@section('content')
<h3 class="mb-3">Order Tracking</h3>
<div class="card mb-3">
    <div class="card-body">
        <p><strong>Order Number:</strong> {{ $order->order_number }}</p>
        <p><strong>Current Status:</strong> {{ ucfirst($order->fulfillment_status ?? 'placed') }}</p>
        <p><strong>Delivery Method:</strong> {{ $order->delivery_method }}</p>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h5>Tracking History</h5>
        <ul class="list-group">
            @forelse($tracking as $row)
                <li class="list-group-item">
                    <div><strong>{{ $row->status ?? 'Unknown' }}</strong> <span class="small-muted">{{ \Carbon\Carbon::parse($row->created_at)->format('d/m/Y H:i') }}</span></div>
                    <div class="small-muted">
                        Driver: {{ $row->driver_name ?: 'N/A' }} |
                        Vehicle: {{ $row->vehicle_number ?: 'N/A' }} |
                        Pickup: {{ $row->pickup_location ?: 'N/A' }}
                    </div>
                </li>
            @empty
                <li class="list-group-item">No tracking entries yet.</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection
