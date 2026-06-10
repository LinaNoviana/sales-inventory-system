<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Drop confirmed unused columns:
     * - products.sale       : discount percentage column, never referenced in any controller or view
     * - users.email_verified_at : Laravel default, but project uses custom session-based auth
     *                             with no email verification feature implemented
     */
    public function up(): void
    {
        // Drop products.sale (discount percentage - confirmed unused everywhere)
        if (Schema::hasColumn('products', 'sale')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('sale');
            });
        }

        // Drop users.email_verified_at (project uses custom session auth, no email verification)
        if (Schema::hasColumn('users', 'email_verified_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('email_verified_at');
            });
        }
    }

    public function down(): void
    {
        // Restore products.sale
        if (!Schema::hasColumn('products', 'sale')) {
            Schema::table('products', function (Blueprint $table) {
                $table->integer('sale')->default(0)->comment('Discount percentage')->after('qty');
            });
        }

        // Restore users.email_verified_at
        if (!Schema::hasColumn('users', 'email_verified_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->timestamp('email_verified_at')->nullable()->after('email');
            });
        }
    }
};
