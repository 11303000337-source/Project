@extends('layouts.delivery')

@section('title', 'Payments & Earnings')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Payments Management</h5>
            </div>
            <div class="card-body">
                <ul class="nav nav-tabs" id="paymentsTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="earnings-tab" data-bs-toggle="tab" data-bs-target="#earnings" type="button" role="tab">My Earnings</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="cod-tab" data-bs-toggle="tab" data-bs-target="#cod" type="button" role="tab">COD Tracking</button>
                    </li>
                </ul>
                <div class="tab-content mt-3" id="paymentsTabContent">
                    <div class="tab-pane fade show active" id="earnings" role="tabpanel">
                        <div class="row mb-3">
                            <div class="col-md-3">
                                <div class="p-3 bg-success text-white rounded text-center">
                                    <h4>Nu. {{ number_format($totalEarnings, 2) }}</h4>
                                    <small>Total Earnings</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3 bg-info text-white rounded text-center">
                                    <h4>{{ $earnings->count() }}</h4>
                                    <small>Working Days</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3 bg-warning rounded text-center">
                                    <h4>Nu. {{ $earnings->count() > 0 ? number_format($totalEarnings / $earnings->count(), 2) : '0.00' }}</h4>
                                    <small>Average Daily</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3 bg-primary text-white rounded text-center">
                                    <h4>{{ $earnings->sum('deliveries_count') }}</h4>
                                    <small>Total Deliveries</small>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Deliveries</th>
                                        <th>Earnings</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($earnings as $earning)
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($earning->date)->format('d/m/Y') }}</td>
                                            <td>{{ $earning->deliveries_count }}</td>
                                            <td>Nu. {{ number_format($earning->daily_earnings, 2) }}</td>
                                            <td>
                                                <span class="badge bg-success">Paid</span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted">No earnings data found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="cod" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Order #</th>
                                        <th>Customer</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Delivery Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($codPayments as $payment)
                                        <tr>
                                            <td>{{ $payment->order_number }}</td>
                                            <td>{{ $payment->customer_name }}</td>
                                            <td>Nu. {{ number_format($payment->amount, 2) }}</td>
                                            <td>
                                                <span class="badge bg-{{ $payment->status === 'completed' ? 'success' : ($payment->status === 'pending' ? 'warning' : 'info') }}">
                                                    {{ ucfirst($payment->status) }}
                                                </span>
                                            </td>
                                            <td>{{ $payment->created_at ? \Carbon\Carbon::parse($payment->created_at)->format('d/m/Y') : 'N/A' }}</td>
                                            <td>
                                                @if($payment->status === 'collected')
                                                    <form method="POST" action="{{ route('delivery.payments.settle', $payment->payments_id) }}" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-success">Settle Payment</button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">No COD payments found.</td>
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

<div class="row mt-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Earnings Chart</h6>
            </div>
            <div class="card-body">
                <canvas id="earningsChart" width="400" height="200"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">COD Collection Summary</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <div class="p-3">
                            <h4 class="text-success">{{ $codPayments->where('status', 'collected')->count() }}</h4>
                            <small>Collected</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3">
                            <h4 class="text-warning">{{ $codPayments->where('status', 'pending')->count() }}</h4>
                            <small>Pending</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function(){
    const ctx = document.getElementById('earningsChart').getContext('2d');
    const dates = @json($earnings->pluck('date'));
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
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
});
</script>
@endpush
@endsection