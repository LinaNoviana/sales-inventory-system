@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold text-dark-heading mb-0">Stock Management</h4>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 small">
            <li class="breadcrumb-item"><a href="/admin" class="text-muted text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="#" class="text-muted text-decoration-none">Ecommerce</a></li>
            <li class="breadcrumb-item active" aria-current="page">Stock</li>
        </ol>
    </nav>
</div>

<div class="card-white p-0">
    <div class="p-4 d-flex flex-wrap justify-content-between align-items-center border-bottom border-light gap-3">
        <div class="d-flex align-items-center gap-3">
            <form action="{{ route('admin.products.stock') }}" method="GET" class="d-flex gap-2">
                <div class="table-search-bar">
                    <i class="bi bi-search"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search product..." style="width: 250px;">
                </div>
                <!-- Sort Dropdown -->
                <select name="sort" class="form-select border-0 bg-light" style="width: 150px; border-radius: 8px; font-size: 0.85rem;" onchange="this.form.submit()">
                    <option value="newest" {{ session('stock_management_sort', 'newest') == 'newest' ? 'selected' : '' }}>Newest</option>
                    <option value="oldest" {{ session('stock_management_sort', 'newest') == 'oldest' ? 'selected' : '' }}>Oldest</option>
                    <option value="a-z" {{ session('stock_management_sort', 'newest') == 'a-z' ? 'selected' : '' }}>A - Z</option>
                    <option value="z-a" {{ session('stock_management_sort', 'newest') == 'z-a' ? 'selected' : '' }}>Z - A</option>
                </select>
            </form>
        </div>
    </div>

    <div class="accordion" id="stockAccordion">
        <div class="table-responsive">
            <table class="table table-custom-header align-middle mb-0" style="border-collapse: collapse;">
                <thead class="text-center">
                    <tr>
                        <th>Product ID</th>
                        <th>Product</th>
                        <th>Variant</th>
                        <th>Total Qty</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $prod)
                    <!-- Main Row -->
                    <tr class="border-bottom text-center">
                        <td class="text-muted small fw-medium">{{ $prod->product_id }}</td>
                        <td class="text-start">
                            <div class="d-flex align-items-center">
                                <img src="{{ $prod->img ? asset($prod->img) : 'https://via.placeholder.com/40' }}" class="rounded me-3" style="width:40px; height:40px; object-fit:cover;">
                                <div>
                                    <h6 class="mb-0 fw-bold text-dark" style="font-size: 0.9rem;">{{ $prod->product_name }}</h6>
                                </div>
                            </div>
                        </td>
                        <td class="text-muted small">{{ $prod->product_variant ?? 'N/A' }}</td>
                        <td class="fw-bold fs-6">{{ ($prod->qty / 1000) + 0 }} <span class="text-muted fw-normal" style="font-size: 0.75rem;">kg</span></td>
                        <td>
                            @if($prod->product_stock_status == 'Out of stock')
                                <span class="badge-stock stock-out">Out of stock</span>
                            @elseif($prod->product_stock_status == 'Low Stock')
                                <span class="badge-stock stock-low">Low Stock</span>
                            @else
                                <span class="badge-stock stock-in">In Stock</span>
                            @endif
                        </td>
                        <td class="text-center position-relative">
                            @php
                                $hasBatchAlert = ($prod->batches ?? collect())->contains(function($batch) {
                                    $daysLeft = $batch->product_batch_expired_date ? now()->startOfDay()->diffInDays($batch->product_batch_expired_date->startOfDay(), false) : null;
                                    $isNearExpiry = $daysLeft !== null && $daysLeft <= 30;
                                    $isLowStock = $batch->product_batch_stock_remaining > 0 && $batch->product_batch_stock_remaining < 10000;
                                    return $isNearExpiry || $isLowStock;
                                });
                            @endphp
                            
                            <button class="btn btn-sm btn-outline-primary fw-bold px-3 py-1 dropdown-toggle" style="border-radius: 8px;" type="button" data-bs-toggle="collapse" data-bs-target="#collapseBatches{{ $prod->product_id }}" aria-expanded="false" aria-controls="collapseBatches{{ $prod->product_id }}">
                                Manage Batch
                            </button>

                            @if($hasBatchAlert)
                                <i class="bi bi-exclamation-circle-fill text-danger position-absolute" 
                                   style="font-size: 1.1rem; right: 15px; top: 50%; transform: translateY(-50%);" 
                                   data-bs-toggle="tooltip" 
                                   title="Some batches need attention (low stock or near expiry)"></i>
                            @endif
                        </td>
                    </tr>
                    <!-- Expandable Batch Form & Table -->
                    <tr class="p-0 border-0">
                        <td colspan="6" class="p-0 border-0">
                            <div id="collapseBatches{{ $prod->product_id }}" class="accordion-collapse collapse" data-bs-parent="#stockAccordion">
                                <div class="accordion-body bg-light px-4 py-4" style="box-shadow: inset 0 4px 6px -6px rgba(0,0,0,0.1);">
                                    
                                    <!-- Add Batch Form -->
                                    <form action="{{ route('admin.products.batch.store', $prod->product_id) }}" method="POST" class="row g-2 align-items-end mb-4 bg-white p-3 rounded shadow-sm border">
                                        @csrf
                                        <div class="col-md-5">
                                            <label class="form-label fw-bold small text-muted mb-1">Stock In (kg)</label>
                                            <div class="input-group input-group-sm">
                                                <span class="input-group-text bg-light text-muted"><i class="bi bi-box-seam"></i></span>
                                                <input type="number" step="any" name="stock_in" class="form-control" min="0.1" required placeholder="Enter amount...">
                                            </div>
                                        </div>
                                        <div class="col-md-5">
                                            <label class="form-label fw-bold small text-muted mb-1">Expired Date <small class="text-danger">*</small></label>
                                            <div class="input-group input-group-sm">
                                                <span class="input-group-text bg-light text-muted"><i class="bi bi-calendar-event"></i></span>
                                                <input type="date" name="expired_date" class="form-control" required>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <button type="submit" class="btn btn-sm btn-primary w-100 fw-bold" style="background: var(--accent); border: none;">
                                                <i class="bi bi-plus-circle me-1"></i> Add Batch
                                            </button>
                                        </div>
                                    </form>

                                    <!-- Batch Table -->
                                    <div class="bg-white rounded border overflow-hidden">
                                        <div class="p-3 border-bottom bg-light">
                                            <h6 class="mb-0 fw-bold" style="font-size: 0.85rem;"><i class="bi bi-clock-history me-2 text-muted"></i>Batch History for {{ $prod->name }}</h6>
                                        </div>
                                        <div class="table-responsive">
                                            <table class="table table-sm table-hover align-middle mb-0">
                                                <thead class="text-muted text-center" style="font-size: 0.75rem;">
                                                    <tr>
                                                        <th>Batch ID</th>
                                                        <th>Stock In</th>
                                                        <th>Remaining</th>
                                                        <th>Expired Date</th>
                                                        <th>Created On</th>
                                                        <th style="width: 50px;"></th>
                                                    </tr>
