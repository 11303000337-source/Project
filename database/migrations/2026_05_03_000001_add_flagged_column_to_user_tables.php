<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['customers', 'sellers', 'admins', 'delivery_staff'] as $tableName) {
            if (!Schema::hasColumn($tableName, 'flagged')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->boolean('flagged')->default(false)->after('status');
                });
            }
        }
    }

    public function down(): void
    {
        foreach (['customers', 'sellers', 'admins', 'delivery_staff'] as $tableName) {
            if (Schema::hasColumn($tableName, 'flagged')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropColumn('flagged');
                });
            }
        }
    }
};