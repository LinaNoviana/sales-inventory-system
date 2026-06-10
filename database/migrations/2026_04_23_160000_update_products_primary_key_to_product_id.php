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
        // 1. Fill missing product_codes if any
        $productsWithNullCode = DB::table('products')->whereNull('product_code')->get();
        foreach ($productsWithNullCode as $index => $product) {
            $code = 'PRD' . str_pad($index + 1, 5, '0', STR_PAD_LEFT);
            DB::table('products')->where('id', $product->id)->update(['product_code' => $code]);
        }

        // 2. Drop Foreign Keys
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
        });

        Schema::table('product_batches', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
        });

        // 3. Add temporary string columns for product_id
        Schema::table('order_items', function (Blueprint $table) {
            $table->string('new_product_id')->after('product_id')->nullable();
        });

        Schema::table('product_batches', function (Blueprint $table) {
            $table->string('new_product_id')->after('product_id')->nullable();
        });

        // 4. Migrate data to new columns
        DB::statement("UPDATE order_items JOIN products ON order_items.product_id = products.id SET order_items.new_product_id = products.product_code");
        DB::statement("UPDATE product_batches JOIN products ON product_batches.product_id = products.id SET product_batches.new_product_id = products.product_code");

        // 5. Modify products table
        Schema::table('products', function (Blueprint $table) {
            // First, make product_code non-nullable
            $table->string('product_code')->nullable(false)->change();
            
            // Drop the old primary key
            $table->dropColumn('id');
            
            // Rename product_code to product_id
            $table->renameColumn('product_code', 'product_id');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->primary('product_id');
        });

        // 6. Finalize order_items and product_batches
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn('product_id');
        });
        Schema::table('order_items', function (Blueprint $table) {
            $table->renameColumn('new_product_id', 'product_id');
        });

        Schema::table('product_batches', function (Blueprint $table) {
            $table->dropColumn('product_id');
        });
        Schema::table('product_batches', function (Blueprint $table) {
            $table->renameColumn('new_product_id', 'product_id');
        });

        // 7. Re-add Foreign Keys
        Schema::table('order_items', function (Blueprint $table) {
            $table->foreign('product_id')->references('product_id')->on('products')->onDelete('cascade');
        });

        Schema::table('product_batches', function (Blueprint $table) {
            $table->foreign('product_id')->references('product_id')->on('products')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reversing this would be complex and likely unnecessary for this specific task, 
        // but for completeness, we would need to reverse all steps above.
    }
};
