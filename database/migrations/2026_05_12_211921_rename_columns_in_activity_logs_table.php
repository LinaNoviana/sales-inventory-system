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
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->renameColumn('id', 'logs_id');
            $table->renameColumn('action_type', 'logs_action_type');
            $table->renameColumn('model_type', 'logs_model_type');
            $table->renameColumn('model_id', 'logs_id_target');
            $table->renameColumn('before_state', 'logs_before_state');
            $table->renameColumn('after_state', 'logs_after_state');
            $table->renameColumn('description', 'logs_description');
            $table->renameColumn('created_at', 'logs_created_at');
            $table->renameColumn('updated_at', 'logs_updated_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->renameColumn('logs_id', 'id');
            $table->renameColumn('logs_action_type', 'action_type');
            $table->renameColumn('logs_model_type', 'model_type');
            $table->renameColumn('logs_id_target', 'model_id');
            $table->renameColumn('logs_before_state', 'before_state');
            $table->renameColumn('logs_after_state', 'after_state');
            $table->renameColumn('logs_description', 'description');
            $table->renameColumn('logs_created_at', 'created_at');
            $table->renameColumn('logs_updated_at', 'updated_at');
        });
    }
};
