@extends('layouts.seller')

@section('title', 'Seller Orders')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Orders Received</h3>
    <div class="d-flex gap-2">
        <input class="form-control form-control-sm" style="max-width:300px;" type="text" placeholder="Search order id or customer" />
        <select class="form-select form-select-sm" style="max-width:160px;">
            <option selected>All Status</option>
            <option>New</option>
            <option>Packed</option>
            <option>In Transit</option>
            <option>Delivered</option>
        </select>
    </div>
</div>

<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Item</th>
                    <th>Amount</th>
                    <th>Delivery</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>{{ $order->order_number }}</td>
                        <td>{{ $order->customer_name ?? 'Customer' }}</td>
                        <td>{{ $order->item_name }}</td>
                        <td>Nu. {{ number_format($order->quantity * $order->price, 2) }}</td>
                        <td>{{ ucfirst(str_replace('_',' ', $order->delivery_method ?? 'self-pickup')) }}</td>
                        <td>
                            @php
                                $status = strtolower($order->fulfillment_status ?? 'placed');
                                $label = 'badge bg-secondary';
                                if ($status === 'placed') { $label = 'badge bg-warning text-dark'; }
                                elseif ($status === 'processing') { $label = 'badge bg-info text-dark'; }
                                elseif ($status === 'shipped') { $label = 'badge bg-primary'; }
                                elseif ($status === 'delivered') { $label = 'badge bg-success'; }
                                elseif ($status === 'cancelled') { $label = 'badge bg-danger'; }
                            @endphp
                            <span class="{{ $label }}">{{ ucfirst($status) }}</span>
                        </td>
                        <td>
                            <a href="{{ route('seller.order.detail', ['orderItemId' => $order->order_items_id]) }}" class="btn btn-sm btn-outline-primary">View</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center">No orders yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection