<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Delivery Dashboard')</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #fbf7f5; }
        /* Use same brown palette as admin dashboard */
        .sidebar { min-height: 100vh; background-color: #7a4f45; color: #fff; padding-top: 8px; }
        .sidebar a { color: rgba(255,255,255,0.9); text-decoration: none; padding: 10px 18px; display: block; margin-bottom: 6px; border-radius: 6px; }
        .sidebar a:hover, .sidebar a.active { color: #fff; background-color: rgba(0,0,0,0.12); }
        .sidebar i { margin-right: 10px; width: 20px; text-align: center; }
        .main-content { padding: 20px; background-color: #fbf7f5; min-height: 100vh; }
        .navbar-card { background-color: #fffaf7; box-shadow: 0 2px 4px rgba(0,0,0,.04); padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; }
        .card-stats { border-radius: 12px; box-shadow: 0 8px 22px rgba(12,24,49,0.06); background: #ffffff; }
        .accent-brown { color: #5e2f24; }
        .accent-warm { color: #d8973a; }
        .table thead th { background: #6a3f35; color: #fff; border: none; }
        .table-hover tbody tr:nth-child(even) { background: rgba(122,79,69,0.03); }
        /* Custom scrollbar for better look */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f6f3f2; }
        ::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.18); border-radius: 4px; }
    </style>
    @stack('styles')
</head>
<body>
    <div class="d-flex" style="min-height:100vh;">
        <!-- Sidebar -->
        <aside id="deliverySidebar" class="sidebar" style="width:250px;position:fixed;top:0;left:0;bottom:0;z-index:100;overflow-y:auto;">
            <div class="text-center py-4" style="border-bottom:1px solid rgba(255,255,255,0.08);">
                <h3 style="font-weight:700; color:#fff;">Thrifting</h3>
                <small style="color:#9bb5f0;">Delivery Portal</small>
            </div>
            <nav class="mt-3 px-2">
                <a href="{{ route('delivery.dashboard') }}" class="d-flex align-items-center px-3 py-2 mb-1 rounded text-decoration-none {{ request()->routeIs('delivery.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-th-large me-2"></i> Dashboard
                </a>
                <a href="{{ route('delivery.orders') }}" class="d-flex align-items-center px-3 py-2 mb-1 rounded text-decoration-none {{ request()->routeIs('delivery.orders*') ? 'active' : '' }}">
                    <i class="fas fa-shopping-cart me-2"></i> Orders
                </a>
                <a href="{{ route('delivery.deliveries') }}" class="d-flex align-items-center px-3 py-2 mb-1 rounded text-decoration-none {{ request()->routeIs('delivery.deliveries*') ? 'active' : '' }}">
                    <i class="fas fa-truck me-2"></i> Deliveries
                </a>
                <a href="{{ route('delivery.routes') }}" class="d-flex align-items-center px-3 py-2 mb-1 rounded text-decoration-none {{ request()->routeIs('delivery.routes*') ? 'active' : '' }}">
                    <i class="fas fa-route me-2"></i> Routes
                </a>
                <a href="{{ route('delivery.tracking') }}" class="d-flex align-items-center px-3 py-2 mb-1 rounded text-decoration-none {{ request()->routeIs('delivery.tracking*') ? 'active' : '' }}">
                    <i class="fas fa-map-marked-alt me-2"></i> Live Tracking
                </a>
                <a href="{{ route('delivery.staff') }}" class="d-flex align-items-center px-3 py-2 mb-1 rounded text-decoration-none {{ request()->routeIs('delivery.staff*') ? 'active' : '' }}">
                    <i class="fas fa-users me-2"></i> Staff
                </a>
                <a href="{{ route('delivery.dzongkhags') }}" class="d-flex align-items-center px-3 py-2 mb-1 rounded text-decoration-none {{ request()->routeIs('delivery.dzongkhags*') ? 'active' : '' }}">
                    <i class="fas fa-map-marker-alt me-2"></i> Dzongkhag Management
                </a>
                <a href="{{ route('delivery.reports') }}" class="d-flex align-items-center px-3 py-2 mb-1 rounded text-decoration-none {{ request()->routeIs('delivery.reports*') ? 'active' : '' }}">
                    <i class="fas fa-chart-bar me-2"></i> Reports
                </a>
                <a href="{{ route('delivery.payments') }}" class="d-flex align-items-center px-3 py-2 mb-1 rounded text-decoration-none {{ request()->routeIs('delivery.payments*') ? 'active' : '' }}">
                    <i class="fas fa-money-bill-wave me-2"></i> Payments
                </a>
                <a href="{{ route('delivery.notifications') }}" class="d-flex align-items-center px-3 py-2 mb-1 rounded text-decoration-none {{ request()->routeIs('delivery.notifications*') ? 'active' : '' }}">
                    <i class="fas fa-bell me-2"></i> Notifications
                </a>
                <a href="{{ route('delivery.settings') }}" class="d-flex align-items-center px-3 py-2 mb-1 rounded text-decoration-none {{ request()->routeIs('delivery.settings*') ? 'active' : '' }}">
                    <i class="fas fa-cog me-2"></i> Settings
                </a>
            </nav>
            <div class="mt-auto px-3 py-3">
                <a href="{{ route('auth.logout') }}" onclick="event.preventDefault(); confirmLogoutDelivery();" class="d-flex align-items-center px-3 py-2 mt-3 rounded text-decoration-none">
                    <i class="fas fa-sign-out-alt me-2"></i> Log Out
                </a>
                <form id="logout-form-delivery" action="{{ route('auth.logout') }}" method="POST" class="d-none">@csrf</form>
            </div>
        </aside>

        <main id="deliveryContent" class="main-content" style="margin-left:250px; width:calc(100% - 250px); background:#f5f8ff; transition:all .25s ease;">
            <header class="d-flex justify-content-between align-items-center mb-4 navbar-card">
                <div class="d-flex align-items-center gap-2">
                    <button id="sidebarToggleDelivery" class="btn btn-outline-secondary btn-sm"><i class="fas fa-bars"></i></button>
                    <div>
                        <h4 class="mb-0">@yield('title', 'Dashboard')</h4>
                        <small class="text-muted">Welcome back, {{ session('auth_name') ?? 'Delivery' }}!</small>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <div class="input-group input-group-sm" style="min-width:320px;">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control" placeholder="Search deliveries...">
                    </div>
                    <button class="btn btn-light btn-sm" type="button" title="Notifications"><i class="fas fa-bell"></i></button>
                    <div class="d-flex align-items-center gap-2" style="background:#fafbff; border:1px solid #e9ecef; border-radius:8px; padding:4px 8px;">
                        <img src="https://via.placeholder.com/34" class="rounded-circle" alt="Profile">
                        <div class="text-end"><div style="font-weight:700; font-size:0.94rem;">{{ session('auth_name') ?? 'Delivery' }}</div></div>
                    </div>
                </div>
            </header>

            @yield('content')
        </main>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const deliverySidebar = document.getElementById('deliverySidebar');
        const sidebarToggle = document.getElementById('sidebarToggleDelivery');
        const contentArea = document.getElementById('deliveryContent');

        function applyDeliveryLayout(){
            const hidden = deliverySidebar.classList.contains('d-none');
            if(hidden){ contentArea.style.marginLeft='0'; contentArea.style.width='100%'; }
            else { contentArea.style.marginLeft='250px'; contentArea.style.width='calc(100% - 250px)'; }
        }

        if(sidebarToggle){
            sidebarToggle.addEventListener('click', function(){ deliverySidebar.classList.toggle('d-none'); applyDeliveryLayout(); });
        }

        function checkAutoSidebarDelivery(){ if(window.innerWidth < 992){ deliverySidebar.classList.add('d-none'); } else { deliverySidebar.classList.remove('d-none'); } applyDeliveryLayout(); }
        window.addEventListener('resize', checkAutoSidebarDelivery);
        checkAutoSidebarDelivery();

        function confirmLogoutDelivery(){ var m = document.getElementById('logoutConfirmDelivery'); if(m) m.classList.add('show'); }
        function closeLogoutModalDelivery(){ var m = document.getElementById('logoutConfirmDelivery'); if(m) m.classList.remove('show'); }
        function logoutYesDelivery(){ document.getElementById('logout-form-delivery').submit(); }
    </script>

    <style>
        .custom-confirm-modal { position: fixed; inset: 0; background: rgba(0,0,0,0.6); display: none; align-items: center; justify-content: center; padding: 20px; z-index: 100000 !important; }
        .custom-confirm-modal.show { display:flex; }
        .custom-confirm-card { background:#fff; padding:28px 22px; border-radius:12px; box-shadow:0 12px 32px rgba(0,0,0,0.28); max-width:420px; width:100%; text-align:center; }
        .custom-confirm-icon { width:72px; height:72px; border-radius:50%; background:#fff6f0; display:flex; align-items:center; justify-content:center; margin:-56px auto 8px auto; box-shadow:0 6px 18px rgba(0,0,0,0.12); }
        .custom-confirm-icon i { font-size: 28px; color: #d9534f; }
        .custom-confirm-card h5 { margin-top: 6px; margin-bottom: 12px; }
        .custom-confirm-card p { margin-bottom: 18px; }
        .custom-confirm-card .btn { min-width: 100px; }
    </style>

    <div id="logoutConfirmDelivery" class="custom-confirm-modal" role="dialog" aria-modal="true">
        <div class="custom-confirm-card">
            <div class="custom-confirm-icon"><i class="fas fa-question-circle"></i></div>
            <h5>Do you really want to log out?</h5>
            <div class="d-flex justify-content-center gap-3 mt-3">
                <button type="button" class="btn btn-danger" onclick="logoutYesDelivery()">YES</button>
                <button type="button" class="btn btn-success" onclick="closeLogoutModalDelivery()">NO</button>
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
