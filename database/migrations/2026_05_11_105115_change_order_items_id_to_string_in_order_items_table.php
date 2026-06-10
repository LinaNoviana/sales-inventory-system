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
        // 1. Drop the foreign key constraint from batch_allocation
        Schema::table('batch_allocation', function (Blueprint $table) {
            $table->dropForeign('order_item_batch_allocations_order_item_id_foreign');
        });

        // 2. Modify columns to CHAR(6)
        // We use statement because change() might have issues with PKs and types
        DB::statement('ALTER TABLE order_items MODIFY order_items_id CHAR(6) NOT NULL');
        DB::statement('ALTER TABLE batch_allocation MODIFY order_item_id CHAR(6) NOT NULL');

        // 3. Generate random 6-char IDs for existing rows
        $items = DB::table('order_items')->get();
        foreach ($items as $item) {
            $newId = strtoupper(Illuminate\Support\Str::random(6));
            // Ensure uniqueness
            while (DB::table('order_items')->where('order_items_id', $newId)->exists()) {
                $newId = strtoupper(Illuminate\Support\Str::random(6));
            }

            // Update child table first if needed, but since we already modified the type, we can update both
            DB::table('batch_allocation')->where('order_item_id', $item->order_items_id)->update(['order_item_id' => $newId]);
            DB::table('order_items')->where('order_items_id', $item->order_items_id)->update(['order_items_id' => $newId]);
        }

        // 4. Restore the foreign key constraint
        Schema::table('batch_allocation', function (Blueprint $table) {
            $table->foreign('order_item_id')->references('order_items_id')->on('order_items')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('batch_allocation', function (Blueprint $table) {
            $table->dropForeign(['order_item_id']);
        });

        DB::statement('ALTER TABLE order_items MODIFY order_items_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT');
        DB::statement('ALTER TABLE batch_allocation MODIFY order_item_id BIGINT UNSIGNED NOT NULL');

        Schema::table('batch_allocation', function (Blueprint $table) {
            $table->foreign('order_item_id', 'order_item_batch_allocations_order_item_id_foreign')->references('order_items_id')->on('order_items')->onDelete('cascade');
        });
    }
};
