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
        Schema::table('payments', function (Blueprint $table) {
            $table->renameColumn('sender_bank', 'payment_sender_bank');
            $table->renameColumn('sender_name', 'payment_sender_name');
            $table->renameColumn('created_at', 'payment_created_at');
            $table->renameColumn('updated_at', 'payment_updated_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->renameColumn('payment_sender_bank', 'sender_bank');
            $table->renameColumn('payment_sender_name', 'sender_name');
            $table->renameColumn('payment_created_at', 'created_at');
            $table->renameColumn('payment_updated_at', 'updated_at');
        });
    }
};
