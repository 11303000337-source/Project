<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('order_seller_schedules', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('seller_id');
            $table->enum('delivery_method', ['platform_delivery', 'self_pickup'])->default('platform_delivery');
            $table->date('pickup_date')->nullable();
            $table->string('pickup_time')->nullable(); // e.g., "09:00-12:00"
            $table->string('tracking_code')->nullable();
            $table->string('delivery_person_name')->nullable();
            $table->string('delivery_person_phone')->nullable();
            $table->string('delivery_vehicle')->nullable();
            $table->timestamp('estimated_delivery')->nullable();
            $table->timestamps();

            $table->foreign('order_id')->references('orders_id')->on('orders')->cascadeOnDelete();
            $table->foreign('seller_id')->references('seller_id')->on('sellers')->restrictOnDelete();
            $table->unique(['order_id', 'seller_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_seller_schedules');
    }
};
