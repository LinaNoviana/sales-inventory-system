<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Product;
use App\Models\Order;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\ActivityLog;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Middleware\AuthAdminMiddleware;
use App\Http\Middleware\AuthSalesMiddleware;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- Public Routes ---
Route::get('/', function () {
    $recentProducts = Product::orderBy('product_created_at', 'desc')
        ->take(4)
        ->get();

    $bestVariantIds = DB::table('order_items')
        ->join('product_variants', 'order_items.product_variant_id', '=', 'product_variants.product_variant_id')
        ->join('orders', 'order_items.order_id', '=', 'orders.order_id')
        ->join('payments', 'orders.payment_id', '=', 'payments.payment_id')
        ->where('payments.payment_status', 'paid')
        ->where('orders.delivery_status', '!=', 'Cancelled')
        ->select('product_variants.product_variant_id', DB::raw('SUM(order_items.order_items_quantity) as total_qty'))
        ->groupBy('product_variants.product_variant_id')
        ->orderBy('total_qty', 'desc')
        ->take(5)
        ->pluck('product_variant_id');

    if ($bestVariantIds->isEmpty()) {
        $bestSellers = collect();
    } else {
        $bestSellers = \App\Models\ProductVariant::with('product')
            ->whereIn('product_variant_id', $bestVariantIds)
            ->get()
            ->sortBy(function($variant) use ($bestVariantIds) {
                return array_search($variant->product_variant_id, $bestVariantIds->toArray());
            });
    }
    
    $featuredProducts = Product::where('product_stock_status', 'In Stock')
        ->inRandomOrder()
        ->take(3)
        ->get();

    return view('home', compact('recentProducts', 'bestSellers', 'featuredProducts'));
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/shop', function (Request $request) {
    $sort = $request->query('sort', 'newest');
    $query = Product::with('variants');

    if ($sort === 'price_asc') {
        // Sort by minimum price derived from product_variants subquery
        $query->orderByRaw('(SELECT MIN(pv.product_variant_prices) FROM product_variants pv WHERE pv.product_id = products.product_id AND pv.product_variant_prices > 0) ASC');
    } elseif ($sort === 'price_desc') {
        $query->orderByRaw('(SELECT MIN(pv.product_variant_prices) FROM product_variants pv WHERE pv.product_id = products.product_id AND pv.product_variant_prices > 0) DESC');
    } else {
        $query->orderBy('product_created_at', 'desc');
    }

    $allProducts = $query->get();
    
    $products = $allProducts->where('product_stock_status', '!=', 'Out of Stock')->groupBy('product_name');
    $outOfStockProducts = $allProducts->where('product_stock_status', 'Out of Stock')->groupBy('product_name');

    return view('shop', compact('products', 'outOfStockProducts'));
})->name('shop');

// --- Admin/Sales Login ---
Route::get('/login', function () {
    if (session('employee_id')) {
        return session('role') === 'admin' ? redirect()->route('admin.dashboard') : redirect()->route('sales.dashboard');
    }
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $user = Employee::where('employee_email', $request->email)->first();

    if ($user && Hash::check($request->password, $user->employee_password)) {
        session([
            'employee_id' => $user->employee_id,
            'role' => $user->employee_role,
            'name' => $user->employee_name,
            'login_date' => date('Y-m-d'),
        ]);

        return $user->employee_role === 'admin' 
            ? redirect()->route('admin.dashboard') 
            : redirect()->route('sales.dashboard');
    }

    return back()->with('error', 'Invalid email or password.');
})->name('login.process');

Route::post('/logout', function () {
    session()->forget(['employee_id', 'role', 'name']);
    return redirect()->route('login');
})->name('logout');

// --- Forgot Password ---
Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->name('password.request');

Route::post('/forgot-password', function (Request $request) {
    $request->validate(['email' => 'required|email']);
    $user = Employee::where('employee_email', $request->email)->first();
    
    if (!$user) {
        return back()->with('error', 'Email not found.');
    }

    $token = Str::random(64);
    DB::table('employee_password_resets')->updateOrInsert(
        ['email' => $request->email],
        ['token' => $token, 'created_at' => now()]
    );

    // Manual Mail Logic
    \Illuminate\Support\Facades\Mail::send('emails.forgot-password', ['token' => $token, 'email' => $request->email], function($message) use($request){
        $message->to($request->email);
        $message->subject('Reset Password Notification');
    });

    return back()->with('status', 'We have emailed your password reset link!');
})->name('password.email');

