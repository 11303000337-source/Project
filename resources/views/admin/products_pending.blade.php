@extends('layouts.admin')

@section('title', 'Admin - Pending Products')

@section('content')
<div class="container-fluid">
    @php
        $normalizeImageUrl = function($img){
            if(!$img) return null;
            $img = str_replace('\\','/',$img);
            if(preg_match('#^https?://#', $img)) return $img;
            if(strpos($img, '/storage/') === 0) return asset(ltrim($img, '/'));
            if(strpos($img, 'storage/') === 0) return asset($img);
            if(strpos($img, 'public/') === 0) return asset('storage/' . ltrim(substr($img, 7), '/'));
            return asset('storage/' . ltrim($img, '/'));
        };
    @endphp
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Pending Products</h5>
        <div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-secondary">Back</a>
        </div>
    </div>

    <div class="card mb-3 p-3">
        <div class="d-flex gap-3 mb-3">
            <input class="form-control" placeholder="Search products..." id="pendingSearch">
            @php $currentStatus = request()->query('status', 'pending'); @endphp
            <select class="form-select" id="pendingFilter" style="max-width:200px;">
                <option value="all" @if($currentStatus==='all') selected @endif>All</option>
                <option value="pending" @if($currentStatus==='pending') selected @endif>Pending</option>
                <option value="approved" @if($currentStatus==='approved') selected @endif>Approved</option>
                <option value="rejected" @if($currentStatus==='rejected') selected @endif>Rejected</option>
            </select>
        </div>

        <div class="row g-3">
            @foreach($products as $p)
                @php
                    // build image list if available and normalize
                    $images = [];
                    if(!empty($p->images)){
                        $decoded = @json_decode($p->images, true);
                        if(is_array($decoded)) $images = $decoded;
                        else $images = explode(',', $p->images);
                    } elseif(!empty($p->image)){
                        $images = [$p->image];
                    }
                    $images = array_values(array_filter(array_map($normalizeImageUrl, $images)));
                    $video = $p->video_url ?? $p->video ?? null;
                    $productJson = json_encode([
                        'id' => $p->items_id ?? $p->id ?? null,
                        'name' => $p->name ?? 'Unnamed',
                        'description' => $p->description ?? '',
                        'price' => $p->price ?? ($p->unit_price ?? 0),
                        'images' => $images,
                        'video' => $video,
                        'category' => $p->category ?? $p->type ?? '',
                        'seller' => $p->seller_name ?? $p->seller ?? '',
                        'created_at' => $p->created_at ?? null,
                        'is_featured' => $p->is_featured ?? false,
                        'status' => $p->status ?? 'pending',
                    ]);
                @endphp
                <div class="col-12 col-md-6 col-lg-4">
                    @php
                        $status = strtolower($p->status ?? 'pending');
                        $badgeClass = $status === 'approved' ? 'bg-success' : ($status === 'rejected' ? 'bg-danger' : 'bg-warning text-dark');
                    @endphp
                    <div class="card h-100 position-relative" data-product='{{ $productJson }}' data-status="{{ $status }}">
                        @if(!empty($images[0]))
                            <a href="{{ route('admin.image.verify', ['itemId' => $p->items_id ?? $p->id ?? null, 'index' => 0]) }}">
                                <img src="{{ $images[0] }}" class="card-img-top" style="height:160px;object-fit:cover;border-top-left-radius:.5rem;border-top-right-radius:.5rem;">
                            </a>
                        @else
                            <div style="height:160px;background:#f5f7fb;border-top-left-radius:.5rem;border-top-right-radius:.5rem;"></div>
                        @endif
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="card-title mb-1">{{ $p->name ?? 'Unnamed' }}</h6>
                                    <div class="small text-muted">{{ $p->category ?? $p->type ?? '' }}</div>
                                </div>
                                <span class="badge {{ $badgeClass }}">{{ $status }}</span>
                            </div>
                            <div class="mt-3 d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-bold">${{ number_format($p->price ?? ($p->unit_price ?? 0), 2) }}</div>
                                    <div class="small text-muted">{{ $p->seller_name ?? $p->seller ?? '' }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer small text-muted">Submitted: {{ \Carbon\Carbon::parse($p->created_at ?? now())->format('d/m/Y') }}</div>

                        {{-- floating feature + cart / preview buttons --}}
                        @if(!empty($p->is_featured))
                            <form method="POST" action="{{ route('admin.items.unfeature', ['itemId' => $p->items_id]) }}" class="position-absolute" style="right:68px;top:12px;">
                                @csrf
                                <button type="submit" title="Unfeature" class="btn btn-warning" style="border-radius:50%;width:44px;height:44px;display:flex;align-items:center;justify-content:center;">
                                    <i class="bi bi-star-fill"></i>
                                </button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('admin.items.feature', ['itemId' => $p->items_id]) }}" class="position-absolute" style="right:68px;top:12px;">
                                @csrf
                                <button type="submit" title="Feature" class="btn btn-outline-secondary" style="border-radius:50%;width:44px;height:44px;display:flex;align-items:center;justify-content:center;">
                                    <i class="bi bi-star"></i>
                                </button>
                            </form>
                        @endif

                        {{-- floating cart / preview button --}}
                        <button class="btn btn-light position-absolute" style="right:12px;top:12px;border-radius:50%;width:44px;height:44px;display:flex;align-items:center;justify-content:center;" data-product='{{ $productJson }}'>
                            <i class="bi bi-cart3"></i>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Product detail modal (gallery, video, details, actions, checklist) -->
