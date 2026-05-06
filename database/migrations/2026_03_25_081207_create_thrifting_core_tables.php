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
        Schema::create('customers', function (Blueprint $table) {
            $table->bigIncrements('customer_id');
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->enum('gender', ['male', 'female', 'other']);
            $table->date('DoB')->nullable();
            $table->string('cid', 50)->unique()->nullable();
            $table->string('email', 100)->unique();
            $table->string('phone', 20)->nullable();
            $table->text('address')->nullable();
            $table->string('password');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });

        Schema::create('sellers', function (Blueprint $table) {
            $table->bigIncrements('seller_id');
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->enum('gender', ['male', 'female', 'other']);
            $table->date('DoB')->nullable();
            $table->string('cid', 50)->unique()->nullable();
            $table->string('email', 100)->unique();
            $table->string('phone', 20)->nullable();
            $table->text('address')->nullable();
            $table->string('password');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });

        Schema::create('admins', function (Blueprint $table) {
            $table->bigIncrements('admin_id');
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->date('DoB')->nullable();
            $table->string('cid', 50)->unique()->nullable();
            $table->string('email', 100)->unique();
            $table->string('phone', 20)->nullable();
            $table->string('password');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });

        Schema::create('accountants', function (Blueprint $table) {
            $table->bigIncrements('accountants_id');
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->date('DoB')->nullable();
            $table->string('cid', 50)->unique()->nullable();
            $table->string('email', 100)->unique();
            $table->string('phone', 20)->nullable();
            $table->string('password');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });

        Schema::create('delivery_staff', function (Blueprint $table) {
            $table->bigIncrements('delivery_staff_id');
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->date('DoB')->nullable();
            $table->string('cid', 50)->unique()->nullable();
            $table->string('email', 100)->unique();
            $table->string('phone', 20)->nullable();
            $table->string('password');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->bigIncrements('categories_id');
            $table->string('name', 100)->unique();
            $table->string('slug', 100)->unique();
            $table->timestamps();
        });

        Schema::create('items', function (Blueprint $table) {
            $table->bigIncrements('items_id');
            $table->unsignedBigInteger('seller_id');
            $table->unsignedBigInteger('category_id');
            $table->string('name', 100);
            $table->string('size', 20)->nullable();
            $table->string('color', 50)->nullable();
            $table->string('age_group', 50)->nullable();
            $table->string('condition', 50);
            $table->string('location', 100);
            $table->text('description');
            $table->decimal('price', 10, 2);
            $table->integer('quantity')->default(1);
            $table->integer('sold_quantity')->default(0);
            $table->string('image_path')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->enum('stock_state', ['in_stock', 'stock_out', 'sold'])->default('in_stock');
            $table->decimal('platform_fee', 10, 2)->default(0);
            $table->decimal('seller_receivable', 10, 2)->default(0);
            $table->unsignedBigInteger('reviewed_by_admin_id')->nullable();
            $table->text('review_note')->nullable();
            $table->timestamps();

            $table->foreign('seller_id')->references('seller_id')->on('sellers')->cascadeOnDelete();
            $table->foreign('category_id')->references('categories_id')->on('categories')->restrictOnDelete();
            $table->foreign('reviewed_by_admin_id')->references('admin_id')->on('admins')->nullOnDelete();
        });

        Schema::create('cart_items', function (Blueprint $table) {
            $table->bigIncrements('cart_items_id');
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('item_id');
            $table->integer('quantity')->default(1);
            $table->timestamps();

            $table->foreign('customer_id')->references('customer_id')->on('customers')->cascadeOnDelete();
            $table->foreign('item_id')->references('items_id')->on('items')->cascadeOnDelete();
            $table->unique(['customer_id', 'item_id']);
        });

        Schema::create('wishlists', function (Blueprint $table) {
            $table->bigIncrements('wishlists_id');
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('item_id');
            $table->date('Date')->nullable();
            $table->timestamps();

            $table->foreign('customer_id')->references('customer_id')->on('customers')->cascadeOnDelete();
            $table->foreign('item_id')->references('items_id')->on('items')->cascadeOnDelete();
            $table->unique(['customer_id', 'item_id']);
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->bigIncrements('reviews_id');
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('item_id');
            $table->integer('rating');
            $table->text('comment')->nullable();
            $table->timestamps();

            $table->foreign('customer_id')->references('customer_id')->on('customers')->cascadeOnDelete();
            $table->foreign('item_id')->references('items_id')->on('items')->cascadeOnDelete();
        });

        Schema::create('item_images', function (Blueprint $table) {
            $table->bigIncrements('item_images_id');
            $table->unsignedBigInteger('item_id');
            $table->string('image_url');
            $table->date('Date')->nullable();
            $table->timestamps();

            $table->foreign('item_id')->references('items_id')->on('items')->cascadeOnDelete();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->bigIncrements('orders_id');
            $table->string('order_number', 50)->unique();
            $table->unsignedBigInteger('customer_id');
            $table->decimal('total_amount', 10, 2);
            $table->decimal('tracking_charge', 10, 2)->default(0);
            $table->enum('delivery_method', ['platform_pickup', 'self_pickup']);
            $table->enum('status', ['order_placed', 'processed', 'in_transit', 'out_for_delivery', 'delivered', 'returned'])->default('order_placed');
            $table->enum('payment_status', ['pending', 'submitted', 'verified', 'released'])->default('pending');
            $table->string('pickup_location')->nullable();
            $table->date('pickup_date')->nullable();
            $table->string('qr_reference', 50)->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->date('delivery_date')->nullable();
            $table->timestamps();

            $table->foreign('customer_id')->references('customer_id')->on('customers')->cascadeOnDelete();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->bigIncrements('order_items_id');
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('item_id');
            $table->unsignedBigInteger('seller_id');
            $table->integer('quantity');
            $table->decimal('unit_price', 10, 2);
            $table->decimal('line_total', 10, 2);
            $table->timestamps();

            $table->foreign('order_id')->references('orders_id')->on('orders')->cascadeOnDelete();
            $table->foreign('item_id')->references('items_id')->on('items')->restrictOnDelete();
            $table->foreign('seller_id')->references('seller_id')->on('sellers')->restrictOnDelete();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->bigIncrements('payments_id');
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('customer_id');
            $table->decimal('amount', 10, 2);
            $table->string('payment_reference', 100);
            $table->enum('payment_method', ['mbob', 'bank_transfer', 'wallet', 'cash'])->default('mbob');
            $table->enum('bank_type', ['bob', 'mpay', 'druk_pnb', 'bnb', 'tbank', 'boic', 'other'])->nullable();
            $table->date('payment_date')->nullable();
            $table->string('journal_no', 50)->nullable();
            $table->enum('status', ['submitted', 'verified', 'rejected'])->default('submitted');
            $table->unsignedBigInteger('verified_by_accountant_id')->nullable();
            $table->timestamps();

            $table->foreign('order_id')->references('orders_id')->on('orders')->cascadeOnDelete();
            $table->foreign('customer_id')->references('customer_id')->on('customers')->cascadeOnDelete();
            $table->foreign('verified_by_accountant_id')->references('accountants_id')->on('accountants')->nullOnDelete();
        });

        Schema::create('deliveries', function (Blueprint $table) {
            $table->bigIncrements('deliveries_id');
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('delivery_staff_id')->nullable();
            $table->string('pickup_location')->nullable();
            $table->string('delivery_location')->nullable();
            $table->string('vehicle_number', 50)->nullable();
            $table->enum('status', ['Picked Up', 'In Transit', 'Out for Delivery', 'Delivered', 'Returned'])->default('Picked Up');
            $table->timestamps();

            $table->foreign('order_id')->references('orders_id')->on('orders')->cascadeOnDelete();
            $table->foreign('delivery_staff_id')->references('delivery_staff_id')->on('delivery_staff')->nullOnDelete();
        });

        Schema::create('delivery_trackings', function (Blueprint $table) {
            $table->bigIncrements('delivery_trackings_id');
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('updated_by_delivery_staff_id')->nullable();
            $table->string('status', 100);
            $table->string('driver_name', 100)->nullable();
            $table->string('vehicle_number', 50)->nullable();
            $table->string('pickup_location')->nullable();
            $table->timestamps();

            $table->foreign('order_id')->references('orders_id')->on('orders')->cascadeOnDelete();
            $table->foreign('updated_by_delivery_staff_id')->references('delivery_staff_id')->on('delivery_staff')->nullOnDelete();
        });

        Schema::create('seller_payouts', function (Blueprint $table) {
            $table->bigIncrements('seller_payouts_id');
            $table->unsignedBigInteger('order_item_id');
            $table->unsignedBigInteger('seller_id');
            $table->decimal('gross_amount', 10, 2);
            $table->decimal('commission_amount', 10, 2);
            $table->decimal('net_amount', 10, 2);
            $table->enum('status', ['pending', 'released'])->default('pending');
            $table->unsignedBigInteger('released_by_accountant_id')->nullable();
            $table->timestamp('released_at')->nullable();
            $table->timestamps();

            $table->foreign('order_item_id')->references('order_items_id')->on('order_items')->cascadeOnDelete();
            $table->foreign('seller_id')->references('seller_id')->on('sellers')->restrictOnDelete();
            $table->foreign('released_by_accountant_id')->references('accountants_id')->on('accountants')->nullOnDelete();
        });

        Schema::create('commissions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('seller_id');
            $table->decimal('total_amount', 10, 2);
            $table->decimal('commission_amount', 10, 2);
            $table->decimal('seller_payout', 10, 2);
            $table->enum('status', ['pending', 'released'])->default('pending');
            $table->unsignedBigInteger('released_by_accountant_id')->nullable();
            $table->timestamp('released_at')->nullable();
            $table->timestamps();

            $table->foreign('order_id')->references('orders_id')->on('orders')->cascadeOnDelete();
            $table->foreign('seller_id')->references('seller_id')->on('sellers')->restrictOnDelete();
            $table->foreign('released_by_accountant_id')->references('accountants_id')->on('accountants')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commissions');
        Schema::dropIfExists('seller_payouts');
        Schema::dropIfExists('delivery_trackings');
        Schema::dropIfExists('deliveries');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('item_images');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('wishlists');
        Schema::dropIfExists('cart_items');
        Schema::dropIfExists('items');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('delivery_staff');
        Schema::dropIfExists('accountants');
        Schema::dropIfExists('admins');
        Schema::dropIfExists('sellers');
        Schema::dropIfExists('customers');
    }
};
