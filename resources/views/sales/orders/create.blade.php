@extends('layouts.sales')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-dark-heading mb-1">Input New Order</h4>
        <small class="text-muted">Create order for your customer manually.</small>
    </div>
</div>
@if($errors->any())
    <div class="alert alert-danger rounded-3 mb-4 border-0 shadow-sm">
        <ul class="mb-0 small fw-bold">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger rounded-3 mb-4 border-0 shadow-sm fw-bold small">
        <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success rounded-3 mb-4 border-0 shadow-sm fw-bold small">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
    </div>
@endif

<form id="orderForm" action="{{ route('sales.orders.store') }}" method="POST"> 
    @csrf
    <input type="hidden" name="cart_items" id="cartItemsInput">

    <div class="row g-4">
        
        <div class="col-lg-8">
            
            <div class="card-white p-4 mb-4">
                <h6 class="fw-bold text-dark mb-3 border-bottom pb-2">1. Customer Information</h6>
                
                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label small fw-bold text-muted">Select Customer <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <select class="form-select bg-white" id="customerSelect" name="customer_id" required>
                                <option value="" selected disabled>-- Search My Customers --</option>
                                @foreach($customers as $cust)
                                    <option value="{{ $cust->customer_id }}">{{ $cust->name }} {{ $cust->company_name ? "({$cust->company_name})" : '' }}</option>
                                @endforeach
                                <option value="new">+ Create New Customer</option>
                            </select>
                            <button class="btn btn-outline-secondary" type="button"><i class="bi bi-search"></i></button>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">Phone / WhatsApp <span class="text-danger">*</span></label>
                        <input type="text" class="form-control bg-light" id="custPhone" readonly placeholder="-" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">Customer Type</label>
                        <input type="text" class="form-control bg-light" id="custType" readonly placeholder="-">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold text-muted">Shipping Address <span class="text-danger">*</span></label>
                        <textarea class="form-control bg-white" name="shipping_address" rows="2" id="custAddress" placeholder="Delivery address..." required></textarea>
                    </div>
                </div>
            </div>

            <div class="card-white p-4">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                    <h6 class="fw-bold text-dark mb-0">2. Order Items</h6>
                    <button type="button" class="btn btn-sm btn-primary" id="addItemBtn" onclick="addItem()">
                        <i class="bi bi-plus-lg me-1"></i> Add Item
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-borderless align-middle" id="itemsTable">
                        <thead class="text-muted small text-uppercase bg-light text-center">
                            <tr>
                                <th style="width: 30%">Product</th>
                                <th style="width: 20%">Size</th>
                                <th style="width: 20%">Price (Rp)</th>
                                <th style="width: 10%">Qty</th>
                                <th style="width: 15%">Subtotal</th>
                                <th style="width: 5%"></th>
                            </tr>
                        </thead>
                        <tbody id="itemsBody"></tbody>
                    </table>
                </div>
            </div>

        </div>

        <div class="col-lg-4">
            
            <div class="card-white p-4 sticky-top" style="top: 90px; z-index: 1;">
                <h6 class="fw-bold text-dark mb-3 border-bottom pb-2">3. Payment & Submit</h6>
                
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">Distance for Shipping (Km) <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="number" class="form-control" name="distance_km" id="distanceKm" min="1" value="" oninput="calculateGrandTotal()" required>
                        <span class="input-group-text bg-light">Km</span>
                    </div>
                    <small class="text-muted" style="font-size: 0.7rem;">Shipping cost: Rp 2.500/Km</small>
                    <input type="hidden" name="shipping" id="shippingInput" value="0">
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">Payment Method <span class="text-danger">*</span></label>
                    <select class="form-select bg-white" name="payment_method" id="paymentMethod" required>
                        <option value="" selected disabled>-- Select Payment Method --</option>
                        <option value="bank_transfer">Bank Transfer</option>
                        <option value="virtual_account">Virtual Account</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold text-muted">Sales Note (Optional)</label>
                    <textarea class="form-control bg-white" name="notes" rows="2" placeholder="Ex: Ship in the morning; the customer requests a discount on their next order"></textarea>
                </div>

                <div class="bg-light p-3 rounded-3 mb-4">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Subtotal Items</span>
                        <span class="fw-bold text-dark small" id="grandSubtotal">Rp 0</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Shipping Cost</span>
                        <span class="fw-bold text-dark small" id="shippingDisplay">Rp 0</span>
                    </div>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Tax ({{ $taxName }} {{ $taxRate ?? 11 }}%)</span>
                        <span class="fw-bold text-dark small" id="taxDisplay">Rp 0</span>
                    </div>
                    
                    <div class="border-top my-2"></div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-dark">Grand Total</span>
                        <span class="fw-bold text-primary fs-5" id="finalTotal">Rp 0</span>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow-sm">
                    <i class="bi bi-send-check me-1"></i> Submit Order
                </button>
            </div>

        </div>
    </div>
