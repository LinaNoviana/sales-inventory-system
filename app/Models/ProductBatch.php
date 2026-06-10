<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductBatch extends Model
{
    protected $table = 'product_batch';
    protected $primaryKey = 'product_batch_id';
    public $incrementing = false;
    protected $keyType = 'string';

    const CREATED_AT = 'product_batch_created_at';
    const UPDATED_AT = 'product_batch_updated_at';
    
    protected $fillable = [
        'product_batch_id',
        'product_id',
        'product_batch_stock_in',
        'product_batch_stock_remaining',
        'product_batch_expired_date',
    ];

    protected $casts = [
        'product_batch_stock_in' => 'integer',
        'product_batch_stock_remaining' => 'integer',
        'product_batch_expired_date' => 'date',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id', 'product_id');
    }

    // --- Backward Compatibility Accessors ---

    public function getStockInAttribute() { return $this->product_batch_stock_in; }
    public function setStockInAttribute($value) { $this->product_batch_stock_in = $value; }

    public function getStockRemainingAttribute() { return $this->product_batch_stock_remaining; }
    public function setStockRemainingAttribute($value) { $this->product_batch_stock_remaining = $value; }

    public function getExpiredDateAttribute() { return $this->product_batch_expired_date; }
    public function setExpiredDateAttribute($value) { $this->product_batch_expired_date = $value; }

    public function getCreatedAtAttribute() { return $this->product_batch_created_at; }

    public function allocations(): HasMany
    {
        return $this->hasMany(BatchAllocation::class, 'product_batch_id', 'product_batch_id');
    }
}
