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
        // 1. Drop Foreign Key first
        $hasForeignKey = collect(DB::select("
            SELECT CONSTRAINT_NAME 
            FROM information_schema.KEY_COLUMN_USAGE 
            WHERE TABLE_NAME = 'order_item_batch_allocations' 
            AND CONSTRAINT_NAME = 'order_item_batch_allocations_product_batch_id_foreign'
            AND TABLE_SCHEMA = DATABASE()
        "))->isNotEmpty();

        if ($hasForeignKey) {
            Schema::table('order_item_batch_allocations', function (Blueprint $table) {
                $table->dropForeign(['product_batch_id']);
            });
        }

        // 2. Rename Table
        if (Schema::hasTable('product_batches')) {
            Schema::rename('product_batches', 'product_batch');
        }

        // 3. Rename Columns
        Schema::table('product_batch', function (Blueprint $table) {
            if (Schema::hasColumn('product_batch', 'batch_id')) {
                $table->renameColumn('batch_id', 'product_batch_id');
            }
            if (Schema::hasColumn('product_batch', 'stock_in')) {
                $table->renameColumn('stock_in', 'product_stock_in');
            }
            if (Schema::hasColumn('product_batch', 'stock_remaining')) {
                $table->renameColumn('stock_remaining', 'product_stock_remaining');
            }
            if (Schema::hasColumn('product_batch', 'expired_date')) {
                $table->renameColumn('expired_date', 'product_expired_date');
            }
            if (Schema::hasColumn('product_batch', 'created_at')) {
                $table->renameColumn('created_at', 'product_created_at');
            }
            if (Schema::hasColumn('product_batch', 'updated_at')) {
                $table->renameColumn('updated_at', 'product_updated_at');
            }
        });

        // 4. Change product_batch_id type in product_batch
        Schema::table('product_batch', function (Blueprint $table) {
            $table->string('product_batch_id', 255)->change();
        });

        // 5. Change product_batch_id type in order_item_batch_allocations
        Schema::table('order_item_batch_allocations', function (Blueprint $table) {
            $table->string('product_batch_id', 255)->change();
        });

        // 6. Update existing IDs to ST prefix in BOTH tables
        $batches = DB::table('product_batch')->get();
        foreach ($batches as $batch) {
            if (!str_starts_with($batch->product_batch_id, 'ST')) {
                $newId = 'ST' . str_pad($batch->product_batch_id, 3, '0', STR_PAD_LEFT);
                
                DB::table('order_item_batch_allocations')
                    ->where('product_batch_id', $batch->product_batch_id)
                    ->update(['product_batch_id' => $newId]);

                DB::table('product_batch')
                    ->where('product_batch_id', $batch->product_batch_id)
                    ->update(['product_batch_id' => $newId]);
            }
        }

        // 7. Re-add Foreign Key
        Schema::table('order_item_batch_allocations', function (Blueprint $table) {
            try {
                $table->foreign('product_batch_id')
                    ->references('product_batch_id')
                    ->on('product_batch')
                    ->onDelete('cascade');
            } catch (\Exception $e) {
                // Might already exist
            }
        });
    }

    public function down(): void
    {
        Schema::table('order_item_batch_allocations', function (Blueprint $table) {
            try {
                $table->dropForeign(['product_batch_id']);
            } catch (\Exception $e) {}
        });

        if (Schema::hasTable('product_batch')) {
            Schema::table('product_batch', function (Blueprint $table) {
                if (Schema::hasColumn('product_batch', 'product_batch_id')) {
                    $table->renameColumn('product_batch_id', 'batch_id');
                }
                if (Schema::hasColumn('product_batch', 'product_stock_in')) {
                    $table->renameColumn('product_stock_in', 'stock_in');
                }
                if (Schema::hasColumn('product_batch', 'product_stock_remaining')) {
                    $table->renameColumn('product_stock_remaining', 'stock_remaining');
                }
                if (Schema::hasColumn('product_batch', 'product_expired_date')) {
                    $table->renameColumn('product_expired_date', 'expired_date');
                }
                if (Schema::hasColumn('product_batch', 'product_created_at')) {
                    $table->renameColumn('product_created_at', 'created_at');
                }
                if (Schema::hasColumn('product_batch', 'product_updated_at')) {
                    $table->renameColumn('product_updated_at', 'updated_at');
                }
            });
            
            Schema::table('product_batch', function (Blueprint $table) {
                 $table->bigIncrements('batch_id')->change();
            });

            Schema::rename('product_batch', 'product_batches');
        }

        Schema::table('order_item_batch_allocations', function (Blueprint $table) {
            $table->unsignedBigInteger('product_batch_id')->change();
            try {
                $table->foreign('product_batch_id')
                      ->references('batch_id')
                      ->on('product_batches')
                      ->onDelete('cascade');
            } catch (\Exception $e) {}
        });
    }
};
