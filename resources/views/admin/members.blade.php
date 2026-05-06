@extends('layouts.app')

@section('content')
<style>
    body > nav { display: none !important; }
    * { margin:0; padding:0; box-sizing:border-box; }
    .admin-top-header { background: #fff; border-bottom:1px solid #e5e7eb; padding:12px 20px; display:flex; justify-content:space-between; align-items:center; position:fixed; top:0; left:0; right:0; height:60px; z-index:1000; }
    .admin-header-left { display:flex; align-items:center; gap:15px; font-size:1.1rem; font-weight:700; color:#2c3e50; }
    .admin-header-right { display:flex; align-items:center; gap:15px; }
    .admin-header-icon { width:36px; height:36px; display:flex; align-items:center; justify-content:center; border-radius:6px; background:#f0f2f5; cursor:pointer; font-size:1rem; color:#666; transition:.3s; }
    .dashboard-wrapper { display:flex; min-height:100vh; background:#f5f7fa; margin-top:60px; }
    .dashboard-sidebar { width:230px; background:#fff; border-right:1px solid #e5e7eb; padding:20px 0; overflow-y:auto; position:fixed; left:0; top:60px; height:calc(100vh - 60px); }
    .dashboard-main { margin-left:230px; flex:1; padding:25px 30px; overflow-y:auto; }
    .stat-card { background:#fff; border-radius:8px; box-shadow:0 1px 3px rgba(0,0,0,0.1); padding:20px; }
    .users-table { width:100%; border-collapse:collapse; background:#fff; border-radius:8px; overflow:hidden; }
    .users-table thead th { background:#f9fafb; padding:12px 15px; text-align:left; font-size:.8rem; font-weight:600; color:#666; border-bottom:1px solid #e5e7eb; }
    .users-table tbody td { padding:12px 15px; border-bottom:1px solid #f0f2f5; font-size:.9rem; color:#1a202c; }
    .users-table tbody tr:hover { background:#f9fafb; }
    .badge-verified { color:#0f5132; background:#d1e7dd; padding:4px 8px; border-radius:12px; font-size:.75rem; display:inline-block; }
    .badge-unverified { color:#664d03; background:#fff3cd; padding:4px 8px; border-radius:12px; font-size:.75rem; display:inline-block; }
    .badge-active { color:#0f5132; background:#d1e7dd; padding:4px 8px; border-radius:12px; font-size:.75rem; display:inline-block; }
    .badge-inactive { color:#6c757d; background:#e2e3e5; padding:4px 8px; border-radius:12px; font-size:.75rem; display:inline-block; }
</style>

<div class="admin-top-header">
    <div class="admin-header-left">
        <i class="bi bi-menu" style="font-size:1.3rem;"></i>
        <span>Thrifting Admin</span>
    </div>
    <div class="admin-header-right">
        <div class="admin-header-icon" title="Mail"><i class="bi bi-envelope"></i></div>
        <div class="admin-header-icon" title="Notifications"><i class="bi bi-bell"></i></div>
        <div class="admin-header-icon" title="Profile"><i class="bi bi-person-circle"></i></div>
        <form method="POST" action="{{ route('auth.logout') }}" style="display:inline;">
            @csrf
            <button class="admin-header-icon" type="submit" title="Logout" style="background:#ffe5e5; color:#e74c3c; border:none;"><i class="bi bi-box-arrow-right"></i></button>
        </form>
    </div>
</div>

<div class="dashboard-wrapper">
    <div class="dashboard-sidebar">
        <div class="sidebar-header" style="padding:0 20px;margin-bottom:25px;">
            <div class="welcome-text" style="font-size:.85rem;color:#999;margin-bottom:5px;">Welcome</div>
            <div class="user-name" style="font-size:.95rem;font-weight:600;color:#2c3e50;">{{ session('auth_name') ?? 'Admin' }}</div>
        </div>
        <ul class="sidebar-menu" style="list-style:none;padding:0;">
            <li><a href="{{ route('admin.dashboard') }}" style="display:flex;align-items:center;gap:10px;padding:10px 20px;color:#666;text-decoration:none;" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-bar-chart"></i> Overview</a></li>
            <li><a href="{{ route('admin.payouts') }}" style="display:flex;align-items:center;gap:10px;padding:10px 20px;color:#666;text-decoration:none;" class="{{ request()->routeIs('admin.payouts') ? 'active' : '' }}"><i class="bi bi-cash"></i> Payouts</a></li>
            <li><a href="{{ route('admin.members') }}" style="display:flex;align-items:center;gap:10px;padding:10px 20px;color:#2c84e0;text-decoration:none;font-weight:700;" class="active"><i class="bi bi-people"></i> Members</a></li>
            <li><a href="#" onclick="switchSidebarTab('sales', this); return false;" style="display:flex;align-items:center;gap:10px;padding:10px 20px;color:#666;text-decoration:none;"><i class="bi bi-graph-up"></i> Sales</a></li>
            <li><a href="#" onclick="switchSidebarTab('analysis', this); return false;" style="display:flex;align-items:center;gap:10px;padding:10px 20px;color:#666;text-decoration:none;"><i class="bi bi-pie-chart"></i> Analysis</a></li>
            <li class="sidebar-menu-title" style="padding:10px 20px;font-size:.75rem;font-weight:700;color:#999;text-transform:uppercase;letter-spacing:1px;margin-top:15px;margin-bottom:8px;">Products Section</li>
            <li><a href="#" onclick="switchSidebarTab('products', this); return false;" style="display:flex;align-items:center;gap:10px;padding:10px 20px;color:#666;text-decoration:none;"><i class="bi bi-box"></i> Products</a></li>
            <li><a href="#" onclick="switchSidebarTab('productcart', this); return false;" style="display:flex;align-items:center;gap:10px;padding:10px 20px;color:#666;text-decoration:none;"><i class="bi bi-cart"></i> Products Cart</a></li>
            <li><a href="#" onclick="switchSidebarTab('productdetails', this); return false;" style="display:flex;align-items:center;gap:10px;padding:10px 20px;color:#666;text-decoration:none;"><i class="bi bi-file-text"></i> Product Details</a></li>
            <li><a href="#" onclick="switchSidebarTab('productorders', this); return false;" style="display:flex;align-items:center;gap:10px;padding:10px 20px;color:#666;text-decoration:none;"><i class="bi bi-bag"></i> Product Orders</a></li>
            <li><a href="#" onclick="switchSidebarTab('payments', this); return false;" style="display:flex;align-items:center;gap:10px;padding:10px 20px;color:#666;text-decoration:none;"><i class="bi bi-credit-card"></i> Payment Verification</a></li>
            <li><a href="#" onclick="switchSidebarTab('payouts', this); return false;" style="display:flex;align-items:center;gap:10px;padding:10px 20px;color:#666;text-decoration:none;"><i class="bi bi-cash"></i> Seller Payouts</a></li>
            <li class="sidebar-menu-title" style="padding:10px 20px;font-size:.75rem;font-weight:700;color:#999;text-transform:uppercase;letter-spacing:1px;margin-top:15px;margin-bottom:8px;">Financial Management</li>
            <li><a href="#" onclick="switchSidebarTab('commissions', this); return false;" style="display:flex;align-items:center;gap:10px;padding:10px 20px;color:#666;text-decoration:none;"><i class="bi bi-percent"></i> Commissions</a></li>
            <li><a href="#" onclick="switchSidebarTab('settings', this); return false;" style="display:flex;align-items:center;gap:10px;padding:10px 20px;color:#666;text-decoration:none;"><i class="bi bi-lock"></i> Settings</a></li>
        </ul>
    </div>

    <div class="dashboard-main">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
            <h2 style="margin:0;">Members Management</h2>
            <div style="display:flex;gap:10px;">
                <button class="btn btn-outline-secondary btn-sm">Import / Export</button>
                <button class="btn btn-primary btn-sm">+ Add User</button>
            </div>
        </div>

        <div style="display:flex;gap:15px;margin-bottom:18px;">
            <div class="stat-card" style="flex:1;padding:14px;">Active Users<br><strong style="font-size:1.4rem;">{{ $activeCount }}</strong></div>
            <div class="stat-card" style="flex:1;padding:14px;">Banned Users<br><strong style="font-size:1.4rem;">{{ $inactiveCount }}</strong></div>
        </div>

        <div style="display:flex;gap:10px;margin-bottom:15px;">
            <select class="form-select form-select-sm" style="width:150px;" onchange="document.getElementById('filterForm').submit();" form="filterForm">
                <option value="all" {{ $statusFilter=='all'?'selected':'' }}>All Users</option>
                <option value="active" {{ $statusFilter=='active'?'selected':'' }}>Active</option>
                <option value="inactive" {{ $statusFilter=='inactive'?'selected':'' }}>Inactive</option>
            </select>
            <form id="filterForm" method="GET" action="{{ route('admin.members') }}" style="display:flex;flex:1;">
                <input type="hidden" name="status" value="{{ $statusFilter }}" />
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search" value="{{ $search }}" style="flex:1;" />
                <button class="btn btn-outline-primary btn-sm ms-2">Search</button>
            </form>
        </div>

        <div style="overflow-x:auto; background:#fff; border-radius:8px; box-shadow:0 1px 3px rgba(0,0,0,0.1);">
            <table class="users-table">
                <thead>
                    <tr>
                        <th>User Details</th>
                        <th>IP Address</th>
                        <th>Email Status</th>
                        <th>Account Status</th>
                        <th>Registered Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                    <tr>
                        <td>
                            <strong>{{ $customer->first_name }} {{ $customer->last_name }}</strong><br>
                            <small>{{ $customer->email }}</small>
                        </td>
                        <td>{{ $customer->ip_address ?? 'N/A' }}</td>
                        <td>
                            @if(isset($customer->email_verified_at) ? $customer->email_verified_at : ($customer->status === 'active'))
                                <span class="badge-verified">Verified</span>
                            @else
                                <span class="badge-unverified">Unverified</span>
                            @endif
                        </td>
                        <td>
                            @if($customer->status === 'active')
                                <span class="badge-active">Active</span>
                            @else
                                <span class="badge-inactive">Inactive</span>
                            @endif
                        </td>
                        <td>{{ \Carbon\Carbon::parse($customer->created_at)->format('d/m/Y') }}</td>
                        <td><button class="btn btn-sm btn-light">...</button></td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-4">No members found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:15px;">{{ $customers->links() }}</div>
    </div>
</div>
@endsection