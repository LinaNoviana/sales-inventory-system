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
            // Drop foreign key if it exists
            try {
                $table->dropForeign(['product_batch_id']);
            } catch (\Exception $e) {}

            // Drop columns as requested
            $colsToDrop = ['product_batch_id', 'product_batch', 'product_batch_stock_remaining'];
            foreach ($colsToDrop as $col) {
                if (Schema::hasColumn('products', $col)) {
                    $table->dropColumn($col);
                }
            }

            // Add total stock column
            if (!Schema::hasColumn('products', 'product_total_stock')) {
                $table->integer('product_total_stock')->default(0)->after('product_variant');
            }
        });

        // Backfill total stock from batches
        $products = \Illuminate\Support\Facades\DB::table('products')->get();
        foreach ($products as $product) {
            $totalStock = \Illuminate\Support\Facades\DB::table('product_batch')
                ->where('product_id', $product->product_id)
                ->where(function($query) {
                    $query->whereNull('product_batch_expired_date')
                          ->orWhere('product_batch_expired_date', '>', now()->addDays(30)->startOfDay());
                })
                ->sum('product_batch_stock_remaining');
            
            \Illuminate\Support\Facades\DB::table('products')
                ->where('product_id', $product->product_id)
                ->update(['product_total_stock' => $totalStock]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'product_total_stock')) {
                $table->dropColumn('product_total_stock');
            }
            
            if (!Schema::hasColumn('products', 'product_batch_id')) {
                $table->string('product_batch_id')->nullable()->after('product_id');
            }
        });
    }
};
