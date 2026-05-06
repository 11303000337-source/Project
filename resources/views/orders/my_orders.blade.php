@extends('layouts.app')

@section('content')
<h3 class="mb-3">My Orders</h3>
<div class="card">
    <div class="card-body table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Order Number</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Payment</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>{{ $order->order_number }}</td>
                        <td>Nu. {{ number_format($order->total_amount, 2) }}</td>
                        <td>{{ $order->status ?? $order->fulfillment_status }}</td>
                        <td>{{ $order->payment_status }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <a class="btn btn-outline-secondary btn-sm" href="{{ route('orders.track', $order->order_number) }}">Track</a>
                                @php $orderStatus = $order->status ?? $order->fulfillment_status; @endphp
                                @if(in_array($orderStatus, ['placed', 'processing'], true))
                                    <form action="{{ route('orders.cancel', $order->orders_id) }}" method="POST" onsubmit="return confirm('Cancel this order?');">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Cancel</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center">No orders yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
