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
        Schema::table('order_items', function (Blueprint $table) {
            $table->renameColumn('id', 'order_items_id');
            $table->string('product_name')->nullable()->after('product_id');
            $table->renameColumn('quantity', 'order_items_quantity');
            $table->renameColumn('price', 'order_items_price');
            $table->renameColumn('subtotal', 'order_items_subtotal');
            $table->renameColumn('created_at', 'order_items_created_at');
            $table->renameColumn('updated_at', 'order_items_updated_at');
        });

        // Backfill product_name
        DB::statement("UPDATE order_items oi JOIN products p ON oi.product_id = p.product_id SET oi.product_name = p.product_name");
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->renameColumn('order_items_id', 'id');
            $table->dropColumn('product_name');
            $table->renameColumn('order_items_quantity', 'quantity');
            $table->renameColumn('order_items_price', 'price');
            $table->renameColumn('order_items_subtotal', 'subtotal');
            $table->renameColumn('order_items_created_at', 'created_at');
            $table->renameColumn('order_items_updated_at', 'updated_at');
        });
    }
};