</thead>
                                                <tbody style="font-size: 0.85rem;" class="text-center">
                                                    @forelse(($prod->batches ?? collect())->sortBy(function($b){ return $b->product_batch_expired_date ?? '9999-12-31'; }) as $batch)
                                                        @php
                                                            $daysLeft = $batch->product_batch_expired_date ? now()->startOfDay()->diffInDays($batch->product_batch_expired_date->startOfDay(), false) : null;
                                                            $isNearExpiry = $daysLeft !== null && $daysLeft <= 30;
                                                            $isExpired = $daysLeft !== null && $daysLeft < 0;
                                                            $isLowStock = $batch->product_batch_stock_remaining > 0 && $batch->product_batch_stock_remaining < 10000; // < 10kg
                                                        @endphp
                                                        <tr>
                                                            <td class="text-muted">#{{ $batch->product_batch_id }}</td>
                                                            <td class="fw-bold">{{ ($batch->product_batch_stock_in / 1000) + 0 }} <small class="text-muted fw-normal">kg</small></td>
                                                            <td>
                                                                <span class="fw-bold {{ $batch->product_batch_stock_remaining == 0 ? 'text-danger' : ($isLowStock ? 'text-warning' : 'text-success') }}">
                                                                    {{ ($batch->product_batch_stock_remaining / 1000) + 0 }}
                                                                </span> <small class="text-muted fw-normal">kg</small>
                                                            </td>
                                                            <td>
                                                                @if($batch->product_batch_expired_date)
                                                                    <span class="badge {{ $isNearExpiry ? 'bg-danger text-white' : 'bg-light text-dark border' }} rounded-pill" style="font-size: 0.7rem;">
                                                                        {{ $batch->product_batch_expired_date->format('d M Y') }}
                                                                    </span>
                                                                @else
                                                                    <span class="text-muted">-</span>
                                                                @endif
                                                            </td>
                                                            <td class="text-muted">{{ $batch->product_batch_created_at ? $batch->product_batch_created_at->format('d M Y, H:i') : '-' }}</td>
                                                            <td>
                                                                @if($isNearExpiry)
                                                                    <i class="bi bi-exclamation-triangle-fill text-danger fs-6" 
                                                                       data-bs-toggle="tooltip" 
                                                                       data-bs-placement="top" 
                                                                       title="{{ $isExpired ? 'Batch has expired.' : 'Batch expires in ' . $daysLeft . ' days. Stock is automatically excluded from available total for safety.' }}"></i>
                                                                @elseif($isLowStock)
                                                                    <i class="bi bi-info-circle-fill text-warning fs-6" 
                                                                       data-bs-toggle="tooltip" 
                                                                       data-bs-placement="top" 
                                                                       title="Remaining stock for this batch is low (under 10kg)."></i>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="6" class="text-center text-muted py-4">
                                                                <i class="bi bi-inbox fs-4 mb-2 d-block text-black-50"></i>
                                                                No batches found for this product.
                                                            </td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-search fs-3 mb-3 d-block text-black-50"></i>
                            No products found matching your search.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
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

