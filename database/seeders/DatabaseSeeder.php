<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $now = now();

        $categories = [
            ['name' => 'Tops', 'slug' => 'tops'],
            ['name' => 'Bottoms', 'slug' => 'bottoms'],
            ['name' => 'Dresses', 'slug' => 'dresses'],
            ['name' => 'Outerwear', 'slug' => 'outerwear'],
            ['name' => 'Shoes', 'slug' => 'shoes'],
            ['name' => 'Bags', 'slug' => 'bags'],
            ['name' => 'Accessories', 'slug' => 'accessories'],
            ['name' => 'Kids Wear', 'slug' => 'kids-wear'],
            ['name' => 'Winter Wear', 'slug' => 'winter-wear'],
            ['name' => 'Sportswear', 'slug' => 'sportswear'],
            ['name' => 'Traditional Wear', 'slug' => 'traditional-wear'],
        ];

        foreach ($categories as $category) {
            DB::table('categories')->updateOrInsert(
                ['slug' => $category['slug']],
                ['name' => $category['name'], 'created_at' => $now, 'updated_at' => $now]
            );
        }

        $admins = [
            ['first_name' => 'System', 'last_name' => 'Admin', 'email' => 'admin@thrifting.bt'],
            ['first_name' => 'Super', 'last_name' => 'Admin', 'email' => 'admin2@thrifting.bt'],
        ];

        foreach ($admins as $admin) {
            DB::table('admins')->updateOrInsert(
                ['email' => $admin['email']],
                [
                    'first_name' => $admin['first_name'],
                    'last_name' => $admin['last_name'],
                    'gender' => 'other',
                    'email' => $admin['email'],
                    'phone' => '17700000',
                    'password' => Hash::make('password123'),
                    'status' => 'active',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        $deliveryStaff = [
            ['first_name' => 'Delivery', 'last_name' => 'Rider', 'email' => 'delivery@thrifting.bt'],
        ];

        foreach ($deliveryStaff as $staff) {
            DB::table('delivery_staff')->updateOrInsert(
                ['email' => $staff['email']],
                [
                    'first_name' => $staff['first_name'],
                    'last_name' => $staff['last_name'],
                    'gender' => 'other',
                    'email' => $staff['email'],
                    'phone' => '17722222',
                    'password' => Hash::make('password123'),
                    'status' => 'active',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        $sellers = [
            ['first_name' => 'Demo', 'last_name' => 'Seller', 'email' => 'seller@thrifting.bt'],
            ['first_name' => 'Active', 'last_name' => 'Store', 'email' => 'seller2@thrifting.bt'],
        ];

        foreach ($sellers as $seller) {
            DB::table('sellers')->updateOrInsert(
                ['email' => $seller['email']],
                [
                    'first_name' => $seller['first_name'],
                    'last_name' => $seller['last_name'],
                    'gender' => 'other',
                    'email' => $seller['email'],
                    'phone' => '17100000',
                    'address' => 'Thimphu',
                    'password' => Hash::make('password123'),
                    'status' => 'active',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        $customers = [
            ['first_name' => 'Demo', 'last_name' => 'Customer', 'email' => 'customer@thrifting.bt', 'address' => 'Paro'],
            ['first_name' => 'Test', 'last_name' => 'Buyer', 'email' => 'customer2@thrifting.bt', 'address' => 'Thimphu'],
        ];

        foreach ($customers as $customer) {
            DB::table('customers')->updateOrInsert(
                ['email' => $customer['email']],
                [
                    'first_name' => $customer['first_name'],
                    'last_name' => $customer['last_name'],
                    'gender' => 'other',
                    'email' => $customer['email'],
                    'phone' => '17200000',
                    'address' => $customer['address'],
                    'password' => Hash::make('password123'),
                    'status' => 'active',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        $categoryMap = DB::table('categories')->pluck('categories_id', 'slug')->toArray();
        $sellerId = DB::table('sellers')->where('email', 'seller@thrifting.bt')->value('seller_id');
        $customerId = DB::table('customers')->where('email', 'customer@thrifting.bt')->value('customer_id');
        $adminId = DB::table('admins')->where('email', 'admin@thrifting.bt')->value('admin_id');
        $deliveryStaffId = DB::table('delivery_staff')->where('email', 'delivery@thrifting.bt')->value('delivery_staff_id');

        $items = [
            ['name' => 'Vintage Denim Jacket', 'category_slug' => 'tops', 'size' => 'M', 'color' => 'Blue', 'age_group' => 'Adult', 'condition' => 'Good', 'location' => 'Thimphu', 'description' => 'Lightly used denim jacket in good condition.', 'price' => 1200, 'quantity' => 2],
            ['name' => 'Classic Leather Boots', 'category_slug' => 'shoes', 'size' => 'L', 'color' => 'Brown', 'age_group' => 'Adult', 'condition' => 'Very Good', 'location' => 'Paro', 'description' => 'Comfortable leather boots for daily wear.', 'price' => 850, 'quantity' => 5],
            ['name' => 'Retro Handbag', 'category_slug' => 'bags', 'size' => 'One Size', 'color' => 'Red', 'age_group' => 'Adult', 'condition' => 'Excellent', 'location' => 'Thimphu', 'description' => 'Stylish handbag with plenty of pockets.', 'price' => 950, 'quantity' => 3],
            ['name' => 'Wool Winter Coat', 'category_slug' => 'outerwear', 'size' => 'L', 'color' => 'Grey', 'age_group' => 'Adult', 'condition' => 'Good', 'location' => 'Phuentsholing', 'description' => 'Warm winter coat for cold days.', 'price' => 1500, 'quantity' => 4],
            ['name' => 'Silk Formal Shirt', 'category_slug' => 'tops', 'size' => 'M', 'color' => 'White', 'age_group' => 'Adult', 'condition' => 'Very Good', 'location' => 'Thimphu', 'description' => 'Soft silk shirt for special occasions.', 'price' => 700, 'quantity' => 6],
        ];

        foreach ($items as $item) {
            $categoryId = $categoryMap[$item['category_slug']] ?? null;
            if (!$categoryId) {
                continue;
            }

            DB::table('items')->updateOrInsert(
                ['name' => $item['name'], 'seller_id' => $sellerId],
                [
                    'seller_id' => $sellerId,
                    'category_id' => $categoryId,
                    'name' => $item['name'],
                    'size' => $item['size'],
                    'color' => $item['color'],
                    'age_group' => $item['age_group'],
                    'condition' => $item['condition'],
                    'location' => $item['location'],
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'sold_quantity' => 0,
                    'image_path' => null,
                    'status' => 'approved',
                    'stock_state' => 'in_stock',
                    'platform_fee' => round($item['price'] * 0.15, 2),
                    'seller_receivable' => round($item['price'] * 0.85, 2),
                    'reviewed_by_admin_id' => null,
                    'review_note' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        $itemMap = DB::table('items')->pluck('items_id', 'name')->toArray();

        if ($customerId && isset($itemMap['Vintage Denim Jacket'])) {
            DB::table('cart_items')->updateOrInsert(
                ['customer_id' => $customerId, 'item_id' => $itemMap['Vintage Denim Jacket']],
                ['quantity' => 1, 'created_at' => $now, 'updated_at' => $now]
            );

            DB::table('wishlists')->updateOrInsert(
                ['customer_id' => $customerId, 'item_id' => $itemMap['Vintage Denim Jacket']],
                ['Date' => $now->toDateString(), 'created_at' => $now, 'updated_at' => $now]
            );

            DB::table('reviews')->updateOrInsert(
                ['customer_id' => $customerId, 'item_id' => $itemMap['Vintage Denim Jacket']],
                ['rating' => 5, 'comment' => 'Excellent thrift find. Very happy with the quality.', 'created_at' => $now, 'updated_at' => $now]
            );
        }

        foreach ($itemMap as $itemName => $itemId) {
            DB::table('item_images')->updateOrInsert(
                ['item_id' => $itemId, 'image_url' => "https://example.com/images/{$itemId}.jpg"],
                ['Date' => $now->toDateString(), 'created_at' => $now, 'updated_at' => $now]
            );
        }

        $order1Number = 'ORD-DEMO-01';
        $order1 = DB::table('orders')->where('order_number', $order1Number)->first();
        if ($order1) {
            $order1Id = $order1->orders_id;
        } else {
            $order1Id = DB::table('orders')->insertGetId([
                'order_number' => $order1Number,
                'customer_id' => $customerId,
                'total_amount' => 2050.00,
                'tracking_charge' => 100.00,
                'delivery_fee' => 120.00,
                'delivery_method' => 'platform_pickup',
                'fulfillment_status' => 'placed',
                'payment_status' => 'pending',
                'pickup_location' => 'Demo Warehouse',
                'pickup_date' => now()->addDays(3)->toDateString(),
                'qr_reference' => 'QR-' . strtoupper(Str::random(8)),
                'delivered_at' => null,
                'delivery_date' => now()->addDays(7)->toDateString(),
                'first_name' => 'Demo',
                'last_name' => 'Customer',
                'phone_number' => '17200000',
                'email_address' => 'customer@thrifting.bt',
                'dzongkhag' => 'Thimphu',
                'gewog' => 'Chang',
                'full_address' => 'Demo apartment, Thimphu',
                'payment_method' => 'cash_on_delivery',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $order2Number = 'ORD-DEMO-02';
        $order2 = DB::table('orders')->where('order_number', $order2Number)->first();
        if ($order2) {
            $order2Id = $order2->orders_id;
        } else {
            $order2Id = DB::table('orders')->insertGetId([
                'order_number' => $order2Number,
                'customer_id' => $customerId,
                'total_amount' => 1620.00,
                'tracking_charge' => 100.00,
                'delivery_fee' => 80.00,
                'delivery_method' => 'self_pickup',
                'fulfillment_status' => 'processing',
                'payment_status' => 'paid',
                'pickup_location' => 'Demo Shop',
                'pickup_date' => now()->addDays(1)->toDateString(),
                'qr_reference' => 'QR-' . strtoupper(Str::random(8)),
                'delivered_at' => now()->addDays(5),
                'delivery_date' => now()->addDays(5)->toDateString(),
                'first_name' => 'Demo',
                'last_name' => 'Customer',
                'phone_number' => '17200000',
                'email_address' => 'customer@thrifting.bt',
                'dzongkhag' => 'Paro',
                'gewog' => 'Wangdue',
                'full_address' => 'Demo street, Paro',
                'payment_method' => 'online_payment',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        if ($order1Id && isset($itemMap['Vintage Denim Jacket'])) {
            $itemId = $itemMap['Vintage Denim Jacket'];
            $orderItemId = DB::table('order_items')->updateOrInsert(
                ['order_id' => $order1Id, 'item_id' => $itemId],
                [
                    'seller_id' => DB::table('items')->where('items_id', $itemId)->value('seller_id'),
                    'quantity' => 1,
                    'unit_price' => 1200.00,
                    'line_total' => 1200.00,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );

            DB::table('order_seller_schedules')->updateOrInsert(
                ['order_id' => $order1Id, 'seller_id' => DB::table('items')->where('items_id', $itemId)->value('seller_id')],
                [
                    'delivery_method' => 'platform_delivery',
                    'pickup_date' => now()->addDays(3)->toDateString(),
                    'pickup_time' => '09:00-12:00',
                    'tracking_code' => 'TRACK-' . strtoupper(Str::random(8)),
                    'delivery_person_name' => 'Pasang',
                    'delivery_person_phone' => '17600000',
                    'delivery_vehicle' => 'PA-01-1234',
                    'estimated_delivery' => now()->addDays(4),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );

            DB::table('delivery_trackings')->insertOrIgnore([
                'order_id' => $order1Id,
                'status' => 'Order Placed',
                'driver_name' => 'Pasang',
                'vehicle_number' => 'PA-01-1234',
                'pickup_location' => 'Demo Warehouse',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $orderItemId = DB::table('order_items')->where(['order_id' => $order1Id, 'item_id' => $itemId])->value('order_items_id');
            DB::table('seller_payouts')->updateOrInsert(
                ['order_item_id' => $orderItemId],
                [
                    'seller_id' => DB::table('items')->where('items_id', $itemId)->value('seller_id'),
                    'gross_amount' => 1200.00,
                    'commission_amount' => 180.00,
                    'net_amount' => 1020.00,
                    'status' => 'pending',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );

            DB::table('commissions')->updateOrInsert(
                ['order_id' => $order1Id, 'seller_id' => DB::table('items')->where('items_id', $itemId)->value('seller_id')],
                [
                    'total_amount' => 1200.00,
                    'commission_amount' => 180.00,
                    'seller_payout' => 1020.00,
                    'status' => 'pending',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        if ($order2Id && isset($itemMap['Classic Leather Boots'])) {
            $secondItemId = $itemMap['Classic Leather Boots'];
            $orderItemId = DB::table('order_items')->updateOrInsert(
                ['order_id' => $order2Id, 'item_id' => $secondItemId],
                [
                    'seller_id' => DB::table('items')->where('items_id', $secondItemId)->value('seller_id'),
                    'quantity' => 2,
                    'unit_price' => 850.00,
                    'line_total' => 1700.00,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );

            DB::table('order_seller_schedules')->updateOrInsert(
                ['order_id' => $order2Id, 'seller_id' => DB::table('items')->where('items_id', $secondItemId)->value('seller_id')],
                [
                    'delivery_method' => 'self_pickup',
                    'pickup_date' => now()->addDays(2)->toDateString(),
                    'pickup_time' => '14:00-16:00',
                    'tracking_code' => 'TRACK-' . strtoupper(Str::random(8)),
                    'delivery_person_name' => null,
                    'delivery_person_phone' => null,
                    'delivery_vehicle' => null,
                    'estimated_delivery' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );

            DB::table('payments')->updateOrInsert(
                ['order_id' => $order2Id],
                [
                    'customer_id' => $customerId,
                    'amount' => 1620.00,
                    'payment_reference' => 'PYMT-' . strtoupper(Str::random(10)),
                    'payment_method' => 'mbob',
                    'bank_type' => 'bob',
                    'payment_date' => $now->toDateString(),
                    'journal_no' => 'JRN-' . strtoupper(Str::random(6)),
                    'status' => 'verified',
                    'verified_by_admin_id' => $adminId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );

            DB::table('deliveries')->updateOrInsert(
                ['order_id' => $order2Id],
                [
                    'delivery_staff_id' => $deliveryStaffId,
                    'pickup_location' => 'Demo Shop',
                    'delivery_location' => 'Demo street, Paro',
                    'vehicle_number' => 'PA-02-5678',
                    'status' => 'Delivered',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );

            DB::table('delivery_trackings')->insertOrIgnore([
                'order_id' => $order2Id,
                'status' => 'Delivered',
                'driver_name' => 'Karma',
                'vehicle_number' => 'PA-02-5678',
                'pickup_location' => 'Demo Shop',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $orderItemId = DB::table('order_items')->where(['order_id' => $order2Id, 'item_id' => $secondItemId])->value('order_items_id');

            DB::table('seller_payouts')->updateOrInsert(
                ['order_item_id' => $orderItemId],
                [
                    'seller_id' => DB::table('items')->where('items_id', $secondItemId)->value('seller_id'),
                    'gross_amount' => 1700.00,
                    'commission_amount' => 255.00,
                    'net_amount' => 1445.00,
                    'status' => 'released',
                    'released_by_admin_id' => $adminId,
                    'released_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );

            DB::table('commissions')->updateOrInsert(
                ['order_id' => $order2Id, 'seller_id' => DB::table('items')->where('items_id', $secondItemId)->value('seller_id')],
                [
                    'total_amount' => 1700.00,
                    'commission_amount' => 255.00,
                    'seller_payout' => 1445.00,
                    'status' => 'released',
                    'released_by_admin_id' => $adminId,
                    'released_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }
}
