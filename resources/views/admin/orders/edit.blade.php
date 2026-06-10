@extends('layouts.admin')

@section('content')

@php
    $isBusiness = $order->customer && $order->customer->type === 'business';
    $customerType = $isBusiness ? 'Business' : 'Personal';
    $badgeClass = $isBusiness ? 'bg-primary-subtle text-primary' : 'bg-light text-secondary border';
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-dark-heading mb-1">Edit Order Details</h4>
        <small class="text-muted">
            Order ID: <span class="fw-bold text-dark">#{{ $order->order_id }}</span> 
            <span class="badge {{ $badgeClass }} ms-2">{{ $customerType }} Customer</span>
        </small>
    </div>
    <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
</div>

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show mb-4 rounded-3 border-0 shadow-sm" role="alert">
        <div class="d-flex align-items-center mb-2">
            <i class="bi bi-exclamation-triangle-fill fs-5 me-2"></i>
            <strong>Please fix the following errors:</strong>
        </div>
        <ul class="mb-0 ps-4">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show mb-4 rounded-3 border-0 shadow-sm" role="alert">
        <div class="d-flex align-items-center">
            <i class="bi bi-x-circle-fill fs-5 me-2"></i>
            <strong>{{ session('error') }}</strong>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4 rounded-3 border-0 shadow-sm" role="alert">
        <div class="d-flex align-items-center">
            <i class="bi bi-check-circle-fill fs-5 me-2"></i>
            <strong>{{ session('success') }}</strong>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<form action="{{ route('admin.orders.update', $order->order_id) }}" method="POST">
    @csrf

    {{-- Hidden fields required for validation --}}
    <input type="hidden" name="status" value="{{ $order->status }}">
    <input type="hidden" name="payment_status" value="{{ $order->payment->payment_status ?? 'unpaid' }}">
    <input type="hidden" name="payment_method" value="{{ $order->payment->payment_method ?? '' }}">
    <input type="hidden" name="notes" value="{{ $order->notes }}">

    <div class="card bg-light border-0 mb-4 opacity-75">
        <div class="card-body p-4">
            <h6 class="fw-bold text-muted mb-3 text-uppercase border-bottom pb-2">
                <i class="bi bi-clock-history me-2"></i>Original Order (Before)
            </h6>
            
            <table class="table table-borderless table-sm mb-0 text-muted">
                <thead>
                    <tr class="text-center">
                        <th width="35%" class="text-start">Product</th>
                        <th width="15%">Size</th>
                        <th width="10%">Qty</th>
                        <th width="20%">Price</th>
                        <th width="20%">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->orderItems as $item)
                    <tr class="text-center">
                        <td class="text-start">{{ $item->product_name }} - {{ $item->product_variant }}</td>
                        <td>{{ $item->size ?? '-' }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                    <tr class="border-top">
                        <td colspan="4" class="text-end pt-2">Original Shipping</td>
                        <td class="text-end pt-2">Rp {{ number_format($order->shipping ?? 0, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td colspan="4" class="text-end fw-bold">Original Total</td>
                        <td class="text-end fw-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card-white p-4 shadow-sm border border-primary border-opacity-25">
        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
            <h6 class="fw-bold text-primary mb-0">
                <i class="bi bi-pencil-square me-2"></i>Edit Details (After)
            </h6>
            
            @if(!$isBusiness)
                <span class="badge bg-warning text-dark border border-warning">
                    <i class="bi bi-lock-fill me-1"></i> Fixed Price (Variant Auto-Update)
                </span>
            @else
                <span class="badge bg-success border border-success">
                    <i class="bi bi-unlock-fill me-1"></i> Full Access (Negotiable)
                </span>
            @endif
        </div>
        
        <table class="table align-middle" id="itemsTable">
            <thead class="bg-light small text-uppercase text-muted">
                <tr class="text-center">
                    <th width="35%" class="text-start">Product</th>
                    <th width="15%">Size</th> 
                    <th width="15%">Qty</th>
                    <th width="20%">Price / Item (Rp)</th>
                    <th width="15%">New Subtotal</th>
                </tr>
            </thead>
            <tbody id="itemsBody">
                @foreach($order->orderItems as $index => $item)
                <tr class="item-row text-center">
                    <td class="text-start">
                        @if($isBusiness)
                        <select class="form-select product-name-select" required onchange="filterVariants(this)">
                            <option value="">Select Product...</option>
                            @foreach($products as $p)
                                @php
                                    $displayName = $p->name . ($p->variant ? " - " . $p->variant : "");
                                    $isSelected = ($item->variant?->product_id == $p->product_id);
                                @endphp
                                <option value="{{ $displayName }}" {{ $isSelected ? 'selected' : '' }}>
                                    {{ $displayName }}
                                </option>
                            @endforeach
                        </select>
                        @else
                        <div class="fw-bold text-dark">{{ $item->product_name }} - {{ $item->product_variant }}</div>
                        <small class="text-muted">#{{ $item->variant->product_id ?? '' }}</small>
                        <input type="hidden" name="products[{{ $index }}][product_variant_id]" value="{{ $item->product_variant_id }}">
                        @endif
                    </td>
                    <td>
                        @if($isBusiness)
                        <select name="products[{{ $index }}][product_variant_id]" class="form-select variant-select" required onchange="updateVariantDetails(this)">
                            <option value="">Select Size...</option>
                            @php
                                $selectedProduct = $products->firstWhere('product_id', $item->variant?->product_id);
                            @endphp
                            @if($selectedProduct)
                                @foreach($selectedProduct->variants as $v)
                                    <option value="{{ $v->product_variant_id }}" 
                                        data-price="{{ (int)$v->price }}" 
                                        data-variant="{{ $v->size }}"
                                        {{ $item->product_variant_id == $v->product_variant_id ? 'selected' : '' }}>
                                        {{ $v->size }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                        @else
                        <div class="variant-display">{{ $item->size ?? '-' }}</div>
                        @endif
                    </td>
                    <td>
                        @if($isBusiness)
                        <input type="number" name="products[{{ $index }}][quantity]" class="form-control qty-input" value="{{ $item->quantity }}" min="1" required oninput="calculateTotal()">
                        @else
                        <input type="number" name="products[{{ $index }}][quantity]" class="form-control-plaintext fw-bold text-center p-0 qty-input text-black" value="{{ $item->quantity }}" readonly>
                        @endif
                    </td>
                    <td>
                        <div class="input-group input-group-sm">
                            @if(!$isBusiness)
                                <span class="input-group-text bg-light text-muted border-end-0">
                                    <i class="bi bi-lock-fill"></i>
                                </span>
                            @else
                                <span class="input-group-text bg-white">Rp</span>
                            @endif
                            
                            <input type="number" name="products[{{ $index }}][price]" 
                                   class="form-control fw-bold price-input text-black {{ $isBusiness ? 'bg-white' : 'bg-light border-start-0' }}" 
                                   value="{{ (int)$item->price }}" 
                                   oninput="calculateTotal()"
                                   {{ $isBusiness ? '' : 'readonly' }}> 
                        </div>
                    </td>
                    <td>
                        <div class="d-flex align-items-center justify-content-center gap-2">
                            <span class="fw-bold text-black subtotal-display">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                            @if($isBusiness)
                            <button type="button" class="btn btn-sm text-danger btn-remove-item p-0 m-0 border-0" onclick="removeRow(this)" title="Remove Item">
                                <i class="bi bi-trash"></i>
                            </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        @if($isBusiness)
        <div class="mb-3">
            <button type="button" class="btn btn-sm btn-outline-primary" id="btn-add-item">
                <i class="bi bi-plus-circle me-1"></i> Add Product
            </button>
        </div>
        @endif

        <div class="row justify-content-end mt-3">
            <div class="col-md-5">
                <div class="bg-light p-3 rounded-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Subtotal Items</span>
                        <span class="fw-bold text-black" id="newSubtotal">Rp {{ number_format($order->orderItems->sum('subtotal'), 0, ',', '.') }}</span>
                    </div>
                    
                    <div class="mb-2">
                        <label class="small text-muted fw-bold mb-1">
                            Shipping Cost {{ $isBusiness ? '(Negotiable)' : '(Fixed)' }}
                        </label>
                        <div class="input-group input-group-sm">
                             @if(!$isBusiness)
                                <span class="input-group-text bg-light text-muted border-end-0">
                                    <i class="bi bi-lock-fill"></i>
                                </span>
                            @else
                                <span class="input-group-text bg-white">Rp</span>
                            @endif
                            
                            <input type="number" name="shipping"
                                   class="form-control fw-bold text-black {{ $isBusiness ? 'bg-white' : 'bg-light border-start-0' }}" 
                                   id="newShipping" 
                                   value="{{ $order->shipping > 0 ? (int)$order->shipping : '' }}" 
                                   oninput="calculateTotal()"
                                   {{ $isBusiness ? '' : 'readonly' }}>
                        </div>
                    </div>

                    <div class="mb-3 border-bottom pb-3">
                        <label class="small text-muted fw-bold mb-1">
                            Tax ({{ $taxName }} {{ $taxRate }}%)
                        </label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light text-muted border-end-0">Rp</span>
                            <input type="text" name="tax"
                                   class="form-control fw-bold bg-light border-start-0 text-black" 
                                   id="newTax" 
                                   value="{{ number_format($order->tax, 0, ',', '.') }}" 
                                   readonly>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-primary fs-5">NEW TOTAL</span>
                        <h4 class="fw-bold text-primary mb-0" id="newGrandTotal">Rp {{ number_format($order->total, 0, ',', '.') }}</h4>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary fw-bold w-100 mt-3 py-2 shadow-sm" onclick="return confirm('Save changes?')">
                    <i class="bi bi-save me-2"></i> Update Order
                </button>
            </div>
        </div>
    </div>
</form>

<style>
    /* Paksa text warna hitam */
    .text-black { color: #000 !important; }
    
    /* Override focus state (Hilangkan glow biru default) */
    .form-control:focus, .form-select:focus {
        border-color: #ced4da; 
        box-shadow: none;      
    }
</style>

@endsection

@section('scripts')
<script>
    const productsList = {!! json_encode($products->flatMap(function($p) {
        $variants = [];
        $displayName = $p->name . ($p->variant ? " - " . $p->variant : "");
        foreach ($p->variants as $v) {
            $variants[] = [
                'variant_id' => $v->product_variant_id,
                'product_id' => $p->product_id,
                'name' => $displayName,
                'size' => $v->size,
                'price' => (int)$v->price
            ];
        }
        return $variants;
    })->values()->all()) !!};

    const formatter = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    });

    const numFormat = new Intl.NumberFormat('id-ID', {
        minimumFractionDigits: 0
    });

    let itemIndex = {{ count($order->orderItems) }};

    function filterVariants(select) {
        const row = select.closest('tr');
        const productName = select.value;
        const variantSelect = row.querySelector('.variant-select');
        
        variantSelect.innerHTML = '<option value="">Select Size...</option>';
        row.querySelector('.price-input').value = '';
        row.querySelector('.qty-input').value = 1;
        row.querySelector('.subtotal-display').innerText = 'Rp 0';
        
        if (productName) {
            const availableVariants = productsList.filter(p => p.name === productName);
            availableVariants.forEach(v => {
                const opt = document.createElement('option');
                opt.value = v.variant_id;
                opt.setAttribute('data-price', v.price);
                opt.setAttribute('data-variant', v.size);
                opt.textContent = v.size;
                variantSelect.appendChild(opt);
            });
        }
        
        calculateTotal();
    }

    function updateVariantDetails(select) {
        const option = select.options[select.selectedIndex];
        const row = select.closest('tr');
        
        if (option && option.value) {
            const price = option.getAttribute('data-price');
            const variant = option.getAttribute('data-variant');
            const productNameSelect = row.querySelector('.product-name-select');

            const currentFullName = productNameSelect.value + ' - ' + variant;

            // Validasi duplikasi produk + size
            const allRows = document.querySelectorAll('.item-row');
            let duplicateCount = 0;
            allRows.forEach(r => {
                const pSel = r.querySelector('.product-name-select');
                const vSel = r.querySelector('.variant-select');
                if (pSel && vSel && vSel.value) {
                    const vOpt = vSel.options[vSel.selectedIndex];
                    const vSize = vOpt ? vOpt.getAttribute('data-variant') : '';
                    const fullName = pSel.value + ' - ' + vSize;
                    if (fullName === currentFullName) {
                        duplicateCount++;
                    }
                }
            });

            if (duplicateCount > 1) {
                alert('This product size is already added. Please update the quantity of the existing row instead.');
                select.value = ''; // Reset pilihan
                row.querySelector('.price-input').value = '';
                row.querySelector('.subtotal-display').innerText = 'Rp 0';
                calculateTotal();
                return;
            }

            row.querySelector('.price-input').value = price;
            
            // Set default qty if empty
            if (!row.querySelector('.qty-input').value) {
                row.querySelector('.qty-input').value = 1;
            }
            
            calculateTotal();
        } else {
            row.querySelector('.price-input').value = '';
            row.querySelector('.subtotal-display').innerText = 'Rp 0';
            calculateTotal();
        }
    }

    function removeRow(btn) {
        const row = btn.closest('tr');
        row.remove();
        calculateTotal();
    }

    const btnAddItem = document.getElementById('btn-add-item');
    if(btnAddItem) {
        btnAddItem.addEventListener('click', function() {
            // Validasi baris sebelumnya tidak boleh kosong
            const existingRows = document.querySelectorAll('.item-row');
            let hasEmptyRow = false;
            
            existingRows.forEach(row => {
                const variantSelect = row.querySelector('.variant-select');
                if (variantSelect && variantSelect.value === "") {
                    hasEmptyRow = true;
                }
            });

            if (hasEmptyRow) {
                alert('Please select a Product and Size for the existing rows before adding a new one.');
                return;
            }

            const tbody = document.getElementById('itemsBody');
            const tr = document.createElement('tr');
            tr.className = 'item-row text-center';
            tr.innerHTML = `
                        <td class="text-start">
                            <select class="form-select product-name-select" required onchange="filterVariants(this)">
                                <option value="">Select Product...</option>
                                @foreach($products as $p)
                                    @php
                                        $displayName = $p->name . ($p->variant ? " - " . $p->variant : "");
                                    @endphp
                                    <option value="{{ $displayName }}">{{ $displayName }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <select name="products[${itemIndex}][product_variant_id]" class="form-select variant-select" required onchange="updateVariantDetails(this)">
                                <option value="">Select Size...</option>
                            </select>
                        </td>
                        <td>
                            <input type="number" name="products[${itemIndex}][quantity]" class="form-control qty-input" value="1" min="1" required oninput="calculateTotal()">
                        </td>
                        <td>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white">Rp</span>
                                <input type="number" name="products[${itemIndex}][price]" 
                                       class="form-control fw-bold price-input text-black bg-white" 
                                       value="0" 
                                       oninput="calculateTotal()"> 
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center justify-content-center gap-2">
                                <span class="fw-bold text-black subtotal-display">Rp 0</span>
                                <button type="button" class="btn btn-sm text-danger btn-remove-item p-0 m-0 border-0" onclick="removeRow(this)" title="Remove Item">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
            `;
            tbody.appendChild(tr);
            itemIndex++;
        });
    }

    // 2. Fungsi Hitung Total (Subtotal, Tax, Grand Total)
    function calculateTotal() {
        let itemsSubtotal = 0;

        document.querySelectorAll('.item-row').forEach(row => {
            const priceInput = row.querySelector('.price-input');
            const qtyVal = row.querySelector('.qty-input');
            const subtotalDisplay = row.querySelector('.subtotal-display');

            if (priceInput && qtyVal) {
                const price = parseFloat(priceInput.value) || 0;
                const qty = parseFloat(qtyVal.value) || 0;
                const subtotal = price * qty;
                
                itemsSubtotal += subtotal;
                subtotalDisplay.innerText = formatter.format(subtotal);
            }
        });

        // Hitung Tax dari Subtotal Item)
        const taxRate = {{ $taxRate }};
        const tax = itemsSubtotal * (taxRate / 100);
        document.getElementById('newTax').value = numFormat.format(tax);

        // Ambil Ongkir
        const shippingInput = document.getElementById('newShipping');
        const shipping = parseFloat(shippingInput.value) || 0;

        // Hitung Grand Total
        const grandTotal = itemsSubtotal + shipping + tax;

        // Update Tampilan
        document.getElementById('newSubtotal').innerText = formatter.format(itemsSubtotal);
        document.getElementById('newGrandTotal').innerText = formatter.format(grandTotal);
    }
    
    document.addEventListener("DOMContentLoaded", function() {
        calculateTotal();
    });
</script>
@endsection