<div class="modal fade" id="pendingProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body p-4">
                <div class="row g-3">
                    <div class="col-md-8">
                        <h6 class="mb-2">Product Images</h6>
                        <div class="card mb-3">
                            <div class="card-body">
                                <div id="detailMainImage" style="height:360px;background:#f5f7fb;display:flex;align-items:center;justify-content:center;border-radius:8px;overflow:hidden;"></div>
                                <div class="mt-3 d-flex gap-2" id="detailThumbs"></div>
                            </div>
                        </div>

                        <div class="card mt-3">
                            <div class="card-body">
                                <h6>Product Video</h6>
                                <div id="detailVideo" style="background:#000;padding:12px;border-radius:8px;"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h5 id="detailTitle">Title</h5>
                                <div id="detailCategory" class="small text-muted mb-2"></div>
                                <div class="fw-bold mb-2" id="detailPrice"></div>
                                <hr>
                                <p id="detailDesc" class="small text-muted"></p>
                                <div class="small text-muted mb-3">Seller: <span id="detailSeller"></span></div>
                                <div class="mb-3">Submitted: <span id="detailSubmitted"></span></div>
                                <div class="mb-3">
                                    <a id="detailVerifyLink" class="btn btn-success w-100 mb-2" href="#">Verify Product</a>
                                    <button id="detailRejectBtn" class="btn btn-danger w-100">Reject Product</button>
                                </div>
                                <div class="card mt-2 p-2">
                                        <h6 class="small mb-2">Review Checklist</h6>
                                        <div class="form-check"><input class="form-check-input" type="checkbox" id="chk1"><label class="form-check-label small" for="chk1">All images submitted by seller</label></div>
                                        <div class="form-check"><input class="form-check-input" type="checkbox" id="chk2"><label class="form-check-label small" for="chk2">Video demonstrates product</label></div>
                                        <div class="form-check"><input class="form-check-input" type="checkbox" id="chk3"><label class="form-check-label small" for="chk3">Description is accurate</label></div>
                                        <div class="form-check"><input class="form-check-input" type="checkbox" id="chk4"><label class="form-check-label small" for="chk4">Price is reasonable</label></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Basic client-side search/filter for the pending page
    (function(){
        var search = document.getElementById('pendingSearch');
        var filter = document.getElementById('pendingFilter');
        function apply(){
            var q = (search.value||'').toLowerCase();
                var status = (filter.value||'').toLowerCase();
            document.querySelectorAll('.card.h-100').forEach(function(card){
                var title = (card.querySelector('.card-title')||{textContent:''}).textContent.toLowerCase();
                var cat = (card.querySelector('.small.text-muted')||{textContent:''}).textContent.toLowerCase();
                var show = true;
                if(q && !(title.indexOf(q) !== -1 || cat.indexOf(q) !== -1)) show = false;
                // prefer explicit data-status attribute when present
                var cardStatus = (card.dataset && card.dataset.status) ? card.dataset.status.toLowerCase() : ((card.querySelector('.badge')||{textContent:''}).textContent||'').toLowerCase();
                if(status && cardStatus !== status) show = false;
                card.closest('.col-12').style.display = show ? '' : 'none';
            });
        }
        if(search) search.addEventListener('input', apply);
        if(filter) filter.addEventListener('change', function(){
            // when user changes filter, reload page with status query so server can return matching items
            var v = (filter.value||'').toLowerCase();
            var url = new URL(window.location.href);
            url.searchParams.set('status', v || 'pending');
            window.location.href = url.toString();
        });
    })();
