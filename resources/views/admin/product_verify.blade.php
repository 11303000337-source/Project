@extends('layouts.admin')

@section('title', 'Verify Product')

@section('content')
<div class="container-fluid">
    <div class="row g-3">
        <div class="col-md-8">
            <div class="card mb-3 p-3">
                <h6 class="mb-2">Product Images (click a thumbnail to open image verify page)</h6>
                <div style="background:#000;padding:12px;border-radius:8px;">
                    @if(!empty($images[0]))
                        @if(preg_match('/\.(mp4|webm|ogg)$/i', $images[0]))
                            <video src="{{ $images[0] }}" controls style="width:100%;height:auto;display:block;border-radius:6px;"></video>
                        @else
                            <img src="{{ $images[0] }}" style="width:100%;height:auto;display:block;border-radius:6px;object-fit:contain;">
                        @endif
                    @else
                        <div class="text-center text-muted p-5">No images</div>
                    @endif
                </div>

                <style>
                    .pv-thumb { width:88px;height:88px;overflow:hidden;border-radius:8px;border:2px solid transparent;cursor:pointer; }
                    .pv-thumb img{ width:100%;height:100%;object-fit:cover;display:block }
                    .pv-thumb.selected{ border-color: #0d6efd; box-shadow: 0 0 0 3px rgba(13,110,253,0.15); }
                </style>

                <div class="mt-3 d-flex gap-2 align-items-center" id="pvThumbs">
                    @foreach($images as $i => $img)
                        <div class="pv-thumb" data-index="{{ $i }}" data-src="{{ $img }}" role="button" aria-pressed="false">
                            <img src="{{ $img }}" alt="thumb-{{ $i }}">
                        </div>
                    @endforeach
                </div>

                <div class="mt-2">
                    <a id="pvOpenCurrent" href="{{ route('admin.image.verify', ['itemId' => $item->items_id, 'index' => 0]) }}" class="btn btn-outline-secondary btn-sm">Open selected image details</a>
                </div>

                @if($video)
                    <div class="card mt-4">
                        <div class="card-body">
                            <h6>Product Video</h6>
                            <video src="{{ $video }}" controls style="width:100%;height:auto;border-radius:8px;background:#000;padding:8px;"></video>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3">
                <h5>{{ $item->name ?? 'Unnamed' }}</h5>
                <div class="small text-muted mb-2">Seller: {{ $item->seller_name ?? $item->seller ?? '' }}</div>
                <div class="fw-bold mb-2">${{ number_format($item->price ?? ($item->unit_price ?? 0), 2) }}</div>
                <p class="small text-muted">{{ $item->description ?? '' }}</p>

                <div class="mt-3 d-grid gap-2">
                    <form method="POST" action="{{ route('admin.product.review', ['itemId' => $item->items_id]) }}">
                        @csrf
                        <input type="hidden" name="action" value="approve">
                        <button class="btn btn-success">Verify Product</button>
                    </form>
                    <form method="POST" action="{{ route('admin.product.review', ['itemId' => $item->items_id]) }}">
                        @csrf
                        <input type="hidden" name="action" value="reject">
                        <button class="btn btn-danger">Reject Product</button>
                    </form>
                </div>

                <div class="card mt-3 p-2">
                    <h6 class="small mb-2">Review Checklist</h6>
                    <div class="form-check"><input class="form-check-input" type="checkbox" id="v1"><label class="form-check-label small" for="v1">All images are clear</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" id="v2"><label class="form-check-label small" for="v2">Video demonstrates product</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" id="v3"><label class="form-check-label small" for="v3">Description is accurate</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" id="v4"><label class="form-check-label small" for="v4">Price is reasonable</label></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function(){
    var thumbs = document.querySelectorAll('#pvThumbs .pv-thumb');
    var mainWrap = document.querySelector('.card.mb-3 p-3') || document.querySelector('.card.mb-3');
    var mainDisplay = document.querySelector('.card.mb-3 img') || document.querySelector('.card.mb-3 video');
    var mainImg = null;
    // find the large image element inside the first image container
    var firstLarge = document.querySelector('.card.mb-3 img') || document.querySelector('.card.mb-3 video');
    if(firstLarge && firstLarge.tagName === 'IMG') mainImg = firstLarge;

    var openBtn = document.getElementById('pvOpenCurrent');
    var currentIndex = 0;

    function setCurrent(i){
        i = parseInt(i)||0;
        var t = document.querySelector('#pvThumbs .pv-thumb[data-index="'+i+'"]');
        if(!t) return;
        // remove selected
        document.querySelectorAll('#pvThumbs .pv-thumb').forEach(function(x){ x.classList.remove('selected'); x.setAttribute('aria-pressed','false'); });
        t.classList.add('selected'); t.setAttribute('aria-pressed','true');
        var src = t.dataset.src;
        // replace main image
        var container = document.querySelector('.card.mb-3 > div[style*="background"]');
        if(!container) container = document.querySelector('.card.mb-3');
        if(!container) return;
        // put image or video
        var html = '';
        if(src && src.match(/\.(mp4|webm|ogg)$/i)){
            html = '<video src="'+src+'" controls style="width:100%;height:auto;display:block;border-radius:6px;object-fit:contain;"></video>';
        } else {
            html = '<img src="'+src+'" style="width:100%;height:auto;display:block;border-radius:6px;object-fit:contain;">';
        }
        container.innerHTML = html;
        currentIndex = i;
        if(openBtn) openBtn.href = '{{ url('/admin/items') }}' + '/' + {{ $item->items_id }} + '/images/' + currentIndex + '/verify';
    }

    thumbs.forEach(function(tb){
        tb.addEventListener('click', function(){ setCurrent(tb.dataset.index); });
    });

    // initialize first
    setCurrent(0);
});
</script>
@endsection
