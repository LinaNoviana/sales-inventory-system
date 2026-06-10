<?php

namespace App\Observers;

use App\Models\Order;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class OrderObserver
{
    /**
     * Handle the Order "created" event.
     */
    public function created(Order $order): void
    {
        ActivityLog::create([
            'employee_id' => session('employee_id') ?? Auth::id(),
            'logs_action_type' => 'created',
            'logs_model_type' => 'Order',
            'logs_id_target' => $order->order_id,
            'logs_description' => "Created new order: {$order->order_id}"
        ]);
    }

    /**
     * Handle the Order "updated" event.
     */
    public function updated(Order $order): void
    {
        $dirty = $order->getDirty();
        
        // Buat logic pengecualian untuk update_at kosong
        if (isset($dirty['updated_at'])) {
            unset($dirty['updated_at']);
        }

        if (count($dirty) > 0 || (!empty($order->item_changes) && is_array($order->item_changes))) {
            $changesDescription = [];

            if (isset($dirty['status'])) {
                $changesDescription[] = "Status changed from {$order->getOriginal('status')} to {$dirty['status']}";
            }
            if (isset($order->item_changes) && is_array($order->item_changes) && count($order->item_changes) > 0) {
                $changesDescription = array_merge($changesDescription, $order->item_changes);
            } elseif (isset($dirty['total'])) {
                $changesDescription[] = "Order totals modified";
            }

            $desc = count($changesDescription) > 0 
                ? implode(', ', $changesDescription) 
                : "Updated order details for {$order->order_id}";

            ActivityLog::create([
                'employee_id' => session('employee_id') ?? Auth::id(),
                'logs_action_type' => 'updated',
                'logs_model_type' => 'Order',
                'logs_id_target' => $order->order_id,
                'logs_description' => $desc
            ]);
        }
    }

    /**
     * Handle the Order "deleted" event.
     */
    public function deleted(Order $order): void
    {
        ActivityLog::create([
            'employee_id' => session('employee_id') ?? Auth::id(),
            'logs_action_type' => 'deleted',
            'logs_model_type' => 'Order',
            'logs_id_target' => $order->order_id,
            'logs_description' => "Deleted order: {$order->order_id}"
        ]);
    }
}
