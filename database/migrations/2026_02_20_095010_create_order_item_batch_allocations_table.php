<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('order_item_batch_allocations')) {
            Schema::create('order_item_batch_allocations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('order_item_id')->constrained('order_items')->onDelete('cascade');
                $table->foreignId('product_batch_id')->constrained('product_batches')->onDelete('cascade');
                $table->integer('quantity');
                $table->timestamps();

                $table->index(['order_item_id', 'product_batch_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('order_item_batch_allocations');
    }
};
