@extends('layouts.delivery')

@section('content')
@php
    $activeDelivery = $deliveries->first();
    $total = $deliveries->count();
    $inTransit = $deliveries->where('status', 'In Transit')->count();
    $outForDelivery = $deliveries->where('status', 'Out for Delivery')->count();
    $delivered = $deliveries->where('status', 'Delivered')->count();
@endphp

<h3 class="mb-3">Delivery Dashboard</h3>
<div class="row g-3 mb-3">
    <div class="col-sm-6 col-md-3">
        <div class="p-3 bg-white card-stats" style="background: linear-gradient(180deg, rgba(122,79,69,0.04), rgba(255,255,255,0.02));">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-uppercase" style="font-weight:700; font-size:0.85rem; color:#6d4b42;">Total Tasks</div>
                    <div style="font-weight:800; font-size:1.6rem;">{{ $total }}</div>
                    <small class="text-success">{{ $total > 0 ? '+'.min(99, round($total * 0.03)).' new this week' : '+0 new this week' }}</small>
                </div>
                <div class="rounded-circle" style="background:#efe7e3; width:56px; height:56px; display:flex; align-items:center; justify-content:center;">
                    <i class="fas fa-tasks accent-brown" style="font-size:20px;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="p-3 bg-white card-stats" style="background: linear-gradient(180deg, rgba(122,79,69,0.02), rgba(255,255,255,0.02));">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-uppercase" style="font-weight:700; font-size:0.85rem; color:#8b5a3a;">In Transit</div>
                    <div style="font-weight:800; font-size:1.6rem;">{{ $inTransit }}</div>
                    <small class="text-muted">Currently moving</small>
                </div>
                <div class="rounded-circle" style="background:#efe7e3; width:56px; height:56px; display:flex; align-items:center; justify-content:center;">
                    <i class="fas fa-truck accent-warm" style="font-size:20px;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="p-3 bg-white card-stats" style="background: linear-gradient(180deg, rgba(122,79,69,0.02), rgba(255,255,255,0.02));">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-uppercase" style="font-weight:700; font-size:0.85rem; color:#6d4b42;">Out for Delivery</div>
                    <div style="font-weight:800; font-size:1.6rem;">{{ $outForDelivery }}</div>
                    <small class="text-muted">Delivery assigned</small>
                </div>
                <div class="rounded-circle" style="background:#efe7e3; width:56px; height:56px; display:flex; align-items:center; justify-content:center;">
                    <i class="fas fa-motorcycle accent-brown" style="font-size:20px;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="p-3 bg-white card-stats" style="background: linear-gradient(180deg, rgba(122,79,69,0.02), rgba(255,255,255,0.02));">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-uppercase" style="font-weight:700; font-size:0.85rem; color:#6d4b42;">Delivered</div>
                    <div style="font-weight:800; font-size:1.6rem;">{{ $delivered }}</div>
                    <small class="text-success">Completed</small>
                </div>
                <div class="rounded-circle" style="background:#efe7e3; width:56px; height:56px; display:flex; align-items:center; justify-content:center;">
                    <i class="fas fa-check-circle accent-brown" style="font-size:20px;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row gx-3">
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Active Orders</h5>
                <small>{{ $total }} found</small>
            </div>
            <div class="card-body p-2 overflow-auto" style="max-height: 75vh;">
                <div class="mb-3">
                    <input id="delivery-search" class="form-control form-control-sm" type="text" placeholder="Search order number or customer" aria-label="Search">
                </div>

                @forelse($deliveries as $delivery)
                    <a href="#" class="card mb-2 text-decoration-none text-body delivery-row" data-delivery-id="{{ $delivery->deliveries_id }}">
                        <div class="card-body p-2">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="mb-1">#{{ $delivery->order_number }}</h6>
                                    <p class="mb-1 small">{{ $delivery->customer_name }}</p>
                                    <p class="mb-0 small text-muted">{{ ucfirst(str_replace('_', ' ', $delivery->delivery_method ?: 'pickup')) }}</p>
                                </div>
                                <span class="badge bg-{{ $delivery->status === 'Delivered' ? 'success' : ($delivery->status === 'Out for Delivery' ? 'info' : ($delivery->status === 'In Transit' ? 'warning' : 'secondary')) }}">{{ $delivery->status }}</span>
                            </div>
                        </div>
                    </a>
                @empty
                    <p class="text-center text-muted">No delivery tasks found.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Route Optimization by Dzongkhag</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @php
                        $dzongkhagDeliveries = $deliveries->groupBy(function($delivery) {
                            return DB::table('orders')->where('orders_id', $delivery->order_id)->value('dzongkhag') ?? 'Unknown';
                        });
                    @endphp
                    @forelse($dzongkhagDeliveries as $dzongkhag => $dzDeliveries)
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card h-100">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0">{{ $dzongkhag }} ({{ $dzDeliveries->count() }} deliveries)</h6>
                                </div>
                                <div class="card-body p-2">
                                    <div class="small mb-2">Optimized Route:</div>
                                    @foreach($dzDeliveries->sortBy('delivery_location') as $index => $del)
                                        <div class="d-flex align-items-center mb-1">
                                            <span class="badge bg-primary me-2">{{ $index + 1 }}</span>
                                            <small>{{ $del->delivery_location ?: 'N/A' }}</small>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <p class="text-muted">No deliveries to optimize.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">Current Route</h5>
                        <small class="text-success">{{ $activeDelivery ? 'Active: ' . $activeDelivery->order_number : 'No active orders' }}</small>
                    </div>
                    <div class="text-end">
                        <small>Last update: {{ now()->format('d/m/Y H:i') }}</small>
                    </div>
                </div>
            </div>
            
                <div class="card-body p-0" style="height: 360px;">
                    <div class="h-100 w-100 bg-light position-relative">
                        <div id="leafletMap" style="width:100%;height:100%;"></div>
                        <div class="position-absolute top-0 start-0 p-2">
                            <span class="badge bg-dark">Map View</span>
                        </div>
                    </div>
                </div>
            <div class="card-footer d-flex gap-3 text-center">
                <div>
                    <div class="small text-muted">Current Location</div>
                    <strong>Route 1-75</strong>
                </div>
                <div>
                    <div class="small text-muted">Last Stop</div>
                    <strong>6h ago</strong>
                </div>
                <div>
                    <div class="small text-muted">Distance</div>
                    <strong>120/180 mi</strong>
                </div>
                <div>
                    <div class="small text-muted">Current Speed</div>
                    <strong>76 mph</strong>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <ul class="nav nav-tabs card-header-tabs" role="tablist">
                    <li class="nav-item"><button class="nav-link active" id="order-details-tab" data-bs-toggle="tab" data-bs-target="#order-details" type="button" role="tab">Order details</button></li>
                    <li class="nav-item"><button class="nav-link" id="driver-info-tab" data-bs-toggle="tab" data-bs-target="#driver-info" type="button" role="tab">Driver information</button></li>
                    <li class="nav-item"><button class="nav-link" id="customer-info-tab" data-bs-toggle="tab" data-bs-target="#customer-info" type="button" role="tab">Customer information</button></li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="order-details" role="tabpanel">
                        @if($activeDelivery)
                            <p><strong>Order:</strong> #{{ $activeDelivery->order_number }}</p>
                            <p><strong>Status:</strong> {{ $activeDelivery->status }}</p>
                            <p><strong>Delivery method:</strong> {{ $activeDelivery->delivery_method }}</p>
                            <p><strong>Pickup location:</strong> {{ $activeDelivery->pickup_location ?: 'N/A' }}</p>
                            <p><strong>Created:</strong> {{ optional($activeDelivery->created_at)->format('d/m/Y H:i') ?? 'N/A' }}</p>
                        @else
                            <p class="text-muted">No order selected.</p>
                        @endif
                    </div>
                    <div class="tab-pane fade" id="driver-info" role="tabpanel">
                        <p><strong>Assigned:</strong> {{ session('auth_name', 'You') }}</p>
                        <p><strong>Current vehicle:</strong> {{ $activeDelivery->vehicle_number ?? 'N/A' }}</p>
                        <p><strong>Last update:</strong> {{ $activeDelivery ? optional($activeDelivery->updated_at)->format('d/m/Y H:i') : 'N/A' }}</p>
                    </div>
                    <div class="tab-pane fade" id="customer-info" role="tabpanel">
                        @if($activeDelivery)
                            <p><strong>Customer:</strong> {{ $activeDelivery->customer_name }}</p>
                            <p><strong>Contact:</strong> {{ $activeDelivery->customer_phone ?? 'N/A' }}</p>
                        @else
                            <p class="text-muted">No vendor data available.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card mt-3">
    <div class="card-header">
        <h5 class="mb-0">Delivery status update</h5>
    </div>
    <div class="card-body table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Customer</th>
                    <th>Method</th>
                    <th>Status</th>
                    <th>Update</th>
                </tr>
            </thead>
            <tbody>
                @forelse($deliveries as $delivery)
                    <tr>
                        <td>{{ $delivery->order_number }}</td>
                        <td>{{ $delivery->customer_name }}</td>
                        <td>{{ $delivery->delivery_method }}</td>
                        <td>{{ $delivery->status }}</td>
                        <td>
                            <form method="POST" action="{{ route('delivery.status.update', $delivery->deliveries_id) }}" class="row g-2" enctype="multipart/form-data">
                                @csrf
                                <div class="col-md-3">
                                    <select class="form-select form-select-sm" name="status" required onchange="toggleFailedReason(this)">
                                        <option value="Picked Up" {{ $delivery->status == 'Picked Up' ? 'selected' : '' }}>Picked Up</option>
                                        <option value="In Transit" {{ $delivery->status == 'In Transit' ? 'selected' : '' }}>In Transit</option>
                                        <option value="Out for Delivery" {{ $delivery->status == 'Out for Delivery' ? 'selected' : '' }}>Out for Delivery</option>
                                        <option value="Delivered" {{ $delivery->status == 'Delivered' ? 'selected' : '' }}>Delivered</option>
                                        <option value="Returned" {{ $delivery->status == 'Returned' ? 'selected' : '' }}>Returned</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <input type="text" class="form-control form-control-sm" name="driver_name" placeholder="Driver" value="{{ $delivery->driver_name ?? '' }}">
                                </div>
                                <div class="col-md-2">
                                    <input type="text" class="form-control form-control-sm" name="vehicle_number" placeholder="Vehicle" value="{{ $delivery->vehicle_number ?? '' }}">
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control form-control-sm" name="pickup_location" placeholder="Pickup location" value="{{ $delivery->pickup_location ?? '' }}">
                                </div>
                                <div class="col-md-2 d-grid">
                                    <button class="btn btn-sm btn-primary">Save</button>
                                </div>
                                <div class="col-12 mt-2" id="failed-reason-{{ $delivery->deliveries_id }}" style="display: {{ $delivery->status == 'Returned' ? 'block' : 'none' }};">
                                    <select class="form-select form-select-sm" name="failed_reason">
                                        <option value="">Select failure reason</option>
                                        <option value="Customer not home">Customer not home</option>
                                        <option value="Phone unreachable">Phone unreachable</option>
                                        <option value="Wrong address">Wrong address</option>
                                        <option value="Customer refused">Customer refused</option>
                                        <option value="Reschedule delivery">Reschedule delivery</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                                <div class="col-12 mt-2" id="proof-upload-{{ $delivery->deliveries_id }}" style="display: {{ $delivery->status == 'Delivered' ? 'block' : 'none' }};">
                                    <input type="file" class="form-control form-control-sm" name="proof_of_delivery" accept="image/*">
                                    <small class="text-muted">Upload photo proof of delivery</small>
                                </div>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center">No delivery tasks found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card mt-3">
    <div class="card-header">
        <h5 class="mb-0">End-of-Day Summary</h5>
    </div>
    <div class="card-body">
        <div class="row text-center">
            <div class="col-md-3">
                <div class="p-3">
                    <h4 class="text-success">{{ $deliveries->where('status', 'Delivered')->count() }}</h4>
                    <small class="text-muted">Completed Deliveries</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3">
                    <h4 class="text-warning">{{ $deliveries->where('status', 'Returned')->count() }}</h4>
                    <small class="text-muted">Failed/Returned</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3">
                    <h4 class="text-info">{{ $deliveries->whereIn('status', ['In Transit', 'Out for Delivery'])->count() }}</h4>
                    <small class="text-muted">In Progress</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3">
                    <h4 class="text-primary">{{ $deliveries->where('status', 'Picked Up')->count() }}</h4>
                    <small class="text-muted">Ready for Delivery</small>
                </div>
            </div>
        </div>
        <hr>
        <div class="text-center">
            <p class="mb-1"><strong>Today's Performance</strong></p>
            <p class="text-muted">Keep up the great work delivering packages across Bhutan!</p>
        </div>
    </div>
