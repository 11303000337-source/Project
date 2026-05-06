<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            if (!Schema::hasColumn('reviews', 'moderation_status')) {
                $table->enum('moderation_status', ['pending', 'approved', 'rejected', 'flagged'])
                    ->default('pending')
                    ->after('comment');
            }

            if (!Schema::hasColumn('reviews', 'moderation_priority')) {
                $table->unsignedTinyInteger('moderation_priority')->default(3)->after('moderation_status');
            }

            if (!Schema::hasColumn('reviews', 'auto_approved')) {
                $table->boolean('auto_approved')->default(false)->after('moderation_priority');
            }

            if (!Schema::hasColumn('reviews', 'is_flagged')) {
                $table->boolean('is_flagged')->default(false)->after('auto_approved');
            }

            if (!Schema::hasColumn('reviews', 'is_reported')) {
                $table->boolean('is_reported')->default(false)->after('is_flagged');
            }

            if (!Schema::hasColumn('reviews', 'report_count')) {
                $table->unsignedInteger('report_count')->default(0)->after('is_reported');
            }

            if (!Schema::hasColumn('reviews', 'is_verified_buyer')) {
                $table->boolean('is_verified_buyer')->default(false)->after('report_count');
            }

            if (!Schema::hasColumn('reviews', 'moderation_reason')) {
                $table->string('moderation_reason', 255)->nullable()->after('is_verified_buyer');
            }

            if (!Schema::hasColumn('reviews', 'moderated_by_admin_id')) {
                $table->unsignedBigInteger('moderated_by_admin_id')->nullable()->after('moderation_reason');
            }

            if (!Schema::hasColumn('reviews', 'moderated_at')) {
                $table->timestamp('moderated_at')->nullable()->after('moderated_by_admin_id');
            }
        });

        Schema::table('reviews', function (Blueprint $table) {
            if (!Schema::hasColumn('reviews', 'moderated_by_admin_id')) {
                return;
            }

            try {
                $table->foreign('moderated_by_admin_id')
                    ->references('admin_id')
                    ->on('admins')
                    ->nullOnDelete();
            } catch (\Throwable $e) {
                // Ignore if the FK already exists or DB engine does not support this operation.
            }

            try {
                $table->index(['moderation_status', 'moderation_priority'], 'reviews_moderation_status_priority_idx');
            } catch (\Throwable $e) {
                // Ignore duplicate index creation attempts.
            }

            try {
                $table->index('is_reported', 'reviews_is_reported_idx');
            } catch (\Throwable $e) {
                // Ignore duplicate index creation attempts.
            }
        });
    }

    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            try {
                $table->dropForeign(['moderated_by_admin_id']);
            } catch (\Throwable $e) {
                // Ignore if FK does not exist.
            }

            try {
                $table->dropIndex('reviews_moderation_status_priority_idx');
            } catch (\Throwable $e) {
                // Ignore if index does not exist.
            }

            try {
                $table->dropIndex('reviews_is_reported_idx');
            } catch (\Throwable $e) {
                // Ignore if index does not exist.
            }

            $columns = [
                'moderation_status',
                'moderation_priority',
                'auto_approved',
                'is_flagged',
                'is_reported',
                'report_count',
                'is_verified_buyer',
                'moderation_reason',
                'moderated_by_admin_id',
                'moderated_at',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('reviews', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
