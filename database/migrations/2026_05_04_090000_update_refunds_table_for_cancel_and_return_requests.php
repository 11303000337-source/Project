<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('refunds', function (Blueprint $table) {
            $table->unsignedBigInteger('order_id')->nullable()->after('id');
            $table->unsignedBigInteger('customer_id')->nullable()->after('order_id');
            $table->decimal('amount', 10, 2)->default(0)->after('customer_id');
            $table->enum('request_type', ['cancel', 'return'])->default('cancel')->after('amount');
            $table->text('reason')->nullable()->after('request_type');
            $table->enum('status', ['pending', 'approved', 'rejected', 'processed'])->default('pending')->after('reason');
            $table->string('payment_reference', 100)->nullable()->after('status');
            $table->timestamp('requested_at')->nullable()->after('payment_reference');
            $table->timestamp('processed_at')->nullable()->after('requested_at');
        });
    }

    public function down(): void
    {
        Schema::table('refunds', function (Blueprint $table) {
            $table->dropColumn([
                'order_id',
                'customer_id',
                'amount',
                'request_type',
                'reason',
                'status',
                'payment_reference',
                'requested_at',
                'processed_at',
            ]);
        });
    }
};