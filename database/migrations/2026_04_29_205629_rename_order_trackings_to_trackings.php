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
        Schema::rename('order_trackings', 'trackings');
        
        Schema::table('trackings', function (Blueprint $table) {
            $table->renameColumn('id', 'tracking_id');
            $table->renameColumn('status', 'tracking_status');
            $table->renameColumn('location', 'tracking_location');
            $table->renameColumn('note', 'tracking_note');
            $table->renameColumn('created_at', 'tracking_created_at');
            $table->renameColumn('updated_at', 'tracking_updated_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trackings', function (Blueprint $table) {
            $table->renameColumn('tracking_id', 'id');
            $table->renameColumn('tracking_status', 'status');
            $table->renameColumn('tracking_location', 'location');
            $table->renameColumn('tracking_note', 'note');
            $table->renameColumn('tracking_created_at', 'created_at');
            $table->renameColumn('tracking_updated_at', 'updated_at');
        });

        Schema::rename('trackings', 'order_trackings');
    }
};
