// public/js/order-tracking.js

function sendEmailUpdate() {
    // 1. Ambil Data dari Form Input
    const locationInput = document.getElementById('tracking-location');
    const statusInput = document.getElementById('tracking-status');
    const noteInput = document.getElementById('tracking-note');

    // Validasi sederhana agar tidak error jika elemen tidak ditemukan
    const location = locationInput ? locationInput.value : '-';
    const status = statusInput ? statusInput.value : '-';
    const note = noteInput ? noteInput.value : '-';
    
    // 2. Ambil Data Customer (Dari Text HTML)
    const emailEl = document.getElementById('customer-email');
    const email = emailEl ? emailEl.innerText : '';
    
    // Data Dummy (Nantinya bisa diambil dari data-attribute HTML jika dinamis)
    const orderID = "#ORD-7712309";
    const customerName = "Kristin Watson";

    // 3. Buat Format Pesan Email (Auto Generate)
    const subject = encodeURIComponent(`Update Tracking Order ${orderID} - Archipelago Jaya Nusantara`);
    
    const messageBody = `Dear ${customerName},

We would like to inform you about the latest status update of your order ${orderID}.

--------------------------------------------------
Current Status  : ${status}
Current Location: ${location}
Note            : ${note}
--------------------------------------------------

You can track the full details on our website.
Thank you for shopping with Archipelago Jaya Nusantara!

Best Regards,
Admin Team`;

    const bodyEncoded = encodeURIComponent(messageBody);

    // 4. Arahkan ke Aplikasi Email
    if(email) {
        window.location.href = `mailto:${email}?subject=${subject}&body=${bodyEncoded}`;
    } else {
        alert("Customer email not found!");
    }
}

function handleUpdate(e) {
    e.preventDefault();
    // Simulasi sukses
    alert("Status updated successfully in database!");
    
    // Disini nanti kamu bisa tambahkan kode AJAX/Fetch untuk update ke Backend Laravel
}