<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class ProductVariant extends Model
{
    protected $primaryKey = 'product_variant_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'product_variant_id',
        'product_id',
        'product_variant_type',
        'product_variant_size',
        'product_variant_prices',
    ];

    protected $casts = [
        'product_variant_prices' => 'decimal:2',
    ];

    /**
     * Generate a unique product variant ID (PV + 4 digits).
     */
    public static function generateId(): string
    {
        $latest = self::where('product_variant_id', 'LIKE', 'PV%')
            ->orderByRaw('CAST(SUBSTRING(product_variant_id, 3) AS UNSIGNED) DESC')
            ->first();

        if (!$latest) {
            return 'PV0001';
        }

        $number = (int) substr($latest->product_variant_id, 2);
        return 'PV' . str_pad($number + 1, 4, '0', STR_PAD_LEFT);
    }

    // -------------------------------------------------------------------------
    // Accessors
    // -------------------------------------------------------------------------

    /**
     * Shorthand accessor: $variant->type
     */
    public function getTypeAttribute(): ?string
    {
        return $this->product_variant_type;
    }

    /**
     * Shorthand accessor: $variant->size
     */
    public function getSizeAttribute(): ?string
    {
        return $this->product_variant_size;
    }

    /**
     * Shorthand accessor: $variant->price
     */
    public function getPriceAttribute(): float
    {
        return (float) $this->product_variant_prices;
    }

    /**
     * Formatted display label e.g. "Whole Bean - 250gr"
     */
    public function getLabelAttribute(): string
    {
        $parts = array_filter([$this->product_variant_type, $this->product_variant_size]);
        return implode(' - ', $parts);
    }

    // -------------------------------------------------------------------------
    // Relationships
    // -------------------------------------------------------------------------

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id', 'product_id');
    }

    /**
     * Delegate stock synchronization to the parent Product.
     */
    public function syncStockFromBatches(): void
    {
        $this->product?->syncStockFromBatches();
    }
}
