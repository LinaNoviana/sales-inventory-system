<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrderItem extends Model
{
    protected $primaryKey = 'order_items_id';
    public $incrementing = false;
    protected $keyType = 'string';

    const CREATED_AT = 'order_items_created_at';
    const UPDATED_AT = 'order_items_updated_at';

    protected $fillable = [
        'order_items_id',
        'order_id',
        'product_variant_id',
        'order_items_quantity',
        'order_items_price',
        'order_items_subtotal',
    ];

    /**
     * Backward compatibility for size
     */
    public function getSizeAttribute()
    {
        return $this->variant?->product_variant_size;
    }

    /**
     * Backward compatibility for order_items_size (used in some old views)
     */
    public function getOrderItemsSizeAttribute()
    {
        return $this->size;
    }

    /**
     * Generate a unique 6-character uppercase alphanumeric ID.
     */
    public static function generateId(): string
    {
        do {
            $id = strtoupper(\Illuminate\Support\Str::random(6));
        } while (self::where('order_items_id', $id)->exists());

        return $id;
    }

    protected $casts = [
        'order_items_quantity' => 'integer',
        'order_items_price' => 'decimal:2',
        'order_items_subtotal' => 'decimal:2',
    ];

    // --- Backward Compatibility Accessors ---
    public function getQuantityAttribute() { return $this->order_items_quantity; }
    public function setQuantityAttribute($value) { $this->order_items_quantity = $value; }

    public function getPriceAttribute() { return $this->order_items_price; }
    public function setPriceAttribute($value) { $this->order_items_price = $value; }

    public function getSubtotalAttribute() { return $this->order_items_subtotal; }
    public function setSubtotalAttribute($value) { $this->order_items_subtotal = $value; }

    /**
     * Get product name via relationship
     */
    public function getProductNameAttribute()
    {
        return $this->variant?->product?->product_name ?? 'Unknown Product';
    }

    /**
     * Get variant type via relationship
     */
    public function getProductVariantAttribute()
    {
        return $this->variant?->product_variant_type;
    }

    // --- Relationships ---

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    /**
     * Now points to ProductVariant instead of Product
     */
    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id', 'product_variant_id');
    }

    /**
     * Alias for variant relation to keep some parts of the system working
     */
    public function product(): BelongsTo
    {
        return $this->variant();
    }

    public function batchAllocations(): HasMany
    {
        return $this->hasMany(BatchAllocation::class, 'order_item_id', 'order_items_id');
    }
}
