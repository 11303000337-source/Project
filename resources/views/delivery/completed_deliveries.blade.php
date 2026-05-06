@extends('layouts.delivery')

@section('title', 'Completed Deliveries')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Completed Deliveries</h5>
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
                                <th>Completed Date</th>
                                <th>Proof</th>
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
                                    <td>
                                        @if($delivery->proof_of_delivery)
                                            <a href="{{ asset($delivery->proof_of_delivery) }}" target="_blank" class="btn btn-sm btn-info">View Proof</a>
                                        @else
                                            <span class="text-muted">No proof</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">No completed deliveries found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection