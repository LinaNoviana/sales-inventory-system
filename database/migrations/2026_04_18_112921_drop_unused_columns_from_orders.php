<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Drop columns from orders that are no longer used in the application:
     * - rejection_reason   : approval/rejection flow was removed
     * - approval_status    : approval flow was removed; all orders auto-approved
     * - tracking_number    : replaced by dedicated order_trackings table
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'rejection_reason')) {
                $table->dropColumn('rejection_reason');
            }
            if (Schema::hasColumn('orders', 'approval_status')) {
                $table->dropColumn('approval_status');
            }
            if (Schema::hasColumn('orders', 'tracking_number')) {
                $table->dropColumn('tracking_number');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->text('rejection_reason')->nullable()->after('cancel_reason');
            $table->enum('approval_status', ['pending_approval', 'approved', 'rejected'])
                  ->default('approved')->after('notes');
            $table->string('tracking_number')->nullable()->after('notes');
        });
    }
};
