<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SellerController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/shop-now', [HomeController::class, 'shopNow'])->name('shop.now');
Route::get('/explore-collection', [HomeController::class, 'exploreCollection'])->name('explore.collection');
Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');
Route::get('/categories/{slug}', [HomeController::class, 'category'])->name('categories.show');
Route::get('/shopping-cart', [CartController::class, 'guestIndex'])->name('cart.guest');
Route::get('/wishlist', [HomeController::class, 'wishlist'])->name('wishlist');
Route::get('/api/wishlist-items', [HomeController::class, 'wishlistItems'])->name('api.wishlist.items');
// Public endpoint for guests to add items to a session-backed cart
Route::post('/guest-cart/{itemId}', [CartController::class, 'storeGuest'])->name('cart.store.guest');
Route::delete('/guest-cart/{itemId}', [CartController::class, 'destroyGuest'])->name('cart.destroy.guest');
Route::get('/items/{id}', [HomeController::class, 'show'])->name('items.show');
Route::view('/help', 'help')->name('help');

Route::get('/login', [AuthController::class, 'showLogin'])->name('auth.login');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login.submit');
Route::get('/register', [AuthController::class, 'showRegister'])->name('auth.register');
Route::post('/register', [AuthController::class, 'register'])->name('auth.register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');

// OAuth Social Login Routes
Route::get('/auth/social/redirect/{provider}', [AuthController::class, 'redirectToOAuth'])->name('auth.social.redirect');
Route::get('/auth/social/callback/{provider}', [AuthController::class, 'handleOAuthCallback'])->name('auth.social.callback');

// Simple password reset request page (non-functional placeholder)
Route::get('/password/forgot', function () {
    return view('auth.password_request');
})->name('password.request');

Route::post('/password/forgot', function (Request $request) {
    $request->validate(['email' => ['required', 'email']]);
    return back()->with('status', 'If an account with that email exists, we have sent password reset instructions.');
})->name('password.email');

Route::middleware('role:customer')->group(function () {
    Route::get('/profile', [OrderController::class, 'customerProfile'])->name('customer.profile');
    
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::get('/api/cart-status', [CartController::class, 'getCartStatus'])->name('cart.status');
    Route::post('/cart/delivery-location', [CartController::class, 'storeDeliveryLocation'])->name('cart.delivery-location');
    Route::post('/cart/{itemId}', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/cart/{cartItemId}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cartItemId}', [CartController::class, 'destroy'])->name('cart.destroy');

    // New checkout flow
    Route::get('/checkout/cart', [OrderController::class, 'cart'])->name('cart.checkout');
    Route::get('/checkout/shipping', [OrderController::class, 'shippingForm'])->name('checkout.shipping');
    Route::post('/checkout/shipping', [OrderController::class, 'storeShippingInfo'])->name('orders.store_shipping');
    Route::get('/checkout/payment', [OrderController::class, 'paymentForm'])->name('orders.payment.form');
    Route::post('/checkout/payment', [OrderController::class, 'submitPayment'])->name('orders.payment.submit');
    Route::get('/checkout/review', [OrderController::class, 'reviewOrder'])->name('orders.review');
    Route::post('/checkout/review', [OrderController::class, 'placeOrder'])->name('orders.place');
    Route::get('/checkout/confirmation/{orderId}', [OrderController::class, 'orderConfirmation'])->name('orders.confirmation');

    // Legacy routes (deprecated, kept for backward compatibility)
    Route::redirect('/checkout', '/checkout/cart')->name('orders.checkout');
    Route::get('/shipping', [OrderController::class, 'shipping'])->name('orders.shipping.legacy');
    Route::post('/orders', [OrderController::class, 'placeOrder'])->name('orders.place.legacy');
    Route::get('/orders/{orderId}/payment', [OrderController::class, 'paymentForm'])->name('orders.payment.form.legacy');
    Route::post('/orders/{orderId}/payment', [OrderController::class, 'submitPayment'])->name('orders.payment.submit.legacy');
    Route::get('/my-orders', [OrderController::class, 'myOrders'])->name('orders.my');
    Route::post('/orders/{orderId}/cancel', [OrderController::class, 'cancelOrder'])->name('orders.cancel');
});

