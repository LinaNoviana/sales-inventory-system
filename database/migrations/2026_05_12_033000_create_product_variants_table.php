<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Steps:
     * 1. Create product_variants table
     * 2. Migrate existing product_variant + product_variant_prices data into it
     * 3. Add product_variant_id FK column to products
     * 4. Drop product_variant and product_variant_prices from products
     */
    public function up(): void
    {
        // 1. Create product_variants table
        Schema::create('product_variants', function (Blueprint $table) {
            $table->string('product_variant_id', 50)->primary();
            $table->string('product_id', 50)->index();
            $table->string('product_variant_type', 100)->nullable()->comment('e.g. Whole Bean, Ground');
            $table->string('product_variant_size', 50)->nullable()->comment('e.g. 250gr, 500gr, 1kg');
            $table->decimal('product_variant_prices', 15, 2)->default(0);
            $table->timestamps();

            $table->foreign('product_id')->references('product_id')->on('products')->onDelete('cascade');
        });

        // 2. Migrate existing data from products into product_variants
        //    product_variant_prices is stored as JSON: {"250gr": 50000, "500gr": 95000, ...}
        $products = DB::table('products')->get(['product_id', 'product_variant', 'product_variant_prices']);

        foreach ($products as $product) {
            $variantType = $product->product_variant ?? null;
            $pricesJson  = $product->product_variant_prices;
            $prices      = [];

            if (!empty($pricesJson)) {
                $decoded = json_decode($pricesJson, true);
                if (is_array($decoded)) {
                    $prices = $decoded;
                }
            }

            if (!empty($prices)) {
                foreach ($prices as $size => $price) {
                    // Generate a unique variant ID: VR + product_id + sequential
                    $variantId = self::generateVariantId();

                    DB::table('product_variants')->insert([
                        'product_variant_id'     => $variantId,
                        'product_id'             => $product->product_id,
                        'product_variant_type'   => $variantType,
                        'product_variant_size'   => $size,
                        'product_variant_prices' => (float) $price,
                        'created_at'             => now(),
                        'updated_at'             => now(),
                    ]);
                }
            } else {
                // Product has no prices defined — insert one placeholder row
                $variantId = self::generateVariantId();

                DB::table('product_variants')->insert([
                    'product_variant_id'     => $variantId,
                    'product_id'             => $product->product_id,
                    'product_variant_type'   => $variantType,
                    'product_variant_size'   => null,
                    'product_variant_prices' => 0,
                    'created_at'             => now(),
                    'updated_at'             => now(),
                ]);
            }
        }

        // 3. Drop old variant columns from products
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'product_variant')) {
                $table->dropColumn('product_variant');
            }
            if (Schema::hasColumn('products', 'product_variant_prices')) {
                $table->dropColumn('product_variant_prices');
            }
            // Also drop product_min_price since it will be derived from product_variants
            if (Schema::hasColumn('products', 'product_min_price')) {
                $table->dropColumn('product_min_price');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Re-add columns to products
        Schema::table('products', function (Blueprint $table) {
            $table->string('product_variant', 255)->nullable()->after('product_description');
            $table->longText('product_variant_prices')->nullable()->after('product_variant');
            $table->decimal('product_min_price', 10, 2)->default(0.00)->after('product_variant_prices');
        });

        // Restore data from product_variants back to products (best-effort)
        $variants = DB::table('product_variants')->get();
        $grouped  = [];
        foreach ($variants as $v) {
            $pid = $v->product_id;
            if (!isset($grouped[$pid])) {
                $grouped[$pid] = [
                    'product_variant'        => $v->product_variant_type,
                    'product_variant_prices' => [],
                ];
            }
            if ($v->product_variant_size) {
                $grouped[$pid]['product_variant_prices'][$v->product_variant_size] = (float) $v->product_variant_prices;
            }
        }

        foreach ($grouped as $pid => $data) {
            $prices   = $data['product_variant_prices'];
            $minPrice = !empty($prices) ? min($prices) : 0;
            DB::table('products')->where('product_id', $pid)->update([
                'product_variant'        => $data['product_variant'],
                'product_variant_prices' => json_encode($prices),
                'product_min_price'      => $minPrice,
            ]);
        }

        Schema::dropIfExists('product_variants');
    }

    /**
     * Generate a unique product_variant_id.
     */
    private static function generateVariantId(): string
    {
        do {
            $id = 'VR' . strtoupper(\Illuminate\Support\Str::random(6));
        } while (DB::table('product_variants')->where('product_variant_id', $id)->exists());

        return $id;
    }
};
