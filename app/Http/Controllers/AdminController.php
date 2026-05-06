<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Pagination\LengthAwarePaginator;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:admin');
    }

    public function dashboard(Request $request)
    {
        $totalProducts = DB::table('items')->count();
        $pendingVerification = DB::table('items')->where('status', 'pending')->count();
        $totalPayments = DB::table('payments')->where('status', '!=', 'rejected')->sum('amount');
        $payoutsThisMonth = DB::table('seller_payouts')
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->sum('net_amount');

        $totalOrders = DB::table('orders')->count();
        $deliveredOrders = DB::table('orders')->where('fulfillment_status', 'delivered')->count();
        $deliveriesPercent = $totalOrders > 0 ? round(($deliveredOrders / $totalOrders) * 100, 1) : 0;

        $pendingApprovals = $pendingVerification;
        $ordersReceived = $totalOrders;
        $completedSales = DB::table('orders')->where('fulfillment_status', 'delivered')->sum('total_amount');

        $recentOrders = DB::table('orders')
            ->select('orders.*', 'orders.fulfillment_status as status')
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();
        $recentOrders = $recentOrders->map(function ($o) {
            $customer = DB::table('customers')->where('customer_id', $o->customer_id)->first();
            $o->customer_name = $customer ? trim(($customer->first_name ?? '') . ' ' . ($customer->last_name ?? '')) : null;

            $firstItem = DB::table('order_items')->where('order_id', $o->orders_id)->first();
            if ($firstItem) {
                $item = DB::table('items')->where('items_id', $firstItem->item_id)->first();
                $o->first_item_name = $item ? $item->name : null;
            } else {
                $o->first_item_name = null;
            }

            return $o;
        });

        $reviewStats = [
            'pending' => 0,
            'flagged' => 0,
            'reported' => 0,
            'auto_approved' => 0,
        ];
        $priorityReviewQueue = collect();

        if ($this->hasReviewModerationColumns()) {
            $this->autoModerateReviewQueue();

            $reviewStats = [
                'pending' => DB::table('reviews')->where('moderation_status', 'pending')->count(),
                'flagged' => DB::table('reviews')->where('moderation_status', 'flagged')->count(),
                'reported' => DB::table('reviews')->where('is_reported', true)->count(),
                'auto_approved' => DB::table('reviews')->where('auto_approved', true)->count(),
            ];

            $priorityReviewQueue = DB::table('reviews')
                ->join('items', 'reviews.item_id', '=', 'items.items_id')
                ->join('customers', 'reviews.customer_id', '=', 'customers.customer_id')
                ->whereIn('reviews.moderation_status', ['flagged', 'pending'])
                ->select(
                    'reviews.reviews_id',
                    'reviews.rating',
                    'reviews.comment',
                    'reviews.moderation_status',
                    'reviews.moderation_priority',
                    'reviews.is_reported',
                    'reviews.report_count',
                    'reviews.moderation_reason',
                    'reviews.created_at',
                    'items.name as item_name',
                    DB::raw("CONCAT(customers.first_name, ' ', customers.last_name) as customer_name")
                )
                ->orderBy('reviews.moderation_priority')
                ->orderByDesc('reviews.is_reported')
                ->orderByDesc('reviews.created_at')
                ->limit(8)
                ->get();
        }

        return view('admin.dashboard', compact(
            'totalProducts',
            'pendingApprovals',
            'ordersReceived',
            'completedSales',
            'totalPayments',
            'payoutsThisMonth',
            'deliveriesPercent',
            'recentOrders',
            'reviewStats',
            'priorityReviewQueue'
        ));
    }

    public function reviews(Request $request)
    {
        if (!$this->hasReviewModerationColumns()) {
            return view('admin.reviews', [
                'reviews' => new LengthAwarePaginator([], 0, 20, 1),
                'status' => 'priority',
                'reviewStats' => [
                    'pending' => 0,
                    'flagged' => 0,
                    'reported' => 0,
                    'approved' => 0,
                    'rejected' => 0,
                    'auto_approved' => 0,
                ],
                'requiresMigration' => true,
            ]);
        }

        $this->autoModerateReviewQueue();

        $status = (string) $request->query('status', 'priority');
        $search = (string) $request->query('search', '');

        $query = DB::table('reviews')
            ->join('items', 'reviews.item_id', '=', 'items.items_id')
            ->join('customers', 'reviews.customer_id', '=', 'customers.customer_id')
            ->select(
                'reviews.*',
                'items.name as item_name',
                DB::raw("CONCAT(customers.first_name, ' ', customers.last_name) as customer_name")
            );

        if ($status === 'priority') {
            $query->whereIn('reviews.moderation_status', ['flagged', 'pending'])
                ->orderBy('reviews.moderation_priority')
                ->orderByDesc('reviews.is_reported')
                ->orderByDesc('reviews.created_at');
        } elseif ($status === 'reported') {
            $query->where('reviews.is_reported', true)
                ->orderByDesc('reviews.report_count')
                ->orderByDesc('reviews.created_at');
        } else {
            $allowed = ['pending', 'flagged', 'approved', 'rejected'];
            if (!in_array($status, $allowed, true)) {
                $status = 'priority';
                $query->whereIn('reviews.moderation_status', ['flagged', 'pending'])
                    ->orderBy('reviews.moderation_priority')
                    ->orderByDesc('reviews.is_reported')
                    ->orderByDesc('reviews.created_at');
            } else {
                $query->where('reviews.moderation_status', $status)
                    ->orderByDesc('reviews.created_at');
            }
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('items.name', 'like', "%{$search}%")
                    ->orWhere('reviews.comment', 'like', "%{$search}%")
                    ->orWhere('customers.first_name', 'like', "%{$search}%")
                    ->orWhere('customers.last_name', 'like', "%{$search}%");
            });
        }

        $reviews = $query->paginate(20)->withQueryString();

        $reviewStats = [
            'pending' => DB::table('reviews')->where('moderation_status', 'pending')->count(),
            'flagged' => DB::table('reviews')->where('moderation_status', 'flagged')->count(),
            'reported' => DB::table('reviews')->where('is_reported', true)->count(),
            'approved' => DB::table('reviews')->where('moderation_status', 'approved')->count(),
            'rejected' => DB::table('reviews')->where('moderation_status', 'rejected')->count(),
            'auto_approved' => DB::table('reviews')->where('auto_approved', true)->count(),
        ];

        return view('admin.reviews', compact('reviews', 'status', 'search', 'reviewStats'));
    }

    public function moderateReview(Request $request, int $reviewId)
    {
        if (!$this->hasReviewModerationColumns()) {
            return back()->with('error', 'Review moderation columns are missing. Run migrations first.');
        }

        $validated = $request->validate([
            'action' => 'required|in:approve,reject,flag,unflag,report',
            'note' => 'nullable|string|max:255',
        ]);

        $review = DB::table('reviews')->where('reviews_id', $reviewId)->first();
        if (!$review) {
            return back()->with('error', 'Review not found.');
        }

        $adminId = (int) $request->session()->get('auth_id');
        $note = $validated['note'] ?? null;

        $update = [
            'moderated_by_admin_id' => $adminId,
            'moderated_at' => now(),
            'updated_at' => now(),
        ];

        switch ($validated['action']) {
            case 'approve':
                $update['moderation_status'] = 'approved';
                $update['moderation_priority'] = 3;
                $update['is_flagged'] = false;
                $update['auto_approved'] = false;
                if ($note) $update['moderation_reason'] = $note;
                break;

            case 'reject':
                $update['moderation_status'] = 'rejected';
                $update['moderation_priority'] = 1;
                $update['is_flagged'] = true;
                $update['auto_approved'] = false;
                $update['moderation_reason'] = $note ?: 'rejected_by_admin';
                break;

            case 'flag':
                $update['moderation_status'] = 'flagged';
                $update['moderation_priority'] = 1;
                $update['is_flagged'] = true;
                $update['auto_approved'] = false;
                $update['moderation_reason'] = $note ?: 'flagged_by_admin';
                break;

            case 'unflag':
                $update['moderation_status'] = 'pending';
                $update['moderation_priority'] = 2;
                $update['is_flagged'] = false;
                $update['auto_approved'] = false;
                $update['moderation_reason'] = $note ?: 'returned_to_queue';
                break;

            case 'report':
                $update['is_reported'] = true;
                $update['report_count'] = (int) ($review->report_count ?? 0) + 1;
                if (($review->moderation_status ?? '') === 'approved') {
                    $update['moderation_status'] = 'flagged';
                    $update['moderation_priority'] = 1;
                    $update['is_flagged'] = true;
                }
                if ($note) $update['moderation_reason'] = $note;
                break;
        }

        DB::table('reviews')->where('reviews_id', $reviewId)->update($update);

        return back()->with('success', 'Review moderation action applied.');
    }

    public function users(Request $request)
    {
        $perPage = 10;
        $search = $request->query('search');
        $type = $request->query('type', 'all');
        $statusFilter = $request->query('status', 'all');

        $collection = collect();

        $rolesToQuery = [];
        if ($type === 'all') {
            $rolesToQuery = ['customer', 'seller', 'delivery_staff'];
        } elseif ($type === 'admin') {
            $rolesToQuery = [];
        } else {
            $rolesToQuery = [$type];
        }

        foreach ($rolesToQuery as $role) {
            if ($role === 'customer') {
                $q = DB::table('customers')->select('customer_id as id','first_name','last_name','email','phone','status','flagged','flag_reason','created_at');
                if ($statusFilter === 'flagged') {
                    $q->where('flagged', 1);
                } elseif ($statusFilter !== 'all') {
                    $q->where('status', $statusFilter);
                }
                if ($search) {
                    $searchLower = strtolower($search);
                    // Check if search is a date (DD/MM/YYYY format)
                    if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $search, $matches)) {
                        $day = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
                        $month = str_pad($matches[2], 2, '0', STR_PAD_LEFT);
                        $year = $matches[3];
                        $q->whereDate('created_at', "$year-$month-$day");
                    } elseif (strpos($searchLower, 'flag') !== false) {
                        $q->where(function($qq) use ($search) {
                            $qq->where('flagged', 1)
                               ->orWhere('flag_reason', 'like', "%{$search}%");
                        });
                    } else {
                        $q->where(function($qq) use ($search) {
                            $qq->where('first_name', 'like', "%{$search}%")
                               ->orWhere('last_name', 'like', "%{$search}%")
                               ->orWhere('email', 'like', "%{$search}%")
                               ->orWhere('phone', 'like', "%{$search}%");
                        });
                    }
                }
                $rows = $q->get()->map(function($r){ $r->role = 'Customer'; return $r; });
                $collection = $collection->concat($rows);
            }

            if ($role === 'seller') {
                $q = DB::table('sellers')->select('seller_id as id','first_name','last_name','email','phone','status','flagged','flag_reason','created_at');
                if ($statusFilter === 'flagged') {
                    $q->where('flagged', 1);
                } elseif ($statusFilter !== 'all') {
                    $q->where('status', $statusFilter);
                }
                if ($search) {
                    $searchLower = strtolower($search);
                    // Check if search is a date (DD/MM/YYYY format)
                    if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $search, $matches)) {
                        $day = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
                        $month = str_pad($matches[2], 2, '0', STR_PAD_LEFT);
                        $year = $matches[3];
                        $q->whereDate('created_at', "$year-$month-$day");
                    } elseif (strpos($searchLower, 'flag') !== false) {
                        $q->where(function($qq) use ($search) {
                            $qq->where('flagged', 1)
                               ->orWhere('flag_reason', 'like', "%{$search}%");
                        });
                    } else {
                        $q->where(function($qq) use ($search) {
                            $qq->where('first_name', 'like', "%{$search}%")
                               ->orWhere('last_name', 'like', "%{$search}%")
                               ->orWhere('email', 'like', "%{$search}%")
                               ->orWhere('phone', 'like', "%{$search}%");
                        });
                    }
                }
                $rows = $q->get()->map(function($r){ $r->role = 'Seller'; return $r; });
                $collection = $collection->concat($rows);
            }

            if ($role === 'delivery_staff') {
                $q = DB::table('delivery_staff')->select('delivery_staff_id as id','first_name','last_name','email','phone','status','flagged','flag_reason','created_at');
                if ($statusFilter === 'flagged') {
                    $q->where('flagged', 1);
                } elseif ($statusFilter !== 'all') {
                    $q->where('status', $statusFilter);
                }
                if ($search) {
                    $searchLower = strtolower($search);
                    // Check if search is a date (DD/MM/YYYY format)
                    if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $search, $matches)) {
                        $day = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
                        $month = str_pad($matches[2], 2, '0', STR_PAD_LEFT);
                        $year = $matches[3];
                        $q->whereDate('created_at', "$year-$month-$day");
                    } elseif (strpos($searchLower, 'flag') !== false) {
                        $q->where(function($qq) use ($search) {
                            $qq->where('flagged', 1)
                               ->orWhere('flag_reason', 'like', "%{$search}%");
                        });
                    } else {
                        $q->where(function($qq) use ($search) {
                            $qq->where('first_name', 'like', "%{$search}%")
                               ->orWhere('last_name', 'like', "%{$search}%")
                               ->orWhere('email', 'like', "%{$search}%")
                               ->orWhere('phone', 'like', "%{$search}%");
                        });
                    }
                }
                $rows = $q->get()->map(function($r){ $r->role = 'Delivery'; return $r; });
                $collection = $collection->concat($rows);
            }
        }

        $collection = $collection->sortByDesc('created_at')->values();

        $page = LengthAwarePaginator::resolveCurrentPage();
        $total = $collection->count();
        $items = $collection->slice(($page - 1) * $perPage, $perPage)->values();
        $paginator = new \Illuminate\Pagination\LengthAwarePaginator($items, $total, $perPage, $page, [
            'path' => $request->url(),
            'query' => $request->query(),
        ]);

        $activeCount = (
            DB::table('customers')->where('status','active')->count()
            + DB::table('sellers')->where('status','active')->count()
            + DB::table('delivery_staff')->where('status','active')->count()
        );

        $bannedCount = (
            DB::table('customers')->where('status','inactive')->count()
            + DB::table('sellers')->where('status','inactive')->count()
            + DB::table('delivery_staff')->where('status','inactive')->count()
        );

        $flaggedCount = (
            DB::table('customers')->where('flagged', 1)->count()
            + DB::table('sellers')->where('flagged', 1)->count()
            + DB::table('delivery_staff')->where('flagged', 1)->count()
        );

        $customerCount = DB::table('customers')->count();
        $sellerCount = DB::table('sellers')->count();
        $deliveryCount = DB::table('delivery_staff')->count();
        $totalUsers = $customerCount + $sellerCount + $deliveryCount;

        return view('admin.users', compact('paginator','activeCount','bannedCount','flaggedCount','type','statusFilter','search','customerCount','sellerCount','deliveryCount','totalUsers'));
    }

    public function review(Request $request, int $itemId)
    {
        $validated = $request->validate([
            'action' => 'required|in:approve,reject',
            'review_note' => 'nullable|string',
        ]);

        $adminId = (int) $request->session()->get('auth_id');
        $status = $validated['action'] === 'approve' ? 'approved' : 'rejected';

        // fetch item to allow safe idempotent price update when approving
        $item = DB::table('items')->where('items_id', $itemId)->first();
        if (!$item) {
            return back()->with('error', 'Item not found.');
        }

        $update = [
            'status' => $status,
            'reviewed_by_admin_id' => $adminId,
            'review_note' => $validated['review_note'] ?? null,
            'updated_at' => now(),
        ];

        // when approving, apply a single-time 15% markup to the stored price
        // only if we haven't already applied it (guard by markup_applied column)
        if ($validated['action'] === 'approve') {
            $markupApplied = isset($item->markup_applied) ? (int)$item->markup_applied : 0;
            $currentPrice = is_numeric($item->price) ? (float)$item->price : null;
            if (!$markupApplied && $currentPrice !== null) {
                $newPrice = round($currentPrice * 1.15, 2);
                $update['price'] = $newPrice;
                // preserve original price for transparency if column exists
                if (Schema::hasColumn('items', 'price_original')) {
                    $update['price_original'] = $currentPrice;
                }
                if (Schema::hasColumn('items', 'markup_applied')) {
                    $update['markup_applied'] = 1;
                }
            }
        }

        DB::table('items')->where('items_id', $itemId)->update($update);

        return back()->with('success', 'Item ' . $status . ' successfully.');
    }

    public function payouts(Request $request)
    {
        $statusFilter = $request->query('status', 'all');
        $search = trim((string) $request->query('search', ''));

        $payoutsQuery = DB::table('seller_payouts')
            ->join('sellers', 'seller_payouts.seller_id', '=', 'sellers.seller_id')
            ->join('order_items', 'seller_payouts.order_item_id', '=', 'order_items.order_items_id')
            ->join('items', 'order_items.item_id', '=', 'items.items_id')
            ->leftJoin('orders', 'order_items.order_id', '=', 'orders.orders_id')
            ->select(
                'seller_payouts.*',
                'seller_payouts.seller_payouts_id as payout_id',
                DB::raw("CONCAT(sellers.first_name, ' ', sellers.last_name) as seller_name"),
                'sellers.seller_id as seller_id',
                'sellers.email as seller_email',
                'sellers.phone as seller_phone',
                'items.name as item_name',
                'order_items.unit_price as item_price',
                'orders.order_number',
                'orders.fulfillment_status as order_status'
            )
            ->when($statusFilter !== 'all', function ($query) use ($statusFilter) {
                $query->where('seller_payouts.status', $statusFilter);
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('seller_payouts.seller_payouts_id', 'like', "%{$search}%")
                        ->orWhere('seller_payouts.order_item_id', 'like', "%{$search}%")
                        ->orWhere('orders.order_number', 'like', "%{$search}%")
                        ->orWhere(DB::raw("CONCAT(sellers.first_name, ' ', sellers.last_name)"), 'like', "%{$search}%")
                        ->orWhere('sellers.email', 'like', "%{$search}%")
                        ->orWhere('sellers.phone', 'like', "%{$search}%")
                        ->orWhere('items.name', 'like', "%{$search}%");
                });
            })
            ->orderBy('seller_payouts.created_at', 'desc');

        $payouts = $payoutsQuery->limit(150)->get();

        $totalPayouts = DB::table('seller_payouts')->sum('net_amount');
        $totalCommission = DB::table('seller_payouts')->sum('commission_amount');
        $totalGross = DB::table('seller_payouts')->sum('gross_amount');
        $pendingRequests = DB::table('seller_payouts')->where('status', 'pending')->count();
        $pendingAmount = DB::table('seller_payouts')->where('status', 'pending')->sum('net_amount');
        $processingRequests = DB::table('seller_payouts')->where('status', 'processing')->count();
        $releasedRequests = DB::table('seller_payouts')->where('status', 'released')->count();
        $rejectedRequests = DB::table('seller_payouts')->where('status', 'rejected')->count();
        $activeSellers = DB::table('sellers')->count();
        $onHoldAmount = DB::table('seller_payouts')->where('status', 'rejected')->sum('net_amount');
        $onHoldCount = DB::table('seller_payouts')->where('status', 'rejected')->count();

        $sellerEarnings = DB::table('seller_payouts')
            ->join('sellers', 'seller_payouts.seller_id', '=', 'sellers.seller_id')
            ->select(
                'seller_payouts.seller_id',
                DB::raw("CONCAT(sellers.first_name, ' ', sellers.last_name) as seller_name"),
                DB::raw('SUM(seller_payouts.gross_amount) as total_gross'),
                DB::raw('SUM(seller_payouts.commission_amount) as total_commission'),
                DB::raw('SUM(seller_payouts.net_amount) as total_net')
            )
            ->groupBy('seller_payouts.seller_id', 'seller_name')
            ->orderByDesc('total_net')
            ->limit(20)
            ->get();

        return view('admin.payouts', compact(
            'payouts',
            'totalPayouts',
            'totalCommission',
            'totalGross',
            'pendingRequests',
            'pendingAmount',
            'processingRequests',
            'releasedRequests',
            'rejectedRequests',
            'activeSellers',
            'onHoldAmount',
            'onHoldCount',
            'sellerEarnings',
            'statusFilter',
            'search'
        ));
    }

    public function processPayout($id)
    {
        DB::table('seller_payouts')
            ->where('seller_payouts_id', $id)
            ->update([
                'status' => 'processing',
                'updated_at' => now(),
            ]);

        return back()->with('success', 'Payout marked as processing.');
    }

    public function rejectPayout($id)
    {
        DB::table('seller_payouts')
            ->where('seller_payouts_id', $id)
            ->update([
                'status' => 'rejected',
                'updated_at' => now(),
            ]);

        return back()->with('success', 'Payout rejected successfully.');
    }

    public function payoutDetails($id)
    {
        $payout = DB::table('seller_payouts')
            ->join('sellers', 'seller_payouts.seller_id', '=', 'sellers.seller_id')
            ->join('order_items', 'seller_payouts.order_item_id', '=', 'order_items.order_items_id')
            ->join('items', 'order_items.item_id', '=', 'items.items_id')
            ->leftJoin('orders', 'order_items.order_id', '=', 'orders.orders_id')
            ->select(
                'seller_payouts.*',
                'seller_payouts.seller_payouts_id as payout_id',
                DB::raw("CONCAT(sellers.first_name, ' ', sellers.last_name) as seller_name"),
                'sellers.seller_id as seller_id',
                'sellers.email as seller_email',
                'sellers.phone as seller_phone',
                'items.name as item_name',
                'order_items.unit_price as item_price',
                'order_items.quantity',
                'orders.order_number',
                'orders.fulfillment_status as order_status',
                'orders.created_at as order_date'
            )
            ->where('seller_payouts.seller_payouts_id', $id)
            ->first();

        if (!$payout) {
            return response()->json(['error' => 'Payout not found'], 404);
        }

        // Calculate totals for this seller
        $sellerTotals = DB::table('seller_payouts')
            ->where('seller_id', $payout->seller_id)
            ->select(
                DB::raw('SUM(gross_amount) as total_gross'),
                DB::raw('SUM(commission_amount) as total_commission'),
                DB::raw('SUM(net_amount) as total_net')
            )
            ->first();

        return response()->json([
            'payout' => $payout,
            'seller_totals' => $sellerTotals,
            'bank_info' => 'Not provided',
            'wallet_info' => 'Not provided'
        ]);
    }

    /**
     * Orders dashboard for admins.
     */
    public function ordersDashboard(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $searchDate = null;

        // Check if search is a date in DD/MM/YYYY format
        if ($search !== '' && preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $search, $matches)) {
            $day = (int) $matches[1];
            $month = (int) $matches[2];
            $year = (int) $matches[3];

            if (checkdate($month, $day, $year)) {
                $searchDate = sprintf('%04d-%02d-%02d', $year, $month, $day);
            }
        }

        $totalRevenue = DB::table('orders')->sum('total_amount');
        $totalOrders = DB::table('orders')->count();
        $pendingOrders = DB::table('orders')->where('fulfillment_status', '!=', 'delivered')->count();
        $avgOrderValue = $totalOrders > 0 ? round($totalRevenue / $totalOrders, 2) : 0;

        $recentOrders = DB::table('orders')
            ->leftJoin('customers', 'orders.customer_id', '=', 'customers.customer_id')
            ->select('orders.*', DB::raw("CONCAT(customers.first_name, ' ', customers.last_name) as customer_name"))
            ->when($search !== '', function ($query) use ($search, $searchDate) {
                if ($searchDate !== null) {
                    $query->whereDate('orders.created_at', $searchDate);
                    return;
                }

                $query->where(function ($inner) use ($search) {
                    $inner->where('orders.order_number', 'like', '%' . $search . '%')
                        ->orWhere(DB::raw("CONCAT(customers.first_name, ' ', customers.last_name)"), 'like', '%' . $search . '%')
                        ->orWhere('customers.email', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('orders.created_at', 'desc')
            ->limit(200)
            ->get();

        return view('admin.orders', compact('totalRevenue','totalOrders','pendingOrders','avgOrderValue','recentOrders','search'));
    }

    /**
     * View order details.
     */
    public function orderDetail($orderId)
    {
        $order = DB::table('orders')
            ->leftJoin('customers', 'orders.customer_id', '=', 'customers.customer_id')
            ->select('orders.*', 
                DB::raw("CONCAT(customers.first_name, ' ', customers.last_name) as customer_name"),
                'customers.email as customer_email',
                'customers.phone as customer_phone',
                'customers.address as customer_address'
            )
            ->where('orders.orders_id', $orderId)
            ->first();

        if (!$order) {
            abort(404, 'Order not found');
        }

        $items = DB::table('order_items')
            ->join('items', 'order_items.item_id', '=', 'items.items_id')
            ->leftJoin('sellers', 'order_items.seller_id', '=', 'sellers.seller_id')
            ->select('order_items.*', 'items.name', 'items.price', 
                DB::raw("CONCAT(sellers.first_name, ' ', sellers.last_name) as seller_name"),
                'sellers.email as seller_email')
            ->where('order_items.order_id', $orderId)
            ->get();

        $payment = DB::table('payments')
            ->where('order_id', $orderId)
            ->first();

        return view('admin.order-detail', compact('order', 'items', 'payment'));
    }

    /**
     * Update order status.
     */
    public function updateOrderStatus(Request $request, $orderId)
    {
        $validated = $request->validate([
            'status' => 'required|in:placed,processing,shipped,delivered,cancelled'
        ]);

        DB::table('orders')
            ->where('orders_id', $orderId)
            ->update(['fulfillment_status' => $validated['status']]);

        return back()->with('success', 'Order status updated to ' . ucfirst($validated['status']));
    }

    /**
     * Cancel order.
     */
    public function cancelOrder(Request $request, $orderId)
    {
        $validated = $request->validate([
            'reason' => 'required|string|max:500'
        ]);

        DB::table('orders')
            ->where('orders_id', $orderId)
            ->update([
                'fulfillment_status' => 'cancelled',
                'cancel_reason' => $validated['reason'],
                'cancelled_at' => now()
            ]);

        return back()->with('success', 'Order cancelled successfully');
    }

    /**
     * Refund order.
     */
    public function refundOrder(Request $request, $orderId)
    {
        $validated = $request->validate([
            'reason' => 'required|string|max:500'
        ]);

        DB::table('orders')
            ->where('orders_id', $orderId)
            ->update([
                'status' => 'refunded',
                'refund_reason' => $validated['reason'],
                'refunded_at' => now()
            ]);

        // Update payment status to rejected
        DB::table('payments')
            ->where('order_id', $orderId)
            ->update(['status' => 'rejected']);

        return back()->with('success', 'Order refunded successfully');
    }

    /**
     * Mark order as disputed.
     */
    public function markOrderDisputed(Request $request, $orderId)
    {
        $validated = $request->validate([
            'issue' => 'required|string|max:500'
        ]);

        DB::table('orders')
            ->where('orders_id', $orderId)
            ->update([
                'status' => 'disputed',
                'dispute_reason' => $validated['issue'],
                'disputed_at' => now()
            ]);

        return back()->with('success', 'Order marked as disputed');
    }

    /**
     * Commissions dashboard for admins.
     */
    public function commissions(Request $request)
    {
        // total commission sum
        $totalCommission = (float) DB::table('commissions')->sum('commission_amount');

        // average commission rate across records (percentage)
        $avgRate = DB::table('commissions')
            ->select(DB::raw('AVG(CASE WHEN total_amount > 0 THEN (commission_amount/total_amount)*100 ELSE 0 END) as avg_rate'))
            ->value('avg_rate');
        $avgRate = $avgRate ? round($avgRate, 2) : 0;

        // recent commission rows
        $recent = DB::table('commissions')
            ->leftJoin('sellers', 'commissions.seller_id', '=', 'sellers.seller_id')
            ->leftJoin('orders', 'commissions.order_id', '=', 'orders.orders_id')
            ->select('commissions.*', DB::raw("CONCAT(sellers.first_name, ' ', sellers.last_name) as seller_name"), 'orders.order_number')
            ->orderBy('commissions.created_at', 'desc')
            ->limit(20)
            ->get();

        return view('admin.commissions', compact('totalCommission','avgRate','recent'));
    }

    public function deliveries(Request $request)
    {
        $status = $request->query('status', 'all');
        $staffId = $request->query('staff_id');
        $dzongkhag = $request->query('dzongkhag');
        $search = trim((string) $request->query('search', ''));
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $deliveryStatuses = ['Picked Up', 'In Transit', 'Out for Delivery', 'Delivered', 'Returned'];

        $query = DB::table('deliveries')
            ->leftJoin('orders', 'deliveries.order_id', '=', 'orders.orders_id')
            ->leftJoin('delivery_staff', 'deliveries.delivery_staff_id', '=', 'delivery_staff.delivery_staff_id')
            ->leftJoin('customers', 'orders.customer_id', '=', 'customers.customer_id')
            ->select(
                'deliveries.*',
                'orders.order_number',
                'orders.dzongkhag',
                'orders.full_address',
                DB::raw("CONCAT(COALESCE(delivery_staff.first_name, ''), ' ', COALESCE(delivery_staff.last_name, '')) as staff_name"),
                DB::raw("CONCAT(COALESCE(customers.first_name, ''), ' ', COALESCE(customers.last_name, '')) as customer_name")
            );

        if (in_array($status, $deliveryStatuses, true)) {
            $query->where('deliveries.status', $status);
        }

        if ($staffId !== null && $staffId !== '') {
            $query->where('deliveries.delivery_staff_id', (int) $staffId);
        }

        if ($dzongkhag !== null && $dzongkhag !== '') {
            $query->where('orders.dzongkhag', $dzongkhag);
        }

        if ($startDate) {
            try {
                $startDate = Carbon::createFromFormat('Y-m-d', $startDate)->startOfDay();
                $query->where('deliveries.created_at', '>=', $startDate);
            } catch (\Exception $e) {
            }
        }

        if ($endDate) {
            try {
                $endDate = Carbon::createFromFormat('Y-m-d', $endDate)->endOfDay();
                $query->where('deliveries.created_at', '<=', $endDate);
            } catch (\Exception $e) {
            }
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('orders.order_number', 'like', '%' . $search . '%')
                    ->orWhere('orders.dzongkhag', 'like', '%' . $search . '%')
                    ->orWhere('deliveries.pickup_location', 'like', '%' . $search . '%')
                    ->orWhere('deliveries.delivery_location', 'like', '%' . $search . '%')
                    ->orWhere(DB::raw("CONCAT(COALESCE(customers.first_name, ''), ' ', COALESCE(customers.last_name, ''))"), 'like', '%' . $search . '%');
            });
        }

        $deliveries = $query
            ->orderByDesc('deliveries.created_at')
            ->limit(100)
            ->get();

        $deliveryCounts = [
            'picked_up' => DB::table('deliveries')->where('status', 'Picked Up')->count(),
            'in_transit' => DB::table('deliveries')->where('status', 'In Transit')->count(),
            'out_for_delivery' => DB::table('deliveries')->where('status', 'Out for Delivery')->count(),
            'delivered' => DB::table('deliveries')->where('status', 'Delivered')->count(),
            'returned' => DB::table('deliveries')->where('status', 'Returned')->count(),
        ];

        $dzongkhagCounts = DB::table('deliveries')
            ->leftJoin('orders', 'deliveries.order_id', '=', 'orders.orders_id')
            ->select('orders.dzongkhag', DB::raw('count(*) as total'))
            ->groupBy('orders.dzongkhag')
            ->orderByDesc('total')
            ->pluck('total', 'dzongkhag')
            ->toArray();

        $deliveryStaff = DB::table('delivery_staff')
            ->select('delivery_staff_id', 'first_name', 'last_name')
            ->orderBy('first_name')
            ->get()
            ->map(function ($staff) {
                $staff->full_name = trim($staff->first_name . ' ' . $staff->last_name);
                return $staff;
            });

        $dzongkhags = collect(config('delivery.dzongkhags'))->map(fn($item) => $item['name'])->toArray();

        return view('admin.deliveries', compact(
            'deliveries',
            'deliveryCounts',
            'dzongkhagCounts',
            'deliveryStaff',
            'dzongkhags',
            'deliveryStatuses',
            'status',
            'staffId',
            'dzongkhag',
            'search',
            'startDate',
            'endDate'
        ));
    }

    public function deliveryDetail($deliveryId)
    {
        $delivery = DB::table('deliveries')
            ->leftJoin('orders', 'deliveries.order_id', '=', 'orders.orders_id')
            ->leftJoin('delivery_staff', 'deliveries.delivery_staff_id', '=', 'delivery_staff.delivery_staff_id')
            ->leftJoin('customers', 'orders.customer_id', '=', 'customers.customer_id')
            ->select(
                'deliveries.*',
                'orders.order_number',
                'orders.dzongkhag',
                'orders.gewog',
                'orders.full_address',
                'orders.phone_number as delivery_phone',
                'orders.email_address as delivery_email',
                'orders.payment_status',
                'orders.payment_method',
                'orders.delivery_fee',
                'orders.total_amount',
                DB::raw("CONCAT(COALESCE(delivery_staff.first_name, ''), ' ', COALESCE(delivery_staff.last_name, '')) as staff_name"),
                DB::raw("CONCAT(COALESCE(customers.first_name, ''), ' ', COALESCE(customers.last_name, '')) as customer_name"),
                'customers.email as customer_email',
                'customers.phone as customer_phone',
                'customers.address as customer_address'
            )
            ->where('deliveries.deliveries_id', $deliveryId)
            ->first();

        if (!$delivery) {
            abort(404, 'Delivery not found');
        }

        $tracking = DB::table('delivery_trackings')
            ->where('order_id', $delivery->order_id)
            ->orderBy('created_at', 'asc')
            ->get();

        $items = DB::table('order_items')
            ->join('items', 'order_items.item_id', '=', 'items.items_id')
            ->where('order_items.order_id', $delivery->order_id)
            ->select('order_items.*', 'items.name', 'items.price')
            ->get();

        $deliveryStaff = DB::table('delivery_staff')
            ->select('delivery_staff_id', 'first_name', 'last_name')
            ->orderBy('first_name')
            ->get()
            ->map(function ($staff) {
                $staff->full_name = trim($staff->first_name . ' ' . $staff->last_name);
                return $staff;
            });

        $deliveryStatuses = ['Picked Up', 'In Transit', 'Out for Delivery', 'Delivered', 'Returned'];

        return view('admin.delivery-detail', compact('delivery', 'tracking', 'items', 'deliveryStaff', 'deliveryStatuses'));
    }

    public function assignDeliveryStaff(Request $request, $deliveryId)
    {
        $validated = $request->validate([
            'delivery_staff_id' => 'nullable|exists:delivery_staff,delivery_staff_id',
        ]);

        $delivery = DB::table('deliveries')->where('deliveries_id', $deliveryId)->first();
        if (!$delivery) {
            return back()->with('error', 'Delivery not found.');
        }

        DB::table('deliveries')->where('deliveries_id', $deliveryId)->update([
            'delivery_staff_id' => $validated['delivery_staff_id'] ?? null,
            'updated_at' => now(),
        ]);

        $staffName = null;
        if (!empty($validated['delivery_staff_id'])) {
            $staff = DB::table('delivery_staff')->where('delivery_staff_id', $validated['delivery_staff_id'])->first();
            $staffName = trim(($staff->first_name ?? '') . ' ' . ($staff->last_name ?? '')) ?: null;
        }

        DB::table('delivery_trackings')->insert([
            'order_id' => $delivery->order_id,
            'updated_by_delivery_staff_id' => $validated['delivery_staff_id'] ?? null,
            'status' => $staffName ? 'Assigned to ' . $staffName : 'Assignment removed',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Delivery assignment updated.');
    }

    public function updateDeliveryStatus(Request $request, $deliveryId)
    {
        $validated = $request->validate([
            'status' => 'required|in:Picked Up,In Transit,Out for Delivery,Delivered,Returned',
            'driver_name' => 'nullable|string|max:100',
            'vehicle_number' => 'nullable|string|max:50',
            'pickup_location' => 'nullable|string|max:255',
            'delivery_staff_id' => 'nullable|exists:delivery_staff,delivery_staff_id',
        ]);

        $delivery = DB::table('deliveries')->where('deliveries_id', $deliveryId)->first();
        if (!$delivery) {
            return back()->with('error', 'Delivery not found.');
        }

        $orderStatusMap = [
            'Picked Up' => 'processing',
            'In Transit' => 'shipped',
            'Out for Delivery' => 'shipped',
            'Delivered' => 'delivered',
            'Returned' => 'cancelled',
        ];

        DB::transaction(function () use ($validated, $delivery, $orderStatusMap) {
            DB::table('deliveries')->where('deliveries_id', $delivery->deliveries_id)->update([
                'delivery_staff_id' => $validated['delivery_staff_id'] ?? $delivery->delivery_staff_id,
                'pickup_location' => $validated['pickup_location'] ?? $delivery->pickup_location,
                'vehicle_number' => $validated['vehicle_number'] ?? $delivery->vehicle_number,
                'status' => $validated['status'],
                'updated_at' => now(),
            ]);

            DB::table('orders')->where('orders_id', $delivery->order_id)->update([
                'fulfillment_status' => $orderStatusMap[$validated['status']],
                'delivered_at' => $validated['status'] === 'Delivered' ? now() : null,
                'updated_at' => now(),
            ]);

            DB::table('delivery_trackings')->insert([
                'order_id' => $delivery->order_id,
                'updated_by_delivery_staff_id' => $validated['delivery_staff_id'] ?? $delivery->delivery_staff_id,
                'status' => $validated['status'],
                'driver_name' => $validated['driver_name'] ?? null,
                'vehicle_number' => $validated['vehicle_number'] ?? null,
                'pickup_location' => $validated['pickup_location'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return back()->with('success', 'Delivery status updated.');
    }

    public function reports(Request $request)
    {
        $period = $request->query('period', 'month');
        $categoryId = $request->query('category_id');
        $productId = $request->query('product_id');
        $customerId = $request->query('customer_id');
        $startDate = null;
        $endDate = null;

        switch ($period) {
            case 'today':
                $startDate = Carbon::today();
                $endDate = Carbon::today()->endOfDay();
                break;
            case 'week':
                $startDate = Carbon::today()->subDays(6)->startOfDay();
                $endDate = Carbon::today()->endOfDay();
                break;
            case 'custom':
                $startDate = $request->filled('start_date') ? Carbon::createFromFormat('Y-m-d', $request->query('start_date'))->startOfDay() : Carbon::today()->subDays(29)->startOfDay();
                $endDate = $request->filled('end_date') ? Carbon::createFromFormat('Y-m-d', $request->query('end_date'))->endOfDay() : Carbon::today()->endOfDay();
                break;
            case 'month':
            default:
                $startDate = Carbon::today()->startOfMonth();
                $endDate = Carbon::today()->endOfDay();
                break;
        }

        $periodLabel = match ($period) {
            'today' => 'Today',
            'week' => 'This Week',
            'custom' => 'Custom Range',
            default => 'This Month',
        };

        $salesToday = DB::table('orders')
            ->where('fulfillment_status', 'delivered')
            ->whereDate('created_at', Carbon::today())
            ->sum('total_amount');

        $salesWeek = DB::table('orders')
            ->where('fulfillment_status', 'delivered')
            ->whereBetween('created_at', [Carbon::today()->subDays(6)->startOfDay(), Carbon::today()->endOfDay()])
            ->sum('total_amount');

        $salesMonth = DB::table('orders')
            ->where('fulfillment_status', 'delivered')
            ->whereYear('created_at', Carbon::now()->year)
            ->whereMonth('created_at', Carbon::now()->month)
            ->sum('total_amount');

        $deliveredOrders = DB::table('orders')->where('fulfillment_status', 'delivered')->count();
        $orderCount = DB::table('orders')->count();
        $pendingOrders = DB::table('orders')->whereIn('fulfillment_status', ['placed', 'processing', 'shipped', 'out_for_delivery'])->count();
        $cancelledOrders = DB::table('orders')->whereIn('fulfillment_status', ['cancelled', 'returned'])->count();

        $filteredOrderQuery = DB::table('orders')
            ->when($categoryId || $productId || $customerId, function ($query) use ($categoryId, $productId, $customerId) {
                $query->join('order_items', 'orders.orders_id', '=', 'order_items.order_id');

                if ($categoryId) {
                    $query->join('items', 'order_items.item_id', '=', 'items.items_id')
                        ->where('items.category_id', $categoryId);
                }

                if ($productId) {
                    $query->where('order_items.item_id', $productId);
                }

                if ($customerId) {
                    $query->where('orders.customer_id', $customerId);
                }
            })
            ->when(!$categoryId && !$productId && !$customerId, function ($query) {
                // no additional join needed
            });

        $selectedPeriodLabel = $periodLabel;

        $salesInPeriod = DB::table('orders')
            ->where('fulfillment_status', 'delivered')
            ->whereBetween('created_at', [$startDate->format('Y-m-d H:i:s'), $endDate->format('Y-m-d H:i:s')])
            ->when($customerId, fn($query) => $query->where('customer_id', $customerId))
            ->sum('total_amount');

        $previousPeriod = match ($period) {
            'today' => [Carbon::yesterday()->startOfDay(), Carbon::yesterday()->endOfDay()],
            'week' => [Carbon::today()->subDays(13)->startOfDay(), Carbon::today()->subDays(7)->endOfDay()],
            'custom' => [
                $request->filled('start_date') ? Carbon::createFromFormat('Y-m-d', $request->query('start_date'))->subDays($endDate->diffInDays($startDate))->startOfDay() : Carbon::today()->subDays(59)->startOfDay(),
                $request->filled('start_date') ? Carbon::createFromFormat('Y-m-d', $request->query('start_date'))->subDay()->endOfDay() : Carbon::today()->subDays(30)->endOfDay()
            ],
            default => [Carbon::today()->subMonthNoOverflow()->startOfMonth(), Carbon::today()->subMonthNoOverflow()->endOfMonth()],
        };

        $previousSales = DB::table('orders')
            ->where('fulfillment_status', 'delivered')
            ->whereBetween('created_at', [$previousPeriod[0]->format('Y-m-d H:i:s'), $previousPeriod[1]->format('Y-m-d H:i:s')])
            ->when($customerId, fn($query) => $query->where('customer_id', $customerId))
            ->sum('total_amount');

        $revenueTrend = 'flat';
        if ($salesInPeriod > $previousSales) {
            $revenueTrend = 'up';
        } elseif ($salesInPeriod < $previousSales) {
            $revenueTrend = 'down';
        }

        $salesTrendLabels = [];
        $salesTrendData = [];

        $salesTrend = DB::table('orders')
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total_amount) as total'))
            ->where('fulfillment_status', 'delivered')
            ->whereBetween('created_at', [$startDate->format('Y-m-d H:i:s'), $endDate->format('Y-m-d H:i:s')])
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get();

        foreach ($salesTrend as $point) {
            $salesTrendLabels[] = Carbon::parse($point->date)->format('d M');
            $salesTrendData[] = round($point->total, 2);
        }

        $productSalesQuery = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.orders_id')
            ->join('items', 'order_items.item_id', '=', 'items.items_id')
            ->when($startDate && $endDate, fn($query) => $query->whereBetween('orders.created_at', [$startDate->format('Y-m-d H:i:s'), $endDate->format('Y-m-d H:i:s')]))
            ->when($categoryId, fn($query) => $query->where('items.category_id', $categoryId))
            ->when($productId, fn($query) => $query->where('order_items.item_id', $productId))
            ->when($customerId, fn($query) => $query->where('orders.customer_id', $customerId))
            ->select('items.items_id', 'items.name', 'items.category_id', DB::raw('SUM(order_items.quantity) as sold'), DB::raw('SUM(order_items.line_total) as revenue'))
            ->groupBy('items.items_id', 'items.name', 'items.category_id');

        $topSellingProducts = (clone $productSalesQuery)->orderByDesc('sold')->limit(5)->get();
        $leastSellingProducts = (clone $productSalesQuery)->orderBy('sold')->limit(5)->get();

        $outOfStockProducts = DB::table('items')
            ->leftJoin('categories', 'items.category_id', '=', 'categories.categories_id')
            ->where(function ($query) {
                $query->where('items.stock_state', 'stock_out')->orWhere('items.quantity', '<=', 0);
            })
            ->select('items.items_id', 'items.name', 'items.quantity', 'categories.name as category_name')
            ->orderBy('items.name')
            ->limit(6)
            ->get();

        $newCustomers = DB::table('orders')
            ->select('customer_id', DB::raw('COUNT(*) as order_count'))
            ->groupBy('customer_id')
            ->havingRaw('COUNT(*) = 1')
            ->count();

        $returningCustomers = DB::table('orders')
            ->select('customer_id', DB::raw('COUNT(*) as order_count'))
            ->groupBy('customer_id')
            ->havingRaw('COUNT(*) > 1')
            ->count();

        $activeUsers = DB::table('customers')->where('status', 'active')->count();
        $inactiveUsers = DB::table('customers')->where('status', 'inactive')->count();

        $topCustomers = DB::table('orders')
            ->join('customers', 'orders.customer_id', '=', 'customers.customer_id')
            ->select('customers.customer_id', DB::raw("CONCAT(customers.first_name, ' ', customers.last_name) as customer_name"), DB::raw('SUM(orders.total_amount) as spend'))
            ->when($startDate && $endDate, fn($query) => $query->whereBetween('orders.created_at', [$startDate->format('Y-m-d H:i:s'), $endDate->format('Y-m-d H:i:s')]))
            ->when($customerId, fn($query) => $query->where('orders.customer_id', $customerId))
            ->groupBy('customers.customer_id', 'customers.first_name', 'customers.last_name')
            ->orderByDesc('spend')
            ->limit(10)
            ->get();

        $customerLifetimeValue = DB::table('orders')
            ->where('fulfillment_status', 'delivered')
            ->select(DB::raw('SUM(total_amount) / NULLIF(COUNT(DISTINCT customer_id), 0) as clv'))
            ->value('clv') ?? 0;

        $revenueByCategory = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.orders_id')
            ->join('items', 'order_items.item_id', '=', 'items.items_id')
            ->join('categories', 'items.category_id', '=', 'categories.categories_id')
            ->when($startDate && $endDate, fn($query) => $query->whereBetween('orders.created_at', [$startDate->format('Y-m-d H:i:s'), $endDate->format('Y-m-d H:i:s')]))
            ->when($categoryId, fn($query) => $query->where('items.category_id', $categoryId))
            ->when($productId, fn($query) => $query->where('order_items.item_id', $productId))
            ->select('categories.categories_id', 'categories.name as category_name', DB::raw('SUM(order_items.line_total) as revenue'))
            ->groupBy('categories.categories_id', 'categories.name')
            ->orderByDesc('revenue')
            ->get();

        $discountsApplied = DB::table('discounts')->where('is_active', true)->count();

        $estimatedProfit = DB::table('order_items')
            ->join('items', 'order_items.item_id', '=', 'items.items_id')
            ->select(DB::raw('SUM(order_items.line_total - (items.seller_receivable * order_items.quantity)) as profit'))
            ->value('profit') ?? 0;

        $averageRatingPerProduct = DB::table('reviews')
            ->join('items', 'reviews.item_id', '=', 'items.items_id')
            ->select('items.items_id', 'items.name', DB::raw('AVG(reviews.rating) as avg_rating'))
            ->groupBy('items.items_id', 'items.name')
            ->orderBy('avg_rating')
            ->limit(10)
            ->get();

        $lowRatedProducts = DB::table('reviews')
            ->join('items', 'reviews.item_id', '=', 'items.items_id')
            ->select('items.items_id', 'items.name', DB::raw('AVG(reviews.rating) as avg_rating'), DB::raw('COUNT(reviews.reviews_id) as review_count'))
            ->groupBy('items.items_id', 'items.name')
            ->havingRaw('AVG(reviews.rating) <= 3')
            ->orderBy('avg_rating')
            ->limit(5)
            ->get();

        $commonComplaints = DB::table('reviews')
            ->join('items', 'reviews.item_id', '=', 'items.items_id')
            ->join('customers', 'reviews.customer_id', '=', 'customers.customer_id')
            ->select('reviews.rating', 'reviews.comment', 'items.name as item_name', DB::raw("CONCAT(customers.first_name, ' ', customers.last_name) as customer_name"))
            ->where('reviews.rating', '<=', 3)
            ->orderByDesc('reviews.created_at')
            ->limit(5)
            ->get();

        $highCancellationProducts = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.orders_id')
            ->join('items', 'order_items.item_id', '=', 'items.items_id')
            ->whereIn('orders.fulfillment_status', ['cancelled', 'returned'])
            ->select('items.items_id', 'items.name', DB::raw('SUM(order_items.quantity) as cancelled_quantity'))
            ->groupBy('items.items_id', 'items.name')
            ->orderByDesc('cancelled_quantity')
            ->limit(4)
            ->get();

        $lowStockAlerts = DB::table('items')
            ->where(function ($query) {
                $query->where('stock_state', 'stock_out')->orWhere('quantity', '<=', 0);
            })
            ->count();

        $highReturnRate = $orderCount > 0 ? round(($cancelledOrders / $orderCount) * 100, 1) : 0;
        $salesDrop = $revenueTrend === 'down' && $previousSales > 0;

        $categories = DB::table('categories')->orderBy('name')->get();
        $products = DB::table('items')->orderBy('name')->get();
        $customers = DB::table('customers')->orderBy('first_name')->get();

        return view('admin.reports', compact(
            'salesToday',
            'salesWeek',
            'salesMonth',
            'orderCount',
            'deliveredOrders',
            'pendingOrders',
            'cancelledOrders',
            'salesInPeriod',
            'previousSales',
            'revenueTrend',
            'salesTrendLabels',
            'salesTrendData',
            'topSellingProducts',
            'leastSellingProducts',
            'outOfStockProducts',
            'newCustomers',
            'returningCustomers',
            'activeUsers',
            'inactiveUsers',
            'customerLifetimeValue',
            'topCustomers',
            'revenueByCategory',
            'discountsApplied',
            'estimatedProfit',
            'lowRatedProducts',
            'commonComplaints',
            'highCancellationProducts',
            'lowStockAlerts',
            'highReturnRate',
            'salesDrop',
            'categories',
            'products',
            'customers',
            'period',
            'categoryId',
            'productId',
            'customerId',
            'selectedPeriodLabel'
        ));
    }

    public function settings(Request $request)
    {
        $systemStats = [
            'users' => DB::table('customers')->count() + DB::table('sellers')->count() + DB::table('delivery_staff')->count(),
            'items' => DB::table('items')->count(),
            'reviews' => DB::table('reviews')->count(),
        ];

        $settings = DB::table('settings')->pluck('value', 'key')->toArray();

        $deliveryDzongkhags = collect(config('delivery.dzongkhags'))->mapWithKeys(function ($item, $key) {
            return [$key => $item['name']];
        })->toArray();

        return view('admin.settings', compact(
            'systemStats',
            'settings',
            'deliveryDzongkhags'
        ));
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'store_name' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'phone_number' => 'nullable|string|max:40',
            'business_address' => 'nullable|string|max:500',
            'default_delivery_fee' => 'nullable|numeric|min:0',
            'delivery_time_estimate' => 'nullable|string|max:255',
            'delivery_available_dzongkhags' => 'nullable|array',
            'delivery_available_dzongkhags.*' => 'string',
            'auto_assign_rider' => 'nullable|in:on,off',
            'cod_enabled' => 'nullable|in:on,off',
            'online_payment_enabled' => 'nullable|in:on,off',
            'bank_details' => 'nullable|string|max:1000',
            'tax_percentage' => 'nullable|numeric|min:0|max:100',
            'tax_enabled' => 'nullable|in:on,off',
            'email_notifications' => 'nullable|in:on,off',
            'order_notifications' => 'nullable|in:on,off',
            'delivery_notifications' => 'nullable|in:on,off',
            'admin_roles' => 'nullable|string|max:1000',
            'staff_permissions' => 'nullable|string|max:1000',
            'two_factor_auth' => 'nullable|in:on,off',
            'current_password' => 'nullable|string|min:6|required_with:new_password',
            'new_password' => 'nullable|string|min:6|confirmed',
        ]);

        $booleanFields = [
            'auto_assign_rider',
            'cod_enabled',
            'online_payment_enabled',
            'tax_enabled',
            'email_notifications',
            'order_notifications',
            'delivery_notifications',
            'two_factor_auth',
        ];

        foreach ($booleanFields as $field) {
            $validated[$field] = $request->filled($field) ? 'on' : 'off';
        }

        if ($request->hasFile('logo')) {
            $path = Storage::disk('public')->putFile('settings', $request->file('logo'));
            if ($path) {
                $validated['logo_url'] = Storage::disk('public')->url($path);
            }
        }

        if (!empty($validated['new_password'])) {
            $adminId = session('auth_id');
            $admin = DB::table('admins')->where('admin_id', $adminId)->first();
            $currentPassword = $validated['current_password'] ?? '';
            $passwordMatches = false;

            if ($admin) {
                $passwordMatches = Hash::check($currentPassword, $admin->password)
                    || hash_equals($admin->password, $currentPassword);
            }

            if (! $passwordMatches) {
                return back()->withInput()->with('error', 'Current password is incorrect.');
            }

            DB::table('admins')->where('admin_id', $adminId)->update([
                'password' => Hash::make($validated['new_password']),
                'updated_at' => now(),
            ]);
        }

        if (isset($validated['delivery_available_dzongkhags']) && is_array($validated['delivery_available_dzongkhags'])) {
            $validated['delivery_available_dzongkhags'] = json_encode(array_values($validated['delivery_available_dzongkhags']));
        }

        $settingsToSave = [
            'store_name',
            'logo_url',
            'contact_email',
            'phone_number',
            'business_address',
            'default_delivery_fee',
            'delivery_time_estimate',
            'delivery_available_dzongkhags',
            'auto_assign_rider',
            'cod_enabled',
            'online_payment_enabled',
            'bank_details',
            'tax_percentage',
            'tax_enabled',
            'email_notifications',
            'order_notifications',
            'delivery_notifications',
            'admin_roles',
            'staff_permissions',
            'two_factor_auth',
        ];

        foreach ($settingsToSave as $settingKey) {
            if (array_key_exists($settingKey, $validated)) {
                DB::table('settings')->updateOrInsert(
                    ['key' => $settingKey],
                    ['value' => $validated[$settingKey]]
                );
            }
        }

        return redirect()->route('admin.settings')->with('success', 'Settings updated successfully.');
    }

    /**
     * Payments dashboard for admins.
     */
    public function paymentsDashboard(Request $request)
    {
        $today = now()->toDateString();
        $year = now()->year;
        $month = now()->month;

        $paidQueryBase = function () {
            return DB::table('payments')
                ->join('orders', 'payments.order_id', '=', 'orders.orders_id')
                ->where(function ($query) {
                    $query->where('payments.status', 'verified')
                        ->orWhere(function ($sub) {
                            $sub->where('payments.payment_method', 'cash')
                                ->where('orders.fulfillment_status', 'delivered');
                        });
                });
        };

        $totalRevenue = (float) $paidQueryBase()->sum('payments.amount');
        $monthlyRevenue = (float) $paidQueryBase()
            ->whereYear('payments.created_at', $year)
            ->whereMonth('payments.created_at', $month)
            ->sum('payments.amount');
        $todayRevenue = (float) $paidQueryBase()
            ->whereDate('payments.created_at', $today)
            ->sum('payments.amount');

        $platformCommission = round($totalRevenue * 0.03, 2);

        $pendingPayments = DB::table('payments')
            ->join('orders', 'payments.order_id', '=', 'orders.orders_id')
            ->where(function ($query) {
                $query->where('payments.status', 'submitted')
                    ->orWhere(function ($sub) {
                        $sub->where('payments.payment_method', 'cash')
                            ->where('orders.fulfillment_status', '!=', 'delivered');
                    });
            })
            ->count();

        $paidPayments = $paidQueryBase()->count();
        $failedPayments = DB::table('payments')->where('status', 'rejected')->count();

        $refundedPayments = DB::table('payments')
            ->join('orders', 'payments.order_id', '=', 'orders.orders_id')
            ->where(function ($query) {
                $query->where('payments.status', 'refunded')
                    ->orWhere('orders.fulfillment_status', 'cancelled');
            })
            ->count();

        $recentPayments = DB::table('payments')
            ->leftJoin('orders', 'payments.order_id', '=', 'orders.orders_id')
            ->leftJoin('customers', 'payments.customer_id', '=', 'customers.customer_id')
            ->select(
                'payments.*',
                'orders.order_number',
                'orders.fulfillment_status as order_status',
                'orders.fulfillment_status',
                'orders.payment_method as order_payment_method',
                DB::raw("CONCAT(COALESCE(customers.first_name, ''), ' ', COALESCE(customers.last_name, '')) as customer_name")
            )
            ->orderBy('payments.created_at', 'desc')
            ->limit(50)
            ->get();

        $refundSelect = [
            'payments.payments_id',
            'payments.payment_reference',
            'payments.order_id',
            'orders.order_number',
            'payments.amount',
            'payments.payment_method',
            'payments.updated_at as refund_date',
            DB::raw("CONCAT(COALESCE(customers.first_name, ''), ' ', COALESCE(customers.last_name, '')) as customer_name")
        ];

        if (Schema::hasColumn('orders', 'refund_reason')) {
            $refundSelect[] = 'orders.refund_reason';
        }
        if (Schema::hasColumn('orders', 'refunded_at')) {
            $refundSelect[] = 'orders.refunded_at as order_refunded_at';
        }

        $refundPayments = DB::table('payments')
            ->join('orders', 'payments.order_id', '=', 'orders.orders_id')
            ->leftJoin('customers', 'payments.customer_id', '=', 'customers.customer_id')
            ->select($refundSelect)
            ->where(function ($query) {
                $query->where('payments.status', 'refunded')
                    ->orWhere('orders.fulfillment_status', 'cancelled');
            })
            ->orderBy('payments.updated_at', 'desc')
            ->limit(20)
            ->get();

        return view('admin.payments', compact(
            'totalRevenue',
            'monthlyRevenue',
            'todayRevenue',
            'platformCommission',
            'pendingPayments',
            'paidPayments',
            'failedPayments',
            'refundedPayments',
            'recentPayments',
            'refundPayments'
        ));
    }

    public function products(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $searchDate = null;

        if ($search !== '' && preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $search, $matches)) {
            $day = (int) $matches[1];
            $month = (int) $matches[2];
            $year = (int) $matches[3];

            if (checkdate($month, $day, $year)) {
                $searchDate = sprintf('%04d-%02d-%02d', $year, $month, $day);
            }
        }

        $products = DB::table('items')
            ->leftJoin('sellers', 'items.seller_id', '=', 'sellers.seller_id')
            ->select(
                'items.*',
                DB::raw("CONCAT(COALESCE(sellers.first_name, ''), ' ', COALESCE(sellers.last_name, '')) as seller_name")
            )
            ->when($search !== '', function ($query) use ($search, $searchDate) {
                if ($searchDate !== null) {
                    $query->whereDate('items.created_at', $searchDate);
                    return;
                }

                $query->where(function ($inner) use ($search) {
                    $inner->where('items.name', 'like', '%' . $search . '%')
                        ->orWhere('items.description', 'like', '%' . $search . '%')
                        ->orWhere('items.status', 'like', '%' . $search . '%')
                        ->orWhere('items.items_id', 'like', '%' . $search . '%')
                        ->orWhereRaw("CONCAT(COALESCE(sellers.first_name, ''), ' ', COALESCE(sellers.last_name, '')) like ?", ['%' . $search . '%']);
                });
            })
            ->orderBy('items.created_at', 'desc')
            ->limit(200)
            ->get()
            ->map(function ($product) {
                $images = DB::table('item_images')
                    ->where('item_id', $product->items_id)
                    ->orderBy('item_images_id')
                    ->pluck('image_url')
                    ->toArray();

                if (!empty($product->image_path) && !in_array($product->image_path, $images)) {
                    array_unshift($images, $product->image_path);
                }

                $images = array_values(array_filter(array_map([$this, 'normalizeImageUrl'], $images)));
                $product->image = $images[0] ?? null;

                return $product;
            });

        return view('admin.products', compact('products', 'search'));
    }

    public function pending(Request $request)
    {
        $statusFilter = $request->query('status', 'pending');

        $q = DB::table('items')->orderBy('created_at', 'desc');
        if ($statusFilter && $statusFilter !== 'all') {
            $q->where('status', $statusFilter);
        }
        $products = $q->get();

        $products = $products->map(function($p){
            $images = DB::table('item_images')->where('item_id', $p->items_id)->orderBy('item_images_id')->pluck('image_url')->toArray();
            if(!empty($p->image_path) && !in_array($p->image_path, $images)){
                array_unshift($images, $p->image_path);
            }
            $images = array_values(array_filter(array_map([$this, 'normalizeImageUrl'], $images)));
            // include video (if set) as last thumbnail so admins can inspect it like an image
            if (!empty($p->video)) {
                $v = $this->normalizeImageUrl($p->video);
                if ($v && !in_array($v, $images)) $images[] = $v;
            }
            $p->images = count($images) ? json_encode($images) : null;
            $p->image = !empty($images[0]) ? $images[0] : null;
            return $p;
        });

        return view('admin.products_pending', compact('products'));
    }

    public function pendingShow(Request $request, $id)
    {
        $item = DB::table('items')->where('items_id', $id)->first();
        if (!$item) {
            return back()->with('error', 'Product not found.');
        }

        $images = DB::table('item_images')->where('item_id', $item->items_id)->orderBy('item_images_id')->pluck('image_url')->toArray();
        if (!empty($item->image_path) && !in_array($item->image_path, $images)) {
            array_unshift($images, $item->image_path);
        }
        $images = array_values(array_filter(array_map([$this, 'normalizeImageUrl'], $images)));
        // append video if available
        if (!empty($item->video)) {
            $v = $this->normalizeImageUrl($item->video);
            if ($v && !in_array($v, $images)) $images[] = $v;
        }

        $video = $item->video ?? null;

        return view('admin.product_pending_detail', compact('item','images','video'));
    }

    /**
     * Show a dedicated page for verifying a single image submitted for an item.
     */
    public function verifyImage(Request $request, $itemId, $index)
    {
        $item = DB::table('items')->where('items_id', $itemId)->first();
        if (!$item) return back()->with('error', 'Item not found.');

        $images = DB::table('item_images')->where('item_id', $item->items_id)->orderBy('item_images_id')->pluck('image_url')->toArray();
        if (!empty($item->image_path) && !in_array($item->image_path, $images)) {
            array_unshift($images, $item->image_path);
        }
        $images = array_values(array_filter(array_map([$this, 'normalizeImageUrl'], $images)));
        // include item's video as a last item so it can be verified like an image
        if (!empty($item->video)) {
            $v = $this->normalizeImageUrl($item->video);
            if ($v && !in_array($v, $images)) $images[] = $v;
        }

        $total = count($images);
        $idx = (int) $index;
        if ($idx < 0) $idx = 0;
        if ($idx >= $total) $idx = $total - 1;

        $current = $images[$idx] ?? null;

        $videoUrl = null;
        if (!empty($item->video)) {
            $videoUrl = $this->normalizeImageUrl($item->video);
        }

        // attach seller contact and other helpful product details for the view
        $sellerName = $sellerEmail = $sellerPhone = $sellerAddress = null;
        if (!empty($item->seller_id)) {
            $seller = DB::table('sellers')->where('seller_id', $item->seller_id)->first();
            if ($seller) {
                $sellerName = trim(($seller->first_name ?? '') . ' ' . ($seller->last_name ?? ''));
                $sellerEmail = $seller->email ?? null;
                $sellerPhone = $seller->phone ?? null;
                $sellerAddress = $seller->address ?? null;
            }
        }
        $item->seller_name = $sellerName ?? ($item->seller_name ?? null);
        $item->seller_email = $sellerEmail ?? ($item->seller_email ?? null);
        $item->seller_phone = $sellerPhone ?? ($item->seller_phone ?? null);
        $item->seller_address = $sellerAddress ?? ($item->seller_address ?? null);

        // attach category name
        $categoryName = null;
        if (!empty($item->category_id)) {
            $cat = DB::table('categories')->where('categories_id', $item->category_id)->first();
            $categoryName = $cat ? $cat->name : null;
        }
        $item->category_name = $categoryName ?? ($item->category_name ?? null);

        return view('admin.image_verify', compact('item','images','current','idx','total','videoUrl'));
    }

    /**
     * Handle approve/reject action for a single image. (Non-persistent placeholder)
     */
    public function reviewImage(Request $request, $itemId, $index)
    {
        $validated = $request->validate([
            'action' => 'required|in:approve,reject',
            'note' => 'required_if:action,reject|string',
        ]);


        $action = $validated['action'];

        // find item
        $item = DB::table('items')->where('items_id', $itemId)->first();
        if (!$item) {
            return back()->with('error', 'Item not found.');
        }

        $adminId = (int) $request->session()->get('auth_id');

        // map image-level review to item status for now
        $newStatus = $action === 'approve' ? 'approved' : 'rejected';

        $update = [
            'status' => $newStatus,
            'reviewed_by_admin_id' => $adminId,
            'review_note' => $validated['note'] ?? null,
            'updated_at' => now(),
        ];

        // apply 15% markup once when approving (guarded by markup_applied)
        if ($action === 'approve') {
            $markupApplied = isset($item->markup_applied) ? (int)$item->markup_applied : 0;
            $currentPrice = is_numeric($item->price) ? (float)$item->price : null;
            if (!$markupApplied && $currentPrice !== null) {
                $newPrice = round($currentPrice * 1.15, 2);
                $update['price'] = $newPrice;
                if (Schema::hasColumn('items', 'price_original')) {
                    $update['price_original'] = $currentPrice;
                }
                if (Schema::hasColumn('items', 'markup_applied')) {
                    $update['markup_applied'] = 1;
                }
            }
        }

        DB::table('items')->where('items_id', $itemId)->update($update);

        $msg = $action === 'approve' ? 'Image approved' : 'Image rejected';
        return redirect()->route('admin.products.pending')->with('success', $msg);
    }

    /**
     * Show a full product verification page (keeps admin layout/nav) where admin can
     * inspect all images and click any thumbnail to verify that image.
     */
    public function productVerify(Request $request, $itemId)
    {
        $item = DB::table('items')->where('items_id', $itemId)->first();
        if (!$item) return back()->with('error', 'Item not found.');

        $images = DB::table('item_images')->where('item_id', $item->items_id)->orderBy('item_images_id')->pluck('image_url')->toArray();
        if (!empty($item->image_path) && !in_array($item->image_path, $images)) {
            array_unshift($images, $item->image_path);
        }
        $images = array_values(array_filter(array_map([$this, 'normalizeImageUrl'], $images)));
        if (!empty($item->video)) {
            $v = $this->normalizeImageUrl($item->video);
            if ($v && !in_array($v, $images)) $images[] = $v;
        }

        $video = $item->video ?? null;

        return view('admin.product_verify', compact('item','images','video'));
    }

    /**
     * Show admin edit form for a product
     */
    public function editProduct(Request $request, $itemId)
    {
        $item = DB::table('items')->where('items_id', $itemId)->first();
        if (!$item) return back()->with('error', 'Item not found.');

        // attach seller and category details
        if (!empty($item->seller_id)) {
            $seller = DB::table('sellers')->where('seller_id', $item->seller_id)->first();
            if ($seller) {
                $item->seller_name = trim(($seller->first_name ?? '') . ' ' . ($seller->last_name ?? ''));
                $item->seller_email = $seller->email ?? null;
                $item->seller_phone = $seller->phone ?? null;
            }
        }
        if (!empty($item->category_id)) {
            $cat = DB::table('categories')->where('categories_id', $item->category_id)->first();
            $item->category_name = $cat ? $cat->name : null;
        }

        return view('admin.product_edit', compact('item'));
    }

    /**
     * Handle admin product update
     */
    public function updateProduct(Request $request, $itemId)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:200',
            'price' => 'required|numeric|min:0',
            'category' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'condition' => 'nullable|string|max:100',
            'size' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:50',
            'quantity' => 'nullable|integer|min:0',
        ]);

        // resolve or create category
        $categoryId = null;
        if (!empty($validated['category'])) {
            $cat = DB::table('categories')->where('name', $validated['category'])->first();
            if (!$cat) {
                $slug = strtolower(preg_replace('/[^A-Za-z0-9]+/','-', trim($validated['category'])));
                $categoryId = DB::table('categories')->insertGetId([
                    'name' => $validated['category'],
                    'slug' => $slug,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                $categoryId = $cat->categories_id;
            }
        }

        $update = [
            'name' => $validated['name'],
            'price' => $validated['price'],
            'description' => $validated['description'] ?? null,
            'location' => $validated['location'] ?? null,
            'condition' => $validated['condition'] ?? null,
            'size' => $validated['size'] ?? null,
            'color' => $validated['color'] ?? null,
            'quantity' => $validated['quantity'] ?? null,
            'updated_at' => now(),
        ];
        if ($categoryId) $update['category_id'] = $categoryId;

        DB::table('items')->where('items_id', $itemId)->update($update);

        return redirect()->route('admin.product.verify', ['itemId' => $itemId])->with('success', 'Product updated successfully.');
    }

    public function discounts()
    {
        $discounts = DB::table('discounts')
            ->orderByDesc('created_at')
            ->get();

        $products = DB::table('items')
            ->select('items_id', 'name', 'price', 'quantity')
            ->orderBy('name')
            ->get();

        $categories = DB::table('categories')
            ->select('categories_id', 'name')
            ->orderBy('name')
            ->get();

        return view('admin.discounts', compact('discounts', 'products', 'categories'));
    }

    public function storeDiscount(Request $request)
    {
        $request->merge([
            'starts_at' => $this->normalizeDiscountDate($request->input('starts_at')),
            'ends_at' => $this->normalizeDiscountDate($request->input('ends_at')),
        ]);

        $validated = $request->validate([
            'title' => 'required|string|max:120',
            'description' => 'nullable|string',
            'type' => 'required|in:percent,fixed',
            'value' => 'required|numeric|min:0',
            'target_type' => 'nullable|in:product,category,all',
            'target_id' => 'nullable|integer',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
            'is_active' => 'nullable|boolean',
        ]);

        if ($validated['type'] === 'percent' && (float) $validated['value'] > 100) {
            return back()->withInput()->with('error', 'Percent discount cannot exceed 100%.');
        }

        DB::table('discounts')->insert([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'type' => $validated['type'],
            'value' => $validated['value'],
            'starts_at' => $validated['starts_at'] ?? null,
            'ends_at' => $validated['ends_at'] ?? null,
            'is_active' => $request->boolean('is_active', true),
            'created_by_admin_id' => (int) $request->session()->get('auth_id') ?: null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Discount created successfully.');
    }

    public function updateDiscount(Request $request, int $discountId)
    {
        $request->merge([
            'starts_at' => $this->normalizeDiscountDate($request->input('starts_at')),
            'ends_at' => $this->normalizeDiscountDate($request->input('ends_at')),
        ]);

        $validated = $request->validate([
            'title' => 'required|string|max:120',
            'description' => 'nullable|string',
            'type' => 'required|in:percent,fixed',
            'value' => 'required|numeric|min:0',
            'target_type' => 'nullable|in:product,category,all',
            'target_id' => 'nullable|integer',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
            'is_active' => 'nullable|boolean',
        ]);

        if ($validated['type'] === 'percent' && (float) $validated['value'] > 100) {
            return back()->withInput()->with('error', 'Percent discount cannot exceed 100%.');
        }

        DB::table('discounts')
            ->where('discounts_id', $discountId)
            ->update([
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'type' => $validated['type'],
                'value' => $validated['value'],
                'starts_at' => $validated['starts_at'] ?? null,
                'ends_at' => $validated['ends_at'] ?? null,
                'is_active' => $request->boolean('is_active', false),
                'updated_at' => now(),
            ]);

        return back()->with('success', 'Discount updated successfully.');
    }

    public function deleteDiscount(int $discountId)
    {
        DB::table('discounts')->where('discounts_id', $discountId)->delete();
        return back()->with('success', 'Discount removed successfully.');
    }

    private function normalizeDiscountDate(?string $value): ?string
    {
        if (!$value) {
            return null;
        }

        $formats = [
            'd/m/Y h:i A',
            'd/m/Y H:i',
            'Y-m-d H:i:s',
            'Y-m-d H:i',
        ];

        foreach ($formats as $format) {
            try {
                $date = Carbon::createFromFormat($format, trim($value));
                if ($date) {
                    return $date->format('Y-m-d H:i:s');
                }
            } catch (\Exception $e) {
                // continue trying next format
            }
        }

        try {
            return Carbon::parse($value)->format('Y-m-d H:i:s');
        } catch (\Exception $e) {
            return $value;
        }
    }

    public function members(Request $request)
    {
        $search = $request->query('search');
        $statusFilter = $request->query('status', 'all');

        $customersQuery = DB::table('customers');

        if ($statusFilter !== 'all') {
            $customersQuery->where('status', $statusFilter);
        }

        if ($search) {
            $customersQuery->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $customers = $customersQuery->orderBy('customer_id', 'desc')->paginate(15);

        $activeCount = DB::table('customers')->where('status', 'active')->count();
        $inactiveCount = DB::table('customers')->where('status', 'inactive')->count();

        return view('admin.members', compact('customers', 'search', 'statusFilter', 'activeCount', 'inactiveCount'));
    }

    public function releasePayout($id)
    {
        DB::table('seller_payouts')
            ->where('seller_payouts_id', $id)
            ->update([
                'status' => 'released',
                'released_at' => now(),
                'updated_at' => now(),
            ]);

        return back()->with('success', 'Payout released successfully.');
    }

    public function toggleUserStatus(Request $request, $role, $id)
    {
        $map = [
            'customer' => ['table' => 'customers', 'id' => 'customer_id'],
            'seller' => ['table' => 'sellers', 'id' => 'seller_id'],
            'delivery_staff' => ['table' => 'delivery_staff', 'id' => 'delivery_staff_id'],
        ];

        if (!isset($map[$role])) {
            return back()->with('error', 'Invalid role.');
        }

        $table = $map[$role]['table'];
        $idCol = $map[$role]['id'];

        $current = DB::table($table)->where($idCol, $id)->value('status');
        if (is_null($current)) {
            return back()->with('error', 'User not found.');
        }

        $new = $current === 'active' ? 'inactive' : 'active';

        DB::table($table)->where($idCol, $id)->update([
            'status' => $new,
            'updated_at' => now(),
        ]);

        return back()->with('success', 'User status updated to ' . $new);
    }

    public function deleteUser(Request $request, $role, $id)
    {
        $map = [
            'customer' => ['table' => 'customers', 'id' => 'customer_id'],
            'seller' => ['table' => 'sellers', 'id' => 'seller_id'],
            'delivery_staff' => ['table' => 'delivery_staff', 'id' => 'delivery_staff_id'],
        ];

        if (!isset($map[$role])) {
            return back()->with('error', 'Invalid role.');
        }

        $table = $map[$role]['table'];
        $idCol = $map[$role]['id'];

        $exists = DB::table($table)->where($idCol, $id)->exists();
        if (!$exists) {
            return back()->with('error', 'User not found.');
        }

        DB::table($table)->where($idCol, $id)->delete();

        return back()->with('success', 'User deleted successfully.');
    }

    public function flagUser(Request $request, $role, $id)
    {
        $map = [
            'customer' => ['table' => 'customers', 'id' => 'customer_id'],
            'seller' => ['table' => 'sellers', 'id' => 'seller_id'],
            'delivery_staff' => ['table' => 'delivery_staff', 'id' => 'delivery_staff_id'],
        ];

        if (!isset($map[$role])) {
            return back()->with('error', 'Invalid role.');
        }

        $table = $map[$role]['table'];
        $idCol = $map[$role]['id'];

        $current = DB::table($table)->where($idCol, $id)->value('flagged');
        if (is_null($current)) {
            return back()->with('error', 'User not found.');
        }

        $new = (int) $current === 1 ? 0 : 1;
        $reason = trim((string) $request->input('flag_reason', ''));

        if ($new === 1) {
            $request->validate([
                'flag_reason' => ['required', 'string', 'max:500'],
            ]);
        }

        DB::table($table)->where($idCol, $id)->update([
            'flagged' => $new,
            'flag_reason' => $new === 1 ? $reason : null,
            'updated_at' => now(),
        ]);

        return back()->with('success', $new ? 'User flagged successfully.' : 'User unflagged successfully.');
    }

    /**
     * Normalize an image path stored in the database to a public URL.
     * Handles already-absolute URLs, /storage/ paths, public/ prefixes, and Windows absolute paths.
     */
    private function normalizeImageUrl($img)
    {
        if (!$img) return null;
        // normalize backslashes to slashes
        $img = str_replace('\\', '/', $img);
        // if already an absolute URL, return as-is
        if (preg_match('#^https?://#', $img)) return $img;
        // if already points to /storage/, return as-is via asset to ensure full URL
        if (strpos($img, '/storage/') === 0) return asset(ltrim($img, '/'));
        // if saved with public/ prefix (e.g. public/items/...), convert to storage/
        if (strpos($img, 'public/') === 0) {
            return asset('storage/' . ltrim(substr($img, 7), '/'));
        }
        // if full system path contains '/storage/', extract remainder
        $pos = strpos($img, '/storage/');
        if ($pos !== false) {
            $sub = substr($img, $pos + 9); // after '/storage/'
            return asset('storage/' . ltrim($sub, '/'));
        }
        // if path looks like storage/app/public/... strip down to storage/...
        $pos2 = strpos($img, 'storage/app/public/');
        if ($pos2 !== false) {
            $sub = substr($img, $pos2 + strlen('storage/app/public/'));
            return asset('storage/' . ltrim($sub, '/'));
        }
        // if path starts with storage/ or items/ or uploads/, assume storage
        if (preg_match('#^(storage/|items/|uploads/)#', $img)) {
            return asset('storage/' . ltrim(preg_replace('#^(storage/)#','',$img), '/'));
        }
        // fallback: assume it's a relative path under storage
        return asset('storage/' . ltrim($img, '/'));
    }

    private function hasReviewModerationColumns(): bool
    {
        if (!Schema::hasTable('reviews')) {
            return false;
        }

        $required = [
            'moderation_status',
            'moderation_priority',
            'auto_approved',
            'is_flagged',
            'is_reported',
            'report_count',
            'is_verified_buyer',
            'moderation_reason',
            'moderated_by_admin_id',
            'moderated_at',
        ];

        foreach ($required as $column) {
            if (!Schema::hasColumn('reviews', $column)) {
                return false;
            }
        }

        return true;
    }

    private function isVerifiedBuyerReview(int $customerId, int $itemId): bool
    {
        return DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.orders_id')
            ->where('orders.customer_id', $customerId)
            ->where('order_items.item_id', $itemId)
            ->where('orders.fulfillment_status', 'delivered')
            ->exists();
    }

    private function autoModerateReviewQueue(int $limit = 250): void
    {
        if (!$this->hasReviewModerationColumns()) {
            return;
        }

        $reviews = DB::table('reviews')
            ->where(function ($q) {
                $q->whereNull('moderation_status')
                    ->orWhere('moderation_status', 'pending');
            })
            ->orderBy('created_at')
            ->limit($limit)
            ->get();

        if ($reviews->isEmpty()) {
            return;
        }

        $offensiveWords = [
            'idiot', 'stupid', 'trash', 'scam', 'cheap pills', 'hate', 'fraud', 'garbage', 'nonsense',
        ];

        foreach ($reviews as $review) {
            $comment = strtolower(trim((string) ($review->comment ?? '')));
            $reasons = [];
            $status = 'approved';
            $priority = 3;
            $autoApproved = true;
            $isFlagged = false;

            $isVerifiedBuyer = $this->isVerifiedBuyerReview((int) $review->customer_id, (int) $review->item_id);
            if (!$isVerifiedBuyer) {
                $status = 'pending';
                $priority = 2;
                $autoApproved = false;
                $reasons[] = 'unverified_buyer';
            }

            if ((int) $review->rating <= 2) {
                if ($status !== 'flagged') {
                    $status = 'pending';
                    $priority = min($priority, 2);
                }
                $autoApproved = false;
                $reasons[] = 'low_rating_manual_check';
            }

            $totalByCustomer = DB::table('reviews')->where('customer_id', $review->customer_id)->count();
            if ($totalByCustomer <= 2) {
                if ($status !== 'flagged') {
                    $status = 'pending';
                    $priority = min($priority, 2);
                }
                $autoApproved = false;
                $reasons[] = 'new_reviewer';
            }

            $sameDayFrequency = DB::table('reviews')
                ->where('customer_id', $review->customer_id)
                ->where('created_at', '>=', now()->subDay())
                ->count();
            if ($sameDayFrequency >= 5) {
                $status = 'flagged';
                $priority = 1;
                $autoApproved = false;
                $isFlagged = true;
                $reasons[] = 'high_review_frequency';
            }

            $hasSpamPattern = preg_match('/https?:\/\/|www\.|buy now|free money|cheap pills|telegram|whatsapp|@\w+/i', $comment) === 1;
            if ($hasSpamPattern) {
                $status = 'flagged';
                $priority = 1;
                $autoApproved = false;
                $isFlagged = true;
                $reasons[] = 'spam_pattern';
            }

            foreach ($offensiveWords as $word) {
                if ($word !== '' && str_contains($comment, $word)) {
                    $status = 'flagged';
                    $priority = 1;
                    $autoApproved = false;
                    $isFlagged = true;
                    $reasons[] = 'offensive_content';
                    break;
                }
            }

            $sameCommentCount = $comment !== ''
                ? DB::table('reviews')
                    ->where('customer_id', $review->customer_id)
                    ->where('comment', $review->comment)
                    ->count()
                : 0;
            if ($sameCommentCount >= 2) {
                $status = 'flagged';
                $priority = 1;
                $autoApproved = false;
                $isFlagged = true;
                $reasons[] = 'duplicate_comment_pattern';
            }

            if (empty($reasons) && $status === 'approved') {
                $reasons[] = 'safe_auto_approved';
            }

            DB::table('reviews')
                ->where('reviews_id', $review->reviews_id)
                ->update([
                    'moderation_status' => $status,
                    'moderation_priority' => $priority,
                    'auto_approved' => $autoApproved,
                    'is_flagged' => $isFlagged,
                    'is_verified_buyer' => $isVerifiedBuyer,
                    'moderation_reason' => implode(', ', array_unique($reasons)),
                    'updated_at' => now(),
                ]);
        }
    }

    public function createUser()
    {
        return view('admin.users.create');
    }

    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:customers,email', 'unique:sellers,email', 'unique:delivery_staff,email', 'unique:admins,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
            'role' => ['required', 'in:customer,seller,delivery_staff,admin'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $table = match($validated['role']) {
            'customer' => 'customers',
            'seller' => 'sellers',
            'delivery_staff' => 'delivery_staff',
            'admin' => 'admins',
        };

        $idColumn = match($validated['role']) {
            'customer' => 'customer_id',
            'seller' => 'seller_id',
            'delivery_staff' => 'delivery_staff_id',
            'admin' => 'admin_id',
        };

        // Check if email already exists in the selected table
        $exists = DB::table($table)->where('email', $validated['email'])->exists();
        if ($exists) {
            return back()->withInput()->with('error', 'Email already exists for this user type.');
        }

        try {
            $id = DB::table($table)->insertGetId([
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
                'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
                'status' => $validated['status'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return redirect()->route('admin.users')->with('success', ucfirst($validated['role']) . ' user created successfully!');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Failed to create user: ' . $e->getMessage());
        }
    }

    public function showUser($role, $id)
    {
        $map = [
            'customer' => ['table' => 'customers', 'id' => 'customer_id'],
            'seller' => ['table' => 'sellers', 'id' => 'seller_id'],
            'delivery_staff' => ['table' => 'delivery_staff', 'id' => 'delivery_staff_id'],
            'admin' => ['table' => 'admins', 'id' => 'admin_id'],
        ];

        if (!isset($map[$role])) {
            abort(404, 'Invalid user role');
        }

        $table = $map[$role]['table'];
        $idCol = $map[$role]['id'];

        $user = DB::table($table)->where($idCol, $id)->first();
        if (!$user) {
            abort(404, 'User not found');
        }

        return view('admin.users.show', compact('user', 'role'));
    }

    public function editUser($role, $id)
    {
        $map = [
            'customer' => ['table' => 'customers', 'id' => 'customer_id'],
            'seller' => ['table' => 'sellers', 'id' => 'seller_id'],
            'delivery_staff' => ['table' => 'delivery_staff', 'id' => 'delivery_staff_id'],
            'admin' => ['table' => 'admins', 'id' => 'admin_id'],
        ];

        if (!isset($map[$role])) {
            abort(404, 'Invalid user role');
        }

        $table = $map[$role]['table'];
        $idCol = $map[$role]['id'];

        $user = DB::table($table)->where($idCol, $id)->first();
        if (!$user) {
            abort(404, 'User not found');
        }

        return view('admin.users.edit', compact('user', 'role'));
    }

    public function updateUser(Request $request, $role, $id)
    {
        $map = [
            'customer' => ['table' => 'customers', 'id' => 'customer_id'],
            'seller' => ['table' => 'sellers', 'id' => 'seller_id'],
            'delivery_staff' => ['table' => 'delivery_staff', 'id' => 'delivery_staff_id'],
            'admin' => ['table' => 'admins', 'id' => 'admin_id'],
        ];

        if (!isset($map[$role])) {
            return back()->with('error', 'Invalid role.');
        }

        $table = $map[$role]['table'];
        $idCol = $map[$role]['id'];

        $user = DB::table($table)->where($idCol, $id)->first();
        if (!$user) {
            return back()->with('error', 'User not found.');
        }

        // Build email validation rule - unique only in the current role's table
        $emailRule = 'unique:' . $table . ',email,' . $id . ',' . $idCol;

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', $emailRule],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:active,inactive'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $updateData = [
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'status' => $validated['status'],
            'updated_at' => now(),
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = \Illuminate\Support\Facades\Hash::make($validated['password']);
        }

        try {
            DB::table($table)->where($idCol, $id)->update($updateData);
            return redirect()->route('admin.users.show', ['role' => $role, 'id' => $id])->with('success', 'User updated successfully!');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Failed to update user: ' . $e->getMessage());
        }
    }

    public function categories(Request $request)
    {
        $categories = DB::table('categories')
            ->select('categories.*', DB::raw('(SELECT COUNT(*) FROM items WHERE items.category_id = categories.categories_id) as product_count'))
            ->orderBy('name')
            ->get();

        return view('admin.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
            'description' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:2048',
        ]);

        $slug = \Illuminate\Support\Str::slug($validated['name']);
        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('category_images', 'public');
        }

        DB::table('categories')->insert([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'image_path' => $imagePath,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Category created successfully.');
    }

    public function updateCategory(Request $request, $categoryId)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name,' . $categoryId . ',categories_id',
            'description' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:2048',
        ]);

        $category = DB::table('categories')->where('categories_id', $categoryId)->first();
        $slug = \Illuminate\Support\Str::slug($validated['name']);
        $imagePath = $category->image_path ?? null;

        if ($request->hasFile('image')) {
            if (!empty($imagePath)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image')->store('category_images', 'public');
        }

        DB::table('categories')
            ->where('categories_id', $categoryId)
            ->update([
                'name' => $validated['name'],
                'slug' => $slug,
                'description' => $validated['description'] ?? null,
                'image_path' => $imagePath,
                'updated_at' => now(),
            ]);

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroyCategory(Request $request, $categoryId)
    {
        $category = DB::table('categories')->where('categories_id', $categoryId)->first();

        if (!$category) {
            return redirect()->route('admin.categories.index')->with('error', 'Category not found.');
        }

        // Check if category has products
        $productCount = DB::table('items')->where('category_id', $categoryId)->count();

        if ($productCount > 0) {
            return redirect()->route('admin.categories.index')->with('error', 'Cannot delete category with existing products. Please reassign or delete products first.');
        }

        DB::table('categories')->where('categories_id', $categoryId)->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Category deleted successfully.');
    }
}

