@extends('layouts.delivery')

@section('title', 'Routes Management')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Routes Management</h5>
                <div>
                    <a href="{{ route('delivery.routes.optimize') }}" class="btn btn-sm btn-primary">Optimize Routes</a>
                    <a href="{{ route('delivery.routes.daily-plan') }}" class="btn btn-sm btn-info">Daily Plan</a>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6>Current Route Overview</h6>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Stop #</th>
                                        <th>Order</th>
                                        <th>Customer</th>
                                        <th>Location</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($routes->take(10) as $index => $route)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $route->order_number }}</td>
                                            <td>{{ $route->customer_name }}</td>
                                            <td>{{ $route->full_address ?: $route->dzongkhag }}</td>
                                            <td>
                                                <span class="badge bg-{{ $route->status === 'Delivered' ? 'success' : ($route->status === 'Out for Delivery' ? 'info' : 'warning') }}">
                                                    {{ $route->status }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">No active routes.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6>Route Map</h6>
                        <div id="routeMap" style="height: 300px; width: 100%; background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 0.375rem;"></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <h6>Route Statistics</h6>
                        <div class="row text-center">
                            <div class="col-md-3">
                                <div class="p-3 border rounded">
                                    <h4 class="text-primary">{{ $routes->count() }}</h4>
                                    <small>Total Stops</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3 border rounded">
                                    <h4 class="text-success">{{ $routes->where('status', 'Delivered')->count() }}</h4>
                                    <small>Completed</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3 border rounded">
                                    <h4 class="text-warning">{{ $routes->whereIn('status', ['In Transit', 'Out for Delivery'])->count() }}</h4>
                                    <small>In Progress</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3 border rounded">
                                    <h4 class="text-info">{{ $routes->where('dzongkhag', $routes->first()->dzongkhag ?? '')->count() }}</h4>
                                    <small>Same Dzongkhag</small>
                                </div>
                            </div>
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
        var map = L.map('routeMap', { zoomControl: true }).setView([27.5000, 90.5000], 7);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        // Add markers for route stops
        @foreach($routes as $index => $route)
            L.marker([27.5 + ($index * 0.01), 90.5 + ($index * 0.01)], {
                icon: L.divIcon({
                    className: 'custom-marker',
                    html: '<div style="background: {{ $route->status === "Delivered" ? "#28a745" : ($route->status === "Out for Delivery" ? "#17a2b8" : "#ffc107") }}; width: 20px; height: 20px; border-radius: 50%; border: 2px solid white; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">{{ $index + 1 }}</div>',
                    iconSize: [20, 20],
                    iconAnchor: [10, 10]
                })
            }).addTo(map).bindPopup('{{ $route->order_number }} - {{ $route->customer_name }}');
        @endforeach

        // Fit bounds if there are routes
        @if($routes->count() > 0)
            var bounds = L.latLngBounds();
            @foreach($routes as $index => $route)
                bounds.extend([27.5 + ($index * 0.01), 90.5 + ($index * 0.01)]);
            @endforeach
            map.fitBounds(bounds.pad(0.1));
        @endif
    }catch(e){ console.error('Route map error', e); }
});
</script>
@endpush
@endsection