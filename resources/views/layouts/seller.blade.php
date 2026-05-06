<!DOCTYPE html>
<html lang="en">
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Seller Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-bg: #4a2f23;
            --sidebar-bg-deep: #3e261c;
            --sidebar-line: rgba(255,255,255,0.08);
            --sidebar-accent: #d29a61;
            --sidebar-active: rgba(213,154,95,0.24);
        }

        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f7f4f2; }

        .sidebar {
            width: 300px;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 100;
            overflow-y: auto;
            background: linear-gradient(180deg, var(--sidebar-bg) 0%, var(--sidebar-bg-deep) 100%);
            color: #fff;
            padding: 8px 10px 14px;
            box-shadow: 10px 0 30px rgba(37, 22, 15, 0.26);
        }

        .sidebar::-webkit-scrollbar { width: 6px; }
        .sidebar::-webkit-scrollbar-track { background: transparent; }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.12); border-radius: 99px; }

        .sidebar-brand { display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .sidebar-logo { width: 36px; height: 36px; object-fit: contain; flex: 0 0 auto; }
        .brand-title { margin: 0; color: #fff; font-size: 1.6rem; font-weight: 800; line-height: 1; letter-spacing: -0.03em; }
        .brand-subtitle { color: var(--sidebar-accent); display: block; font-size: .72rem; font-weight: 700; margin-top: 3px; }

        .sidebar-top { padding: 10px 10px 12px; border-bottom: 1px solid var(--sidebar-line); margin-bottom: 12px; }
        .sidebar-section-title { color: var(--sidebar-accent); font-size: .68rem; font-weight: 800; letter-spacing: .06em; text-transform: uppercase; padding: 0 8px; margin: 14px 0 7px; }
        .sidebar-divider { border-top: 1px solid var(--sidebar-line); margin: 12px 8px 0; }

        .sidebar-nav { display: flex; flex-direction: column; gap: 2px; }
        .sidebar-link { display: flex; align-items: center; gap: 10px; min-height: 40px; padding: 10px 12px; border-radius: 7px; color: rgba(255,255,255,0.95); text-decoration: none; font-size: .93rem; line-height: 1.1; transition: background-color .18s ease, transform .18s ease; }
        .sidebar-link i { width: 16px; text-align: center; font-size: .95rem; flex: 0 0 auto; }
        .sidebar-link:hover, .sidebar-link.active { background: var(--sidebar-active); color: #fff; transform: translateX(1px); }

        .main-content { padding: 22px; min-height: 100vh; margin-left: 300px; width: calc(100% - 300px); }

        .navbar { background-color: #fffaf7; box-shadow: 0 2px 6px rgba(12,24,49,0.04); padding: 12px 16px; border-radius: 10px; margin-bottom: 18px; }
        .card-stats { border-radius: 12px; box-shadow: 0 8px 22px rgba(12,24,49,0.06); background: #ffffff; }
        .accent-blue { color: #5e2f24; }
        .accent-accent { color: #d8973a; }

        .table thead th { background: #6a3f35; color: #fff; border: none; }
        .table-hover tbody tr:nth-child(even) { background: rgba(122,79,69,0.03); }

        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f6f3f2; }
        ::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.18); border-radius: 4px; }

        @media (max-width: 991.98px) {
            .sidebar { position: static; width: 100%; min-height: auto; box-shadow: none; }
            .main-content { margin-left: 0; width: 100%; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="admin-shell d-flex" style="min-height:100vh;">
        <aside id="sellerSidebar" class="sidebar">
            <div class="sidebar-top">
                <a href="{{ route('home') }}" class="sidebar-brand">
                    @if(file_exists(public_path('images/logo.png')))
                        <img src="{{ asset('images/logo.png') }}" alt="Thrifting logo" class="sidebar-logo">
                    @endif
                    <div>
                        <h3 class="brand-title">Thrifting</h3>
                        <small class="brand-subtitle">Seller Portal</small>
                    </div>
                </a>
            </div>

            <nav class="sidebar-nav px-1">
                <div class="sidebar-section-title">Overview</div>
                <a href="{{ route('seller.dashboard') }}" class="sidebar-link {{ request()->routeIs('seller.dashboard') ? 'active' : '' }}"><i class="fas fa-gauge-high"></i><span>Dashboard</span></a>

                <div class="sidebar-divider"></div>
                <div class="sidebar-section-title">Product Management</div>
                <a href="{{ route('seller.products') }}" class="sidebar-link {{ request()->routeIs('seller.products') ? 'active' : '' }}"><i class="fas fa-box-open"></i><span>My Products</span></a>
                <a href="{{ route('seller.items.create') }}" class="sidebar-link {{ request()->routeIs('seller.items.create') ? 'active' : '' }}"><i class="fas fa-plus-circle"></i><span>Add New Product</span></a>

                <div class="sidebar-divider"></div>
                <div class="sidebar-section-title">Orders</div>
                <a href="{{ route('seller.orders') }}" class="sidebar-link {{ request()->routeIs('seller.orders') ? 'active' : '' }}"><i class="fas fa-cart-shopping"></i><span>Orders Received</span></a>
                <a href="{{ route('seller.availability') }}" class="sidebar-link {{ request()->routeIs('seller.availability*') ? 'active' : '' }}"><i class="fas fa-calendar-check"></i><span>Availability & Schedule</span></a>
                <a href="{{ route('seller.delivery') }}" class="sidebar-link {{ request()->routeIs('seller.delivery') ? 'active' : '' }}"><i class="fas fa-truck-fast"></i><span>Delivery / Pickup</span></a>

                <div class="sidebar-divider"></div>
                <div class="sidebar-section-title">Finance</div>
                <a href="{{ route('seller.payments') }}" class="sidebar-link {{ request()->routeIs('seller.payments') ? 'active' : '' }}"><i class="fas fa-credit-card"></i><span>Payments & Earnings</span></a>
                <a href="{{ route('seller.payouts') }}" class="sidebar-link {{ request()->routeIs('seller.payouts') ? 'active' : '' }}"><i class="fas fa-money-check-dollar"></i><span>Sales & Payouts</span></a>

                <div class="sidebar-divider"></div>
                <div class="sidebar-section-title">Account</div>
                <a href="{{ route('seller.members') }}" class="sidebar-link {{ request()->routeIs('seller.members') ? 'active' : '' }}"><i class="fas fa-users"></i><span>Members</span></a>
                <a href="{{ route('seller.settings') }}" class="sidebar-link {{ request()->routeIs('seller.settings') ? 'active' : '' }}"><i class="fas fa-gear"></i><span>Profile & Settings</span></a>
                <a href="{{ route('seller.support') }}" class="sidebar-link {{ request()->routeIs('seller.support') ? 'active' : '' }}"><i class="fas fa-headset"></i><span>Support</span></a>

                <div class="sidebar-divider"></div>
                <a href="{{ route('auth.logout') }}" onclick="event.preventDefault(); confirmLogout();" class="sidebar-link"><i class="fas fa-right-from-bracket"></i><span>Log Out</span></a>
                <form id="logout-form" action="{{ route('auth.logout') }}" method="POST" class="d-none">@csrf</form>
            </nav>
        </aside>

        <main id="sellerContent" class="main-content">
            <header class="d-flex justify-content-between align-items-center mb-4">
                <div class="d-flex align-items-center gap-3">
                    <button id="sidebarToggle" class="btn btn-outline-secondary btn-sm"><i class="fas fa-bars"></i></button>
                    <div>
                        <h4 class="mb-0">@yield('page_title','Dashboard')</h4>
                        <small class="text-muted">Welcome back, {{ session('auth_name') ?? 'Seller' }}!</small>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <div class="input-group input-group-sm" style="min-width:300px;">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control" placeholder="Search orders, products...">
                    </div>
                    <button class="btn btn-light btn-sm" type="button" title="Notifications"><i class="fas fa-bell"></i></button>
                    <div class="d-flex align-items-center gap-2" style="background:#fff; border:1px solid #eef2f6; border-radius:8px; padding:6px 8px;">
                        <img src="https://via.placeholder.com/36" class="rounded-circle" alt="Profile">
                        <div class="text-end"><div style="font-weight:700; font-size:0.94rem;">{{ session('auth_name') ?? 'Seller' }}</div></div>
                    </div>
                </div>
            </header>

            @if(session('success') || session('error'))
                <div class="modal fade" id="centerFlashModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-body text-center p-4">
                                @if(session('success'))
                                    <div style="background:#e6f0fb; border-radius:10px; padding:18px 22px;">
                                        <div style="width:56px;height:56px;border-radius:50%;background:#fff;display:flex;align-items:center;justify-content:center;margin:0 auto 8px;box-shadow:0 6px 16px rgba(0,0,0,0.08);">
                                            <i class="fas fa-check-circle" style="color:#0d6efd;font-size:32px"></i>
                                        </div>
                                        <div style="font-weight:600;">{{ session('success') }}</div>
                                    </div>
                                @elseif(session('error'))
                                    <div class="p-3"><h5 class="mb-2 text-danger">Error</h5><p class="mb-0 text-danger">{{ session('error') }}</p></div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const sidebarElem = document.getElementById('sellerSidebar');
        const toggle = document.getElementById('sidebarToggle');
        const content = document.getElementById('sellerContent');
        toggle.addEventListener('click', function(){ sidebarElem.classList.toggle('d-none'); if(sidebarElem.classList.contains('d-none')){ content.style.marginLeft='0'; content.style.width='100%'; } else { content.style.marginLeft='300px'; content.style.width='calc(100% - 300px)'; }});
        function confirmLogout(){ var modal = document.getElementById('logoutConfirmModal'); if(!modal) return; modal.classList.add('show'); }
        function closeLogoutModal(){ var modal = document.getElementById('logoutConfirmModal'); if(!modal) return; modal.classList.remove('show'); }
        function logoutYes(){ document.getElementById('logout-form').submit(); }
    </script>

    <style>
        .custom-confirm-modal{position:fixed;inset:0;background:rgba(0,0,0,0.6);display:none;align-items:center;justify-content:center;padding:20px;z-index:100000!important}
        .custom-confirm-modal.show{display:flex}
        .custom-confirm-card{background:#fff;padding:28px 22px 18px 22px;border-radius:12px;box-shadow:0 12px 32px rgba(0,0,0,0.28);max-width:420px;width:100%;text-align:center;position:relative}
        .custom-confirm-icon{width:72px;height:72px;border-radius:50%;background:#fff6f0;display:flex;align-items:center;justify-content:center;margin:-56px auto 8px auto;box-shadow:0 6px 18px rgba(0,0,0,0.12)}
        .custom-confirm-icon i{font-size:28px;color:#d9534f}
    </style>

    <div id="logoutConfirmModal" class="custom-confirm-modal" role="dialog" aria-modal="true">
        <div class="custom-confirm-card">
            <div class="custom-confirm-icon"><i class="fas fa-question-circle"></i></div>
            <h5>Do you really want to log out?</h5>
            <div class="d-flex justify-content-center gap-3 mt-3">
                <button type="button" class="btn btn-danger" onclick="logoutYes()">YES</button>
                <button type="button" class="btn btn-success" onclick="closeLogoutModal()">NO</button>
            </div>
        </div>
    </div>

    @yield('scripts')
</body>
</html>
        } else if(sidebar.classList.contains('d-none')){