</form>

@endsection

@section('scripts')
<script>
    @php
        $customersJs = $customers->mapWithKeys(function($c) {
            return [$c->customer_id => [
                'phone' => ($c->customer_phone_code ? ('+' . ltrim($c->customer_phone_code, '+') . ' ') : '') . ($c->customer_phone_number ?? '-'),
                'type' => (in_array(strtolower($c->customer_type), ['personal', 'business']) 
                            ? ucfirst($c->customer_type) 
                            : ((bool) preg_match('/\b(PT|CV|UD|TBK|Tbk|Toko|Store|Shop|Inc|Ltd)\b/i', $c->customer_name) ? 'Business' : 'Personal')),
                'address' => $c->customer_address ?? ''
            ]];
        });
    @endphp
    const productDisplayNames = @json($productDisplayNames);
    const productsByDisplayName = @json($productsByDisplayName);
    const taxRatePercent = {{ $taxRate ?? 11 }} / 100;
    const customers = @json($customersJs);

    const productNameOptionsHtml = (() => {
        let html = '<option value="" selected disabled>-- Select Product --</option>';
        productDisplayNames.forEach(n => {
            html += `<option value="${String(n).replace(/"/g, '&quot;')}">${n}</option>`;
        });
        return html;
    })();

    let itemIndex = 0;

    const formatter = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    });
    
    const numFormat = new Intl.NumberFormat('id-ID', {
        minimumFractionDigits: 0
    });

    // 1. Tambah Baris Item
    function addItem() {
        const tbody = document.getElementById('itemsBody');
        const rows = tbody.querySelectorAll('tr');
        
        if (rows.length > 0) {
            const lastRow = rows[rows.length - 1];
            const productIdHidden = lastRow.querySelector('.product-id-hidden');
            const qtyInput = lastRow.querySelector('.qty-input');
            const qty = parseFloat(qtyInput.value) || 0;
            
            if (!productIdHidden || !productIdHidden.value || qty <= 0) {
                alert('Silakan lengkapi pilihan Product & Size pada baris terakhir sebelum menambah item baru.');
                return;
            }
        }

        const newRow = document.createElement('tr');
        newRow.className = 'text-center align-top border-bottom';
        const idx = itemIndex++;
        newRow.innerHTML = `
            <td class="text-start">
                <select class="form-select form-select-sm text-black product-name-select shadow-none" onchange="onProductNameChanged(this)" required>
                    ${productNameOptionsHtml}
                </select>
                <input type="hidden" name="products[${idx}][product_id]" class="product-id-hidden" value="">
                <input type="hidden" name="products[${idx}][name]" class="product-name-hidden" value="">
                <div class="stock-info mt-1" style="font-size: 0.7rem; white-space: nowrap;"></div>
            </td>
            <td>
                <select class="form-select form-select-sm text-black size-select shadow-none" onchange="onSizeChanged(this)" required disabled>
                    <option value="" selected disabled>-- Size --</option>
                </select>
            </td>
            <td>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light text-muted">Rp</span>
                    <input type="number" name="products[${idx}][price]" class="form-control text-black price-input shadow-none" value="" min="1" oninput="calculateRowSubtotal(this)" required readonly>
                </div>
            </td>
            <td>
                <input type="number" name="products[${idx}][quantity]" class="form-control form-control-sm text-black text-center qty-input shadow-none" value="1" min="1" oninput="calculateRowSubtotal(this)" required>
            </td>
            <td class="fw-bold text-black subtotal-text">Rp 0</td>
            <td>
                <button type="button" class="btn btn-sm btn-outline-danger border-0" onclick="removeItem(this)">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `;
        tbody.appendChild(newRow);
    }

    function removeItem(btn) {
        btn.closest('tr').remove();
        calculateGrandTotal();
    }

    function onProductNameChanged(selectEl) {
        const row = selectEl.closest('tr');
        const sizeSelect = row.querySelector('.size-select');
        const productIdHidden = row.querySelector('.product-id-hidden');
        const priceInput = row.querySelector('.price-input');
        const stockInfo = row.querySelector('.stock-info');

        productIdHidden.value = '';
        priceInput.value = '';
        stockInfo.innerHTML = '';
        row.querySelector('.subtotal-text').innerText = formatter.format(0);

        const name = selectEl.value;
        const sizes = productsByDisplayName[name] || [];
        sizeSelect.innerHTML = '<option value="" selected disabled>-- Size --</option>';
        sizes.forEach(v => {
            const opt = document.createElement('option');
            opt.value = v.id;
            opt.textContent = v.size;
            opt.setAttribute('data-price', v.price);
            opt.setAttribute('data-stock', v.stock);
            opt.setAttribute('data-total-kg', v.total_kg);
            sizeSelect.appendChild(opt);
        });
        sizeSelect.disabled = sizes.length === 0;
        calculateGrandTotal();
    }

    function onSizeChanged(selectEl) {
        const row = selectEl.closest('tr');
        const productIdHidden = row.querySelector('.product-id-hidden');
        const productNameHidden = row.querySelector('.product-name-hidden');
        const priceInput = row.querySelector('.price-input');
        const qtyInput = row.querySelector('.qty-input');
        const stockInfo = row.querySelector('.stock-info');
        const productNameSelect = row.querySelector('.product-name-select');
        
        const selectedOption = selectEl.options[selectEl.selectedIndex];
        productIdHidden.value = selectEl.value;
        productNameHidden.value = productNameSelect.value + ' - ' + selectedOption.textContent;
        priceInput.value = selectedOption.getAttribute('data-price') || '';
        
        const stock = parseInt(selectedOption.getAttribute('data-stock') || '0');
        const totalKg = selectedOption.getAttribute('data-total-kg') || '0';
        
        qtyInput.max = stock;
        if(parseInt(qtyInput.value) > stock) {
            qtyInput.value = stock;
        }

        if(stock > 0) {
            const isLow = parseFloat(totalKg) < 10;
            const color = isLow ? 'text-warning' : 'text-success';
            stockInfo.innerHTML = `<span class="${color} fw-bold"><i class="bi bi-info-circle me-1"></i> Stock: ${totalKg}kg (${stock} pcs)</span>`;
        } else {
            stockInfo.innerHTML = `<span class="text-danger fw-bold"><i class="bi bi-x-circle me-1"></i> Out of Stock</span>`;
        }

        calculateRowSubtotal(priceInput);
    }

    document.getElementById('customerSelect').addEventListener('change', function() {
        const id = this.value;
        const phoneInput = document.getElementById('custPhone');
        
        if (id === 'new') {
            window.location.href = "{{ route('sales.customers.create') }}";
            return;
        }

        if(customers[id]) {
            phoneInput.value = customers[id].phone;
            document.getElementById('custType').value = customers[id].type;
            document.getElementById('custAddress').value = customers[id].address;
            phoneInput.setAttribute('readonly', true);
        }
    });

    function calculateRowSubtotal(input) {
        const row = input.closest('tr');
        const price = parseFloat(row.querySelector('.price-input').value) || 0;
        const qtyInput = row.querySelector('.qty-input');
        const maxStock = parseInt(qtyInput.max) || 0;
        let qty = parseFloat(qtyInput.value) || 0;

        if (qty > maxStock && maxStock > 0) {
            qty = maxStock;
            qtyInput.value = maxStock;
            alert(`Stok tidak mencukupi. Maksimal order untuk variant ini adalah ${maxStock} pcs.`);
        }

        const subtotal = price * qty;
        row.querySelector('.subtotal-text').innerText = formatter.format(subtotal);
        calculateGrandTotal();
    }

    function calculateGrandTotal() {
        let itemsSubtotal = 0;
        
        document.querySelectorAll('#itemsBody tr').forEach(row => {
            const price = parseFloat(row.querySelector('.price-input').value) || 0;
            const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
            itemsSubtotal += (price * qty);
        });

        const tax = itemsSubtotal * taxRatePercent;
        document.getElementById('taxDisplay').innerText = formatter.format(tax);

        const km = parseFloat(document.getElementById('distanceKm').value) || 0;
        const shipping = km * 2500;
        document.getElementById('shippingInput').value = shipping;
        document.getElementById('shippingDisplay').innerText = formatter.format(shipping);

        const grandTotal = itemsSubtotal + tax + shipping;

        document.getElementById('grandSubtotal').innerText = formatter.format(itemsSubtotal);
        document.getElementById('finalTotal').innerText = formatter.format(grandTotal);
    }

    document.addEventListener('DOMContentLoaded', function () {
        addItem();
        calculateGrandTotal();
    });

    document.getElementById('orderForm').addEventListener('submit', function(e) {
        const customer = document.getElementById('customerSelect').value;
        const paymentMethod = document.getElementById('paymentMethod').value;

        if (!customer || customer === "new") {
            e.preventDefault();
            alert('Silakan pilih customer terlebih dahulu.');
            return;
        }

        const rows = document.querySelectorAll('#itemsBody tr');
        const hasValidItem = Array.from(rows).some(r => {
            const pid = r.querySelector('.product-id-hidden')?.value;
            const q = parseFloat(r.querySelector('.qty-input')?.value) || 0;
            return pid && q > 0;
        });

        if (!hasValidItem) {
            e.preventDefault();
            alert('Mohon isi dan tentukan size setidaknya dari 1 buah barang yang akan dibeli.');
            return;
        }

        if(!confirm("Apakah anda yakin ingin mengirim order ini?")) {
            e.preventDefault();
        }
    });
</script>
@endsection