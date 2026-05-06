<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Rename status to fulfillment_status with new enum values
            $table->enum('fulfillment_status', ['placed', 'processing', 'shipped', 'delivered', 'cancelled'])->default('placed')->after('status');
        });

        // Copy existing status values to fulfillment_status with mapping
        DB::statement("UPDATE orders SET fulfillment_status = CASE 
            WHEN status = 'order_placed' THEN 'placed'
            WHEN status = 'processed' THEN 'processing' 
            WHEN status = 'in_transit' THEN 'shipped'
            WHEN status = 'out_for_delivery' THEN 'shipped'
            WHEN status = 'delivered' THEN 'delivered'
            WHEN status = 'returned' THEN 'cancelled'
            ELSE 'placed'
        END");

        Schema::table('orders', function (Blueprint $table) {
            // Drop old status column
            $table->dropColumn('status');
            
            // Update payment_status enum
            $table->enum('payment_status', ['pending', 'paid', 'failed'])->default('pending')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Add back old status column
            $table->enum('status', ['order_placed', 'processed', 'in_transit', 'out_for_delivery', 'delivered', 'returned'])->default('order_placed');
        });

        // Copy fulfillment_status back to status with reverse mapping
        DB::statement("UPDATE orders SET status = CASE 
            WHEN fulfillment_status = 'placed' THEN 'order_placed'
            WHEN fulfillment_status = 'processing' THEN 'processed' 
            WHEN fulfillment_status = 'shipped' THEN 'in_transit'
            WHEN fulfillment_status = 'delivered' THEN 'delivered'
            WHEN fulfillment_status = 'cancelled' THEN 'returned'
            ELSE 'order_placed'
        END");

        Schema::table('orders', function (Blueprint $table) {
            // Drop fulfillment_status column
            $table->dropColumn('fulfillment_status');
            
            // Revert payment_status enum
            $table->enum('payment_status', ['pending', 'submitted', 'verified', 'released'])->default('pending')->change();
        });
    }
};
