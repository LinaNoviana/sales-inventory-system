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
        Schema::table('customers', function (Blueprint $table) {
            // use raw sql for enums
            
            $table->renameColumn('phone_code', 'customer_phone_code');
            $table->renameColumn('phone', 'customer_customer_phone_number');
            $table->renameColumn('address', 'customer_address');
            $table->renameColumn('country', 'customer_country');
            $table->renameColumn('city', 'customer_city');
            $table->renameColumn('business_name', 'customer_business_name');
            $table->renameColumn('npwp_path', 'customer_npwp');
            $table->renameColumn('remember_token', 'customer_remember_token');
            $table->renameColumn('created_at', 'customer_created_at');
            $table->renameColumn('updated_at', 'customer_updated_at');

            $table->string('employee_name')->nullable()->after('employee_id');
            // employee_id was string based on previous migration
            $table->foreign('employee_id')->references('employee_id')->on('employee')->onDelete('set null');
        });
        
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE customers CHANGE type customer_type ENUM('personal', 'business') DEFAULT 'personal'");
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE customers CHANGE status customer_status ENUM('new', 'pending', 'approved', 'rejected') DEFAULT 'new'");

        // Backfill data
        \Illuminate\Support\Facades\DB::statement("
            UPDATE customers
            LEFT JOIN employee ON customers.employee_id = employee.employee_id
            SET customers.employee_name = employee.employee_name
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropForeign(['employee_id']);
            $table->dropColumn('employee_name');

            $table->renameColumn('customer_name', 'name');
            $table->renameColumn('customer_email', 'email');
            $table->renameColumn('customer_password', 'password');
            
            $table->renameColumn('customer_phone_code', 'phone_code');
            $table->renameColumn('customer_customer_phone_number', 'phone');
            $table->renameColumn('customer_address', 'address');
            $table->renameColumn('customer_country', 'country');
            $table->renameColumn('customer_city', 'city');
            $table->renameColumn('customer_business_name', 'business_name');
            $table->renameColumn('customer_npwp', 'npwp_path');
            $table->renameColumn('customer_remember_token', 'remember_token');
            $table->renameColumn('customer_created_at', 'created_at');
            $table->renameColumn('customer_updated_at', 'updated_at');
        });
        
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE customers CHANGE customer_type type ENUM('personal', 'business') DEFAULT 'personal'");
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE customers CHANGE customer_status status ENUM('new', 'pending', 'approved', 'rejected') DEFAULT 'new'");
    }
};
