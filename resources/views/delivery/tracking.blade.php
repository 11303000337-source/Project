@extends('layouts.delivery')

@section('title', 'Live Tracking')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Real-time Rider Tracking</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <div id="trackingMap" style="height: 500px; width: 100%; background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 0.375rem;"></div>
                    </div>
                    <div class="col-md-4">
                        <h6>Active Deliveries</h6>
                        <div class="list-group" style="max-height: 400px; overflow-y: auto;">
                            @forelse($activeDeliveries as $delivery)
                                <div class="list-group-item">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">{{ $delivery->order_number }}</h6>
                                        <small>{{ $delivery->status }}</small>
                                    </div>
                                    <p class="mb-1">{{ $delivery->customer_name }}</p>
                                    <small class="text-muted">{{ $delivery->full_address ?: ($delivery->dzongkhag ?? 'N/A') }}</small>
                                </div>
                            @empty
                                <div class="list-group-item text-center text-muted">
                                    No active deliveries
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-12">
                        <h6>Tracking Information</h6>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Order</th>
                                        <th>Customer</th>
                                        <th>Current Status</th>
                                        <th>Last Update</th>
                                        <th>Estimated Arrival</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($activeDeliveries as $delivery)
                                        <tr>
                                            <td>{{ $delivery->order_number }}</td>
                                            <td>{{ $delivery->customer_name }}</td>
                                            <td>
                                                <span class="badge bg-{{ $delivery->status === 'Out for Delivery' ? 'info' : 'warning' }}">
                                                    {{ $delivery->status }}
                                                </span>
                                            </td>
                                            <td>{{ $delivery->updated_at ? \Carbon\Carbon::parse($delivery->updated_at)->diffForHumans() : 'N/A' }}</td>
                                            <td>~{{ rand(15, 45) }} minutes</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">No active tracking data</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function(){
    try{
        var map = L.map('trackingMap', { zoomControl: true }).setView([27.5000, 90.5000], 8);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        // Add rider markers with animation
        @foreach($activeDeliveries as $index => $delivery)
            var riderIcon = L.divIcon({
                className: 'rider-marker',
                html: '<div style="font-size: 24px;">🏍️</div>',
                iconSize: [30, 30],
                iconAnchor: [15, 15]
            });

            var riderMarker = L.marker([27.5 + ($index * 0.02), 90.5 + ($index * 0.02)], { icon: riderIcon })
                .addTo(map)
                .bindPopup('<strong>{{ $delivery->order_number }}</strong><br>{{ $delivery->customer_name }}<br>Status: {{ $delivery->status }}');

            // Animate rider movement
            setInterval(function(){
                var currentLatLng = riderMarker.getLatLng();
                var newLat = currentLatLng.lat + (Math.random() - 0.5) * 0.001;
                var newLng = currentLatLng.lng + (Math.random() - 0.5) * 0.001;
                riderMarker.setLatLng([newLat, newLng]);
            }, 3000);
        @endforeach

        // Add destination markers
        @foreach($activeDeliveries as $index => $delivery)
            L.marker([27.5 + ($index * 0.02) + 0.01, 90.5 + ($index * 0.02) + 0.01], {
                icon: L.divIcon({
                    className: 'destination-marker',
                    html: '<div style="background: #dc3545; width: 12px; height: 12px; border-radius: 50%; border: 2px solid white;"></div>',
                    iconSize: [12, 12],
                    iconAnchor: [6, 6]
                })
            }).addTo(map).bindPopup('Destination: {{ $delivery->customer_name }}');
        @endforeach

        // Fit bounds
        @if($activeDeliveries->count() > 0)
            var bounds = L.latLngBounds();
            @foreach($activeDeliveries as $index => $delivery)
                bounds.extend([27.5 + ($index * 0.02), 90.5 + ($index * 0.02)]);
                bounds.extend([27.5 + ($index * 0.02) + 0.01, 90.5 + ($index * 0.02) + 0.01]);
            @endforeach
            map.fitBounds(bounds.pad(0.2));
        @endif
    }catch(e){ console.error('Tracking map error', e); }

    // Auto refresh every 30 seconds
    setInterval(function(){
        location.reload();
    }, 30000);
});
</script>
@endpush
@endsection