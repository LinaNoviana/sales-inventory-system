<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BatchAllocation extends Model
{
    protected $table = 'batch_allocation';
    protected $primaryKey = 'batch_allocation_id';
    public $incrementing = false;
    protected $keyType = 'string';

    const CREATED_AT = 'batch_allocation_created_at';
    const UPDATED_AT = 'batch_allocation_updated_at';

    protected $fillable = [
        'batch_allocation_id',
        'order_item_id',
        'product_batch_id',
        'batch_allocation_quantity',
    ];

    /**
     * Generate a unique 6-character uppercase alphanumeric ID.
     */
    public static function generateId(): string
    {
        do {
            $id = strtoupper(\Illuminate\Support\Str::random(6));
        } while (self::where('batch_allocation_id', $id)->exists());

        return $id;
    }

    protected $casts = [
        'batch_allocation_quantity' => 'integer',
    ];

    // --- Backward Compatibility Accessors ---
    public function getQuantityAttribute() { return $this->batch_allocation_quantity; }
    public function setQuantityAttribute($value) { $this->batch_allocation_quantity = $value; }

    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class, 'order_item_id', 'order_items_id');
    }

    public function productBatch(): BelongsTo
    {
        return $this->belongsTo(ProductBatch::class, 'product_batch_id');
    }

    /**
     * Alias for productBatch() for convenience.
     */
    public function batch(): BelongsTo
    {
        return $this->belongsTo(ProductBatch::class, 'product_batch_id');
    }
}
