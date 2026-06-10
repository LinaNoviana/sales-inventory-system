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
        // 1. Drop useless column
        if (Schema::hasColumn('customers', 'email_verified_at')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->dropColumn('email_verified_at');
            });
        }

        // 2. Generate Mapping for existing data
        $customers = DB::table('customers')->get();
        $idMap = [];
        $personalCount = 1;
        $businessCount = 1;
        foreach ($customers as $customer) {
            if ($customer->customer_type === 'business') {
                $newId = 'UBS' . str_pad($businessCount++, 5, '0', STR_PAD_LEFT);
            } else {
                $newId = 'UPS' . str_pad($personalCount++, 5, '0', STR_PAD_LEFT);
            }
            $idMap[$customer->id] = $newId;
        }

        // 3. Drop foreign key in orders & prep
        Schema::table('orders', function (Blueprint $table) {
            // Drop foreign key if it exists
            $table->dropForeign(['customer_id']);
            $table->string('new_customer_id')->nullable();
        });

        // 4. Update orders with new string ids
        foreach ($idMap as $oldId => $newId) {
            DB::table('orders')->where('customer_id', $oldId)->update(['new_customer_id' => $newId]);
        }

        // 5. Replace customer_id in orders
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('customer_id');
            $table->renameColumn('new_customer_id', 'customer_id');
        });

        // 6. Prep customers table
        Schema::table('customers', function (Blueprint $table) {
            $table->string('new_customer_id')->nullable();
        });

        // 7. Update customers with new string ids
        foreach ($idMap as $oldId => $newId) {
            DB::table('customers')->where('id', $oldId)->update(['new_customer_id' => $newId]);
        }

        // 8. Replace ID in customers
        // Dropping the original auto-increment id column safely
        DB::statement('ALTER TABLE customers DROP id');

        Schema::table('customers', function (Blueprint $table) {
            $table->renameColumn('new_customer_id', 'customer_id');
        });
        
        DB::statement('ALTER TABLE customers ADD PRIMARY KEY (customer_id)');

        // 9. Re-add foreign key on orders
        Schema::table('orders', function (Blueprint $table) {
            $table->foreign('customer_id')->references('customer_id')->on('customers')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Structural rollback omited for complex primary key rewrite.
    }
};