</script>
<script>
    // preview modal wiring
    (function(){
        var verifyImageBase = "{{ url('/admin/items') }}";
        function safeParse(s){ try{ return JSON.parse(s); }catch(e){ return null; } }
        var toastEl = document.getElementById('cartToast');
        var toastInstance = null; try{ toastInstance = new bootstrap.Toast(toastEl); }catch(e){}

        document.querySelectorAll('[data-product]').forEach(function(el){
            el.addEventListener('click', function(e){
                // avoid handling clicks on links inside the card (image anchors)
                if (e.target.closest('a')) return;
                e.preventDefault();
                var data = e.currentTarget.getAttribute('data-product');
                var p = safeParse(data);
                if(!p) return;
                // populate modal
                document.getElementById('detailTitle').textContent = p.name || 'Unnamed';
                document.getElementById('detailCategory').textContent = p.category || '';
                document.getElementById('detailPrice').textContent = p.price ? ('$' + parseFloat(p.price).toFixed(2)) : '';
                document.getElementById('detailDesc').textContent = p.description || '';
                document.getElementById('detailSeller').textContent = p.seller || '';
                document.getElementById('detailSubmitted').textContent = p.created_at ? new Date(p.created_at).toLocaleDateString('en-GB') : '';
                <!-- Styled cart box under search -->
                    <div class="mb-3">
                        <div class="p-3 rounded" style="background:#fff;border:1px solid #eef2f6;">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div>
                                    <strong>Cart</strong>
                                    <div class="small text-muted">Review items added</div>
                                </div>
                                <div class="text-end">
                                    <div class="small text-muted">Items: <span id="pendingCartCount">0</span></div>
                                    <div class="fw-bold" id="pendingCartTotal">$0.00</div>
                                </div>
                            </div>
                            <div id="pendingCartImages" class="d-flex gap-2" style="overflow-x:auto;padding-bottom:6px;"></div>
                            <div class="d-flex justify-content-end gap-2 mt-3">
                                <button id="pendingCartView" class="btn btn-sm btn-outline-secondary">View Cart</button>
                                <a href="{{ route('cart.guest') }}" class="btn btn-sm btn-primary">Checkout</a>
                            </div>
                        </div>
                    </div>

                // main image
                var main = document.getElementById('detailMainImage'); main.innerHTML = '';
                var thumbs = document.getElementById('detailThumbs'); thumbs.innerHTML = '';
                var imgs = p.images || [];
                if(imgs.length){
                    imgs.forEach(function(src,i){
                        var t = document.createElement('div'); t.style.width='64px'; t.style.height='64px'; t.style.borderRadius='8px'; t.style.overflow='hidden'; t.style.cursor='pointer'; t.style.border='2px solid transparent'; t.innerHTML = '<img src="'+src+'" style="width:100%;height:100%;object-fit:cover;">';
                        t.addEventListener('click', function(){
                            // open dedicated image verification page for this image
                            if(p && p.id) window.location.href = verifyImageBase + '/' + p.id + '/images/' + i + '/verify';
                        });
                        thumbs.appendChild(t);
                        if(i===0) main.innerHTML = '<img src="'+src+'" style="width:100%;height:100%;object-fit:cover;">';
                    });
                } else {
                    main.innerHTML = '';
                }

                // video
                var videoWrap = document.getElementById('detailVideo'); videoWrap.innerHTML = '';
                if(p.video){
                    var vid = document.createElement('video'); vid.src = p.video; vid.controls = true; vid.style.width = '100%'; vid.style.borderRadius='8px'; videoWrap.appendChild(vid);
                }

                // set verify link to product verify page
                var verifyBase = "{{ url('/admin/items') }}";
                var verifyLink = document.getElementById('detailVerifyLink');
                if(verifyLink){ verifyLink.href = verifyBase + '/' + (p.id || '') + '/verify'; }

                // store id
                var modalEl = document.getElementById('pendingProductModal'); modalEl.dataset.productId = p.id || '';

                // show modal
                try{ var bs = new bootstrap.Modal(modalEl); bs.show(); }catch(e){ console.warn(e); }
            });
        });

        // verify/reject buttons inside modal
        var verifyBtn = document.getElementById('detailVerifyBtn');
        var rejectBtn = document.getElementById('detailRejectBtn');
        function postReview(id, action){
            var token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            return fetch('/admin/product/review/'+id, { method:'POST', headers:{ 'X-CSRF-TOKEN': token, 'Content-Type':'application/json', 'Accept':'application/json' }, body: JSON.stringify({ action: action }) });
        }
        if(verifyBtn){ verifyBtn.addEventListener('click', function(){ var id = document.getElementById('pendingProductModal').dataset.productId; if(!id) return; postReview(id,'approve').then(r=>{ if(r.ok){ var bs = bootstrap.Modal.getInstance(document.getElementById('pendingProductModal')); if(bs) bs.hide(); if(toastInstance){ document.querySelector('#cartToast .toast-body').textContent = 'Product approved'; toastInstance.show(); } setTimeout(()=>location.reload(),700); } }).catch(console.error); }); }
        if(rejectBtn){ rejectBtn.addEventListener('click', function(){ var id = document.getElementById('pendingProductModal').dataset.productId; if(!id) return; postReview(id,'reject').then(r=>{ if(r.ok){ var bs = bootstrap.Modal.getInstance(document.getElementById('pendingProductModal')); if(bs) bs.hide(); if(toastInstance){ document.querySelector('#cartToast .toast-body').textContent = 'Product rejected'; toastInstance.show(); } setTimeout(()=>location.reload(),700); } }).catch(console.error); }); }
    })();
