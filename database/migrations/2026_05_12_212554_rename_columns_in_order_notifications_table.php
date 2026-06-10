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
        Schema::table('order_notifications', function (Blueprint $table) {
            $table->renameColumn('id', 'notification_id');
            $table->renameColumn('type', 'notification_type');
            $table->renameColumn('message', 'notification_message');
            $table->renameColumn('read_at', 'notification_read_at');
            $table->renameColumn('created_at', 'notification_created_at');
            $table->renameColumn('updated_at', 'notification_updated_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_notifications', function (Blueprint $table) {
            $table->renameColumn('notification_id', 'id');
            $table->renameColumn('notification_type', 'type');
            $table->renameColumn('notification_message', 'message');
            $table->renameColumn('notification_read_at', 'read_at');
            $table->renameColumn('notification_created_at', 'created_at');
            $table->renameColumn('notification_updated_at', 'updated_at');
        });
    }
};
