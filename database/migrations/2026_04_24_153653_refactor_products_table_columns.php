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
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'name')) $table->renameColumn('name', 'product_name');
            if (Schema::hasColumn('products', 'description')) $table->renameColumn('description', 'product_description');
            if (Schema::hasColumn('products', 'variant')) $table->renameColumn('variant', 'product_variant');
            if (Schema::hasColumn('products', 'variant_prices')) $table->renameColumn('variant_prices', 'product_variant_prices');
            if (Schema::hasColumn('products', 'images')) $table->renameColumn('images', 'product_images');
            if (Schema::hasColumn('products', 'created_at')) $table->renameColumn('created_at', 'product_created_at');
            if (Schema::hasColumn('products', 'updated_at')) $table->renameColumn('updated_at', 'product_updated_at');

            if (Schema::hasColumn('products', 'qty')) $table->dropColumn('qty');
            if (Schema::hasColumn('products', 'img')) $table->dropColumn('img');
            
            if (!Schema::hasColumn('products', 'product_batch_id')) {
                $table->string('product_batch_id')->nullable()->after('product_id');
            }
        });

        // Handle enum separately to avoid default value quoting issues
        if (Schema::hasColumn('products', 'stock_status')) {
            DB::statement("ALTER TABLE products CHANGE stock_status product_stock_status ENUM('In Stock', 'Low Stock', 'Out of stock') NOT NULL DEFAULT 'Out of stock'");
        }
        
        Schema::table('products', function (Blueprint $table) {
            // Check if foreign key already exists? Usually safe to try or check.
            try {
                $table->foreign('product_batch_id')->references('product_batch_id')->on('product_batch')->onDelete('set null');
            } catch (\Exception $e) {}
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            try { $table->dropForeign(['product_batch_id']); } catch (\Exception $e) {}
            if (Schema::hasColumn('products', 'product_batch_id')) $table->dropColumn('product_batch_id');

            if (Schema::hasColumn('products', 'product_name')) $table->renameColumn('product_name', 'name');
            if (Schema::hasColumn('products', 'product_description')) $table->renameColumn('product_description', 'description');
            if (Schema::hasColumn('products', 'product_variant')) $table->renameColumn('product_variant', 'variant');
            if (Schema::hasColumn('products', 'product_variant_prices')) $table->renameColumn('product_variant_prices', 'variant_prices');
            if (Schema::hasColumn('products', 'product_images')) $table->renameColumn('product_images', 'images');
            if (Schema::hasColumn('products', 'product_created_at')) $table->renameColumn('product_created_at', 'created_at');
            if (Schema::hasColumn('products', 'product_updated_at')) $table->renameColumn('product_updated_at', 'updated_at');

            if (!Schema::hasColumn('products', 'qty')) $table->integer('qty')->default(0);
            if (!Schema::hasColumn('products', 'img')) $table->string('img')->nullable();
        });

        if (Schema::hasColumn('products', 'product_stock_status')) {
            DB::statement("ALTER TABLE products CHANGE product_stock_status stock_status ENUM('In Stock', 'Low Stock', 'Out of stock') NOT NULL DEFAULT 'Out of stock'");
        }
    }
};