Route::get('/track/{orderNumber}', [OrderController::class, 'track'])->name('orders.track');

Route::middleware('role:seller')->group(function () {
    Route::get('/seller/dashboard', [SellerController::class, 'dashboard'])->name('seller.dashboard');
    Route::get('/seller/items/create', [SellerController::class, 'createItem'])->name('seller.items.create');
    Route::post('/seller/items', [SellerController::class, 'storeItem'])->name('seller.items.store');
    Route::post('/seller/items/{itemId}/toggle', [SellerController::class, 'toggleItemVisibility'])->name('seller.items.toggle');
    Route::delete('/seller/items/{itemId}', [SellerController::class, 'destroyItem'])->name('seller.items.destroy');

    Route::get('/seller/orders', [SellerController::class, 'orders'])->name('seller.orders');
    Route::get('/seller/orders/{orderItemId}', [SellerController::class, 'orderDetail'])->name('seller.order.detail');
    Route::get('/seller/analytics', [SellerController::class, 'analytics'])->name('seller.analytics');
    Route::get('/seller/settings', [SellerController::class, 'settings'])->name('seller.settings');
    Route::get('/seller/products', [SellerController::class, 'products'])->name('seller.products');
    Route::get('/seller/items/{itemId}/edit', [SellerController::class, 'editItem'])->name('seller.items.edit');
    Route::post('/seller/items/{itemId}/update', [SellerController::class, 'updateItem'])->name('seller.items.update');
    Route::get('/seller/payments', [SellerController::class, 'payments'])->name('seller.payments');
    Route::post('/seller/payments/request-early-payout', [SellerController::class, 'requestEarlyPayout'])->name('seller.payments.request-early-payout');
    Route::get('/seller/payments/download-statement', [SellerController::class, 'downloadStatement'])->name('seller.payments.download-statement');
    Route::get('/seller/payouts', [SellerController::class, 'payouts'])->name('seller.payouts');
    Route::get('/seller/delivery', [SellerController::class, 'delivery'])->name('seller.delivery');
    Route::post('/seller/delivery/{trackingId}/assign', [SellerController::class, 'assignDeliveryStaff'])->name('seller.delivery.assign');
    Route::post('/seller/delivery/{trackingId}/status', [SellerController::class, 'updateDeliveryStatus'])->name('seller.delivery.status.update');
    Route::get('/seller/members', [SellerController::class, 'members'])->name('seller.members');
    Route::get('/seller/customers/{customerId}', [SellerController::class, 'customerDetail'])->name('seller.customer.detail');
    Route::get('/seller/support', [SellerController::class, 'support'])->name('seller.support');
    Route::post('/seller/support/reply', [SellerController::class, 'replySupport'])->name('seller.support.reply');
    Route::post('/seller/settings', [SellerController::class, 'updateSettings'])->name('seller.settings.update');
    
    // Seller Availability Management
    Route::get('/seller/availability', [SellerController::class, 'availabilityIndex'])->name('seller.availability');
    Route::post('/seller/availability', [SellerController::class, 'storeAvailability'])->name('seller.availability.store');
    Route::delete('/seller/availability/{id}', [SellerController::class, 'destroyAvailability'])->name('seller.availability.destroy');
    Route::post('/seller/timeslots', [SellerController::class, 'storeTimeSlot'])->name('seller.timeslots.store');
    Route::delete('/seller/timeslots/{id}', [SellerController::class, 'destroyTimeSlot'])->name('seller.timeslots.destroy');
});

// Admin routes: render admin dashboard view
use App\Http\Controllers\AdminController;