</div>

@endsection

@push('scripts')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <style>
        /* small custom marker styles */
        .pin-label{ background: #fff; padding:4px 6px; border-radius:4px; font-size:12px; box-shadow:0 2px 6px rgba(0,0,0,0.15);} 
        .marker-pin { width:18px; height:18px; display:block; left: -9px; top: -9px; position: relative; }
        .vehicle-icon { font-size:22px; transform: translate(-50%, -50%); }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function(){
            try{
                var map = L.map('leafletMap', { zoomControl: true }).setView([27.5000, 90.5000], 7);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(map);

                // sample coordinates in Bhutan (Thimphu area)
                var pickupCoord = [27.4728, 89.6390];
                var dropCoord = [27.5079, 89.6387];

                // pickup marker (green)
                var pickup = L.marker(pickupCoord, {
                    icon: L.divIcon({ className: '', html: '<div class="pin-label"><strong>Pickup</strong></div><div class="marker-pin" style="background:green;border-radius:50%;"></div>', iconSize: [80,24], iconAnchor:[10,24] })
                }).addTo(map);

                // drop marker (red)
                var drop = L.marker(dropCoord, {
                    icon: L.divIcon({ className: '', html: '<div class="pin-label"><strong>Drop-off</strong></div><div class="marker-pin" style="background:red;border-radius:50%;"></div>', iconSize: [80,24], iconAnchor:[10,24] })
                }).addTo(map);

                // vehicle marker (animated along route)
                var vehicleIcon = L.divIcon({ className: 'vehicle-icon', html: '<div style="font-size:22px;">🏍️</div>', iconSize: [28,28], iconAnchor: [14,14] });
                var vehicle = L.marker([27.48, 89.64], { icon: vehicleIcon }).addTo(map);

                var route = [pickupCoord, [27.48,89.64], dropCoord];
                var idx = 0;
                setInterval(function(){
                    idx = (idx + 1) % route.length;
                    vehicle.setLatLng(route[idx]);
                }, 1800);

                // fit bounds with a bit of padding
                var bounds = L.latLngBounds(route);
                map.fitBounds(bounds.pad(0.4));
            }catch(e){ console.error('Leaflet init error', e); }

            // Toggle failed reason and proof upload
            window.toggleFailedReason = function(select) {
                var deliveryId = select.closest('tr').querySelector('form').action.split('/').pop();
                var failedReasonDiv = document.getElementById('failed-reason-' + deliveryId);
                var proofUploadDiv = document.getElementById('proof-upload-' + deliveryId);
                if (select.value === 'Returned') {
                    failedReasonDiv.style.display = 'block';
                    proofUploadDiv.style.display = 'none';
                } else if (select.value === 'Delivered') {
                    failedReasonDiv.style.display = 'none';
                    proofUploadDiv.style.display = 'block';
                } else {
                    failedReasonDiv.style.display = 'none';
                    proofUploadDiv.style.display = 'none';
                }
            };
        });
    </script>
@endpush

