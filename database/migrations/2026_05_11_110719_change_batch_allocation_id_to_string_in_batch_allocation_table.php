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
        // Modify column to CHAR(6)
        DB::statement('ALTER TABLE batch_allocation MODIFY batch_allocation_id CHAR(6) NOT NULL');

        // Generate random 6-char IDs for existing rows
        $allocs = DB::table('batch_allocation')->get();
        foreach ($allocs as $alloc) {
            $newId = strtoupper(Illuminate\Support\Str::random(6));
            // Ensure uniqueness
            while (DB::table('batch_allocation')->where('batch_allocation_id', $newId)->exists()) {
                $newId = strtoupper(Illuminate\Support\Str::random(6));
            }

            DB::table('batch_allocation')->where('batch_allocation_id', $alloc->batch_allocation_id)->update(['batch_allocation_id' => $newId]);
        }
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE batch_allocation MODIFY batch_allocation_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT');
    }
};
