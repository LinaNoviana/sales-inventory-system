<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Auto-sync stock statuses based on batch expiry once a day
        try {
            \App\Models\Product::syncAllStockFromBatches();
        } catch (\Exception $e) {
            // Ignore if DB not ready
        }

        // Observers removed - explicit ActivityLog::create() calls are used in controllers instead
        // \App\Models\Product::observe(\App\Observers\ProductObserver::class);
        // \App\Models\Order::observe(\App\Observers\OrderObserver::class);

        // Inject pending business requests into the admin layout for notifications
        \Illuminate\Support\Facades\View::composer('layouts.admin', function ($view) {
            $pendingBusinessUsers = \App\Models\Customer::where('customer_type', 'business')
                                        ->where('customer_status', 'pending')
                                        ->orderBy('customer_created_at', 'desc')
                                        ->get();
            $view->with('pendingBusinessUsers', $pendingBusinessUsers);
        });
    }
}
