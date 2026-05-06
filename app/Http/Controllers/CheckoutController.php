<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Support\DiscountHelper;

class CheckoutController extends Controller
{
    public function cart(Request $request)
    {
        return $this->shipping($request);
    }

    public function shipping(Request $request)
    {
        $customerId = (int) $request->session()->get('auth_id');
        $customer = DB::table('customers')->where('customer_id', $customerId)->first();
        $selectedDzongkhag = $request->session()->get('selected_dzongkhag');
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

        $sellerGroups = $cartItems->groupBy('seller_id')->map(function ($items) {
            $firstItem = $items->first();
            return [
                'seller_id' => $firstItem->seller_id,
                'seller_name' => $firstItem->business_name,
                'seller_address' => $firstItem->location,
                'items' => $items,
                'subtotal' => $items->sum(fn ($row) => $row->quantity * $row->final_price),
            ];
        })->values();

        $subtotal = $cartItems->sum(fn ($row) => $row->quantity * $row->final_price);
        $hasMultipleSellers = $sellerGroups->count() > 1;
        $dzongkhags = \App\Models\Dzongkhag::where('is_active', true)
            ->with('gewogs', function ($query) {
                $query->where('is_active', true)->orderBy('name');
            })
            ->orderBy('name')
            ->get();

        return view('orders.shipping', compact('customer', 'cartItems', 'subtotal', 'sellerGroups', 'hasMultipleSellers', 'dzongkhags', 'selectedDzongkhag'));
    }

    public function payment()
    {
        $shippingInfo = session('shipping_info');
        if (!$shippingInfo) {
            return redirect()->route('checkout.shipping')->with('error', 'Please complete shipping information first.');
        }

        $customerId = (int) session('auth_id');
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
        $sellerShipping = $shippingInfo['seller_shipping'] ?? [];
        $deliveryFee = 0;

        foreach ($sellerShipping as $schedule) {
            if (($schedule['delivery_method'] ?? null) === 'platform_delivery') {
                $deliveryFee += $this->getDeliveryFee($shippingInfo['dzongkhag'] ?? null);
            }
        }

        $totalAmount = $subtotal + $deliveryFee;

        $order = (object) [
            'order_number' => 'PENDING-' . uniqid(),
            'pickup_location' => $shippingInfo['full_address'] ?? 'To be confirmed',
            'delivery_method' => !empty(array_filter($sellerShipping, fn ($schedule) => ($schedule['delivery_method'] ?? null) === 'platform_delivery')) ? 'platform_pickup' : 'self_pickup',
            'total_amount' => $totalAmount,
            'orders_id' => 0,
        ];

        return view('orders.payment', compact('order', 'shippingInfo', 'subtotal', 'deliveryFee', 'totalAmount'));
    }

    private function getDeliveryFee($dzongkhag)
    {
        $delivery = config('delivery.dzongkhags');
        return $delivery[$dzongkhag]['delivery_fee'] ?? 100;
    }

    public function review()
    {
        return view('orders.review');
    }

    public function confirmation()
    {
        return view('orders.confirmation');
    }
}