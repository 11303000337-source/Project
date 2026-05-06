@extends('layouts.admin')

@section('title', 'Verify Image')

@section('content')
<div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Verify Image</h5>
        <div>
            <a href="{{ route('admin.products.pending') }}" class="btn btn-sm btn-outline-secondary">Back to Pending</a>
            @if(!empty($item->items_id))
                <a href="{{ route('admin.product.edit', ['itemId' => $item->items_id]) }}" class="btn btn-sm btn-outline-primary ms-2">Edit Product</a>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-body">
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

                if(!empty($images) && is_array($images)){
                    $images = array_values(array_filter(array_map($normalizeImageUrl, $images)));
                } else {
                    $images = [];
                }
                if(!empty($current)){
                    $current = $normalizeImageUrl($current) ?: $current;
                }
                if(!empty($videoUrl)){
                    $videoUrl = $normalizeImageUrl($videoUrl) ?: $videoUrl;
                }
            @endphp
            <div class="row">
                <div class="col-md-8">
                    <div style="background:#000;padding:12px;border-radius:8px;">
                        @if($current)
                            @if(preg_match('/\.(mp4|webm|ogg)$/i', $current))
                                <video src="{{ $current }}" controls style="width:100%;height:auto;display:block;border-radius:6px;"></video>
                            @else
                                <img src="{{ $current }}" alt="Image" style="width:100%;height:auto;display:block;border-radius:6px;object-fit:contain;">
                            @endif
                        @else
                            <div class="text-center text-muted p-5">No image available</div>
                        @endif
                    </div>

                    

                    <style>
                        .iv-thumb{ width:72px;height:72px;overflow:hidden;border-radius:6px;border:2px solid transparent;display:inline-block;margin-right:8px; }
                        .iv-thumb img{ width:100%;height:100%;object-fit:cover }
                        .iv-thumb.selected{ border-color:#0d6efd; box-shadow: 0 0 0 3px rgba(13,110,253,0.12); }
                        .iv-thumbs-wrap{ display:flex; gap:8px; overflow-x:auto; padding-bottom:6px; }
                        .main-preview { background:#000;padding:12px;border-radius:8px; display:flex; align-items:center; justify-content:center; }
                        .main-preview img, .main-preview video{ max-width:100%; max-height:420px; border-radius:6px; }
                        .details-panel dt{ font-weight:600; }
                        .details-panel dd{ margin-left:0; }
                    </style>

                    <div class="mt-3 iv-thumbs-wrap" id="ivThumbs">
                        @foreach($images as $i => $img)
                            <div class="iv-thumb @if($i == $idx) selected @endif" data-index="{{ $i }}">
                                <a href="{{ url('/admin/items/'.$item->items_id.'/images/'.$i.'/verify') }}" style="display:block;width:100%;height:100%;">
                                    <img src="{{ $img }}" style="width:100%;height:100%;object-fit:cover;" />
                                </a>
                            </div>
                        @endforeach
                    </div>

                    <!-- Product Video block below thumbnails -->
                    @if(!empty($videoUrl))
                        <div class="card mt-3">
                            <div class="card-body">
                                <h6>Product Video</h6>
                                <div style="background:#000;padding:12px;border-radius:8px;">
                                    <video src="{{ $videoUrl }}" controls style="width:100%;height:auto;display:block;border-radius:6px;"></video>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm details-card mb-3">
                        <div class="card-body">
                            <h5 class="card-title mb-2">{{ $item->name ?? 'Unnamed' }}</h5>
                            <dl class="row details-panel small">
                                <dt class="col-5">Seller</dt>
                                <dd class="col-7">{{ $item->seller_name ?? '—' }}</dd>

                                @if(!empty($item->seller_email))
                                    <dt class="col-5">Email</dt>
                                    <dd class="col-7">{{ $item->seller_email }}</dd>
                                @endif

                                @if(!empty($item->seller_phone))
                                    <dt class="col-5">Phone</dt>
                                    <dd class="col-7">{{ $item->seller_phone }}</dd>
                                @endif

                                @if(!empty($item->category_name))
                                    <dt class="col-5">Category</dt>
                                    <dd class="col-7">{{ $item->category_name }}</dd>
                                @endif

                                @if(!empty($item->price))
                                    <dt class="col-5">Price</dt>
                                    <dd class="col-7">Nu. {{ number_format($item->price,2) }}</dd>
                                @endif

                                @if(!empty($item->condition))
                                    <dt class="col-5">Condition</dt>
                                    <dd class="col-7">{{ $item->condition }}</dd>
                                @endif

                                @if(!empty($item->location))
                                    <dt class="col-5">Location</dt>
                                    <dd class="col-7">{{ $item->location }}</dd>
                                @endif

                                @if(!empty($item->size))
                                    <dt class="col-5">Size</dt>
                                    <dd class="col-7">{{ $item->size }}</dd>
                                @endif

                                @if(!empty($item->color))
                                    <dt class="col-5">Color</dt>
                                    <dd class="col-7">{{ $item->color }}</dd>
                                @endif
                            </dl>
                        </div>
                    </div>

                    @if(!empty($item->description))
                        <div class="card mb-3">
                            <div class="card-body">
                                <h6 class="mb-2">Description</h6>
                                <div class="small text-muted">{{ $item->description }}</div>
                            </div>
                        </div>
                    @endif

                    <form id="reviewForm" method="POST" action="{{ route('admin.image.review', ['itemId' => $item->items_id, 'index' => $idx]) }}">
                        @csrf
                        <input type="hidden" name="index" value="{{ $idx }}">

                        <div class="d-grid gap-2">
                            <button type="submit" name="action" value="approve" class="btn btn-success">Approve Image</button>
                            <button type="button" id="rejectBtn" class="btn btn-danger">Reject Image</button>
                        </div>
                    </form>

                    <!-- Reject reason modal -->
                    <div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="rejectModalLabel">Reason for rejection</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Please specify the reason for rejecting this image</label>
                                        <textarea id="rejectReason" class="form-control" rows="4" placeholder="Enter rejection reason" required></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button type="button" id="sendReject" class="btn btn-danger">Send</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <script>
                        (function(){
                            var rejectBtn = document.getElementById('rejectBtn');
                            var reviewForm = document.getElementById('reviewForm');

                            function showRejectModal(){
                                var rejectModalEl = document.getElementById('rejectModal');
                                if (!rejectModalEl) return;
                                try{
                                    if (window.bootstrap && typeof bootstrap.Modal === 'function') {
                                        // get or create modal instance and show
                                        var m = bootstrap.Modal.getOrCreateInstance(rejectModalEl);
                                        m.show();
                                    } else {
                                        // fallback: make modal visible
                                        rejectModalEl.classList.add('show');
                                        rejectModalEl.style.display = 'block';
                                    }
                                }catch(e){
                                    rejectModalEl.classList.add('show');
                                    rejectModalEl.style.display = 'block';
                                }
                            }

                            function hideRejectModal(){
                                var rejectModalEl = document.getElementById('rejectModal');
                                if (!rejectModalEl) return;
                                try{
                                    if (window.bootstrap && typeof bootstrap.Modal === 'function') {
                                        var m = bootstrap.Modal.getOrCreateInstance(rejectModalEl);
                                        m.hide();
                                    } else {
                                        rejectModalEl.classList.remove('show');
                                        rejectModalEl.style.display = 'none';
                                    }
                                }catch(e){
                                    rejectModalEl.classList.remove('show');
                                    rejectModalEl.style.display = 'none';
                                }
                            }

                            rejectBtn && rejectBtn.addEventListener('click', function(){
                                showRejectModal();
                            });

                            var sendReject = document.getElementById('sendReject');
                            var rejectReason = document.getElementById('rejectReason');
                            sendReject && sendReject.addEventListener('click', function(){
                                var reason = (rejectReason && rejectReason.value || '').trim();
                                if (!reason) {
                                    rejectReason && rejectReason.focus();
                                    return;
                                }
                                // append hidden inputs for action and note before submitting
                                var inputAction = document.createElement('input');
                                inputAction.type = 'hidden';
                                inputAction.name = 'action';
                                inputAction.value = 'reject';
                                reviewForm.appendChild(inputAction);

                                var inputNote = document.createElement('input');
                                inputNote.type = 'hidden';
                                inputNote.name = 'note';
                                inputNote.value = reason;
                                reviewForm.appendChild(inputNote);

                                hideRejectModal();
                                setTimeout(function(){ reviewForm.submit(); }, 150);
                            });
                        })();
                    </script>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
