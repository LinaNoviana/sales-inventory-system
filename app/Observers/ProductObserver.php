<?php

namespace App\Observers;

use App\Models\Product;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class ProductObserver
{
    /**
     * Handle the Product "created" event.
     */
    public function created(Product $product): void
    {
        ActivityLog::create([
            'employee_id' => session('employee_id') ?? Auth::id(),
            'logs_action_type' => 'created',
            'logs_model_type' => 'Product',
            'logs_id_target' => $product->product_id,
            'logs_description' => "Created new product: {$product->product_name}"
        ]);
    }

    /**
     * Handle the Product "updated" event.
     */
    public function updated(Product $product): void
    {
        // Hanya log jika ada perubahan data asli (bukan sekedar timestamps)
        $dirty = $product->getDirty();
        
        if (isset($dirty['updated_at'])) {
            unset($dirty['updated_at']);
        }
        
        if (count($dirty) > 0) {
            ActivityLog::create([
                'employee_id' => session('employee_id') ?? Auth::id(),
                'logs_action_type' => 'updated',
                'logs_model_type' => 'Product',
                'logs_id_target' => $product->product_id,
                'logs_description' => "Updated product details: {$product->product_name}"
            ]);
        }
    }

    /**
     * Handle the Product "deleted" event.
     */
    public function deleted(Product $product): void
    {
        ActivityLog::create([
            'employee_id' => session('employee_id') ?? Auth::id(),
            'logs_action_type' => 'deleted',
            'logs_model_type' => 'Product',
            'logs_id_target' => $product->product_id,
            'logs_description' => "Deleted product: {$product->product_name}"
        ]);
    }
}
