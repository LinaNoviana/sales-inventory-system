// DATA PRODUK (Simulasi Database)
const productList = [
    { id: 1, name: 'Sumatra Mandeling G1', price: 180000 },
    { id: 2, name: 'Aceh Gayo Special', price: 195000 },
    { id: 3, name: 'Toraja Kalosi', price: 210000 },
    { id: 4, name: 'Bali Kintamani', price: 240000 },
    { id: 5, name: 'Java Preanger', price: 175000 },
];

// Format Rupiah
const formatter = new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0
});

// 1. FUNGSI NAMBAH BARIS PRODUK
function addItem() {
    const tbody = document.getElementById('itemsBody');
    
    // --- VALIDASI SEBELUM NAMBAH ---
    const existingRows = tbody.querySelectorAll('tr');
    if (existingRows.length > 0) {
        const lastRow = existingRows[existingRows.length - 1];
        const lastProduct = lastRow.querySelector('.product-select').value;
        const lastVariant = lastRow.querySelector('.variant-select').value;

        if (!lastProduct || lastProduct === "") {
            alert("⚠️ Please select a PRODUCT for the current item first!");
            return;
        }
        if (!lastVariant || lastVariant === "") {
            alert("⚠️ Please select a VARIANT for the current item first!");
            return;
        }
    }
    // --------------------------------

    const rowId = Date.now(); // Unique ID

    // Generate Option Produk
    let productOptions = '<option value="" disabled selected>-- Select Product --</option>';
    productList.forEach(p => {
        productOptions += `<option value="${p.id}" data-price="${p.price}">${p.name}</option>`;
    });

    // HTML Baris Baru
    // Perubahan: Harga kembali jadi READONLY dan type="text" (biar ada format Rp-nya)
    const row = `
        <tr id="row-${rowId}">
            <td>
                <select class="form-select form-select-sm fw-bold product-select" onchange="fillPrice('${rowId}')" required>
                    ${productOptions}
                </select>
            </td>
            <td>
                <select class="form-select form-select-sm text-secondary variant-select" required>
                    <option value="" disabled selected>-- Variant --</option>
                    <option value="beans">Whole Beans</option>
                    <option value="ground">Ground (Bubuk)</option>
                </select>
            </td>
            <td>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light text-muted border-end-0">Rp</span>
                    <input type="text" class="form-control bg-light border-start-0 price-display" value="0" readonly>
                    <input type="hidden" class="price-value" value="0"> 
                </div>
            </td>
            <td>
                <input type="number" class="form-control form-select-sm qty-input" value="1" min="1" oninput="updateCalculation('${rowId}')">
            </td>
            <td class="text-end fw-bold text-dark subtotal-text pt-2">Rp 0</td>
            <td class="text-end">
                <button type="button" class="btn btn-link text-danger p-0" onclick="removeRow('${rowId}')">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        </tr>
    `;
    tbody.insertAdjacentHTML('beforeend', row);
}

// 2. FUNGSI ISI HARGA (Saat Produk Dipilih)
function fillPrice(rowId) {
    const row = document.getElementById(`row-${rowId}`);
    const select = row.querySelector('.product-select');
    const priceDisplay = row.querySelector('.price-display');
    const priceValue = row.querySelector('.price-value');

    // Ambil harga standar dari database
    const standardPrice = parseFloat(select.options[select.selectedIndex].getAttribute('data-price')) || 0;

    // Isi tampilan (Rp ...) dan value hidden (angka murni)
    priceDisplay.value = formatter.format(standardPrice).replace('Rp', '').trim();
    priceValue.value = standardPrice;

    // Hitung ulang
    updateCalculation(rowId);
}

// 3. FUNGSI HITUNG SUBTOTAL (Cuma jalan pas Qty berubah)
function updateCalculation(rowId) {
    const row = document.getElementById(`row-${rowId}`);
    const priceValue = row.querySelector('.price-value'); // Ambil dari hidden input
    const qtyInput = row.querySelector('.qty-input');
    const subtotalText = row.querySelector('.subtotal-text');

    const price = parseFloat(priceValue.value) || 0;
    const qty = parseFloat(qtyInput.value) || 0;

    const subtotal = price * qty;
    
    subtotalText.innerText = formatter.format(subtotal);
    subtotalText.setAttribute('data-subtotal', subtotal);

    calculateGrandTotal();
}

// 4. FUNGSI HAPUS BARIS
function removeRow(rowId) {
    const row = document.getElementById(`row-${rowId}`);
    if (row) row.remove();
    calculateGrandTotal();
}

// 5. HITUNG TOTAL KESELURUHAN
function calculateGrandTotal() {
    let itemsTotal = 0;
    
    document.querySelectorAll('.subtotal-text').forEach(el => {
        itemsTotal += parseFloat(el.getAttribute('data-subtotal')) || 0;
    });

    const shipping = parseFloat(document.getElementById('shippingInput').value) || 0;
    const grandTotal = itemsTotal + shipping;

    document.getElementById('grandSubtotal').innerText = formatter.format(itemsTotal);
    document.getElementById('finalTotal').innerText = formatter.format(grandTotal);
}

document.addEventListener('DOMContentLoaded', () => {
    addItem();
});