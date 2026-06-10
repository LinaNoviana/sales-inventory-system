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
        Schema::table('product_batch', function (Blueprint $table) {
            $table->string('product_name')->nullable()->after('product_id');
        });

        // Backfill data
        \Illuminate\Support\Facades\DB::statement("
            UPDATE product_batch
            INNER JOIN products ON product_batch.product_id = products.product_id
            SET product_batch.product_name = products.product_name
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_batch', function (Blueprint $table) {
            $table->dropColumn('product_name');
        });
    }
};
