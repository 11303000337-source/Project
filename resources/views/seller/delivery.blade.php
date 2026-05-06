@extends('layouts.seller')

@section('title', 'Delivery / Pickup')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Delivery / Pickup</h3>
    <div class="btn-group btn-group-sm" role="group" aria-label="Delivery types">
        <button class="btn btn-outline-primary active" id="tab-platform" onclick="showDeliveryTab('platform')">Platform Pickups</button>
        <button class="btn btn-outline-primary" id="tab-self" onclick="showDeliveryTab('self')">Self-Pickups</button>
    </div>
</div>

<div id="platform-tab">
    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Pickup Type</th>
                        <th>Assigned Rider</th>
                        <th>Vehicle</th>
                        <th>Pickup Time</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($deliveries->where('type', 'platform_pickup') as $delivery)
                        <tr>
                            <td>{{ $delivery->order_id }}</td>
                            <td>{{ $delivery->customer_name ?? '-' }}</td>
                            <td>Platform Pickup</td>
                            <td>{{ $delivery->rider_name ?? '-' }}</td>
                            <td>{{ $delivery->vehicle_number ?? '-' }}</td>
                            <td>
                                @if($delivery->pickup_date || $delivery->pickup_time)
                                    {{ $delivery->pickup_date ? \Carbon\Carbon::parse($delivery->pickup_date)->format('d M Y') : 'Date TBD' }}
                                    @if($delivery->pickup_time)
                                        <br><small class="text-muted">{{ $delivery->pickup_time }}</small>
                                    @endif
                                @else
                                    <span class="text-muted">TBD</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $status = strtolower($delivery->status ?? 'pending');
                                    $badgeClass = 'bg-secondary';
                                    $label = ucfirst(str_replace('_', ' ', $status));
                                    if ($status === 'pending') { $badgeClass = 'bg-secondary'; }
                                    elseif ($status === 'assigned') { $badgeClass = 'bg-info'; }
                                    elseif ($status === 'picked_up') { $badgeClass = 'bg-primary'; $label = 'Picked Up'; }
                                    elseif ($status === 'in_transit') { $badgeClass = 'bg-warning'; $label = 'In Transit'; }
                                    elseif ($status === 'completed') { $badgeClass = 'bg-success'; }
                                    elseif ($status === 'cancelled') { $badgeClass = 'bg-danger'; }
                                @endphp
                                <span class="badge {{ $badgeClass }}">{{ $label }}</span>
                            </td>
                            <td class="text-nowrap">
                                @if($delivery->order_item_id)
                                    <a href="{{ route('seller.order.detail', ['orderItemId' => $delivery->order_item_id]) }}" class="btn btn-sm btn-outline-info mb-1">View Order</a>
                                @endif

                                @if($deliveryStaff->isNotEmpty())
                                    <form method="POST" action="{{ route('seller.delivery.assign', ['trackingId' => $delivery->delivery_trackings_id]) }}" class="d-inline-flex mb-1 align-items-center gap-1">
                                        @csrf
                                        <select name="delivery_staff_id" class="form-select form-select-sm" style="min-width: 150px;">
                                            <option value="">Assign rider</option>
                                            @foreach($deliveryStaff as $staff)
                                                <option value="{{ $staff->delivery_staff_id }}">{{ $staff->first_name }} {{ $staff->last_name }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-outline-secondary">Assign</button>
                                    </form>
                                @endif

                                @if($status !== 'picked_up' && $status !== 'completed' && $status !== 'cancelled')
                                    <form method="POST" action="{{ route('seller.delivery.status.update', ['trackingId' => $delivery->delivery_trackings_id]) }}" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="status" value="picked_up">
                                        <button type="submit" class="btn btn-sm btn-outline-success mb-1">Mark Picked Up</button>
                                    </form>
                                @endif

                                @if($status !== 'cancelled')
                                    <form method="POST" action="{{ route('seller.delivery.status.update', ['trackingId' => $delivery->delivery_trackings_id]) }}" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="status" value="cancelled">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Cancel</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center">No platform pickups yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="self-tab" style="display:none;">
    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Pickup Type</th>
                        <th>Pickup Time</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($deliveries->where('type', 'self_pickup') as $delivery)
                        <tr>
                            <td>{{ $delivery->order_id }}</td>
                            <td>{{ $delivery->customer_name ?? '-' }}</td>
                            <td>Self Pickup</td>
                            <td>
                                @if($delivery->pickup_date || $delivery->pickup_time)
                                    {{ $delivery->pickup_date ? \Carbon\Carbon::parse($delivery->pickup_date)->format('d M Y') : 'Date TBD' }}
                                    @if($delivery->pickup_time)
                                        <br><small class="text-muted">{{ $delivery->pickup_time }}</small>
                                    @endif
                                @else
                                    <span class="text-muted">TBD</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $status = strtolower($delivery->status ?? 'pending');
                                    $badgeClass = 'bg-secondary';
                                    $label = ucfirst(str_replace('_', ' ', $status));
                                    if ($status === 'pending') { $badgeClass = 'bg-secondary'; }
                                    elseif ($status === 'ready_for_pickup') { $badgeClass = 'bg-info'; $label = 'Ready for Pickup'; }
                                    elseif ($status === 'customer_collected') { $badgeClass = 'bg-success'; $label = 'Collected'; }
                                    elseif ($status === 'cancelled') { $badgeClass = 'bg-danger'; }
                                @endphp
                                <span class="badge {{ $badgeClass }}">{{ $label }}</span>
                            </td>
                            <td class="text-nowrap">
                                @if($delivery->order_item_id)
                                    <a href="{{ route('seller.order.detail', ['orderItemId' => $delivery->order_item_id]) }}" class="btn btn-sm btn-outline-info mb-1">View Order</a>
                                @endif

                                @if($status !== 'ready_for_pickup' && $status !== 'customer_collected' && $status !== 'cancelled')
                                    <form method="POST" action="{{ route('seller.delivery.status.update', ['trackingId' => $delivery->delivery_trackings_id]) }}" class="d-inline mb-1">
                                        @csrf
                                        <input type="hidden" name="status" value="ready_for_pickup">
                                        <button type="submit" class="btn btn-sm btn-outline-primary">Ready for Pickup</button>
                                    </form>
                                @endif

                                @if($status === 'ready_for_pickup')
                                    <form method="POST" action="{{ route('seller.delivery.status.update', ['trackingId' => $delivery->delivery_trackings_id]) }}" class="d-inline mb-1">
                                        @csrf
                                        <input type="hidden" name="status" value="customer_collected">
                                        <button type="submit" class="btn btn-sm btn-outline-success">Mark Collected</button>
                                    </form>
                                @endif

                                @if($status !== 'cancelled')
                                    <form method="POST" action="{{ route('seller.delivery.status.update', ['trackingId' => $delivery->delivery_trackings_id]) }}" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="status" value="cancelled">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Cancel</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center">No self-pickups yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function showDeliveryTab(type) {
        document.getElementById('platform-tab').style.display = type === 'platform' ? 'block' : 'none';
        document.getElementById('self-tab').style.display = type === 'self' ? 'block' : 'none';
        document.getElementById('tab-platform').classList.toggle('active', type === 'platform');
        document.getElementById('tab-self').classList.toggle('active', type === 'self');
    }
</script>
@endsection