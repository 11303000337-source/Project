<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if admin already exists
        $adminExists = DB::table('admins')->where('email', 'admin@example.com')->exists();
        
        if (!$adminExists) {
            DB::table('admins')->insert([
                'first_name' => 'Admin',
                'last_name' => 'User',
                'gender' => 'other',
                'email' => 'admin@example.com',
                'phone' => null,
                'password' => Hash::make('password123'),
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            $this->command->info('Admin account created: admin@example.com / password123');
        } else {
            $this->command->info('Admin account already exists.');
        }
    }
}
