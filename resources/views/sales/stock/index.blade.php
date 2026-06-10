@extends('layouts.sales')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">Check Stock Availability</h4>
        <small class="text-muted">Real-time stock monitoring list.</small>
    </div>
</div>

<div class="alert alert-light-blue d-flex align-items-center mb-4" role="alert">
    <i class="bi bi-info-circle-fill me-2 fs-5 text-primary"></i>
    <div class="small">
        <span class="fw-bold">Tip search by Product ID:</span> Each product is provided with a unique ID, which you can rely on to find the exact product you need.
    </div>
</div>

<div class="card-white p-0">

    <div class="p-4 d-flex justify-content-between align-items-center border-bottom border-light">
        <form action="{{ route('sales.stock.index') }}" method="GET" class="d-flex gap-2 align-items-center">
            <div class="table-search-bar">
                <i class="bi bi-search"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search Product ID, Name, or Variant..."
                       style="width: 300px;">
            </div>
            <button type="submit" class="btn btn-primary fw-bold px-4 py-2" style="background: var(--accent); border: none; border-radius: 8px; font-size: 0.85rem;">Search</button>
            @if(request('search'))
                <a href="{{ route('sales.stock.index') }}" class="btn btn-outline-secondary fw-bold px-3 py-2" style="border-radius: 8px; font-size: 0.85rem;">Clear</a>
            @endif
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-custom-header align-middle mb-0">
            <thead>
                    <th class="ps-4 text-center">Product ID</th>
                    <th>Product Name</th>
                    <th class="text-center">Variant</th>
                    <th class="text-center">Current Stock</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>
            <tbody id="auto-update-tbody">
                @forelse($products as $product)
                @php
                    $stockStatus = $product->stock_status ?? '';
                    // Fallback: derive from qty if stock_status not set
                    if (empty($stockStatus)) {
                        $qty = $product->qty ?? 0;
                        if ($qty == 0) $stockStatus = 'Out of stock';
                        elseif ($qty < 10) $stockStatus = 'Low Stock';
                        else $stockStatus = 'In Stock';
                    }
                @endphp
                <tr>
                    <td class="ps-4 text-muted small text-center">
                        @php
                            $prefix = '';
                            $variantLower = strtolower($product->variant ?? '');
                            if (str_contains($variantLower, 'ground')) $prefix = 'GR';
                            elseif (str_contains($variantLower, 'whole')) $prefix = 'WB';
                            else $prefix = 'PR';
                        @endphp
                        {{ $prefix . str_pad($product->product_id, 3, '0', STR_PAD_LEFT) }}
                    </td>
                    <td>
                        <div class="d-flex align-items-center">
                            <img src="{{ $product->img ? asset($product->img) : 'https://via.placeholder.com/60?text=No+Image' }}"
                                 class="product-cell-img me-3"
                                 onerror="this.src='https://via.placeholder.com/60?text=No+Image'">
                            <h6 class="text-dark-heading mb-0 fw-bold" style="font-size: 0.9rem;">{{ $product->name }}</h6>
                        </div>
                    </td>
                    <td class="text-center">
                        <span class="text-muted" style="font-size: 0.85rem;">{{ $product->variant ?? 'N/A' }}</span>
                    </td>
                    <td class="{{ ($product->qty ?? 0) == 0 ? 'text-danger fw-bold' : '' }} text-center">
                        {{ number_format(($product->qty ?? 0) / 1000, 0, ',', '.') }} kg
                    </td>
                    <td class="text-center">
                        @if(str_contains(strtolower($stockStatus), 'out'))
                            <span class="badge-stock stock-out">Out of Stock</span>
                        @elseif(str_contains(strtolower($stockStatus), 'low'))
                            <span class="badge-stock stock-low">Low Stock</span>
                        @else
                            <span class="badge-stock stock-in">In Stock</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5 text-muted">
                        <i class="bi bi-box-seam fs-2 d-block mb-2"></i>
                        No products found.
                    </td>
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
            {{ $products->appends(request()->query())->links('pagination::bootstrap-4') }}
        </nav>
    </div>
</div>

@endsection

@section('scripts')
<script>
    if (typeof initAutoRefresh === 'function') {
        initAutoRefresh(['#auto-update-tbody'], 15000);
    }
</script>
@endsection