Route::get('/reset-password/{token}', function ($token, Request $request) {
    return view('auth.reset-password', ['token' => $token, 'email' => $request->email]);
})->name('password.reset');

Route::post('/reset-password', function (Request $request) {
    $request->validate([
        'token' => 'required',
        'email' => 'required|email',
        'password' => 'required|min:8|confirmed',
    ]);

    $reset = DB::table('employee_password_resets')
        ->where('email', $request->email)
        ->where('token', $request->token)
        ->first();

    if (!$reset) {
        return back()->with('error', 'Invalid token.');
    }

    $user = Employee::where('employee_email', $request->email)->first();
    $user->employee_password = Hash::make($request->password);
    $user->save();

    DB::table('employee_password_resets')->where('email', $request->email)->delete();

    return redirect()->route('login')->with('status', 'Password has been reset!');
})->name('password.update');

// --- Customer Routes ---
Route::prefix('customer')->group(function () {
    Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('customer.login');
    Route::post('/login', [CustomerAuthController::class, 'login'])->name('customer.login.post');
    Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('customer.logout');
    Route::get('/register', [CustomerAuthController::class, 'showRegister'])->name('customer.register');
    Route::post('/register', [CustomerAuthController::class, 'register'])->name('customer.register.post');
    Route::get('/profile', [CustomerAuthController::class, 'showProfile'])->name('customer.profile');
    Route::post('/profile/update', [CustomerAuthController::class, 'updateProfile'])->name('customer.profile.update');

    // Password Reset
    Route::get('/forgot-password', [CustomerAuthController::class, 'showForgotPassword'])->name('customer.password.request');
    Route::post('/forgot-password', [CustomerAuthController::class, 'sendResetLink'])->name('customer.password.email');
    Route::get('/reset-password/{token}', [CustomerAuthController::class, 'showResetPassword'])->name('customer.password.reset');
    Route::post('/reset-password', [CustomerAuthController::class, 'resetPassword'])->name('customer.password.update');

    // Business Nego via Email Notification
    Route::post('/nego-notify', function (\Illuminate\Http\Request $request) {
        $customerId = session('customer_user_id');
        if (!$customerId || session('customer_role') !== 'business') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $customerName = $request->input('customer_name', session('customer_name', 'Business Customer'));
        $businessName = $request->input('business_name', '');
        $items = $request->input('items', '');
        $subtotal = $request->input('subtotal', 0);

        // Find the admin employee
        $admin = \App\Models\Employee::where('employee_role', 'admin')->first();

        $message = "Business customer {$customerName}" .
            ($businessName ? " ({$businessName})" : "") .
            " has sent a quotation request via email.";

        // Check if there's already an unread notification for this customer today to prevent spam
        $existingToday = \App\Models\Notification::where('notification_type', 'biz_nego_email')
            ->where('customer_id', $customerId)
            ->whereNull('notification_read_at')
            ->whereDate('notification_created_at', now()->toDateString())
            ->exists();

        if (!$existingToday) {
            \App\Models\Notification::create([
                'employee_id' => $admin ? $admin->employee_id : null,
                'notification_type' => 'biz_nego_email',
                'customer_id' => $customerId,
                'notification_message' => $message,
            ]);
        }

        return response()->json(['success' => true]);
    })->name('customer.nego.notify');

    // Personal Checkout via Email Notification
    Route::post('/checkout-notify', function (\Illuminate\Http\Request $request) {
        $customerId = session('customer_user_id');
        if (!$customerId) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $customerName = $request->input('customer_name', session('customer_name', 'Customer'));
        $items = $request->input('items', '');
        $subtotal = $request->input('subtotal', 0);

        // Find the admin employee
        $admin = \App\Models\Employee::where('employee_role', 'admin')->first();

        $message = "Customer {$customerName} has placed a new order via email.";

        // Check if there's already an unread notification for this customer today to prevent spam
        $existingToday = \App\Models\Notification::where('notification_type', 'pers_chk_email')
            ->where('customer_id', $customerId)
            ->whereNull('notification_read_at')
            ->whereDate('notification_created_at', now()->toDateString())
            ->exists();

        if (!$existingToday) {
            \App\Models\Notification::create([
                'employee_id' => $admin ? $admin->employee_id : null,
                'notification_type' => 'pers_chk_email',
                'customer_id' => $customerId,
                'notification_message' => $message,
            ]);
        }

        return response()->json(['success' => true]);
    })->name('customer.checkout.notify');
});

