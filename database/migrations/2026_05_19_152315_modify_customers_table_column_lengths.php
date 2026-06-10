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
        // 1. Drop customer, payment, and delivery foreign keys on orders
        try {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropForeign(['customer_id']);
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropForeign('orders_payment_id_foreign');
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropForeign('orders_delivery_id_foreign');
            });
        } catch (\Exception $e) {}

        // 2. Drop product foreign keys
        try {
            Schema::table('product_variants', function (Blueprint $table) {
                $table->dropForeign('product_variants_product_id_foreign');
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('product_batch', function (Blueprint $table) {
                $table->dropForeign('product_batches_product_id_foreign');
            });
        } catch (\Exception $e) {}

        // 2b. Drop order items variant and order foreign keys
        try {
            Schema::table('order_items', function (Blueprint $table) {
                $table->dropForeign('order_items_product_variant_id_foreign');
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('order_items', function (Blueprint $table) {
                $table->dropForeign('order_items_order_id_foreign');
            });
        } catch (\Exception $e) {}

        // 2c. Drop batch allocation foreign keys referencing order_items and product_batch
        try {
            Schema::table('batch_allocation', function (Blueprint $table) {
                $table->dropForeign('batch_allocation_order_item_id_foreign');
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('batch_allocation', function (Blueprint $table) {
                $table->dropForeign('order_item_batch_allocations_product_batch_id_foreign');
            });
        } catch (\Exception $e) {}

        // 2d. Drop payments, delivery, and notifications foreign keys referencing orders & employees
        try {
            Schema::table('payments', function (Blueprint $table) {
                $table->dropForeign('payments_order_id_foreign');
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('delivery', function (Blueprint $table) {
                $table->dropForeign('order_trackings_order_id_foreign');
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('order_notifications', function (Blueprint $table) {
                $table->dropForeign('order_notifications_order_id_foreign');
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('order_notifications', function (Blueprint $table) {
                $table->dropForeign('order_notifications_employee_id_foreign');
            });
        } catch (\Exception $e) {}


        // 3. Modify customers table columns
        Schema::table('customers', function (Blueprint $table) {
            $table->string('customer_id', 8)->change();
            $table->string('customer_name', 70)->change();
            $table->string('customer_photo', 100)->nullable()->change();
            $table->string('customer_phone_code', 4)->nullable()->change();
            $table->string('customer_phone_number', 14)->nullable()->change();
            $table->string('customer_country', 50)->nullable()->change();
            $table->string('customer_city', 50)->nullable()->change();
            $table->string('customer_business_name', 70)->nullable()->change();
            $table->string('customer_npwp', 100)->nullable()->change();
            $table->string('customer_type', 15)->nullable()->change();
        });

        // 4. Modify employee table columns
        Schema::table('employee', function (Blueprint $table) {
            $table->string('employee_role', 5)->change();
        });

        // 5. Modify products table columns
        Schema::table('products', function (Blueprint $table) {
            $table->string('product_id', 5)->change();
            $table->string('product_name', 100)->change();
        });

        // 6. Modify referencing product tables & variant columns
        Schema::table('product_variants', function (Blueprint $table) {
            $table->string('product_id', 5)->change();
            $table->string('product_variant_id', 6)->change();
            $table->string('product_variant_type', 10)->nullable()->change();
            $table->string('product_variant_size', 5)->nullable()->change();
        });

        Schema::table('product_batch', function (Blueprint $table) {
            $table->string('product_id', 5)->nullable()->change();
            $table->string('product_batch_id', 5)->change();
            if (Schema::hasColumn('product_batch', 'product_name')) {
                $table->dropColumn('product_name');
            }
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->string('order_items_id', 6)->change();
            $table->string('product_variant_id', 6)->nullable()->change();
            $table->string('order_id', 6)->change();
        });

        Schema::table('batch_allocation', function (Blueprint $table) {
            $table->string('batch_allocation_id', 6)->change();
            $table->string('order_item_id', 6)->change();
            $table->string('product_batch_id', 5)->change();
        });

        // Modify payments, delivery, and notifications tables
        Schema::table('payments', function (Blueprint $table) {
            $table->string('payment_id', 6)->change();
            $table->string('order_id', 6)->change();
            $table->string('payment_status', 8)->change();
            $table->string('payment_method', 15)->nullable()->change();
            $table->string('payment_sender_bank', 10)->nullable()->change();
            $table->string('payment_sender_name', 70)->nullable()->change();
            $table->string('payment_proof', 100)->nullable()->change();
        });

        Schema::table('delivery', function (Blueprint $table) {
            $table->string('delivery_id', 6)->change();
            $table->string('order_id', 6)->change();
            $table->string('delivery_status', 12)->change();
            $table->string('delivery_location', 100)->nullable()->change();
        });

        Schema::table('order_notifications', function (Blueprint $table) {
            $table->string('employee_id', 5)->collation('utf8mb4_unicode_ci')->nullable()->change();
            $table->string('order_id', 6)->collation('utf8mb4_unicode_ci')->nullable()->change();
            $table->string('notification_type', 15)->change();
        });

        // 7. Modify orders table columns (order_id, customer_id, payment_id, delivery_id, payment_status, delivery_status, order_source)
        Schema::table('orders', function (Blueprint $table) {
            $table->string('customer_id', 8)->nullable()->change();
            $table->string('order_id', 6)->change();
            $table->string('payment_id', 6)->nullable()->change();
            $table->string('delivery_id', 6)->nullable()->change();
            $table->string('payment_status', 8)->nullable()->change();
            $table->string('delivery_status', 12)->nullable()->change();
            $table->string('order_source', 8)->change();
        });

        // 8. Re-create customer, payment, and delivery foreign keys on orders
        try {
            Schema::table('orders', function (Blueprint $table) {
                $table->foreign('customer_id')
                      ->references('customer_id')
                      ->on('customers')
                      ->onDelete('set null');
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('orders', function (Blueprint $table) {
                $table->foreign('payment_id')
                      ->references('payment_id')
                      ->on('payments')
                      ->onDelete('set null');
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('orders', function (Blueprint $table) {
                $table->foreign('delivery_id')
                      ->references('delivery_id')
                      ->on('delivery')
                      ->onDelete('set null');
            });
        } catch (\Exception $e) {}

        // 9. Re-create product foreign keys
        try {
            Schema::table('product_variants', function (Blueprint $table) {
                $table->foreign('product_id')
                      ->references('product_id')
                      ->on('products')
                      ->onDelete('cascade');
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('product_batch', function (Blueprint $table) {
                $table->foreign('product_id', 'product_batches_product_id_foreign')
                      ->references('product_id')
                      ->on('products')
                      ->onDelete('cascade');
            });
        } catch (\Exception $e) {}

        // 9b. Re-create order items variant and order foreign keys
        try {
            Schema::table('order_items', function (Blueprint $table) {
                $table->foreign('product_variant_id')
                      ->references('product_variant_id')
                      ->on('product_variants')
                      ->onDelete('set null');
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('order_items', function (Blueprint $table) {
                $table->foreign('order_id')
                      ->references('order_id')
                      ->on('orders')
                      ->onDelete('cascade');
            });
        } catch (\Exception $e) {}

        // 9c. Re-create batch allocation foreign keys
        try {
            Schema::table('batch_allocation', function (Blueprint $table) {
                $table->foreign('order_item_id')
                      ->references('order_items_id')
                      ->on('order_items')
                      ->onDelete('cascade');
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('batch_allocation', function (Blueprint $table) {
                $table->foreign('product_batch_id', 'order_item_batch_allocations_product_batch_id_foreign')
                      ->references('product_batch_id')
                      ->on('product_batch')
                      ->onDelete('cascade');
            });
        } catch (\Exception $e) {}

        // 9d. Re-create payments and delivery foreign keys referencing orders
        try {
            Schema::table('payments', function (Blueprint $table) {
                $table->foreign('order_id')
                      ->references('order_id')
                      ->on('orders')
                      ->onDelete('cascade');
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('delivery', function (Blueprint $table) {
                $table->foreign('order_id', 'order_trackings_order_id_foreign')
                      ->references('order_id')
                      ->on('orders')
                      ->onDelete('cascade');
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('order_notifications', function (Blueprint $table) {
                $table->foreign('order_id', 'order_notifications_order_id_foreign')
                      ->references('order_id')
                      ->on('orders')
                      ->onDelete('cascade');
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('order_notifications', function (Blueprint $table) {
                $table->foreign('employee_id', 'order_notifications_employee_id_foreign')
                      ->references('employee_id')
                      ->on('employee')
                      ->onDelete('cascade');
            });
        } catch (\Exception $e) {}
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 1. Drop customer, payment, and delivery foreign keys on orders
        try {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropForeign(['customer_id']);
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropForeign('orders_payment_id_foreign');
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropForeign('orders_delivery_id_foreign');
            });
        } catch (\Exception $e) {}

        // 2. Drop product foreign keys
        try {
            Schema::table('product_variants', function (Blueprint $table) {
                $table->dropForeign('product_variants_product_id_foreign');
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('product_batch', function (Blueprint $table) {
                $table->dropForeign('product_batches_product_id_foreign');
            });
        } catch (\Exception $e) {}

        // 2b. Drop order items variant and order foreign keys
        try {
            Schema::table('order_items', function (Blueprint $table) {
                $table->dropForeign('order_items_product_variant_id_foreign');
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('order_items', function (Blueprint $table) {
                $table->dropForeign('order_items_order_id_foreign');
            });
        } catch (\Exception $e) {}

        // 2c. Drop batch allocation foreign keys
        try {
            Schema::table('batch_allocation', function (Blueprint $table) {
                $table->dropForeign('batch_allocation_order_item_id_foreign');
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('batch_allocation', function (Blueprint $table) {
                $table->dropForeign('order_item_batch_allocations_product_batch_id_foreign');
            });
        } catch (\Exception $e) {}

        // 2d. Drop payments, delivery, and notifications foreign keys referencing orders & employees
        try {
            Schema::table('payments', function (Blueprint $table) {
                $table->dropForeign('payments_order_id_foreign');
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('delivery', function (Blueprint $table) {
                $table->dropForeign('order_trackings_order_id_foreign');
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('order_notifications', function (Blueprint $table) {
                $table->dropForeign('order_notifications_order_id_foreign');
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('order_notifications', function (Blueprint $table) {
                $table->dropForeign('order_notifications_employee_id_foreign');
            });
        } catch (\Exception $e) {}

        // 3. Modify customers table columns back to original
        Schema::table('customers', function (Blueprint $table) {
            $table->string('customer_id', 255)->change();
            $table->string('customer_name', 255)->change();
            $table->string('customer_photo', 255)->nullable()->change();
            $table->string('customer_phone_code', 255)->nullable()->change();
            $table->string('customer_phone_number', 255)->nullable()->change();
            $table->string('customer_country', 255)->nullable()->change();
            $table->string('customer_city', 255)->nullable()->change();
            $table->string('customer_business_name', 255)->nullable()->change();
            $table->string('customer_npwp', 255)->nullable()->change();
            $table->string('customer_type', 255)->nullable()->change();
        });

        // 4. Modify employee table columns back to original
        Schema::table('employee', function (Blueprint $table) {
            $table->string('employee_role', 255)->change();
        });

        // 5. Modify products table columns back to original
        Schema::table('products', function (Blueprint $table) {
            $table->string('product_id', 255)->change();
            $table->string('product_name', 255)->change();
        });

        // 6. Modify referencing product tables back to original
        Schema::table('product_variants', function (Blueprint $table) {
            $table->string('product_id', 255)->change();
            $table->string('product_variant_id', 255)->change();
            $table->string('product_variant_type', 255)->nullable()->change();
            $table->string('product_variant_size', 255)->nullable()->change();
        });

        Schema::table('product_batch', function (Blueprint $table) {
            $table->string('product_id', 255)->nullable()->change();
            $table->string('product_batch_id', 255)->change();
        });

        if (!Schema::hasColumn('product_batch', 'product_name')) {
            Schema::table('product_batch', function (Blueprint $table) {
                $table->string('product_name', 255)->nullable()->after('product_id');
            });
        }

        Schema::table('order_items', function (Blueprint $table) {
            $table->char('order_items_id', 6)->change();
            $table->string('product_variant_id', 255)->nullable()->change();
            $table->string('order_id', 255)->change();
        });

        Schema::table('batch_allocation', function (Blueprint $table) {
            $table->char('batch_allocation_id', 6)->change();
            $table->char('order_item_id', 6)->change();
            $table->string('product_batch_id', 255)->change();
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->string('payment_id', 255)->change();
            $table->string('order_id', 255)->change();
            $table->string('payment_status', 255)->change();
            $table->string('payment_method', 255)->nullable()->change();
            $table->string('payment_sender_bank', 255)->nullable()->change();
            $table->string('payment_sender_name', 255)->nullable()->change();
            $table->string('payment_proof', 255)->nullable()->change();
        });

        Schema::table('delivery', function (Blueprint $table) {
            $table->char('delivery_id', 6)->change();
            $table->string('order_id', 255)->change();
            $table->string('delivery_status', 255)->change();
            $table->string('delivery_location', 255)->nullable()->change();
        });

        Schema::table('order_notifications', function (Blueprint $table) {
            $table->string('employee_id', 255)->collation('utf8mb4_general_ci')->nullable()->change();
            $table->string('order_id', 255)->collation('utf8mb4_general_ci')->nullable()->change();
            $table->string('notification_type', 255)->change();
        });

        // 7. Modify customer_id and payment_id in orders table back to original
        Schema::table('orders', function (Blueprint $table) {
            $table->string('customer_id', 255)->nullable()->change();
            $table->string('order_id', 255)->change();
            $table->string('payment_id', 255)->nullable()->change();
            $table->char('delivery_id', 6)->nullable()->change();
            $table->string('payment_status', 255)->nullable()->change();
            $table->string('delivery_status', 255)->nullable()->change();
            $table->string('order_source', 255)->change();
        });

        // 8. Re-create customer, payment, and delivery foreign keys on orders
        try {
            Schema::table('orders', function (Blueprint $table) {
                $table->foreign('customer_id')
                      ->references('customer_id')
                      ->on('customers')
                      ->onDelete('set null');
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('orders', function (Blueprint $table) {
                $table->foreign('payment_id')
                      ->references('payment_id')
                      ->on('payments')
                      ->onDelete('set null');
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('orders', function (Blueprint $table) {
                $table->foreign('delivery_id')
                      ->references('delivery_id')
                      ->on('delivery')
                      ->onDelete('set null');
            });
        } catch (\Exception $e) {}

        // 9. Re-create product foreign keys
        try {
            Schema::table('product_variants', function (Blueprint $table) {
                $table->foreign('product_id')
                      ->references('product_id')
                      ->on('products')
                      ->onDelete('cascade');
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('product_batch', function (Blueprint $table) {
                $table->foreign('product_id', 'product_batches_product_id_foreign')
                      ->references('product_id')
                      ->on('products')
                      ->onDelete('cascade');
            });
        } catch (\Exception $e) {}

        // 9b. Re-create order items variant and order foreign keys
        try {
            Schema::table('order_items', function (Blueprint $table) {
                $table->foreign('product_variant_id')
                      ->references('product_variant_id')
                      ->on('product_variants')
                      ->onDelete('set null');
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('order_items', function (Blueprint $table) {
                $table->foreign('order_id')
                      ->references('order_id')
                      ->on('orders')
                      ->onDelete('cascade');
            });
        } catch (\Exception $e) {}

        // 9c. Re-create batch allocation foreign keys referencing order_items and product_batch
        try {
            Schema::table('batch_allocation', function (Blueprint $table) {
                $table->foreign('order_item_id')
                      ->references('order_items_id')
                      ->on('order_items')
                      ->onDelete('cascade');
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('batch_allocation', function (Blueprint $table) {
                $table->foreign('product_batch_id', 'order_item_batch_allocations_product_batch_id_foreign')
                      ->references('product_batch_id')
                      ->on('product_batch')
                      ->onDelete('cascade');
            });
        } catch (\Exception $e) {}

        // 9d. Re-create payments and delivery foreign keys referencing orders
        try {
            Schema::table('payments', function (Blueprint $table) {
                $table->foreign('order_id')
                      ->references('order_id')
                      ->on('orders')
                      ->onDelete('cascade');
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('delivery', function (Blueprint $table) {
                $table->foreign('order_id', 'order_trackings_order_id_foreign')
                      ->references('order_id')
                      ->on('orders')
                      ->onDelete('cascade');
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('order_notifications', function (Blueprint $table) {
                $table->foreign('order_id', 'order_notifications_order_id_foreign')
                      ->references('order_id')
                      ->on('orders')
                      ->onDelete('cascade');
            });
        } catch (\Exception $e) {}

        try {
            Schema::table('order_notifications', function (Blueprint $table) {
                $table->foreign('employee_id', 'order_notifications_employee_id_foreign')
                      ->references('employee_id')
                      ->on('employee')
                      ->onDelete('cascade');
            });
        } catch (\Exception $e) {}
    }
};
