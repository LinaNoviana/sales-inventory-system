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
        // 1. Drop foreign key constraint on orders
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['tracking_id']);
        });

        // 2. Rename trackings table to delivery
        Schema::rename('trackings', 'delivery');

        // 3. Rename columns in delivery table
        Schema::table('delivery', function (Blueprint $table) {
            $table->renameColumn('tracking_id', 'delivery_id');
            $table->renameColumn('tracking_status', 'delivery_status');
            $table->renameColumn('tracking_location', 'delivery_location');
            $table->renameColumn('tracking_note', 'delivery_note');
            $table->renameColumn('tracking_created_at', 'delivery_created_at');
            $table->renameColumn('tracking_updated_at', 'delivery_updated_at');
        });

        // 4. Rename columns in orders table
        Schema::table('orders', function (Blueprint $table) {
            $table->renameColumn('tracking_id', 'delivery_id');
            $table->renameColumn('tracking_status', 'delivery_status');
        });

        // 5. Add new foreign key constraint on orders
        Schema::table('orders', function (Blueprint $table) {
            $table->foreign('delivery_id')->references('delivery_id')->on('delivery')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 1. Drop foreign key constraint on orders
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['delivery_id']);
        });

        // 2. Rename columns in orders table back to tracking
        Schema::table('orders', function (Blueprint $table) {
            $table->renameColumn('delivery_id', 'tracking_id');
            $table->renameColumn('delivery_status', 'tracking_status');
        });

        // 3. Rename columns in delivery table back to tracking
        Schema::table('delivery', function (Blueprint $table) {
            $table->renameColumn('delivery_id', 'tracking_id');
            $table->renameColumn('delivery_status', 'tracking_status');
            $table->renameColumn('delivery_location', 'tracking_location');
            $table->renameColumn('delivery_note', 'tracking_note');
            $table->renameColumn('delivery_created_at', 'tracking_created_at');
            $table->renameColumn('delivery_updated_at', 'tracking_updated_at');
        });

        // 4. Rename delivery table back to trackings
        Schema::rename('delivery', 'trackings');

        // 5. Add foreign key constraint back to orders
        Schema::table('orders', function (Blueprint $table) {
            $table->foreign('tracking_id')->references('tracking_id')->on('trackings')->onDelete('set null');
        });
    }
};
