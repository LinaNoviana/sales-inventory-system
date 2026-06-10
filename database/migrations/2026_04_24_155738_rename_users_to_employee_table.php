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
        Schema::rename('users', 'employee');
        
        Schema::table('employee', function (Blueprint $table) {
            $table->renameColumn('name', 'employee_name');
            $table->renameColumn('email', 'employee_email');
            $table->renameColumn('role', 'employee_role');
            $table->renameColumn('password', 'employee_password');
            $table->renameColumn('remember_token', 'employee_remember_token');
            $table->renameColumn('created_at', 'employee_created_at');
            $table->renameColumn('updated_at', 'employee_updated_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employee', function (Blueprint $table) {
            $table->renameColumn('employee_name', 'name');
            $table->renameColumn('employee_email', 'email');
            $table->renameColumn('employee_role', 'role');
            $table->renameColumn('employee_password', 'password');
            $table->renameColumn('employee_remember_token', 'remember_token');
            $table->renameColumn('employee_created_at', 'created_at');
            $table->renameColumn('employee_updated_at', 'updated_at');
        });

        Schema::rename('employee', 'users');
    }
};
