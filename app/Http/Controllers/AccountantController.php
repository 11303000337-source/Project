<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AccountantController extends Controller
{
    public function dashboard()
    {
        $payments = DB::table('payments')
            ->join('orders', 'payments.order_id', '=', 'orders.orders_id')
            ->join('customers', 'payments.customer_id', '=', 'customers.customer_id')
            ->where('payments.status', 'submitted')
            ->select('payments.*', 'orders.order_number', 'orders.total_amount', DB::raw("CONCAT(customers.first_name, ' ', customers.last_name) as customer_name"))
            ->orderByDesc('payments.payments_id')
            ->get();

        $payouts = DB::table('seller_payouts')
            ->join('sellers', 'seller_payouts.seller_id', '=', 'sellers.seller_id')
            ->join('order_items', 'seller_payouts.order_item_id', '=', 'order_items.order_items_id')
            ->join('orders', 'order_items.order_id', '=', 'orders.orders_id')
            ->where('seller_payouts.status', 'pending')
            ->select('seller_payouts.*', 'orders.order_number', DB::raw("CONCAT(sellers.first_name, ' ', sellers.last_name) as seller_name"))
            ->orderByDesc('seller_payouts.seller_payouts_id')
            ->get();

        return view('accountant.dashboard', compact('payments', 'payouts'));
    }

    public function verifyPayment(Request $request, int $paymentId)
    {
        $accountantId = (int) $request->session()->get('auth_id');

        $payment = DB::table('payments')->where('payments_id', $paymentId)->first();
        abort_if(!$payment, 404);

        DB::transaction(function () use ($payment, $accountantId) {
            DB::table('payments')->where('payments_id', $payment->payments_id)->update([
                'status' => 'verified',
                'verified_by_accountant_id' => $accountantId,
                'updated_at' => now(),
            ]);

            $order = DB::table('orders')->where('orders_id', $payment->order_id)->first();

            DB::table('orders')->where('orders_id', $payment->order_id)->update([
                'payment_status' => 'paid',
                'fulfillment_status' => 'processing',
                'updated_at' => now(),
            ]);

            $exists = DB::table('deliveries')->where('order_id', $payment->order_id)->exists();
            if (!$exists && $order) {
                $customer = DB::table('customers')->where('customer_id', $order->customer_id)->first();
                DB::table('deliveries')->insert([
                    'order_id' => $order->orders_id,
                    'pickup_location' => $order->pickup_location,
                    'delivery_location' => $customer->address ?? null,
                    'status' => 'Picked Up',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('delivery_trackings')->insert([
                'order_id' => $payment->order_id,
                'status' => 'Payment Received',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return back()->with('success', 'Payment verified and order updated.');
    }

    public function releasePayout(Request $request, int $payoutId)
    {
        $accountantId = (int) $request->session()->get('auth_id');
        $payout = DB::table('seller_payouts')->where('seller_payouts_id', $payoutId)->first();
        abort_if(!$payout, 404);

        DB::transaction(function () use ($payout, $accountantId) {
            DB::table('seller_payouts')->where('seller_payouts_id', $payout->seller_payouts_id)->update([
                'status' => 'released',
                'released_by_accountant_id' => $accountantId,
                'released_at' => now(),
                'updated_at' => now(),
            ]);

            $orderItem = DB::table('order_items')->where('order_items_id', $payout->order_item_id)->first();
            if ($orderItem) {
                DB::table('commissions')
                    ->where('order_id', $orderItem->order_id)
                    ->where('seller_id', $payout->seller_id)
                    ->update([
                        'status' => 'released',
                        'released_by_accountant_id' => $accountantId,
                        'released_at' => now(),
                        'updated_at' => now(),
                    ]);

                $pendingCount = DB::table('seller_payouts')
                    ->join('order_items', 'seller_payouts.order_item_id', '=', 'order_items.order_items_id')
                    ->where('order_items.order_id', $orderItem->order_id)
                    ->where('seller_payouts.status', 'pending')
                    ->count();

                if ($pendingCount === 0) {
                    DB::table('orders')->where('orders_id', $orderItem->order_id)->update([
                        'updated_at' => now(),
                    ]);
                }
            }
        });

        return back()->with('success', 'Seller payout released.');
    }
}
