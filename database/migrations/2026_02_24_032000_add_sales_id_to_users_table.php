<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'sales_id')) {
            Schema::table('users', function (Blueprint $table) {
                // A customer can be linked to the sales rep who registered them
                $table->foreignId('sales_id')->nullable()->after('id')->constrained('users')->onDelete('set null');
                // Added a country and city to match the form fields
                $table->string('country')->nullable()->after('address');
                $table->string('city')->nullable()->after('country');
            });
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['sales_id']);
            $table->dropColumn(['sales_id', 'country', 'city']);
        });
    }
};
