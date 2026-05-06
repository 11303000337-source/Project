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
        // Add verification fields to customers table
        if (Schema::hasTable('customers')) {
            Schema::table('customers', function (Blueprint $table) {
                if (!Schema::hasColumn('customers', 'email_verified_at')) {
                    $table->timestamp('email_verified_at')->nullable()->after('email');
                }
                if (!Schema::hasColumn('customers', 'verification_token')) {
                    $table->string('verification_token')->nullable()->unique()->after('email_verified_at');
                }
                if (!Schema::hasColumn('customers', 'account_status')) {
                    $table->enum('account_status', ['pending', 'verified', 'inactive'])->default('pending')->after('verification_token');
                }
            });
        }

        // Add verification fields to sellers table
        if (Schema::hasTable('sellers')) {
            Schema::table('sellers', function (Blueprint $table) {
                if (!Schema::hasColumn('sellers', 'email_verified_at')) {
                    $table->timestamp('email_verified_at')->nullable()->after('email');
                }
                if (!Schema::hasColumn('sellers', 'verification_token')) {
                    $table->string('verification_token')->nullable()->unique()->after('email_verified_at');
                }
                if (!Schema::hasColumn('sellers', 'account_status')) {
                    $table->enum('account_status', ['pending', 'verified', 'inactive'])->default('pending')->after('verification_token');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove verification fields from customers table
        if (Schema::hasTable('customers')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->dropColumn(['email_verified_at', 'verification_token', 'account_status']);
            });
        }

        // Remove verification fields from sellers table
        if (Schema::hasTable('sellers')) {
            Schema::table('sellers', function (Blueprint $table) {
                $table->dropColumn(['email_verified_at', 'verification_token', 'account_status']);
            });
        }
    }
};
