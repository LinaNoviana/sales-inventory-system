<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\PageView;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\BusinessAccountStatusMail;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        Order::autoCancelUnpaidOrders();
        
        // Get all products
        $products = Product::all();

        // Time logic for current vs last month
        $currentMonth = now()->month;
        $currentYear = now()->year;
        $lastMonthDate = now()->subMonth();
        $lastMonth = $lastMonthDate->month;
        $lastMonthYear = $lastMonthDate->year;
        
        $currentMonthTotalOrders = Order::where('delivery_status', '!=', 'Cancelled')
            ->whereMonth('order_created_at', $currentMonth)
            ->whereYear('order_created_at', $currentYear)
            ->count();
            
        $lastMonthTotalOrders = Order::where('delivery_status', '!=', 'Cancelled')
            ->whereMonth('order_created_at', $lastMonth)
            ->whereYear('order_created_at', $lastMonthYear)
            ->count();
            
        $totalSalesChange = $lastMonthTotalOrders > 0 
            ? (($currentMonthTotalOrders - $lastMonthTotalOrders) / $lastMonthTotalOrders) * 100 
            : ($currentMonthTotalOrders > 0 ? 100 : 0);

        $currentMonthPaidOrders = Order::whereHas('payment', function($q) { $q->where('payment_status', 'paid'); })
            ->whereMonth('order_created_at', $currentMonth)
            ->whereYear('order_created_at', $currentYear)
            ->count();
            
        $lastMonthPaidOrders = Order::whereHas('payment', function($q) { $q->where('payment_status', 'paid'); })
            ->whereMonth('order_created_at', $lastMonth)
            ->whereYear('order_created_at', $lastMonthYear)
            ->count();
            
        $paidOrdersChange = $lastMonthPaidOrders > 0 
            ? (($currentMonthPaidOrders - $lastMonthPaidOrders) / $lastMonthPaidOrders) * 100 
            : ($currentMonthPaidOrders > 0 ? 100 : 0);

        $currentMonthIncome = Order::whereHas('payment', function($q) { $q->where('payment_status', 'paid'); })
            ->whereMonth('order_created_at', $currentMonth)
            ->whereYear('order_created_at', $currentYear)
            ->sum('order_total');
        $lastMonthIncome = Order::whereHas('payment', function($q) { $q->where('payment_status', 'paid'); })
            ->whereMonth('order_created_at', $lastMonth)
            ->whereYear('order_created_at', $lastMonthYear)
            ->sum('order_total');
        
        $incomeChange = $lastMonthIncome > 0 
            ? (($currentMonthIncome - $lastMonthIncome) / $lastMonthIncome) * 100 
            : ($currentMonthIncome > 0 ? 100 : 0);

        // Calculate PageViews for current and last month
        $currentMonthPageViews = PageView::whereMonth('created_at', $currentMonth)
            ->whereYear('created_at', $currentYear)
            ->count();
        $lastMonthPageViews = PageView::whereMonth('created_at', $lastMonth)
            ->whereYear('created_at', $lastMonthYear)
            ->count();
        
        $pageViewsChange = $lastMonthPageViews > 0
            ? (($currentMonthPageViews - $lastMonthPageViews) / $lastMonthPageViews) * 100
            : ($currentMonthPageViews > 0 ? 100 : 0);

        // Quarter Filter for Revenue & Visitors
        $currentQ = ceil($currentMonth / 3);
        $qParam = $request->query('q', $currentYear . '-' . $currentQ);
        $paramParts = explode('-', $qParam);
        if (count($paramParts) == 2) {
            $selectedYear = (int)$paramParts[0];
            $selectedQuarter = (int)$paramParts[1];
        } else {
            $selectedYear = $currentYear;
            $selectedQuarter = $currentQ;
        }

        $startMonth = ($selectedQuarter - 1) * 3 + 1;
        $endMonth = $startMonth + 2;

        $revenueData = [];
        $revenueLabels = [];
        $visitorsData = [];
        $visitorsLabels = [];
        
        $quarterRevenueTotal = 0;
        $quarterVisitorsTotal = 0;

        for ($m = $startMonth; $m <= $endMonth; $m++) {
            $monthDate = \Carbon\Carbon::createFromDate($selectedYear, $m, 1);
            $revenueLabels[] = $monthDate->format('M'); // Only month name
            $visitorsLabels[] = $monthDate->format('M');
            
            // Limit to past/current month to avoid showing data for future dates in the current quarter
            if ($monthDate->startOfMonth() <= now()->startOfMonth()) {
                $rev = Order::whereHas('payment', function($q) { $q->where('payment_status', 'paid'); })
                    ->whereMonth('order_created_at', $m)
                    ->whereYear('order_created_at', $selectedYear)
                    ->sum('order_total');
                $revenueData[] = $rev / 1000000;
                $quarterRevenueTotal += $rev;
                    
                $vis = PageView::whereMonth('created_at', $m)
                    ->whereYear('created_at', $selectedYear)
                    ->count();
                $visitorsData[] = $vis;
                $quarterVisitorsTotal += $vis;
            } else {
                $revenueData[] = 0;
                $visitorsData[] = 0;
            }
        }

        // Generate options for the Quarters dropdown
        $firstOrder = Order::orderBy('order_created_at', 'asc')->first();
        $startYear = $firstOrder ? $firstOrder->order_created_at->year : $currentYear;
        if ($startYear > $currentYear) $startYear = $currentYear;

        $quarterOptions = [];
        for ($y = $currentYear; $y >= $startYear; $y--) {
            // Limit to current quarter if it's the current year
            $maxQ = ($y == $currentYear) ? $currentQ : 4; 
            for ($q = $maxQ; $q >= 1; $q--) {
                $quarterOptions[] = [
                    'value' => $y . '-' . $q,
                    'label' => 'Q' . $q . ' ' . $y,
                    'selected' => ($y == $selectedYear && $q == $selectedQuarter)
                ];
            }
        }
        
        // Month Filter for Sales By Category
        $catParam = $request->query('category_month', now()->format('Y-m'));
        $catParts = explode('-', $catParam);
        if (count($catParts) == 2) {
            $catYear = (int)$catParts[0];
            $catMonth = (int)$catParts[1];
        } else {
            $catYear = $currentYear;
            $catMonth = $currentMonth;
        }

        $salesByCategory = OrderItem::select('product_variants.product_variant_type as category', DB::raw('SUM(order_items.order_items_subtotal) as total'))
            ->join('product_variants', 'order_items.product_variant_id', '=', 'product_variants.product_variant_id')
            ->join('orders', 'order_items.order_id', '=', 'orders.order_id')
            ->join('payments', 'orders.payment_id', '=', 'payments.payment_id')
            ->where('payments.payment_status', 'paid')
            ->whereMonth('orders.order_created_at', $catMonth)
            ->whereYear('orders.order_created_at', $catYear)
            ->groupBy('product_variants.product_variant_type')
            ->get();
            
        $categoryMonthTotal = $salesByCategory->sum('total');

        $monthOptions = [];
        for ($i = 0; $i < 12; $i++) {
            $mDate = now()->subMonths($i);
            $monthOptions[] = [
                'value' => $mDate->format('Y-m'),
                'label' => $mDate->format('M Y'),
                'selected' => ($mDate->format('Y-m') === $catParam)
            ];
        }

        // Top selling products (for the table)
        $topProductsData = OrderItem::select(
                'products.product_name as raw_product_name',
                'products.product_id',
                'product_variants.product_variant_type',
                'product_variants.product_variant_size',
                DB::raw('SUM(order_items.order_items_quantity) as total_qty'),
                DB::raw('SUM(order_items.order_items_subtotal) as total_amount')
            )
            ->join('product_variants', 'order_items.product_variant_id', '=', 'product_variants.product_variant_id')
            ->join('products', 'product_variants.product_id', '=', 'products.product_id')
            ->join('orders', 'order_items.order_id', '=', 'orders.order_id')
            ->join('payments', 'orders.payment_id', '=', 'payments.payment_id')
            ->where('payments.payment_status', 'paid')
            ->where('orders.delivery_status', '!=', 'Cancelled')
            ->groupBy(
                'products.product_id', 
                'products.product_name', 
                'product_variants.product_variant_type', 
                'product_variants.product_variant_size'
            )
            ->orderBy('total_qty', 'desc')
            ->limit(10)
            ->get();

        $productIds = $topProductsData->pluck('product_id')->unique();
        $productsMap = Product::whereIn('product_id', $productIds)->get()->keyBy('product_id');

        $topProducts = $topProductsData->map(function($tp) use ($productsMap) {
            $product = $productsMap->get($tp->product_id);
            
            // Use raw_product_name to avoid conflict with OrderItem::getProductNameAttribute()
            $rawName = $tp->raw_product_name ?? ($product ? $product->product_name : 'Unknown Product');
            $variantType = $tp->product_variant_type ?? 'Whole Bean';
            $displayName = $rawName . ' - ' . $variantType;

            return [
                'name' => $displayName,
                'size' => $tp->product_variant_size ?? '-',
                'qty' => (int) $tp->total_qty,
                'amount' => (float) $tp->total_amount,
                'img' => ($product && $product->img) ? asset($product->img) : 'https://images.unsplash.com/photo-1559056199-641a0ac8b55e?q=80&w=100',
                'stock_status' => $product ? $product->product_stock_status : 'Out of stock',
                'total_stock' => $product ? ($product->qty / 1000) : 0,
            ];
        });

        return view('admin.dashboard', [
            'products'       => $products,
            'totalSales'     => $currentMonthTotalOrders,
            'totalIncome'    => $currentMonthIncome,
            'ordersPaid'     => $currentMonthPaidOrders,
            'ordersPaidChange'=> round($paidOrdersChange, 2),
            'totalPageViews' => $currentMonthPageViews,
            'pageViewsChange'=> round($pageViewsChange, 2),
            'salesChange'    => round($totalSalesChange, 2),
            'incomeChange'   => round($incomeChange, 2),
            'revenueData'    => $revenueData,
            'revenueLabels'  => $revenueLabels,
            'visitorsData'   => $visitorsData,
            'visitorsLabels' => $visitorsLabels,
            'salesByCategory'=> $salesByCategory,
            'quarterRevenueTotal' => $quarterRevenueTotal,
            'quarterVisitorsTotal' => $quarterVisitorsTotal,
            'quarterOptions' => $quarterOptions,
            'categoryMonthTotal' => $categoryMonthTotal,
            'monthOptions'   => $monthOptions,
            'topProducts'    => $topProducts,
        ]);
    }

    public function realtimeStats()
    {
        $currentMonth = now()->month;
        $currentYear = now()->year;
        $lastMonthDate = now()->subMonth();
        $lastMonth = $lastMonthDate->month;
        $lastMonthYear = $lastMonthDate->year;
        
        $currentMonthPageViews = PageView::whereMonth('created_at', $currentMonth)
            ->whereYear('created_at', $currentYear)
            ->count();

        $lastMonthPageViews = PageView::whereMonth('created_at', $lastMonth)
            ->whereYear('created_at', $lastMonthYear)
            ->count();
        
        $pageViewsChange = $lastMonthPageViews > 0
            ? (($currentMonthPageViews - $lastMonthPageViews) / $lastMonthPageViews) * 100
            : ($currentMonthPageViews > 0 ? 100 : 0);
            
        // Return JSON format expected by JS frontend
        return response()->json([
            'totalPageViews' => number_format($currentMonthPageViews),
            'pageViewsChange' => round($pageViewsChange, 2),
        ]);
    }

    public function usersIndex(Request $request)
    {
        $query = Customer::whereNull('employee_id');

        // Search functionality
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('customer_name', 'like', '%' . $request->search . '%')
                  ->orWhere('customer_email', 'like', '%' . $request->search . '%');
            });
        }

        $users = $query->orderBy('customer_created_at', 'desc')->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    public function usersRequests()
    {
        // Query pending business users
        $requests = Customer::where('customer_type', 'business')
                        ->where('customer_status', 'pending')
                        ->orderBy('customer_created_at', 'desc')
                        ->get();
                        
        return view('admin.users.requests', compact('requests'));
    }

    public function approveUser($id)
    {
        $user = Customer::findOrFail($id);
        
        if ($user->type === 'business' && $user->status === 'pending') {
            $user->status = 'approved';
            $user->save();

            // Log admin activity
            ActivityLog::create([
                'employee_id' => session('employee_id'),
                'logs_action_type' => 'updated',
                'logs_model_type' => 'Employee',
                'logs_id_target' => $user->employee_id,
                'logs_description' => "Admin approved business user: {$user->business_name}"
            ]);

            // Send Email Notification
            Mail::to($user->email)->send(new BusinessAccountStatusMail($user, 'approved'));

            return redirect()->route('admin.users.requests')->with('success', 'User ' . $user->business_name . ' has been approved.');
        }

        return redirect()->route('admin.users.requests')->with('error', 'Invalid action.');
    }

    public function rejectUser(Request $request, $id)
    {
        $user = Customer::findOrFail($id);
        
        if ($user->type === 'business' && $user->status === 'pending') {
            // Validasi Input Reason (Opsional tapi direkomendasikan jika field di modal)
            $reason = $request->input('reason', 'Does not meet criteria.');

            $user->status = 'rejected';
            $user->save();

            // Log admin activity
            ActivityLog::create([
                'employee_id' => session('employee_id'),
                'logs_action_type' => 'updated',
                'logs_model_type' => 'Employee',
                'logs_id_target' => $user->employee_id,
                'logs_description' => "Admin rejected business user: {$user->business_name}"
            ]);

            // Send Email Notification With Reason
            Mail::to($user->email)->send(new BusinessAccountStatusMail($user, 'rejected', $reason));

            return redirect()->route('admin.users.requests')->with('success', 'User ' . $user->business_name . ' has been rejected.');
        }

        return redirect()->route('admin.users.requests')->with('error', 'Invalid action.');
    }

    public function usersShow($id)
    {
        $user = Customer::findOrFail($id);

        $paidOrders = Order::where('customer_id', $user->customer_id)
            ->whereHas('payment', function($q) { $q->where('payment_status', 'paid'); })
            ->latest()
            ->get();

        $totalOrders = $paidOrders->count();
        $totalSpent  = $paidOrders->sum('order_total');
        $recentOrders = $paidOrders->take(5);

        return view('admin.users.show', compact('user', 'totalOrders', 'totalSpent', 'recentOrders'));
    }

    public function updateEmail(Request $request, $id)
    {
        $request->validate([
            'email' => 'required|email|unique:customers,customer_email,'.$id.',customer_id',
        ]);

        $user = Customer::findOrFail($id);
        
        $oldEmail = $user->email;
        $user->email = $request->email;
        $user->save();

        // Logout the user automatically if they are logged in (using database session)
        \Illuminate\Support\Facades\DB::table('sessions')->where('user_id', $user->customer_id)->delete();

        // Log admin activity
        ActivityLog::create([
            'employee_id' => session('employee_id'),
            'logs_action_type' => 'updated',
            'logs_model_type' => 'User',
            'logs_id_target' => $user->customer_id,
            'logs_description' => "Admin updated email for user: " . ($user->business_name ?? $user->name)
        ]);

        // Send Email Notification With New Email
        try {
            \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\BusinessEmailUpdatedMail($user, $oldEmail));
        } catch (\Exception $e) {
            // Silently fail if mail server not configured
        }

        return redirect()->route('admin.users.index')->with('success', 'Email for ' . ($user->business_name ?? $user->name) . ' has been updated. User has been logged out and must login with the new email. For help, contact Admin at +62 851 7516 4114.');
    }

    public function updateProfile(Request $request)
    {
        // Temukan user admin melalui session ID atau role
        $adminId = session('employee_id');
        $admin = null;
        
        if ($adminId) {
            $admin = Employee::where('employee_id', $adminId)->first();
        }
        
        if (!$admin) {
            $admin = Employee::where('employee_role', 'admin')->first();
        }

        if (!$admin) {
            return back()->with('error_profile', 'Admin user not found in database. Session ID: ' . ($adminId ?? 'null'));
        }

        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'email' => 'required|email|unique:employee,employee_email,'.$admin->employee_id.',employee_id',
            'employee_phone' => 'nullable|string|max:20',
            'employee_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return back()->with('error_profile', $validator->errors()->first());
        }

        $admin->employee_email = $request->email;
        $admin->employee_phone = $request->employee_phone;

        if ($request->hasFile('employee_photo')) {
            // Save directly to public/uploads to avoid storage symlink issues
            $uploadDir = public_path('uploads/profile_photos');
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $file = $request->file('employee_photo');
            $filename = 'admin_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            $admin->employee_photo = 'uploads/profile_photos/' . $filename;
        }

        $admin->save();

        return back()->with('success_profile', 'Profile updated successfully.');
    }

    public function reportIndex(Request $request)
    {
        // 1. Tangkap Penghapusan Tabel atau Baris
        if ($request->has('clear')) {
            \App\Models\ActivityLog::create([
                'employee_id' => session('employee_id'),
                'logs_model_type' => 'Report',
                'logs_id_target' => 0,
                'logs_action_type' => 'deleted',
                'logs_description' => 'Admin reset the generated sales statements table'
            ]);
            session()->forget('generated_reports');
            return redirect()->route('admin.report.index');
        }

        $reportsList = session('generated_reports', []);
        
        if ($request->has('remove')) {
            $removeIndex = $request->remove;
            if (isset($reportsList[$removeIndex])) {
                $removedRange = $reportsList[$removeIndex];
                unset($reportsList[$removeIndex]);
                // Re-index array and save
                session(['generated_reports' => array_values($reportsList)]);

                \App\Models\ActivityLog::create([
                    'employee_id' => session('employee_id'),
                    'logs_model_type' => 'Report',
                    'logs_id_target' => 0,
                    'logs_action_type' => 'deleted',
                    'logs_description' => 'Admin removed a sales statement from the view: ' . str_replace('|', ' to ', $removedRange)
                ]);
            }
            return redirect()->route('admin.report.index');
        }

        $periodSales = [];

        // 2. Jika aksi adalah memuat ke Web View
        if ($request->filled('start_date') && $request->filled('end_date') && $request->action == 'load') {
            $newReport = $request->start_date . '|' . $request->end_date;
            if (!in_array($newReport, $reportsList)) {
                array_unshift($reportsList, $newReport); // Tambahkan ke baris atas
                session(['generated_reports' => $reportsList]);

                \App\Models\ActivityLog::create([
                    'employee_id' => session('employee_id'),
                    'logs_model_type' => 'Report',
                    'logs_id_target' => 0,
                    'logs_action_type' => 'created',
                    'logs_description' => 'Admin generated a new sales statement: ' . $request->start_date . ' to ' . $request->end_date
                ]);
            }
        }

        // 3. Render array memori rentang waktu
        foreach ($reportsList as $idx => $rangeStr) {
            $parts = explode('|', $rangeStr);
            if (count($parts) !== 2) continue;
            
            $start = $parts[0] . ' 00:00:00';
            $end = $parts[1] . ' 23:59:59';
            
            $periodOrders = Order::whereHas('payment', function($q) { $q->where('payment_status', 'paid'); })
                ->whereBetween('order_created_at', [$start, $end])
                ->get();
            
            // Format label: "12 May - 20 May 2026"
            $dateStart = date('d M', strtotime($start));
            $dateEnd = date('d M Y', strtotime($end));
            $periodLabel = $dateStart . ' - ' . $dateEnd;
            if (date('Y', strtotime($start)) !== date('Y', strtotime($end))) {
                $periodLabel = date('d M Y', strtotime($start)) . ' - ' . date('d M Y', strtotime($end));
            }

            $periodSales[] = [
                'index' => $idx,
                'period_label' => $periodLabel,
                'start_date' => $parts[0],
                'end_date' => $parts[1],
                'total_orders' => $periodOrders->count(),
                'total_revenue' => $periodOrders->sum('total'),
                'status' => 'Generated',
            ];
        }
            
        // 4. Handle Format Download Tunggal
        if ($request->action == 'download' && $request->filled('start_date') && $request->filled('end_date')) {
            $start = $request->start_date . ' 00:00:00';
            $end = $request->end_date . ' 23:59:59';
            
            $orders = Order::with(['orderItems.variant.product', 'customer'])
                ->whereHas('payment', function($q) { $q->where('payment_status', 'paid'); })
                ->whereBetween('order_created_at', [$start, $end])
                ->get();

            $format = $request->format;
            if ($format == 'csv' || $format == 'excel') {
                $filename = "sales_report_" . $request->start_date . "_to_" . $request->end_date . ".csv";

                // Log report creation
                ActivityLog::create([
                    'employee_id' => session('employee_id'),
                    'logs_action_type' => 'created',
                    'logs_model_type' => 'Report',
                    'logs_id_target' => 0,
                    'logs_description' => "Admin generated CSV report for period: " . $request->start_date . " - " . $request->end_date
                ]);

                $headers = [
                    "Content-type"        => "text/csv",
                    "Content-Disposition" => "attachment; filename=$filename",
                    "Pragma"              => "no-cache",
                    "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
                    "Expires"             => "0"
                ];
                
                $columns = ['No', 'Order ID', 'Date', 'Customer', 'Item', 'Qty', 'Unit Price', 'Total'];
                $callback = function() use($orders, $columns) {
                    $file = fopen('php://output', 'w');
                    fputcsv($file, $columns);
                    
                    $no = 1;
                    foreach ($orders as $order) {
                        $isFirstItem = true;
                        
                        if ($order->orderItems->isEmpty()) {
                            fputcsv($file, [
                                $no++,
                                $order->order_id,
                                $order->order_created_at->format('d M Y, H:i'),
                                '-', 
                                '0',
                                'Rp ' . number_format($order->total, 0, ',', '.')
                            ]);
                            continue;
                        }
                        
                        foreach ($order->orderItems as $idx => $item) {
                            fputcsv($file, [
                                $no++,
                                $idx == 0 ? $order->order_id : '',
                                $idx == 0 ? $order->order_created_at->format('d M Y, H:i') : '',
                                $idx == 0 ? ($order->customer->name ?? '-') : '',
                                $item->product_name,
                                $item->quantity,
                                'Rp ' . number_format($item->price, 0, ',', '.'),
                                'Rp ' . number_format($item->quantity * $item->price, 0, ',', '.')
                            ]);
                            $isFirstItem = false;
                        }
                    }
                    
                    // Add Summary
                    fputcsv($file, []);
                    fputcsv($file, ['', '', '', '', 'Total Orders:', $orders->count() . ' Orders']);
                    fputcsv($file, ['', '', '', '', 'Total Revenue:', 'Rp ' . number_format($orders->sum('total'), 0, ',', '.')]);

                    fclose($file);
                };
                return response()->stream($callback, 200, $headers);
                
            } elseif ($format == 'pdf') {
                $taxRate = \Illuminate\Support\Facades\Cache::get('tax_rate', 11);
                $taxName = \Illuminate\Support\Facades\Cache::get('tax_name', 'GST');
                return view('admin.report.pdf', ['request' => $request, 'orders' => $orders, 'taxRate' => $taxRate, 'taxName' => $taxName]);
            }
        }

        return view('admin.report.index', [
            'periodSales' => $periodSales
        ]);
    }
}
