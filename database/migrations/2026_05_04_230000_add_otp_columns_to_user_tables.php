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
        // Add OTP columns to customers table
        if (Schema::hasTable('customers')) {
            Schema::table('customers', function (Blueprint $table) {
                if (!Schema::hasColumn('customers', 'otp_code')) {
                    $table->string('otp_code', 6)->nullable()->after('password');
                }
                if (!Schema::hasColumn('customers', 'otp_expiry')) {
                    $table->dateTime('otp_expiry')->nullable()->after('otp_code');
                }
            });
        }

        // Add OTP columns to sellers table
        if (Schema::hasTable('sellers')) {
            Schema::table('sellers', function (Blueprint $table) {
                if (!Schema::hasColumn('sellers', 'otp_code')) {
                    $table->string('otp_code', 6)->nullable()->after('password');
                }
                if (!Schema::hasColumn('sellers', 'otp_expiry')) {
                    $table->dateTime('otp_expiry')->nullable()->after('otp_code');
                }
            });
        }

        // Add OTP columns to admins table
        if (Schema::hasTable('admins')) {
            Schema::table('admins', function (Blueprint $table) {
                if (!Schema::hasColumn('admins', 'otp_code')) {
                    $table->string('otp_code', 6)->nullable()->after('password');
                }
                if (!Schema::hasColumn('admins', 'otp_expiry')) {
                    $table->dateTime('otp_expiry')->nullable()->after('otp_code');
                }
            });
        }

        // Add OTP columns to delivery_staff table
        if (Schema::hasTable('delivery_staff')) {
            Schema::table('delivery_staff', function (Blueprint $table) {
                if (!Schema::hasColumn('delivery_staff', 'otp_code')) {
                    $table->string('otp_code', 6)->nullable()->after('password');
                }
                if (!Schema::hasColumn('delivery_staff', 'otp_expiry')) {
                    $table->dateTime('otp_expiry')->nullable()->after('otp_code');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn(['otp_code', 'otp_expiry']);
        });

        Schema::table('sellers', function (Blueprint $table) {
            $table->dropColumn(['otp_code', 'otp_expiry']);
        });

        Schema::table('admins', function (Blueprint $table) {
            $table->dropColumn(['otp_code', 'otp_expiry']);
        });

        Schema::table('delivery_staff', function (Blueprint $table) {
            $table->dropColumn(['otp_code', 'otp_expiry']);
        });
    }
};