</script>
<script>
    // cart box population and interactions
    (function(){
        function getCart(){ try{ return JSON.parse(localStorage.getItem('admin_cart')||'[]'); }catch(e){ return []; } }
        function formatMoney(v){ return '$' + (parseFloat(v)||0).toFixed(2); }
        function renderCartBox(){
            var wrap = document.getElementById('pendingCartImages'); if(!wrap) return;
            wrap.innerHTML = '';
            var c = getCart();
            var count = c.reduce((s,i)=>s+(i.qty||0),0);
            var total = c.reduce((s,i)=>s+((parseFloat(i.price)||0)*(i.qty||1)),0);
            document.getElementById('pendingCartCount').textContent = count;
            var totalEl = document.getElementById('pendingCartTotal'); if(totalEl) totalEl.textContent = formatMoney(total);

            c.forEach(function(it){
                var box = document.createElement('div'); box.style.width='86px'; box.style.flex='0 0 auto'; box.style.textAlign='center';
                box.innerHTML = '<div style="width:86px;height:86px;border-radius:8px;overflow:hidden;background:#f5f7fb;display:flex;align-items:center;justify-content:center;border:1px solid #eef2f6;"><img src="'+(it.image||'/images/sample-product.jpg')+'" style="width:100%;height:100%;object-fit:cover"></div><div class="small mt-1">'+(it.name||'Item')+'</div>';
                box.style.cursor='pointer';
                box.addEventListener('click', function(){
                    // open detail modal for this cart item
                    var p = { id: it.id, name: it.name, description: it.description||'', price: it.price, images: [it.image], video: it.video||null, category: it.category||'', seller: it.seller||'', created_at: it.added_at||null };
                    // populate pendingProductModal fields (reuse modal population logic)
                    document.getElementById('detailTitle').textContent = p.name || 'Unnamed';
                    document.getElementById('detailCategory').textContent = p.category || '';
                    document.getElementById('detailPrice').textContent = p.price ? ( '$' + parseFloat(p.price).toFixed(2) ) : '';
                    document.getElementById('detailDesc').textContent = p.description || '';
                    document.getElementById('detailSeller').textContent = p.seller || '';
                    document.getElementById('detailSubmitted').textContent = p.created_at ? new Date(p.created_at).toLocaleDateString('en-GB') : '';
                    var main = document.getElementById('detailMainImage'); main.innerHTML = '';
                    var thumbs = document.getElementById('detailThumbs'); thumbs.innerHTML = '';
                    (p.images||[]).forEach(function(src,i){ var t=document.createElement('div'); t.style.width='64px'; t.style.height='64px'; t.style.borderRadius='8px'; t.style.overflow='hidden'; t.style.cursor='pointer'; t.style.border='2px solid transparent'; t.innerHTML='<img src="'+src+'" style="width:100%;height:100%;object-fit:cover">'; t.addEventListener('click', function(){ if(p && p.id) window.location.href = verifyImageBase + '/' + p.id + '/images/' + i + '/verify'; }); thumbs.appendChild(t); if(i===0) main.innerHTML='<img src="'+src+'" style="width:100%;height:100%;object-fit:cover">'; });
                    var videoWrap = document.getElementById('detailVideo'); videoWrap.innerHTML=''; if(p.video){ var vid=document.createElement('video'); vid.src=p.video; vid.controls=true; vid.style.width='100%'; vid.style.borderRadius='8px'; videoWrap.appendChild(vid); }
                    document.getElementById('pendingProductModal').dataset.productId = p.id || '';
                    try{ new bootstrap.Modal(document.getElementById('pendingProductModal')).show(); }catch(e){}
                });
                wrap.appendChild(box);
            });
        }
        // wire view cart button to existing cart modal
        var viewBtn = document.getElementById('pendingCartView'); if(viewBtn) viewBtn.addEventListener('click', function(){ try{ new bootstrap.Modal(document.getElementById('pendingCartModal')).show(); }catch(e){} });
        // initial render and update on storage changes
        renderCartBox(); window.addEventListener('storage', renderCartBox);
    })();
</script>
@endsection
