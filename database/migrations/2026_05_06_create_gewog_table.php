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
        Schema::create('gewogs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('dzongkhag_id');
            $table->string('name', 100);
            $table->string('code', 20);
            $table->text('coverage_areas')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('dzongkhag_id')
                ->references('id')
                ->on('dzongkhags')
                ->cascadeOnDelete();

            // Unique constraint per dzongkhag
            $table->unique(['dzongkhag_id', 'code']);
            $table->index(['dzongkhag_id', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gewogs');
    }
};
