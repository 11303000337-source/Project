@extends('layouts.admin')

@section('title', 'Admin - Users')

@section('content')
    <div class="container-fluid">
        <style>
            .admin-summary-row { margin-bottom: 1rem; }
            .summary-card { background: #fff; border-radius: 12px; padding: 16px 18px; box-shadow: 0 8px 22px rgba(12,24,49,0.06); min-height:100px; display:flex; flex-direction:column; justify-content:center; }
            .summary-card .label { color:#6a7287; font-weight:700; font-size:0.9rem; }
            .summary-card .value { font-weight:800; font-size:1.4rem; margin-top:6px; }
        </style>

        <div class="row g-3 admin-summary-row">
            <div class="col-6 col-md-2">
                <div class="summary-card">
                    <div class="label">Total Users</div>
                    <div class="value">{{ number_format($totalUsers ?? 0) }}</div>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="summary-card">
                    <div class="label">Active Users</div>
                    <div class="value">{{ number_format($activeCount) }}</div>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="summary-card">
                    <div class="label">Banned Users</div>
                    <div class="value">{{ number_format($bannedCount) }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="summary-card">
                    <div class="label">Customers</div>
                    <div class="value">{{ number_format($customerCount ?? 0) }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="summary-card">
                    <div class="label">Sellers</div>
                    <div class="value">{{ number_format($sellerCount ?? 0) }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="summary-card">
                    <div class="label">Flagged Users</div>
                    <div class="value">{{ number_format($flaggedCount ?? 0) }}</div>
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-12 d-flex justify-content-end">
                <a href="{{ route('admin.users.create') }}" class="btn btn-sm btn-primary">Add User</a>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">All Users</h5>
                    <form method="GET" class="d-flex align-items-center" style="gap:8px;">
                        <select name="type" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="all" {{ ($type ?? 'all') === 'all' ? 'selected' : '' }}>All</option>
                            <option value="customer" {{ ($type ?? '') === 'customer' ? 'selected' : '' }}>Customer</option>
                            <option value="seller" {{ ($type ?? '') === 'seller' ? 'selected' : '' }}>Seller</option>
                            <option value="delivery_staff" {{ ($type ?? '') === 'delivery_staff' ? 'selected' : '' }}>Delivery</option>
                        </select>

                        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="all" {{ ($statusFilter ?? 'all') === 'all' ? 'selected' : '' }}>All Status</option>
                            <option value="active" {{ ($statusFilter ?? '') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ ($statusFilter ?? '') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            <option value="flagged" {{ ($statusFilter ?? '') === 'flagged' ? 'selected' : '' }}>Flagged</option>
                        </select>

                        <input name="search" value="{{ $search ?? request('search') }}" class="form-control form-control-sm" placeholder="Search users...">
                        <button class="btn btn-sm btn-outline-secondary">Apply</button>
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Role</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Status</th>
                                <th>Flag</th>
                                <th>Flag Reason</th>
                                <th>Registered Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($paginator as $u)
                                <tr>
                                    <td>{{ $u->first_name }} {{ $u->last_name }}</td>
                                    <td><small class="text-muted">{{ $u->role ?? '' }}</small></td>
                                    <td>{{ $u->email }}</td>
                                    <td>{{ $u->phone }}</td>
                                    <td>
                                        @if($u->status === 'active')
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-warning">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if(!empty($u->flagged))
                                            <span class="badge bg-danger">Flagged</span>
                                        @else
                                            <span class="badge bg-secondary">Clear</span>
                                        @endif
                                    </td>
                                    <td class="text-wrap" style="max-width: 260px;">
                                        {{ $u->flag_reason ?? '-' }}
                                    </td>
                                    <td>{{ 
                                        \Carbon\Carbon::parse($u->created_at)->format('d/m/Y')
                                    }}</td>
                                    <td>
                                        @php
                                            $roleParam = strtolower($u->role ?? '');
                                            if ($roleParam === 'delivery') $roleParam = 'delivery_staff';
                                        @endphp
                                        <a href="{{ route('admin.users.show', ['role' => $roleParam, 'id' => $u->id]) }}" class="btn btn-sm btn-outline-primary">View</a>

                                        <form method="POST" action="{{ route('admin.users.toggle', ['role' => $roleParam, 'id' => $u->id]) }}" style="display:inline-block; margin-left:6px;">
                                            @csrf
                                            @if(($u->status ?? '') === 'active')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Ban</button>
                                            @else
                                                <button type="submit" class="btn btn-sm btn-outline-success">Unban</button>
                                            @endif
                                        </form>
                                        <form method="POST" action="{{ route('admin.users.flag', ['role' => $roleParam, 'id' => $u->id]) }}" style="display:inline-block; margin-left:6px;" class="flag-user-form">
                                            @csrf
                                            <input type="hidden" name="flag_reason" value="">
                                            @if(!empty($u->flagged))
                                                <button type="submit" class="btn btn-sm btn-outline-secondary">Unflag</button>
                                            @else
                                                <button type="button" class="btn btn-sm btn-outline-warning flag-user-btn">Flag</button>
                                            @endif
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8">No users found</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">{{ $paginator->links() }}</div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('click', function (event) {
            const button = event.target.closest('.flag-user-btn');
            if (!button) return;

            const form = button.closest('.flag-user-form');
            const reason = window.prompt('Enter reason for flagging this user:');

            if (reason === null) {
                return;
            }

            const trimmedReason = reason.trim();
            if (!trimmedReason) {
                alert('Flag reason is required.');
                return;
            }

            form.querySelector('input[name="flag_reason"]').value = trimmedReason;
            form.submit();
        });
    </script>
@endsection
