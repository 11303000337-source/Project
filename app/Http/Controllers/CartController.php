<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Support\DiscountHelper;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $customerId = (int) $request->session()->get('auth_id');
        $activeDiscount = DiscountHelper::getActiveDiscount();
        $dzongkhags = \App\Models\Dzongkhag::where('is_active', true)
            ->with('gewogs', function ($query) {
                $query->where('is_active', true)->orderBy('name');
            })
            ->orderBy('name')
            ->get();
        $selectedDzongkhag = $request->session()->get('selected_dzongkhag');

        $items = DB::table('cart_items')
            ->join('items', 'cart_items.item_id', '=', 'items.items_id')
            ->join('categories', 'items.category_id', '=', 'categories.categories_id')
            ->where('cart_items.customer_id', $customerId)
            ->select('cart_items.cart_items_id', 'cart_items.quantity as cart_qty', 'items.*', 'categories.name as category_name')
            ->get()
            ->map(function ($item) use ($activeDiscount) {
                return DiscountHelper::decorateItem($item, $activeDiscount);
            });

        $subtotal = $items->sum(fn ($item) => $item->cart_qty * $item->final_price);
        $cartCount = $items->count();

        return view('cart.index', compact('items', 'subtotal', 'cartCount', 'dzongkhags', 'selectedDzongkhag'));
    }

    public function guestIndex(Request $request)
    {
        $activeDiscount = DiscountHelper::getActiveDiscount();
        $dzongkhags = \App\Models\Dzongkhag::where('is_active', true)
            ->with('gewogs', function ($query) {
                $query->where('is_active', true)->orderBy('name');
            })
            ->orderBy('name')
            ->get();
        $selectedDzongkhag = $request->session()->get('selected_dzongkhag');
        // If a guest cart exists in session, load those items and quantities
        $guestCart = $request->session()->get('guest_cart', []);
        if (!empty($guestCart) && is_array($guestCart)) {
            $itemIds = array_map('intval', array_keys($guestCart));
            $items = DB::table('items')
                ->join('categories', 'items.category_id', '=', 'categories.categories_id')
                ->whereIn('items.items_id', $itemIds)
                ->where('items.status', 'approved')
                ->select('items.*', 'categories.name as category_name')
                ->get()
                ->map(function ($item) use ($activeDiscount, $guestCart) {
                    $item->cart_qty = isset($guestCart[$item->items_id]) ? (int) $guestCart[$item->items_id] : 1;
                    return DiscountHelper::decorateItem($item, $activeDiscount);
                });

            $subtotal = $items->sum(fn ($item) => $item->cart_qty * $item->final_price);
            return view('cart.index', compact('items', 'subtotal', 'dzongkhags', 'selectedDzongkhag'));
        }

        $items = collect();
        $subtotal = 0;

        return view('cart.index', compact('items', 'subtotal', 'dzongkhags', 'selectedDzongkhag'));
    }

    public function storeDeliveryLocation(Request $request)
    {
        $validated = $request->validate([
            'dzongkhag' => ['nullable', 'string', 'max:100'],
        ]);

        $request->session()->put('selected_dzongkhag', $validated['dzongkhag'] ?? null);

        return response()->json([
            'ok' => true,
            'dzongkhag' => $validated['dzongkhag'] ?? null,
        ]);
    }

    public function store(Request $request, int $itemId)
    {
        $request->validate(['quantity' => ['nullable', 'integer', 'min:1']]);

        $customerId = (int) $request->session()->get('auth_id');
        $quantity = (int) ($request->quantity ?? 1);

        $item = DB::table('items')->where('items_id', $itemId)->first();
        if (!$item || $item->status !== 'approved') {
            return back()->with('error', 'Item is unavailable.');
        }

        $existing = DB::table('cart_items')
            ->where('customer_id', $customerId)
            ->where('item_id', $itemId)
            ->first();

        $newQty = $existing ? $existing->quantity + $quantity : $quantity;
        if ($newQty > $item->quantity) {
            return back()->with('error', 'Requested quantity exceeds available stock.');
        }

        if ($existing) {
            DB::table('cart_items')
                ->where('cart_items_id', $existing->cart_items_id)
                ->update(['quantity' => $newQty, 'updated_at' => now()]);
        } else {
            DB::table('cart_items')->insert([
                'customer_id' => $customerId,
                'item_id' => $itemId,
                'quantity' => $quantity,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Item added to cart.');
    }

    /**
     * Store an item in a session-backed cart for guest users.
     *
     * This does not persist to the DB and redirects guests to the public cart view.
     */
    public function storeGuest(Request $request, int $itemId)
    {
        $request->validate(['quantity' => ['nullable', 'integer', 'min:1']]);
        $quantity = (int) ($request->quantity ?? 1);

        $item = DB::table('items')->where('items_id', $itemId)->first();
        if (!$item || $item->status !== 'approved') {
            return back()->with('error', 'Item is unavailable.');
        }

        // Session-backed guest cart structure: ['itemId' => quantity, ...]
        $guestCart = $request->session()->get('guest_cart', []);
        $existingQty = isset($guestCart[$itemId]) ? (int) $guestCart[$itemId] : 0;
        $newQty = $existingQty + $quantity;

        $available = (int) $item->quantity;
        if ($available <= 0) {
            return back()->with('error', 'Item is out of stock.');
        }

        if ($newQty > $available) {
            // Cap to available stock instead of erroring out
            $guestCart[$itemId] = $available;
            $request->session()->put('guest_cart', $guestCart);
            return redirect()->route('cart.guest')->with('success', 'Item added to cart. Quantity adjusted to available stock.');
        }

        $guestCart[$itemId] = $newQty;
        $request->session()->put('guest_cart', $guestCart);

        return redirect()->route('cart.guest')->with('success', 'Item added to cart.');
    }

    public function update(Request $request, int $cartItemId)
    {
        $request->validate(['quantity' => ['required', 'integer', 'min:1']]);
        $customerId = (int) $request->session()->get('auth_id');

        $cart = DB::table('cart_items')->where('cart_items_id', $cartItemId)->where('customer_id', $customerId)->first();
        if (!$cart) {
            return back()->with('error', 'Cart item not found.');
        }

        $item = DB::table('items')->where('items_id', $cart->item_id)->first();
        if (!$item || (int) $request->quantity > (int) $item->quantity) {
            return back()->with('error', 'Insufficient stock for that quantity.');
        }

        DB::table('cart_items')->where('cart_items_id', $cartItemId)->update([
            'quantity' => (int) $request->quantity,
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Cart updated.');
    }

    public function destroy(Request $request, int $cartItemId)
    {
        $customerId = (int) $request->session()->get('auth_id');
        DB::table('cart_items')->where('cart_items_id', $cartItemId)->where('customer_id', $customerId)->delete();
        return back()->with('success', 'Item removed from cart.');
    }

    public function destroyGuest(Request $request, int $itemId)
    {
        $guestCart = $request->session()->get('guest_cart', []);
        if (isset($guestCart[$itemId])) {
            unset($guestCart[$itemId]);
            $request->session()->put('guest_cart', $guestCart);
        }

        return redirect()->route('cart.guest')->with('success', 'Item removed from cart.');
    }

    public function getCartStatus(Request $request)
    {
        $customerId = (int) $request->session()->get('auth_id');
        $activeDiscount = DiscountHelper::getActiveDiscount();

        $items = DB::table('cart_items')
            ->join('items', 'cart_items.item_id', '=', 'items.items_id')
            ->where('cart_items.customer_id', $customerId)
            ->select('cart_items.cart_items_id', 'cart_items.quantity as cart_qty', 'items.price')
            ->get()
            ->map(function ($item) use ($activeDiscount) {
                return DiscountHelper::decorateItem($item, $activeDiscount);
            });

        $cartCount = $items->sum(fn ($item) => (int) $item->cart_qty);
        $cartTotal = $items->sum(fn ($item) => $item->cart_qty * $item->final_price);

        return response()->json([
            'cartCount' => $cartCount,
            'cartTotal' => number_format($cartTotal, 2),
        ]);
    }
}
