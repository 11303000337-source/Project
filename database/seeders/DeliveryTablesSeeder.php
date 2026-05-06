<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DeliveryTablesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seed Dzongkhags
        $dzongkhags = [
            ['name' => 'Thimphu', 'code' => 'TH', 'coverage_areas' => 'Thimphu city and surrounding areas', 'delivery_charge' => 50.00],
            ['name' => 'Paro', 'code' => 'PR', 'coverage_areas' => 'Paro district', 'delivery_charge' => 75.00],
            ['name' => 'Punakha', 'code' => 'PU', 'coverage_areas' => 'Punakha district', 'delivery_charge' => 80.00],
            ['name' => 'Wangdue Phodrang', 'code' => 'WP', 'coverage_areas' => 'Wangdue Phodrang district', 'delivery_charge' => 85.00],
            ['name' => 'Trongsa', 'code' => 'TR', 'coverage_areas' => 'Trongsa district', 'delivery_charge' => 100.00],
            ['name' => 'Bumthang', 'code' => 'BT', 'coverage_areas' => 'Bumthang district', 'delivery_charge' => 120.00],
            ['name' => 'Chukha', 'code' => 'CH', 'coverage_areas' => 'Chukha district', 'delivery_charge' => 90.00],
            ['name' => 'Dagana', 'code' => 'DA', 'coverage_areas' => 'Dagana district', 'delivery_charge' => 95.00],
            ['name' => 'Gasa', 'code' => 'GA', 'coverage_areas' => 'Gasa district', 'delivery_charge' => 150.00],
            ['name' => 'Haa', 'code' => 'HA', 'coverage_areas' => 'Haa district', 'delivery_charge' => 110.00],
            ['name' => 'Lhuentse', 'code' => 'LH', 'coverage_areas' => 'Lhuentse district', 'delivery_charge' => 130.00],
            ['name' => 'Mongar', 'code' => 'MO', 'coverage_areas' => 'Mongar district', 'delivery_charge' => 125.00],
            ['name' => 'Pemagatshel', 'code' => 'PE', 'coverage_areas' => 'Pemagatshel district', 'delivery_charge' => 135.00],
            ['name' => 'Samdrup Jongkhar', 'code' => 'SJ', 'coverage_areas' => 'Samdrup Jongkhar district', 'delivery_charge' => 140.00],
            ['name' => 'Samtse', 'code' => 'SM', 'coverage_areas' => 'Samtse district', 'delivery_charge' => 105.00],
            ['name' => 'Sarpang', 'code' => 'SR', 'coverage_areas' => 'Sarpang district', 'delivery_charge' => 115.00],
            ['name' => 'Tashigang', 'code' => 'TG', 'coverage_areas' => 'Tashigang district', 'delivery_charge' => 145.00],
            ['name' => 'Trashiyangtse', 'code' => 'TY', 'coverage_areas' => 'Trashiyangtse district', 'delivery_charge' => 155.00],
            ['name' => 'Tsirang', 'code' => 'TS', 'coverage_areas' => 'Tsirang district', 'delivery_charge' => 100.00],
            ['name' => 'Zhemgang', 'code' => 'ZH', 'coverage_areas' => 'Zhemgang district', 'delivery_charge' => 160.00],
        ];

        foreach ($dzongkhags as $dzongkhag) {
            DB::table('dzongkhags')->insert([
                'name' => $dzongkhag['name'],
                'code' => $dzongkhag['code'],
                'coverage_areas' => $dzongkhag['coverage_areas'],
                'delivery_charge' => $dzongkhag['delivery_charge'],
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Seed Delivery Settings
        DB::table('delivery_settings')->insert([
            'max_daily_deliveries' => 20,
            'working_hours_start' => '09:00:00',
            'working_hours_end' => '18:00:00',
            'delivery_rules' => '1. Deliveries must be completed within working hours (9 AM - 6 PM)\n2. Riders must wear proper uniform and ID\n3. All packages must be handled with care\n4. COD payments must be collected immediately\n5. Failed deliveries must be reported within 2 hours',
            'status_types' => json_encode(['Assigned', 'Picked Up', 'In Transit', 'Out for Delivery', 'Delivered', 'Returned']),
            'notification_settings' => json_encode([
                'new_order' => true,
                'reminder' => true,
                'failed_delivery' => true
            ]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
