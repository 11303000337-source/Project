@extends('layouts.admin')

@section('title', 'Admin - Products')

@section('content')
<div class="container-fluid">
    <style>
        .quick-action-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            width: 100%;
            min-height: 58px;
            padding: 12px 14px;
            border: 1px solid #e3e0ff;
            border-radius: 12px;
            background: linear-gradient(180deg, #ffffff 0%, #fafaff 100%);
            color: inherit;
            text-decoration: none;
            box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
            transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease;
        }

        .quick-action-card:hover {
            transform: translateY(-1px);
            border-color: #cfc9ff;
            box-shadow: 0 8px 20px rgba(16, 24, 40, 0.08);
            text-decoration: none;
            color: inherit;
        }

        .quick-action-icon {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: #f2efff;
            color: #6d5efc;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 auto;
        }

        .quick-action-copy {
            display: flex;
            flex-direction: column;
            gap: 2px;
            min-width: 0;
            flex: 1 1 auto;
        }

        .quick-action-title {
            font-size: 0.86rem;
            font-weight: 700;
            color: #344054;
            line-height: 1.1;
        }

        .quick-action-subtitle {
            font-size: 0.68rem;
            color: #98a2b3;
            line-height: 1.2;
        }

        .quick-action-arrow {
            color: #98a2b3;
            font-size: 1rem;
            flex: 0 0 auto;
        }

        .products-panel {
            border: 1px solid #e7eaf3;
            border-radius: 16px;
            background: #fff;
            overflow: hidden;
            box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
        }

        .products-panel .table {
            margin-bottom: 0;
        }

        .products-panel thead th {
            font-size: 0.74rem;
            font-weight: 700;
            color: #667085;
            border-bottom: 1px solid #eef1f6;
            padding: 14px 16px;
            background: #fafbff;
        }

        .products-panel tbody td {
            padding: 14px 16px;
            vertical-align: middle;
            border-top: 1px solid #eef1f6;
            font-size: 0.9rem;
        }

        .products-panel tbody tr:hover {
            background: #fcfcff;
        }

        .product-thumb {
            width: 42px;
            height: 54px;
            border-radius: 10px;
            overflow: hidden;
            flex: 0 0 auto;
            background: #f4f6fb;
            border: 1px solid #e7eaf3;
        }

        .product-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-name {
            font-weight: 700;
            color: #101828;
            line-height: 1.15;
        }

        .product-meta,
        .seller-meta {
            font-size: 0.76rem;
            color: #98a2b3;
        }

        .seller-name {
            font-weight: 600;
            color: #344054;
            line-height: 1.2;
        }

        .status-pill {
            border-radius: 999px;
            padding: 0.32rem 0.7rem;
            font-size: 0.74rem;
            font-weight: 700;
        }

        .action-stack {
            display: flex;
            align-items: center;
            gap: 8px;
            justify-content: flex-end;
        }

        .action-menu-btn {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
        }
    </style>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Products</h5>
        <div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-secondary">Back</a>
        </div>
    </div>

    @php
        $totalProducts = is_countable($products) ? count($products) : (method_exists($products, 'count') ? $products->count() : 0);
        $pendingCount = 0;
        foreach($products as $pp){
            $status = strtolower((string) data_get($pp, 'status', ''));
            if ($status === 'pending') $pendingCount++;
        }
        $totalSellers = $totalSellers ?? '—';
    @endphp

    <!-- Summary cards -->
    <div class="row g-3 mb-3">
        <div class="col-6 col-md-4">
            <div class="card p-3">
                <div class="small text-muted">Total Products</div>
                <div class="h4 mb-0">{{ $totalProducts }}</div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="card p-3">
                <div class="small text-muted">Pending Verification</div>
                <div class="h4 mb-0">{{ $pendingCount }}</div>
            </div>
        </div>
    </div>

    <!-- Quick Actions (full width, under summary) -->
    <div class="mb-3">
        <h6 class="mb-3">Quick Action</h6>
        <div class="row g-2 justify-content-start">
            <div class="col-12 col-sm-9 col-md-7 col-lg-5 col-xl-4">
                <a href="{{ route('admin.categories.index') }}" class="quick-action-card">
                    <span class="quick-action-icon">
                        <i class="bi bi-tags"></i>
                    </span>
                    <span class="quick-action-copy">
                        <span class="quick-action-title">Add Category</span>
                        <span class="quick-action-subtitle">Create new product categories</span>
                    </span>
                    <i class="bi bi-chevron-right quick-action-arrow"></i>
                </a>
            </div>
            <div class="col-12 col-sm-9 col-md-7 col-lg-5 col-xl-4">
                <a href="{{ route('admin.products.pending') }}" class="quick-action-card">
                    <span class="quick-action-icon">
                        <i class="bi bi-cart3"></i>
                    </span>
                    <span class="quick-action-copy">
                        <span class="quick-action-title">Verify Pending</span>
                        <span class="quick-action-subtitle">Review products waiting for verification</span>
                    </span>
                    <i class="bi bi-chevron-right quick-action-arrow"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12">
            <div class="products-panel">
                <div class="d-flex justify-content-between align-items-center px-3 py-3 border-bottom" style="border-color:#eef1f6 !important;">
                    <div class="d-flex flex-column flex-md-row align-items-md-center gap-2">
                        <form method="GET" class="d-flex align-items-center gap-2" style="max-width: 420px; width: 100%;">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                                <input type="text" name="search" value="{{ $search ?? request('search') }}" class="form-control" placeholder="Search products...">
                            </div>
                            <button type="submit" class="btn btn-sm btn-primary">Search</button>
                            @if(!empty($search))
                                <a href="{{ route('admin.products') }}" class="btn btn-sm btn-outline-secondary">Clear</a>
                            @endif
                        </form>
                        @if(!empty($search))
                            <div class="small text-muted">Search result for "{{ $search }}"</div>
                        @else
                            <div class="small text-muted">Browse all product listings here</div>
                        @endif
                    </div>
                    <div class="small text-muted">Showing {{ count($products) }} products</div>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th style="min-width: 280px;">Product</th>
                                <th style="min-width: 180px;">Seller</th>
                                <th style="min-width: 120px;">Price</th>
                                <th style="min-width: 120px;">Date Added</th>
                                <th style="min-width: 120px;">Status</th>
                                <th class="text-end" style="min-width: 180px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($products as $p)
                            @php
                                $productId = $p->items_id ?? $p->id ?? null;
                                $productJson = json_encode([
                                    'id' => $productId,
                                    'name' => $p->name ?? 'Unnamed',
                                    'description' => $p->description ?? '',
                                    'price' => $p->price ?? ($p->unit_price ?? 0),
                                    'image' => $p->image ?? null,
                                    'seller' => $p->seller_name ?? '',
                                    'created_at' => $p->created_at ?? null,
                                    'status' => $p->status ?? 'unknown',
                                ]);
                                $statusValue = strtolower((string) ($p->status ?? 'unknown'));
                                $statusClass = $statusValue === 'pending' ? 'bg-warning text-dark' : (($statusValue === 'approved' || $statusValue === 'verified') ? 'bg-success' : (($statusValue === 'rejected') ? 'bg-danger' : 'bg-secondary'));
                            @endphp
                            <tr class="product-item" data-product='{!! $productJson !!}'>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="product-thumb" style="cursor: default;">
                                            @if(!empty($p->image))
                                                <img src="{{ $p->image }}" alt="{{ $p->name ?? 'Product' }}">
                                            @else
                                                <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">
                                                    <i class="bi bi-image"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="product-name">{{ $p->name ?? 'Unnamed Product' }}</div>
                                            <div class="product-meta">ID: {{ $productId }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="seller-name">{{ !empty($p->seller_name) ? $p->seller_name : 'Unknown Seller' }}</div>
                                    <div class="seller-meta">{{ !empty($p->seller_id) ? 'ID: ' . $p->seller_id : '-' }}</div>
                                </td>
                                <td>
                                    <div class="fw-bold">Nu. {{ number_format($p->price ?? ($p->unit_price ?? 0), 2) }}</div>
                                </td>
                                <td>
                                    <div>{{ \Carbon\Carbon::parse($p->created_at ?? now())->format('d/m/Y') }}</div>
                                    <div class="small text-muted">{{ \Carbon\Carbon::parse($p->created_at ?? now())->diffForHumans() }}</div>
                                </td>
                                <td>
                                    <span class="badge status-pill {{ $statusClass }}">{{ ucfirst($statusValue) }}</span>
                                </td>
                                <td>
                                    <div class="action-stack">
                                        <a href="{{ route('admin.product.verify', ['itemId' => $productId]) }}" class="btn btn-sm btn-outline-primary">View &amp; Verify</a>
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-light border action-menu-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                                <li><button type="button" class="dropdown-item js-open-product">View Details</button></li>
                                                <li><a class="dropdown-item" href="{{ route('admin.product.verify', ['itemId' => $productId]) }}">View Images</a></li>
                                                <li><a class="dropdown-item" href="{{ route('admin.product.edit', ['itemId' => $productId]) }}">Edit Product</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

<!-- Centered product detail modal -->
<div class="modal fade" id="productDetailModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content">
      <div class="modal-body p-4">
        <div class="row g-3">
                                        <div class="col-12">
                        <h3 id="modalTitle">Product Title</h3>
                        <div id="modalPrice" class="text-muted mb-3">Nu. 0.00</div>
                        <div id="modalStatus" class="mb-3"><span class="badge bg-secondary">Status</span></div>
                        <p id="modalDesc" class="text-muted">Product description</p>
                        <div class="row g-2 mt-3">
                            <div class="col-6 col-md-4">
                                <div class="input-group">
                                    <button class="btn btn-outline-secondary btn-sm" type="button" id="qtyMinus">-</button>
                                    <input type="number" id="cartQty" class="form-control form-control-sm text-center" value="1" min="1" style="max-width:80px;">
                                    <button class="btn btn-outline-secondary btn-sm" type="button" id="qtyPlus">+</button>
                                </div>
                            </div>
                            <div class="col-6 col-md-8 d-flex gap-2">
                                <button id="modalAddToCart" class="btn btn-success">Add to Cart <i class="bi bi-cart3 ms-1"></i></button>
                                <a href="#" id="modalEdit" class="btn btn-primary">Edit Product</a>
                                <a href="#" id="modalVerify" class="btn btn-outline-success">Verify</a>
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
        </div>
      </div>
    </div>
  </div>
</div>

    <script>
        (function(){
            function safeParse(s){ try{ return JSON.parse(s); }catch(e){ return null; } }
            document.querySelectorAll('.product-item').forEach(function(el){
                el.addEventListener('click', function(e){
                    if (e.target.closest('a, button, form, .dropdown-menu, .product-thumb, img')) return;
                    e.preventDefault();
                    var data = el.getAttribute('data-product');
                    var p = safeParse(data);
                    if(!p) return;
                    // populate centered modal (preview removed)
                    document.getElementById('modalTitle').textContent = p.name || 'Unnamed';
                    document.getElementById('modalPrice').textContent = p.price ? ('Nu. ' + parseFloat(p.price).toFixed(2)) : '';
                    document.getElementById('modalDesc').textContent = p.description || '';
                    var statusEl = document.getElementById('modalStatus'); statusEl.innerHTML = '';
                    if(p.status){
                        var badge = document.createElement('span');
                        badge.className = 'badge ' + (p.status === 'verified' ? 'bg-success' : (p.status === 'pending' ? 'bg-warning text-dark' : 'bg-secondary'));
                        badge.textContent = p.status.charAt(0).toUpperCase() + p.status.slice(1);
                        statusEl.appendChild(badge);
                    }
                    document.getElementById('modalEdit').setAttribute('href', '/admin/product/edit/' + (p.id || ''));
                    document.getElementById('modalVerify').setAttribute('href', '/admin/product/verify/' + (p.id || ''));
                    // store current product id on detail modal for later actions
                    try{ modalEl.dataset.currentProductId = p.id || ''; }catch(e){}
                    try{
                        var modalEl = document.getElementById('productDetailModal');
                        var bsModal = new bootstrap.Modal(modalEl, { backdrop: true });
                        bsModal.show();
                    }catch(err){ console.warn('Bootstrap modal not available', err); }
                });
            });

            document.querySelectorAll('.js-open-product').forEach(function(btn){
                btn.addEventListener('click', function(e){
                    e.preventDefault();
                    var row = btn.closest('.product-item');
                    if (row) {
                        row.dispatchEvent(new MouseEvent('click', { bubbles: true, cancelable: true }));
                    }
                });
            });
        })();
    </script>

    <script>
        (function(){
            var verifyBtn = document.getElementById('modalVerify');
            var verifyModalEl = document.getElementById('verifyActionModal');
            var verifyBs = null;
            try{ verifyBs = new bootstrap.Modal(verifyModalEl); }catch(e){}

            function getCsrf(){ var m = document.querySelector('meta[name="csrf-token"]'); return m?m.getAttribute('content') : '' }

            if(verifyBtn){
                verifyBtn.addEventListener('click', function(e){
                    e.preventDefault();
                    var detailEl = document.getElementById('productDetailModal');
                    var id = detailEl && detailEl.dataset ? detailEl.dataset.currentProductId : null;
                    var title = document.getElementById('modalTitle').textContent || '';
                    document.getElementById('verifyProductTitle').textContent = title;
                    // show verify modal
                    try{ if(verifyBs) verifyBs.show(); }catch(err){ console.warn(err); }
                    // store id on verify modal
                    try{ verifyModalEl.dataset.productId = id || ''; }catch(e){}
                });
            }

            // action handlers
            var approve = document.getElementById('verifyApprove');
            var reject = document.getElementById('verifyReject');
            var edit = document.getElementById('verifyEdit');
            function postAction(url){
                var token = getCsrf();
                return fetch(url, { method: 'POST', headers: { 'X-CSRF-TOKEN': token, 'Accept':'application/json', 'Content-Type':'application/json' }, body: JSON.stringify({}) });
            }

            if(approve){ approve.addEventListener('click', function(){
                var id = verifyModalEl.dataset.productId; if(!id) return;
                postAction('/admin/product/verify/'+id).then(function(res){ if(res.ok){ if(verifyBs) verifyBs.hide(); var tb = document.querySelector('#cartToast .toast-body'); if(tb){ tb.textContent = 'Product approved'; var t = new bootstrap.Toast(document.getElementById('cartToast')); t.show(); } var detail = document.getElementById('productDetailModal'); if(detail) { try{ bootstrap.Modal.getInstance(detail).hide(); }catch(e){} } } }).catch(console.error);
            }); }

            if(reject){ reject.addEventListener('click', function(){
                var id = verifyModalEl.dataset.productId; if(!id) return;
                postAction('/admin/product/reject/'+id).then(function(res){ if(res.ok){ if(verifyBs) verifyBs.hide(); var tb = document.querySelector('#cartToast .toast-body'); if(tb){ tb.textContent = 'Product rejected'; var t = new bootstrap.Toast(document.getElementById('cartToast')); t.show(); } var detail = document.getElementById('productDetailModal'); if(detail) { try{ bootstrap.Modal.getInstance(detail).hide(); }catch(e){} } } }).catch(console.error);
            }); }

            if(edit){ edit.addEventListener('click', function(){
                var id = verifyModalEl.dataset.productId; if(!id) return; window.location.href = '/admin/product/edit/'+id;
            }); }
        })();
    </script>

<!-- Toast for cart actions -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index:11000">
    <div id="cartToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">Added to cart</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<script>
        (function(){
                // cart helpers
                function getCart(){ try{ return JSON.parse(localStorage.getItem('admin_cart')||'[]'); }catch(e){ return []; } }
                function saveCart(c){ localStorage.setItem('admin_cart', JSON.stringify(c)); }
                function addToCart(item){ var c = getCart(); var exists = c.find(x=>x.id==item.id); if(exists){ exists.qty = (exists.qty||0) + (item.qty||1); } else { c.push(item); } saveCart(c); }

                var toastEl = document.getElementById('cartToast');
                var toastInstance = null; try{ toastInstance = new bootstrap.Toast(toastEl); }catch(e){}

                var plus = document.getElementById('qtyPlus'); if(plus) plus.addEventListener('click', function(){ var q = document.getElementById('cartQty'); q.value = parseInt(q.value||1)+1; });
                var minus = document.getElementById('qtyMinus'); if(minus) minus.addEventListener('click', function(){ var q = document.getElementById('cartQty'); q.value = Math.max(1, parseInt(q.value||1)-1); });

                var addBtn = document.getElementById('modalAddToCart');
                if(addBtn) addBtn.addEventListener('click', function(e){
                        var title = document.getElementById('modalTitle').textContent;
                        var priceText = document.getElementById('modalPrice').textContent.replace(/[^0-9.]/g,'');
                        var price = parseFloat(priceText) || 0;
                        var qty = parseInt(document.getElementById('cartQty').value||1);
                        var href = document.getElementById('modalEdit').getAttribute('href') || '';
                        var match = href.match(/\/(\d+)(?:$|\/)/);
                        var idVal = match ? match[1] : null;
                        if(!idVal){
                                var items = document.querySelectorAll('.product-item');
                                var found = null;
                                items.forEach(function(it){ try{ var d = JSON.parse(it.getAttribute('data-product')||'null'); if(d && d.name==title) found = d; }catch(e){} });
                                idVal = found ? found.id : null;
                        }
                        addToCart({ id: idVal, name: title, price: price, qty: qty });
                        if(toastInstance) { document.querySelector('#cartToast .toast-body').textContent = qty + ' × ' + title + ' added to cart'; toastInstance.show(); }
                });
        })();
</script>
@endsection
