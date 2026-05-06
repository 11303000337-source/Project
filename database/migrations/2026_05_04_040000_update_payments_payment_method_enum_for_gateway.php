<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->enum('payment_method', ['mbob', 'card', 'mobile_money', 'bank_transfer', 'wallet', 'cash'])->default('mbob')->change();
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->enum('payment_method', ['mbob', 'bank_transfer', 'wallet', 'cash'])->default('mbob')->change();
        });
    }
};