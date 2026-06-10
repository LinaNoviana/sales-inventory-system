<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Drop foreign keys that reference orders.order_number
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropForeign(['order_id']);
        });

        Schema::table('order_trackings', function (Blueprint $table) {
            $table->dropForeign(['order_id']);
        });

        // 2. Rename column in orders table
        Schema::table('orders', function (Blueprint $table) {
            $table->renameColumn('order_number', 'order_id');
        });

        // 3. Recreate foreign keys referencing orders.order_id
        Schema::table('order_items', function (Blueprint $table) {
            $table->foreign('order_id')
                  ->references('order_id')
                  ->on('orders')
                  ->onDelete('cascade');
        });

        Schema::table('order_trackings', function (Blueprint $table) {
            $table->foreign('order_id')
                  ->references('order_id')
                  ->on('orders')
                  ->onDelete('cascade');
        });
        
        // 4. Update activity_logs model_id (stored as string)
        // Since model_id stores the value, and the value hasn't changed (just the column name),
        // we don't need to update the data, but we might want to update any logs that specifically
        // mention 'order_number' in their description or before/after state if necessary.
        // For now, the column value equality remains intact.
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropForeign(['order_id']);
        });

        Schema::table('order_trackings', function (Blueprint $table) {
            $table->dropForeign(['order_id']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->renameColumn('order_id', 'order_number');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->foreign('order_id')
                  ->references('order_number')
                  ->on('orders')
                  ->onDelete('cascade');
        });

        Schema::table('order_trackings', function (Blueprint $table) {
            $table->foreign('order_id')
                  ->references('order_number')
                  ->on('orders')
                  ->onDelete('cascade');
        });
    }
};
