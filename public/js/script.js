document.addEventListener("DOMContentLoaded", function () {

    // ==========================================
    // 1. NAVBAR SCROLL EFFECT
    // ==========================================
    const navbar = document.querySelector('.navbar');

    if (navbar) {
        window.addEventListener('scroll', function () {
            if (window.scrollY > 50) {
                // Background Gelap Transparan #2a1d11
                navbar.style.backgroundColor = 'rgba(42, 29, 17, 0.9)';
                navbar.style.backdropFilter = 'blur(10px)';
                navbar.style.boxShadow = '0 4px 10px rgba(0,0,0,0.3)';
            } else {
                navbar.style.backgroundColor = 'transparent';
                navbar.style.backdropFilter = 'none';
                navbar.style.boxShadow = 'none';
            }
        });
    }


    // ==========================================
    // 2. SCROLL OBSERVER (ANIMASI MUNCUL)
    // ==========================================
    const observerOptions = {
        threshold: 0.15,
        rootMargin: "0px 0px -50px 0px"
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add("visible");

                // Trigger Typewriter jika ada
                if (entry.target.classList.contains("typewriter-wrapper")) {
                    const textElement = entry.target.querySelector(".typewriter-text");
                    if (textElement) startTypewriter(textElement);
                }

                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    const animatedElements = document.querySelectorAll(
        ".animate-fade-up, .animate-fade-down, .animate-on-scroll, .slide-right, .slide-left, .zoom-in"
    );
    animatedElements.forEach((el) => observer.observe(el));


    // ==========================================
    // 3. COUNTER ANIMATION (ANGKA NAIK)
    // ==========================================
    const counterStats = document.querySelectorAll(".counter");

    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                const counter = entry.target;
                const target = +counter.getAttribute("data-target");

                const duration = 2000;
                let current = 0;
                const increment = Math.ceil(target / 100);

                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        counter.innerText = target;
                        clearInterval(timer);
                    } else {
                        counter.innerText = current;
                    }
                }, 20);

                counterObserver.unobserve(counter);
            }
        });
    }, observerOptions);

    counterStats.forEach(counter => counterObserver.observe(counter));


    // ==========================================
    // 4. TYPEWRITER EFFECT
    // ==========================================
    function startTypewriter(element) {
        if (!element) return;
        const text = element.innerText;
        element.innerHTML = "";
        element.classList.add("typewriter-cursor");

        let i = 0;
        const speed = 40;

        function type() {
            if (i < text.length) {
                element.innerHTML += text.charAt(i);
                i++;
                setTimeout(type, speed);
            } else {
                setTimeout(() => element.classList.remove("typewriter-cursor"), 1000);
            }
        }
        type();
    }


    // ==========================================
    // 5. SHOPPING CART LOGIC (IDR + DROPDOWN)
    // ==========================================
    const cartBtn = document.getElementById('cart-btn');
    const closeCartBtn = document.getElementById('close-cart');
    const cartSidebar = document.getElementById('cart-sidebar');
    const cartOverlay = document.getElementById('cart-overlay');
    const cartItemsContainer = document.getElementById('cart-items-container');
    const cartCountEl = document.getElementById('cart-count');
    const cartSubtotalEl = document.getElementById('cart-subtotal');

    const isGuest = window.currentUserId === 'guest' || !window.currentUserId;
    const guestCartKey = 'cart_archipelago_guest';
    const userCartKey = 'cart_archipelago_' + window.currentUserId;

    // Guest cart pakai sessionStorage (hilang saat refresh/tutup tab)
    // Logged-in user cart pakai localStorage (persist antar session)

    if (window.justRegistered && !isGuest) {
        // Baru register: pindahkan cart guest ke akun baru
        let guestCart = sessionStorage.getItem(guestCartKey);
        if (guestCart && guestCart !== "[]") {
            localStorage.setItem(userCartKey, guestCart);
        }
        sessionStorage.removeItem(guestCartKey);
    } else if (window.justLoggedIn && !isGuest) {
        // Baru login: cek apakah akun sudah punya cart
        let guestCart = sessionStorage.getItem(guestCartKey);
        let userCart = localStorage.getItem(userCartKey);

        let parsedUserCart = [];
        try { parsedUserCart = JSON.parse(userCart) || []; } catch (e) { }

        // Jika akun user sudah punya cart, tetap pakai milik akun.
        // Jika akun user cart-nya kosong dan guest punya cart, pindahkan ke user.
        if (parsedUserCart.length === 0 && guestCart && guestCart !== "[]") {
            let parsedGuestCart = [];
            try { parsedGuestCart = JSON.parse(guestCart) || []; } catch (e) { }
            if (parsedGuestCart.length > 0) {
                localStorage.setItem(userCartKey, guestCart);
            }
        }

        // Hapus cart guest dari sessionStorage
        sessionStorage.removeItem(guestCartKey);
    }

    // --- Helper: Format Rupiah (180000 -> "Rp 180.000") ---
    const formatRupiah = (number) => {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        }).format(number);
    };

    // --- Helper: Parse Rupiah ("Rp 180.000" -> 180000) ---
    const parseRupiah = (priceString) => {
        // Hapus semua karakter kecuali angka
        return parseInt(priceString.replace(/[^0-9]/g, ''), 10);
    };

    // --- Helper: Get Product Code by Title and Variant ---
    const getProductCode = (title, variant) => {
        let prefix = 'WB';
        const vLower = (variant || '').toLowerCase();
        if (vLower.includes('ground')) {
            prefix = 'GR';
        } else if (vLower.includes('whole bean')) {
            prefix = 'WB';
        }
        
        let num = '001';
        const tLower = (title || '').toLowerCase();
        if (tLower.includes('grade 1') || tLower.includes('1')) {
            num = '001';
        } else if (tLower.includes('grade 2') || tLower.includes('2')) {
            num = '002';
        } else if (tLower.includes('grade 3') || tLower.includes('3')) {
            num = '003';
        } else if (tLower.includes('grade 4a') || tLower.includes('4a')) {
            num = '004';
        } else if (tLower.includes('grade 4b') || tLower.includes('4b')) {
            num = '005';
        }
        return prefix + num;
    };

    // Load cart dari storage yang sesuai
    let cart = isGuest
        ? (JSON.parse(sessionStorage.getItem(guestCartKey)) || [])
        : (JSON.parse(localStorage.getItem(userCartKey)) || []);

    // Ensure all loaded cart items have productCode populated correctly
    let cartModified = false;
    cart.forEach(item => {
        const resolvedCode = getProductCode(item.title, item.variant);
        if (!item.productCode || item.productCode === '-' || item.productCode !== resolvedCode) {
            item.productCode = resolvedCode;
            cartModified = true;
        }
    });
    if (cartModified) {
        if (isGuest) {
            sessionStorage.setItem(guestCartKey, JSON.stringify(cart));
        } else {
            localStorage.setItem(userCartKey, JSON.stringify(cart));
        }
    }

    // Jika load halaman langsung ada isinya, render
    if (cart.length > 0) {
        // Panggil setelah 100ms agar DOM & Helper siap
        setTimeout(() => updateCartUI(), 100);
    }

    // --- Toggle Sidebar ---
    function toggleCart() {
        if (cartSidebar && cartOverlay) {
            cartSidebar.classList.toggle('open');
            cartOverlay.classList.toggle('open');
        }
    }

    // Event Listener Buka/Tutup
    if (cartBtn) cartBtn.addEventListener('click', (e) => { e.preventDefault(); toggleCart(); });
    if (closeCartBtn) closeCartBtn.addEventListener('click', toggleCart);
    if (cartOverlay) cartOverlay.addEventListener('click', toggleCart);

    // --- Add to Cart Logic ---
    const addButtons = document.querySelectorAll('.btn-add-cart');

    addButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            const card = this.closest('.product-card') || this.closest('.cart-data-provider');
            if (!card) return;

            // Ambil Data dari HTML
            const titleEl = card.querySelector('.product-title');
            const title = titleEl ? titleEl.innerText : 'Unknown Product';

            const priceEl = card.querySelector('.price-current');
            const priceStr = priceEl ? priceEl.innerText : 'Rp 0';
            const price = parseRupiah(priceStr); // Convert Rp string ke Number

            const imgEl = card.querySelector('img.cart-img') || card.querySelector('img');
            const imageSrc = imgEl ? imgEl.src : '';

            const variantSelect = card.querySelector('select');
            let variant = variantSelect ? variantSelect.value : 'Whole Bean';

            // Override with dataset if explicit variant is placed directly on the button
            if (this.dataset.variant) {
                variant = this.dataset.variant;
            }

            // Extract variant pricing map if available
            let variantPrices = {};
            if (this.dataset.variantPrices) {
                try {
                    variantPrices = JSON.parse(this.dataset.variantPrices);
                } catch (e) {
                    console.error("Error parsing variant prices", e);
                }
            }

            // Ambil input Qty secara dinamis
            const qtyInput = card.querySelector('.modal-qty');
            const qtyToAdd = qtyInput ? parseInt(qtyInput.value) : 1;

            // Cek apakah item + varian yg sama sudah ada
            const existingItem = cart.find(item => item.title === title && item.variant === variant);

            // Get product code from button data-id
            const productCode = this.dataset.id || getProductCode(title, variant);

            if (existingItem) {
                existingItem.qty += qtyToAdd;
                // Keep productCode in sync
                existingItem.productCode = productCode;
            } else {
                cart.push({
                    title: title,
                    productCode: productCode,
                    price: price,
                    image: imageSrc,
                    variant: variant,
                    qty: qtyToAdd,
                    prices: Object.keys(variantPrices).length > 0 ? variantPrices : { [variant]: price }
                });
            }

            // Reset quantity input after adding to cart
            if (qtyInput) {
                qtyInput.value = 1;
            }

            // Update Tampilan (Tanpa buka sidebar otomatis)
            updateCartUI();

            // Visual Feedback Tombol "Added!"
            const originalText = this.innerText;
            this.innerText = "Added!";
            this.style.backgroundColor = "#fff";
            this.style.color = "#2a1d11";

            setTimeout(() => {
                this.innerText = originalText;
                this.style.backgroundColor = "";
                this.style.color = "";
            }, 1000);
        });
    });

    // --- Update UI Function ---
    function updateCartUI() {
        if (!cartCountEl || !cartItemsContainer || !cartSubtotalEl) return;

        // 1. Update Badge Navbar
        const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
        cartCountEl.innerText = totalQty;

        // Animasi Pop Badge
        cartCountEl.classList.add('cart-pop');
        setTimeout(() => cartCountEl.classList.remove('cart-pop'), 200);

        // 2. Render List Item di Sidebar
        cartItemsContainer.innerHTML = "";
        let subtotal = 0;

        if (cart.length === 0) {
            cartItemsContainer.innerHTML = `
                <div class="text-center mt-12 pt-8 opacity-50">
                    <i class="bi bi-cup-hot text-6xl text-gray-300 mb-4 block"></i>
                    <p class="text-gray-500 font-medium">Your shopping cart is empty.</p>
                </div>`;
        } else {
            cart.forEach((item, index) => {
                subtotal += item.price * item.qty;

                // Template Item Cart dengan Dropdown Variant and Tailwind Classes
                const itemHTML = `
                <div class="flex items-center gap-4 bg-white p-4 rounded-2xl border border-gray-100 shadow-sm relative">
                    <img src="${item.image}" alt="${item.title}" class="w-16 h-16 rounded-xl object-cover border border-gray-100 flex-shrink-0">
                    
                    <div class="flex-1 min-w-0">
                        <div class="font-bold text-gray-900 text-sm truncate mb-1">${item.title}</div>
                        
                        <select class="block w-full text-xs font-medium text-gray-600 bg-gray-50 border border-gray-200 rounded-lg focus:ring-amber-500 focus:border-amber-500 py-1.5 px-2 mb-2" onchange="updateVariant(${index}, this.value)">
                            ${Object.keys(item.prices || { 'Whole Bean': true, 'Ground': true }).map(v =>
                    '<option value="' + v + '" ' + (item.variant === v ? 'selected' : '') + '>' + v + '</option>'
                ).join('')}
                        </select>
                        
                        <div class="flex items-center gap-2">
                            <button class="w-6 h-6 rounded-md bg-gray-100 text-gray-600 hover:bg-amber-100 hover:text-amber-600 flex items-center justify-center transition-colors" onclick="updateQty(${index}, -1)">
                                <i class="bi bi-dash"></i>
                            </button>
                            <span class="text-sm font-bold text-gray-900 w-4 text-center">${item.qty}</span>
                            <button class="w-6 h-6 rounded-md bg-gray-100 text-gray-600 hover:bg-amber-100 hover:text-amber-600 flex items-center justify-center transition-colors" onclick="updateQty(${index}, 1)">
                                <i class="bi bi-plus"></i>
                            </button>
                        </div>
                    </div>

                    <div class="flex flex-col items-end gap-3 ml-2">
                        <button class="text-gray-300 hover:text-red-500 transition-colors p-1" onclick="removeItem(${index})">
                            <i class="bi bi-trash text-lg"></i>
                        </button>
                        <span class="font-black text-amber-600 text-sm whitespace-nowrap">${formatRupiah(item.price * item.qty)}</span>
                    </div>
                </div>
                `;
                cartItemsContainer.innerHTML += itemHTML;
            });
        }

        // 3. Update Subtotal (Format Rupiah)
        cartSubtotalEl.innerText = formatRupiah(subtotal);

        // 4. Save to Storage (sessionStorage untuk guest, localStorage untuk user)
        if (isGuest) {
            sessionStorage.setItem(guestCartKey, JSON.stringify(cart));
        } else {
            localStorage.setItem(userCartKey, JSON.stringify(cart));
        }
    }

    // ==========================================
    // 6. GLOBAL HELPERS (Agar bisa dipanggil via onchange/onclick di HTML)
    // ==========================================

    // Fungsi Ganti Varian di dalam Cart
    window.updateVariant = function (index, newVariant) {
        const currentItem = cart[index];

        // Cek apakah varian baru tersebut sudah ada di list cart?
        // (Misal: Ubah "Kopi A (Ground)" jadi "Kopi A (Whole Bean)", tapi "Kopi A (Whole Bean)" sudah ada)
        const duplicateIndex = cart.findIndex((item, i) =>
            i !== index && item.title === currentItem.title && item.variant === newVariant
        );

        if (duplicateIndex !== -1) {
            // Jika sudah ada, gabungkan qty-nya ke item yg sudah ada
            cart[duplicateIndex].qty += currentItem.qty;
            // Hapus item yang sekarang (karena sudah digabung)
            cart.splice(index, 1);
        } else {
            // Jika belum ada, cukup ganti variannya dan upate harganya
            currentItem.variant = newVariant;
            currentItem.productCode = getProductCode(currentItem.title, newVariant);
            if (currentItem.prices && currentItem.prices[newVariant]) {
                currentItem.price = parseInt(currentItem.prices[newVariant]);
            }
        }
        updateCartUI();
    };

    window.updateQty = function (index, change) {
        if (cart[index].qty + change > 0) {
            cart[index].qty += change;
        } else {
            // Hapus jika qty jadi 0
            cart.splice(index, 1);
        }
        updateCartUI();
    };

    window.removeItem = function (index) {
        cart.splice(index, 1);
        updateCartUI();
    };

    // ==========================================
    // 7. CHECKOUT VIA EMAIL (ROLE-BASED)
    // ==========================================
    const checkoutBtn = document.getElementById('btn-checkout');

    if (checkoutBtn) {
        checkoutBtn.addEventListener('click', function (e) {
            const type = this.dataset.checkoutType;
            const adminEmail = this.dataset.adminEmail || 'lnoviana4114@gmail.com';
            const customerName = this.dataset.customerName || 'Customer';
            const customerId = this.dataset.customerId || '-';
            const bizName = this.dataset.businessName || '';
            const negoNotifyUrl = this.dataset.negoNotifyUrl || '';
            const negoCsrf = this.dataset.negoCsrf || '';
            const checkoutNotifyUrl = this.dataset.checkoutNotifyUrl || '';
            const checkoutCsrf = this.dataset.checkoutCsrf || '';

            // Jika guest: just return (handled via link)
            if (type === 'guest') return;

            // Jangan lanjut jika keranjang kosong
            if (cart.length === 0) {
                alert('Your shopping cart is empty.');
                return;
            }

            e.preventDefault();

            const subtotal = cart.reduce((sum, item) => sum + item.price * item.qty, 0);

            let subject = '';
            let body = '';

            if (type === 'personal') {
                subject = `[Order Request] ${customerName} (${customerId}) - Archipelago Jaya Nusantara`;

                // Build detailed item list
                let itemRows = cart.map((item, idx) => {
                    // Parse variant: e.g. "Whole Bean - 1kg" => type="Whole Bean", size="1kg"
                    let variantParts = item.variant ? item.variant.split(' - ') : [];
                    let itemType = variantParts.length >= 2 ? variantParts.slice(0, -1).join(' - ') : (item.variant || '-');
                    let itemSize = variantParts.length >= 2 ? variantParts[variantParts.length - 1] : '-';
                    let lineTotal = item.price * item.qty;
                    let code = item.productCode || getProductCode(item.title, item.variant);

                    return [
                        `  #${idx + 1}  ${item.title}`,
                        `     ──────────────────────────────────`,
                        `     • Product Code : ${code}`,
                        `     • Variant/Type : ${itemType}`,
                        `     • Package Size : ${itemSize}`,
                        `     • Quantity     : ${item.qty} pcs`,
                        `     • Unit Price   : ${formatRupiah(item.price)}`,
                        `     • Item Total   : ${formatRupiah(lineTotal)}`
                    ].join('\n');
                }).join('\n\n');

                body =
                    `⚠️ IMPORTANT: PLEASE DO NOT EDIT THIS MESSAGE. SEND DIRECTLY TO ADMIN.\n` +
                    `━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n` +
                    `Dear Admin,\n\n` +
                    `I would like to place an order. Below are my details and order summary:\n\n` +
                    `👤 CUSTOMER PROFILE\n` +
                    `--------------------------------------------------\n` +
                    `  • Name        : ${customerName}\n` +
                    `  • Customer ID : ${customerId}\n\n` +
                    `📦 ITEMS ORDERED\n` +
                    `==================================================\n` +
                    `${itemRows}\n\n` +
                    `💰 ORDER VALUE\n` +
                    `==================================================\n` +
                    `  • Subtotal    : ${formatRupiah(subtotal)}\n` +
                    `  * Price shown is before tax & shipping costs.\n\n` +
                    `━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n` +
                    `Please confirm stock availability and send the invoice & payment details.\n\n` +
                    `Thank you! ☕\n\n` +
                    `Best regards,\n${customerName}`;

                // Notify backend that personal customer clicked checkout via email
                if (checkoutNotifyUrl) {
                    fetch(checkoutNotifyUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': checkoutCsrf
                        },
                        body: JSON.stringify({
                            customer_name: customerName,
                            items: cart.map(item => `${item.title} (${item.variant}) x${item.qty}`).join(', '),
                            subtotal: subtotal
                        })
                    }).catch(err => console.warn('Checkout notification failed:', err));
                }

            } else if (type === 'business') {
                subject = `[Business Quotation Request] ${customerName}${bizName ? ' - ' + bizName : ''} - Archipelago Jaya Nusantara`;

                // Build detailed item rows (same format as personal)
                let itemRows = cart.map((item, idx) => {
                    let variantParts = item.variant ? item.variant.split(' - ') : [];
                    let itemType = variantParts.length >= 2 ? variantParts.slice(0, -1).join(' - ') : (item.variant || '-');
                    let itemSize = variantParts.length >= 2 ? variantParts[variantParts.length - 1] : '-';
                    let lineTotal = item.price * item.qty;
                    let code = item.productCode || getProductCode(item.title, item.variant);

                    return [
                        `  #${idx + 1}  ${item.title}`,
                        `     ──────────────────────────────────`,
                        `     • Product Code : ${code}`,
                        `     • Variant/Type : ${itemType}`,
                        `     • Package Size : ${itemSize}`,
                        `     • Quantity     : ${item.qty} pcs`,
                        `     • Unit Price   : ${formatRupiah(item.price)}`,
                        `     • Item Total   : ${formatRupiah(lineTotal)}`
                    ].join('\n');
                }).join('\n\n');

                body =
                    `💼 BUSINESS QUOTATION REQUEST\n` +
                    `━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n` +
                    `Dear Admin,\n\n` +
                    `My name is ${customerName}` + (bizName ? ` from ${bizName}` : '') + `.\n` +
                    `We are interested in purchasing the following products in bulk and would like to negotiate pricing:\n\n` +
                    `👤 SENDER PROFILE\n` +
                    `--------------------------------------------------\n` +
                    `  • Contact Name : ${customerName}\n` +
                    `  • Company Name : ${bizName || '-'}\n\n` +
                    `📦 BULK INQUIRY LIST\n` +
                    `==================================================\n` +
                    `${itemRows}\n\n` +
                    `💰 ESTIMATED SUB-VALUE\n` +
                    `==================================================\n` +
                    `  • Subtotal    : ${formatRupiah(subtotal)}\n` +
                    `  * Price shown is before tax & shipping costs.\n\n` +
                    `━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n` +
                    `Could you please provide your best quotation and further partnership details?\n\n` +
                    `Thank you. 🤝\n\n` +
                    `Best regards,\n${customerName}${bizName ? '\n' + bizName : ''}`;

                // Notify backend that business customer clicked nego via email
                if (negoNotifyUrl) {
                    fetch(negoNotifyUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': negoCsrf
                        },
                        body: JSON.stringify({
                            customer_name: customerName,
                            business_name: bizName,
                            items: cart.map(item => `${item.title} (${item.variant}) x${item.qty}`).join(', '),
                            subtotal: subtotal
                        })
                    }).catch(err => console.warn('Nego notification failed:', err));
                }
            }

            // Open Gmail compose directly in browser (no mailto: app dependency)
            const gmailUrl = `https://mail.google.com/mail/?view=cm&to=${encodeURIComponent(adminEmail)}&su=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
            window.open(gmailUrl, '_blank');
        });
    }

});