@extends('layouts.admin')

@section('title', 'Reports & Analytics')

@section('content')
<style>
    .kpi-card { 
        border-radius: 8px; 
        box-shadow: 0 2px 8px rgba(0,0,0,0.08); 
        background: #fff; 
        padding: 20px; 
        position: relative; 
        border-left: 4px solid #d29a61;
        transition: transform 0.2s;
    }
    .kpi-card:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.12); }
    .kpi-label { font-size: 0.75rem; color: #999; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; margin-bottom: 8px; }
    .kpi-value { font-size: 1.8rem; font-weight: 700; color: #2d2d2d; margin-bottom: 4px; }
    .kpi-subtext { font-size: 0.8rem; color: #666; }
    .kpi-icon { position: absolute; right: 15px; top: 15px; font-size: 2rem; opacity: 0.1; }
    .trend-badge { font-size: 0.75rem; font-weight: 600; padding: 3px 8px; border-radius: 4px; display: inline-block; margin-top: 4px; }
    .trend-up { background: #d4edda; color: #155724; }
    .trend-down { background: #f8d7da; color: #721c24; }
    .trend-flat { background: #e2e3e5; color: #383d41; }
    .chart-container { background: #fff; border-radius: 8px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 20px; }
    .chart-title { font-size: 0.95rem; font-weight: 600; color: #2d2d2d; margin-bottom: 15px; }
    .section-heading { font-size: 1rem; font-weight: 700; color: #2d2d2d; margin-top: 20px; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 1px solid #e0e0e0; }
    .filter-section { background: transparent; padding: 0; border-radius: 0; margin-bottom: 20px; }
    .chart-table { font-size: 0.9rem; }
    .chart-table th { background: #f8f9fa; font-weight: 600; font-size: 0.8rem; text-transform: uppercase; color: #666; border-bottom: 1px solid #e0e0e0; padding: 10px 8px; }
    .chart-table td { padding: 10px 8px; border-bottom: 1px solid #f0f0f0; }
    .status-badge { font-size: 0.75rem; padding: 4px 8px; border-radius: 4px; font-weight: 600; }
    .status-in-stock { background: #d4edda; color: #155724; }
    .status-low { background: #fff3cd; color: #856404; }
    .status-out { background: #f8d7da; color: #721c24; }
    .alert-box { padding: 12px 15px; border-radius: 6px; margin-bottom: 12px; font-size: 0.9rem; border-left: 4px solid; }
    .alert-warning { background: #fffbea; border-left-color: #ffc107; color: #333; }
    .alert-danger { background: #fff5f5; border-left-color: #dc3545; color: #333; }
    .alert-success { background: #f0fdf4; border-left-color: #28a745; color: #333; }
    .product-row { display: flex; justify-content: space-between; align-items: center; padding: 12px 0; border-bottom: 1px solid #f0f0f0; }
    .product-row:last-child { border-bottom: none; }
</style>

<div class="container-fluid">
    <!-- Filters -->
    <div class="filter-section mb-4">
        <div class="row g-2 align-items-end">
            <div class="col-md-2">
                <label class="form-label fw-bold small">Period</label>
                <select class="form-select form-select-sm" id="periodFilter" onchange="updateFilters()">
                    <option value="today" {{ $period === 'today' ? 'selected' : '' }}>Today</option>
                    <option value="week" {{ $period === 'week' ? 'selected' : '' }}>This Week</option>
                    <option value="month" {{ $period === 'month' ? 'selected' : '' }}>This Month</option>
                    <option value="custom" {{ $period === 'custom' ? 'selected' : '' }}>Custom Range</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold small">Category</label>
                <select class="form-select form-select-sm" id="categoryFilter" onchange="updateFilters()">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->categories_id }}" {{ $categoryId == $cat->categories_id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold small">Product</label>
                <select class="form-select form-select-sm" id="productFilter" onchange="updateFilters()">
                    <option value="">All Products</option>
                    @foreach($products as $prod)
                        <option value="{{ $prod->items_id }}" {{ $productId == $prod->items_id ? 'selected' : '' }}>{{ substr($prod->name, 0, 25) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold small">Customer</label>
                <select class="form-select form-select-sm" id="customerFilter" onchange="updateFilters()">
                    <option value="">All Customers</option>
                    @foreach($customers as $cust)
                        <option value="{{ $cust->customer_id }}" {{ $customerId == $cust->customer_id ? 'selected' : '' }}>{{ substr($cust->first_name . ' ' . $cust->last_name, 0, 20) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-outline-secondary btn-sm w-100" onclick="resetFilters()">Reset</button>
            </div>
        </div>
    </div>

    <!-- 1. Top KPI Cards -->
    <div class="row mb-3 g-3">
        <div class="col-md-3">
            <div class="kpi-card">
                <div class="kpi-icon">📈</div>
                <div class="kpi-label">Sales Performance (Core KPI)</div>
                <div class="kpi-value">Nu. {{ number_format($salesInPeriod, 2) }}</div>
                <div class="kpi-trend trend-{{ $revenueTrend }}">
                    @if($revenueTrend === 'up') ↑ {{ number_format($salesInPeriod - 0, 2) }} up @elseif($revenueTrend === 'down') ↓ Down @else → Flat @endif
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="kpi-card">
                <div class="kpi-icon">📦</div>
                <div class="kpi-label">Total Orders</div>
                <div class="kpi-value">{{ number_format($orderCount) }}</div>
                <div class="kpi-subtext">{{ number_format($deliveredOrders) }} delivered • {{ number_format($cancelledOrders) }} cancelled</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="kpi-card">
                <div class="kpi-icon">💵</div>
                <div class="kpi-label">Average Order Value</div>
                <div class="kpi-value">Nu. {{ number_format($orderCount > 0 ? $salesInPeriod / $orderCount : 0, 2) }}</div>
                <div class="kpi-subtext">Based on period total</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="kpi-card">
                <div class="kpi-icon">👥</div>
                <div class="kpi-label">Total Customers</div>
                <div class="kpi-value">{{ number_format($newCustomers + $returningCustomers) }}</div>
                <div class="kpi-subtext">{{ number_format($newCustomers) }} new • {{ number_format($returningCustomers) }} returning</div>
            </div>
        </div>
    </div>

    <!-- 2. Charts Row -->
    <div class="row mb-3 g-3">
        <div class="col-md-7">
            <div class="chart-container">
                <div class="chart-title">Sales Over Time <span class="period">({{ $selectedPeriodLabel }})</span></div>
                <canvas id="salesTrendChart" height="70"></canvas>
            </div>
        </div>
        <div class="col-md-5">
            <div class="chart-container">
                <div class="chart-title">Revenue by Category (Pie Chart)</div>
                <canvas id="revenueByCategoryChart" height="70"></canvas>
            </div>
        </div>
    </div>

    <!-- 3. Product Performance Section -->
    <h6 class="section-heading">Product Performance (Top / Least / Out of Stock)</h6>
    <div class="row mb-3 g-3">
        <div class="col-md-4">
            <div class="chart-container">
                <div class="chart-title">Top-Selling</div>
                @forelse($topSellingProducts as $product)
                    <div class="product-row">
                        <div>
                            <strong style="font-size: 0.9rem;">{{ substr($product->name, 0, 25) }}</strong>
                            <br><small class="text-muted">Sold: {{ $product->sold }}</small>
                        </div>
                        <span class="badge bg-success">{{ number_format($product->revenue, 0) }}</span>
                    </div>
                @empty
                    <p class="text-muted small">No data</p>
                @endforelse
            </div>
        </div>
        <div class="col-md-4">
            <div class="chart-container">
                <div class="chart-title">Least-Selling</div>
                @forelse($leastSellingProducts as $product)
                    <div class="product-row">
                        <div>
                            <strong style="font-size: 0.9rem;">{{ substr($product->name, 0, 25) }}</strong>
                            <br><small class="text-muted">Sold: {{ $product->sold }}</small>
                        </div>
                        <span class="badge bg-warning">{{ number_format($product->revenue, 0) }}</span>
                    </div>
                @empty
                    <p class="text-muted small">No data</p>
                @endforelse
            </div>
        </div>
        <div class="col-md-4">
            <div class="chart-container">
                <div class="chart-title">Out of Stock</div>
                @forelse($outOfStockProducts as $product)
                    <div class="product-row">
                        <div>
                            <strong style="font-size: 0.9rem;">{{ substr($product->name, 0, 25) }}</strong>
                            <br><small class="text-muted">Qty: {{ $product->quantity }}</small>
                        </div>
                        <span class="badge bg-danger">OUT</span>
                    </div>
                @empty
                    <p class="text-success small">✓ All in stock</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- 4. Customer Insights -->
    <h6 class="section-heading">Customer Insights</h6>
    <div class="row mb-3 g-3">
        <div class="col-md-6">
            <div class="chart-container">
                <div class="chart-title">Top Customers by Spending (2022)</div>
                <table class="chart-table w-100">
                    <thead>
                        <tr>
                            <th>Customer Name</th>
                            <th class="text-end">Spend</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topCustomers as $customer)
                            <tr>
                                <td style="font-size: 0.9rem;">{{ substr($customer->customer_name, 0, 25) }}</td>
                                <td class="text-end" style="font-size: 0.9rem;">Nu. {{ number_format($customer->spend, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="text-muted text-center">No customer data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="col-md-6">
            <div class="chart-container">
                <div class="chart-title">Customer Insights Dashboard (CLV / Data)</div>
                <div class="row g-2">
                    <div class="col-6">
                        <div style="padding: 12px; background: #f8f9fa; border-radius: 6px;">
                            <small class="text-muted">Active Users</small>
                            <div class="h5">{{ number_format($activeUsers) }}</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div style="padding: 12px; background: #f8f9fa; border-radius: 6px;">
                            <small class="text-muted">Inactive Users</small>
                            <div class="h5">{{ number_format($inactiveUsers) }}</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div style="padding: 12px; background: #f8f9fa; border-radius: 6px;">
                            <small class="text-muted">Avg CLV</small>
                            <div class="h5">Nu. {{ number_format($customerLifetimeValue, 0) }}</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div style="padding: 12px; background: #f8f9fa; border-radius: 6px;">
                            <small class="text-muted">New This Period</small>
                            <div class="h5">{{ number_format($newCustomers) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 5. Revenue Breakdown -->
    <h6 class="section-heading">Revenue Breakdown</h6>
    <div class="row mb-3 g-3">
        <div class="col-md-4">
            <div class="chart-container">
                <div class="chart-title">Financial Summary</div>
                <div class="mb-3">
                    <small class="text-muted d-block mb-2">Total Revenue This Period</small>
                    <div class="h4" style="color: #28a745;">Nu. {{ number_format($salesInPeriod, 2) }}</div>
                </div>
                <div class="mb-3">
                    <small class="text-muted d-block mb-2">Discounts Applied</small>
                    <div class="h5">{{ number_format($discountsApplied) }}</div>
                </div>
                <div>
                    <small class="text-muted d-block mb-2">Est. Profit</small>
                    <div class="h5" style="color: #d29a61;">Nu. {{ number_format($estimatedProfit, 2) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="chart-container">
                <div class="chart-title">Revenue by Category (Bar Chart)</div>
                <canvas id="revenueByCategoryBarChart" height="60"></canvas>
            </div>
        </div>
    </div>

    <!-- 6. Order Analysis -->
    <h6 class="section-heading">Order Analysis</h6>
    <div class="row mb-3 g-3">
        <div class="col-md-5">
            <div class="chart-container">
                <div class="chart-title">Order Status Breakdown</div>
                <div class="row g-2">
                    <div class="col-6">
                        <div style="padding: 15px; background: #f8f9fa; border-radius: 6px; text-align: center;">
                            <div style="font-size: 1.8rem; font-weight: 700; color: #28a745;">{{ number_format($deliveredOrders) }}</div>
                            <small class="text-muted">Delivered</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div style="padding: 15px; background: #f8f9fa; border-radius: 6px; text-align: center;">
                            <div style="font-size: 1.8rem; font-weight: 700; color: #ffc107;">{{ number_format($pendingOrders) }}</div>
                            <small class="text-muted">Pending</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div style="padding: 15px; background: #f8f9fa; border-radius: 6px; text-align: center;">
                            <div style="font-size: 1.8rem; font-weight: 700; color: #dc3545;">{{ number_format($cancelledOrders) }}</div>
                            <small class="text-muted">Cancelled</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div style="padding: 15px; background: #f8f9fa; border-radius: 6px; text-align: center;">
                            <div style="font-size: 1.8rem; font-weight: 700; color: #6c757d;">{{ number_format($highReturnRate, 1) }}%</div>
                            <small class="text-muted">Return Rate</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-7">
            <div class="chart-container">
                <div class="chart-title">Product Order Status (Stacked Bar)</div>
                <canvas id="productOrderStatusChart" height="80"></canvas>
            </div>
        </div>
    </div>

    <!-- 7. Reviews & Ratings -->
    <h6 class="section-heading">Reviews & Ratings</h6>
    <div class="row mb-3 g-3">
        <div class="col-md-6">
            <div class="chart-container">
                <div class="chart-title">Low-Rated Products (⚠️ Action Needed)</div>
                @forelse($lowRatedProducts as $product)
                    <div class="product-row">
                        <div>
                            <strong style="font-size: 0.9rem;">{{ substr($product->name, 0, 25) }}</strong>
                            <br><small class="text-muted">{{ $product->review_count }} reviews</small>
                        </div>
                        <span class="badge bg-danger">⭐ {{ number_format($product->avg_rating, 1) }}/5</span>
                    </div>
                @empty
                    <p class="text-success small">✓ No low-rated products</p>
                @endforelse
            </div>
        </div>
        <div class="col-md-6">
            <div class="chart-container">
                <div class="chart-title">Top Complaints (Last Reviews)</div>
                @forelse($commonComplaints as $complaint)
                    <div class="product-row">
                        <div>
                            <strong style="font-size: 0.9rem;">{{ substr($complaint->item_name, 0, 20) }}</strong>
                            <br><small class="text-muted">by {{ substr($complaint->customer_name, 0, 15) }}</small>
                        </div>
                        <span class="badge bg-warning">⭐ {{ $complaint->rating }}/5</span>
                    </div>
                @empty
                    <p class="text-success small">✓ No complaints</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- 8. Alerts / System Warnings -->
    <h6 class="section-heading">Alerts / System Warnings</h6>
    <div class="row g-3">
        <div class="col-md-4">
            @if($lowStockAlerts > 0)
                <div class="alert-box alert-warning">
                    <strong>📦 Stock Alert</strong><br>
                    <small>{{ $lowStockAlerts }} products out of stock</small>
                </div>
            @else
                <div class="alert-box alert-success">
                    <strong>✓ Stock OK</strong><br>
                    <small>All products in stock</small>
                </div>
            @endif
        </div>
        <div class="col-md-4">
            @if($salesDrop)
                <div class="alert-box alert-danger">
                    <strong>📉 Sales Drop</strong><br>
                    <small>Lower than previous period</small>
                </div>
            @else
                <div class="alert-box alert-success">
                    <strong>✓ Sales OK</strong><br>
                    <small>Trending upward</small>
                </div>
            @endif
        </div>
        <div class="col-md-4">
            @if($highReturnRate > 10)
                <div class="alert-box alert-danger">
                    <strong>🔄 High Returns</strong><br>
                    <small>{{ number_format($highReturnRate, 1) }}% cancellation rate</small>
                </div>
            @else
                <div class="alert-box alert-success">
                    <strong>✓ Return Rate OK</strong><br>
                    <small>{{ number_format($highReturnRate, 1) }}% (healthy)</small>
                </div>
            @endif
        </div>
    </div>

    <!-- 9. Advanced Filters & Quick Actions -->
    <h6 class="section-heading mt-4">Advanced Filters & Quick Actions</h6>
    <div class="row g-3">
        <div class="col-md-6">
            <div class="chart-container">
                <div class="chart-title">Quick Actions</div>
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.products') }}" class="btn btn-outline-warning">🛒 Manage Products</a>
                    <a href="{{ route('admin.orders') }}" class="btn btn-outline-success">📦 View Orders</a>
                    <a href="{{ route('admin.users') }}" class="btn btn-outline-info">👥 Manage Users</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
    function updateFilters() {
        const period = document.getElementById('periodFilter').value;
        const category = document.getElementById('categoryFilter').value;
        const product = document.getElementById('productFilter').value;
        const customer = document.getElementById('customerFilter').value;

        const params = new URLSearchParams();
        params.append('period', period);
        if (category) params.append('category_id', category);
        if (product) params.append('product_id', product);
        if (customer) params.append('customer_id', customer);

        window.location.href = '{{ route("admin.reports") }}?' + params.toString();
    }

    function resetFilters() {
        window.location.href = '{{ route("admin.reports") }}?period=month';
    }

    // Sales Trend Chart
    const salesTrendCtx = document.getElementById('salesTrendChart').getContext('2d');
    new Chart(salesTrendCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($salesTrendLabels) !!},
            datasets: [{
                label: 'Sales (Nu.)',
                data: {!! json_encode($salesTrendData) !!},
                borderColor: '#d29a61',
                backgroundColor: 'rgba(210, 154, 97, 0.1)',
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#d29a61',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { callback: function(v) { return 'Nu. ' + v.toLocaleString(); } }
                }
            }
        }
    });

    // Revenue by Category Pie Chart
    const revenueByCategoryCtx = document.getElementById('revenueByCategoryChart').getContext('2d');
    new Chart(revenueByCategoryCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($revenueByCategory->pluck('category_name')->toArray()) !!},
            datasets: [{
                data: {!! json_encode($revenueByCategory->pluck('revenue')->toArray()) !!},
                backgroundColor: ['#d29a61', '#4a2f23', '#8b5a3c', '#c47a3c', '#6c4423', '#a0624d', '#7a5844', '#9b6b4d', '#5c3d2e', '#b88058'],
                borderColor: '#fff',
                borderWidth: 2
            }]
        },
        options: { responsive: true, maintainAspectRatio: true, plugins: { legend: { position: 'bottom' } } }
    });

    // Revenue by Category Bar Chart
    const revenueByCategoryBarCtx = document.getElementById('revenueByCategoryBarChart').getContext('2d');
    new Chart(revenueByCategoryBarCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($revenueByCategory->pluck('category_name')->toArray()) !!},
            datasets: [{
                label: 'Revenue (Nu.)',
                data: {!! json_encode($revenueByCategory->pluck('revenue')->toArray()) !!},
                backgroundColor: '#d29a61',
                borderColor: '#a0624d',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: { legend: { display: true } },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { callback: function(v) { return 'Nu. ' + v.toLocaleString(); } }
                }
            }
        }
    });

    // Product Order Status Chart
    const productOrderStatusCtx = document.getElementById('productOrderStatusChart').getContext('2d');
    new Chart(productOrderStatusCtx, {
        type: 'bar',
        data: {
            labels: ['Delivered', 'Pending', 'Cancelled'],
            datasets: [{
                label: 'Orders',
                data: [{!! $deliveredOrders !!}, {!! $pendingOrders !!}, {!! $cancelledOrders !!}],
                backgroundColor: ['#28a745', '#ffc107', '#dc3545'],
                borderColor: ['#1e7e34', '#e0a800', '#bd2130'],
                borderWidth: 1
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: true,
            plugins: { legend: { display: true } },
            scales: { x: { beginAtZero: true } }
        }
    });
</script>
@endsection
