@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-dark-heading mb-1">Input New Order</h4>
        <small class="text-muted">Record order from WhatsApp/Sales manually</small>
    </div>
    
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 small">
            <li class="breadcrumb-item"><a href="/admin" class="text-muted text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="/admin/orders" class="text-muted text-decoration-none">Orders</a></li>
            <li class="breadcrumb-item active" aria-current="page">Input Order</li>
        </ol>
    </nav>
</div>

@if(session('error'))
    <div class="alert alert-danger mb-4">
        {{ session('error') }}
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success mb-4">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger mb-4">
        <ul class="mb-0">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form id="orderForm" action="{{ route('admin.orders.store') }}" method="POST">
    @csrf

    <div class="row g-4">
        <!-- Row 1: Customer Name & Phone -->
        <div class="col-md-6">
            <label class="form-label small text-muted text-uppercase fw-bold">Customer Name <span class="text-danger">*</span></label>
            <select name="customer_user_id" id="customerSelect" class="form-select text-black shadow-none" required onchange="onCustomerChanged()">
                <option value="" selected disabled>-- Select Customer --</option>
                @foreach($customers as $c)
                    @php($meta = $dummyCustomerMeta[$c->customer_id] ?? null)
                    <option value="{{ $c->customer_id }}" data-name="{{ $c->name }}" data-email="{{ $c->email }}" data-phone="{{ $meta['phone'] ?? '' }}" data-address="{{ $meta['address'] ?? '' }}" data-type="{{ $meta['type'] ?? '' }}">
                        {{ $c->name }}
                    </option>
                @endforeach
            </select>

        </div>
        <div class="col-md-6 d-flex flex-column">
            <label class="form-label small text-muted text-uppercase fw-bold d-flex justify-content-between align-items-center" style="margin-bottom: 8px;">
                <span>Phone / WhatsApp <span class="text-danger">*</span></span>
                <div id="customerTypeBadge" style="display:none;"></div>
            </label>
            <input type="text" id="customerPhoneDisplay" class="form-control text-black shadow-none" placeholder="Auto from customer" readonly>
        </div>
        
        <!-- Row 2: Delivery Address & Notes -->
        <div class="col-md-6">
            <label class="form-label small text-muted text-uppercase fw-bold">Customer Address</label>
            <textarea id="customerAddressInput" class="form-control bg-light text-black shadow-none" rows="2" placeholder="Auto from customer..." readonly></textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label small text-muted text-uppercase fw-bold">Notes (Optional)</label>
            <textarea name="notes" class="form-control text-black shadow-none" rows="2" placeholder="Internal notes..."></textarea>
        </div>

        <!-- Row 3: Payment Method -->
        <input type="hidden" name="source" value="WhatsApp">
        <div class="col-md-6">
            <label class="form-label small text-muted text-uppercase fw-bold">Payment Method <span class="text-danger">*</span></label>
            <select name="payment_method" class="form-select text-black shadow-none" required>
                <option value="" selected disabled>-- Select Payment --</option>
                <option value="virtual_account">Virtual Account</option>
                <option value="bank_transfer">Bank Transfer</option>
            </select>
        </div>
    </div>

    <div class="card-white p-4 mb-4 mt-3">
        <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
            <h6 class="fw-bold text-primary mb-0"><i class="bi bi-cart-fill me-2"></i>Order Items</h6>
            <button type="button" class="btn btn-sm btn-primary" id="addItemBtn" onclick="addItem()">
                <i class="bi bi-plus-lg me-1"></i> Add Item
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-borderless align-middle" id="itemsTable">
                <thead class="text-muted small text-uppercase bg-light text-center">
                    <tr>
                        <th style="width: 30%">Product</th>
                        <th style="width: 15%">Size</th>
                        <th style="width: 20%">Price (Rp)</th>
                        <th style="width: 10%">Qty</th>
                        <th style="width: 20%">Subtotal</th>
                        <th style="width: 5%"></th>
                    </tr>
                </thead>
                <tbody id="itemsBody"></tbody>
            </table>
        </div>

        <div class="row justify-content-end mt-4">
            <div class="col-md-5">
                <div class="bg-light p-3 rounded-3 border">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small fw-bold">Subtotal Items</span>
                        <span class="fw-bold text-dark" id="grandSubtotal">Rp 0</span>
                    </div>
                    
                    <div class="mb-2">
                        <label class="small text-muted fw-bold mb-1">Distance for Shipping (Km) <span class="text-danger">*</span></label>
                        <div class="input-group input-group-sm">
                            <input type="number" name="distance_km" class="form-control text-black fw-bold shadow-none" id="distanceKm" value="" min="0" oninput="calculateGrandTotal()" required>
                            <span class="input-group-text bg-light text-muted">Km</span>
                        </div>
                        <small class="text-muted" style="font-size: 0.7rem;">Rp 2.500/Km</small>
                        <input type="hidden" name="shipping" id="shippingInput" value="0">
                    </div>

                    <div class="mb-3 border-bottom pb-3">
                        <label class="small text-muted fw-bold mb-1">Tax ({{ $taxName }} {{ $taxRate }}%)</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light border-end-0 text-muted">Rp</span>
                            <input type="text" class="form-control bg-light border-start-0 text-black fw-bold shadow-none" id="taxInput" value="0" readonly>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-primary fs-5">TOTAL</span>
                        <h4 class="fw-bold text-primary mb-0" id="finalTotal">Rp 0</h4>
                    </div>
                </div>
                
                <button type="submit" id="saveOrderBtn" class="btn btn-primary w-100 mt-3 py-2 fw-bold shadow-sm" style="background: var(--accent); border: none;">
                    <i class="bi bi-save2 me-2"></i> Save Order
                </button>
            </div>
        </div>
    </div>
