<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\BatchAllocation;
use App\Models\Notification;
use App\Models\Delivery;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\ActivityLog;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\DeliveryUpdated;

class OrderController extends Controller
{
    private function syncProductStockFromBatches(Product $product): void
    {
        $product->syncStockFromBatches();
    }

    private function restoreBatchesForOrder(Order $order): void
    {
        $order->loadMissing('orderItems');

        foreach ($order->orderItems as $item) {
            $allocs = BatchAllocation::query()
                ->where('order_item_id', $item->order_items_id)
                ->lockForUpdate()
                ->get();

            foreach ($allocs as $alloc) {
                $batch = ProductBatch::query()->where('product_batch_id', $alloc->product_batch_id)->lockForUpdate()->first();
                if (!$batch) {
                    continue;
                }

                $batch->product_batch_stock_remaining += (int) $alloc->quantity;
                $batch->save();
            }

            $product = Product::query()
                ->whereKey($item->variant->product_id ?? '')
                ->lockForUpdate()
                ->first();
            if ($product) {
                $this->syncProductStockFromBatches($product);
            }
        }
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        Order::autoCancelUnpaidOrders();
        
        $query = Order::with('orderItems.product');

        // Search functionality
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('order_id', 'like', '%' . $request->search . '%')
                  ->orWhereHas('customer', function($cq) use ($request) {
                      $cq->where('customer_name', 'like', '%' . $request->search . '%')
                         ->orWhere('customer_email', 'like', '%' . $request->search . '%');
                  });
            });
        }

        // Filter by Customer Type
        if ($request->filled('type')) {
            $query->whereHas('customer', function($q) use ($request) {
                $q->where('customer_type', $request->type);
            });
        }

        // Filter by Source
        if ($request->filled('source')) {
            if ($request->source === 'WhatsApp') {
                $query->where(function($q) {
                    $q->where('order_source', 'WhatsApp')->orWhereNull('order_source');
                });
            } else {
                $query->where('order_source', $request->source);
            }
        }

        // Filter by Status
        if ($request->filled('status')) {
            $query->where('delivery_status', ucfirst($request->status));
        }

        // Pending count for notification bar
        $pendingCount = Order::where('delivery_status', 'Pending')->count();

        $orders = $query->orderBy('order_created_at', 'desc')->paginate(10);

        return view('admin.orders.index', compact('orders', 'pendingCount'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::where('product_stock_status', '!=', 'Out of stock')
            ->with('variants')
            ->orderBy('product_name')
            ->get();

        $customers = Customer::query()
            ->whereNull('employee_id')
            ->orderBy('customer_name')
            ->get(['customer_id', 'customer_name', 'customer_email', 'customer_phone_number', 'customer_phone_code', 'customer_address', 'customer_type']);

        $dummyCustomerMeta = [];
        foreach ($customers as $i => $c) {
            $name = $c->name ?? '';
            $isBusiness = (bool) preg_match('/\b(PT|CV|UD|TBK|Tbk|Toko|Store|Shop|Inc|Ltd)\b/i', $name);
            $phoneCode = $c->customer_phone_code ? '+' . ltrim($c->customer_phone_code, '+') : '';
            $dummyCustomerMeta[$c->customer_id] = [
                'phone' => $phoneCode . ($c->customer_phone_number ?? ''),
                'address' => $c->address ?? '',
                'type' => in_array(strtolower($c->type), ['personal', 'business']) 
                            ? ucfirst($c->type) 
                            : ($isBusiness ? 'Business' : 'Personal'),
            ];
        }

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
        $taxRate = Cache::get('tax_rate', 11);
        $taxName = Cache::get('tax_name', 'GST');
        return view('admin.orders.create', compact('products', 'productDisplayNames', 'productsByDisplayName', 'customers', 'dummyCustomerMeta', 'taxRate', 'taxName'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Normalize request for Sales Portal compatibility
        if ($request->has('cart_items') && !$request->has('products')) {
            $decoded = json_decode($request->cart_items, true);
            if (is_array($decoded)) {
                $mergedProducts = [];
                foreach ($decoded as $item) {
                    $mergedProducts[] = [
                        'product_id' => $item['id'],
                        'quantity'   => $item['qty'],
                        'price'      => $item['price'],
                        'name'       => $item['name'] ?? null
                    ];
                }
                $request->merge(['products' => $mergedProducts]);
            }
        }

        if (!$request->has('customer_user_id') && $request->has('customer_id')) {
            $request->merge(['customer_user_id' => $request->customer_id]);
        }

        if (!$request->has('shipping') && $request->has('distance_km')) {
            $request->merge(['shipping' => (float)$request->distance_km * 2500]);
        }

        if (!$request->has('source') && str_contains($request->url(), '/sales/')) {
            $request->merge(['source' => 'Sales']);
        }

        $hasSourceColumn = Schema::hasColumn('orders', 'order_source');
        $hasShippingColumn = Schema::hasColumn('orders', 'order_shipping_fee');

        $validated = $request->validate([
            'customer_user_id' => 'required|exists:customers,customer_id',
            'source' => $hasSourceColumn ? 'nullable|string|max:50' : 'nullable',
            'status' => 'nullable|in:pending,processing,shipped,delivered,cancelled',
            'payment_status' => 'nullable|in:unpaid,paid,canceled',
            'payment_method' => 'nullable|string|max:255',
            'shipping' => 'required|numeric|min:0',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,product_id',
            'products.*.quantity' => 'required|integer|min:1',
            'products.*.price' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        if (!$hasSourceColumn) {
            unset($validated['source']);
        }

        try {
            return DB::transaction(function () use ($validated, $hasSourceColumn, $hasShippingColumn, $request) {
            // Calculate totals
            $subtotal = 0;
            foreach ($validated['products'] as $productData) {
                $price = $productData['price'];
                $quantity = $productData['quantity'];
                $subtotal += $price * $quantity;
            }

            $taxRate = Cache::get('tax_rate', 11);
            $tax = $subtotal * ($taxRate / 100);
            $shipping = (float) ($validated['shipping'] ?? 0);
            $total = $subtotal + $tax + $shipping;

            $customer = Customer::where('customer_id', $validated['customer_user_id'])->first();
            $isBusiness = $customer && $customer->type === 'business';
            
            // Generate sequential order ID
            $prefix = $isBusiness ? 'BS' : 'PS';
            $latestOrder = Order::where('order_id', 'LIKE', $prefix . '%')
                ->orderBy('order_id', 'desc')
                ->first();

            $nextNumber = 1;
            if ($latestOrder) {
                // Extract number after the prefix
                $numberStr = substr($latestOrder->order_id, strlen($prefix));
                if (is_numeric($numberStr)) {
                    $nextNumber = intval($numberStr) + 1;
                }
            }
            $orderId = $prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

            $customer = \App\Models\Customer::find($validated['customer_user_id']);
            
            // Update customer address if shipping_address is provided (Sales Portal)
            if ($customer && $request->has('shipping_address')) {
                $customer->update(['customer_address' => $request->shipping_address]);
            }
            
            // Create order first (to satisfy payments FK)
            $orderData = [
                'order_id' => $orderId,
                'customer_id' => $validated['customer_user_id'],
                'payment_id' => null, // Will be updated after payment creation
                'payment_status' => $validated['payment_status'] ?? 'unpaid',
                'delivery_status' => ucfirst($validated['status'] ?? 'pending'),
                'order_subtotal' => $subtotal,
                'order_tax' => $tax,
                'order_shipping_fee' => $shipping,
                'order_total' => $total,
                'order_notes' => $validated['notes'] ?? null,
                'order_source' => $validated['source'] ?? 'WhatsApp',
            ];

            $order = Order::create($orderData);

            // Create payment record
            $payment = \App\Models\Payment::create([
                'payment_id' => \App\Models\Payment::generateNewId(),
                'order_id'   => $orderId,
                'payment_status' => $validated['payment_status'] ?? 'unpaid',
                'payment_method' => $validated['payment_method'] ?? null,
            ]);

            // Link payment back to order
            $order->update(['payment_id' => $payment->payment_id]);

            // All orders are automatically approved immediately
            // (approval_status column was removed in previous schema refactor)

            // Create a single delivery record for this order
            $delivery = \App\Models\Delivery::create([
                'delivery_id'       => \App\Models\Delivery::generateId(),
                'order_id'          => $order->order_id,
                'delivery_status'   => ucfirst($validated['status'] ?? 'Pending'),
                'delivery_type'     => 'System',
                'delivery_note'     => 'Order has been created successfully.'
            ]);
            
            $order->update(['delivery_id' => $delivery->delivery_id]);

            // If sales order notify admin that an order has been placed rather than needs approval
            $orderSource = strtolower($validated['source'] ?? '');
            $isSalesOrder = ($orderSource === 'sales');
            if ($isSalesOrder) {
                // Find admin user and create notification
                $adminUser = Employee::where('employee_role', 'admin')->first();
                if ($adminUser) {
                    Notification::create([
                        'employee_id' => $adminUser->employee_id,
                        'notification_type'     => 'new_sales_order',
                        'order_id' => $order->order_id,
                        'notification_message'  => 'New sales order ' . $order->order_id . ' has been placed.',
                    ]);
                }
            }

            // Create order items + FEFO stock allocation
            Product::withoutEvents(function () use ($validated, $order) {
                foreach ($validated['products'] as $productData) {
                    $product = Product::query()->whereKey($productData['product_id'])->lockForUpdate()->firstOrFail();
                    $requestedQty = (int) $productData['quantity'];

                    // Build the full item name from variant + size matched by price
                    $submittedName = $productData['name'] ?? '';
                    $submittedPrice = (float) $productData['price'];

                    // Try to find the size key from product_variants that matches submitted price
                    $matchedSize = null;
                    // product_variant_prices accessor returns ['250gr' => 50000, ...]
                    $variantPrices = $product->variant_prices;
                    foreach ($variantPrices as $size => $sizePrice) {
                        if ((float)$sizePrice == $submittedPrice) {
                            $matchedSize = $size;
                            break;
                        }
                    }

                    if ($matchedSize) {
                        $itemName = $product->product_name . ' - ' . $product->variant . ' - ' . $matchedSize;
                    } elseif ($submittedName && $submittedName !== $product->product_name) {
                        $itemName = $submittedName; // Use what JS sent if it has extra info
                    } else {
                        $itemName = $product->product_name . ' - ' . $product->variant;
                    }

                    $variant = ProductVariant::where('product_id', $product->product_id)
                        ->where('product_variant_size', $matchedSize)
                        ->first();

                    $orderItem = OrderItem::create([
                        'order_items_id' => OrderItem::generateId(),
                        'order_id' => $order->order_id,
                        'product_variant_id' => $variant?->product_variant_id,
                        'order_items_quantity' => $requestedQty,
                        'order_items_price' => $productData['price'],
                        'order_items_subtotal' => $productData['price'] * $requestedQty,
                    ]);

                    // Extract size in grams for batch deduction
                    $sizeString = strtolower($matchedSize ?? '');
                    $gramsPerUnit = 0;
                    if (preg_match('/([0-9.]+)(kg|gr|g)$/i', $sizeString, $matches)) {
                        $amt = (float)$matches[1];
                        $unit = strtolower($matches[2]);
                        $gramsPerUnit = ($unit === 'kg') ? $amt * 1000 : $amt;
                    }
                    if ($gramsPerUnit <= 0) $gramsPerUnit = 1000; // Default 1kg

                    $deductionGrams = (int) ($gramsPerUnit * $requestedQty);
                    $remainingToAllocate = $deductionGrams;

                    $batchesQuery = ProductBatch::query()
                        ->where('product_id', $product->product_id)
                        ->where('product_batch_stock_remaining', '>', 0)
                        ->where(function($q) {
                            $q->whereNull('product_batch_expired_date')
                              ->orWhere('product_batch_expired_date', '>', now()->addDays(15)->startOfDay());
                        })
                        ->orderByRaw('product_batch_expired_date IS NULL')
                        ->orderBy('product_batch_expired_date', 'asc')
                        ->orderBy('product_batch_id', 'asc')
                        ->lockForUpdate();

                    $batches = $batchesQuery->get();

                    // If no batches exist yet, fall back to legacy qty column
                    if ($batches->count() === 0) {
                        if ($product->qty < $remainingToAllocate) {
                            throw new \RuntimeException('Insufficient stock for product: ' . $product->name);
                        }

                        $product->qty -= $remainingToAllocate;
                        $remainingToAllocate = 0;
                    } else {
                        // Calculate available stock BEFORE deduction for accurate error reporting
                        $availableStockBefore = (int) ProductBatch::where('product_id', $product->product_id)
                            ->where(function($query) {
                                $query->whereNull('product_batch_expired_date')
                                      ->orWhere('product_batch_expired_date', '>', now()->addDays(15)->startOfDay());
                            })
                            ->sum('product_batch_stock_remaining');

                        foreach ($batches as $batch) {
                            if ($remainingToAllocate <= 0) {
                                break;
                            }

                            $take = min($batch->stock_remaining, $remainingToAllocate);
                            if ($take <= 0) {
                                continue;
                            }

                            $batch->product_batch_stock_remaining -= $take;
                            $batch->save();

                            BatchAllocation::create([
                                'batch_allocation_id' => BatchAllocation::generateId(),
                                'order_item_id' => $orderItem->order_items_id,
                                'product_batch_id' => $batch->product_batch_id,
                                'batch_allocation_quantity' => $take,
                            ]);

                            $remainingToAllocate -= $take;
                        }

                        if ($remainingToAllocate > 0) {
                            $availableKg = $availableStockBefore / 1000;
                            throw new \RuntimeException('Insufficient batch stock for product: ' . $product->product_name . '. Available: ' . $availableKg . ' kg');
                        }

                        $this->syncProductStockFromBatches($product);
                    }
                }
            });

            // Log admin activity for input order
            $logUserId = session('employee_id') ?? session('employee_id');
            ActivityLog::create([
                'employee_id' => $logUserId,
                'logs_action_type' => 'created',
                'logs_model_type' => 'Order',
                'logs_id_target' => $order->order_id,
                'logs_description' => "Inputted new order: {$order->order_id} for " . ($order->customer->name ?? 'Unknown')
            ]);

            $redirectRoute = str_contains($request->url(), '/sales/') ? 'sales.orders.history' : 'admin.orders.index';
            return redirect()->route($redirectRoute)
                ->with('success', 'Order created successfully!');
            }, 3);
        } catch (\RuntimeException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        Order::autoCancelUnpaidOrders();
        $order = Order::with('orderItems.product')->findOrFail($id);

        if (request()->is('sales/*')) {
            return view('sales.orders.show', compact('order'));
        }

        return view('admin.orders.show', compact('order'));
    }


    /**
     * Mark all unread notifications as read for the current user.
     */
    public function markNotificationsRead(Request $request)
    {
        // Prioritas: dari hidden form field (paling reliable), lalu session, lalu fallback DB
        $userId = $request->input('sales_user_id')
            ?? session('employee_id')
            ?? session('employee_id');

        // Fallback: jika session sales_id tidak ada, cari sales user dari DB
        if (!$userId && session('role') === 'sales') {
            $salesUser = \App\Models\Employee::where('employee_role', 'sales')->first();
            $userId = $salesUser?->employee_id;
        }

        if (session('role') === 'admin' || session('role') === 'owner' || !$userId) {
            // Admin marks all notifications as read (order notifications + stock notifications)
            \App\Models\Notification::whereNull('notification_read_at')
                ->update(['notification_read_at' => now()]);
        } else {
            // Sales marks their order notifications as read
            \App\Models\Notification::where('employee_id', $userId)
                ->whereNull('notification_read_at')
                ->update(['notification_read_at' => now()]);
        }

        // Dismiss product alerts (low stock + expiring) for today only
        // Tomorrow they will reappear automatically if condition is not resolved
        session(['product_alert_dismissed_date' => now()->toDateString()]);

        return back();
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $order = Order::with('orderItems.product')->findOrFail($id);
        $products = Product::where('product_stock_status', '!=', 'Out of stock')->with('variants')->get();
        $taxRate = Cache::get('tax_rate', 11);
        $taxName = Cache::get('tax_name', 'GST');
        return view('admin.orders.edit', compact('order', 'products', 'taxRate', 'taxName'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $order = Order::findOrFail($id);

        $hasSourceColumn = Schema::hasColumn('orders', 'order_source');
        $hasShippingColumn = Schema::hasColumn('orders', 'order_shipping_fee');
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
            'payment_status' => 'required|in:unpaid,paid,canceled',
            'payment_method' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        if (!$hasSourceColumn) {
            unset($validated['source']);
        }

        // Cek tipe customer dan status
        $isBusiness = $order->customer && $order->customer->type === 'business';
        $canEditItems = $isBusiness && optional($order->payment)->payment_status === 'unpaid';

        if ($canEditItems && $request->has('products')) {
            $itemsValidated = $request->validate([
                'products' => 'required|array|min:1',
                'products.*.product_variant_id' => 'required|exists:product_variants,product_variant_id',
                'products.*.quantity' => 'required|integer|min:1',
                'products.*.price' => 'required|numeric|min:0',
                'shipping' => 'nullable|numeric|min:0',
            ]);
            $validated = array_merge($validated, $itemsValidated);

            if (!$hasShippingColumn && array_key_exists('shipping', $validated)) {
                unset($validated['shipping']);
            }
        }

        $previousStatus = $order->status;

        try {
            DB::transaction(function () use ($order, $validated, $previousStatus, $canEditItems, $hasShippingColumn) {
                
                // Bila form memuat items produk yg boleh diedit
                if ($canEditItems && isset($validated['products'])) {
                    
                    // Rekam jejak perubahan item untuk activity log Order
                    $oldItemsFormatted = $order->orderItems()->with('variant.product')->get()->mapWithKeys(function ($item) {
                        $pvid = $item->product_variant_id ?? 'unknown';
                        $productName = $item->variant ? ($item->variant->product->product_name . ' - ' . $item->variant->product_variant_type . ' - ' . $item->variant->product_variant_size) : 'Unknown Product';
                        return [$pvid => ['qty' => $item->quantity, 'name' => $productName]];
                    })->toArray();
                    
                    $newItemsFormatted = collect($validated['products'])->mapWithKeys(function ($p) {
                        $variant = ProductVariant::with('product')->find($p['product_variant_id']);
                        $productName = $variant ? ($variant->product->product_name . ' - ' . $variant->product_variant_type . ' - ' . $variant->product_variant_size) : 'Unknown Product';
                        return [$p['product_variant_id'] => ['qty' => $p['quantity'], 'name' => $productName]];
                    })->toArray();
                    
                    $changes = [];
                    foreach ($newItemsFormatted as $pvid => $newData) {
                        if (!isset($oldItemsFormatted[$pvid])) {
                            $changes[] = "Added {$newData['qty']}x {$newData['name']}";
                        } elseif ($oldItemsFormatted[$pvid]['qty'] != $newData['qty']) {
                            $changes[] = "Changed {$newData['name']} qty from {$oldItemsFormatted[$pvid]['qty']} to {$newData['qty']}";
                        }
                    }
                    foreach ($oldItemsFormatted as $pvid => $oldData) {
                        if (!isset($newItemsFormatted[$pvid])) {
                            $changes[] = "Removed {$oldData['name']}";
                        }
                    }
                    
                    if (!empty($changes)) {
                        $order->item_changes = $changes;
                    }

                    // Restore stock alloc sebelumnya terlebih dahulu
                    Product::withoutEvents(function () use ($order) {
                        $this->restoreBatchesForOrder($order);
                    });

                    // Hapus alokasi batch dan items lama
                    foreach ($order->orderItems as $item) {
                        $item->batchAllocations()->delete();
                        $item->delete();
                    }

                    // Rekalkulasi harga dan total tagihan Order
                    $subtotal = 0;
                    foreach ($validated['products'] as $productData) {
                        $subtotal += $productData['price'] * $productData['quantity'];
                    }

                    $taxRate = Cache::get('tax_rate', 11);
                    $tax = $subtotal * ($taxRate / 100);
                    $shipping = (float) ($validated['shipping'] ?? 0);
                    $total = $subtotal + $tax + $shipping;

                    $validated['subtotal'] = $subtotal;
                    $validated['tax'] = $tax;
                    if ($hasShippingColumn) {
                        $validated['shipping'] = $shipping;
                    }
                    $validated['total'] = $total;

                    // Insert Order Items Baru beserta stock FEFO per row
                    Product::withoutEvents(function () use ($validated, $order) {
                        foreach ($validated['products'] as $productData) {
                            $variant = ProductVariant::with('product')->findOrFail($productData['product_variant_id']);
                            $product = $variant->product;
                            $requestedQty = (int) $productData['quantity'];
                            $price = (float) $productData['price'];

                            $orderItem = OrderItem::create([
                                'order_items_id' => OrderItem::generateId(),
                                'order_id' => $order->order_id,
                                'product_variant_id' => $variant->product_variant_id,
                                'order_items_quantity' => $requestedQty,
                                'order_items_price' => $price,
                                'order_items_subtotal' => $price * $requestedQty,
                            ]);

                            // Extract size in grams for batch deduction
                            $sizeString = strtolower($variant->product_variant_size ?? '');
                            $gramsPerUnit = 0;
                            if (preg_match('/([0-9.]+)(kg|gr|g)$/i', $sizeString, $matches)) {
                                $amt = (float)$matches[1];
                                $unit = strtolower($matches[2]);
                                if ($unit === 'kg') {
                                    $gramsPerUnit = $amt * 1000;
                                } else {
                                    $gramsPerUnit = $amt;
                                }
                            }
                            
                            // Fallback if not found
                            if ($gramsPerUnit <= 0) $gramsPerUnit = 1;
                            
                            $deductionGrams = (int) ($gramsPerUnit * $requestedQty);
                            $remainingToAllocate = $deductionGrams;

                            $batchesQuery = ProductBatch::query()
                                ->where('product_id', $product->product_id)
                                ->where('product_batch_stock_remaining', '>', 0)
                                ->where(function($q) {
                                    $q->whereNull('product_batch_expired_date')
                                      ->orWhere('product_batch_expired_date', '>', now()->addDays(15)->startOfDay());
                                })
                                ->orderByRaw('product_batch_expired_date IS NULL')
                                ->orderBy('product_batch_expired_date', 'asc')
                                ->orderBy('product_batch_id', 'asc')
                                ->lockForUpdate();

                            $batches = $batchesQuery->get();

                            if ($batches->count() === 0) {
                                if ($product->qty < $remainingToAllocate) {
                                    throw new \RuntimeException('Insufficient stock for product: ' . $product->product_name);
                                }
                                $product->qty -= $remainingToAllocate;
                                $remainingToAllocate = 0;
                            } else {
                                // Calculate available stock BEFORE deduction for accurate error reporting
                                $availableStockBefore = (int) ProductBatch::where('product_id', $product->product_id)
                                    ->where(function($query) {
                                        $query->whereNull('product_batch_expired_date')
                                              ->orWhere('product_batch_expired_date', '>', now()->addDays(15)->startOfDay());
                                    })
                                    ->sum('product_batch_stock_remaining');

                                foreach ($batches as $batch) {
                                    if ($remainingToAllocate <= 0) break;

                                    $take = min($batch->stock_remaining, $remainingToAllocate);
                                    if ($take <= 0) continue;

                                    $batch->product_batch_stock_remaining -= $take;
                                    $batch->save();

                                    BatchAllocation::create([
                                        'batch_allocation_id' => BatchAllocation::generateId(),
                                        'order_item_id' => $orderItem->order_items_id,
                                        'product_batch_id' => $batch->product_batch_id,
                                        'batch_allocation_quantity' => $take,
                                    ]);

                                    $remainingToAllocate -= $take;
                                }

                                if ($remainingToAllocate > 0) {
                                    $availableKg = $availableStockBefore / 1000;
                                    throw new \RuntimeException('Insufficient batch stock for product: ' . $product->product_name . '. Available: ' . $availableKg . ' kg. Try adding product batches first.');
                                }

                                $this->syncProductStockFromBatches($product);
                            }
                        }
                    });
                }
                
                // Cegah masuk ke query basis data jika item_changes terbawa
                if (isset($validated['item_changes'])) {
                    unset($validated['item_changes']);
                }

                // Separate payment data
                $paymentData = collect($validated)->only(['payment_status', 'payment_method'])->toArray();
                $rawOrderData = collect($validated)->except(['payment_status', 'payment_method'])->toArray();
                
                $orderData = [];
                if (isset($rawOrderData['status'])) $orderData['delivery_status'] = ucfirst($rawOrderData['status']);
                if (isset($rawOrderData['notes'])) $orderData['order_notes'] = $rawOrderData['notes'];
                if (isset($rawOrderData['source'])) $orderData['order_source'] = $rawOrderData['source'];
                if (isset($rawOrderData['subtotal'])) $orderData['order_subtotal'] = $rawOrderData['subtotal'];
                if (isset($rawOrderData['tax'])) $orderData['order_tax'] = $rawOrderData['tax'];
                if (isset($rawOrderData['shipping'])) $orderData['order_shipping_fee'] = $rawOrderData['shipping'];
                if (isset($rawOrderData['total'])) $orderData['order_total'] = $rawOrderData['total'];
                if (isset($rawOrderData['cancel_reason'])) $orderData['order_cancel_reason'] = $rawOrderData['cancel_reason'];

                if (!empty($paymentData) && $order->payment) {
                    $order->payment->update($paymentData);
                }

                if (isset($paymentData['payment_status'])) {
                    $orderData['payment_status'] = $paymentData['payment_status'];
                }

                $order->fill($orderData);
                if (!empty($order->item_changes)) {
                    $order->order_updated_at = now();
                }
                $order->save();

                if ($previousStatus !== 'cancelled' && ($validated['status'] ?? null) === 'cancelled') {
                    Product::withoutEvents(function () use ($order) {
                        $this->restoreBatchesForOrder($order);
                    });
                    
                    if ($order->payment && strtolower($order->payment->payment_status) !== 'canceled') {
                        $order->payment->update(['payment_status' => 'canceled']);
                        $order->update(['payment_status' => 'canceled']);
                    }
                }
                
                // Add new delivery record if status changed
                $newStatus = $validated['status'] ?? null;
                if ($newStatus && strtolower($newStatus) !== strtolower($previousStatus)) {
                    \App\Models\Delivery::create([
                        'delivery_id'       => \App\Models\Delivery::generateId(),
                        'order_id'          => $order->order_id,
                        'delivery_status'   => ucfirst($newStatus),
                        'delivery_type'     => 'System Update',
                        'delivery_note'     => 'Status updated via order detail'
                    ]);
                    $order->update(['delivery_status' => ucfirst($newStatus)]);
                }
            }, 3);

            // Log admin edit order activity
            ActivityLog::create([
                'employee_id' => session('employee_id'),
                'logs_action_type' => 'updated',
                'logs_model_type' => 'Order',
                'logs_id_target' => $order->order_id,
                'logs_description' => "Admin edited order: {$order->order_id}"
            ]);

            return redirect()->route('admin.orders.index')
                ->with('success', 'Order updated successfully!');
        } catch (\RuntimeException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Update shipment delivery status
     */
    public function updateDelivery(Request $request, string $id)
    {
        $order = Order::findOrFail($id);

        $validated = $request->validate([
            'status'   => 'required|string|max:100',
            'type'     => 'required_if:status,Shipped,shipped|nullable|string|max:255',
            'note'     => 'nullable|string',
            'resi'     => 'required_if:status,Shipped,shipped|nullable|string|max:30',
        ], [
            'type.required_if' => 'Shipping Service is required when status is Shipped.',
            'resi.required_if' => 'The tracking number must be entered if the shipment status is changed to Shipped.',
        ]);

        $previousStatus = $order->status;
        $newStatus = strtolower($validated['status']);
        $statusFormatted = ucfirst(strtolower($validated['status']));

        $type = $validated['type'] ?? null;
        if (empty($type)) {
            if ($statusFormatted === 'Processing') {
                $type = 'Warehouse';
            } elseif ($statusFormatted === 'Delivered') {
                $type = 'Customer Address';
            } elseif ($statusFormatted === 'Cancelled') {
                $type = 'System';
            } else {
                $type = 'System Update';
            }
        }

        DB::transaction(function () use ($order, $validated, $previousStatus, $newStatus, $type) {
            // Create a new delivery record for this update
            \App\Models\Delivery::create([
                'delivery_id'     => \App\Models\Delivery::generateId(),
                'order_id'        => $order->order_id,
                'delivery_status' => $validated['status'],
                'delivery_type'   => $type,
                'delivery_note'   => $validated['note'],
                'delivery_resi'   => $validated['resi'] ?? null,
            ]);

            $order->update(['delivery_status' => ucfirst($newStatus)]);

            // If changed to cancelled, restore stock batches and sync payment
            if ($previousStatus !== 'cancelled' && $newStatus === 'cancelled') {
                Product::withoutEvents(function () use ($order) {
                    $this->restoreBatchesForOrder($order);
                });
                
                if ($order->payment && strtolower($order->payment->payment_status) !== 'canceled') {
                    $order->payment->update(['payment_status' => 'canceled']);
                    $order->update(['payment_status' => 'canceled']);
                }
            }
        }, 3);

        // Log admin delivery update
        ActivityLog::create([
            'employee_id' => session('employee_id'),
            'logs_action_type' => 'updated',
            'logs_model_type' => 'Order',
            'logs_id_target' => $order->order_id,
            'logs_description' => "Admin updated delivery for order: {$order->order_id} to {$validated['status']}"
        ]);

        // Send email notification to customer if email exists
        if ($order->customer && !empty($order->customer->email)) {
            try {
                $latestDelivery = $order->deliveries()->latest()->first();
                Mail::to($order->customer->email)->send(new DeliveryUpdated($order, $latestDelivery));
            } catch (\Exception $e) {
                // Log the email failure but don't stop the request
                \Illuminate\Support\Facades\Log::error("Failed to send delivery email for Order {$order->order_id}: " . $e->getMessage());
            }
        }

        return redirect()->route('admin.orders.delivery_edit', $id)
            ->with('success', 'Delivery Status updated successfully! Customer notified.');
    }

    /**
     * Show delivery edit form
     */
    public function editDelivery(string $id)
    {
        $order = Order::findOrFail($id);
        return view('admin.orders.update', compact('order'));
    }

    /**
     * Show payment page
     */
    public function payment(Request $request)
    {
        Order::autoCancelUnpaidOrders();
        
        $query = Order::orderBy('order_created_at', 'desc');
        
        // Search Filter
        if ($request->filled('search')) {
            $query->where('order_id', 'like', '%' . $request->search . '%');
        }

        // Status Filter
        if ($request->filled('payment_status')) {
            $query->whereHas('payment', function($q) use ($request) {
                $q->where('payment_status', $request->payment_status);
            });
        }

        // Customer Type Filter
        if ($request->filled('type')) {
            $query->whereHas('customer', function($q) use ($request) {
                $q->where('customer_type', $request->type);
            });
        }

        $orders = $query->paginate(10);
        return view('admin.orders.payment', compact('orders'));
    }

    /**
     * Update payment status only (from Order Payment page)
     */
    public function updatePaymentStatus(Request $request, string $id)
    {
        $order = Order::findOrFail($id);

        $validated = $request->validate([
            'payment_status' => 'required|in:unpaid,paid,canceled',
            'payment_sender_bank'    => 'nullable|string|max:100',
            'payment_sender_name'    => 'nullable|string|max:255',
            'payment_proof'  => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        // Handle file upload — rename to order ID for easy tracking
        if ($request->hasFile('payment_proof')) {
            $file = $request->file('payment_proof');
            $extension = $file->getClientOriginalExtension();
            $filename = $order->order_id . '.' . $extension;

            // Delete old proof file if it exists
            if ($order->payment && $order->payment->payment_proof) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($order->payment->payment_proof);
            }

            $path = $file->storeAs('payment_proofs', $filename, 'public');
            $validated['payment_proof'] = $path;
        } else {
            unset($validated['payment_proof']);
        }

        if ($order->payment) {
            $order->payment->update($validated);
        } else {
            // Fallback if payment doesn't exist for some reason
            $paymentId = \App\Models\Payment::generateNewId();
            $order->payment()->create(array_merge($validated, [
                'payment_id' => $paymentId,
                'order_id'   => $order->order_id
            ]));
            $order->update(['payment_id' => $paymentId]);
        }

        // Sync payment status to orders table
        $order->update(['payment_status' => $validated['payment_status']]);

        // Auto-update order status to Order Placed if payment is paid and order is still pending
        if ($validated['payment_status'] === 'paid' && strtolower($order->delivery_status) === 'pending') {
            \App\Models\Delivery::create([
                'delivery_id'   => \App\Models\Delivery::generateId(),
                'order_id'      => $order->order_id,
                'delivery_status' => 'Order Placed',
                'delivery_type' => 'System',
                'delivery_note' => 'Order has been successfully paid and placed.',
            ]);

            $order->update(['delivery_status' => 'Order Placed']);
        } elseif ($validated['payment_status'] === 'canceled' && strtolower($order->delivery_status) !== 'cancelled') {
            // Auto-update order status to Cancelled if payment is canceled
            \App\Models\Delivery::create([
                'delivery_id'   => \App\Models\Delivery::generateId(),
                'order_id'      => $order->order_id,
                'delivery_status' => 'Cancelled',
                'delivery_type' => 'System',
                'delivery_note' => 'Order automatically cancelled because payment was canceled.',
            ]);

            $order->update(['delivery_status' => 'Cancelled']);

            // Restore stock batches
            \App\Models\Product::withoutEvents(function () use ($order) {
                $this->restoreBatchesForOrder($order);
            });
        }

        // Log admin activity
        ActivityLog::create([
            'employee_id' => session('employee_id'),
            'logs_action_type' => 'updated',
            'logs_model_type' => 'Order',
            'logs_id_target' => $order->order_id,
            'logs_description' => "Admin updated payment status for order: {$order->order_id} to {$validated['payment_status']}"
        ]);

        return redirect()->route('admin.orders.payment')
            ->with('success', 'Payment status updated successfully!');
    }

    /**
     * Generate and download Invoice PDF
     */
    public function downloadInvoice($id)
    {
        $order = Order::with(['orderItems.product', 'customer'])->findOrFail($id);
        
        $taxSettings = (object) [
            'tax_percentage' => Cache::get('tax_rate', 11),
            'tax_name'       => Cache::get('tax_name', 'GST')
        ];

        $pdf = Pdf::loadView('admin.orders.invoice_pdf', compact('order', 'taxSettings'));
        
        // Add A4 paper setup, portrait is default
        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('Invoice_' . $order->order_id . '.pdf');
    }

    /**
     * Remove the specified resource from storage (full cascade delete).
     * Deletes: batch allocations -> order items -> trackings -> notifications -> payment -> order.
     * Also restores batch stock if order was not cancelled.
     */
    public function destroy(Request $request, string $id)
    {
        $order = Order::with(['orderItems', 'payment'])->findOrFail($id);
        
        $source = strtolower($order->order_source ?? 'whatsapp');
        $paymentStatus = strtolower($order->payment_status ?? $order->payment->payment_status ?? 'unpaid');

        if ($source === 'sales') {
            return redirect()->back()->with('error', "Sales orders cannot be deleted.");
        }

        if ($paymentStatus === 'paid') {
            return redirect()->back()->with('error', "Paid orders cannot be deleted.");
        }

        if (str_starts_with($order->order_id, 'BS')) {
            $request->validate([
                'cancel_reason' => 'required|string|min:3'
            ]);

            DB::transaction(function () use ($order, $request) {
                // 1. Restore batch stock
                if (strtolower($order->delivery_status) !== 'cancelled') {
                    Product::withoutEvents(function () use ($order) {
                        $this->restoreBatchesForOrder($order);
                    });
                }

                // 2. Update status and reason
                $order->delivery_status = 'Cancelled';
                $order->order_cancel_reason = $request->cancel_reason;
                $order->save();

                // 3. Create delivery record for cancellation
                \App\Models\Delivery::create([
                    'delivery_id'     => \App\Models\Delivery::generateId(),
                    'order_id'        => $order->order_id,
                    'delivery_status' => 'Cancelled',
                    'delivery_type'   => 'Admin Panel',
                    'delivery_note'   => 'Order cancelled by Admin. Reason: ' . $request->cancel_reason,
                ]);
                $order->update(['delivery_status' => 'Cancelled']);

                // 4. Notify Sales Representative (if applicable)
                if ($order->customer && $order->customer->employee_id) {
                    \App\Models\Notification::create([
                        'employee_id' => $order->customer->employee_id,
                        'notification_type'        => 'order_cancelled',
                        'order_id'    => $order->order_id,
                        'notification_message'     => 'Your order ' . $order->order_id . ' has been cancelled by Admin. Reason: ' . $request->cancel_reason,
                    ]);
                }
            });

            // Log activity
            ActivityLog::create([
                'employee_id' => session('employee_id'),
                'logs_action_type' => 'updated',
                'logs_model_type'  => 'Order',
                'logs_id_target'    => $order->order_id,
                'logs_description' => "Admin cancelled order: {$order->order_id}",
            ]);

            return redirect()->route('admin.orders.index')
                ->with('success', "Order {$order->order_id} has been cancelled.");
        }

        DB::transaction(function () use ($order) {
            // 1. Restore batch stock (only if order was not already cancelled)
            if (strtolower($order->delivery_status) !== 'cancelled') {
                Product::withoutEvents(function () use ($order) {
                    $this->restoreBatchesForOrder($order);
                });
            }

            // 2. Delete batch allocations + order items
            foreach ($order->orderItems as $item) {
                $item->batchAllocations()->delete();
                $item->delete();
            }

            // 3. Delete deliveries
            $order->deliveries()->delete();

            // 4. Delete order notifications
            \App\Models\Notification::where('order_id', $order->order_id)->delete();

            // 5. Delete payment record
            if ($order->payment) {
                $order->payment->delete();
            }

            // 6. Delete the order itself
            $order->delete();
        });

        // Log activity
        ActivityLog::create([
            'employee_id' => session('employee_id'),
            'logs_action_type' => 'deleted',
            'logs_model_type'  => 'Order',
            'logs_id_target'    => $order->order_id,
            'logs_description' => "Admin permanently deleted order: {$order->order_id}",
        ]);

        return redirect()->route('admin.orders.index')
            ->with('success', "Order {$order->order_id} has been permanently deleted.");
    }
}
