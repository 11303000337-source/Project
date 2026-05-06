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
        Schema::table('dzongkhags', function (Blueprint $table) {
            // Increase the code column length to accommodate longer codes like 'samdrup_jongkhar'
            $table->string('code', 30)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('dzongkhags', function (Blueprint $table) {
            $table->string('code', 10)->change();
        });
    }
};
