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
        Schema::table('order_items', function (Blueprint $table) {
            $table->string('product_variant')->nullable()->after('product_name');
            $table->string('order_items_size')->nullable()->after('product_variant');
        });

        // Backfill existing data
        $items = DB::table('order_items')->get();
        foreach ($items as $item) {
            $parts = explode(' - ', $item->product_name);
            
            $newName = $parts[0] ?? $item->product_name;
            $variant = $parts[1] ?? null;
            $size = $parts[2] ?? null;

            // If there's only 2 parts, check if the second part is a size (contains gr/kg/g)
            if (count($parts) === 2 && preg_match('/[0-9]+(kg|gr|g)$/i', $parts[1])) {
                $variant = null;
                $size = $parts[1];
            }

            DB::table('order_items')->where('order_items_id', $item->order_items_id)->update([
                'product_name' => $newName,
                'product_variant' => $variant,
                'order_items_size' => $size
            ]);
        }
    }

    public function down(): void
    {
        // To reverse, we might want to recombine them, but usually we just drop columns
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn(['product_variant', 'order_items_size']);
        });
    }
};
