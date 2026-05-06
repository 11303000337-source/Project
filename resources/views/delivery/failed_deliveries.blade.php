@extends('layouts.delivery')

@section('title', 'Failed/Returned Deliveries')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Failed/Returned Deliveries</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Dzongkhag</th>
                                <th>Delivery Method</th>
                                <th>Failed Date</th>
                                <th>Reason</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($deliveries as $delivery)
                                <tr>
                                    <td>{{ $delivery->order_number }}</td>
                                    <td>{{ $delivery->customer_name }}</td>
                                    <td>{{ $delivery->dzongkhag ?? 'N/A' }}</td>
                                    <td>{{ ucfirst(str_replace('_', ' ', $delivery->delivery_method)) }}</td>
                                    <td>{{ $delivery->updated_at ? \Carbon\Carbon::parse($delivery->updated_at)->format('d/m/Y H:i') : 'N/A' }}</td>
                                    <td>{{ $delivery->failed_reason ?? 'N/A' }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-warning" onclick="retryDelivery({{ $delivery->deliveries_id }})">Retry</button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">No failed deliveries found.</td>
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
function retryDelivery(deliveryId) {
    if (confirm('Are you sure you want to retry this delivery?')) {
        // Create a simple form to submit retry request
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/delivery/${deliveryId}/retry`;
        form.innerHTML = '@csrf';
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endsection