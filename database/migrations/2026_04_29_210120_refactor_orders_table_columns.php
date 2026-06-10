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
        // Add columns
        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedBigInteger('tracking_id')->nullable()->after('payment_id');
            $table->string('customer_name')->nullable()->after('customer_id');
            $table->string('payment_status')->nullable()->after('payment_id');
            $table->string('tracking_status')->nullable()->after('tracking_id');
            
            $table->renameColumn('source', 'order_source');
            $table->renameColumn('subtotal', 'order_subtotal');
            $table->renameColumn('tax', 'order_tax');
            $table->renameColumn('shipping', 'order_shipping_fee');
            $table->renameColumn('total', 'order_total');
            $table->renameColumn('notes', 'order_notes');
            $table->renameColumn('cancel_reason', 'order_cancel_reason');
            $table->renameColumn('created_at', 'order_created_at');
            $table->renameColumn('updated_at', 'order_updated_at');
        });

        // Rename enum using raw SQL to avoid Laravel schema builder issues
        DB::statement("ALTER TABLE orders CHANGE status order_status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') NOT NULL DEFAULT 'pending'");

        // Backfill data
        DB::statement("UPDATE orders o JOIN customers c ON o.customer_id = c.customer_id SET o.customer_name = c.customer_name");
        DB::statement("UPDATE orders o JOIN payments p ON o.payment_id = p.payment_id SET o.payment_status = p.payment_status");
        // Backfill tracking info (take the latest tracking record for each order)
        DB::statement("UPDATE orders o JOIN (
            SELECT order_id, tracking_id, tracking_status 
            FROM trackings 
            WHERE (order_id, tracking_created_at) IN (
                SELECT order_id, MAX(tracking_created_at) FROM trackings GROUP BY order_id
            )
        ) t ON o.order_id = t.order_id 
        SET o.tracking_id = t.tracking_id, o.tracking_status = t.tracking_status");
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['tracking_id', 'customer_name', 'payment_status', 'tracking_status']);
            
            $table->renameColumn('order_source', 'source');
            $table->renameColumn('order_subtotal', 'subtotal');
            $table->renameColumn('order_tax', 'tax');
            $table->renameColumn('order_shipping_fee', 'shipping');
            $table->renameColumn('order_total', 'total');
            $table->renameColumn('order_notes', 'notes');
            $table->renameColumn('order_cancel_reason', 'cancel_reason');
            $table->renameColumn('order_created_at', 'created_at');
            $table->renameColumn('order_updated_at', 'updated_at');
        });

        DB::statement("ALTER TABLE orders CHANGE order_status status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') NOT NULL DEFAULT 'pending'");
    }
};
