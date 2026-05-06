<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (! Schema::hasColumn('items', 'is_featured')) {
            Schema::table('items', function (Blueprint $table) {
                $table->boolean('is_featured')->default(false)->after('status');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('items', 'is_featured')) {
            Schema::table('items', function (Blueprint $table) {
                $table->dropColumn('is_featured');
            });
        }
    }
};
