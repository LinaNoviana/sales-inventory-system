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
        // 1. Add customer_id to orders table
        if (!Schema::hasColumn('orders', 'customer_id')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->foreignId('customer_id')->nullable()->after('user_id')->constrained('customers')->onDelete('set null');
            });
        }

        // 2. Migrate existing customer data
        if (Schema::hasColumn('users', 'role')) {
            $users = DB::table('users')->whereIn('role', ['personal', 'business'])->get();
            foreach ($users as $user) {
            $existingCustomer = DB::table('customers')->where('email', $user->email)->first();
            if ($existingCustomer) {
                $customerId = $existingCustomer->id;
            } else {
                $customerId = DB::table('customers')->insertGetId([
                    'name' => $user->name,
                    'email' => $user->email,
                    'password' => $user->password,
                    'customer_type' => $user->role,
                    'status' => $user->status ?? 'approved',
                    'phone' => $user->phone ?? '0000',
                    'phone_code' => $user->phone_code ?? '+62',
                    'address' => $user->address ?? '-',
                    'country' => $user->country ?? '-',
                    'city' => $user->city ?? '-',
                    'business_name' => $user->business_name ?? null,
                    'npwp_path' => $user->npwp_path ?? null,
                    'photo' => $user->photo ?? null,
                    'sales_id' => $user->sales_id ?? null,
                    'created_at' => $user->created_at,
                    'updated_at' => $user->updated_at,
                ]);
            }

                // 3. Update related orders if user_id still exists
                if (Schema::hasColumn('orders', 'user_id')) {
                    DB::table('orders')->where('user_id', $user->id)->update(['customer_id' => $customerId]);
                }
            }
        }

        // 4. Drop old user_id from orders
        if (Schema::hasColumn('orders', 'user_id')) {
            try {
                Schema::table('orders', function (Blueprint $table) {
                    $table->dropForeign(['user_id']); // Default laravel naming convention: table_column_foreign
                });
            } catch (\Exception $e) {}
            
            Schema::table('orders', function (Blueprint $table) {
                $table->dropColumn('user_id');
            });
        }

        // 5. Cleanup users table (Optional but recommended for cleanliness)
        if (Schema::hasColumn('users', 'status')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn([
                    'status',
                    'phone',
                    'phone_code',
                    'address',
                    'country',
                    'city',
                    'business_name',
                    'npwp_path',
                    'photo',
                ]);
            });
        }

        try {
            Schema::table('users', function (Blueprint $table) {
                $table->dropForeign('fk_sales_id');
            });
        } catch (\Exception $e) {
            try {
                Schema::table('users', function (Blueprint $table) {
                    $table->dropForeign(['sales_id']);
                });
            } catch (\Exception $e) {}
        }

        if (Schema::hasColumn('users', 'sales_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('sales_id');
            });
        }
        
        // Delete the migrated users from users table
        if (Schema::hasColumn('users', 'role')) {
            DB::table('users')->whereIn('role', ['personal', 'business'])->delete();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Add back columns to users
        Schema::table('users', function (Blueprint $table) {
            $table->string('status')->nullable();
            $table->string('phone')->nullable();
            $table->string('phone_code')->nullable();
            $table->text('address')->nullable();
            $table->string('country')->nullable();
            $table->string('city')->nullable();
            $table->string('business_name')->nullable();
            $table->string('npwp_path')->nullable();
            $table->string('photo')->nullable();
            $table->foreignId('sales_id')->nullable()->constrained('users')->onDelete('set null');
        });

        // Add user_id back to orders
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->onDelete('set null');
        });

        // Reverse Data Migration
        $customers = DB::table('customers')->get();
        foreach ($customers as $customer) {
            $userId = DB::table('users')->insertGetId([
                'name' => $customer->name,
                'email' => $customer->email,
                'password' => $customer->password,
                'role' => $customer->customer_type,
                'status' => $customer->status,
                'phone' => $customer->phone,
                'phone_code' => $customer->phone_code,
                'address' => $customer->address,
                'country' => $customer->country,
                'city' => $customer->city,
                'business_name' => $customer->business_name,
                'npwp_path' => $customer->npwp_path,
                'photo' => $customer->photo,
                'sales_id' => $customer->sales_id,
                'created_at' => $customer->created_at,
                'updated_at' => $customer->updated_at,
            ]);

            DB::table('orders')->where('customer_id', $customer->id)->update(['user_id' => $userId]);
        }

        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->dropColumn('customer_id');
        });
    }
};
