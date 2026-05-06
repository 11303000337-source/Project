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
        // Seller availability dates table
        Schema::create('seller_availability', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('seller_id');
            $table->date('date');
            $table->boolean('is_available')->default(true);
            $table->timestamps();
            
            $table->foreign('seller_id')->references('sellers_id')->on('sellers')->onDelete('cascade');
            $table->unique(['seller_id', 'date']);
            $table->index(['seller_id', 'date']);
        });

        // Seller time slots table
        Schema::create('seller_timeslots', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('seller_id');
            $table->date('date');
            $table->string('time'); // e.g., "09:00 - 10:00"
            $table->integer('availability')->default(5); // number of slots available
            $table->boolean('available')->default(true);
            $table->timestamps();
            
            $table->foreign('seller_id')->references('sellers_id')->on('sellers')->onDelete('cascade');
            $table->unique(['seller_id', 'date', 'time']);
            $table->index(['seller_id', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seller_timeslots');
        Schema::dropIfExists('seller_availability');
    }
};
