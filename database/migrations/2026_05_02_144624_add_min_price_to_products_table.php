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
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'product_min_price')) {
                $table->decimal('product_min_price', 15, 2)->default(0)->after('product_total_stock');
            }
        });

        // Backfill data
        $products = \Illuminate\Support\Facades\DB::table('products')->get();
        foreach ($products as $product) {
            $prices = json_decode($product->product_variant_prices, true);
            $minPrice = (is_array($prices) && count($prices) > 0) ? min($prices) : 0;
            
            \Illuminate\Support\Facades\DB::table('products')
                ->where('product_id', $product->product_id)
                ->update(['product_min_price' => $minPrice]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'product_min_price')) {
                $table->dropColumn('product_min_price');
            }
        });
    }
};
