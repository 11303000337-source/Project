@extends('layouts.seller')

@section('title', 'Customer Buyers')

@section('content')
    <div class="row mb-3">
        <div class="col-md-6">
            <h4>Buyer Members</h4>
            <p class="text-muted">Customers who purchased from your store.</p>
        </div>
        <div class="col-md-6 text-md-end">
            <form method="GET" action="{{ route('seller.members') }}" class="d-inline-flex align-items-center gap-2">
                <select name="status" class="form-select form-select-sm" style="width:180px;">
                    <option value="all" {{ $statusFilter === 'all' ? 'selected' : '' }}>All buyers</option>
                    <option value="active" {{ $statusFilter === 'active' ? 'selected' : '' }}>Recent buyers</option>
                    <option value="inactive" {{ $statusFilter === 'inactive' ? 'selected' : '' }}>Dormant buyers</option>
                </select>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search by name, email or phone" value="{{ $search }}" style="width:240px;">
                <button class="btn btn-primary btn-sm">Filter</button>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card p-3 h-100">
                <small class="text-muted">Buyer count</small>
                <h4 class="mb-0">{{ $customers->total() }}</h4>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card p-3 h-100">
                <small class="text-muted">Recent buyers</small>
                <h4 class="mb-0">{{ $activeCount }}</h4>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card p-3 h-100">
                <small class="text-muted">Dormant buyers</small>
                <h4 class="mb-0">{{ $inactiveCount }}</h4>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card p-3 h-100">
                <small class="text-muted">Gross revenue</small>
                <h4 class="mb-0">Nu. {{ number_format($grossEarnings, 2) }}</h4>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Customer</th>
                        <th>Contact</th>
                        <th>First purchase</th>
                        <th>Orders</th>
                        <th>Spent</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                    <tr>
                        <td>
                            <strong>{{ $customer->first_name }} {{ $customer->last_name }}</strong><br>
                            <small class="text-muted">{{ $customer->email }}</small>
                        </td>
                        <td>{{ $customer->phone ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($customer->first_order_date)->format('d/m/Y') }}</td>
                        <td>{{ $customer->order_count }}</td>
                        <td>Nu. {{ number_format($customer->total_spent, 2) }}</td>
                        <td>
                            <span class="badge {{ $customer->activity_label === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                {{ $customer->activity_status }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('seller.customer.detail', ['customerId' => $customer->customer_id]) }}" class="btn btn-sm btn-outline-primary">View</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">No customers found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $customers->links() }}</div>

    <div class="row g-3 mt-4">
        <div class="col-md-4">
            <div class="card p-3 h-100">
                <h5>Top buyers</h5>
                <ul class="list-unstyled mb-0">
                    @forelse($topCustomers as $topCustomer)
                        <li class="mb-2">
                            <strong>{{ $topCustomer->first_name }} {{ $topCustomer->last_name }}</strong><br>
                            <small class="text-muted">Orders: {{ $topCustomer->order_count }} · Spent: Nu. {{ number_format($topCustomer->total_spent, 2) }}</small>
                        </li>
                    @empty
                        <li class="text-muted">No top buyers yet.</li>
                    @endforelse
                </ul>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 h-100">
                <h5>Frequent buyers</h5>
                <ul class="list-unstyled mb-0">
                    @forelse($frequentBuyers as $frequentBuyer)
                        <li class="mb-2">
                            <strong>{{ $frequentBuyer->first_name }} {{ $frequentBuyer->last_name }}</strong><br>
                            <small class="text-muted">Orders: {{ $frequentBuyer->order_count }} · Spent: Nu. {{ number_format($frequentBuyer->total_spent, 2) }}</small>
                        </li>
                    @empty
                        <li class="text-muted">No frequent buyers yet.</li>
                    @endforelse
                </ul>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 h-100">
                <h5>New buyers</h5>
                <ul class="list-unstyled mb-0">
                    @forelse($newCustomers as $newCustomer)
                        <li class="mb-2">
                            <strong>{{ $newCustomer->first_name }} {{ $newCustomer->last_name }}</strong><br>
                            <small class="text-muted">First purchase: {{ \Carbon\Carbon::parse($newCustomer->first_order_date)->format('d/m/Y') }} · Spent: Nu. {{ number_format($newCustomer->total_spent, 2) }}</small>
                        </li>
                    @empty
                        <li class="text-muted">No recent new buyers.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection