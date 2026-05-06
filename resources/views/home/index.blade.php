@extends('layouts.app')

@section('content')
@php
    if (!isset($activeCategoryId)) {
        $activeCategoryId = request()->filled('category_id') ? (int) request()->category_id : null;
    }
@endphp


@php
    $heroImages = [
        asset('images/image1.avif'),
        asset('images/image2.avif'),
        asset('images/image3.avif'),
    ];

    // Local filenames matching public/images/ (use exact filenames present in your public/images/ folder)
    $categoryImages = [
        'Tops' => 'tops.jpg',
        'Bottoms' => 'buttom.jpg',
        'Dresses' => 'dresses.jpg',
        'Outerwear' => 'outerwear.jpg',
        'Shoes' => 'shoes.jpg',
        'Bags' => 'bag.webp',
        'Accessories' => 'Accessories.jpg',
        'Kids Wear' => 'kidswear.png',
        'Winter Wear' => 'winter.jpg',
        'Sports Wear' => 'sportwear.jpg',
        'Traditional Wear' => 'Traditional.jpg',
    ];

    $customerReviews = [
        [
            'name' => 'Sonam Choden',
            'photo' => 'https://randomuser.me/api/portraits/women/68.jpg',
            'text' => 'Great quality items at affordable prices. The seller responded quickly and my order reached right on time.',
        ],
        [
            'name' => 'Karma Dorji',
            'photo' => 'https://randomuser.me/api/portraits/men/36.jpg',
            'text' => 'The category and product sections are easy to browse. I found a jacket in excellent condition for a great deal.',
        ],
        [
            'name' => 'Pema Lhamo',
            'photo' => 'https://randomuser.me/api/portraits/women/44.jpg',
            'text' => 'Loved the shopping experience. The delivery tracking updates made it simple to know where my package was.',
        ],
        [
            'name' => 'Tashi Wangchuk',
            'photo' => 'https://randomuser.me/api/portraits/men/52.jpg',
            'text' => 'Easy checkout, trusted sellers, and beautiful thrift pieces. I am definitely using this platform again.',
        ],
        [
            'name' => 'Dechen Yangzom',
            'photo' => 'https://randomuser.me/api/portraits/women/58.jpg',
            'text' => 'I like how clean the product cards are and how fast add-to-cart works. Very practical for daily use.',
        ],
    ];
@endphp

@php
    // Small helper to resolve a category image URL (public images, mapped filename, stored item image, placeholder)
    if (!function_exists('resolveCategoryImagePath')) {
        function resolveCategoryImagePath($category, $categoryImages, $items)
        {
            $key = $category->name;
            $keyLower = strtolower(trim($category->name));
            $categoryItem = $items->firstWhere('category_id', $category->categories_id);
            $categoryItemImage = $categoryItem?->image_path ? asset('storage/' . $categoryItem->image_path) : null;

            $publicImageUrl = null;
            $slugCandidate = $category->slug ?? str_replace(' ', '-', $keyLower);
            $prefixes = ['image/', 'images/'];
            $extensions = ['jpg','jpeg','png','webp','avif','gif'];

            // Try exact mapping first, then relaxed/normalized mapping keys
            $normalizedKey = strtolower(preg_replace('/\s+/', ' ', trim($key)));
            $compactKey = preg_replace('/[^a-z0-9]/', '', $normalizedKey);

            // Check exact and case-insensitive mapping keys
            $mappedCandidates = [];
            $mappedCandidates[] = $key; // exact
            $mappedCandidates[] = $normalizedKey; // lowercased
            $mappedCandidates[] = $slugCandidate; // slug form
            $mappedCandidates[] = str_replace('-', '', $slugCandidate); // compact slug
            $mappedCandidates[] = $compactKey; // fully compacted

            foreach ($categoryImages as $mapKey => $mapFile) {
                $mapKeyNorm = strtolower(preg_replace('/\s+/', ' ', trim($mapKey)));
                $mapKeyCompact = preg_replace('/[^a-z0-9]/', '', $mapKeyNorm);

                if (in_array($mapKey, $mappedCandidates, true)
                    || in_array($mapKeyNorm, $mappedCandidates, true)
                    || in_array($mapKeyCompact, $mappedCandidates, true)
                ) {
                    if ($mapFile && file_exists(public_path('images/' . $mapFile))) {
                        return asset('images/' . $mapFile);
                    }
                }
            }

            // Try compacted filename scan in public/images (e.g., sportwear.jpg matches "Sports Wear")
            if (file_exists(public_path('images'))) {
                $files = glob(public_path('images/*')) ?: [];
                foreach ($files as $f) {
                    $base = strtolower(pathinfo($f, PATHINFO_FILENAME));
                    $baseCompact = preg_replace('/[^a-z0-9]/', '', $base);
                    if ($baseCompact !== '' && strpos($baseCompact, $compactKey) !== false) {
                        return asset('images/' . basename($f));
                    }
                }
            }

            // Try candidate slug-based files (hyphen/underscore variants)
            $candidatePaths = [];
            foreach ($prefixes as $pre) {
                foreach ($extensions as $ext) {
                    $candidatePaths[] = $pre . $slugCandidate . '.' . $ext;
                    $candidatePaths[] = $pre . str_replace('-', '', $slugCandidate) . '.' . $ext;
                }
                $candidatePaths[] = $pre . str_replace(' ', '-', $slugCandidate) . '.jpg';
                $candidatePaths[] = $pre . str_replace(' ', '_', $slugCandidate) . '.jpg';
            }

            foreach ($candidatePaths as $p) {
                if ($p && file_exists(public_path($p))) {
                    $publicImageUrl = asset($p);
                    break;
                }
            }

            // Final fallbacks: stored item image, then placeholder
            return $publicImageUrl
                ?? $categoryItemImage
                ?? ('https://via.placeholder.com/300x220/E9E2D4/3B2B22?text=' . urlencode($category->name));
        }
    }
