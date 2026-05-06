@extends('layouts.delivery')

@section('title', 'Orders Management')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Orders Management</h5>
            </div>
            <div class="card-body">
                <ul class="nav nav-tabs" id="ordersTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="assigned-tab" data-bs-toggle="tab" data-bs-target="#assigned" type="button" role="tab">Assigned Orders ({{ $assignedOrders->count() }})</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="unassigned-tab" data-bs-toggle="tab" data-bs-target="#unassigned" type="button" role="tab">Unassigned Orders ({{ $unassignedOrders->count() }})</button>
                    </li>
                </ul>
                <div class="tab-content mt-3" id="ordersTabContent">
                    <div class="tab-pane fade show active" id="assigned" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Order #</th>
                                        <th>Customer</th>
                                        <th>Dzongkhag</th>
                                        <th>Delivery Method</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($assignedOrders as $order)
                                        <tr>
                                            <td>{{ $order->order_number }}</td>
                                            <td>{{ $order->customer_name }}</td>
                                            <td>{{ $order->dzongkhag ?? 'N/A' }}</td>
                                            <td>{{ ucfirst(str_replace('_', ' ', $order->delivery_method)) }}</td>
                                            <td>
                                                <span class="badge bg-{{ $order->delivery_status === 'Delivered' ? 'success' : ($order->delivery_status === 'Out for Delivery' ? 'info' : 'warning') }}">
                                                    {{ $order->delivery_status ?? 'Pending' }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('delivery.status.update', $order->orders_id) }}" class="btn btn-sm btn-primary">Update Status</a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">No assigned orders found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="unassigned" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Order #</th>
                                        <th>Customer</th>
                                        <th>Dzongkhag</th>
                                        <th>Delivery Method</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($unassignedOrders as $order)
                                        <tr>
                                            <td>{{ $order->order_number }}</td>
                                            <td>{{ $order->customer_name }}</td>
                                            <td>{{ $order->dzongkhag ?? 'N/A' }}</td>
                                            <td>{{ ucfirst(str_replace('_', ' ', $order->delivery_method)) }}</td>
                                            <td>
                                                <span class="badge bg-secondary">{{ $order->fulfillment_status }}</span>
                                            </td>
                                            <td>
                                                <form method="POST" action="{{ route('delivery.orders.assign', $order->orders_id) }}" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success">Assign to Me</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">No unassigned orders found.</td>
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
@endsection