<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('orders', 'sender_bank')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('sender_bank')->nullable()->after('payment_method');
                $table->string('sender_name')->nullable()->after('sender_bank');
                $table->string('payment_proof')->nullable()->after('sender_name');
            });
        }
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['sender_bank', 'sender_name', 'payment_proof']);
        });
    }
};
