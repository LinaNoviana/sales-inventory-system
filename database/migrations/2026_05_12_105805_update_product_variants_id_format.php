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
        $variants = DB::table('product_variants')->orderBy('created_at', 'asc')->get();
        
        $counter = 1;
        foreach ($variants as $variant) {
            $newId = 'PV' . str_pad($counter, 4, '0', STR_PAD_LEFT);
            
            DB::table('product_variants')
                ->where('product_variant_id', $variant->product_variant_id)
                ->update(['product_variant_id' => $newId]);
                
            $counter++;
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No easy way to reverse to random IDs, but we can leave them as is 
        // or just accept that PV format is the new standard.
    }
};
