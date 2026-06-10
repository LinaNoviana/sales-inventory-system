<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Drop FK from orders.tracking_id
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['tracking_id']);
        });

        // 2. Change trackings.tracking_id from bigint PK to char(6) PK
        //    Also change orders.tracking_id to char(6)
        DB::statement('ALTER TABLE trackings MODIFY tracking_id CHAR(6) NOT NULL');
        DB::statement('ALTER TABLE orders MODIFY tracking_id CHAR(6) NULL');

        // 3. Generate random 6-char IDs for existing tracking rows
        $trackings = DB::table('trackings')->get();
        $usedIds = [];
        foreach ($trackings as $t) {
            do {
                $newId = strtoupper(Str::random(6));
            } while (in_array($newId, $usedIds));
            $usedIds[] = $newId;

            // Update orders that reference this old tracking_id first
            DB::table('orders')->where('tracking_id', $t->tracking_id)->update(['tracking_id' => $newId]);
            DB::table('trackings')->where('tracking_id', $t->tracking_id)->update(['tracking_id' => $newId]);
        }

        // 4. Restore FK
        Schema::table('orders', function (Blueprint $table) {
            $table->foreign('tracking_id')->references('tracking_id')->on('trackings')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['tracking_id']);
        });

        DB::statement('ALTER TABLE trackings MODIFY tracking_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT');
        DB::statement('ALTER TABLE orders MODIFY tracking_id BIGINT UNSIGNED NULL');

        Schema::table('orders', function (Blueprint $table) {
            $table->foreign('tracking_id')->references('tracking_id')->on('trackings')->onDelete('set null');
        });
    }
};
