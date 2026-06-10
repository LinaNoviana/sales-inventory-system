<?php

namespace App\Http\Controllers;

use App\Models\ProductBatch;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    private function syncProductStockFromBatches(Product $product): void
    {
        $totalQty = (int) ProductBatch::where('product_id', $product->product_id)
            ->where(function($query) {
                $query->whereNull('product_batch_expired_date')
                      ->orWhere('product_batch_expired_date', '>', now()->addDays(15)->startOfDay());
            })
            ->sum('product_batch_stock_remaining');
            
        $product->product_total_stock = $totalQty;
        
        if ($totalQty <= 0) {
            $product->product_stock_status = 'Out of stock';
        } elseif ($totalQty < 10000) { // < 10kg
            $product->product_stock_status = 'Low Stock';
        } else {
            $product->product_stock_status = 'In Stock';
        }

        $product->save();
    }

    private function generateNextBatchId(): string
    {
        $latest = ProductBatch::where('product_batch_id', 'LIKE', 'ST%')
            ->orderBy('product_batch_id', 'desc')
            ->first();
        if (!$latest) {
            return 'ST001';
        }
        $number = (int) substr($latest->product_batch_id, 2);
        return 'ST' . str_pad($number + 1, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->has('reset')) {
            session()->forget('product_list_sort');
            return redirect()->route('admin.products.index');
        }

        $query = Product::with('variants');

        // Search functionality — now search against product_variants join
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('product_name', 'like', '%' . $search . '%')
                  ->orWhere('product_id', 'like', '%' . $search . '%')
                  ->orWhereHas('variants', function($vq) use ($search) {
                      $vq->where('product_variant_type', 'like', '%' . $search . '%');
                  });
            });
        }

        // Sorting functionality
        if ($request->has('sort')) {
            session(['product_list_sort' => $request->sort]);
        }
        $sort = session('product_list_sort', 'newest');
        switch ($sort) {
            case 'a-z':
                $query->orderBy('product_name', 'asc');
                break;
            case 'z-a':
                $query->orderBy('product_name', 'desc');
                break;
            case 'price-low':
                $query->orderByRaw('(SELECT MIN(pv.product_variant_prices) FROM product_variants pv WHERE pv.product_id = products.product_id AND pv.product_variant_prices > 0) ASC');
                break;
            case 'price-high':
                $query->orderByRaw('(SELECT MIN(pv.product_variant_prices) FROM product_variants pv WHERE pv.product_id = products.product_id AND pv.product_variant_prices > 0) DESC');
                break;
            case 'oldest':
                $query->orderBy('product_created_at', 'asc');
                break;
            case 'newest':
            default:
                $query->orderBy('product_created_at', 'desc');
                break;
        }

        $products = $query->with('batches')->paginate(10)->withQueryString();

        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.products.add');
    }

    /**
     * Store a newly created resource in storage.
     *
     * Form structure (unchanged from before):
     *   variants[Whole Bean][prices][250gr] = 50000
     *   variants[Whole Bean][prices][500gr] = 95000
     *   variants[Whole Bean][stock] = 20       (kg)
     *   variants[Ground][prices][250gr] = 45000
     *   ...
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'                     => 'required|string|max:100',
            'description'              => 'required|string',
            'product_id'               => 'nullable|string|max:5|unique:products,product_id',
            'img'                      => 'nullable|string|max:500',
            'imageUpload.*'            => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'variants'                 => 'required|array|min:1',
            'variants.*.prices'        => 'required|array',
            'variants.*.prices.*'      => 'required|numeric|min:0',
            'variants.*.stock'         => 'required|numeric|min:0',
            'variants.*.expired_date'  => 'nullable|date',
        ]);

        // Handle multiple image uploads
        $imagePaths = [];
        if ($request->hasFile('imageUpload')) {
            $images = $request->file('imageUpload');
            if (count($images) > 5) {
                return redirect()->back()->with('error', 'Maximum 5 images allowed');
            }
            foreach ($images as $image) {
                $originalName  = $image->getClientOriginalName();
                $nameWithoutExt = pathinfo($originalName, PATHINFO_FILENAME);
                $extension      = $image->getClientOriginalExtension();
                $uniqueName     = $nameWithoutExt . '_' . time() . '_' . uniqid() . '.' . $extension;
                $image->move(public_path('uploads/products'), $uniqueName);
                $imagePaths[] = 'uploads/products/' . $uniqueName;
            }
            $validated['img'] = $imagePaths[0] ?? null;
        }

        // Create one Product row per variant type (Whole Bean, Ground, etc.)
        foreach ($request->variants as $variantName => $variantData) {
            // Generate product ID based on variant type
            $prefix = 'PRD';
            if (stripos($variantName, 'Whole Bean') !== false) {
                $prefix = 'WB';
            } elseif (stripos($variantName, 'Ground') !== false) {
                $prefix = 'GR';
            }

            $latestProduct = Product::where('product_id', 'LIKE', $prefix . '%')
                ->orderByRaw('CAST(SUBSTRING(product_id, ' . (strlen($prefix) + 1) . ') AS UNSIGNED) DESC')
                ->first();

            $nextNumber = 1;
            if ($latestProduct) {
                $nextNumber = (int) substr($latestProduct->product_id, strlen($prefix)) + 1;
            }
            $productId = $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

            $totalStockGrams = (int) (floatval($variantData['stock'] ?? 0) * 1000);
            $stockStatus = 'Out of stock';
            if ($totalStockGrams >= 10000) {
                $stockStatus = 'In Stock';
            } elseif ($totalStockGrams > 0) {
                $stockStatus = 'Low Stock';
            }

            // Create the product row (no variant columns anymore)
            $product = Product::create([
                'product_id'          => $productId,
                'product_name'        => $validated['name'],
                'product_description' => $validated['description'],
                'product_stock_status' => $stockStatus,
                'product_images'      => $imagePaths,
            ]);

            // Create ProductVariant rows for each size/price
            $prices = $variantData['prices'] ?? [];
            foreach ($prices as $size => $price) {
                ProductVariant::create([
                    'product_variant_id'     => ProductVariant::generateId(),
                    'product_id'             => $product->product_id,
                    'product_variant_type'   => $variantName,
                    'product_variant_size'   => $size,
                    'product_variant_prices' => (float) $price,
                ]);
            }

            // Create initial batch
            $batchExpiredDate = $variantData['expired_date'] ?? null;
            if ($totalStockGrams > 0) {
                ProductBatch::create([
                    'product_batch_id'              => $this->generateNextBatchId(),
                    'product_id'                    => $product->product_id,
                    'product_batch_stock_in'        => $totalStockGrams,
                    'product_batch_stock_remaining' => $totalStockGrams,
                    'product_batch_expired_date'    => $batchExpiredDate,
                ]);

                $this->syncProductStockFromBatches($product);
            }

            // Log admin activity
            ActivityLog::create([
                'employee_id' => session('employee_id'),
                'logs_action_type' => 'created',
                'logs_model_type'  => 'Product',
                'logs_id_target'    => $product->product_id,
                'logs_description'  => "Admin added new product: {$product->product_name} ({$variantName})"
            ]);
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Product created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::with(['batches', 'variants'])->findOrFail($id);
        return view('admin.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::with(['batches', 'variants'])->findOrFail($id);
        return view('admin.products.edit', compact('product'));
    }

    /**
     * Update specified resource in storage.
     *
     * Editable fields: name, description, images.
     * Variant prices are now stored in product_variants rows —
     * we update them in-place by size key.
     * The variant type itself is locked (read-only per product row).
     */
    public function update(Request $request, string $id)
    {
        $product = Product::with('variants')->findOrFail($id);

        $validated = $request->validate([
            'name'              => 'required|string|max:100',
            'description'       => 'required|string',
            'product_id'        => 'nullable|string|max:5|unique:products,product_id,' . $id . ',product_id',
            'img'               => 'nullable|string|max:500',
            'imageUpload.*'     => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            // variant_prices[250gr] = 50000  etc.
            'variant_prices'    => 'nullable|array',
            'variant_prices.*'  => 'nullable|numeric|min:0',
        ]);

        // --- Images ---
        $existingImages = $product->images && count($product->images) > 0
            ? $product->images
            : ($product->img ? [$product->img] : []);

        if ($request->has('removed_images')) {
            $removed = $request->input('removed_images');
            $existingImages = array_values(array_filter($existingImages, fn($img) => !in_array($img, $removed)));
        }

        $imagePaths = $existingImages;
        if ($request->hasFile('imageUpload')) {
            $images = $request->file('imageUpload');
            if (count($existingImages) + count($images) > 5) {
                return redirect()->back()->with('error', 'Maximum 5 images allowed in total');
            }
            foreach ($images as $image) {
                $originalName   = $image->getClientOriginalName();
                $nameWithoutExt = pathinfo($originalName, PATHINFO_FILENAME);
                $extension      = $image->getClientOriginalExtension();
                $uniqueName     = $nameWithoutExt . '_' . time() . '_' . uniqid() . '.' . $extension;
                $image->move(public_path('uploads/products'), $uniqueName);
                $imagePaths[] = 'uploads/products/' . $uniqueName;
            }
        }

        // Update product core fields
        $product->update([
            'product_name'        => $validated['name'],
            'product_description' => $validated['description'],
            'product_images'      => $imagePaths,
        ]);

        // Update variant prices (match by size key)
        $variantPrices = $request->input('variant_prices', []);
        foreach ($variantPrices as $size => $price) {
            ProductVariant::where('product_id', $product->product_id)
                ->where('product_variant_size', $size)
                ->update(['product_variant_prices' => (float) $price]);
        }

        // Sync qty + stock_status from batches
        $this->syncProductStockFromBatches($product);

        // Log admin activity
        ActivityLog::create([
            'employee_id'  => session('employee_id'),
            'logs_action_type'  => 'updated',
            'logs_model_type'   => 'Product',
            'logs_id_target'     => $product->product_id,
            'logs_description'  => "Admin edited product: {$product->product_name} ({$product->variant})"
        ]);

        return redirect()->route('admin.products.index')
            ->with('success', 'Product updated successfully!');
    }

    public function stockManagement(Request $request)
    {
        $query = Product::with(['batches', 'variants']);

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('product_name', 'like', '%' . $search . '%')
                  ->orWhere('product_id', 'like', '%' . $search . '%')
                  ->orWhereHas('variants', function($vq) use ($search) {
                      $vq->where('product_variant_type', 'like', '%' . $search . '%');
                  });
            });
        }

        // Sorting functionality
        if ($request->has('sort')) {
            session(['stock_management_sort' => $request->sort]);
        }
        $sort = session('stock_management_sort', 'newest');
        switch ($sort) {
            case 'z-a':
                $query->orderBy('product_name', 'desc');
                break;
            case 'newest':
                $query->orderBy('product_created_at', 'desc');
                break;
            case 'oldest':
                $query->orderBy('product_created_at', 'asc');
                break;
            case 'a-z':
            default:
                $query->orderBy('product_name', 'asc');
                break;
        }

        $products = $query->paginate(10)->withQueryString();
        return view('admin.products.stock', compact('products'));
    }

    public function storeBatch(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'stock_in'     => 'required|numeric|min:0.1',
            'expired_date' => 'nullable|date',
        ]);

        $stockGrams = (int) ($validated['stock_in'] * 1000);

        ProductBatch::create([
            'product_batch_id'              => $this->generateNextBatchId(),
            'product_id'                    => $product->product_id,
            'product_batch_stock_in'        => $stockGrams,
            'product_batch_stock_remaining' => $stockGrams,
            'product_batch_expired_date'    => $validated['expired_date'] ?? null,
        ]);

        $this->syncProductStockFromBatches($product);

        // Log admin activity
        ActivityLog::create([
            'employee_id'  => session('employee_id'),
            'logs_action_type'  => 'created',
            'logs_model_type'   => 'Product',
            'logs_id_target'     => $product->product_id,
            'logs_description'  => "Admin added stock batch for product: {$product->product_name} ({$product->variant}), qty: {$stockGrams}g"
        ]);

        return redirect()->route('admin.products.stock')
            ->with('success', 'Stock batch added successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product     = Product::findOrFail($id);
        $productName = "{$product->product_name} ({$product->variant})";
        $productId   = $product->product_id;
        $product->delete(); // Cascade will remove product_variants rows

        // Log admin activity
        ActivityLog::create([
            'employee_id'  => session('employee_id'),
            'logs_action_type'  => 'deleted',
            'logs_model_type'   => 'Product',
            'logs_id_target'     => $productId,
            'logs_description'  => "Admin deleted product: {$productName}"
        ]);

        return redirect()->route('admin.products.index')
            ->with('success', 'Product deleted successfully!');
    }
}
