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
        // 1. Tambah kolom product_variant_id
        Schema::table('order_items', function (Blueprint $table) {
            $table->string('product_variant_id', 50)->nullable()->after('order_id');
        });

        // 2. Migrasi Data: Hubungkan order_items lama ke product_variants
        $orderItems = DB::table('order_items')->get();
        
        foreach ($orderItems as $item) {
            // Cari variant yang cocok berdasarkan product_id, type (product_variant), dan size
            $variant = DB::table('product_variants')
                ->where('product_id', $item->product_id)
                ->where('product_variant_type', $item->product_variant)
                ->where('product_variant_size', $item->order_items_size)
                ->first();

            if ($variant) {
                DB::table('order_items')
                    ->where('order_items_id', $item->order_items_id)
                    ->update(['product_variant_id' => $variant->product_variant_id]);
            }
        }

        // 3. Hapus kolom lama dan tambahkan Foreign Key
        Schema::table('order_items', function (Blueprint $table) {
            // Hapus foreign key lama jika ada
            try {
                $table->dropForeign(['product_id']);
            } catch (\Exception $e) {}

            $table->dropColumn(['product_id', 'product_name', 'product_variant']);
            
            // Set FK baru
            $table->foreign('product_variant_id')
                  ->references('product_variant_id')
                  ->on('product_variants')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropForeign(['product_variant_id']);
            $table->string('product_id')->nullable();
            $table->string('product_name')->nullable();
            $table->string('product_variant')->nullable();
            $table->dropColumn('product_variant_id');
        });
    }
};