</form>

<style>
    /* Agar tulisan hitam pekat dan highlight form standar */
    .text-black { color: #000 !important; }
    .form-control:focus, .form-select:focus { 
        border-color: #ced4da; 
        box-shadow: none; 
    }
</style>

@endsection

@section('scripts')
<script>
    const productDisplayNames = @json($productDisplayNames);
    const productsByDisplayName = @json($productsByDisplayName);
    const taxRatePercent = {{ $taxRate ?? 11 }} / 100;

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
        
        // Cek baris terakhir apakah sudah ada produk yang dipilih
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
                <input type="number" name="products[${idx}][quantity]" class="form-control form-control-sm text-black text-center qty-input shadow-none" value="" min="1" oninput="calculateRowSubtotal(this)" required>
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

    // 3. Hapus Baris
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

    function onCustomerChanged() {
        const sel = document.getElementById('customerSelect');
        const opt = sel.options[sel.selectedIndex];
        if (!opt || !opt.value) {
            return;
        }

        const name = opt.getAttribute('data-name') || '';
        const email = opt.getAttribute('data-email') || '';
        const phone = opt.getAttribute('data-phone') || '';
        const type = opt.getAttribute('data-type') || '';

        const addrInput = document.getElementById('customerAddressInput');
        if (addrInput) {
            addrInput.value = opt.getAttribute('data-address') || '';
        }

        const badge = document.getElementById('customerTypeBadge');
        if (type) {
            const cls = type === 'Business' ? 'bg-primary-subtle text-primary border border-primary-subtle' : 'bg-light text-secondary border';
            badge.innerHTML = `<span class="badge ${cls} rounded-pill px-3" style="font-size: 0.7rem;">${type}</span>`;
            badge.style.display = 'block';
        } else {
            badge.style.display = 'none';
        }

        const phoneInput = document.getElementById('customerPhoneDisplay');
        if (phoneInput) {
            phoneInput.value = phone || '';
        }
    }

    // 5. Hitung Subtotal per Baris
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

    // 7. Hitung Total Keseluruhan
    function calculateGrandTotal() {
        let itemsSubtotal = 0;
        
        document.querySelectorAll('#itemsBody tr').forEach(row => {
            const price = parseFloat(row.querySelector('.price-input').value) || 0;
            const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
            itemsSubtotal += (price * qty);
        });

        // Hitung Tax dinamis
        const tax = itemsSubtotal * taxRatePercent;
        document.getElementById('taxInput').value = numFormat.format(tax);

        // Ongkir
        const km = parseFloat(document.getElementById('distanceKm').value) || 0;
        const shipping = km * 2500;
        document.getElementById('shippingInput').value = shipping;

        // Total
        const grandTotal = itemsSubtotal + tax + shipping;

        document.getElementById('grandSubtotal').innerText = formatter.format(itemsSubtotal);
        document.getElementById('finalTotal').innerText = formatter.format(grandTotal);
    }

    document.addEventListener('DOMContentLoaded', function () {
        addItem();
    });

    document.getElementById('orderForm').addEventListener('submit', function(e) {
        const customer = document.getElementById('customerSelect').value;
        const paymentMethod = document.querySelector('select[name="payment_method"]').value;

        if (!customer || !paymentMethod) {
            e.preventDefault();
            alert('Mohon isi terlebih dahulu seluruh data form Order wajib di atas (Customer, Address, Source, dan Payment Method) sebelum tombol Save ditekan.');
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
    });
</script>
@endsection