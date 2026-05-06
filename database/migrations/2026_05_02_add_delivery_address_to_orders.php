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
        Schema::table('orders', function (Blueprint $table) {
            $table->string('first_name', 100)->nullable();
            $table->string('last_name', 100)->nullable();
            $table->string('phone_number', 20)->nullable();
            $table->string('email_address', 100)->nullable();
            $table->string('dzongkhag', 100)->nullable();
            $table->string('gewog', 100)->nullable();
            $table->text('full_address')->nullable();
            $table->decimal('delivery_fee', 10, 2)->default(0);
            $table->enum('payment_method', ['cash_on_delivery', 'online_payment'])->default('cash_on_delivery');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'first_name',
                'last_name',
                'phone_number',
                'email_address',
                'dzongkhag',
                'gewog',
                'full_address',
                'delivery_fee',
                'payment_method',
            ]);
        });
    }
};
