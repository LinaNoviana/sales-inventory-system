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
        // 1. Drop foreign keys if they exist
        Schema::table('order_items', function (Blueprint $table) {
            if ($this->hasForeignKey('order_items', 'order_items_order_id_foreign')) {
                $table->dropForeign(['order_id']);
            }
        });
        Schema::table('order_trackings', function (Blueprint $table) {
            if ($this->hasForeignKey('order_trackings', 'order_trackings_order_id_foreign')) {
                $table->dropForeign(['order_id']);
            }
        });
        Schema::table('order_notifications', function (Blueprint $table) {
            if ($this->hasForeignKey('order_notifications', 'order_notifications_order_id_foreign')) {
                $table->dropForeign(['order_id']);
            }
        });

        // 2. Add temporary columns if they don't exist
        $tables = ['order_items', 'order_trackings', 'order_notifications'];
        foreach ($tables as $t) {
            if (Schema::hasColumn($t, 'order_id') && !Schema::hasColumn($t, 'new_order_id')) {
                Schema::table($t, function (Blueprint $table) use ($t) {
                    $table->string('new_order_id')->after('order_id')->nullable();
                });
            }
        }

        // 3. Migrate data ONLY if orders.id still exists
        if (Schema::hasColumn('orders', 'id')) {
            DB::table('order_items')
                ->join('orders', 'order_items.order_id', '=', 'orders.id')
                ->whereNull('order_items.new_order_id')
                ->update(['order_items.new_order_id' => DB::raw('orders.order_number')]);

            DB::table('order_trackings')
                ->join('orders', 'order_trackings.order_id', '=', 'orders.id')
                ->whereNull('order_trackings.new_order_id')
                ->update(['order_trackings.new_order_id' => DB::raw('orders.order_number')]);

            DB::table('order_notifications')
                ->join('orders', 'order_notifications.order_id', '=', 'orders.id')
                ->whereNull('order_notifications.new_order_id')
                ->update(['order_notifications.new_order_id' => DB::raw('orders.order_number')]);

            if (Schema::hasTable('activity_logs')) {
                if (!Schema::hasColumn('activity_logs', 'new_model_id')) {
                    Schema::table('activity_logs', function (Blueprint $table) {
                        $table->string('new_model_id')->after('model_id')->nullable();
                    });
                }
                
                DB::table('activity_logs')
                    ->join('orders', 'activity_logs.model_id', '=', 'orders.id')
                    ->where('activity_logs.model_type', 'LIKE', '%Order')
                    ->whereNull('activity_logs.new_model_id')
                    ->update(['activity_logs.new_model_id' => DB::raw('orders.order_number')]);
                    
                DB::table('activity_logs')
                    ->whereNull('new_model_id')
                    ->update(['new_model_id' => DB::raw('CAST(model_id AS CHAR)')]);
            }
        }

        // 4. Refactor orders table
        if (Schema::hasColumn('orders', 'id')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->bigInteger('id')->change(); // Remove auto_increment
            });
            Schema::table('orders', function (Blueprint $table) {
                $table->dropPrimary(); 
                $table->dropColumn('id');
            });
        }
        
        // Ensure primary key is set
        // In MySQL, we might need to drop the unique index if it has same name or exists
        try {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropUnique('orders_order_number_unique');
            });
        } catch (\Exception $e) { /* ignore if not exists */ }

        try {
            Schema::table('orders', function (Blueprint $table) {
                $table->primary('order_number');
            });
        } catch (\Exception $e) { /* ignore if already PK */ }

        // 5. Clean up related tables
        foreach ($tables as $t) {
            if (Schema::hasColumn($t, 'new_order_id')) {
                Schema::table($t, function (Blueprint $table) use ($t) {
                    if (Schema::hasColumn($t, 'order_id')) {
                        $table->dropColumn('order_id');
                    }
                    $table->renameColumn('new_order_id', 'order_id');
                });
            }
        }
        
        if (Schema::hasTable('activity_logs') && Schema::hasColumn('activity_logs', 'new_model_id')) {
            Schema::table('activity_logs', function (Blueprint $table) {
                if (Schema::hasColumn('activity_logs', 'model_id')) {
                    $table->dropColumn('model_id');
                }
                $table->renameColumn('new_model_id', 'model_id');
            });
        }

        // 6. Re-establish foreign keys
        Schema::table('order_items', function (Blueprint $table) {
            $table->foreign('order_id')->references('order_number')->on('orders')->onDelete('cascade');
        });
        Schema::table('order_trackings', function (Blueprint $table) {
            $table->foreign('order_id')->references('order_number')->on('orders')->onDelete('cascade');
        });
    }

    private function hasForeignKey($table, $keyName): bool
    {
        $foreignKeys = Schema::getForeignKeys($table);
        foreach ($foreignKeys as $fk) {
            if ($fk['name'] === $keyName) return true;
        }
        return false;
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This is complex and essentially the reverse of up()
        // For skripsi/dev purposes, we might skip full down() logic if not strictly required,
        // but it's better to have it if possible. 
        // Given the destructive nature, a full down() is risky without a clean state.
    }
};
