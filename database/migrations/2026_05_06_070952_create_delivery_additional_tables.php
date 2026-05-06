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
        Schema::create('dzongkhags', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name', 100);
            $table->string('code', 30)->unique();
            $table->text('coverage_areas')->nullable();
            $table->decimal('delivery_charge', 10, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('delivery_settings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('max_daily_deliveries')->default(20);
            $table->time('working_hours_start')->default('09:00');
            $table->time('working_hours_end')->default('18:00');
            $table->text('delivery_rules')->nullable();
            $table->json('status_types')->nullable();
            $table->json('notification_settings')->nullable();
            $table->timestamps();
        });

        Schema::create('delivery_notifications', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('type', 50); // new_order, reminder, failed_delivery
            $table->string('title', 255);
            $table->text('message');
            $table->unsignedBigInteger('delivery_staff_id')->nullable();
            $table->unsignedBigInteger('order_id')->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();

            $table->foreign('delivery_staff_id')->references('delivery_staff_id')->on('delivery_staff')->nullOnDelete();
            $table->foreign('order_id')->references('orders_id')->on('orders')->nullOnDelete();
        });

        Schema::create('delivery_staff_earnings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('delivery_staff_id');
            $table->unsignedBigInteger('order_id');
            $table->decimal('base_earning', 10, 2)->default(0);
            $table->decimal('bonus', 10, 2)->default(0);
            $table->decimal('deductions', 10, 2)->default(0);
            $table->decimal('total_earning', 10, 2)->default(0);
            $table->enum('payment_status', ['pending', 'paid', 'cancelled'])->default('pending');
            $table->date('earning_date');
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->foreign('delivery_staff_id')->references('delivery_staff_id')->on('delivery_staff')->cascadeOnDelete();
            $table->foreign('order_id')->references('orders_id')->on('orders')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('delivery_staff_earnings');
        Schema::dropIfExists('delivery_notifications');
        Schema::dropIfExists('delivery_settings');
        Schema::dropIfExists('dzongkhags');
    }
};
