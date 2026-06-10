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
        Schema::table('product_batch', function (Blueprint $table) {
            $table->renameColumn('product_stock_in', 'product_batch_stock_in');
            $table->renameColumn('product_stock_remaining', 'product_batch_stock_remaining');
            $table->renameColumn('product_expired_date', 'product_batch_expired_date');
            $table->renameColumn('product_created_at', 'product_batch_created_at');
            $table->renameColumn('product_updated_at', 'product_batch_updated_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_batch', function (Blueprint $table) {
            $table->renameColumn('product_batch_stock_in', 'product_stock_in');
            $table->renameColumn('product_batch_stock_remaining', 'product_stock_remaining');
            $table->renameColumn('product_batch_expired_date', 'product_expired_date');
            $table->renameColumn('product_batch_created_at', 'product_created_at');
            $table->renameColumn('product_batch_updated_at', 'product_updated_at');
        });
    }
};
