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
        Schema::create('payments', function (Blueprint $table) {
            $table->string('payment_id')->primary();
            $table->string('payment_status')->default('unpaid');
            $table->string('payment_method')->nullable();
            $table->string('sender_bank')->nullable();
            $table->string('sender_name')->nullable();
            $table->string('payment_proof')->nullable();
            $table->timestamps();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('payment_id')->nullable()->after('customer_id');
            $table->foreign('payment_id')->references('payment_id')->on('payments')->onDelete('set null');
        });

        // Data migration
        $orders = DB::table('orders')->get();
        foreach ($orders as $order) {
            DB::table('payments')->insert([
                'payment_id'     => $order->order_id,
                'payment_status' => $order->payment_status,
                'payment_method' => $order->payment_method,
                'sender_bank'    => $order->sender_bank,
                'sender_name'    => $order->sender_name,
                'payment_proof'  => $order->payment_proof,
                'created_at'     => $order->created_at,
                'updated_at'     => $order->updated_at,
            ]);

            DB::table('orders')->where('order_id', $order->order_id)->update([
                'payment_id' => $order->order_id
            ]);
        }

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'payment_status',
                'payment_method',
                'sender_bank',
                'sender_name',
                'payment_proof'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('payment_status')->default('unpaid')->after('status');
            $table->string('payment_method')->nullable()->after('payment_status');
            $table->string('sender_bank')->nullable()->after('payment_method');
            $table->string('sender_name')->nullable()->after('sender_bank');
            $table->string('payment_proof')->nullable()->after('sender_name');
        });

        // Data migration back
        $payments = DB::table('payments')->get();
        foreach ($payments as $payment) {
            DB::table('orders')->where('payment_id', $payment->payment_id)->update([
                'payment_status' => $payment->payment_status,
                'payment_method' => $payment->payment_method,
                'sender_bank'    => $payment->sender_bank,
                'sender_name'    => $payment->sender_name,
                'payment_proof'  => $payment->payment_proof,
            ]);
        }

        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['payment_id']);
            $table->dropColumn('payment_id');
        });

        Schema::dropIfExists('payments');
    }
};
