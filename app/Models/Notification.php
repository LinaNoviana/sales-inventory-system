<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    protected $table = 'notifications';
    protected $primaryKey = 'notification_id';

    protected $fillable = [
        'employee_id',
        'notification_type',
        'order_id',
        'product_id',
        'customer_id',
        'notification_message',
        'notification_read_at',
    ];

    protected $casts = [
        'notification_read_at' => 'datetime',
    ];

    const CREATED_AT = 'notification_created_at';
    const UPDATED_AT = 'notification_updated_at';

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function isUnread(): bool
    {
        return is_null($this->notification_read_at);
    }

    /**
     * Calculate remaining days to expiry for batch notifications.
     */
    public function getDaysToExpiry(): ?int
    {
        if (preg_match('/batch\s+#([A-Za-z0-9]+)/i', $this->notification_message, $matches)) {
            $batchId = $matches[1];
            $batch = \App\Models\ProductBatch::find($batchId);
            if ($batch && $batch->product_batch_expired_date) {
                $expiry = \Carbon\Carbon::parse($batch->product_batch_expired_date);
                return (int) now()->startOfDay()->diffInDays($expiry->startOfDay(), false);
            }
        }
        return null;
    }

    public static function syncStockNotifications()
    {
        // 1. Sync Low Stock Notifications
        $lowStockProducts = Product::where('product_stock_status', 'Low Stock')->get();
        $lowStockProductIds = $lowStockProducts->pluck('product_id')->toArray();

        foreach ($lowStockProducts as $product) {
            $message = "{$product->name} ({$product->variant}) only " . (($product->qty / 1000) + 0) . " kg remaining.";
            
            // Check if there is already an unread low_stock notification for this product
            $exists = self::where('product_id', $product->product_id)
                ->where('notification_type', 'low_stock')
                ->whereNull('notification_read_at')
                ->exists();
            if (!$exists) {
                self::create([
                    'product_id' => $product->product_id,
                    'notification_type' => 'low_stock',
                    'notification_message' => $message,
                ]);
            }
        }

        // Mark as read any unread low_stock notifications for products that are no longer low stock
        self::where('notification_type', 'low_stock')
            ->whereNull('notification_read_at')
            ->whereNotIn('product_id', $lowStockProductIds)
            ->update(['notification_read_at' => now()]);

        // 2. Sync Expiry Notifications (Auto-Zero, Critical, Upcoming Expiry)
        // Auto-Zero (0-15 Days)
        $autoZeroBatches = ProductBatch::with('product')
            ->where('product_batch_stock_remaining', '>', 0)
            ->whereNotNull('product_batch_expired_date')
            ->whereBetween('product_batch_expired_date', [now()->toDateString(), now()->addDays(15)->toDateString()])
            ->get();
        
        $autoZeroProductIds = [];
        foreach ($autoZeroBatches as $batch) {
            if (!$batch->product) continue;
            $autoZeroProductIds[] = $batch->product_id;
            $message = "Batch #{$batch->product_batch_id} ({$batch->product->name}) reached <= 15 days limit. Stock has been auto-disabled.";
            
            $exists = self::where('product_id', $batch->product_id)
                ->where('notification_type', 'stock_auto_zero')
                ->whereNull('notification_read_at')
                ->exists();
            if (!$exists) {
                self::create([
                    'product_id' => $batch->product_id,
                    'notification_type' => 'stock_auto_zero',
                    'notification_message' => $message,
                ]);
            }
        }
        self::where('notification_type', 'stock_auto_zero')
            ->whereNull('notification_read_at')
            ->whereNotIn('product_id', $autoZeroProductIds)
            ->update(['notification_read_at' => now()]);

        // Critical Expiry (16-30 Days)
        $criticalBatches = ProductBatch::with('product')
            ->where('product_batch_stock_remaining', '>', 0)
            ->whereNotNull('product_batch_expired_date')
            ->whereBetween('product_batch_expired_date', [now()->addDays(16)->toDateString(), now()->addDays(30)->toDateString()])
            ->get();

        $criticalProductIds = [];
        foreach ($criticalBatches as $batch) {
            if (!$batch->product) continue;
            $criticalProductIds[] = $batch->product_id;
            $daysLeft = now()->startOfDay()->diffInDays($batch->product_batch_expired_date->startOfDay(), false);
            $message = "Batch #{$batch->product_batch_id} for {$batch->product->name} is expiring in {$daysLeft} days. PUSH SALES NOW!";

            $exists = self::where('product_id', $batch->product_id)
                ->where('notification_type', 'critical_expiry')
                ->whereNull('notification_read_at')
                ->exists();
            if (!$exists) {
                self::create([
                    'product_id' => $batch->product_id,
                    'notification_type' => 'critical_expiry',
                    'notification_message' => $message,
                ]);
            }
        }
        self::where('notification_type', 'critical_expiry')
            ->whereNull('notification_read_at')
            ->whereNotIn('product_id', $criticalProductIds)
            ->update(['notification_read_at' => now()]);

        // Upcoming Expiry (31-75 Days)
        $expiringSoonBatches = ProductBatch::with('product')
            ->where('product_batch_stock_remaining', '>', 0)
            ->whereNotNull('product_batch_expired_date')
            ->whereBetween('product_batch_expired_date', [now()->addDays(31)->toDateString(), now()->addDays(75)->toDateString()])
            ->get();

        $expiringProductIds = [];
        foreach ($expiringSoonBatches as $batch) {
            if (!$batch->product) continue;
            $expiringProductIds[] = $batch->product_id;
            $message = "{$batch->product->name} ({$batch->product->variant}) — batch #{$batch->product_batch_id} expires {$batch->product_batch_expired_date->format('d M Y')}.";

            $exists = self::where('product_id', $batch->product_id)
                ->where('notification_type', 'upcoming_expiry')
                ->whereNull('notification_read_at')
                ->exists();
            if (!$exists) {
                self::create([
                    'product_id' => $batch->product_id,
                    'notification_type' => 'upcoming_expiry',
                    'notification_message' => $message,
                ]);
            }
        }
        self::where('notification_type', 'upcoming_expiry')
            ->whereNull('notification_read_at')
            ->whereNotIn('product_id', $expiringProductIds)
            ->update(['notification_read_at' => now()]);
    }
}