// --- Admin Protected Routes ---
Route::prefix('admin')->middleware(AuthAdminMiddleware::class)->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard/realtime', [AdminController::class, 'realtimeStats'])->name('dashboard.realtime');
    Route::get('/api/notifications', function() {
        $adminId = session('employee_id');
        $currentAdmin = Employee::where('employee_id', $adminId)->first() ?? Employee::where('employee_role', 'admin')->first();
        
        $pendingSalesNotifs = $currentAdmin
            ? \App\Models\Notification::where('employee_id', $currentAdmin->employee_id)->whereNull('notification_read_at')->where('notification_type', 'new_sales_order')->with('order')->latest()->get()
            : collect();

        $pendingBusinessUsers = Customer::where('customer_type', 'business')
                                    ->where('customer_status', 'pending')
                                    ->orderBy('customer_created_at', 'desc')
                                    ->get();

        // Sync stock notifications first!
        \App\Models\Notification::syncStockNotifications();

        $showLowStock = \App\Models\Notification::whereNull('notification_read_at')
            ->where('notification_type', 'low_stock')
            ->get();

        $showAutoZero = \App\Models\Notification::whereNull('notification_read_at')
            ->where('notification_type', 'stock_auto_zero')
            ->get();

        $showCritical = \App\Models\Notification::whereNull('notification_read_at')
            ->where('notification_type', 'critical_expiry')
            ->get();

        $showExpiring = \App\Models\Notification::whereNull('notification_read_at')
            ->where('notification_type', 'upcoming_expiry')
            ->get();

        // Business & Personal Email Notifications
        $showBusinessNego = \App\Models\Notification::whereNull('notification_read_at')
            ->whereIn('notification_type', ['biz_nego_email', 'pers_chk_email'])
            ->with('customer')
            ->latest()
            ->get();

        $productAlertDismissedDate = session('product_alert_dismissed_date');
        $productAlertsDismissedToday = ($productAlertDismissedDate === now()->toDateString());

        if ($productAlertsDismissedToday) {
            $showLowStock = collect();
            $showAutoZero = collect();
            $showCritical = collect();
            $showExpiring = collect();
        }

        $totalBell = ($pendingBusinessUsers ? $pendingBusinessUsers->count() : 0) 
            + $pendingSalesNotifs->count() 
            + $showLowStock->count() 
            + $showExpiring->count() 
            + $showCritical->count()
            + $showAutoZero->count()
            + $showBusinessNego->count();

        $html = view('admin.partials.notifications', compact(
            'pendingBusinessUsers', 'pendingSalesNotifs', 'showLowStock', 'showExpiring', 'showCritical', 'showAutoZero', 'showBusinessNego'
        ))->render();

        return response()->json([
            'unread_count' => $totalBell,
            'html' => $html
        ]);
    })->name('api.notifications');

    // Products
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::post('/products/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::get('/stock', [ProductController::class, 'stockManagement'])->name('products.stock');
    Route::post('/stock/{id}/batch', [ProductController::class, 'storeBatch'])->name('products.batch.store');

    // Orders
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/payment', [OrderController::class, 'payment'])->name('orders.payment');
    Route::post('/orders/payment/{id}', [OrderController::class, 'updatePaymentStatus'])->name('orders.payment_update');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{id}/edit', [OrderController::class, 'edit'])->name('orders.edit');
    Route::post('/orders/{id}', [OrderController::class, 'update'])->name('orders.update');
    Route::get('/orders/{id}/delivery', [OrderController::class, 'editDelivery'])->name('orders.delivery_edit');
    Route::post('/orders/{id}/delivery', [OrderController::class, 'updateDelivery'])->name('orders.delivery.update');
    Route::get('/orders/{id}/invoice', [OrderController::class, 'downloadInvoice'])->name('orders.invoice');
    Route::delete('/orders/{id}', [OrderController::class, 'destroy'])->name('orders.destroy');

    // Users (Customers)
    Route::get('/users', [AdminController::class, 'usersIndex'])->name('users.index');
    Route::get('/users/requests', [AdminController::class, 'usersRequests'])->name('users.requests');
    Route::post('/users/{id}/approve', [AdminController::class, 'approveUser'])->name('users.approve');
    Route::post('/users/{id}/reject', [AdminController::class, 'rejectUser'])->name('users.reject');
    Route::get('/users/{id}', [AdminController::class, 'usersShow'])->name('users.show');
    Route::put('/users/{id}/email', [AdminController::class, 'updateEmail'])->name('users.update_email');

    // Profile
    Route::post('/profile/update', [AdminController::class, 'updateProfile'])->name('profile.update');

    // Reports
    Route::get('/reports', [AdminController::class, 'reportIndex'])->name('report.index');

    // System Settings
    Route::get('/settings', function () {
        $currentTax = \Illuminate\Support\Facades\Cache::get('tax_rate', 11);
        $taxName = \Illuminate\Support\Facades\Cache::get('tax_name', 'GST');
        return view('admin.settings.index', compact('currentTax', 'taxName'));
    })->name('settings.index');

    Route::post('/settings', function (Request $request) {
        $request->validate([
            'tax_rate' => 'required|numeric|min:0|max:100'
        ]);
        \Illuminate\Support\Facades\Cache::forever('tax_rate', $request->tax_rate);
        \Illuminate\Support\Facades\Cache::forever('tax_name', 'goods and services tax (GST)');
        return back()->with('success', 'Tax settings updated successfully!');
    })->name('settings.update');

    // Activity Logs
    Route::get('/activity-logs', [\App\Http\Controllers\Admin\ActivityLogController::class, 'index'])->name('activity-logs.index');
});

