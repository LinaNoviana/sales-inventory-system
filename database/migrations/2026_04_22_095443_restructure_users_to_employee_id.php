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
        // 1. Drop foreign keys that point to users(id)
        Schema::table('customers', function (Blueprint $table) {
            $table->dropForeign(['sales_id']);
        });

        // 2. Add employee_id column to users
        Schema::table('users', function (Blueprint $table) {
            $table->string('employee_id')->nullable()->unique()->after('id');
        });

        // 3. Migrate data in users to generate ADM/SLS IDs
        $users = DB::table('users')->orderBy('id', 'asc')->get();
        $adminCount = 0;
        $salesCount = 0;

        foreach ($users as $user) {
            $prefix = $user->role === 'admin' ? 'ADM' : 'SLS';
            if ($user->role === 'admin') {
                $adminCount++;
                $newId = 'ADM' . str_pad($adminCount, 2, '0', STR_PAD_LEFT);
            } else {
                $salesCount++;
                $newId = 'SLS' . str_pad($salesCount, 2, '0', STR_PAD_LEFT);
            }
            
            DB::table('users')->where('id', $user->id)->update(['employee_id' => $newId]);

            // 4. Update related tables with new string IDs
            
            // Move sales_id -> employee_id in customers
            if (Schema::hasTable('customers')) {
                if (!Schema::hasColumn('customers', 'employee_id')) {
                    Schema::table('customers', function (Blueprint $table) {
                        $table->string('employee_id')->nullable()->after('sales_id');
                    });
                }
                DB::table('customers')->where('sales_id', $user->id)->update(['employee_id' => $newId]);
            }

            // Move user_id -> employee_id in activity_logs
            if (Schema::hasTable('activity_logs')) {
                if (!Schema::hasColumn('activity_logs', 'employee_id')) {
                    Schema::table('activity_logs', function (Blueprint $table) {
                        $table->string('employee_id')->nullable()->after('user_id');
                    });
                }
                DB::table('activity_logs')->where('user_id', $user->id)->update(['employee_id' => $newId]);
            }

            // Move user_id -> employee_id in order_notifications
            if (Schema::hasTable('order_notifications')) {
                if (!Schema::hasColumn('order_notifications', 'employee_id')) {
                    Schema::table('order_notifications', function (Blueprint $table) {
                        $table->string('employee_id')->nullable()->after('user_id');
                    });
                }
                DB::table('order_notifications')->where('user_id', $user->id)->update(['employee_id' => $newId]);
            }
        }

        // 5. Finalize schema changes
        
        // Customers: remove sales_id
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn('sales_id');
        });

        // Activity Logs: remove user_id
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropColumn('user_id');
        });

        // Order Notifications: remove user_id
        Schema::table('order_notifications', function (Blueprint $table) {
            $table->dropColumn('user_id');
        });

        // Sessions: user_id to string
        if (Schema::hasTable('sessions')) {
            Schema::table('sessions', function (Blueprint $table) {
                $table->string('user_id', 255)->nullable()->change();
            });
        }

        // Users: make employee_id primary key
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('id');
            $table->primary('employee_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This is a complex destructive migration, but let's try a basic reverse if possible.
        // In real projects, you might just restore a backup.
        // Let's at least leave it empty or defined to avoid errors.
    }
};
