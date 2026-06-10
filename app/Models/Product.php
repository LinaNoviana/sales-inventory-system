<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Product extends Model
{
    protected $primaryKey = 'product_id';
    public $incrementing = false;
    protected $keyType = 'string';

    const CREATED_AT = 'product_created_at';
    const UPDATED_AT = 'product_updated_at';

    protected $fillable = [
        'product_id',
        'product_total_stock',
        'product_name', 'name',
        'product_description', 'description',
        'product_stock_status',
        'product_images', 'images', 'img',
    ];

    protected $casts = [
        'product_images' => 'array',
    ];

    // --- Backward Compatibility Accessors & Setters ---

    public function getNameAttribute() { return $this->product_name; }
    public function setNameAttribute($value) { $this->attributes['product_name'] = $value; }

    public function getDescriptionAttribute() { return $this->product_description; }
    public function setDescriptionAttribute($value) { $this->attributes['product_description'] = $value; }

    public function getStockStatusAttribute() { return $this->product_stock_status; }
    public function setStockStatusAttribute($value) { $this->attributes['product_stock_status'] = $value; }

    public function getImagesAttribute() { return $this->product_images; }
    public function setImagesAttribute($value) { $this->attributes['product_images'] = is_array($value) ? json_encode($value) : $value; }

    public function setImgAttribute($value) {
        $images = $this->product_images ?? [];
        if (!is_array($images)) $images = [];
        $images[0] = $value;
        $this->attributes['product_images'] = json_encode($images);
    }

    public function getQtyAttribute() {
        if ($this->product_total_stock !== null) {
            return (int) $this->product_total_stock;
        }
        return (int) $this->batches()->sum('product_batch_stock_remaining');
    }
    public function setQtyAttribute($value) { /* Read-only, handled by batches */ }

    public function getImgAttribute() {
        if (!empty($this->product_images) && is_array($this->product_images)) {
            return $this->product_images[0];
        }
        return null;
    }

    public function getCreatedAtAttribute() { return $this->product_created_at; }

    /**
     * Minimum price derived from related ProductVariant rows.
     */
    public function getMinPriceAttribute(): float
    {
        // Use already-loaded relation if available to avoid N+1
        if ($this->relationLoaded('variants')) {
            $prices = $this->variants->pluck('product_variant_prices')->filter(fn($v) => $v > 0);
            return $prices->isNotEmpty() ? (float) $prices->min() : 0.0;
        }

        $min = ProductVariant::where('product_id', $this->product_id)
            ->where('product_variant_prices', '>', 0)
            ->min('product_variant_prices');

        return $min ? (float) $min : 0.0;
    }

    /**
     * Maximum price derived from related ProductVariant rows.
     */
    public function getMaxPriceAttribute(): float
    {
        if ($this->relationLoaded('variants')) {
            $prices = $this->variants->pluck('product_variant_prices')->filter(fn($v) => $v > 0);
            return $prices->isNotEmpty() ? (float) $prices->max() : 0.0;
        }

        $max = ProductVariant::where('product_id', $this->product_id)
            ->where('product_variant_prices', '>', 0)
            ->max('product_variant_prices');

        return $max ? (float) $max : 0.0;
    }

    /**
     * Backward-compat: $product->variant  →  type of first variant row
     */
    public function getVariantAttribute(): ?string
    {
        if ($this->relationLoaded('variants') && $this->variants->isNotEmpty()) {
            return $this->variants->first()->product_variant_type;
        }

        return ProductVariant::where('product_id', $this->product_id)
            ->value('product_variant_type');
    }

    /**
     * Backward-compat: $product->variant_prices  →  ['250gr' => 50000, '500gr' => 95000, ...]
     * Aggregates all variants for this product into a size→price map.
     */
    public function getVariantPricesAttribute(): array
    {
        $rows = $this->relationLoaded('variants')
            ? $this->variants
            : ProductVariant::where('product_id', $this->product_id)->get();

        $map = [];
        foreach ($rows as $v) {
            if ($v->product_variant_size) {
                $map[$v->product_variant_size] = (float) $v->product_variant_prices;
            }
        }

        // Sort by weight (250gr, 500gr, 1kg, etc.)
        uksort($map, function($a, $b) {
            $getW = function($s) {
                $s = strtolower($s);
                $num = (float) preg_replace('/[^0-9.]/', '', $s);
                return str_contains($s, 'kg') ? $num * 1000 : $num;
            };
            return $getW($a) <=> $getW($b);
        });

        return $map;
    }

    /**
     * Backward-compat alias for product_variant_prices (used in older controller code).
     */
    public function getProductVariantPricesAttribute(): array
    {
        return $this->getVariantPricesAttribute();
    }

    /**
     * Backward-compat alias for product_variant (used in older controller code).
     */
    public function getProductVariantAttribute(): ?string
    {
        return $this->getVariantAttribute();
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class, 'product_id', 'product_id');
    }

    public function orderItems(): HasManyThrough
    {
        return $this->hasManyThrough(
            OrderItem::class,
            ProductVariant::class,
            'product_id',         // Foreign key on product_variants table
            'product_variant_id', // Foreign key on order_items table
            'product_id',         // Local key on products table
            'product_variant_id'  // Local key on product_variants table
        );
    }

    public function batches(): HasMany
    {
        return $this->hasMany(ProductBatch::class, 'product_id');
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(ProductBatch::class, 'product_batch_id');
    }

    // -------------------------------------------------------------------------
    // Stock helpers
    // -------------------------------------------------------------------------

    public function syncStockFromBatches(): void
    {
        $totalQty = (int) ProductBatch::where('product_id', $this->product_id)
            ->where(function($query) {
                $query->whereNull('product_batch_expired_date')
                      ->orWhere('product_batch_expired_date', '>', now()->addDays(15)->startOfDay());
            })
            ->sum('product_batch_stock_remaining');

        $newStatus = 'In Stock';
        if ($totalQty <= 0) {
            $newStatus = 'Out of stock';
        } elseif ($totalQty < 10000) { // < 10kg
            $newStatus = 'Low Stock';
        }

        $this->product_total_stock = $totalQty;
        $this->product_stock_status = $newStatus;
        $this->save();
    }

    /**
     * Synchronize stock across all products (useful for daily cron/trigger
     * to apply the 30-day auto-expiry logic).
     */
    public static function syncAllStockFromBatches(): void
    {
        if (\Illuminate\Support\Facades\Cache::has('stock_synced_today')) {
            return; // Run only once a day
        }

        $products = self::all();
        foreach ($products as $product) {
            $product->syncStockFromBatches();
        }

        \Illuminate\Support\Facades\Cache::put('stock_synced_today', true, now()->endOfDay());
    }
}