// Public admin login page
Route::get('/admin/login', function () {
    return view('admin.login');
})->name('admin.login');
// Handle admin login form submission using existing AuthController logic
Route::post('/admin/login', [App\Http\Controllers\AuthController::class, 'login'])->name('admin.login.submit');

// Delivery staff login (public link)
Route::get('/delivery/login', function () {
    return view('delivery.login');
})->name('delivery.login');
Route::post('/delivery/login', [App\Http\Controllers\AuthController::class, 'login'])->name('delivery.login.submit');

// Admin & Delivery registration pages
Route::get('/admin/register', function () {
    return view('admin.register');
})->name('admin.register');
Route::post('/admin/register', [App\Http\Controllers\AuthController::class, 'register'])->name('admin.register.submit');

Route::get('/delivery/register', function () {
    return view('delivery.register');
})->name('delivery.register');
Route::post('/delivery/register', [App\Http\Controllers\AuthController::class, 'register'])->name('delivery.register.submit');

Route::middleware('role:admin')->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/admin/payments', [AdminController::class, 'paymentsDashboard'])->name('admin.payments');
        Route::get('/admin/orders', [AdminController::class, 'ordersDashboard'])->name('admin.orders');
        Route::get('/admin/orders/{orderId}', [AdminController::class, 'orderDetail'])->name('admin.orders.show');
        Route::post('/admin/orders/{orderId}/status', [AdminController::class, 'updateOrderStatus'])->name('admin.orders.update-status');
        Route::post('/admin/orders/{orderId}/cancel', [AdminController::class, 'cancelOrder'])->name('admin.orders.cancel');
        Route::post('/admin/orders/{orderId}/refund', [AdminController::class, 'refundOrder'])->name('admin.orders.refund');
        Route::post('/admin/orders/{orderId}/dispute', [AdminController::class, 'markOrderDisputed'])->name('admin.orders.dispute');
        Route::get('/admin/commissions', [AdminController::class, 'commissions'])->name('admin.commissions');
        Route::get('/admin/deliveries', [AdminController::class, 'deliveries'])->name('admin.deliveries');
        Route::get('/admin/deliveries/{deliveryId}', [AdminController::class, 'deliveryDetail'])->name('admin.deliveries.show');
        Route::post('/admin/deliveries/{deliveryId}/assign', [AdminController::class, 'assignDeliveryStaff'])->name('admin.deliveries.assign');
        Route::post('/admin/deliveries/{deliveryId}/status', [AdminController::class, 'updateDeliveryStatus'])->name('admin.deliveries.update-status');
        Route::get('/admin/reports', [AdminController::class, 'reports'])->name('admin.reports');
        Route::get('/admin/settings', [AdminController::class, 'settings'])->name('admin.settings');
        Route::post('/admin/settings', [AdminController::class, 'updateSettings'])->name('admin.settings.update');
    
    // seller payouts
    Route::get('/admin/payouts', [AdminController::class, 'payouts'])->name('admin.payouts');
    Route::get('/admin/payouts/{id}/details', [AdminController::class, 'payoutDetails'])->name('admin.payouts.details');
    Route::post('/admin/payouts/{id}/process', [AdminController::class, 'processPayout'])->name('admin.payouts.process');
    Route::post('/admin/payouts/{id}/release', [AdminController::class, 'releasePayout'])->name('admin.payouts.release');
    Route::post('/admin/payouts/{id}/reject', [AdminController::class, 'rejectPayout'])->name('admin.payouts.reject');
    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
    Route::get('/admin/users/create', [AdminController::class, 'createUser'])->name('admin.users.create');
    Route::post('/admin/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
    Route::get('/admin/users/{role}/{id}/edit', [AdminController::class, 'editUser'])->name('admin.users.edit');
    Route::patch('/admin/users/{role}/{id}', [AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::get('/admin/users/{role}/{id}', [AdminController::class, 'showUser'])->name('admin.users.show');
    Route::post('/admin/users/{role}/{id}/flag', [AdminController::class, 'flagUser'])->name('admin.users.flag');
    Route::get('/admin/product', [AdminController::class, 'products'])->name('admin.products');
    Route::get('/admin/categories', [AdminController::class, 'categories'])->name('admin.categories.index');
    Route::post('/admin/categories', [AdminController::class, 'storeCategory'])->name('admin.categories.store');
    Route::post('/admin/categories/{categoryId}', [AdminController::class, 'updateCategory'])->name('admin.categories.update');
    Route::delete('/admin/categories/{categoryId}', [AdminController::class, 'destroyCategory'])->name('admin.categories.destroy');
    Route::get('/admin/discounts', [AdminController::class, 'discounts'])->name('admin.discounts');
    Route::get('/admin/reviews', [AdminController::class, 'reviews'])->name('admin.reviews');
    Route::post('/admin/reviews/{reviewId}/moderate', [AdminController::class, 'moderateReview'])->name('admin.reviews.moderate');
    Route::post('/admin/discounts', [AdminController::class, 'storeDiscount'])->name('admin.discounts.store');
    Route::post('/admin/discounts/{discountId}/update', [AdminController::class, 'updateDiscount'])->name('admin.discounts.update');
    Route::delete('/admin/discounts/{discountId}', [AdminController::class, 'deleteDiscount'])->name('admin.discounts.delete');
    Route::get('/admin/products/pending', [AdminController::class, 'pending'])->name('admin.products.pending');
    Route::get('/admin/items/{itemId}/verify', [AdminController::class, 'productVerify'])->name('admin.product.verify');
    Route::post('/admin/product/review/{itemId}', [AdminController::class, 'review'])->name('admin.product.review');
    // Feature/unfeature items
    Route::post('/admin/items/{itemId}/feature', [\App\Http\Controllers\FeatureController::class, 'feature'])->name('admin.items.feature');
    Route::post('/admin/items/{itemId}/unfeature', [\App\Http\Controllers\FeatureController::class, 'unfeature'])->name('admin.items.unfeature');
    Route::get('/admin/items/{itemId}/images/{index}/verify', [AdminController::class, 'verifyImage'])->name('admin.image.verify');
    Route::post('/admin/items/{itemId}/images/{index}/review', [AdminController::class, 'reviewImage'])->name('admin.image.review');
    // Admin edit product
    Route::get('/admin/items/{itemId}/edit', [AdminController::class, 'editProduct'])->name('admin.product.edit');
    Route::post('/admin/items/{itemId}/update', [AdminController::class, 'updateProduct'])->name('admin.product.update');
    Route::post('/admin/users/{role}/{id}/toggle', [AdminController::class, 'toggleUserStatus'])->name('admin.users.toggle');
});

Route::middleware('role:delivery_staff')->group(function () {
    Route::get('/delivery/dashboard', [DeliveryController::class, 'dashboard'])->name('delivery.dashboard');
    Route::get('/delivery/orders', [DeliveryController::class, 'orders'])->name('delivery.orders');
    Route::post('/delivery/orders/{orderId}/assign', [DeliveryController::class, 'assignOrder'])->name('delivery.orders.assign');
    Route::get('/delivery/deliveries', [DeliveryController::class, 'deliveries'])->name('delivery.deliveries');
    Route::get('/delivery/deliveries/active', [DeliveryController::class, 'activeDeliveries'])->name('delivery.deliveries.active');
    Route::get('/delivery/deliveries/completed', [DeliveryController::class, 'completedDeliveries'])->name('delivery.deliveries.completed');
    Route::get('/delivery/deliveries/failed', [DeliveryController::class, 'failedDeliveries'])->name('delivery.deliveries.failed');
    Route::get('/delivery/routes', [DeliveryController::class, 'routes'])->name('delivery.routes');
    Route::get('/delivery/routes/optimize', [DeliveryController::class, 'optimizeRoutes'])->name('delivery.routes.optimize');
    Route::get('/delivery/routes/daily-plan', [DeliveryController::class, 'dailyRoutePlan'])->name('delivery.routes.daily-plan');
    Route::get('/delivery/tracking', [DeliveryController::class, 'tracking'])->name('delivery.tracking');
    Route::get('/delivery/staff', [DeliveryController::class, 'staff'])->name('delivery.staff');
    Route::get('/delivery/staff/{staffId}', [DeliveryController::class, 'staffDetail'])->name('delivery.staff.detail');
    Route::post('/delivery/staff/{staffId}/availability', [DeliveryController::class, 'updateStaffAvailability'])->name('delivery.staff.availability');
    Route::get('/delivery/dzongkhags', [DeliveryController::class, 'dzongkhags'])->name('delivery.dzongkhags');
    Route::post('/delivery/dzongkhags', [DeliveryController::class, 'storeDzongkhag'])->name('delivery.dzongkhags.store');
    Route::post('/delivery/dzongkhags/{dzongkhagId}', [DeliveryController::class, 'updateDzongkhag'])->name('delivery.dzongkhags.update');
    Route::delete('/delivery/dzongkhags/{dzongkhagId}', [DeliveryController::class, 'destroyDzongkhag'])->name('delivery.dzongkhags.destroy');
    Route::get('/delivery/reports', [DeliveryController::class, 'reports'])->name('delivery.reports');
    Route::get('/delivery/reports/dzongkhag', [DeliveryController::class, 'dzongkhagReports'])->name('delivery.reports.dzongkhag');
    Route::get('/delivery/reports/performance', [DeliveryController::class, 'performanceReports'])->name('delivery.reports.performance');
    Route::get('/delivery/payments', [DeliveryController::class, 'payments'])->name('delivery.payments');
    Route::get('/delivery/payments/earnings', [DeliveryController::class, 'riderEarnings'])->name('delivery.payments.earnings');
    Route::get('/delivery/payments/cod', [DeliveryController::class, 'codTracking'])->name('delivery.payments.cod');
    Route::post('/delivery/payments/{paymentId}/settle', [DeliveryController::class, 'settlePayment'])->name('delivery.payments.settle');
    Route::get('/delivery/notifications', [DeliveryController::class, 'notifications'])->name('delivery.notifications');
    Route::post('/delivery/notifications/{notificationId}/read', [DeliveryController::class, 'markNotificationRead'])->name('delivery.notifications.read');
    Route::get('/delivery/settings', [DeliveryController::class, 'settings'])->name('delivery.settings');
    Route::post('/delivery/settings', [DeliveryController::class, 'updateSettings'])->name('delivery.settings.update');
    Route::post('/delivery/{deliveryId}/status', [DeliveryController::class, 'updateStatus'])->name('delivery.status.update');
});

Route::get('/admin/discounts/add', function () {
    $products = DB::table('items')
        ->select('items_id', 'name', 'price', 'quantity', 'image_path')
        ->orderBy('name')
        ->get();

    $categories = DB::table('categories')
        ->select('categories_id', 'name')
        ->orderBy('name')
        ->get();

    return view('admin.add_discount', compact('products', 'categories'));
})->name('admin.discounts.add');

// Checkout Routes
Route::prefix('checkout')->name('checkout.')->group(function () {
    Route::get('/cart', [CheckoutController::class, 'cart'])->name('cart');
    Route::get('/shipping', [CheckoutController::class, 'shipping'])->name('shipping');
    Route::get('/payment', [CheckoutController::class, 'payment'])->name('payment');
    Route::get('/review', [CheckoutController::class, 'review'])->name('review');
    Route::get('/confirmation', [CheckoutController::class, 'confirmation'])->name('confirmation');
});

