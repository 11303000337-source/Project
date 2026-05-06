@extends('layouts.app')

@section('content')
<style>
    .wishlist-page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 24px;
    }
    .wishlist-page-header h3 {
        margin: 0;
        font-size: 2.35rem;
        font-weight: 800;
        color: #111827;
    }
    .wishlist-card {
        border: 1px solid #e8eaf3;
        border-radius: 18px;
        overflow: hidden;
        min-height: 360px;
        display: flex;
        flex-direction: column;
        background: #fff;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
    }
    .wishlist-card img {
        width: 100%;
        height: 220px;
        object-fit: cover;
        object-position: center;
        display: block;
        background: #f4f6f9;
    }
    .wishlist-card-body {
        padding: 18px 20px 20px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }
    .wishlist-card-title {
        font-size: 1.1rem;
        font-weight: 800;
        margin: 0 0 10px;
        color: #111827;
    }
    .wishlist-card-meta {
        margin: 0 0 12px;
        color: #57606c;
        font-size: 0.96rem;
        line-height: 1.5;
    }
    .wishlist-card-price {
        font-size: 1.35rem;
        font-weight: 800;
        color: #1656bf;
        margin: 0 0 16px;
    }
    .wishlist-card-price .strike {
        text-decoration: line-through;
        color: #8892a3;
        font-size: 0.8rem;
        margin-right: 8px;
        font-weight: 600;
    }
    .wishlist-card-actions {
        margin-top: auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
    }
    .wishlist-card-actions .btn {
        flex: 1 1 140px;
    }
    .wishlist-card-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 12px;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 700;
        color: #fff;
        background: #6b7280;
    }
    .wishlist-empty-state {
        padding: 28px;
        background: #f5f7fb;
        border: 1px dashed #d5dce5;
        border-radius: 18px;
        text-align: center;
        color: #475569;
    }
</style>

<div class="wishlist-page-header">
    <h3>My Wishlist</h3>
    <div class="wishlist-page-subtitle">All items you've saved for later appear here.</div>
</div>

<div id="wishlist-content" class="row g-4">
    <div class="col-12">
        <div class="wishlist-empty-state" id="wishlist-loading">Loading your wishlist...</div>
    </div>
</div>

<script>
    function renderWishlist(items) {
        const container = document.getElementById('wishlist-content');
        if (!container) {
            return;
        }

        if (!items || !items.length) {
            container.innerHTML = `
                <div class="col-12">
                    <div class="wishlist-empty-state">
                        <h4 style="margin-top:0;">Your wishlist is empty</h4>
                        <p style="margin:0.5rem 0 0;">Add products to your wishlist by clicking the heart icon on any item.</p>
                        <a href="{{ route('home') }}" class="btn btn-outline-primary mt-3">Continue Shopping</a>
                    </div>
                </div>
            `;
            return;
        }

        container.innerHTML = items.map(item => {
            const hasDiscount = item.has_discount;
            const price = item.final_price ?? item.price ?? 0;
            const original = hasDiscount ? item.original_price : null;
            const isSold = item.stock_state === 'sold';
            const itemUrl = '/items/' + (item.items_id ?? item.id ?? 0);

            return `
                <div class="col-md-6 col-lg-4">
                    <div class="wishlist-card">
                        <a href="${itemUrl}" style="text-decoration:none;color:inherit;">
                            <img src="${item.image_path ? '/storage/' + item.image_path : 'https://via.placeholder.com/600x400?text=No+Image'}" alt="${item.name ?? 'Wishlist item'}">
                        </a>
                        <div class="wishlist-card-body">
                            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:10px;margin-bottom:12px;">
                                <div>
                                    <h4 class="wishlist-card-title">${item.name ?? 'Product'}</h4>
                                    <p class="wishlist-card-meta">${item.category_name ?? 'Category'} &middot; ${item.location ?? 'Bhutan'}</p>
                                </div>
                                ${isSold ? '<span class="wishlist-card-badge">Sold</span>' : ''}
                            </div>

                            <p class="wishlist-card-price">
                                ${original ? `<span class="strike">Nu. ${Number(original).toFixed(2)}</span>` : ''}
                                Nu. ${Number(price).toFixed(2)}
                            </p>
                            <div class="wishlist-card-actions">
                                <button type="button" class="btn btn-outline-danger wishlist-remove-btn" data-item-id="${item.items_id}">Remove</button>
                                ${isSold ? '<button type="button" class="btn btn-secondary" disabled>Unavailable</button>' : `<button type="button" class="btn btn-primary wishlist-add-to-cart-btn" data-item-id="${item.items_id}" data-item-price="${Number(price).toFixed(2)}">Add to Cart</button>`}
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }).join('');

        bindWishlistPageButtons();
    }

    function fetchWishlistItems() {
        const ids = getWishlistItems();
        const container = document.getElementById('wishlist-content');
        if (!container) {
            return;
        }

        if (!ids || !ids.length) {
            renderWishlist([]);
            return;
        }

        const query = new URLSearchParams();
        query.set('ids', ids.join(','));

        fetch('/api/wishlist-items?' + query.toString())
            .then(response => response.json())
            .then(data => {
                renderWishlist(data.items || []);
            })
            .catch(() => {
                container.innerHTML = `
                    <div class="col-12">
                        <div class="wishlist-empty-state">
                            <h4 style="margin-top:0;">Unable to load wishlist</h4>
                            <p>Please refresh the page or try again later.</p>
                        </div>
                    </div>
                `;
            });
    }

    function bindWishlistPageButtons() {
        document.querySelectorAll('.wishlist-remove-btn').forEach(btn => {
            btn.removeEventListener('click', handleWishlistRemove);
            btn.addEventListener('click', handleWishlistRemove);
        });

        document.querySelectorAll('.wishlist-add-to-cart-btn').forEach(btn => {
            btn.removeEventListener('click', handleWishlistAddToCart);
            btn.addEventListener('click', handleWishlistAddToCart);
        });
    }

    function handleWishlistRemove(event) {
        const itemId = event.currentTarget.dataset.itemId;
        if (!itemId) {
            return;
        }
        removeFromWishlist(itemId);
        setTimeout(fetchWishlistItems, 100);
    }

    function handleWishlistAddToCart(event) {
        const button = event.currentTarget;
        const itemId = button.dataset.itemId;
        if (!itemId) {
            return;
        }
        const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
        const targetRoute = {{ session('auth_role') === 'customer' ? 'true' : 'false' }} ? `/cart/${itemId}` : `/guest-cart/${itemId}`;
        const formData = new URLSearchParams();
        formData.append('quantity', '1');

        fetch(targetRoute, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-CSRF-TOKEN': token
            },
            body: formData.toString(),
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Failed to add item to cart');
            }
            showNotification('Added to cart!');
            window.location.href = '{{ session('auth_role') === 'customer' ? route('cart.index') : route('cart.guest') }}';
        })
        .catch(() => {
            showNotification('Unable to add to cart. Please try again.');
        });
    }

    window.addEventListener('load', fetchWishlistItems);
</script>
@endsection
