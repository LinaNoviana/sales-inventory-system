<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;

class Order extends Model
{
    protected $primaryKey = 'order_id';
    public $incrementing = false;
    protected $keyType = 'string';

    public $item_changes = null;

    const CREATED_AT = 'order_created_at';
    const UPDATED_AT = 'order_updated_at';

    protected $fillable = [
        'order_id',
        'customer_id',
        'customer_name',
        'payment_id',
        'delivery_id',
        'payment_status',
        'delivery_status',
        'order_source',
        'order_subtotal',
        'order_tax',
        'order_shipping_fee',
        'order_total',
        'order_notes',
        'order_cancel_reason',
    ];

    protected $casts = [
        'order_subtotal' => 'decimal:2',
        'order_tax' => 'decimal:2',
        'order_shipping_fee' => 'decimal:2',
        'order_total' => 'decimal:2',
    ];

    // --- Backward Compatibility Accessors ---
    public function getSourceAttribute() { return $this->order_source; }
    public function setSourceAttribute($value) { $this->order_source = $value; }

    public function getStatusAttribute() { return strtolower($this->delivery_status ?? ''); }
    public function setStatusAttribute($value) { $this->delivery_status = ucfirst(strtolower($value)); }

    public function getSubtotalAttribute() { return $this->order_subtotal; }
    public function setSubtotalAttribute($value) { $this->order_subtotal = $value; }

    public function getTaxAttribute() { return $this->order_tax; }
    public function setTaxAttribute($value) { $this->order_tax = $value; }

    public function getCreatedAtAttribute() { return $this->order_created_at; }

    public function getShippingAttribute() { return $this->order_shipping_fee; }
    public function setShippingAttribute($value) { $this->order_shipping_fee = $value; }

    public function getTotalAttribute() { return $this->order_total; }
    public function setTotalAttribute($value) { $this->order_total = $value; }

    public function getNotesAttribute() { return $this->order_notes; }
    public function setNotesAttribute($value) { $this->order_notes = $value; }

    public function getCancelReasonAttribute() { return $this->order_cancel_reason; }
    public function setCancelReasonAttribute($value) { $this->order_cancel_reason = $value; }

    public function getTrackingIdAttribute() { return $this->delivery_id; }
    public function setTrackingIdAttribute($value) { $this->delivery_id = $value; }

    public function getTrackingStatusAttribute() { return $this->delivery_status; }
    public function setTrackingStatusAttribute($value) { $this->delivery_status = $value; }

    public function getResiAttribute()
    {
        $shippedDelivery = $this->deliveries->where('delivery_status', 'Shipped')->first();
        return $shippedDelivery ? $shippedDelivery->delivery_resi : null;
    }

    public function getTrackingUrlAttribute()
    {
        $shippedDelivery = $this->deliveries->where('delivery_status', 'Shipped')->first();
        return $shippedDelivery ? $shippedDelivery->tracking_url : null;
    }

    public function getShippingServiceAttribute()
    {
        $shippedDelivery = $this->deliveries->where('delivery_status', 'Shipped')->first();
        return $shippedDelivery ? $shippedDelivery->delivery_type : null;
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class, 'order_id', 'order_id');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    public function deliveries()
    {
        return $this->hasMany(Delivery::class, 'order_id')->orderBy('delivery_created_at', 'desc');
    }

    public function trackings()
    {
        return $this->deliveries();
    }

    /**
     * Automatically cancel orders that are unpaid for more than 24 hours.
     */
    public static function autoCancelUnpaidOrders()
    {
        $expiredOrders = self::whereHas('payment', function ($query) {
            $query->where('payment_status', 'unpaid');
        })
            ->whereNotIn('delivery_status', ['Cancelled', 'Delivered'])
            ->where('order_created_at', '<', now()->subHours(1))
            ->get();
            
        foreach ($expiredOrders as $order) {
            DB::transaction(function() use ($order) {
                $order->delivery_status = 'Cancelled';
                $order->order_cancel_reason = 'Automatic canceled because no payment within 1 hour';
                $order->save();
                
                // Log to delivery (update the single delivery record)
                Delivery::updateOrCreate(
                    ['order_id' => $order->order_id],
                    [
                        'delivery_status'   => 'Cancelled',
                        'delivery_type'     => 'System Auto Cancel',
                        'delivery_note'     => 'System automatically cancelled this order due to lack of payment within 1 hour.',
                    ]
                );
                
                // Restock items (Restore Batches)
                foreach ($order->orderItems as $item) {
                    $allocs = BatchAllocation::where('order_item_id', $item->order_items_id)->get();
                    foreach ($allocs as $alloc) {
                        $batch = ProductBatch::find($alloc->product_batch_id);
                        if ($batch) {
                            $batch->product_batch_stock_remaining += $alloc->quantity;
                            $batch->save();
                        }
                    }
                    
                    // Sync product stock
                    $product = $item->product;
                    if ($product) {
                        $product->syncStockFromBatches();
                    }
                }
            });
        }
    }
}
