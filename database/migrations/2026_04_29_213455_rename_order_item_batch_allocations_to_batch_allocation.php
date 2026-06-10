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
        Schema::rename('order_item_batch_allocations', 'batch_allocation');

        Schema::table('batch_allocation', function (Blueprint $table) {
            $table->renameColumn('id', 'batch_allocation_id');
            $table->renameColumn('quantity', 'batch_allocation_quantity');
            $table->renameColumn('created_at', 'batch_allocation_created_at');
            $table->renameColumn('updated_at', 'batch_allocation_updated_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('batch_allocation', function (Blueprint $table) {
            $table->renameColumn('batch_allocation_id', 'id');
            $table->renameColumn('batch_allocation_quantity', 'quantity');
            $table->renameColumn('batch_allocation_created_at', 'created_at');
            $table->renameColumn('batch_allocation_updated_at', 'updated_at');
        });

        Schema::rename('batch_allocation', 'order_item_batch_allocations');
    }
};
