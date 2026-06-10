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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('product_code')->unique()->nullable();
            $table->string('name');
            $table->string('variant')->nullable();
            $table->string('category')->nullable();
            $table->decimal('price', 15, 2);
            $table->integer('qty')->default(0);
            $table->integer('sale')->default(0)->comment('Discount percentage');
            $table->enum('stock_status', ['In Stock', 'Low Stock', 'Out of stock'])->default('Out of stock');
            $table->string('img')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
