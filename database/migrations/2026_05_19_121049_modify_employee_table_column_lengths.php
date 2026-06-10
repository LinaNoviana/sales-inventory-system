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
        // 1. Drop foreign keys referencing employee.employee_id
        Schema::table('customers', function (Blueprint $table) {
            $table->dropForeign(['employee_id']);
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropForeign(['employee_id']);
        });

        // 2. Modify employee table columns
        Schema::table('employee', function (Blueprint $table) {
            $table->string('employee_id', 5)->change();
            $table->string('employee_name', 70)->change();
            $table->string('employee_phone', 14)->nullable()->change();
            $table->string('employee_photo', 100)->nullable()->change();
        });

        // 3. Modify columns in tables that reference employee_id
        Schema::table('customers', function (Blueprint $table) {
            $table->string('employee_id', 5)->nullable()->change();
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->string('employee_id', 5)->nullable()->change();
        });

        Schema::table('order_notifications', function (Blueprint $table) {
            $table->string('employee_id', 5)->nullable()->change();
        });

        // 4. Restore foreign keys
        Schema::table('customers', function (Blueprint $table) {
            $table->foreign('employee_id')
                  ->references('employee_id')
                  ->on('employee')
                  ->onDelete('set null');
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->foreign('employee_id')
                  ->references('employee_id')
                  ->on('employee')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 1. Drop foreign keys
        Schema::table('customers', function (Blueprint $table) {
            $table->dropForeign(['employee_id']);
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropForeign(['employee_id']);
        });

        // 2. Modify employee table columns back to original lengths
        Schema::table('employee', function (Blueprint $table) {
            $table->string('employee_id', 255)->change();
            $table->string('employee_name', 255)->change();
            $table->string('employee_phone', 20)->nullable()->change();
            $table->string('employee_photo', 255)->nullable()->change();
        });

        // 3. Modify columns in referencing tables back to 255
        Schema::table('customers', function (Blueprint $table) {
            $table->string('employee_id', 255)->nullable()->change();
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->string('employee_id', 255)->nullable()->change();
        });

        Schema::table('order_notifications', function (Blueprint $table) {
            $table->string('employee_id', 255)->nullable()->change();
        });

        // 4. Re-create foreign keys
        Schema::table('customers', function (Blueprint $table) {
            $table->foreign('employee_id')
                  ->references('employee_id')
                  ->on('employee')
                  ->onDelete('set null');
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->foreign('employee_id')
                  ->references('employee_id')
                  ->on('employee')
                  ->onDelete('set null');
        });
    }
};
