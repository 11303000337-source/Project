@extends('layouts.delivery')

@section('title', 'Route Optimization')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Route Optimization by Dzongkhag</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @forelse($optimizedRoutes as $dzongkhag => $deliveries)
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card h-100">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0">{{ $dzongkhag }} ({{ $deliveries->count() }} deliveries)</h6>
                                </div>
                                <div class="card-body p-2">
                                    <div class="small mb-2">Optimized Route:</div>
                                    @foreach($deliveries->sortBy('delivery_location') as $index => $delivery)
                                        <div class="d-flex align-items-center mb-1">
                                            <span class="badge bg-primary me-2">{{ $index + 1 }}</span>
                                            <small>{{ $delivery->delivery_location ?: ($delivery->dzongkhag ?? 'N/A') }}</small>
                                        </div>
                                    @endforeach
                                    <hr>
                                    <div class="small">
                                        <strong>Estimated Time:</strong> {{ $deliveries->count() * 15 }} minutes<br>
                                        <strong>Distance:</strong> ~{{ $deliveries->count() * 5 }} km
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <p class="text-muted text-center">No deliveries to optimize.</p>
                        </div>
                    @endforelse
                </div>

                <div class="mt-4">
                    <h6>Optimization Tips</h6>
                    <div class="alert alert-info">
                        <ul class="mb-0">
                            <li>Routes are optimized by grouping deliveries within the same Dzongkhag</li>
                            <li>Consider traffic patterns and delivery time windows</li>
                            <li>Plan for return trips to pickup centers between deliveries</li>
                            <li>Use GPS tracking to monitor real-time progress</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection