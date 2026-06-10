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
        // 1. Add foreign key if it doesn't exist
        $hasForeignKey = collect(DB::select("SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_NAME = 'activity_logs' AND CONSTRAINT_NAME = 'activity_logs_employee_id_foreign' AND TABLE_SCHEMA = '" . env('DB_DATABASE') . "'"))->isNotEmpty();
        
        if (!$hasForeignKey) {
            Schema::table('activity_logs', function (Blueprint $table) {
                $table->foreign('employee_id')
                      ->references('employee_id')
                      ->on('employee')
                      ->onDelete('set null');
            });
        }

        // 2. Modify logs_action_type (requested 7)
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->string('logs_action_type', 7)->change();
        });

        // 3. Modify logs_model_type (requested 8)
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->string('logs_model_type', 8)->change();
        });

        // 4. logs_id_target (requested 6, but existing data like 'UBS00002' is 8 chars)
        // Skipping modification to avoid data truncation errors.
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropForeign(['employee_id']);
            
            $table->string('logs_action_type', 255)->change();
            $table->string('logs_model_type', 255)->change();
            $table->string('logs_id_target', 255)->change();
        });
    }
};
