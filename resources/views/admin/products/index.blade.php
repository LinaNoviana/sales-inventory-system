@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-dark-heading mb-0">Product List</h4>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 small">
            <li class="breadcrumb-item"><a href="/admin" class="text-muted text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="#" class="text-muted text-decoration-none">Ecommerce</a></li>
            <li class="breadcrumb-item active" aria-current="page">Product List</li>
        </ol>
    </nav>
</div>

<div class="alert alert-light-blue d-flex align-items-center mb-4" role="alert">
    <i class="bi bi-info-circle-fill me-2 fs-5 text-primary"></i>
    <div class="small">
        <span class="fw-bold">Tip search by Product ID:</span> Each product is provided with a unique ID, which you can rely on to find the exact product you need.
    </div>
</div>

<div class="card-white p-0">
    
    <div class="p-4 d-flex flex-wrap justify-content-between align-items-center border-bottom border-light gap-3">
        
        <div class="d-flex align-items-center gap-3">
            <form action="{{ route('admin.products.index') }}" method="GET" class="d-flex gap-2">
                <div class="table-search-bar">
                    <i class="bi bi-search"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, variant, ID..." style="width: 250px;">
                </div>
                <!-- Sort Dropdown -->
                <select name="sort" class="form-select border-0 bg-light" style="width: 150px; border-radius: 8px; font-size: 0.85rem;" onchange="this.form.submit()">
                    <option value="newest" {{ session('product_list_sort', 'newest') == 'newest' ? 'selected' : '' }}>Newest</option>
                    <option value="oldest" {{ session('product_list_sort', 'newest') == 'oldest' ? 'selected' : '' }}>Oldest</option>
                    <option value="a-z" {{ session('product_list_sort', 'newest') == 'a-z' ? 'selected' : '' }}>A - Z</option>
                    <option value="z-a" {{ session('product_list_sort', 'newest') == 'z-a' ? 'selected' : '' }}>Z - A</option>
                    <option value="price-low" {{ session('product_list_sort', 'newest') == 'price-low' ? 'selected' : '' }}>Price: Lowest</option>
                    <option value="price-high" {{ session('product_list_sort', 'newest') == 'price-high' ? 'selected' : '' }}>Price: Highest</option>
                </select>
                @if(request('search') || session('product_list_sort'))
                    <a href="{{ route('admin.products.index', ['reset' => 1]) }}" class="btn btn-light border-0 bg-light d-flex align-items-center" style="border-radius: 8px; font-size: 0.85rem; color: #dc3545;">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                    </a>
                @endif
            </form>
        </div>

        <a href="{{ route('admin.products.create') }}" class="btn btn-primary fw-bold px-4 py-2" style="background: var(--accent); border: none;">
            <i class="bi bi-plus-lg me-1"></i> Add new
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-custom-header align-middle mb-0">
            <thead class="text-center align-middle">
                <tr>
                    <th>Product ID</th>
                    <th>Product</th>
                    <th>Size</th>
                    <th>Quantity</th>
                    <th>Stock</th>
                    <th>Upload Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $prod)
                <tr class="text-center">
                    <td class="text-muted small">{{ $prod->product_id }}</td>
                    <td class="text-start">
                        <div class="d-flex align-items-center">
                            <img src="{{ $prod->img ? asset($prod->img) : 'https://via.placeholder.com/60?text=No+Image' }}" class="product-cell-img">
                            <div>
                                <h6 class="text-dark-heading mb-0 fw-bold" style="font-size: 0.9rem;">{{ $prod->product_name }}</h6>
                                <small class="text-muted" style="font-size: 0.75rem;">{{ $prod->product_variant ?? 'N/A' }}</small>
                            </div>
                        </div>
                    </td>
                    
                    <td class="text-muted small">
                        @php
                            $sizesArray = is_array($prod->variant_prices) ? array_keys($prod->variant_prices) : [];
                        @endphp
                        {{ !empty($sizesArray) ? implode(', ', $sizesArray) : '-' }}
                    </td>
                    
                    <td>{{ ($prod->qty / 1000) + 0 }} kg</td>
                    
                    <td>
                        @php
                            $expiringSoonBatches = $prod->batches->filter(function($b) {
                                return $b->product_batch_stock_remaining > 0
                                    && $b->product_batch_expired_date
                                    && $b->product_batch_expired_date->between(now(), now()->addDays(30));
                            })->sortBy('product_batch_expired_date');
                            $hasExpiringSoon = $expiringSoonBatches->isNotEmpty();
                            $isLowStock = $prod->product_stock_status === 'Low Stock';
                            $showWarning = $isLowStock || $hasExpiringSoon;
                            $warningTip = collect();
                            if ($isLowStock) $warningTip->push('Low stock (' . (($prod->qty / 1000) + 0) . ' kg)');
                            if ($hasExpiringSoon) {
                                $closestBatch = $expiringSoonBatches->first();
                                $warningTip->push('Batch expires ' . $closestBatch->product_batch_expired_date->diffForHumans() . ' (' . $closestBatch->product_batch_expired_date->format('d M Y') . ')');
                            }
                        @endphp
                        <div class="d-flex justify-content-center align-items-center gap-1">
                            @if($prod->product_stock_status == 'Out of stock')
                                <span class="badge-stock stock-out">Out of stock</span>
                            @elseif($prod->product_stock_status == 'Low Stock')
                                <span class="badge-stock stock-low">Low Stock</span>
                            @else
                                <span class="badge-stock stock-in">In Stock</span>
                            @endif
                            @if($showWarning)
                                <span title="{{ $warningTip->join(' · ') }}"
                                      data-bs-toggle="tooltip"
                                      data-bs-placement="top"
                                      style="cursor:pointer; color:#ffa40a; font-size:0.85rem; line-height:1;">
                                    <i class="bi bi-exclamation-triangle-fill"></i>
                                </span>
                            @endif
                        </div>
                    </td>
                    
                    <td class="text-muted small">{{ $prod->created_at ? $prod->created_at->format('d M Y') : '-' }}</td>
                    
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('admin.products.show', $prod->product_id) }}" class="btn-action-icon text-primary" title="View Details"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('admin.products.edit', $prod->product_id) }}" class="btn-action-icon text-success" title="Edit Product"><i class="bi bi-pencil"></i></a>
                            <button type="button" class="btn-action-icon text-danger border-0 bg-transparent" title="Delete" data-bs-toggle="modal" data-bs-target="#deleteProductModal" onclick="setDeleteModalAction('{{ route('admin.products.destroy', $prod->product_id) }}', '{{ $prod->product_name }}', '{{ $prod->product_variant }}')"><i class="bi bi-trash"></i></button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">No products found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-4 d-flex justify-content-between align-items-center border-top border-light">
        <span class="text-muted small">
            Showing {{ $products->firstItem() ?? 0 }} to {{ $products->lastItem() ?? 0 }} of {{ $products->total() }} entries
        </span>
        
        <nav>
            {{ $products->links('pagination::bootstrap-4') }}
        </nav>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteProductModal" tabindex="-1" aria-labelledby="deleteProductModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header border-bottom-0 pb-0">
        <h5 class="modal-title fw-bold" id="deleteProductModalLabel">Delete Product</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body pt-3">
        Are you sure you want to delete <strong id="deleteProductName">this product</strong>? This action cannot be undone.
      </div>
      <div class="modal-footer border-top-0 pt-0">
        <button type="button" class="btn btn-light fw-bold px-4" data-bs-dismiss="modal">Cancel</button>
        <form id="deleteProductForm" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger fw-bold px-4">Delete</button>
        </form>
      </div>
    </div>
  </div>
</div>

@endsection

@section('scripts')
<script>
    // Initialize Bootstrap tooltips for warning icons
    document.addEventListener('DOMContentLoaded', function () {
        var tooltipEls = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipEls.forEach(function (el) { new bootstrap.Tooltip(el); });
    });

    // Set action URL and product name for the delete modal
    function setDeleteModalAction(url, productName, productVariant) {
        document.getElementById('deleteProductForm').action = url;
        let displayName = productName;
        if (productVariant && productVariant !== 'N/A' && productVariant !== '') {
            displayName += ' variant ' + productVariant;
        }
        document.getElementById('deleteProductName').innerText = displayName;
    }
</script>
@endsection