@endsection

@section('scripts')
<script>
    // Add custom styling behavior to accordions
    document.addEventListener('DOMContentLoaded', function () {
        // Initialize Tooltips
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        const collapses = document.querySelectorAll('.accordion-collapse');
        collapses.forEach(collapse => {
            collapse.addEventListener('show.bs.collapse', function () {
                // Change button text and color when expanded
                const btn = document.querySelector(`[data-bs-target="#${this.id}"]`);
                if(btn) {
                    btn.classList.add('btn-primary', 'text-white');
                    btn.classList.remove('btn-outline-primary');
                    btn.innerHTML = 'Close <i class="bi bi-chevron-up ms-1"></i>';
                }
            });
            collapse.addEventListener('hide.bs.collapse', function () {
                // Revert button text and color when collapsed
                const btn = document.querySelector(`[data-bs-target="#${this.id}"]`);
                if(btn) {
                    btn.classList.remove('btn-primary', 'text-white');
                    btn.classList.add('btn-outline-primary');
                    btn.innerHTML = 'Manage Batch';
                }
            });
        });

        // Script Date Input UX (Min 14 days, open calendar on click)
        const dateInputs = document.querySelectorAll('input[type="date"]');
        
        // Calculate date 14 days from now
        const minDate = new Date();
        minDate.setDate(minDate.getDate() + 14);
        const minDateString = minDate.toISOString().split('T')[0];

        dateInputs.forEach(input => {
            // Set minimum date
            input.setAttribute('min', minDateString);

            // Open calendar picker on click (supported in most modern browsers)
            input.addEventListener('click', function() {
                if(typeof this.showPicker === 'function') {
                    this.showPicker();
                }
            });
        });
    });
</script>
@endsection
