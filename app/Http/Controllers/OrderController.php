<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Support\DiscountHelper;

class OrderController extends Controller
{
    /**
     * Get delivery fee based on dzongkhag
     */
    private function getDeliveryFee($dzongkhag)
    {
        $delivery = config('delivery.dzongkhags');
        return $delivery[$dzongkhag]['delivery_fee'] ?? 100;
    }

    /**
     * Cart page - Step 1
     */
    public function cart(Request $request)
    {
        $customerId = (int) $request->session()->get('auth_id');
        $activeDiscount = DiscountHelper::getActiveDiscount();

        $cartItems = DB::table('cart_items')
            ->join('items', 'cart_items.item_id', '=', 'items.items_id')
            ->join('item_images', function($join) {
                $join->on('items.items_id', '=', 'item_images.item_id')
                    ->whereRaw('item_images.item_images_id = (
                        SELECT MIN(item_images_id) FROM item_images WHERE item_id = items.items_id
                    )');
            })
            ->where('cart_items.customer_id', $customerId)
            ->select(
                'cart_items.cart_items_id',
                'items.items_id',
                'items.name',
                'items.price',
                'items.quantity as available_qty',
                'cart_items.quantity',
                'item_images.image_url'
            )
            ->get()
            ->map(function ($row) use ($activeDiscount) {
                return DiscountHelper::decorateItem($row, $activeDiscount);
            });

        if ($cartItems->isEmpty()) {
            return redirect()->route('home')->with('info', 'Your cart is empty.');
        }

        $subtotal = $cartItems->sum(fn ($row) => $row->quantity * $row->final_price);

        return view('orders.cart', compact('cartItems', 'subtotal'));
    }

    /**
     * Shipping/Address & Payment Method page - Step 2
     * Now handles multi-seller shipping with per-seller date/time selection
     */
    public function shippingForm(Request $request)
    {
        $customerId = (int) $request->session()->get('auth_id');
        $customer = DB::table('customers')->where('customer_id', $customerId)->first();

        // Get dzongkhags from database
        $dzongkhags = \App\Models\Dzongkhag::where('is_active', true)
            ->with('gewogs', function ($query) {
                $query->where('is_active', true)->orderBy('name');
            })
            ->orderBy('name')
            ->get();

        $selectedDzongkhag = $request->session()->get('selected_dzongkhag');
        $activeDiscount = DiscountHelper::getActiveDiscount();

        // Get cart items with seller information
        $cartItems = DB::table('cart_items')
            ->join('items', 'cart_items.item_id', '=', 'items.items_id')
            ->join('sellers', 'items.seller_id', '=', 'sellers.seller_id')
            ->join('item_images', function($join) {
                $join->on('items.items_id', '=', 'item_images.item_id')
                    ->whereRaw('item_images.item_images_id = (
                        SELECT MIN(item_images_id) FROM item_images WHERE item_id = items.items_id
                    )');
            })
            ->where('cart_items.customer_id', $customerId)
            ->select(
                'cart_items.*',
                'items.items_id',
                'items.name',
                'items.seller_id',
                'items.price',
                'items.quantity as available_qty',
                'sellers.seller_id',
                'sellers.first_name as seller_first_name',
                'sellers.last_name as seller_last_name',
                'sellers.address as seller_address',
                'item_images.image_url'
            )
            ->get()
            ->map(function ($row) use ($activeDiscount) {
                return DiscountHelper::decorateItem($row, $activeDiscount);
            });

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        // Group items by seller
        $sellerGroups = $cartItems->groupBy('seller_id')->map(function ($items) {
            $firstItem = $items->first();
            return [
                'seller_id' => $firstItem->seller_id,
                'seller_name' => $firstItem->seller_first_name . ' ' . $firstItem->seller_last_name,
                'seller_address' => $firstItem->seller_address,
                'items' => $items,
                'subtotal' => $items->sum(fn ($row) => $row->quantity * $row->final_price),
            ];
        })->values();

        $subtotal = $cartItems->sum(fn ($row) => $row->quantity * $row->final_price);
        $hasMultipleSellers = $sellerGroups->count() > 1;

        return view('orders.shipping', compact(
            'customer',
            'dzongkhags',
            'selectedDzongkhag',
            'subtotal',
            'sellerGroups',
            'hasMultipleSellers'
        ));
    }

