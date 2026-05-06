<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Support\DiscountHelper;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $activeDiscount = DiscountHelper::getActiveDiscount();

        $query = DB::table('items')
            ->join('categories', 'items.category_id', '=', 'categories.categories_id')
            ->join('sellers', 'items.seller_id', '=', 'sellers.seller_id')
            ->where('items.status', 'approved')
            ->whereIn('items.stock_state', ['in_stock'])
            ->select(
                'items.*',
                'categories.name as category_name',
                DB::raw("CONCAT(sellers.first_name, ' ', sellers.last_name) as seller_name"),
                DB::raw("(SELECT image_url FROM item_images WHERE item_id = items.items_id ORDER BY item_images_id ASC LIMIT 1) as fallback_image")
            );

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($builder) use ($search) {
                $builder->where('items.name', 'like', "%{$search}%")
                    ->orWhere('items.description', 'like', "%{$search}%")
                    ->orWhere('items.location', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('items.category_id', (int) $request->category_id);
        }

        $items = $query->orderByDesc('items.items_id')->paginate(8)->withQueryString();
        $items->setCollection(
            $items->getCollection()->map(function ($item) use ($activeDiscount) {
                return DiscountHelper::decorateItem($item, $activeDiscount);
            })
        );

        $latestProducts = DB::table('items')
            ->join('categories', 'items.category_id', '=', 'categories.categories_id')
            ->join('sellers', 'items.seller_id', '=', 'sellers.seller_id')
            ->where('items.status', 'approved')
            ->whereIn('items.stock_state', ['in_stock', 'sold'])
            ->select(
                'items.*',
                'categories.name as category_name',
                DB::raw("CONCAT(sellers.first_name, ' ', sellers.last_name) as seller_name"),
                DB::raw("(SELECT image_url FROM item_images WHERE item_id = items.items_id ORDER BY item_images_id ASC LIMIT 1) as fallback_image")
            )
            ->orderByDesc('items.items_id')
            ->limit(3)
            ->get()
            ->map(function ($item) use ($activeDiscount) {
                return DiscountHelper::decorateItem($item, $activeDiscount);
            });

        // featured items (if column exists)
        $featured = collect();
        if (Schema::hasColumn('items', 'is_featured')) {
            $featured = DB::table('items')
                ->join('categories', 'items.category_id', '=', 'categories.categories_id')
                ->join('sellers', 'items.seller_id', '=', 'sellers.seller_id')
                ->where('items.status', 'approved')
                ->where('items.is_featured', 1)
                ->whereIn('items.stock_state', ['in_stock'])
                ->select(
                    'items.*',
                    'categories.name as category_name',
                    DB::raw("CONCAT(sellers.first_name, ' ', sellers.last_name) as seller_name"),
                    DB::raw("(SELECT image_url FROM item_images WHERE item_id = items.items_id ORDER BY item_images_id ASC LIMIT 1) as fallback_image")
                )
                ->orderByDesc('items.items_id')
                ->limit(6)
                ->get()
                ->map(function ($item) use ($activeDiscount) {
                    return DiscountHelper::decorateItem($item, $activeDiscount);
                });
        }

        $categories = DB::table('categories')->orderBy('name')->get();
        $activeCategoryId = $request->filled('category_id') ? (int) $request->category_id : null;

        return view('home.index', compact('items', 'latestProducts', 'categories', 'activeCategoryId', 'activeDiscount', 'featured'));
    }

    public function shopNow(Request $request)
    {
        $activeDiscount = DiscountHelper::getActiveDiscount();

        $items = DB::table('items')
            ->join('categories', 'items.category_id', '=', 'categories.categories_id')
            ->join('sellers', 'items.seller_id', '=', 'sellers.seller_id')
            ->where('items.status', 'approved')
            ->whereIn('items.stock_state', ['in_stock'])
            ->select(
                'items.*',
                'categories.name as category_name',
                DB::raw("CONCAT(sellers.first_name, ' ', sellers.last_name) as seller_name"),
                DB::raw("(SELECT image_url FROM item_images WHERE item_id = items.items_id ORDER BY item_images_id ASC LIMIT 1) as fallback_image")
            )
            ->orderByDesc('items.items_id')
            ->get()
            ->map(function ($item) use ($activeDiscount) {
                return DiscountHelper::decorateItem($item, $activeDiscount);
            });

        if ($activeDiscount) {
            $items = $items->filter(function ($item) {
                return !empty($item->has_discount);
            });
        }

        return view('shop-now', compact('items', 'activeDiscount'));
    }

    public function exploreCollection(Request $request)
    {
        $activeDiscount = DiscountHelper::getActiveDiscount();

        $categories = DB::table('categories')->orderBy('name')->limit(6)->get();

        $items = DB::table('items')
            ->join('categories', 'items.category_id', '=', 'categories.categories_id')
            ->join('sellers', 'items.seller_id', '=', 'sellers.seller_id')
            ->where('items.status', 'approved')
            ->whereIn('items.stock_state', ['in_stock'])
            ->select(
                'items.*',
                'categories.name as category_name',
                DB::raw("CONCAT(sellers.first_name, ' ', sellers.last_name) as seller_name")
            )
            ->orderByDesc('items.items_id')
            ->limit(6)
            ->get()
            ->map(function ($item) use ($activeDiscount) {
                return DiscountHelper::decorateItem($item, $activeDiscount);
            });

        return view('explore-collection', compact('categories', 'items', 'activeDiscount'));
    }

    public function show(int $id)
    {
        $activeDiscount = DiscountHelper::getActiveDiscount();

        $item = DB::table('items')
            ->join('categories', 'items.category_id', '=', 'categories.categories_id')
            ->join('sellers', 'items.seller_id', '=', 'sellers.seller_id')
            ->where('items.items_id', $id)
            ->select(
                'items.*',
                'categories.name as category_name',
                DB::raw("CONCAT(sellers.first_name, ' ', sellers.last_name) as seller_name"),
                'sellers.phone as seller_phone'
            )
            ->first();

        abort_if(!$item, 404);
        $item = DiscountHelper::decorateItem($item, $activeDiscount);

        $images = DB::table('item_images')->where('item_id', $id)->get();
        $reviews = DB::table('reviews')
            ->join('customers', 'reviews.customer_id', '=', 'customers.customer_id')
            ->where('reviews.item_id', $id)
            ->select('reviews.*', 'customers.first_name', 'customers.last_name')
            ->orderByDesc('reviews.reviews_id')
            ->get();

        if (Schema::hasColumn('reviews', 'moderation_status')) {
            $reviews = DB::table('reviews')
                ->join('customers', 'reviews.customer_id', '=', 'customers.customer_id')
                ->where('reviews.item_id', $id)
                ->where('reviews.moderation_status', 'approved')
                ->select('reviews.*', 'customers.first_name', 'customers.last_name')
                ->orderByDesc('reviews.reviews_id')
                ->get();
        }

        return view('home.show', compact('item', 'images', 'reviews'));
    }

    public function category(Request $request, string $slug)
    {
        $activeDiscount = DiscountHelper::getActiveDiscount();

        $category = DB::table('categories')->where('slug', $slug)->first();
        abort_if(!$category, 404);

        $query = DB::table('items')
            ->join('categories', 'items.category_id', '=', 'categories.categories_id')
            ->join('sellers', 'items.seller_id', '=', 'sellers.seller_id')
            ->where('items.status', 'approved')
            ->whereIn('items.stock_state', ['in_stock'])
            ->where('items.category_id', $category->categories_id)
            ->select(
                'items.*',
                'categories.name as category_name',
                DB::raw("CONCAT(sellers.first_name, ' ', sellers.last_name) as seller_name")
            );

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($builder) use ($search) {
                $builder->where('items.name', 'like', "%{$search}%")
                    ->orWhere('items.description', 'like', "%{$search}%")
                    ->orWhere('items.location', 'like', "%{$search}%");
            });
        }

        if ($request->filled('size')) {
            $sizeFilter = $request->input('size');
            if (is_array($sizeFilter)) {
                $sizeFilter = array_filter($sizeFilter);
                if (!empty($sizeFilter)) {
                    $query->whereIn('items.size', $sizeFilter);
                }
            } else {
                $query->where('items.size', $sizeFilter);
            }
        }

        if ($request->filled('color')) {
            $colorFilter = $request->input('color');
            if (is_array($colorFilter)) {
                $colorFilter = array_filter($colorFilter);
                if (!empty($colorFilter)) {
                    $query->whereIn(DB::raw('LOWER(items.color)'), array_map('strtolower', $colorFilter));
                }
            } else {
                $colorString = trim($colorFilter);
                if ($colorString !== '') {
                    $query->whereRaw('LOWER(items.color) = ?', [strtolower($colorString)]);
                }
            }
        }

        if ($request->filled('condition')) {
            $conditionFilter = $request->input('condition');
            if (is_array($conditionFilter)) {
                $conditionFilter = array_filter($conditionFilter);
                if (!empty($conditionFilter)) {
                    $query->whereIn(DB::raw('LOWER(items.condition)'), array_map('strtolower', $conditionFilter));
                }
            } else {
                $conditionString = trim($conditionFilter);
                if ($conditionString !== '') {
                    $query->whereRaw('LOWER(items.condition) = ?', [strtolower($conditionString)]);
                }
            }
        }

        $items = $query->orderByDesc('items.items_id')->paginate(8)->withQueryString();
        $items->setCollection(
            $items->getCollection()->map(function ($item) use ($activeDiscount) {
                return DiscountHelper::decorateItem($item, $activeDiscount);
            })
        );

        $categories = DB::table('categories')->orderBy('name')->get();
        $sizes = DB::table('items')->whereNotNull('size')->distinct()->orderBy('size')->pluck('size');
        $conditions = DB::table('items')->whereNotNull('condition')->distinct()->orderBy('condition')->pluck('condition');
        $colors = DB::table('items')->whereNotNull('color')->distinct()->orderBy('color')->pluck('color');
        $activeCategoryId = $category->categories_id;

        return view('categories.show', compact('category', 'items', 'categories', 'sizes', 'conditions', 'colors', 'activeCategoryId', 'activeDiscount'));
    }

    public function wishlist(Request $request)
    {
        $activeDiscount = DiscountHelper::getActiveDiscount();
        return view('wishlist', compact('activeDiscount'));
    }

    public function wishlistItems(Request $request)
    {
        $activeDiscount = DiscountHelper::getActiveDiscount();
        $ids = $request->query('ids', []);

        if (is_string($ids)) {
            $ids = array_filter(explode(',', $ids));
        }

        if (!is_array($ids)) {
            $ids = [];
        }

        $itemIds = array_values(array_filter(array_map('intval', $ids)));
        if (empty($itemIds)) {
            return response()->json(['items' => []]);
        }

        $items = DB::table('items')
            ->join('categories', 'items.category_id', '=', 'categories.categories_id')
            ->join('sellers', 'items.seller_id', '=', 'sellers.seller_id')
            ->whereIn('items.items_id', $itemIds)
            ->where('items.status', 'approved')
            ->select(
                'items.*',
                'categories.name as category_name',
                DB::raw("CONCAT(sellers.first_name, ' ', sellers.last_name) as seller_name")
            )
            ->get()
            ->map(function ($item) use ($activeDiscount) {
                return DiscountHelper::decorateItem($item, $activeDiscount);
            })
            ->keyBy('items_id');

        $orderedItems = [];
        foreach ($itemIds as $id) {
            if (isset($items[$id])) {
                $orderedItems[] = $items[$id];
            }
        }

        return response()->json(['items' => $orderedItems]);
    }
}
