<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->unsignedBigInteger('verified_by_admin_id')->nullable()->after('status');
        });

        DB::table('payments')->update([
            'verified_by_admin_id' => DB::raw('verified_by_accountant_id'),
        ]);

        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['verified_by_accountant_id']);
            $table->dropColumn('verified_by_accountant_id');
            $table->foreign('verified_by_admin_id')->references('admin_id')->on('admins')->nullOnDelete();
        });

        Schema::table('seller_payouts', function (Blueprint $table) {
            $table->unsignedBigInteger('released_by_admin_id')->nullable()->after('status');
        });

        DB::table('seller_payouts')->update([
            'released_by_admin_id' => DB::raw('released_by_accountant_id'),
        ]);

        Schema::table('seller_payouts', function (Blueprint $table) {
            $table->dropForeign(['released_by_accountant_id']);
            $table->dropColumn('released_by_accountant_id');
            $table->foreign('released_by_admin_id')->references('admin_id')->on('admins')->nullOnDelete();
        });

        Schema::table('commissions', function (Blueprint $table) {
            $table->unsignedBigInteger('released_by_admin_id')->nullable()->after('status');
        });

        DB::table('commissions')->update([
            'released_by_admin_id' => DB::raw('released_by_accountant_id'),
        ]);

        Schema::table('commissions', function (Blueprint $table) {
            $table->dropForeign(['released_by_accountant_id']);
            $table->dropColumn('released_by_accountant_id');
            $table->foreign('released_by_admin_id')->references('admin_id')->on('admins')->nullOnDelete();
        });

        Schema::dropIfExists('accountants');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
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

        Schema::table('payments', function (Blueprint $table) {
            $table->unsignedBigInteger('verified_by_accountant_id')->nullable()->after('status');
        });

        DB::table('payments')->update([
            'verified_by_accountant_id' => DB::raw('verified_by_admin_id'),
        ]);

        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['verified_by_admin_id']);
            $table->dropColumn('verified_by_admin_id');
            $table->foreign('verified_by_accountant_id')->references('accountants_id')->on('accountants')->nullOnDelete();
        });

        Schema::table('seller_payouts', function (Blueprint $table) {
            $table->unsignedBigInteger('released_by_accountant_id')->nullable()->after('status');
        });

        DB::table('seller_payouts')->update([
            'released_by_accountant_id' => DB::raw('released_by_admin_id'),
        ]);

        Schema::table('seller_payouts', function (Blueprint $table) {
            $table->dropForeign(['released_by_admin_id']);
            $table->dropColumn('released_by_admin_id');
            $table->foreign('released_by_accountant_id')->references('accountants_id')->on('accountants')->nullOnDelete();
        });

        Schema::table('commissions', function (Blueprint $table) {
            $table->unsignedBigInteger('released_by_accountant_id')->nullable()->after('status');
        });

        DB::table('commissions')->update([
            'released_by_accountant_id' => DB::raw('released_by_admin_id'),
        ]);

        Schema::table('commissions', function (Blueprint $table) {
            $table->dropForeign(['released_by_admin_id']);
            $table->dropColumn('released_by_admin_id');
            $table->foreign('released_by_accountant_id')->references('accountants_id')->on('accountants')->nullOnDelete();
        });
    }
};
