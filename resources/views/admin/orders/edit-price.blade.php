@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold text-dark-heading mb-1">Edit Order Price (Nego)</h4>
        <small class="text-muted">Order ID: <span class="fw-bold text-primary">#ORD-7712302</span> (Business)</small>
    </div>
    <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back
    </a>
</div>

<form action="" method="POST">
    @csrf

    <div class="card bg-light border-0 mb-4 opacity-75">
        <div class="card-body p-4">
            <h6 class="fw-bold text-muted mb-3 text-uppercase border-bottom pb-2">
                <i class="bi bi-clock-history me-2"></i>Original Order (Before)
            </h6>
            
            <table class="table table-borderless table-sm mb-0 text-muted">
                <thead>
                    <tr>
                        <th width="40%">Product</th>
                        <th width="15%">Qty</th>
                        <th width="20%">Original Price</th>
                        <th width="25%" class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Aceh Gayo Special <span class="badge bg-secondary ms-1" style="font-size: 0.6rem;">Ground</span></td>
                        <td>50 Kg</td>
                        <td>Rp 195.000</td>
                        <td class="text-end">Rp 9.750.000</td>
                    </tr>
                    <tr class="border-top">
                        <td colspan="3" class="text-end pt-2">Original Shipping</td>
                        <td class="text-end pt-2">Rp 150.000</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="text-end fw-bold">Original Total</td>
                        <td class="text-end fw-bold">Rp 9.900.000</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card-white p-4 shadow-sm border border-primary border-opacity-25">
        <h6 class="fw-bold text-primary mb-4 border-bottom pb-2">
            <i class="bi bi-pencil-square me-2"></i>Negotiated Price (After)
        </h6>

        <div class="alert alert-info small mb-4">
            <i class="bi bi-info-circle me-1"></i> Edit the <strong>Price/Item</strong> or <strong>Shipping Cost</strong> below to update the bill.
        </div>
        
        <table class="table align-middle">
            <thead class="bg-light small text-uppercase text-muted">
                <tr>
                    <th width="40%">Product</th>
                    <th width="15%">Qty</th>
                    <th width="25%">New Price / Item (Rp)</th>
                    <th width="20%" class="text-end">New Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div class="fw-bold">Aceh Gayo Special</div>
                        <small class="text-muted">Ground</small>
                    </td>
                    <td>
                        <input type="number" class="form-control-plaintext fw-bold text-center p-0 qty-val" value="50" readonly>
                    </td>
                    <td>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white">Rp</span>
                            <input type="number" class="form-control fw-bold price-input" value="195000" oninput="calculateNego()">
                        </div>
                        <small class="text-muted fst-italic" style="font-size: 0.7rem;">Normal: 195.000</small>
                    </td>
                    <td class="text-end fw-bold text-dark subtotal-display">Rp 9.750.000</td>
                </tr>
            </tbody>
        </table>

        <div class="row justify-content-end mt-3">
            <div class="col-md-5">
                <div class="bg-light p-3 rounded-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Subtotal Items</span>
                        <span class="fw-bold text-dark" id="negoSubtotal">Rp 9.750.000</span>
                    </div>
                    
                    <div class="mb-3 border-bottom pb-3">
                        <label class="small text-muted fw-bold mb-1">Shipping Cost (Negotiable)</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white">Rp</span>
                            <input type="number" class="form-control fw-bold" id="negoShipping" value="150000" oninput="calculateNego()">
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-primary fs-5">NEW TOTAL</span>
                        <h4 class="fw-bold text-primary mb-0" id="negoGrandTotal">Rp 9.900.000</h4>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary fw-bold w-100 mt-3 py-2 shadow-sm" onclick="return confirm('Save these price changes?')">
                    <i class="bi bi-save me-2"></i> Save New Prices
                </button>
            </div>
        </div>
    </div>
</form>

@endsection

@section('scripts')
<script>
    // Format Rupiah
    const formatter = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    });

    function calculateNego() {
        let itemsSubtotal = 0;

        // 1. Loop semua baris item untuk hitung ulang subtotal per item
        document.querySelectorAll('tbody tr').forEach(row => {
            const priceInput = row.querySelector('.price-input');
            const qtyVal = row.querySelector('.qty-val');
            const subtotalDisplay = row.querySelector('.subtotal-display');

            if (priceInput && qtyVal) {
                const price = parseFloat(priceInput.value) || 0;
                const qty = parseFloat(qtyVal.value) || 0;
                const subtotal = price * qty;

                itemsSubtotal += subtotal;
                
                // Update text subtotal per baris
                subtotalDisplay.innerText = formatter.format(subtotal);
            }
        });

        // 2. Ambil Ongkir Baru
        const shippingInput = document.getElementById('negoShipping');
        const shipping = parseFloat(shippingInput.value) || 0;

        // 3. Hitung Grand Total
        const grandTotal = itemsSubtotal + shipping;

        // 4. Update Tampilan Bawah
        document.getElementById('negoSubtotal').innerText = formatter.format(itemsSubtotal);
        document.getElementById('negoGrandTotal').innerText = formatter.format(grandTotal);
    }
</script>
@endsection