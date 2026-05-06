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
        Schema::table('items', function (Blueprint $table) {
            if (!Schema::hasColumn('items', 'price_original')) {
                $table->decimal('price_original', 10, 2)->nullable()->after('price');
            }
            if (!Schema::hasColumn('items', 'markup_applied')) {
                $table->boolean('markup_applied')->default(false)->after('price_original');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('items', function (Blueprint $table) {
            if (Schema::hasColumn('items', 'markup_applied')) {
                $table->dropColumn('markup_applied');
            }
            if (Schema::hasColumn('items', 'price_original')) {
                $table->dropColumn('price_original');
            }
        });
    }
};