    /**
     * Store shipping information with per-seller scheduling
     */
    public function storeShippingInfo(Request $request)
    {
        // Validate personal and delivery info
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'phone_number' => 'required|string|max:20',
            'email_address' => 'required|email|max:100',
            'dzongkhag' => 'required|string|max:100',
            'gewog' => 'required|string|max:100',
            'full_address' => 'required|string',
        ]);

        // Get seller IDs from cart
        $customerId = (int) $request->session()->get('auth_id');
        $sellerIds = DB::table('cart_items')
            ->join('items', 'cart_items.item_id', '=', 'items.items_id')
            ->where('cart_items.customer_id', $customerId)
            ->pluck('items.seller_id')
            ->unique()
            ->values();

        if ($sellerIds->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        // Validate per-seller shipping methods and schedules
        $sellerShipping = [];
        $errors = [];

        foreach ($sellerIds as $sellerId) {
            $deliveryMethod = $request->input("delivery_method.{$sellerId}");
            $pickupDate = $request->input("pickup_date.{$sellerId}");
            $pickupTime = $request->input("pickup_time.{$sellerId}");

            // Validate delivery method
            if (!$deliveryMethod || !in_array($deliveryMethod, ['platform_delivery', 'self_pickup'])) {
                $errors["delivery_method.{$sellerId}"] = "Please select a delivery method for Seller {$sellerId}";
            }

            // If self pickup, validate date and time
            if ($deliveryMethod === 'self_pickup') {
                if (!$pickupDate || strtotime($pickupDate) <= strtotime('today')) {
                    $errors["pickup_date.{$sellerId}"] = "Please select a valid pickup date (must be tomorrow or later)";
                }
                if (!$pickupTime) {
                    $errors["pickup_time.{$sellerId}"] = "Please select a pickup time slot";
                }
            }

            $sellerShipping[$sellerId] = [
                'delivery_method' => $deliveryMethod,
                'pickup_date' => $pickupDate,
                'pickup_time' => $pickupTime,
            ];
        }

        // If there are validation errors, return with errors
        if (!empty($errors)) {
            return redirect()
                ->route('checkout.shipping')
                ->withErrors($errors)
                ->withInput();
        }

        // Store shipping info in session
        $shippingInfo = array_merge($validated, [
            'seller_shipping' => $sellerShipping,
        ]);

        $request->session()->put('shipping_info', $shippingInfo);

        return redirect()->route('checkout.payment')->with('success', 'Shipping information saved.');
    }

    /**
     * Payment page - Step 3
     */
    public function paymentForm(Request $request)
    {
        $shippingInfo = $request->session()->get('shipping_info');
        if (!$shippingInfo) {
            return redirect()->route('checkout.shipping')->with('error', 'Please complete shipping information first.');
        }

        $customerId = (int) $request->session()->get('auth_id');
        $activeDiscount = DiscountHelper::getActiveDiscount();

        $cartItems = DB::table('cart_items')
            ->join('items', 'cart_items.item_id', '=', 'items.items_id')
            ->where('cart_items.customer_id', $customerId)
            ->select('cart_items.*', 'items.price', 'items.seller_id', 'items.quantity as available_qty')
            ->get()
            ->map(function ($row) use ($activeDiscount) {
                return DiscountHelper::decorateItem($row, $activeDiscount);
            });

        $subtotal = $cartItems->sum(fn ($row) => $row->quantity * $row->final_price);
        
        // Calculate delivery fee based on per-seller shipping methods
        $deliveryFee = 0;
        $sellerShipping = $shippingInfo['seller_shipping'] ?? [];
        foreach ($sellerShipping as $sellerId => $schedule) {
            if ($schedule['delivery_method'] === 'platform_delivery') {
                $deliveryFee += $this->getDeliveryFee($shippingInfo['dzongkhag']);
            }
        }
        
        $totalAmount = $subtotal + $deliveryFee;

        // Create a temporary order object for display during checkout
        $order = (object) [
            'order_number' => 'PENDING-' . uniqid(),
            'pickup_location' => $shippingInfo['full_address'] ?? 'To be confirmed',
            'delivery_method' => !empty(array_filter($sellerShipping, fn($s) => $s['delivery_method'] === 'platform_delivery')) ? 'platform_pickup' : 'self_pickup',
            'total_amount' => $totalAmount,
            'orders_id' => 0, // Temporary, will be assigned after order is placed
        ];

        return view('orders.payment', compact('order', 'shippingInfo', 'subtotal', 'deliveryFee', 'totalAmount'));
    }

    /**
     * Review page - Step 4
     */
    public function reviewOrder(Request $request)
    {
        $shippingInfo = $request->session()->get('shipping_info');
        if (!$shippingInfo) {
            return redirect()->route('checkout.shipping')->with('error', 'Please complete shipping information first.');
        }

        $customerId = (int) $request->session()->get('auth_id');
        $activeDiscount = DiscountHelper::getActiveDiscount();

        $cartItems = DB::table('cart_items')
            ->join('items', 'cart_items.item_id', '=', 'items.items_id')
            ->join('sellers', 'items.seller_id', '=', 'sellers.seller_id')
            ->join('item_images', function($join) {
                $join->on('items.items_id', '=', 'item_images.item_id')
                    ->whereRaw('item_images.item_images_id = (
                        SELECT MIN(item_images_id) FROM item_images WHERE item_id = items.items_id
                    )');
            })
            ->where('cart_items.customer_id', $customerId)
            ->select(
                'cart_items.quantity',
                'items.name',
                'items.price',
                'items.seller_id',
                'sellers.first_name as seller_first_name',
                'sellers.last_name as seller_last_name',
                'sellers.address as seller_address',
                'item_images.image_url'
            )
            ->get()
            ->map(function ($row) use ($activeDiscount) {
                return DiscountHelper::decorateItem($row, $activeDiscount);
            });

        // Group items by seller
        $sellerGroups = $cartItems->groupBy('seller_id')->map(function ($items) {
            $firstItem = $items->first();
            return [
                'seller_id' => $firstItem->seller_id,
                'seller_name' => $firstItem->seller_first_name . ' ' . $firstItem->seller_last_name,
                'seller_address' => $firstItem->seller_address,
                'items' => $items,
                'subtotal' => $items->sum(fn ($row) => $row->quantity * $row->final_price),
            ];
        })->values();

        $subtotal = $cartItems->sum(fn ($row) => $row->quantity * $row->final_price);
        
        // Calculate delivery fee based on per-seller shipping methods
        $deliveryFee = 0;
        $sellerShipping = $shippingInfo['seller_shipping'] ?? [];
        foreach ($sellerShipping as $sellerId => $schedule) {
            if ($schedule['delivery_method'] === 'platform_delivery') {
                $deliveryFee += $this->getDeliveryFee($shippingInfo['dzongkhag']);
            }
        }
        
        $totalAmount = $subtotal + $deliveryFee;

        return view('orders.review', compact('cartItems', 'shippingInfo', 'subtotal', 'deliveryFee', 'totalAmount', 'sellerGroups'));
    }

    public function checkout(Request $request)
    {
        $customerId = (int) $request->session()->get('auth_id');
        $activeDiscount = DiscountHelper::getActiveDiscount();

        $cartItems = DB::table('cart_items')
            ->join('items', 'cart_items.item_id', '=', 'items.items_id')
            ->join('sellers', 'items.seller_id', '=', 'sellers.seller_id')
            ->where('cart_items.customer_id', $customerId)
            ->select(
                'cart_items.*',
                'items.name',
                'items.price',
                'items.seller_id',
                'items.quantity as available_qty',
                DB::raw("CONCAT(sellers.first_name, ' ', sellers.last_name) as business_name"),
                'sellers.address as location'
            )
            ->get()
            ->map(function ($row) use ($activeDiscount) {
                return DiscountHelper::decorateItem($row, $activeDiscount);
            });

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $groupedBySellerItems = $cartItems->groupBy('seller_id');
        $sellerTotals = $groupedBySellerItems->map(function ($items) {
            return [
                'seller_id' => $items->first()->seller_id,
                'business_name' => $items->first()->business_name,
                'location' => $items->first()->location,
                'items' => $items,
                'subtotal' => $items->sum(fn ($row) => $row->quantity * $row->final_price),
            ];
        })->values();

        $subtotal = $cartItems->sum(fn ($row) => $row->quantity * $row->final_price);
        $hasMultipleSellers = $groupedBySellerItems->count() > 1;

        return view('orders.checkout', compact('cartItems', 'subtotal', 'sellerTotals', 'hasMultipleSellers'));
    }

    public function shipping(Request $request)
    {
        $customerId = (int) $request->session()->get('auth_id');
        $customer = DB::table('customers')->where('customer_id', $customerId)->first();
        $activeDiscount = DiscountHelper::getActiveDiscount();

        // Get cart items with seller information
        $cartItems = DB::table('cart_items')
            ->join('items', 'cart_items.item_id', '=', 'items.items_id')
            ->join('sellers', 'items.seller_id', '=', 'sellers.seller_id')
            ->join('item_images', function($join) {
                $join->on('items.items_id', '=', 'item_images.item_id')
                    ->whereRaw('item_images.item_images_id = (
                        SELECT MIN(item_images_id) FROM item_images WHERE item_id = items.items_id
                    )');
            })
            ->where('cart_items.customer_id', $customerId)
            ->select(
                'cart_items.*',
                'items.items_id',
                'items.name',
                'items.seller_id',
                'items.price',
                'items.quantity as available_qty',
                'sellers.seller_id',
                'sellers.first_name as seller_first_name',
                'sellers.last_name as seller_last_name',
                'sellers.address as seller_address',
                'item_images.image_url'
            )
            ->get()
            ->map(function ($row) use ($activeDiscount) {
                return DiscountHelper::decorateItem($row, $activeDiscount);
            });

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        // Group items by seller
        $sellerGroups = $cartItems->groupBy('seller_id')->map(function ($items) {
            $firstItem = $items->first();
            return [
                'seller_id' => $firstItem->seller_id,
                'seller_name' => $firstItem->seller_first_name . ' ' . $firstItem->seller_last_name,
                'seller_address' => $firstItem->seller_address,
                'items' => $items,
                'subtotal' => $items->sum(fn ($row) => $row->quantity * $row->final_price),
            ];
        })->values();

        $subtotal = $cartItems->sum(fn ($row) => $row->quantity * $row->final_price);
        $selectedDzongkhag = $request->session()->get('selected_dzongkhag');
        
        // Get dzongkhags from database
        $dzongkhags = \App\Models\Dzongkhag::where('is_active', true)
            ->with('gewogs', function ($query) {
                $query->where('is_active', true)->orderBy('name');
            })
            ->orderBy('name')
            ->get();
        
        $hasMultipleSellers = $sellerGroups->count() > 1;

        return view('orders.shipping', compact(
            'customer',
            'dzongkhags',
            'selectedDzongkhag',
            'subtotal',
            'sellerGroups',
            'hasMultipleSellers'
        ));
    }

    public function placeOrder(Request $request)
    {
        $shippingInfo = $request->session()->get('shipping_info');
        if (!$shippingInfo) {
            return redirect()->route('checkout.shipping')->with('error', 'Please complete shipping information first.');
        }

        $validated = $request->validate([
            'payment_method' => 'required|in:cash_on_delivery,online_payment',
            'payment_method_type' => 'required_if:payment_method,online_payment|nullable|in:mbob,bank_transfer,wallet',
            'payment_screenshot' => 'nullable|image|max:2048',
        ]);

        $customerId = (int) $request->session()->get('auth_id');
        $activeDiscount = DiscountHelper::getActiveDiscount();

        $cartItems = DB::table('cart_items')
            ->join('items', 'cart_items.item_id', '=', 'items.items_id')
            ->where('cart_items.customer_id', $customerId)
            ->select('cart_items.*', 'items.price', 'items.seller_id', 'items.quantity as available_qty')
            ->get()
            ->map(function ($row) use ($activeDiscount) {
                return DiscountHelper::decorateItem($row, $activeDiscount);
            });

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $invalid = $cartItems->first(fn ($row) => $row->quantity > $row->available_qty);
        if ($invalid) {
            return redirect()->route('cart.index')->with('error', 'Some items exceed available stock.');
        }

        $subtotal = $cartItems->sum(fn ($row) => $row->quantity * $row->final_price);
        $deliveryFee = $this->getDeliveryFee($shippingInfo['dzongkhag']);
        $grandTotal = $subtotal + $deliveryFee;

        $orderId = DB::transaction(function () use ($validated, $cartItems, $customerId, $shippingInfo, $deliveryFee, $grandTotal) {
            $sellerShipping = $shippingInfo['seller_shipping'] ?? [];
            $firstSellerShipping = $sellerShipping ? reset($sellerShipping) : [];
            $orderDeliveryMethod = (($firstSellerShipping['delivery_method'] ?? 'platform_delivery') === 'platform_delivery') ? 'platform_pickup' : 'self_pickup';

            $orderId = DB::table('orders')->insertGetId([
                'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                'customer_id' => $customerId,
                'total_amount' => $grandTotal,
                'delivery_fee' => $deliveryFee,
                'delivery_method' => $orderDeliveryMethod,
                'first_name' => $shippingInfo['first_name'],
                'last_name' => $shippingInfo['last_name'],
                'phone_number' => $shippingInfo['phone_number'],
                'email_address' => $shippingInfo['email_address'],
                'dzongkhag' => $shippingInfo['dzongkhag'],
                'gewog' => $shippingInfo['gewog'],
                'full_address' => $shippingInfo['full_address'],
                'payment_method' => $validated['payment_method'],
                'pickup_date' => null, // Now handled per-seller
                'fulfillment_status' => 'placed',
                'payment_status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Store per-seller shipping schedules
            $sellerShipping = $shippingInfo['seller_shipping'] ?? [];
            foreach ($sellerShipping as $sellerId => $schedule) {
                DB::table('order_seller_schedules')->insert([
                    'order_id' => $orderId,
                    'seller_id' => $sellerId,
                    'delivery_method' => $schedule['delivery_method'],
                    'pickup_date' => $schedule['pickup_date'] ?? null,
                    'pickup_time' => $schedule['pickup_time'] ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            foreach ($cartItems as $row) {
                $lineTotal = $row->final_price * $row->quantity;
                $sellerReceivable = $row->seller_receivable ?? ($row->price * 0.85); // Fallback if not set
                $commission = round($sellerReceivable * $row->quantity * 0.15, 2);
                $net = round($sellerReceivable * $row->quantity, 2);

                $orderItemId = DB::table('order_items')->insertGetId([
                    'order_id' => $orderId,
                    'item_id' => $row->item_id,
                    'seller_id' => $row->seller_id,
                    'quantity' => $row->quantity,
                    'unit_price' => $row->final_price,
                    'line_total' => $lineTotal,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                DB::table('items')->where('items_id', $row->item_id)->update([
                    'quantity' => DB::raw('quantity - ' . (int) $row->quantity),
                    'sold_quantity' => DB::raw('sold_quantity + ' . (int) $row->quantity),
                    'stock_state' => DB::raw("CASE WHEN quantity - " . (int) $row->quantity . " <= 0 THEN 'sold' ELSE 'in_stock' END"),
                    'updated_at' => now(),
                ]);

                DB::table('seller_payouts')->insert([
                    'order_item_id' => $orderItemId,
                    'seller_id' => $row->seller_id,
                    'gross_amount' => $lineTotal,
                    'commission_amount' => $commission,
                    'net_amount' => $net,
                    'status' => 'pending',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                DB::table('commissions')->insert([
                    'order_id' => $orderId,
                    'seller_id' => $row->seller_id,
                    'total_amount' => $lineTotal,
                    'commission_amount' => $commission,
                    'seller_payout' => $net,
                    'status' => 'pending',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('cart_items')->where('customer_id', $customerId)->delete();

            DB::table('delivery_trackings')->insert([
                'order_id' => $orderId,
                'status' => 'Order Placed',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if ($validated['payment_method'] === 'online_payment') {
                DB::table('payments')->insert([
                    'order_id' => $orderId,
                    'customer_id' => $customerId,
                    'amount' => $grandTotal,
                    'payment_method' => $validated['payment_method_type'],
                    'bank_type' => null,
                    'payment_date' => now()->toDateString(),
                    'payment_reference' => 'PYMT-' . strtoupper(Str::random(10)),
                    'status' => 'submitted',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                DB::table('delivery_trackings')->insert([
                    'order_id' => $orderId,
                    'status' => 'Payment Submitted',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            return $orderId;
        });

        $request->session()->forget('shipping_info');

        if ($validated['payment_method'] === 'online_payment') {
            return redirect()->route('orders.confirmation', $orderId)->with('success', 'Order placed successfully! Your online payment has been submitted.');
        }

        return redirect()->route('orders.confirmation', $orderId)->with('success', 'Order placed successfully!');
    }

    /**
     * Online payment submission - Step 3b
     */
    public function submitPayment(Request $request, int $orderId)
    {
        $customerId = (int) $request->session()->get('auth_id');
        $order = DB::table('orders')->where('orders_id', $orderId)->where('customer_id', $customerId)->first();
        abort_if(!$order, 404);

        $validated = $request->validate([
            'payment_method' => 'required|in:mbob,bank_transfer,wallet',
            'bank_type' => 'nullable|in:bob,mpay,druk_pnb,bnb,tbank,boic,other',
            'payment_screenshot' => 'nullable|image|max:2048',
        ]);

        $screenshotPath = null;
        if ($request->hasFile('payment_screenshot')) {
            $screenshotPath = $request->file('payment_screenshot')->store('payments', 'public');
        }

        DB::table('payments')->insert([
            'order_id' => $order->orders_id,
            'customer_id' => $customerId,
            'amount' => $order->total_amount,
            'payment_method' => $validated['payment_method'],
            'bank_type' => $validated['bank_type'] ?? null,
            'payment_screenshot' => $screenshotPath,
            'payment_date' => now()->toDateString(),
            'payment_reference' => 'PYMT-' . strtoupper(Str::random(10)),
            'status' => 'submitted',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('orders')->where('orders_id', $order->orders_id)->update([
            'payment_status' => 'pending',
            'updated_at' => now(),
        ]);

        DB::table('delivery_trackings')->insert([
            'order_id' => $order->orders_id,
            'status' => 'Payment Submitted',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('orders.confirmation', $orderId)->with('success', 'Payment submitted! Your order is confirmed.');
    }

    /**
     * Order confirmation page - Step 5
     */
    public function orderConfirmation($orderId)
    {
        $order = DB::table('orders')
            ->where('orders_id', $orderId)
            ->first();

        abort_if(!$order, 404);

        $orderItems = DB::table('order_items')
            ->join('items', 'order_items.item_id', '=', 'items.items_id')
            ->join('item_images', function($join) {
                $join->on('items.items_id', '=', 'item_images.item_id')
                    ->whereRaw('item_images.item_images_id = (
                        SELECT MIN(item_images_id) FROM item_images WHERE item_id = items.items_id
                    )');
            })
            ->where('order_items.order_id', $orderId)
            ->select(
                'items.name',
                'order_items.quantity',
                'order_items.unit_price',
                'item_images.image_url'
            )
            ->get();

        $delivery = config('delivery.dzongkhags');
        $dzongkhagName = $delivery[$order->dzongkhag]['name'] ?? $order->dzongkhag;

        return view('orders.confirmation', compact('order', 'orderItems', 'dzongkhagName'));
    }

    public function myOrders(Request $request)
    {
        $customerId = (int) $request->session()->get('auth_id');

        $orders = DB::table('orders')
            ->select('orders.*', 'orders.fulfillment_status as status')
            ->where('customer_id', $customerId)
            ->orderByDesc('orders_id')
            ->get();

        return view('orders.my_orders', compact('orders'));
    }

    public function cancelOrder(Request $request, int $orderId)
    {
        $customerId = (int) $request->session()->get('auth_id');

        $order = DB::table('orders')
            ->where('orders_id', $orderId)
            ->where('customer_id', $customerId)
            ->first();

        abort_if(!$order, 404);

        if (in_array($order->fulfillment_status, ['shipped', 'delivered', 'cancelled'], true)) {
            return back()->with('error', 'This order cannot be cancelled at this stage.');
        }

        DB::table('orders')
            ->where('orders_id', $orderId)
            ->update([
                'fulfillment_status' => 'cancelled',
                'cancel_reason' => 'Cancelled by customer',
                'cancelled_at' => now(),
                'payment_status' => $order->payment_status === 'pending' ? 'failed' : $order->payment_status,
                'updated_at' => now(),
            ]);

        DB::table('delivery_trackings')->insert([
            'order_id' => $orderId,
            'status' => 'Order Cancelled by Customer',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Your order has been cancelled.');
    }

    public function track(string $orderNumber)
    {
        $order = DB::table('orders')->where('order_number', $orderNumber)->first();
        abort_if(!$order, 404);

        $tracking = DB::table('delivery_trackings')
            ->select('delivery_trackings.*')
            ->where('order_id', $order->orders_id)
            ->orderByDesc('delivery_trackings_id')
            ->get();

        return view('orders.track', compact('order', 'tracking'));
    }

    public function customerProfile(Request $request)
    {
        $customerId = (int) $request->session()->get('auth_id');
        
        $customer = DB::table('customers')
            ->where('customer_id', $customerId)
            ->first();
        
        if (!$customer) {
            abort(404, 'Customer not found');
        }

        return view('customer.profile', compact('customer'));
    }

    /**
     * Get gewogs (sub-districts) for a selected dzongkhag
     */
    public function getGewogs(Request $request, $dzongkhagId)
    {
        try {
            $gewogs = \App\Models\Gewog::where('dzongkhag_id', $dzongkhagId)
                ->where('is_active', true)
                ->select('id', 'name', 'code')
                ->orderBy('name')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $gewogs,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching gewogs: ' . $e->getMessage(),
            ], 500);
        }
    }
}
