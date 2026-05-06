<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Dzongkhag;
use App\Models\Gewog;

class GewogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get the delivery configuration
        $deliveryConfig = config('delivery.dzongkhags');

        foreach ($deliveryConfig as $dzongkhagKey => $dzongkhagData) {
            // Create or get the dzongkhag
            $dzongkhag = Dzongkhag::firstOrCreate(
                ['code' => $dzongkhagKey],
                [
                    'name' => $dzongkhagData['name'],
                    'delivery_charge' => $dzongkhagData['delivery_fee'] ?? 0,
                    'is_active' => true,
                ]
            );

            // Add gewogs for this dzongkhag
            if (isset($dzongkhagData['gewogs']) && is_array($dzongkhagData['gewogs'])) {
                foreach ($dzongkhagData['gewogs'] as $gewogKey => $gewogName) {
                    Gewog::firstOrCreate(
                        [
                            'dzongkhag_id' => $dzongkhag->id,
                            'code' => $gewogKey,
                        ],
                        [
                            'name' => $gewogName,
                            'is_active' => true,
                        ]
                    );
                }
            }
        }

        $this->command->info('Gewogs seeded successfully!');
    }
}
