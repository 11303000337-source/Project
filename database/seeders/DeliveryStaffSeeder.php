<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DeliveryStaffSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $email = 'delivery@example.com';
        $exists = DB::table('delivery_staff')->where('email', $email)->first();
        if ($exists) {
            $this->command->info('delivery_staff exists: ' . $exists->delivery_staff_id);
            return;
        }

        $id = DB::table('delivery_staff')->insertGetId([
            'first_name' => 'Delivery',
            'last_name' => 'Staff',
            'gender' => 'male',
            'DoB' => null,
            'cid' => null,
            'email' => $email,
            'phone' => '0000000000',
            'password' => Hash::make('Password123!'),
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->command->info('created delivery_staff id: ' . $id);
    }
}
