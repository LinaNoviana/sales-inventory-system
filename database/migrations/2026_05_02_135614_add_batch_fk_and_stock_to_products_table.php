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
            if (!Schema::hasColumn('products', 'product_batch_id')) {
                $table->string('product_batch_id')->nullable()->after('product_id');
            }
            
            // Ensure the foreign key is set correctly
            try {
                $table->dropForeign(['product_batch_id']);
            } catch (\Exception $e) {}

            $table->foreign('product_batch_id')
                  ->references('product_batch_id')
                  ->on('product_batch')
                  ->onDelete('set null');

            if (!Schema::hasColumn('products', 'product_batch_stock_remaining')) {
                $table->integer('product_batch_stock_remaining')->default(0)->after('product_batch_id');
            }
        });

        // Backfill data from product_batch
        $products = \Illuminate\Support\Facades\DB::table('products')->whereNotNull('product_batch_id')->get();
        foreach ($products as $product) {
            $batch = \Illuminate\Support\Facades\DB::table('product_batch')->where('product_batch_id', $product->product_batch_id)->first();
            if ($batch) {
                \Illuminate\Support\Facades\DB::table('products')->where('product_id', $product->product_id)->update([
                    'product_batch_stock_remaining' => $batch->product_batch_stock_remaining
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            try {
                $table->dropForeign(['product_batch_id']);
            } catch (\Exception $e) {}
            
            if (Schema::hasColumn('products', 'product_batch_stock_remaining')) {
                $table->dropColumn('product_batch_stock_remaining');
            }
        });
    }
};
