@extends('layouts.delivery')

@section('title', 'Rider Earnings')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">My Earnings History</h5>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="p-3 bg-success text-white rounded text-center">
                            <h3>Nu. {{ number_format($totalEarnings, 2) }}</h3>
                            <small>Total Earnings</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 bg-primary text-white rounded text-center">
                            <h3>{{ $earnings->count() }}</h3>
                            <small>Days Worked</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 bg-info text-white rounded text-center">
                            <h3>Nu. {{ $earnings->count() > 0 ? number_format($totalEarnings / $earnings->count(), 2) : '0.00' }}</h3>
                            <small>Average per Day</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 bg-warning rounded text-center">
                            <h3>{{ $earnings->sum('deliveries_count') }}</h3>
                            <small>Total Deliveries</small>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Deliveries Completed</th>
                                <th>Earnings</th>
                                <th>Earnings per Delivery</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($earnings as $earning)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($earning->date)->format('l, d/m/Y') }}</td>
                                    <td>{{ $earning->deliveries_count }}</td>
                                    <td><strong>Nu. {{ number_format($earning->daily_earnings, 2) }}</strong></td>
                                    <td>Nu. {{ $earning->deliveries_count > 0 ? number_format($earning->daily_earnings / $earning->deliveries_count, 2) : '0.00' }}</td>
                                    <td>
                                        <span class="badge bg-success">Paid</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">No earnings records found.</td>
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
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Earnings Trend</h6>
            </div>
            <div class="card-body">
                <canvas id="earningsTrendChart" width="400" height="150"></canvas>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function(){
    const ctx = document.getElementById('earningsTrendChart').getContext('2d');
    const dates = @json($earnings->pluck('date')->map(function($date) {
        return \Carbon\Carbon::parse($date)->format('M d');
    }));
    const earnings = @json($earnings->pluck('daily_earnings'));

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: dates,
            datasets: [{
                label: 'Daily Earnings (Nu.)',
                data: earnings,
                borderColor: 'rgba(40, 167, 69, 1)',
                backgroundColor: 'rgba(40, 167, 69, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Nu. ' + value;
                        }
                    }
                }
            }
        }
    });
});
</script>
@endpush
@endsection