@endphp

<style>
    /* Rounded hero frame like design */
    html, body { background: #f0e9e0; }
    .hero-outer { background: transparent; padding: 8px 0; }
    .hero-frame { width:min(1460px, calc(100% - 48px)); margin:0 auto; border-radius:18px; overflow:hidden; box-shadow:0 18px 44px rgba(59,43,34,0.08); background-size:cover; background-position:center; min-height: 620px; }
    .hero-inner { min-height:620px; padding:24px; display:flex; align-items:center; justify-content:center; }
    .hero-inner h1 { color: #ffffff; }
    .hero-inner p { color: rgba(255,255,255,0.95); }
    .hero-cta { display:inline-block; padding:10px 20px; border-radius:8px; background:#ffffff; color:var(--brand-primary); box-shadow:0 4px 0 rgba(0,0,0,0.08); }
    /* Ensure any inline accent spans in the hero heading render white */
    .hero-inner h1 span { color: #ffffff !important; }
    @media (max-width:767px){ .hero-frame{ width:calc(100% - 24px); min-height:430px; } .hero-inner{ min-height:430px; padding:20px 12px;} }
    @media (max-width:575.98px){ .hero-frame{ min-height:380px; } .hero-inner{ min-height:380px; padding:16px 10px; } }

    /* Category card visual (pill overlay + label below) */
    /* Horizontal scroller: compact cards in one row (reference design) */
    .categories-carousel { position: relative; max-width: min(1460px, calc(100% - 48px)); margin: 0 auto; }
    /* Expand and center the categories container to match the hero frame width */
    #categories .container { width: 100%; max-width: none; margin: 0 auto; box-sizing: border-box; padding-left:0; padding-right:0; }
    @media (max-width: 767.98px) { #categories .container { width: calc(100% - 24px); } }
    .categories-viewport { width: 100%; overflow-x: hidden; overflow-y: hidden; touch-action: none; padding: 0; }
    .categories-track { display:flex; gap:16px; align-items:flex-start; padding: 6px 0; width: auto; }
    /* Keep 4 cards visible in desktop view and allow arrow navigation */
    .category-card-link { flex: 0 0 calc((100% - 48px) / 4); max-width: calc((100% - 48px) / 4); text-align:center; display:block; }
    .category-card { position:relative; border-radius:12px; overflow:hidden; background:#fff; box-shadow:0 8px 18px rgba(59,43,34,0.04); }
    /* Make category images taller to match the reference design; keep cover and center by default */
    .category-card img { width:100%; height:200px; object-fit:cover; object-position:center; display:block; }
    .category-pill { position:absolute; left:50%; transform:translateX(-50%); bottom:12px; background:#fff; padding:8px 14px; border-radius:999px; font-weight:700; color:#2b2320; font-size:0.9rem; box-shadow:0 6px 18px rgba(59,43,34,0.06); }
    .category-card-name { margin-top:14px; font-weight:700; color:var(--brand-primary); }

    @media (max-width:1200px) { .category-card-link { flex: 0 0 180px; max-width:180px; } .category-card img { height:180px; } }
    @media (max-width:991px) { .category-card-link { flex: 0 0 48%; max-width:48%; } .category-card img { height:160px; } }
    @media (max-width:768px) { .category-card-link { flex: 0 0 82vw; max-width:82vw; } .category-card img { height:140px; } }
    @media (max-width:420px) { .category-card img { height:120px; } }

    /* show native scrollbar and ensure arrows are visible */
        /* hide native scrollbar and keep arrows visible */
        .categories-viewport::-webkit-scrollbar { display: none; }
        .categories-viewport { -ms-overflow-style: none; scrollbar-width: none; }
        .category-arrow { display: inline-flex !important; position: absolute; top: 50%; transform: translateY(-50%); z-index: 20; width:44px; height:44px; justify-content:center; align-items:center; background:#ffffff; border-radius:50%; box-shadow:0 8px 20px rgba(59,43,34,0.12); border:1px solid rgba(0,0,0,0.08); }
        .category-arrow.prev { left: 14px; }
        .category-arrow.next { right: 14px; }
    @media (max-width: 1200px) {
        .categories-viewport { padding: 0 28px; }
        .category-arrow.prev { left: 10px; }
        .category-arrow.next { right: 10px; }
    }
    @media (max-width: 991px) {
        .categories-viewport { padding: 0 16px; }
        .category-arrow.prev { left: 6px; }
        .category-arrow.next { right: 6px; }
    }

    /* Benefits bar */
    .benefits-wrap {
        background:#f3eee8;
        border-radius:0;
        padding:24px 20px;
        box-shadow: inset 0 1px 0 rgba(255,255,255,0.6);
        width:100%;
        max-width:none;
        margin:0;
    }
    .benefit-item {
        display:flex;
        flex-direction:column;
        align-items:center;
        gap:8px;
        padding:10px 12px;
    }
    .benefit-item i {
        font-size:22px;
        color:#b0896a;
    }
    .benefit-title {
        font-weight:700;
        color:#2f1f19;
        font-size:1.85rem;
    }
    .benefit-text {
        font-size:0.85rem;
        color:#7b6f66;
        max-width:220px;
        margin:0;
    }

    @media (max-width: 767.98px) {
        .benefits-wrap {
            padding:14px 10px;
        }
        .benefit-item {
            padding:8px 6px;
            gap:6px;
        }
        .benefit-title {
            font-size:1.45rem;
        }
        .benefit-text {
            font-size:0.76rem;
            line-height:1.35;
            max-width:none;
        }
    }

    @media (max-width: 575.98px) {
        .benefits-wrap {
            padding:12px 6px;
        }
        .benefit-item i {
            font-size:18px;
        }
        .benefit-title {
            font-size:0.72rem;
        }
        .benefit-text {
            display:none;
        }
    }
</style>

<section id="heroSlider" class="hero-outer ">
    <div class="hero-frame" style="background-image: linear-gradient(rgba(15,31,58,0.18), rgba(15,31,58,0.12)), url('{{ asset('images/image1.avif') }}');">
        <div class="hero-inner">
            <div class="container">
                <div class="row justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1 class="display-6 fw-bold mb-3">
                            Fresh <span style="color: var(--brand-accent);">Thrift Finds</span> For Your Wardrobe
                        </h1>
                        <p class="lead mb-4" style="color: rgba(255,255,255,0.85); opacity:0.95;">
                            Discover quality secondhand fashion across Bhutan, save money, and support a circular lifestyle.
                        </p>
                        <a href="{{ route('shop.now') }}" class="hero-cta">Shop Now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
    {{-- removed duplicate featured block to use the main featured section below --}}

    <!-- Latest Products (three cards) -->
    <section id="latest-products" class="full-bleed" style="background: transparent; padding:40px 0 20px 0;">
        <div class="inner">
            <div class="container">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
                    <div class="text-start">
                        <h3 style="font-size:2.25rem; font-weight:800; color:var(--brand-primary); margin:0;">Latest Products</h3>
                        @if(!empty($activeDiscount))
                            <div style="margin-top:8px; display:inline-flex; align-items:center; gap:8px; background:#fff2db; border:1px solid #f1c27d; color:#7a4f11; border-radius:999px; padding:6px 12px; font-size:0.85rem; font-weight:700;">
                                <i class="bi bi-tag-fill"></i>
                                {{ $activeDiscount->title }}
                            </div>
                        @endif
                    </div>
                    <a href="{{ route('shop.now') }}" class="btn btn-outline-primary btn-sm mt-3 mt-md-0">See more</a>
                </div>

                <style>
                    /* Make Latest Products container match the hero frame width
                       so product cards align with the hero edges. */
                    #latest-products .inner,
                    #latest-products .container {
                        width: min(1460px, calc(100% - 48px));
                        max-width: none;
                        margin: 0 auto;
                        box-sizing: border-box;
                        padding-left: 0;
                        padding-right: 0;
                    }
                    @media (max-width: 767.98px) {
                        #latest-products .inner,
                        #latest-products .container { width: calc(100% - 24px); }
                    }

                    :root{
                        --swatch-bg: #f3eee8;
                        --accent-brown: #3b2b22;
                        --muted: #7a6859;
                        --price-green: #1f4d28;
                        --card-border: rgba(59,43,34,0.04);
                        --shadow-weak: rgba(59,43,34,0.06);
                    }

                    /* Beige container for latest products — removed background to let page background show through */
                    .lp-container { background: transparent; border-radius: 0; padding: 0; box-shadow: none; }

                    /* Card: white, sits on container */
                    .lp-card { background: #ffffff; border-radius: 14px; padding: 0; position: relative; overflow: hidden; border: 1px solid var(--card-border); display:flex; flex-direction:column; height:100%; }

                    /* Image area: inner light-gray frame */
                    .lp-image-wrap { padding: 0; background: transparent; position: relative; }
                    /* Image frame: constrain height and contain image so product fits like reference */
                    /* make the product image fill the card width: remove inner padding and cover */
                    .lp-image-inner { background:#e9e6e2; border-radius: 14px 14px 0 0; padding: 0; display:block; height:220px; overflow:hidden; }
                    .lp-image-inner img { width:100%; height:100%; object-fit:cover; object-position:center; border-radius:14px 14px 0 0; display:block; margin:0; }

                    /* Badges */
                    .badge-top-left { position:absolute; left:14px; top:14px; color:#fff; padding:0.5rem 0.9rem; border-radius:999px; font-weight:800; font-size:0.75rem; box-shadow:0 8px 20px rgba(43,33,27,0.12); }
                    .badge-new { background: linear-gradient(180deg,#ef4444,#dc2626); }
                    .badge-sale { background: linear-gradient(180deg,#10b981,#059669); }
                    .badge-best { background: linear-gradient(180deg,#f59e0b,#d97706); }
                    .badge-sold { background: linear-gradient(180deg,#6b7280,#4b5563); }

                    /* Favorite/heart */
                    .favorite-btn { position:absolute; top:12px; right:12px; width:40px; height:40px; border-radius:999px; background:#fff; display:inline-flex; align-items:center; justify-content:center; box-shadow:0 6px 18px rgba(37,29,24,0.06); color:var(--accent-brown); border:1px solid var(--card-border); }

                    .card-body { padding: 12px 14px 14px 14px; flex:1 1 auto; display:flex; flex-direction:column; background:#fbf7f3; border-radius:0 0 12px 12px; }
                    .lp-title { font-weight:900; color:var(--accent-brown); margin:0 0 6px 0; font-size:1.1rem !important; line-height:1.2; }
                    .lp-meta { color:var(--muted); font-size:0.85rem; margin:4px 0 10px 0; }

                    .price-row { margin-top:auto; }
                    .price-row .final { color:var(--price-green); font-weight:900; font-size:1.05rem; }

                    .card-footer { padding:12px 14px 14px 14px; }
                    .add-cart-btn { width:100%; display:flex; align-items:center; justify-content:center; gap:10px; padding:10px 12px; background:#fff; border-radius:12px; border:1px solid rgba(59,43,34,0.08); color:var(--accent-brown); font-weight:700; font-size:0.9rem; }
                    .add-cart-btn i { font-size:16px; color:var(--muted); }

                    @media (max-width:1200px){ .lp-image-inner { height:200px; } }
                    @media (max-width:991px){ .lp-image-inner { height:180px; } }
                    @media (max-width:767px){ .lp-image-inner { height:140px; } .lp-container{ padding:18px; } }
                </style>

                <div class="lp-container">
                    <div class="row g-4">
                    @foreach($latestProducts as $item)
                        @php
                            $isNew = false;
                            if (!empty($item->created_at)) {
                                try { $isNew = (strtotime($item->created_at) > strtotime('-30 days')); } catch (\Exception $e) { $isNew = false; }
                            }
                            $isBest = !empty($item->is_featured) && $item->is_featured;
                            $isSold = !empty($item->stock_state) && $item->stock_state === 'sold';
                        @endphp
                        <div class="col-md-6 col-lg-3">
                            <div class="lp-card">
                                <div class="lp-image-wrap">
                                    <a href="{{ route('items.show', ['id' => $item->items_id ?? $item->id ?? 0]) }}">
                                        @php $imageSource = $item->image_path ?: ($item->fallback_image ?? null); @endphp
                                        @if($imageSource)
                                            <div class="lp-image-inner">
                                                <img src="{{ asset('storage/' . $imageSource) }}" alt="{{ $item->name }}">
                                            </div>
                                        @else
                                            <div class="lp-image-inner" style="height:260px;display:flex;align-items:center;justify-content:center;color:#9a8f86;">No Image</div>
                                        @endif
                                    </a>

                                    {{-- badges --}}
                                    @if($isSold)
                                        <div class="badge-top-left badge-sold">SOLD</div>
                                    @elseif($isNew)
                                        <div class="badge-top-left badge-new">NEW</div>
                                    @elseif($isBest)
                                        <div class="badge-top-left badge-best">BEST SELLER</div>
                                    @elseif(!empty($item->has_discount))
                                        <div class="badge-top-left badge-sale">SALE</div>
                                    @endif

                                    {{-- favorite (heart) --}}
                                    <button type="button" class="favorite-btn wishlist-icon" data-item-id="{{ $item->items_id ?? $item->id ?? 0 }}" title="Add to wishlist">
                                        <i class="bi bi-heart"></i>
                                    </button>
                                </div>

                                <div class="card-body">
                                    <div class="lp-title">{{ Str::limit($item->name ?? 'Product', 48) }}</div>
                                    <div class="lp-meta">{{ $item->category_name }} • {{ $item->location ?? 'Bhutan' }}</div>

                                    <div class="price-row">
                                        <div class="final">Nu. {{ number_format($item->final_price ?? $item->price ?? 0, 2) }}</div>
                                    </div>

                                    <div class="card-footer">
                                        @php $id = $item->items_id ?? $item->id ?? 0; @endphp
                                        @if($isSold)
                                            <button type="button" class="add-cart-btn" disabled style="width:100%;justify-content:center;cursor:not-allowed;background:#f5f5f5;color:#6b7280;">
                                                <i class="bi bi-x-circle"></i>
                                                Sold Out
                                            </button>
                                        @else
                                            <form action="@if(session()->has('auth_id') && session('auth_id')){{ route('cart.store', ['itemId' => $id]) }}@else{{ route('cart.store.guest', ['itemId' => $id]) }}@endif" method="POST" style="margin:0;width:100%;" @if(!session()->has('auth_id') || !session('auth_id')) class="guest-add-form" data-item-id="{{ $id }}" data-item-price="{{ $item->final_price ?? $item->price ?? 0 }}" @endif>
                                                @csrf
                                                <input type="hidden" name="quantity" value="1">
                                                <button type="submit" class="add-cart-btn" style="width:100%;justify-content:center;">
                                                    <i class="bi bi-cart3"></i>
                                                    Add to Cart
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits (three-item horizontal bar matching design) -->
    <section id="benefits" class="full-bleed" style="background: transparent; padding:18px 0;">
        <div class="container-fluid px-0">
            <div class="benefits-wrap">
                <div class="row align-items-center text-center">
                    <div class="col-4">
                        <div class="benefit-item">
                            <i class="bi bi-truck"></i>
                            <div class="benefit-title">Free Shipping</div>
                            <p class="benefit-text">Step into the realm of style with our unbeatable t-shirt trendsetter of today.</p>
                        </div>
                    </div>

                    <div class="col-4">
                        <div class="benefit-item">
                            <i class="bi bi-headset"></i>
                            <div class="benefit-title">24/7 Support</div>
                            <p class="benefit-text">Step into the realm of style with our unbeatable t-shirt trendsetter of today.</p>
                        </div>
                    </div>

                    <div class="col-4">
                        <div class="benefit-item">
                            <i class="bi bi-lock"></i>
                            <div class="benefit-title">Secure Checkout</div>
                            <p class="benefit-text">Step into the realm of style with our unbeatable t-shirt trendsetter of today.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<script>
    (function () {
        // rotate hero-frame background (avoid setting on the outer section to prevent double overlay)
        const frame = document.querySelector('.hero-frame');
        const images = @json($heroImages);

        if (!frame || !images.length) {
            return;
        }

        let index = 0;
        setInterval(function () {
            index = (index + 1) % images.length;
            frame.style.backgroundImage = "linear-gradient(rgba(15,31,58,0.30), rgba(15,31,58,0.22)), url('" + images[index] + "')";
        }, 3500);
    })();

    document.addEventListener('DOMContentLoaded', function () {
        // Use scrollLeft on the viewport instead of transform so the horizontal scroller shows all items
        const viewport = document.getElementById('categoriesViewport');
        const prevBtn = document.getElementById('categoriesPrev');
        const nextBtn = document.getElementById('categoriesNext');

        if (viewport && prevBtn && nextBtn) {
            function maxScroll() {
                return Math.max(0, viewport.scrollWidth - viewport.clientWidth);
            }

            function updateButtons() {
                prevBtn.disabled = viewport.scrollLeft <= 0;
                nextBtn.disabled = Math.ceil(viewport.scrollLeft) >= maxScroll();
            }

            // Scroll by viewport width * 0.6 for smooth navigation
            const step = () => Math.max(160, Math.round(viewport.clientWidth * 0.6));

            prevBtn.addEventListener('click', function () {
                viewport.scrollBy({ left: -step(), behavior: 'smooth' });
            });

            nextBtn.addEventListener('click', function () {
                viewport.scrollBy({ left: step(), behavior: 'smooth' });
            });

            // Keep native touch/trackpad scrolling enabled for mobile responsiveness

            viewport.addEventListener('scroll', updateButtons);
            window.addEventListener('resize', updateButtons);
            updateButtons();
        }

        // Dots control
        const dot1 = document.getElementById('categoryDot1');
        const dot2 = document.getElementById('categoryDot2');
        const dot3 = document.getElementById('categoryDot3');

        if (viewport && dot1 && dot2 && dot3) {
            function updateDots() {
                const scrollPos = viewport.scrollLeft || 0;
                const maxScroll = Math.max(0, viewport.scrollWidth - viewport.clientWidth);
                if (maxScroll === 0) {
                    dot1.style.backgroundColor = 'var(--brand-secondary)';
                    dot2.style.backgroundColor = dot3.style.backgroundColor = '#333';
                    return;
                }
                const pct = scrollPos / maxScroll;
                if (pct < 0.34) {
                    dot1.style.backgroundColor = 'var(--brand-secondary)';
                    dot2.style.backgroundColor = dot3.style.backgroundColor = '#333';
                } else if (pct < 0.67) {
                    dot2.style.backgroundColor = 'var(--brand-secondary)';
                    dot1.style.backgroundColor = dot3.style.backgroundColor = '#333';
                } else {
                    dot3.style.backgroundColor = 'var(--brand-secondary)';
                    dot1.style.backgroundColor = dot2.style.backgroundColor = '#333';
                }
            }

            dot1.addEventListener('click', function () {
                viewport.scrollTo({ left: 0, behavior: 'smooth' });
            });

            dot2.addEventListener('click', function () {
                const maxScroll = Math.max(0, viewport.scrollWidth - viewport.clientWidth);
                viewport.scrollTo({ left: Math.round(maxScroll * 0.5), behavior: 'smooth' });
            });

            dot3.addEventListener('click', function () {
                const maxScroll = Math.max(0, viewport.scrollWidth - viewport.clientWidth);
                viewport.scrollTo({ left: maxScroll, behavior: 'smooth' });
            });

            // keep user from manually scrolling
            viewport.addEventListener('scroll', updateDots);
            window.addEventListener('resize', updateDots);
            updateDots();
        }
    });

/* Promo + reinserted Featured section */
</script>
<!-- Categories (placed above promo) -->
<section id="categories" class="mb-5">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="section-title">Categories</h2>
            <p class="small-muted" style="max-width:720px; margin:8px auto 0;">Perfect for clothing brands, boutiques, and online fashion shops.</p>
        </div>

        @php
            // Display all categories from database
            $displayCategories = $categories->values();
        @endphp

        <div class="categories-carousel">
            <button type="button" class="category-arrow prev" id="categoriesPrev" aria-label="Previous categories">
                <i class="bi bi-chevron-left"></i>
            </button>
            <div class="categories-viewport" id="categoriesViewport">
                <div class="categories-track" id="categoriesTrack">
                    @foreach($displayCategories as $category)
                        @php
                            $imageUrl = resolveCategoryImagePath($category, $categoryImages, $items);
                            $isActive = isset($category->categories_id) && $category->categories_id === $activeCategoryId;
                            $href = route('categories.show', ['slug' => $category->slug]);
                            $displayLabel = $category->name;
                        @endphp
                        <a href="{{ $href }}" class="category-card-link {{ $isActive ? 'category-active' : '' }}">
                            <div class="category-card">
                                <img src="{{ $imageUrl }}" alt="{{ $displayLabel }}">
                                <div class="category-pill">{{ $displayLabel }}</div>
                            </div>
                            <div class="category-card-name">{{ $displayLabel }}</div>
                        </a>
                    @endforeach
                </div>
            </div>
            <button type="button" class="category-arrow next" id="categoriesNext" aria-label="Next categories">
                <i class="bi bi-chevron-right"></i>
            </button>
        </div>

        <!-- Navigation Dots -->
        <div style="display: flex; justify-content: center; gap: 8px; margin-top: 25px;">
            <button type="button" id="categoryDot1" style="width: 12px; height: 12px; border-radius: 50%; background-color: var(--brand-secondary); border: none; cursor: pointer;"></button>
            <button type="button" id="categoryDot2" style="width: 12px; height: 12px; border-radius: 50%; background-color: var(--text-muted); border: none; cursor: pointer;"></button>
            <button type="button" id="categoryDot3" style="width: 12px; height: 12px; border-radius: 50%; background-color: var(--text-muted); border: none; cursor: pointer;"></button>
        </div>
    </div>
</section>

<!-- Promotional Banner: Exclusive Offers -->
<section id="promoBanner" class="full-bleed" style="background: linear-gradient(180deg, #f7f2ea 0%, #f3efe6 100%);">
    <div class="inner">
        <div class="row align-items-center g-4" style="padding: 40px 0;">
            <div class="col-lg-6">
                <h2 style="font-size:2.25rem; font-weight:800; color:var(--brand-primary); margin:0;">
                    {{ !empty($activeDiscount) ? $activeDiscount->title : 'Exclusive Offers for a Limited Time' }}
                </h2>
                <p style="color:var(--text-muted); margin-top:12px; max-width:520px;">
                    {{ !empty($activeDiscount) && !empty($activeDiscount->description) ? $activeDiscount->description : 'Modern and stylish fashion store website design with a clean layout and elegant product showcase. Grab special curated thrift finds at great prices.' }}
                </p>
                @if(!empty($activeDiscount))
                    <div style="margin-top:10px; font-weight:700; color:#0f7d3f;">
                        @if($activeDiscount->type === 'percent')
                            Save {{ rtrim(rtrim(number_format($activeDiscount->value, 2), '0'), '.') }}% on eligible products.
                        @else
                            Save Nu. {{ number_format($activeDiscount->value, 2) }} on eligible products.
                        @endif
                    </div>
                @endif
                <div style="margin-top:18px; display:flex; gap:12px;">
                    <a href="{{ route('shop.now') }}" class="btn btn-dark btn-lg" style="background:var(--brand-primary); border-color:var(--brand-primary);">Shop Now</a>
                    <a href="{{ route('explore.collection') }}" class="btn btn-outline-dark btn-lg" style="border-color:var(--brand-accent); color:var(--text-main); background:transparent;">Explore Collection</a>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <div style="position:relative; display:inline-block; border-radius:18px; overflow:hidden; box-shadow:0 18px 44px rgba(59,43,34,0.08); max-width:100%;">
                    <div style="position:absolute; top:16px; right:16px; background:linear-gradient(90deg, #e84040 0%, #c91a1a 100%); color:#fff; border-radius:999px; padding:10px 18px; display:inline-flex; align-items:center; gap:8px; font-weight:700; font-size:0.95rem; z-index:2; box-shadow:0 16px 30px rgba(200,20,20,0.18);">
                        <i class="bi bi-tag-fill" style="font-size:1rem;"></i>
                        Up to 50% OFF
                    </div>
                    <img src="{{ asset('images/clothes.avif') }}" alt="Exclusive" style="display:block; width:560px; max-width:100%; height:auto; object-fit:cover;">
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Featured Products (moved) -->
@if(!empty($featured) && count($featured))
<section id="featured" class="full-bleed featured-section" style="background: linear-gradient(180deg, #f7f2ea 0%, #f3efe6 100%);">
    <div class="inner">
        <div class="featured-header">
            <div>
                <h2 style="font-size:2.25rem; font-weight:800; color:var(--brand-primary); margin:0;">Featured Products</h2>
                <p style="color:var(--text-muted); margin-top:10px;">Modern and stylish fashion store website design with a clean layout and elegant product showcase.</p>
            </div>
            <div style="align-self:center;">
                <a href="#" class="see-all-btn">See all <i class="bi bi-arrow-up-right" style="margin-left:8px"></i></a>
            </div>
        </div>

        <div class="featured-grid">
            @foreach($featured as $item)
                <a href="{{ route('items.show', ['id' => $item->items_id ?? $item->id ?? 0]) }}" class="featured-card">
                    @php $featuredImage = $item->image_path ?: ($item->fallback_image ?? null); @endphp
                    @if($featuredImage)
                        <img src="{{ asset('storage/' . $featuredImage) }}" alt="{{ $item->name }}">
                    @else
                        <img src="https://via.placeholder.com/600x400/E9E2D4/3B2B22?text=No+Image" alt="No image">
                    @endif
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<script>
    (function () {
        const track = document.getElementById('latestTrack');
        const prevBtn = document.getElementById('latestPrev');
        const nextBtn = document.getElementById('latestNext');

        if (!track || !prevBtn || !nextBtn) {
            return;
        }

        const scrollAmount = 250; // Scroll by this amount in pixels

        prevBtn.addEventListener('click', function () {
            track.scrollBy({
                left: -scrollAmount,
                behavior: 'smooth'
            });
        });

        nextBtn.addEventListener('click', function () {
            track.scrollBy({
                left: scrollAmount,
                behavior: 'smooth'
            });
        });

        // Update button states based on scroll position
        function updateButtonStates() {
            prevBtn.disabled = track.scrollLeft <= 0;
            nextBtn.disabled = track.scrollLeft >= (track.scrollWidth - track.clientWidth - 10);
        }

        track.addEventListener('scroll', updateButtonStates);
        window.addEventListener('resize', updateButtonStates);
        updateButtonStates();
    })();

    (function () {
        const track = document.getElementById('featuredTrack');
        const prevBtn = document.getElementById('featuredPrev');
        const nextBtn = document.getElementById('featuredNext');

        if (!track || !prevBtn || !nextBtn) {
            return;
        }

        const scrollAmount = 250; // Scroll by this amount in pixels

        prevBtn.addEventListener('click', function () {
            track.scrollBy({
                left: -scrollAmount,
                behavior: 'smooth'
            });
        });

        nextBtn.addEventListener('click', function () {
            track.scrollBy({
                left: scrollAmount,
                behavior: 'smooth'
            });
        });

        // Update button states based on scroll position
        function updateButtonStates() {
            prevBtn.disabled = track.scrollLeft <= 0;
            nextBtn.disabled = track.scrollLeft >= (track.scrollWidth - track.clientWidth - 10);
        }

        track.addEventListener('scroll', updateButtonStates);
        window.addEventListener('resize', updateButtonStates);
        updateButtonStates();
    })();

    (function () {
        const track = document.getElementById('trendingTrack');
        const prevBtn = document.getElementById('trendingPrev');
        const nextBtn = document.getElementById('trendingNext');

        if (!track || !prevBtn || !nextBtn) {
            return;
        }

        const scrollAmount = 250; // Scroll by this amount in pixels

        prevBtn.addEventListener('click', function () {
            track.scrollBy({
                left: -scrollAmount,
                behavior: 'smooth'
            });
        });

        nextBtn.addEventListener('click', function () {
            track.scrollBy({
                left: scrollAmount,
                behavior: 'smooth'
            });
        });

        // Update button states based on scroll position
        function updateButtonStates() {
            prevBtn.disabled = track.scrollLeft <= 0;
            nextBtn.disabled = track.scrollLeft >= (track.scrollWidth - track.clientWidth - 10);
        }

        track.addEventListener('scroll', updateButtonStates);
        window.addEventListener('resize', updateButtonStates);
        updateButtonStates();
    })();

    (function () {
        const tab1 = document.getElementById('trendingTab1');
        const tab2 = document.getElementById('trendingTab2');
        const tab3 = document.getElementById('trendingTab3');

        if (!tab1 || !tab2 || !tab3) {
            return;
        }

        function resetTabs() {
            tab1.style.color = '#666';
            tab1.style.borderBottomColor = 'transparent';
            tab2.style.color = '#666';
            tab2.style.borderBottomColor = 'transparent';
            tab3.style.color = '#666';
            tab3.style.borderBottomColor = 'transparent';
        }

        tab1.addEventListener('click', function () {
            resetTabs();
            tab1.style.color = 'var(--brand-primary)';
            tab1.style.borderBottomColor = 'var(--brand-primary)';
        });

        tab2.addEventListener('click', function () {
            resetTabs();
            tab2.style.color = 'var(--brand-primary)';
            tab2.style.borderBottomColor = 'var(--brand-primary)';
        });

        tab3.addEventListener('click', function () {
            resetTabs();
            tab3.style.color = 'var(--brand-primary)';
            tab3.style.borderBottomColor = 'var(--brand-primary)';
        });
    })();
</script>

<!-- promo dots removed -->

    <!-- Featured moved below categories -->

<!-- Testimonials / Reviews -->
<section id="testimonials" class="full-bleed" style="background: linear-gradient(180deg, #f7f2ea 0%, #f3efe6 100%); padding: 48px 0;">
    <div class="inner">
        <div class="d-flex align-items-start justify-content-between mb-4">
            <div>
                <h2 style="font-size:2.25rem; font-weight:800; color:var(--brand-primary); margin:0 0 8px 0;">Fashion That Speaks for Itself</h2>
                <p style="color:var(--text-muted); max-width:760px; margin:0;">Hear what our happy customers say about their shopping experience and favorite styles. Real reviews from real fashion lovers.</p>
            </div>
            <div>
                <a href="#" class="see-all-btn">See all <i class="bi bi-arrow-up-right" style="margin-left:4px;"></i></a>
            </div>
        </div>

        <div class="row g-4 justify-content-center">
            @foreach(array_slice($customerReviews, 0, 3) as $review)
                <div class="col-lg-4 col-md-6 d-flex">
                    <div class="review-card" style="width:100%; border-radius:12px; padding:28px; text-align:left;">
                        <div style="display:flex; gap:8px; align-items:center; margin-bottom:12px;">
                            <div style="color:var(--brand-accent); font-weight:800; letter-spacing:2px;">★★★★★</div>
                        </div>
                        <div class="review-text" style="min-height:120px; color:#5f6880;">{{ $review['text'] }}</div>
                        <div style="display:flex; align-items:center; gap:12px; margin-top:14px;">
                            <img src="{{ $review['photo'] }}" alt="{{ $review['name'] }}" class="review-avatar" style="width:56px; height:56px;">
                            <div>
                                <div style="font-weight:700; color:var(--brand-primary);">{{ $review['name'] }}</div>
                                <div style="font-size:0.9rem; color:var(--text-muted);">{{ $review['role'] ?? 'Customer' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Footer inserted into home view -->
<footer style="background:#5a2f21;color:#f6efe4;padding:64px 48px 28px 48px;margin:0;width:100vw;position:relative;left:50%;right:50%;margin-left:-50vw;margin-right:-50vw;">
    <div class="inner" style="max-width:100%;margin:0 auto;padding:0;">
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr 1fr;gap:16px;align-items:start;margin-bottom:16px;">
            <div>
                <a href="{{ route('home') }}" style="display:inline-flex;align-items:center;gap:12px;margin-bottom:10px;text-decoration:none;color:inherit;">
                    @if(file_exists(public_path('images/logo.png')))
                        <img src="{{ asset('images/logo.png') }}" alt="Thrifting logo" style="width:56px;height:56px;object-fit:contain;border-radius:8px;margin-right:6px;">
                    @else
                        <i class="bi bi-handbag-fill" style="font-size:1.5rem;color:#bba690"></i>
                    @endif
                    <span style="font-weight:800;color:#f6efe4;">Thrifting</span>
                </a>
                <p style="max-width:360px;color:rgba(255,255,255,0.9);">Sustainably sourced thrift fashion — quality pieces, curated with care for a circular wardrobe.</p>
                <div style="margin-top:10px;">
                    <div style="border:1px dashed rgba(255,255,255,0.12);padding:10px 12px;border-radius:12px;display:inline-flex;gap:6px;align-items:center;">
                        <i class="bi bi-seedling" style="font-size:1.05rem;color:rgba(255,255,255,0.9);"></i>
                        <div style="color:rgba(255,255,255,0.95);">Building something sustainable. More features coming soon!</div>
                    </div>
                </div>
            </div>

            <div>
                <h6 style="font-weight:700;color:#f6efe4;margin-bottom:8px;">Main Pages</h6>
                <ul style="list-style:none;padding:0;margin:0;color:rgba(255,255,255,0.95);">
                    <li style="margin-bottom:6px;"><a href="{{ route('home') }}" style="color:inherit;text-decoration:none;">Home</a></li>
                    <li style="margin-bottom:6px;"><a href="{{ route('about') }}" style="color:inherit;text-decoration:none;">About</a></li>
                    <li style="margin-bottom:6px;"><a href="{{ route('explore.collection') }}" style="color:inherit;text-decoration:none;">Category</a></li>
                </ul>
            </div>

            <div>
                <h6 style="font-weight:700;color:#f6efe4;margin-bottom:8px;">Utility</h6>
                <ul style="list-style:none;padding:0;margin:0;color:rgba(255,255,255,0.95);">
                    <li style="margin-bottom:6px;"><a href="{{ route('auth.login') }}" style="color:inherit;text-decoration:none;">Login</a></li>
                    <li style="margin-bottom:6px;"><a href="{{ route('auth.register') }}" style="color:inherit;text-decoration:none;">Register</a></li>
                    <li style="margin-bottom:6px;"><a href="{{ route('password.request') }}" style="color:inherit;text-decoration:none;">Password reset</a></li>
                </ul>
            </div>

            <div>
                <h6 style="font-weight:700;color:#f6efe4;margin-bottom:8px;">Contact Us</h6>
                <ul style="list-style:none;padding:0;margin:0;color:rgba(255,255,255,0.95);">
                    <li style="display:flex;align-items:center;gap:6px;margin-bottom:6px;"><i class="bi bi-telephone-fill"></i> +975 77880128</li>
                    <li style="display:flex;align-items:center;gap:6px;margin-bottom:6px;"><i class="bi bi-envelope-fill"></i> 11303000337@rim.edu.bt</li>
                    <li style="display:flex;align-items:center;gap:6px;margin-bottom:6px;"><i class="bi bi-geo-alt-fill"></i> Semtokha, Thimphu, Bhutan</li>
                </ul>
                <div style="margin-top:10px;">
                    <div style="border:1px dashed rgba(255,255,255,0.12);padding:10px 12px;border-radius:12px;display:inline-flex;gap:6px;align-items:center;color:rgba(255,255,255,0.95);">
                        <i class="bi bi-clock-history" style="color:rgba(255,255,255,0.9);"></i>
                        <div>We're just getting started. Stay tuned for updates!</div>
                    </div>
                </div>
            </div>
        </div>

        <div style="border-top:1px solid rgba(255,255,255,0.06);padding-top:12px;text-align:center;color:rgba(255,255,255,0.9);">
            © 2026 Thrifting. All rights reserved.
        </div>
    </div>
</footer>

@endsection