// --- Sales Protected Routes ---
Route::prefix('sales')->middleware(AuthSalesMiddleware::class)->name('sales.')->group(function () {
    Route::get('/dashboard', function (Request $request) {
        $employeeId = session('employee_id');
        $customerIds = Customer::where('employee_id', $employeeId)->pluck('customer_id');

        $totalSalesThisMonth = Order::whereIn('customer_id', $customerIds)
            ->whereHas('payment', function($q) { $q->where('payment_status', 'paid'); })
            ->whereMonth('order_created_at', now()->month)
            ->whereYear('order_created_at', now()->year)
            ->sum('order_total');

        $totalSalesLastMonth = Order::whereIn('customer_id', $customerIds)
            ->whereHas('payment', function($q) { $q->where('payment_status', 'paid'); })
            ->whereMonth('order_created_at', now()->subMonth()->month)
            ->whereYear('order_created_at', now()->subMonth()->year)
            ->sum('order_total');

        $totalSalesAllTime = Order::whereIn('customer_id', $customerIds)
            ->whereHas('payment', function($q) { $q->where('payment_status', 'paid'); })
            ->sum('order_total');

        $activeOrders = Order::whereIn('customer_id', $customerIds)
            ->whereNotIn('delivery_status', ['Delivered', 'Cancelled'])
            ->count();

        $totalCustomers = $customerIds->count();

        $monthlySales = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $sales = Order::whereIn('customer_id', $customerIds)
                ->whereHas('payment', function($q) { $q->where('payment_status', 'paid'); })
                ->whereMonth('order_created_at', $month->month)
                ->whereYear('order_created_at', $month->year)
                ->sum('order_total');
            $monthlySales[] = [
                'month' => $month->format('M'),
                'total' => $sales
            ];
        }

        $recentOrders = Order::whereIn('customer_id', $customerIds)
            ->orderBy('order_created_at', 'desc')
            ->take(5)
            ->get();

        $salesUser = Employee::find($employeeId);
        $newCustomersThisMonth = Customer::where('employee_id', $employeeId)
            ->whereMonth('customer_created_at', now()->month)
            ->whereYear('customer_created_at', now()->year)
            ->count();

        $filterYear = $request->query('year', now()->year);
        $availableYears = Order::selectRaw('YEAR(order_created_at) as year')->distinct()->pluck('year')->filter()->toArray();
        if (empty($availableYears)) $availableYears = [now()->year];

        $monthLabels = [];
        $monthlyData = [];
        for ($i = 1; $i <= 12; $i++) {
            $monthLabels[] = date('M', mktime(0, 0, 0, $i, 1));
            $sales = Order::whereIn('customer_id', $customerIds)
                ->whereHas('payment', function($q) { $q->where('payment_status', 'paid'); })
                ->whereMonth('order_created_at', $i)
                ->whereYear('order_created_at', $filterYear)
                ->sum('order_total');
            $monthlyData[] = $sales / 1000000;
        }

        return view('sales.dashboard', compact(
            'totalSalesThisMonth', 'totalSalesLastMonth', 'totalSalesAllTime',
            'activeOrders', 'totalCustomers', 'monthlySales', 'recentOrders',
            'salesUser', 'newCustomersThisMonth', 'filterYear', 'availableYears', 'monthLabels', 'monthlyData'
        ));
    })->name('dashboard');

    Route::get('/catalog', function (Request $request) {
        $query = Product::with('variants');
        if ($request->has('search')) {
            $search = $request->search;
            $query->where('product_name', 'like', '%' . $search . '%')
                  ->orWhereHas('variants', fn($vq) => $vq->where('product_variant_type', 'like', '%' . $search . '%'));
        }
        $products = $query->get()->groupBy('product_name');
        return view('sales.catalog.index', compact('products'));
    })->name('catalog.index');

    Route::get('/stock', function (Request $request) {
        $query = Product::with('variants');
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('product_name', 'like', '%' . $search . '%')
                  ->orWhereHas('variants', fn($vq) => $vq->where('product_variant_type', 'like', '%' . $search . '%'));
            });
        }
        $products = $query->paginate(10);
        return view('sales.stock.index', compact('products'));
    })->name('stock.index');

    Route::get('/orders/create', function () {
        $employeeId = session('employee_id');
        $customers = Customer::where('employee_id', $employeeId)->get();
        $products = Product::where('product_stock_status', '!=', 'Out of stock')->with('variants')->get();
        $taxRate = \Illuminate\Support\Facades\Cache::get('tax_rate', 11);
        $taxName = \Illuminate\Support\Facades\Cache::get('tax_name', 'GST');
        
        $productsByDisplayName = [];
        foreach ($products as $p) {
            $displayName = $p->product_name . ($p->variant ? " - " . $p->variant : "");
            $sizes = [];
            $priceData = is_array($p->variant_prices) ? $p->variant_prices : [];
            $totalGrams = $p->qty ?? 0;

            foreach ($priceData as $size => $price) {
                $sizeLower = strtolower($size);
                $grams = 0;
                if (str_contains($sizeLower, 'kg')) {
                    $grams = (float)str_replace('kg', '', $sizeLower) * 1000;
                } elseif (str_contains($sizeLower, 'gr') || str_contains($sizeLower, 'g')) {
                    $grams = (float)preg_replace('/[^0-9.]/', '', $sizeLower);
                }
                
                $stockForSize = $grams > 0 ? floor($totalGrams / $grams) : 0;
                $sizes[] = [
                    'id' => $p->product_id, 
                    'size' => $size, 
                    'price' => $price,
                    'stock' => $stockForSize,
                    'total_kg' => $totalGrams / 1000
                ];
            }
            $productsByDisplayName[$displayName] = $sizes;
        }

        $productDisplayNames = array_keys($productsByDisplayName);

        $customersJs = $customers->mapWithKeys(function($c) {
            return [$c->customer_id => [
                'phone' => ($c->customer_phone_code ? ('+' . ltrim($c->customer_phone_code, '+') . ' ') : '') . ($c->customer_phone_number ?? '-'),
                'type' => (in_array(strtolower($c->customer_type), ['personal', 'business']) 
                            ? ucfirst($c->customer_type) 
                            : ((bool) preg_match('/\b(PT|CV|UD|TBK|Tbk|Toko|Store|Shop|Inc|Ltd)\b/i', $c->customer_name) ? 'Business' : 'Personal')),
                'address' => $c->customer_address ?? ''
            ]];
        });

        return view('sales.orders.create', compact('customers', 'products', 'productsByDisplayName', 'productDisplayNames', 'taxRate', 'taxName', 'customersJs'));
    })->name('orders.create');

    Route::get('/orders/history', function (Request $request) {
        $employeeId = session('employee_id');
        $customerIds = Customer::where('employee_id', $employeeId)->pluck('customer_id');
        $query = Order::whereIn('customer_id', $customerIds);
        if ($request->has('search')) {
            $query->where('order_id', 'like', '%' . $request->search . '%');
        }
        $orders = $query->orderBy('order_created_at', 'desc')->paginate(10);
        return view('sales.orders.history', compact('orders'));
    })->name('orders.history');

    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.detail');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');

    Route::get('/customers', function (Request $request) {
        $employeeId = session('employee_id');
        $query = Customer::where('employee_id', $employeeId);
        if ($request->has('search') && $request->search != '') {
            $query->where(function($q) use ($request) {
                $q->where('customer_name', 'like', '%' . $request->search . '%')
                  ->orWhere('customer_phone_number', 'like', '%' . $request->search . '%');
            });
        }
        if ($request->has('type') && $request->type != 'All Types' && $request->type != '') {
            $query->where('customer_type', $request->type);
        }
        $customers = $query->paginate(10);
        return view('sales.customers.index', compact('customers'));
    })->name('customers.index');

    Route::get('/customers/create', function () { return view('sales.customers.create'); })->name('customers.create');
    Route::post('/customers', function (Request $request) {
        $employeeId = session('employee_id');
        
        $rules = [
            'name' => 'required|string|max:70',
            'email' => 'required|email|unique:customers,customer_email',
            'customer_type' => 'required|in:personal,business',
            'country_code' => 'required|string|max:5',
            'phone_number' => 'required|string|max:14',
            'country' => 'required|string|max:50',
            'city' => 'required|string|max:50',
            'full_address' => 'required|string|max:500',
        ];

        if ($request->input('customer_type') === 'business') {
            $rules['npwp_document'] = 'required|file|mimes:pdf,jpg,jpeg,png|max:2048';
        }

        $validated = $request->validate($rules);

        $npwpPath = null;
        if ($request->input('customer_type') === 'business' && $request->hasFile('npwp_document')) {
            $file = $request->file('npwp_document');
            $filename = time() . '_' . $file->getClientOriginalName();
            $npwpPath = $file->storeAs('npwp', $filename, 'public');
        }

        $employee = Employee::where('employee_id', $employeeId)->first();

        Customer::create([
            'customer_name' => $validated['name'],
            'customer_email' => $validated['email'],
            'customer_type' => $validated['customer_type'],
            'customer_phone_code' => $validated['country_code'],
            'customer_phone_number' => $validated['phone_number'],
            'customer_country' => $validated['country'],
            'customer_city' => $validated['city'],
            'customer_address' => $validated['full_address'],
            'customer_npwp' => $npwpPath,
            'employee_id' => $employeeId,
            'customer_status' => 'created',
        ]);
        return redirect()->route('sales.customers.index')->with('success', 'Lead created successfully.');
    })->name('customers.store');

    Route::post('/profile/update', [AdminController::class, 'updateProfile'])->name('profile.update');
    Route::get('/api/notifications', function() {
        $salesUserId = session('employee_id');
        if (!$salesUserId && session('role') === 'sales') {
            $fallbackSales = Employee::where('employee_role', 'sales')->first();
            $salesUserId = $fallbackSales?->employee_id;
        }

        $salesNotifs = $salesUserId
            ? \App\Models\Notification::where('employee_id', $salesUserId)
                ->whereIn('notification_type', ['order_approved', 'order_rejected'])
                ->whereNull('notification_read_at')
                ->with('order')
                ->latest()->get()
            : collect();

        $unread_count = $salesNotifs->count();
        $html = view('sales.partials.notifications', compact('salesNotifs', 'salesUserId'))->render();

        return response()->json([
            'unread_count' => $unread_count,
            'html' => $html
        ]);
    })->name('api.notifications.sales');

    // Activity Logs
    Route::get('/activity-logs', function (Request $request) {
        $employeeId = session('employee_id');
        if (!$employeeId) {
            $salesUser = Employee::where('employee_role', 'sales')->first();
            $employeeId = $salesUser ? $salesUser->employee_id : null;
        }

        $query = ActivityLog::query()->where('employee_id', $employeeId);
        
        // Cek filter tipe
        if ($request->has('type') && $request->type != 'all') {
            $type = $request->type;
            if ($type === 'Customer') {
                $query->where('logs_model_type', 'Employee');
            } else {
                $query->where('logs_model_type', $type);
            }
        }

        if ($request->has('month') && $request->month != 'all') $query->whereMonth('logs_created_at', $request->month);
        if ($request->has('year') && $request->year != 'all') $query->whereYear('logs_created_at', $request->year);

        $allSalesLogIds = ActivityLog::where('employee_id', $employeeId)->orderBy('logs_id', 'asc')->pluck('logs_id')->toArray();
        $logs = $query->with('employee')->orderBy('logs_created_at', 'desc')->paginate(20);

        foreach ($logs as $log) {
            $customId = "-";
            if ($log->logs_model_type === 'Product') {
                $product = Product::find($log->logs_id_target);
                if ($product) {
                    $prefix = '';
                    $variantType = strtolower($product->variant ?? '');
                    if (str_contains($variantType, 'ground')) $prefix = 'GR';
                    elseif (str_contains($variantType, 'whole')) $prefix = 'WB';
                    else $prefix = 'PR';
                    $customId = $prefix . str_pad($product->product_id, 3, '0', STR_PAD_LEFT);
                }
            } elseif ($log->logs_model_type === 'Order') {
                $order = Order::find($log->logs_id_target);
                if ($order) $customId = $order->order_id;
            } elseif ($log->logs_model_type === 'Employee') {
                $user = Employee::find($log->logs_id_target);
                if ($user) $customId = $user->employee_name;
            }
            $log->setAttribute('custom_id', $customId);
            $index = array_search($log->logs_id, $allSalesLogIds);
            $log->setAttribute('record_id', 'SL' . str_pad($index + 1, 3, '0', STR_PAD_LEFT));
        }

        $currentYear = now()->year;
        $currentMonth = now()->month;

        if ($request->has('export') && $request->export === 'pdf') {
            $allLogs = $query->with('employee')->orderBy('logs_created_at', 'desc')->get();
            
            // Re-apply the formatting logic for the export collection
            foreach ($allLogs as $log) {
                $customId = "-";
                if ($log->logs_model_type === 'Product') {
                    $product = Product::find($log->logs_id_target);
                    if ($product) {
                        $prefix = '';
                        $variantType = strtolower($product->variant ?? '');
                        if (str_contains($variantType, 'ground')) $prefix = 'GR';
                        elseif (str_contains($variantType, 'whole')) $prefix = 'WB';
                        else $prefix = 'PR';
                        $customId = $prefix . str_pad($product->product_id, 3, '0', STR_PAD_LEFT);
                    }
                } elseif ($log->logs_model_type === 'Order') {
                    $order = Order::find($log->logs_id_target);
                    if ($order) $customId = $order->order_id;
                } elseif ($log->logs_model_type === 'Employee') {
                    $user = Employee::find($log->logs_id_target);
                    if ($user) $customId = $user->employee_name;
                }
                $log->setAttribute('custom_id', $customId);
                $index = array_search($log->logs_id, $allSalesLogIds);
                $log->setAttribute('record_id', 'SL' . str_pad($index + 1, 3, '0', STR_PAD_LEFT));
            }

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('sales.activity_logs.pdf', ['logs' => $allLogs])->setPaper('a4', 'portrait');
            return $pdf->download('activity-log-' . now()->format('Y-m-d') . '.pdf');
        }

        return view('sales.activity_logs.index', compact('logs', 'currentYear', 'currentMonth'));
    })->name('activity-logs.index');
});

Route::post('/notifications/mark-read', [OrderController::class, 'markNotificationsRead'])->name('notifications.mark_read');