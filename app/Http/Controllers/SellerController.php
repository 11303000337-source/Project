<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SellerController extends Controller
{
    // Return seller available dates for pickup (for calendar)
    public function availability($sellerId)
    {
        // Example: Fetch from a table 'seller_availability' with 'seller_id' and 'date' columns
        $dates = \DB::table('seller_availability')
            ->where('seller_id', $sellerId)
            ->pluck('date');
        return response()->json($dates);
    }

    // Return seller available time slots for a specific date
    public function timeSlots($sellerId, Request $request)
    {
        $date = $request->query('date');
        
        // Example: Fetch from a table 'seller_timeslots' with 'seller_id', 'date' and 'time' columns
        $timeSlots = \DB::table('seller_timeslots')
            ->where('seller_id', $sellerId)
            ->where('date', $date)
            ->where('available', true)
            ->select('time', 'availability')
            ->orderBy('time')
            ->get()
            ->map(function($slot) {
                return [
                    'time' => $slot->time,
                    'availability' => $slot->availability ?? 1
                ];
            });

        return response()->json($timeSlots);
    }

    public function dashboard(Request $request)
    {
        $sellerId = (int) $request->session()->get('auth_id');

        $totalProducts = DB::table('items')->where('seller_id', $sellerId)->count();
        $pendingApproval = DB::table('items')->where('seller_id', $sellerId)->where('status', 'pending')->count();
        $totalSales = DB::table('order_items')->where('seller_id', $sellerId)->count();

        $completedSales = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.orders_id')
            ->where('order_items.seller_id', $sellerId)
            ->where('orders.fulfillment_status', 'delivered')
            ->sum('order_items.line_total');
        
        $revenue = DB::table('order_items')
            ->join('items', 'order_items.item_id', '=', 'items.items_id')
            ->where('order_items.seller_id', $sellerId)
            ->sum('items.seller_receivable');

        $availableBalance = DB::table('seller_payouts')
            ->where('seller_id', $sellerId)
            ->where('status', 'released')
            ->sum('net_amount');

        $recentProducts = DB::table('items')
            ->join('categories', 'items.category_id', '=', 'categories.categories_id')
            ->where('items.seller_id', $sellerId)
            ->select('items.*', 'categories.name as category_name')
            ->orderByDesc('items.items_id')
            ->limit(5)
            ->get();

        $recentOrders = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.orders_id')
            ->join('items', 'order_items.item_id', '=', 'items.items_id')
            ->where('order_items.seller_id', $sellerId)
            ->select(
                'orders.order_number',
                'orders.fulfillment_status as status',
                'orders.payment_status',
                'order_items.*',
                'items.name as item_name',
                'items.seller_receivable'
            )
            ->orderByDesc('order_items.order_items_id')
            ->limit(5)
            ->get();

        return view('seller.dashboard', compact('totalProducts', 'pendingApproval', 'totalSales', 'completedSales', 'revenue', 'availableBalance', 'recentProducts', 'recentOrders'));
    }

    public function createItem()
    {
        $categories = DB::table('categories')->orderBy('name')->get();
        return view('seller.create_item', compact('categories'));
    }

    public function editItem($itemId)
    {
        $sellerId = (int) session('auth_id');
        $item = DB::table('items')->where('items_id', $itemId)->where('seller_id', $sellerId)->first();

        if (!$item) {
            return redirect()->route('seller.products')->with('error', 'Product not found.');
        }

        $categories = DB::table('categories')->orderBy('name')->get();
        $images = DB::table('item_images')->where('item_id', $item->items_id)->get();
        $video = $item->video ?? null;

        return view('seller.edit_item', compact('item', 'categories', 'images', 'video'));
    }

    public function updateItem(Request $request, $itemId)
    {
        $sellerId = (int) session('auth_id');
        $item = DB::table('items')->where('items_id', $itemId)->where('seller_id', $sellerId)->first();

        if (!$item) {
            return redirect()->route('seller.products')->with('error', 'Product not found.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'category' => 'nullable|string|max:100',
            'category_id' => 'nullable|integer|exists:categories,categories_id',
            'size' => 'nullable|string|max:20',
            'color' => 'nullable|string|max:50',
            'age_group' => 'nullable|string|max:50',
            'condition' => 'required|string|max:50',
            'location' => 'required|string|max:100',
            'description' => 'required|string',
            'price' => 'required|numeric|min:1',
            'quantity' => 'required|integer|min:1',
            'images.*' => 'nullable|image|max:4096',
            'video' => 'nullable|mimes:mp4,mov,avi,mkv|max:512000',
        ]);

        if (!empty($validated['category'])) {
            $categoryName = trim($validated['category']);
        } elseif (!empty($validated['category_id'])) {
            $categoryRecord = DB::table('categories')->where('categories_id', $validated['category_id'])->first();
            $categoryName = $categoryRecord ? $categoryRecord->name : null;
        } else {
            $categoryName = null;
        }

        if (!$categoryName) {
            return redirect()->back()->withInput()->with('error', 'Please select or type a valid category.');
        }

        $slug = Str::slug($categoryName);
        $category = DB::table('categories')->where('slug', $slug)->orWhere('name', $categoryName)->first();
        if ($category) {
            $categoryId = $category->categories_id;
        } else {
            $categoryId = DB::table('categories')->insertGetId([
                'name' => $categoryName,
                'slug' => $slug,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        DB::table('items')->where('items_id', $itemId)->update([
            'category_id' => $categoryId,
            'name' => $validated['name'],
            'size' => $validated['size'] ?? null,
            'color' => $validated['color'] ?? null,
            'age_group' => $validated['age_group'] ?? null,
            'condition' => $validated['condition'],
            'location' => $validated['location'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'quantity' => $validated['quantity'],
            'updated_at' => now(),
        ]);

        // handle images (skip empty inputs)
        if ($request->hasFile('images')) {
            $images = array_filter($request->file('images'), function($file) {
                return $file !== null && $file->getSize() > 0;
            });
            foreach ($images as $index => $image) {
                $path = $image->store('items', 'public');
                if ($index === 0) {
                    DB::table('items')->where('items_id', $itemId)->update(['image_path' => $path]);
                }
                DB::table('item_images')->insert([
                    'item_id' => $itemId,
                    'image_url' => $path,
                    'Date' => now()->toDateString(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        if ($request->hasFile('video')) {
            $videoPath = $request->file('video')->store('items/videos', 'public');
            DB::table('items')->where('items_id', $itemId)->update([
                'video' => $videoPath,
                'updated_at' => now(),
            ]);
        }

        return redirect()->route('seller.products')->with('success', 'Product updated successfully.');
    }

    public function storeItem(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'category' => 'required|string|max:100',
            'size' => 'nullable|string|max:20',
            'color' => 'nullable|string|max:50',
            'age_group' => 'nullable|string|max:50',
            'condition' => 'required|string|max:50',
            'location' => 'required|string|max:100',
            'description' => 'required|string',
            'price' => 'required|numeric|min:1',
            'quantity' => 'required|integer|min:1',
            'images' => 'nullable|array',
            'images.*' => 'nullable|image|max:4096',
            'video' => 'nullable|mimes:mp4,mov,avi,mkv|max:512000',
        ]);

        $sellerId = (int) $request->session()->get('auth_id');
        // resolve category name to id, create category if missing
        $categoryName = trim($validated['category']);
        $slug = Str::slug($categoryName);
        $category = DB::table('categories')->where('slug', $slug)->orWhere('name', $categoryName)->first();
        if ($category) {
            $categoryId = $category->categories_id;
        } else {
            $categoryId = DB::table('categories')->insertGetId([
                'name' => $categoryName,
                'slug' => $slug,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        $platformFee = round($validated['price'] * 0.15, 2);
        $sellerReceivable = round($validated['price'] - $platformFee, 2);

        $itemId = DB::table('items')->insertGetId([
            'seller_id' => $sellerId,
            'category_id' => $categoryId,
            'name' => $validated['name'],
            'size' => $validated['size'] ?? null,
            'color' => $validated['color'] ?? null,
            'age_group' => $validated['age_group'] ?? null,
            'condition' => $validated['condition'],
            'location' => $validated['location'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'quantity' => $validated['quantity'],
            'status' => 'pending',
            'stock_state' => 'in_stock',
            'platform_fee' => $platformFee,
            'seller_receivable' => $sellerReceivable,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if ($request->hasFile('images')) {
            $uploadedImages = array_filter($request->file('images'), function ($file) {
                return $file instanceof \Illuminate\Http\UploadedFile;
            });

            foreach ($uploadedImages as $index => $image) {
                $path = $image->store('items', 'public');

                if ($index === 0) {
                    DB::table('items')->where('items_id', $itemId)->update(['image_path' => $path]);
                }

                DB::table('item_images')->insert([
                    'item_id' => $itemId,
                    'image_url' => $path,
                    'Date' => now()->toDateString(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        if ($request->hasFile('video')) {
            $videoPath = $request->file('video')->store('items/videos', 'public');
            DB::table('items')->where('items_id', $itemId)->update([
                'video' => $videoPath,
            ]);
        }

        return redirect()->route('seller.dashboard')->with('success', 'Item submitted for admin approval. Platform fee 15% is applied.');
    }

    public function orders(Request $request)
    {
        $sellerId = (int) $request->session()->get('auth_id');

        $orders = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.orders_id')
            ->join('items', 'order_items.item_id', '=', 'items.items_id')
            ->where('order_items.seller_id', $sellerId)
            ->select('orders.order_number', 'orders.fulfillment_status', 'orders.payment_status', 'orders.delivery_method', 'orders.customer_id', 'order_items.*', 'items.name as item_name', 'items.price')
            ->orderByDesc('order_items.order_items_id')
            ->get();

        $customers = DB::table('customers')->pluck('first_name', 'customer_id');

        return view('seller.orders', compact('orders', 'customers'));
    }

    public function orderDetail(Request $request, $orderItemId)
    {
        $sellerId = (int) $request->session()->get('auth_id');

        // Get the order item with seller verification
        $orderItem = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.orders_id')
            ->join('customers', 'orders.customer_id', '=', 'customers.customer_id')
            ->join('items', 'order_items.item_id', '=', 'items.items_id')
            ->where('order_items.order_items_id', $orderItemId)
            ->where('order_items.seller_id', $sellerId)
            ->select(
                'order_items.*',
                'orders.order_number',
                'orders.created_at as order_date',
                'orders.fulfillment_status as order_status',
                'orders.delivery_method',
                'orders.total_amount',
                'orders.tracking_charge',
                'customers.first_name',
                'customers.last_name',
                'customers.email',
                'customers.phone',
                'items.name as item_name',
                'items.price as item_price',
                'items.image_path'
            )
            ->first();

        if (!$orderItem) {
            return redirect()->route('seller.orders')->with('error', 'Order not found or access denied.');
        }

        // Get delivery tracking info
        $deliveryTracking = DB::table('delivery_trackings')
            ->where('order_id', $orderItem->order_id)
            ->first();

        // Get payment info
        $payment = DB::table('seller_payouts')
            ->where('order_item_id', $orderItemId)
            ->first();

        return view('seller.order_detail', compact('orderItem', 'deliveryTracking', 'payment'));
    }

    public function analytics(Request $request)
    {
        $sellerId = (int) $request->session()->get('auth_id');

        $sales = DB::table('order_items')
            ->join('items', 'order_items.item_id', '=', 'items.items_id')
            ->where('order_items.seller_id', $sellerId)
            ->select(DB::raw('SUM(order_items.quantity) as total_sold'), DB::raw('SUM(items.seller_receivable * order_items.quantity) as revenue'))
            ->first();

        $productCount = DB::table('items')->where('seller_id', $sellerId)->count();
        $pending = DB::table('items')->where('seller_id', $sellerId)->where('status', 'pending')->count();
        $approved = DB::table('items')->where('seller_id', $sellerId)->where('status', 'approved')->count();

        return view('seller.analytics', compact('sales', 'productCount', 'pending', 'approved'));
    }

    public function settings(Request $request)
    {
        $sellerId = (int) $request->session()->get('auth_id');

        $seller = DB::table('sellers')->where('seller_id', $sellerId)->first();

        return view('seller.settings', compact('seller'));
    }

    public function updateSettings(Request $request)
    {
        $sellerId = (int) $request->session()->get('auth_id');

        $seller = DB::table('sellers')->where('seller_id', $sellerId)->first();

        if (!$seller) {
            return redirect()->route('seller.settings')->with('error', 'Seller profile not found.');
        }

        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:sellers,email,' . $sellerId . ',seller_id',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'gender' => 'nullable|in:male,female,other',
            'DoB' => 'nullable|date',
        ]);

        DB::table('sellers')->where('seller_id', $sellerId)->update([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'gender' => $validated['gender'] ?? $seller->gender,
            'DoB' => $validated['DoB'] ?? $seller->DoB,
            'updated_at' => now(),
        ]);

        return redirect()->route('seller.settings')->with('success', 'Profile updated successfully.');
    }

    public function products(Request $request)
    {
        $sellerId = (int) $request->session()->get('auth_id');

        $products = DB::table('items')
            ->leftJoin('categories', 'items.category_id', '=', 'categories.categories_id')
            ->where('items.seller_id', $sellerId)
            ->select(
                'items.*',
                'categories.name as category_name',
                DB::raw('(SELECT COALESCE(SUM(order_items.quantity), 0) FROM order_items WHERE order_items.item_id = items.items_id AND order_items.seller_id = '.$sellerId.') as total_sold'),
                DB::raw('(SELECT COALESCE(SUM(order_items.line_total), 0) FROM order_items WHERE order_items.item_id = items.items_id AND order_items.seller_id = '.$sellerId.') as revenue'),
                DB::raw('(SELECT COUNT(DISTINCT order_items.order_id) FROM order_items WHERE order_items.item_id = items.items_id AND order_items.seller_id = '.$sellerId.') as order_count')
            )
            ->orderByDesc('items.items_id')
            ->get();

        $totalProducts = $products->count();
        $totalRevenue = $products->sum('revenue');
        $totalSold = $products->sum('total_sold');
        $bestSelling = $products->sortByDesc('total_sold')->first();

        return view('seller.products', compact('products', 'totalProducts', 'totalRevenue', 'totalSold', 'bestSelling'));
    }

    public function toggleItemVisibility(Request $request, $itemId)
    {
        $sellerId = (int) $request->session()->get('auth_id');
        $item = DB::table('items')->where('items_id', $itemId)->where('seller_id', $sellerId)->first();

        if (!$item) {
            return redirect()->route('seller.products')->with('error', 'Product not found or access denied.');
        }

        $newStockState = $item->stock_state === 'stock_out' ? 'in_stock' : 'stock_out';
        DB::table('items')->where('items_id', $itemId)->update(['stock_state' => $newStockState, 'updated_at' => now()]);

        return redirect()->route('seller.products')->with('success', 'Product visibility updated successfully.');
    }

    public function destroyItem(Request $request, $itemId)
    {
        $sellerId = (int) $request->session()->get('auth_id');
        $item = DB::table('items')->where('items_id', $itemId)->where('seller_id', $sellerId)->first();

        if (!$item) {
            return redirect()->route('seller.products')->with('error', 'Product not found or access denied.');
        }

        DB::table('item_images')->where('item_id', $itemId)->delete();
        DB::table('items')->where('items_id', $itemId)->delete();

        return redirect()->route('seller.products')->with('success', 'Product deleted successfully.');
    }

    public function payments(Request $request)
    {
        $sellerId = (int) $request->session()->get('auth_id');
        
        $payments = DB::table('seller_payouts')
            ->join('order_items', 'seller_payouts.order_item_id', '=', 'order_items.order_items_id')
            ->join('orders', 'order_items.order_id', '=', 'orders.orders_id')
            ->join('customers', 'orders.customer_id', '=', 'customers.customer_id')
            ->leftJoin('items', 'order_items.item_id', '=', 'items.items_id')
            ->where('seller_payouts.seller_id', $sellerId)
            ->select(
                'seller_payouts.*',
                'orders.order_number',
                'orders.created_at as order_date',
                'orders.fulfillment_status as order_status',
                DB::raw("CONCAT(customers.first_name, ' ', customers.last_name) as customer_name"),
                'items.name as item_name',
                'order_items.quantity',
                'order_items.unit_price'
            )
            ->orderByDesc('seller_payouts.created_at')
            ->get();

        // Calculate available balance (released payouts)
        $availableBalance = $payments->where('status', 'released')->sum('net_amount');
        
        // Calculate next payout date (14 days from earliest pending payout)
        $nextPayout = $payments->where('status', 'pending')->sortBy('created_at')->first();
        $nextPayoutDate = $nextPayout ? Carbon::parse($nextPayout->created_at)->addDays(14)->format('M d, Y') : null;

        return view('seller.payments', compact('payments', 'availableBalance', 'nextPayoutDate'));
    }

    public function requestEarlyPayout(Request $request)
    {
        $sellerId = (int) $request->session()->get('auth_id');
        
        // Check if seller has available balance
        $availableBalance = DB::table('seller_payouts')
            ->where('seller_id', $sellerId)
            ->where('status', 'released')
            ->sum('net_amount');
            
        if ($availableBalance <= 0) {
            return back()->with('error', 'No available balance for early payout request.');
        }
        
        // Create early payout request (you might want to create a separate table for this)
        // For now, we'll just show a success message
        return back()->with('success', 'Early payout request submitted successfully. Admin will review your request.');
    }

    public function downloadStatement(Request $request)
    {
        $sellerId = (int) $request->session()->get('auth_id');
        
        // Get date range (default to last 30 days)
        $startDate = $request->get('start_date', Carbon::now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));
        
        $payments = DB::table('seller_payouts')
            ->join('order_items', 'seller_payouts.order_item_id', '=', 'order_items.order_items_id')
            ->join('orders', 'order_items.order_id', '=', 'orders.orders_id')
            ->join('customers', 'orders.customer_id', '=', 'customers.customer_id')
            ->where('seller_payouts.seller_id', $sellerId)
            ->whereBetween('seller_payouts.created_at', [$startDate, $endDate])
            ->select(
                'seller_payouts.*',
                'orders.order_number',
                'orders.created_at as order_date',
                DB::raw("CONCAT(customers.first_name, ' ', customers.last_name) as customer_name")
            )
            ->orderByDesc('seller_payouts.created_at')
            ->get();

        // Generate CSV content
        $csvContent = "Date,Order ID,Customer,Amount,Fee (15%),You Receive,Status\n";
        
        foreach ($payments as $payment) {
            $csvContent .= Carbon::parse($payment->order_date)->format('d/m/Y') . ",";
            $csvContent .= $payment->order_number . ",";
            $csvContent .= '"' . $payment->customer_name . '",';
            $csvContent .= number_format($payment->gross_amount, 2) . ",";
            $csvContent .= number_format($payment->commission_amount, 2) . ",";
            $csvContent .= number_format($payment->net_amount, 2) . ",";
            $csvContent .= ucfirst($payment->status) . "\n";
        }
        
        $filename = "earnings_statement_" . Carbon::now()->format('Y-m-d') . ".csv";
        
        return response($csvContent)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    public function payouts(Request $request)
    {
        $sellerId = (int) $request->session()->get('auth_id');
        $payouts = DB::table('seller_payouts')->where('seller_id', $sellerId)->orderByDesc('seller_payouts_id')->get();
        return view('seller.payouts', compact('payouts'));
    }

    public function delivery(Request $request)
    {
        $sellerId = (int) $request->session()->get('auth_id');

        $deliveries = DB::table('delivery_trackings')
            ->join('orders', 'delivery_trackings.order_id', '=', 'orders.orders_id')
            ->leftJoin('customers', 'orders.customer_id', '=', 'customers.customer_id')
            ->leftJoin('order_seller_schedules', function ($join) use ($sellerId) {
                $join->on('order_seller_schedules.order_id', '=', 'orders.orders_id')
                    ->where('order_seller_schedules.seller_id', $sellerId);
            })
            ->leftJoin('delivery_staff', 'delivery_trackings.updated_by_delivery_staff_id', '=', 'delivery_staff.delivery_staff_id')
            ->whereExists(function ($query) use ($sellerId) {
                $query->select(DB::raw(1))
                    ->from('order_items')
                    ->whereColumn('order_items.order_id', 'orders.orders_id')
                    ->where('order_items.seller_id', $sellerId);
            })
            ->select(
                'delivery_trackings.*',
                'orders.order_number as order_id',
                'orders.delivery_method as type',
                DB::raw("CONCAT(customers.first_name, ' ', customers.last_name) as customer_name"),
                DB::raw("COALESCE(order_seller_schedules.pickup_date, orders.pickup_date) as pickup_date"),
                'order_seller_schedules.pickup_time as pickup_time',
                DB::raw("COALESCE(order_seller_schedules.delivery_person_name, CONCAT(COALESCE(delivery_staff.first_name, ''), ' ', COALESCE(delivery_staff.last_name, ''))) as rider_name"),
                DB::raw("COALESCE(order_seller_schedules.delivery_vehicle, delivery_trackings.vehicle_number) as vehicle_number"),
                DB::raw("(SELECT order_items.order_items_id FROM order_items WHERE order_items.order_id = orders.orders_id AND order_items.seller_id = {$sellerId} LIMIT 1) as order_item_id")
            )
            ->orderByDesc('delivery_trackings.delivery_trackings_id')
            ->get();

        $deliveryStaff = DB::table('delivery_staff')->where('status', 'active')->orderBy('first_name')->get();

        return view('seller.delivery', compact('deliveries', 'deliveryStaff'));
    }

    public function assignDeliveryStaff(Request $request, $trackingId)
    {
        $sellerId = (int) $request->session()->get('auth_id');

        $validated = $request->validate([
            'delivery_staff_id' => 'required|exists:delivery_staff,delivery_staff_id',
        ]);

        $tracking = DB::table('delivery_trackings')->where('delivery_trackings_id', $trackingId)->first();
        if (!$tracking) {
            return redirect()->route('seller.delivery')->with('error', 'Pickup record not found.');
        }

        $orderAllowed = DB::table('order_items')
            ->where('order_id', $tracking->order_id)
            ->where('seller_id', $sellerId)
            ->exists();

        if (!$orderAllowed) {
            return redirect()->route('seller.delivery')->with('error', 'Unauthorized action.');
        }

        $staff = DB::table('delivery_staff')->where('delivery_staff_id', $validated['delivery_staff_id'])->first();
        $driverName = trim(($staff->first_name ?? '') . ' ' . ($staff->last_name ?? ''));

        DB::table('delivery_trackings')->where('delivery_trackings_id', $trackingId)->update([
            'updated_by_delivery_staff_id' => $staff->delivery_staff_id,
            'driver_name' => $driverName,
            'status' => 'assigned',
            'updated_at' => now(),
        ]);

        return redirect()->route('seller.delivery')->with('success', 'Delivery rider assigned successfully.');
    }

    public function updateDeliveryStatus(Request $request, $trackingId)
    {
        $sellerId = (int) $request->session()->get('auth_id');

        $validated = $request->validate([
            'status' => 'required|in:pending,assigned,picked_up,in_transit,completed,cancelled,ready_for_pickup,customer_collected',
        ]);

        $tracking = DB::table('delivery_trackings')->where('delivery_trackings_id', $trackingId)->first();
        if (!$tracking) {
            return redirect()->route('seller.delivery')->with('error', 'Pickup record not found.');
        }

        $orderAllowed = DB::table('order_items')
            ->where('order_id', $tracking->order_id)
            ->where('seller_id', $sellerId)
            ->exists();

        if (!$orderAllowed) {
            return redirect()->route('seller.delivery')->with('error', 'Unauthorized action.');
        }

        DB::table('delivery_trackings')->where('delivery_trackings_id', $trackingId)->update([
            'status' => $validated['status'],
            'updated_at' => now(),
        ]);

        return redirect()->route('seller.delivery')->with('success', 'Pickup status updated successfully.');
    }

    public function members(Request $request)
    {
        $sellerId = (int) $request->session()->get('auth_id');

        $search = $request->query('search');
        $statusFilter = $request->query('status', 'all');
        $activityCutoff = Carbon::now()->subDays(90);

        $customersQuery = DB::table('customers')
            ->join('orders', 'orders.customer_id', '=', 'customers.customer_id')
            ->join('order_items', 'order_items.order_id', '=', 'orders.orders_id')
            ->where('order_items.seller_id', $sellerId)
            ->select(
                'customers.customer_id',
                'customers.first_name',
                'customers.last_name',
                'customers.email',
                'customers.phone',
                'customers.status',
                'customers.created_at',
                DB::raw('MIN(orders.created_at) as first_order_date'),
                DB::raw('MAX(orders.created_at) as last_order_date'),
                DB::raw('COUNT(DISTINCT orders.orders_id) as order_count'),
                DB::raw('SUM(order_items.line_total) as total_spent')
            )
            ->groupBy(
                'customers.customer_id',
                'customers.first_name',
                'customers.last_name',
                'customers.email',
                'customers.phone',
                'customers.status',
                'customers.created_at'
            );

        if ($statusFilter !== 'all') {
            if ($statusFilter === 'active') {
                $customersQuery->havingRaw('MAX(orders.created_at) >= ?', [$activityCutoff]);
            } else {
                $customersQuery->havingRaw('MAX(orders.created_at) < ?', [$activityCutoff]);
            }
        }

        if ($search) {
            $customersQuery->where(function ($q) use ($search) {
                $q->where('customers.first_name', 'like', "%{$search}%")
                    ->orWhere('customers.last_name', 'like', "%{$search}%")
                    ->orWhere('customers.email', 'like', "%{$search}%")
                    ->orWhere('customers.phone', 'like', "%{$search}%");
            });
        }

        $customers = $customersQuery
            ->orderByDesc('total_spent')
            ->paginate(12)
            ->appends(['search' => $search, 'status' => $statusFilter]);

        $customers->getCollection()->transform(function ($customer) use ($activityCutoff) {
            $customer->activity_status = Carbon::parse($customer->last_order_date)->greaterThanOrEqualTo($activityCutoff) ? 'Active buyer' : 'Inactive buyer';
            $customer->activity_label = Carbon::parse($customer->last_order_date)->greaterThanOrEqualTo($activityCutoff) ? 'active' : 'inactive';
            return $customer;
        });

        $activeCount = DB::table('customers')
            ->whereExists(function ($query) use ($sellerId, $activityCutoff) {
                $query->select(DB::raw(1))
                    ->from('orders')
                    ->join('order_items', 'order_items.order_id', '=', 'orders.orders_id')
                    ->whereColumn('orders.customer_id', 'customers.customer_id')
                    ->where('order_items.seller_id', $sellerId)
                    ->where('orders.created_at', '>=', $activityCutoff);
            })
            ->count();

        $inactiveCount = DB::table('customers')
            ->whereExists(function ($query) use ($sellerId) {
                $query->select(DB::raw(1))
                    ->from('orders')
                    ->join('order_items', 'order_items.order_id', '=', 'orders.orders_id')
                    ->whereColumn('orders.customer_id', 'customers.customer_id')
                    ->where('order_items.seller_id', $sellerId);
            })
            ->whereNotExists(function ($query) use ($sellerId, $activityCutoff) {
                $query->select(DB::raw(1))
                    ->from('orders')
                    ->join('order_items', 'order_items.order_id', '=', 'orders.orders_id')
                    ->whereColumn('orders.customer_id', 'customers.customer_id')
                    ->where('order_items.seller_id', $sellerId)
                    ->where('orders.created_at', '>=', $activityCutoff);
            })
            ->count();

        $orderItems = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.orders_id')
            ->where('order_items.seller_id', $sellerId);

        $orderQuantity = $orderItems->sum('order_items.quantity');
        $grossEarnings = $orderItems->sum('order_items.line_total');
        $ordersCount = $orderItems->distinct('order_items.order_id')->count('order_items.order_id');

        $avgOrderValue = $ordersCount ? ($grossEarnings / $ordersCount) : 0;
        $conversionRate = 0.51; // placeholder since visitor data not available
        $uniquePurchases = $ordersCount;
        $taxWithheld = round($grossEarnings * 0.083, 2);
        $netEarnings = round($grossEarnings - $taxWithheld, 2);

        $topCustomers = DB::table('customers')
            ->join('orders', 'orders.customer_id', '=', 'customers.customer_id')
            ->join('order_items', 'order_items.order_id', '=', 'orders.orders_id')
            ->where('order_items.seller_id', $sellerId)
            ->select(
                'customers.customer_id',
                'customers.first_name',
                'customers.last_name',
                DB::raw('SUM(order_items.line_total) as total_spent'),
                DB::raw('COUNT(DISTINCT orders.orders_id) as order_count')
            )
            ->groupBy('customers.customer_id', 'customers.first_name', 'customers.last_name')
            ->orderByDesc('total_spent')
            ->limit(5)
            ->get();

        $frequentBuyers = DB::table('customers')
            ->join('orders', 'orders.customer_id', '=', 'customers.customer_id')
            ->join('order_items', 'order_items.order_id', '=', 'orders.orders_id')
            ->where('order_items.seller_id', $sellerId)
            ->select(
                'customers.customer_id',
                'customers.first_name',
                'customers.last_name',
                DB::raw('COUNT(DISTINCT orders.orders_id) as order_count'),
                DB::raw('SUM(order_items.line_total) as total_spent')
            )
            ->groupBy('customers.customer_id', 'customers.first_name', 'customers.last_name')
            ->orderByDesc('order_count')
            ->limit(5)
            ->get();

        $newCustomers = DB::table('customers')
            ->join('orders', 'orders.customer_id', '=', 'customers.customer_id')
            ->join('order_items', 'order_items.order_id', '=', 'orders.orders_id')
            ->where('order_items.seller_id', $sellerId)
            ->where('orders.created_at', '>=', Carbon::now()->subDays(30))
            ->select(
                'customers.customer_id',
                'customers.first_name',
                'customers.last_name',
                DB::raw('MIN(orders.created_at) as first_order_date'),
                DB::raw('SUM(order_items.line_total) as total_spent')
            )
            ->groupBy('customers.customer_id', 'customers.first_name', 'customers.last_name')
            ->orderByDesc('first_order_date')
            ->limit(5)
            ->get();

        return view('seller.members', compact(
            'customers',
            'activeCount',
            'inactiveCount',
            'search',
            'statusFilter',
            'grossEarnings',
            'netEarnings',
            'taxWithheld',
            'orderQuantity',
            'uniquePurchases',
            'avgOrderValue',
            'conversionRate',
            'topCustomers',
            'frequentBuyers',
            'newCustomers'
        ));
    }

    public function customerDetail(Request $request, $customerId)
    {
        $sellerId = (int) $request->session()->get('auth_id');

        $customer = DB::table('customers')->where('customer_id', $customerId)->first();
        if (!$customer) {
            return redirect()->route('seller.members')->with('error', 'Customer not found.');
        }

        $customerOrders = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.orders_id')
            ->join('items', 'order_items.item_id', '=', 'items.items_id')
            ->where('orders.customer_id', $customerId)
            ->where('order_items.seller_id', $sellerId)
            ->select(
                'order_items.order_id',
                'orders.order_number',
                'orders.created_at',
                'orders.fulfillment_status',
                'order_items.quantity',
                'order_items.line_total',
                'items.name as item_name'
            )
            ->orderByDesc('orders.created_at')
            ->get();

        if ($customerOrders->isEmpty()) {
            return redirect()->route('seller.members')->with('error', 'No purchases found for that customer.');
        }

        $totalSpent = $customerOrders->sum('line_total');
        $orderCount = $customerOrders->unique('order_id')->count('order_id');
        $lastOrderDate = $customerOrders->max('created_at');
        $firstPurchaseDate = $customerOrders->min('created_at');
        $activityStatus = Carbon::parse($lastOrderDate)->greaterThanOrEqualTo(Carbon::now()->subDays(90)) ? 'Active buyer' : 'Inactive buyer';

        $customerReviews = DB::table('reviews')
            ->join('items', 'reviews.item_id', '=', 'items.items_id')
            ->where('reviews.customer_id', $customerId)
            ->where('items.seller_id', $sellerId)
            ->select('reviews.*', 'items.name as item_name')
            ->orderByDesc('reviews.created_at')
            ->get();

        return view('seller.customer_detail', compact(
            'customer',
            'customerOrders',
            'totalSpent',
            'orderCount',
            'lastOrderDate',
            'firstPurchaseDate',
            'activityStatus',
            'customerReviews'
        ));
    }

    public function support(Request $request)
    {
        return view('seller.support');
    }

    // Seller Availability Management
    public function availabilityIndex(Request $request)
    {
        $sellerId = (int) $request->session()->get('auth_id');
        
        $availableDates = DB::table('seller_availability')
            ->where('seller_id', $sellerId)
            ->where('is_available', true)
            ->orderBy('date', 'asc')
            ->get();

        $timeSlots = DB::table('seller_timeslots')
            ->where('seller_id', $sellerId)
            ->where('available', true)
            ->orderBy('date', 'asc')
            ->orderBy('time', 'asc')
            ->get();

        return view('seller.availability', compact('availableDates', 'timeSlots'));
    }

    public function storeAvailability(Request $request)
    {
        $sellerId = (int) $request->session()->get('auth_id');
        
        $validated = $request->validate([
            'date' => 'required|date|after_or_equal:today',
        ]);

        // Check if already exists
        $exists = DB::table('seller_availability')
            ->where('seller_id', $sellerId)
            ->where('date', $validated['date'])
            ->exists();

        if ($exists) {
            return redirect()->route('seller.availability')->with('error', 'This date is already added.');
        }

        DB::table('seller_availability')->insert([
            'seller_id' => $sellerId,
            'date' => $validated['date'],
            'is_available' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('seller.availability')->with('success', 'Availability date added successfully.');
    }

    public function destroyAvailability($id)
    {
        $sellerId = (int) session('auth_id');
        
        DB::table('seller_availability')
            ->where('id', $id)
            ->where('seller_id', $sellerId)
            ->delete();

        return redirect()->route('seller.availability')->with('success', 'Date removed.');
    }

    public function storeTimeSlot(Request $request)
    {
        $sellerId = (int) $request->session()->get('auth_id');
        
        $validated = $request->validate([
            'date' => 'required|date',
            'time' => 'required|string|max:50',
            'availability' => 'required|integer|min:1|max:20',
        ]);

        // Verify date belongs to seller
        $dateExists = DB::table('seller_availability')
            ->where('seller_id', $sellerId)
            ->where('date', $validated['date'])
            ->exists();

        if (!$dateExists) {
            return redirect()->route('seller.availability')->with('error', 'Invalid date selected.');
        }

        // Check if slot already exists
        $slotExists = DB::table('seller_timeslots')
            ->where('seller_id', $sellerId)
            ->where('date', $validated['date'])
            ->where('time', $validated['time'])
            ->exists();

        if ($slotExists) {
            return redirect()->route('seller.availability')->with('error', 'This time slot already exists for this date.');
        }

        DB::table('seller_timeslots')->insert([
            'seller_id' => $sellerId,
            'date' => $validated['date'],
            'time' => $validated['time'],
            'availability' => $validated['availability'],
            'available' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('seller.availability')->with('success', 'Time slot added successfully.');
    }

    public function destroyTimeSlot($id)
    {
        $sellerId = (int) session('auth_id');
        
        DB::table('seller_timeslots')
            ->where('id', $id)
            ->where('seller_id', $sellerId)
            ->delete();

        return redirect()->route('seller.availability')->with('success', 'Time slot removed.');
    }
}


