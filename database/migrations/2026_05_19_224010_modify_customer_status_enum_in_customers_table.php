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
        // First add 'created' to the enum
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE customers CHANGE customer_status customer_status ENUM('new', 'created', 'pending', 'approved', 'rejected') DEFAULT 'created'");

        // Update existing data
        \Illuminate\Support\Facades\DB::table('customers')->where('customer_status', 'new')->update(['customer_status' => 'created']);

        // Remove 'new' from the enum
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE customers CHANGE customer_status customer_status ENUM('created', 'pending', 'approved', 'rejected') DEFAULT 'created'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Re-add 'new' to the enum
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE customers CHANGE customer_status customer_status ENUM('new', 'created', 'pending', 'approved', 'rejected') DEFAULT 'new'");

        // Revert data
        \Illuminate\Support\Facades\DB::table('customers')->where('customer_status', 'created')->update(['customer_status' => 'new']);

        // Remove 'created' from the enum
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE customers CHANGE customer_status customer_status ENUM('new', 'pending', 'approved', 'rejected') DEFAULT 'new'");
    }
};
