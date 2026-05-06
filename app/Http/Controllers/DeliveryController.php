<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DeliveryController extends Controller
{
    public function dashboard(Request $request)
    {
        $staffId = (int) $request->session()->get('auth_id');

        $deliveries = DB::table('deliveries')
            ->join('orders', 'deliveries.order_id', '=', 'orders.orders_id')
            ->join('customers', 'orders.customer_id', '=', 'customers.customer_id')
            ->where(function ($query) use ($staffId) {
                $query->where('deliveries.delivery_staff_id', $staffId)
                    ->orWhereNull('deliveries.delivery_staff_id');
            })
            ->select('deliveries.*', 'orders.order_number', 'orders.delivery_method', 'orders.dzongkhag', DB::raw("CONCAT(customers.first_name, ' ', customers.last_name) as customer_name"))
            ->orderByDesc('deliveries.deliveries_id')
            ->get();

        return view('delivery.dashboard', compact('deliveries'));
    }

    public function orders(Request $request)
    {
        $staffId = (int) $request->session()->get('auth_id');

        $orders = DB::table('orders')
            ->leftJoin('deliveries', 'orders.orders_id', '=', 'deliveries.order_id')
            ->join('customers', 'orders.customer_id', '=', 'customers.customer_id')
            ->whereIn('orders.fulfillment_status', ['processing', 'shipped'])
            ->select(
                'orders.*',
                'orders.dzongkhag',
                'deliveries.delivery_staff_id',
                'deliveries.status as delivery_status',
                DB::raw("CONCAT(customers.first_name, ' ', customers.last_name) as customer_name")
            )
            ->orderByDesc('orders.orders_id')
            ->get();

        $assignedOrders = $orders->where('delivery_staff_id', $staffId);
        $unassignedOrders = $orders->whereNull('delivery_staff_id');

        return view('delivery.orders', compact('assignedOrders', 'unassignedOrders'));
    }

    public function assignOrder(Request $request, int $orderId)
    {
        $staffId = (int) $request->session()->get('auth_id');

        DB::transaction(function () use ($orderId, $staffId) {
            // Create delivery record if it doesn't exist
            $delivery = DB::table('deliveries')->where('order_id', $orderId)->first();

            if (!$delivery) {
                DB::table('deliveries')->insert([
                    'order_id' => $orderId,
                    'delivery_staff_id' => $staffId,
                    'status' => 'Assigned',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                DB::table('deliveries')
                    ->where('order_id', $orderId)
                    ->update([
                        'delivery_staff_id' => $staffId,
                        'status' => 'Assigned',
                        'updated_at' => now(),
                    ]);
            }

            // Add tracking record
            DB::table('delivery_trackings')->insert([
                'order_id' => $orderId,
                'updated_by_delivery_staff_id' => $staffId,
                'status' => 'Assigned',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return back()->with('success', 'Order assigned successfully.');
    }

    public function deliveries(Request $request)
    {
        $staffId = (int) $request->session()->get('auth_id');

        $deliveries = DB::table('deliveries')
            ->join('orders', 'deliveries.order_id', '=', 'orders.orders_id')
            ->join('customers', 'orders.customer_id', '=', 'customers.customer_id')
            ->where('deliveries.delivery_staff_id', $staffId)
            ->select('deliveries.*', 'orders.order_number', 'orders.delivery_method', 'orders.dzongkhag', DB::raw("CONCAT(customers.first_name, ' ', customers.last_name) as customer_name"))
            ->orderByDesc('deliveries.deliveries_id')
            ->get();

        return view('delivery.deliveries', compact('deliveries'));
    }

    public function activeDeliveries(Request $request)
    {
        $staffId = (int) $request->session()->get('auth_id');

        $deliveries = DB::table('deliveries')
            ->join('orders', 'deliveries.order_id', '=', 'orders.orders_id')
            ->join('customers', 'orders.customer_id', '=', 'customers.customer_id')
            ->where('deliveries.delivery_staff_id', $staffId)
            ->whereIn('deliveries.status', ['Assigned', 'Picked Up', 'In Transit', 'Out for Delivery'])
            ->select('deliveries.*', 'orders.order_number', 'orders.delivery_method', 'orders.dzongkhag', DB::raw("CONCAT(customers.first_name, ' ', customers.last_name) as customer_name"))
            ->orderByDesc('deliveries.deliveries_id')
            ->get();

        return view('delivery.active_deliveries', compact('deliveries'));
    }

    public function completedDeliveries(Request $request)
    {
        $staffId = (int) $request->session()->get('auth_id');

        $deliveries = DB::table('deliveries')
            ->join('orders', 'deliveries.order_id', '=', 'orders.orders_id')
            ->join('customers', 'orders.customer_id', '=', 'customers.customer_id')
            ->where('deliveries.delivery_staff_id', $staffId)
            ->where('deliveries.status', 'Delivered')
            ->select('deliveries.*', 'orders.order_number', 'orders.delivery_method', 'orders.dzongkhag', DB::raw("CONCAT(customers.first_name, ' ', customers.last_name) as customer_name"))
            ->orderByDesc('deliveries.deliveries_id')
            ->get();

        return view('delivery.completed_deliveries', compact('deliveries'));
    }

    public function failedDeliveries(Request $request)
    {
        $staffId = (int) $request->session()->get('auth_id');

        $deliveries = DB::table('deliveries')
            ->join('orders', 'deliveries.order_id', '=', 'orders.orders_id')
            ->join('customers', 'orders.customer_id', '=', 'customers.customer_id')
            ->where('deliveries.delivery_staff_id', $staffId)
            ->where('deliveries.status', 'Returned')
            ->select('deliveries.*', 'orders.order_number', 'orders.delivery_method', 'orders.dzongkhag', DB::raw("CONCAT(customers.first_name, ' ', customers.last_name) as customer_name"))
            ->orderByDesc('deliveries.deliveries_id')
            ->get();

        return view('delivery.failed_deliveries', compact('deliveries'));
    }

    public function routes(Request $request)
    {
        $staffId = (int) $request->session()->get('auth_id');

        $routes = DB::table('deliveries')
            ->join('orders', 'deliveries.order_id', '=', 'orders.orders_id')
            ->join('customers', 'orders.customer_id', '=', 'customers.customer_id')
            ->where('deliveries.delivery_staff_id', $staffId)
            ->whereIn('deliveries.status', ['Assigned', 'Picked Up', 'In Transit', 'Out for Delivery'])
            ->select('deliveries.*', 'orders.order_number', 'orders.delivery_method', 'orders.dzongkhag', 'orders.full_address', DB::raw("CONCAT(customers.first_name, ' ', customers.last_name) as customer_name"))
            ->orderBy('deliveries.created_at')
            ->get();

        return view('delivery.routes', compact('routes'));
    }

    public function optimizeRoutes(Request $request)
    {
        $staffId = (int) $request->session()->get('auth_id');

        $deliveries = DB::table('deliveries')
            ->join('orders', 'deliveries.order_id', '=', 'orders.orders_id')
            ->where('deliveries.delivery_staff_id', $staffId)
            ->whereIn('deliveries.status', ['Assigned', 'Picked Up', 'In Transit', 'Out for Delivery'])
            ->select('deliveries.*', 'orders.dzongkhag', 'orders.full_address')
            ->get();

        // Group by dzongkhag for optimization
        $optimizedRoutes = $deliveries->groupBy('dzongkhag');

        return view('delivery.optimize_routes', compact('optimizedRoutes'));
    }

    public function dailyRoutePlan(Request $request)
    {
        $staffId = (int) $request->session()->get('auth_id');
        $date = $request->get('date', today()->format('Y-m-d'));

        $routePlan = DB::table('deliveries')
            ->join('orders', 'deliveries.order_id', '=', 'orders.orders_id')
            ->join('customers', 'orders.customer_id', '=', 'customers.customer_id')
            ->where('deliveries.delivery_staff_id', $staffId)
            ->whereDate('deliveries.created_at', $date)
            ->select('deliveries.*', 'orders.order_number', 'orders.delivery_method', 'orders.dzongkhag', 'orders.full_address', DB::raw("CONCAT(customers.first_name, ' ', customers.last_name) as customer_name"))
            ->orderBy('deliveries.created_at')
            ->get();

        return view('delivery.daily_route_plan', compact('routePlan', 'date'));
    }

    public function tracking(Request $request)
    {
        $staffId = (int) $request->session()->get('auth_id');

        $activeDeliveries = DB::table('deliveries')
            ->join('orders', 'deliveries.order_id', '=', 'orders.orders_id')
            ->join('customers', 'orders.customer_id', '=', 'customers.customer_id')
            ->where('deliveries.delivery_staff_id', $staffId)
            ->whereIn('deliveries.status', ['Picked Up', 'In Transit', 'Out for Delivery'])
            ->select('deliveries.*', 'orders.order_number', 'orders.full_address', DB::raw("CONCAT(customers.first_name, ' ', customers.last_name) as customer_name"))
            ->get();

        return view('delivery.tracking', compact('activeDeliveries'));
    }

    public function staff(Request $request)
    {
        $staff = DB::table('delivery_staff')
            ->leftJoin('deliveries', 'delivery_staff.delivery_staff_id', '=', 'deliveries.delivery_staff_id')
            ->select(
                'delivery_staff.delivery_staff_id',
                'delivery_staff.first_name',
                'delivery_staff.last_name',
                'delivery_staff.gender',
                'delivery_staff.DoB',
                'delivery_staff.cid',
                'delivery_staff.email',
                'delivery_staff.phone',
                'delivery_staff.password',
                'delivery_staff.status',
                'delivery_staff.is_online',
                'delivery_staff.created_at',
                'delivery_staff.updated_at',
                DB::raw('COUNT(deliveries.deliveries_id) as total_deliveries'),
                DB::raw('COUNT(CASE WHEN deliveries.status = "Delivered" THEN 1 END) as completed_deliveries'),
                DB::raw('AVG(CASE WHEN deliveries.status = "Delivered" THEN TIMESTAMPDIFF(MINUTE, deliveries.created_at, deliveries.updated_at) END) as avg_delivery_time')
            )
            ->groupBy(
                'delivery_staff.delivery_staff_id',
                'delivery_staff.first_name',
                'delivery_staff.last_name',
                'delivery_staff.gender',
                'delivery_staff.DoB',
                'delivery_staff.cid',
                'delivery_staff.email',
                'delivery_staff.phone',
                'delivery_staff.password',
                'delivery_staff.status',
                'delivery_staff.is_online',
                'delivery_staff.created_at',
                'delivery_staff.updated_at'
            )
            ->get();

        return view('delivery.staff', compact('staff'));
    }

    public function staffDetail(Request $request, int $staffId)
    {
        $staffMember = DB::table('delivery_staff')->where('delivery_staff_id', $staffId)->first();

        $performance = DB::table('deliveries')
            ->where('delivery_staff_id', $staffId)
            ->selectRaw('
                COUNT(*) as total_deliveries,
                COUNT(CASE WHEN status = "Delivered" THEN 1 END) as completed,
                COUNT(CASE WHEN status = "Returned" THEN 1 END) as failed,
                ROUND(AVG(CASE WHEN status = "Delivered" THEN TIMESTAMPDIFF(MINUTE, created_at, updated_at) END), 0) as avg_time
            ')
            ->first();

        $recentDeliveries = DB::table('deliveries')
            ->join('orders', 'deliveries.order_id', '=', 'orders.orders_id')
            ->where('deliveries.delivery_staff_id', $staffId)
            ->orderByDesc('deliveries.updated_at')
            ->limit(10)
            ->get();

        return view('delivery.staff_detail', compact('staffMember', 'performance', 'recentDeliveries'));
    }

    public function updateStaffAvailability(Request $request, int $staffId)
    {
        $validated = $request->validate([
            'is_online' => 'required|boolean',
        ]);

        DB::table('delivery_staff')
            ->where('delivery_staff_id', $staffId)
            ->update([
                'is_online' => $validated['is_online'],
                'last_seen' => now(),
                'updated_at' => now(),
            ]);

        return back()->with('success', 'Availability updated successfully.');
    }

    public function dzongkhags(Request $request)
    {
        $dzongkhags = DB::table('dzongkhags')->get();

        return view('delivery.dzongkhags', compact('dzongkhags'));
    }

    public function storeDzongkhag(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'coverage_areas' => 'nullable|string',
        ]);

        DB::table('dzongkhags')->insert([
            'name' => $validated['name'],
            'coverage_areas' => $validated['coverage_areas'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Dzongkhag added successfully.');
    }

    public function updateDzongkhag(Request $request, int $dzongkhagId)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'coverage_areas' => 'nullable|string',
        ]);

        DB::table('dzongkhags')
            ->where('id', $dzongkhagId)
            ->update([
                'name' => $validated['name'],
                'coverage_areas' => $validated['coverage_areas'],
                'updated_at' => now(),
            ]);
        return back()->with('success', 'Dzongkhag updated successfully.');
    }

    public function destroyDzongkhag(Request $request, int $dzongkhagId)
    {
        DB::table('dzongkhags')->where('id', $dzongkhagId)->delete();

        return back()->with('success', 'Dzongkhag deleted successfully.');
    }

    public function reports(Request $request)
    {
        $period = $request->get('period', 'daily');
        $date = $request->get('date', today()->format('Y-m-d'));

        $reports = [];

        if ($period === 'daily') {
            $reports = DB::table('deliveries')
                ->join('orders', 'deliveries.order_id', '=', 'orders.orders_id')
                ->selectRaw('
                    DATE(deliveries.created_at) as date,
                    COUNT(*) as total_deliveries,
                    COUNT(CASE WHEN deliveries.status = "Delivered" THEN 1 END) as completed,
                    COUNT(CASE WHEN deliveries.status = "Returned" THEN 1 END) as failed,
                    orders.dzongkhag
                ')
                ->whereDate('deliveries.created_at', $date)
                ->groupBy('date', 'orders.dzongkhag')
                ->get();
        }

        return view('delivery.reports', compact('reports', 'period', 'date'));
    }

    public function dzongkhagReports(Request $request)
    {
        $dzongkhag = $request->get('dzongkhag');
        $startDate = $request->get('start_date', today()->subDays(30)->format('Y-m-d'));
        $endDate = $request->get('end_date', today()->format('Y-m-d'));

        $reports = DB::table('deliveries')
            ->join('orders', 'deliveries.order_id', '=', 'orders.orders_id')
            ->selectRaw('
                orders.dzongkhag,
                COUNT(*) as total_deliveries,
                COUNT(CASE WHEN deliveries.status = "Delivered" THEN 1 END) as completed,
                COUNT(CASE WHEN deliveries.status = "Returned" THEN 1 END) as failed,
                ROUND(AVG(CASE WHEN deliveries.status = "Delivered" THEN TIMESTAMPDIFF(MINUTE, deliveries.created_at, deliveries.updated_at) END), 0) as avg_time
            ')
            ->whereBetween('deliveries.created_at', [$startDate, $endDate])
            ->when($dzongkhag, fn($q) => $q->where('orders.dzongkhag', $dzongkhag))
            ->groupBy('orders.dzongkhag')
            ->get();

        return view('delivery.dzongkhag_reports', compact('reports', 'dzongkhag', 'startDate', 'endDate'));
    }

    public function performanceReports(Request $request)
    {
        $staffId = $request->get('staff_id');
        $startDate = $request->get('start_date', today()->subDays(30)->format('Y-m-d'));
        $endDate = $request->get('end_date', today()->format('Y-m-d'));

        $performance = DB::table('deliveries')
            ->join('delivery_staff', 'deliveries.delivery_staff_id', '=', 'delivery_staff.delivery_staff_id')
            ->selectRaw('
                delivery_staff.first_name,
                delivery_staff.last_name,
                delivery_staff.delivery_staff_id,
                COUNT(*) as total_deliveries,
                COUNT(CASE WHEN deliveries.status = "Delivered" THEN 1 END) as completed,
                COUNT(CASE WHEN deliveries.status = "Returned" THEN 1 END) as failed,
                ROUND(AVG(CASE WHEN deliveries.status = "Delivered" THEN TIMESTAMPDIFF(MINUTE, deliveries.created_at, deliveries.updated_at) END), 0) as avg_time,
                ROUND((COUNT(CASE WHEN deliveries.status = "Delivered" THEN 1 END) / COUNT(*)) * 100, 2) as success_rate
            ')
            ->whereBetween('deliveries.created_at', [$startDate, $endDate])
            ->when($staffId, fn($q) => $q->where('deliveries.delivery_staff_id', $staffId))
            ->groupBy('delivery_staff.delivery_staff_id', 'delivery_staff.first_name', 'delivery_staff.last_name')
            ->get();

        return view('delivery.performance_reports', compact('performance', 'staffId', 'startDate', 'endDate'));
    }

    public function payments(Request $request)
    {
        $staffId = (int) $request->session()->get('auth_id');

        $earnings = DB::table('delivery_staff_earnings')
            ->where('delivery_staff_id', $staffId)
            ->selectRaw('
                DATE(earning_date) as date,
                SUM(total_earning) as daily_earnings,
                COUNT(*) as deliveries_count
            ')
            ->groupBy('date')
            ->orderByDesc('date')
            ->get();

        $totalEarnings = $earnings->sum('daily_earnings');

        $codPayments = DB::table('payments')
            ->join('orders', 'payments.order_id', '=', 'orders.orders_id')
            ->join('deliveries', 'orders.orders_id', '=', 'deliveries.order_id')
            ->join('customers', 'orders.customer_id', '=', 'customers.customer_id')
            ->where('deliveries.delivery_staff_id', $staffId)
            ->where('payments.payment_method', 'cash_on_delivery')
            ->select(
                'payments.*',
                'orders.order_number',
                DB::raw("CONCAT(customers.first_name, ' ', customers.last_name) as customer_name")
            )
            ->orderByDesc('payments.created_at')
            ->get();

        return view('delivery.payments', compact('earnings', 'codPayments', 'totalEarnings'));
    }

    public function riderEarnings(Request $request)
    {
        $staffId = (int) $request->session()->get('auth_id');

        $earnings = DB::table('delivery_staff_earnings')
            ->where('delivery_staff_id', $staffId)
            ->selectRaw('
                DATE(earning_date) as date,
                SUM(total_earning) as daily_earnings,
                COUNT(*) as deliveries_count
            ')
            ->groupBy('date')
            ->orderByDesc('date')
            ->get();

        $totalEarnings = $earnings->sum('daily_earnings');

        return view('delivery.rider_earnings', compact('earnings', 'totalEarnings'));
    }

    public function codTracking(Request $request)
    {
        $staffId = (int) $request->session()->get('auth_id');

        $codPayments = DB::table('payments')
            ->join('orders', 'payments.order_id', '=', 'orders.orders_id')
            ->join('deliveries', 'orders.orders_id', '=', 'deliveries.order_id')
            ->join('customers', 'orders.customer_id', '=', 'customers.customer_id')
            ->where('deliveries.delivery_staff_id', $staffId)
            ->where('payments.payment_method', 'cash_on_delivery')
            ->select(
                'payments.*',
                'orders.order_number',
                'deliveries.status as delivery_status',
                DB::raw("CONCAT(customers.first_name, ' ', customers.last_name) as customer_name")
            )
            ->orderByDesc('payments.created_at')
            ->get();

        return view('delivery.cod_tracking', compact('codPayments'));
    }

    public function settlePayment(Request $request, int $paymentId)
    {
        DB::table('payments')
            ->where('payments_id', $paymentId)
            ->update([
                'status' => 'settled',
                'settled_at' => now(),
                'updated_at' => now(),
            ]);

        return back()->with('success', 'Payment settled successfully.');
    }

    public function notifications(Request $request)
    {
        $staffId = (int) $request->session()->get('auth_id');

        $notifications = DB::table('delivery_notifications')
            ->where('delivery_staff_id', $staffId)
            ->orderByDesc('created_at')
            ->get();

        return view('delivery.notifications', compact('notifications'));
    }

    public function markNotificationRead(Request $request, int $notificationId)
    {
        DB::table('delivery_notifications')
            ->where('id', $notificationId)
            ->update([
                'is_read' => true,
                'read_at' => now(),
                'updated_at' => now(),
            ]);

        return back();
    }

    public function settings(Request $request)
    {
        $settings = DB::table('delivery_settings')->first();

        return view('delivery.settings', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'delivery_rules' => 'nullable|string',
            'status_types' => 'nullable|json',
            'notification_settings' => 'nullable|json',
            'max_daily_deliveries' => 'nullable|integer|min:1',
            'working_hours_start' => 'nullable|date_format:H:i',
            'working_hours_end' => 'nullable|date_format:H:i',
        ]);

        DB::table('delivery_settings')->updateOrInsert(
            ['id' => 1],
            array_merge($validated, ['updated_at' => now()])
        );

        return back()->with('success', 'Settings updated successfully.');
    }

    public function updateStatus(Request $request, int $deliveryId)
    {
        $validated = $request->validate([
            'status' => 'required|in:Picked Up,In Transit,Out for Delivery,Delivered,Returned',
            'driver_name' => 'nullable|string|max:100',
            'vehicle_number' => 'nullable|string|max:50',
            'pickup_location' => 'nullable|string|max:255',
            'failed_reason' => 'nullable|string|max:255',
            'proof_of_delivery' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $staffId = (int) $request->session()->get('auth_id');
        $delivery = DB::table('deliveries')->where('deliveries_id', $deliveryId)->first();
        abort_if(!$delivery, 404);

        $orderStatusMap = [
            'Picked Up' => 'processing',
            'In Transit' => 'shipped',
            'Out for Delivery' => 'shipped',
            'Delivered' => 'delivered',
            'Returned' => 'cancelled',
        ];

        DB::transaction(function () use ($validated, $staffId, $delivery, $orderStatusMap, $request) {
            $updateData = [
                'delivery_staff_id' => $staffId,
                'pickup_location' => $validated['pickup_location'] ?? $delivery->pickup_location,
                'vehicle_number' => $validated['vehicle_number'] ?? $delivery->vehicle_number,
                'status' => $validated['status'],
                'updated_at' => now(),
            ];

            if ($validated['status'] === 'Returned' && !empty($validated['failed_reason'])) {
                $updateData['failed_reason'] = $validated['failed_reason'];
            }

            if ($validated['status'] === 'Delivered' && $request->hasFile('proof_of_delivery')) {
                $file = $request->file('proof_of_delivery');
                $filename = time() . '_' . $deliveryId . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('storage/delivery_proofs'), $filename);
                $updateData['proof_of_delivery'] = 'storage/delivery_proofs/' . $filename;
            }

            DB::table('deliveries')->where('deliveries_id', $delivery->deliveries_id)->update($updateData);

            DB::table('orders')->where('orders_id', $delivery->order_id)->update([
                'fulfillment_status' => $orderStatusMap[$validated['status']],
                'delivered_at' => $validated['status'] === 'Delivered' ? now() : null,
                'updated_at' => now(),
            ]);

            DB::table('delivery_trackings')->insert([
                'order_id' => $delivery->order_id,
                'updated_by_delivery_staff_id' => $staffId,
                'status' => $validated['status'],
                'driver_name' => $validated['driver_name'] ?? null,
                'vehicle_number' => $validated['vehicle_number'] ?? null,
                'pickup_location' => $validated['pickup_location'] ?? null,
                'failed_reason' => $validated['failed_reason'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return back()->with('success', 'Delivery status updated.');
    }
}
