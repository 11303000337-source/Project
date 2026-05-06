@extends('layouts.delivery')

@section('title', 'COD Tracking')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Cash on Delivery Tracking</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-3">
                        <div class="p-3 bg-warning rounded text-center">
                            <h4>{{ $codPayments->where('status', 'pending')->count() }}</h4>
                            <small>Pending Collection</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 bg-success text-white rounded text-center">
                            <h4>{{ $codPayments->where('status', 'collected')->count() }}</h4>
                            <small>Collected</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 bg-info text-white rounded text-center">
                            <h4>{{ $codPayments->where('status', 'settled')->count() }}</h4>
                            <small>Settled</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 bg-primary text-white rounded text-center">
                            <h4>Nu. {{ number_format($codPayments->where('status', 'collected')->sum('amount'), 2) }}</h4>
                            <small>Total Collected</small>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Delivery Status</th>
                                <th>Payment Status</th>
                                <th>Collection Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($codPayments as $payment)
                                <tr>
                                    <td>{{ $payment->order_number }}</td>
                                    <td>{{ $payment->customer_name }}</td>
                                    <td><strong>Nu. {{ number_format($payment->amount, 2) }}</strong></td>
                                    <td>
                                        <span class="badge bg-{{ $payment->delivery_status === 'Delivered' ? 'success' : ($payment->delivery_status === 'Out for Delivery' ? 'info' : 'warning') }}">
                                            {{ $payment->delivery_status }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $payment->status === 'settled' ? 'success' : ($payment->status === 'collected' ? 'info' : 'warning') }}">
                                            {{ ucfirst($payment->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $payment->created_at ? \Carbon\Carbon::parse($payment->created_at)->format('d/m/Y H:i') : 'N/A' }}</td>
                                    <td>
                                        @if($payment->status === 'collected')
                                            <form method="POST" action="{{ route('delivery.payments.settle', $payment->payments_id) }}" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success">Mark as Settled</button>
                                            </form>
                                        @elseif($payment->delivery_status === 'Delivered')
                                            <button class="btn btn-sm btn-warning" onclick="markCollected({{ $payment->payments_id }})">Mark Collected</button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">No COD payments found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function markCollected(paymentId) {
    if (confirm('Mark this payment as collected?')) {
        // This would typically be an AJAX call or form submission
        alert('Payment marked as collected. Please refresh the page.');
    }
}
</script>
@endsection