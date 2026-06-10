<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Archipelago Jaya Nusantara</title>
    <link rel="icon" type="image/png" href="{{ asset('img/Beans.png') }}">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        /* Custom scrollbar for webkit */
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background-color: #4b5563; border-radius: 20px; }
        
        /* Tailwind animations extension */
        .cart-pop { animation: cartPop 0.3s ease-out; }
        @keyframes cartPop {
            0% { transform: scale(1) translate(4px, -4px); }
            50% { transform: scale(1.3) translate(3px, -3px); }
            100% { transform: scale(1) translate(4px, -4px); }
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased overflow-x-hidden pt-20">

    <!-- Navbar -->
    <nav class="fixed top-0 inset-x-0 z-40 transition-all duration-300 bg-white/90 backdrop-blur-md shadow-sm border-b border-gray-100" id="navbar">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="/" class="flex items-center gap-3 group">
                        <img src="{{ asset('img/logo-white.png') }}" alt="Logo" class="h-10 sm:h-12 w-auto brightness-0 transition-transform group-hover:scale-105">
                        <div class="flex flex-col">
                            <span class="font-extrabold text-base sm:text-lg leading-tight tracking-wider text-gray-900 group-hover:text-amber-600 transition-colors">ARCHIPELAGO</span>
                            <span class="text-[10px] sm:text-xs tracking-[0.2em] text-amber-600 font-medium">JAYA NUSANTARA</span>
                        </div>
                    </a>
                </div>

                <!-- Desktop Menu (Center) -->
                <div class="hidden lg:flex items-center justify-center space-x-1 lg:absolute lg:left-1/2 lg:-translate-x-1/2 bg-gray-100/50 rounded-full p-1 backdrop-blur-lg border border-gray-100">
                    <a href="/" class="px-5 py-2.5 rounded-full text-sm font-semibold transition-all duration-300 {{ Request::is('/') ? 'bg-white text-amber-600 shadow-sm' : 'text-gray-600 hover:text-amber-600 hover:bg-white/60' }}">Home</a>
                    <a href="/about" class="px-5 py-2.5 rounded-full text-sm font-semibold transition-all duration-300 {{ Request::is('about') ? 'bg-white text-amber-600 shadow-sm' : 'text-gray-600 hover:text-amber-600 hover:bg-white/60' }}">About Us</a>
                    <a href="/shop" class="px-5 py-2.5 rounded-full text-sm font-semibold transition-all duration-300 {{ Request::is('shop') ? 'bg-white text-amber-600 shadow-sm' : 'text-gray-600 hover:text-amber-600 hover:bg-white/60' }}">Shop All</a>
                </div>

                <!-- Right Menu: Auth/Cart -->
                <div class="flex items-center gap-3 sm:gap-5">
                    @if(session('customer_user_id'))
                        <div class="relative group">
                            <button class="flex items-center gap-2 text-sm font-semibold text-gray-700 hover:text-amber-600 transition-colors focus:outline-none py-2">
                                <i class="bi bi-person-circle text-xl sm:text-2xl text-gray-400 group-hover:text-amber-500 transition-colors"></i>
                                <span class="max-w-[120px] truncate hidden md:block">{{ session('customer_name') }}</span>
                                <i class="bi bi-chevron-down text-[10px] text-gray-400 hidden md:block group-hover:rotate-180 transition-transform duration-300"></i>
                            </button>
                            
                            <!-- Dropdown -->
                            <div class="absolute right-0 mt-2 w-56 bg-white border border-gray-100 rounded-2xl shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform origin-top-right translate-y-2 group-hover:translate-y-0 z-50 overflow-hidden">
                                <div class="px-4 py-3 bg-gray-50/50 border-b border-gray-50">
                                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1.5">Account Type</p>
                                    <p class="text-sm font-bold text-gray-800 flex items-center gap-2">
                                        @if(session('customer_role') === 'business')
                                            <i class="bi bi-building text-amber-500 bg-amber-50 p-1.5 rounded-lg"></i> Business
                                        @else
                                            <i class="bi bi-person-fill text-orange-500 bg-orange-50 p-1.5 rounded-lg"></i> Personal
                                        @endif
                                    </p>
                                </div>
                                <div class="p-2 space-y-1">
                                    <a href="{{ route('customer.profile') }}" class="w-full text-left px-3 py-2.5 text-sm font-bold text-gray-700 hover:text-amber-600 hover:bg-amber-50 rounded-xl transition-colors flex items-center gap-2">
                                        <i class="bi bi-gear"></i> Profile Settings
                                    </a>
                                    <form action="{{ route('customer.logout') }}" method="POST" class="m-0">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-3 py-2.5 text-sm text-red-600 font-bold hover:bg-red-50 rounded-xl transition-colors flex items-center gap-2">
                                            <i class="bi bi-box-arrow-right text-lg"></i> Logout
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('customer.login') }}" class="hidden sm:flex items-center gap-2 px-5 py-2.5 bg-gradient-to-tr from-amber-500 to-orange-500 text-white rounded-xl text-sm font-bold shadow-lg shadow-orange-500/30 hover:shadow-orange-500/50 hover:-translate-y-0.5 transition-all duration-300">
                            <i class="bi bi-person text-lg"></i> Login
                        </a>
                    @endif

                    <div class="h-6 w-px bg-gray-200 hidden sm:block"></div>

                    <button id="cart-btn" class="relative p-2 text-gray-600 hover:text-amber-600 transition-colors focus:outline-none group">
                        <i class="bi bi-cup-hot text-xl sm:text-2xl group-hover:scale-110 transition-transform duration-300"></i>
                        <span id="cart-count" class="absolute top-0 right-0 bg-red-500 text-white text-[10px] font-bold w-4 h-4 sm:w-5 sm:h-5 flex items-center justify-center rounded-full transform translate-x-1 sm:translate-x-2 -translate-y-1 shadow-sm transition-all duration-300 border-2 border-white">0</span>
                    </button>

                    <!-- Mobile menu button -->
                    <button id="mobile-menu-btn" class="lg:hidden p-2 text-gray-600 hover:text-amber-600 focus:outline-none">
                        <i id="mobile-menu-icon" class="bi bi-list text-2xl sm:text-3xl transition-transform duration-300"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="lg:hidden absolute w-full bg-white border-b border-gray-100 shadow-xl overflow-hidden transition-all duration-300 origin-top max-h-0 opacity-0">
            <div class="px-4 pt-2 pb-6 space-y-1 bg-white">
                <a href="/" class="block px-4 py-3 rounded-xl text-base font-bold transition-colors {{ Request::is('/') ? 'text-amber-600 bg-amber-50' : 'text-gray-600 hover:bg-gray-50' }}">Home</a>
                <a href="/about" class="block px-4 py-3 rounded-xl text-base font-bold transition-colors {{ Request::is('about') ? 'text-amber-600 bg-amber-50' : 'text-gray-600 hover:bg-gray-50' }}">About Us</a>
                <a href="/shop" class="block px-4 py-3 rounded-xl text-base font-bold transition-colors {{ Request::is('shop') ? 'text-amber-600 bg-amber-50' : 'text-gray-600 hover:bg-gray-50' }}">Shop All</a>
                @if(!session('customer_user_id'))
                    <a href="{{ route('customer.login') }}" class="block w-full px-4 py-3 mt-4 text-center rounded-xl text-base font-bold bg-gradient-to-r from-amber-500 to-orange-500 text-white shadow-md">Login to your account</a>
                @endif
            </div>
        </div>
    </nav>

    <!-- Content -->
    <main class="min-h-screen">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-[#291c11] text-white pt-20 pb-10 relative overflow-hidden">
        <div class="absolute inset-0 opacity-[0.03] pointer-events-none" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-12 lg:gap-16">
                <!-- Branding -->
                <div class="md:col-span-12 lg:col-span-5">
                    <div class="flex items-center gap-4 mb-8">
                        <img src="{{ asset('img/logo-white.png') }}" alt="Logo" class="h-14 w-auto drop-shadow-lg filter brightness-0 invert">
                        <div>
                            <h5 class="font-extrabold text-xl sm:text-2xl leading-tight tracking-wide text-white">ARCHIPELAGO</h5>
                            <span class="text-orange-500 tracking-[0.25em] text-[11px] font-bold uppercase block mt-1">Jaya Nusantara</span>
                        </div>
                    </div>
                    <p class="text-white text-sm leading-relaxed mb-8 pr-4 md:pr-12 font-medium">
                        Your trusted partner for sourcing Indonesia's finest commodities. Delivering premium Grade 1 Sumatra Mandheling coffee to the global market with unparalleled quality.
                    </p>
                    <div class="flex gap-3">
                        <a href="#" class="w-11 h-11 rounded-full bg-white/5 border border-white/10 flex items-center justify-center text-white hover:bg-orange-500 hover:text-white hover:border-orange-500 hover:-translate-y-1 hover:shadow-lg hover:shadow-orange-500/20 transition-all duration-300"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="w-11 h-11 rounded-full bg-white/5 border border-white/10 flex items-center justify-center text-white hover:bg-orange-500 hover:text-white hover:border-orange-500 hover:-translate-y-1 hover:shadow-lg hover:shadow-orange-500/20 transition-all duration-300"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="w-11 h-11 rounded-full bg-white/5 border border-white/10 flex items-center justify-center text-white hover:bg-orange-500 hover:text-white hover:border-orange-500 hover:-translate-y-1 hover:shadow-lg hover:shadow-orange-500/20 transition-all duration-300"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="md:col-span-5 lg:col-span-3">
                    <h5 class="text-white font-bold text-lg mb-6 tracking-wide">Quick Links</h5>
                    <div class="w-10 h-1 bg-gradient-to-r from-amber-500 to-orange-500 mb-8 rounded-full"></div>
                    <ul class="space-y-4">
                        <li><a href="/" class="text-white font-medium hover:text-orange-400 hover:translate-x-1 inline-block transition-all duration-300"><i class="bi bi-chevron-right text-[10px] me-2 text-orange-500/50"></i>Home</a></li>
                        <li><a href="/about" class="text-white font-medium hover:text-orange-400 hover:translate-x-1 inline-block transition-all duration-300"><i class="bi bi-chevron-right text-[10px] me-2 text-orange-500/50"></i>About Us</a></li>
                        <li><a href="/shop" class="text-white font-medium hover:text-orange-400 hover:translate-x-1 inline-block transition-all duration-300"><i class="bi bi-chevron-right text-[10px] me-2 text-orange-500/50"></i>Our Product</a></li>
                        <li><a href="/contact" class="text-white font-medium hover:text-orange-400 hover:translate-x-1 inline-block transition-all duration-300"><i class="bi bi-chevron-right text-[10px] me-2 text-orange-500/50"></i>Contact Us</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div class="md:col-span-7 lg:col-span-4">
                    <h5 class="text-white font-bold text-lg mb-6 tracking-wide">Contact Details</h5>
                    <div class="w-10 h-1 bg-gradient-to-r from-amber-500 to-orange-500 mb-8 rounded-full"></div>
                    <ul class="space-y-5">
                        <li class="flex items-center gap-4 group">
                            <div class="w-10 h-10 rounded-xl bg-orange-500/10 flex items-center justify-center flex-shrink-0 group-hover:bg-orange-500 transition-colors duration-300">
                                <i class="bi bi-geo-alt text-orange-500 group-hover:text-white text-lg transition-colors duration-300"></i>
                            </div>
                            <span class="text-white text-sm leading-relaxed font-medium">Jl. Mampang Prapatan Raya No.73A Lt. 3<br>Jakarta Selatan, DKI Jakarta</span>
                        </li>
                        <li class="flex items-center gap-4 group">
                            <div class="w-10 h-10 rounded-xl bg-orange-500/10 flex items-center justify-center flex-shrink-0 group-hover:bg-orange-500 transition-colors duration-300">
                                <i class="bi bi-telephone text-orange-500 group-hover:text-white text-lg transition-colors duration-300"></i>
                            </div>
                            <span class="text-white text-sm font-medium">+62 8570 0800 872</span>
                        </li>
                        <li class="flex items-center gap-4 group">
                            <div class="w-10 h-10 rounded-xl bg-orange-500/10 flex items-center justify-center flex-shrink-0 group-hover:bg-orange-500 transition-colors duration-300">
                                <i class="bi bi-envelope text-orange-500 group-hover:text-white text-lg transition-colors duration-300"></i>
                            </div>
                            <span class="text-white text-sm font-medium break-all">archipelagojayanusantara@gmail.com</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="mt-16 pt-8 border-t border-white/10 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-white/60 text-sm font-medium">
                    &copy; 2026 PT Archipelago Jaya Nusantara. All rights reserved.
                </p>
                <div class="flex gap-4 text-sm text-white/60">
                    <a href="#" class="hover:text-white transition-colors">Privacy Policy</a>
                    <a href="#" class="hover:text-white transition-colors">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Cart Overlay -->
    <div id="cart-overlay" class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm z-[60] opacity-0 invisible transition-all duration-300 cursor-pointer"></div>

    <!-- Cart Sidebar -->
    <div id="cart-sidebar" class="fixed inset-y-0 right-0 z-[70] w-full max-w-md bg-white shadow-[-10px_0_30px_rgba(0,0,0,0.1)] transform translate-x-full transition-transform duration-500 ease-in-out flex flex-col">
        <!-- Cart Header -->
        <div class="px-6 py-5 bg-white border-b border-gray-100 flex justify-between items-center z-10">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-amber-50 flex items-center justify-center">
                    <i class="bi bi-cup-hot text-amber-600 text-xl"></i>
                </div>
                <div>
                    <h5 class="font-extrabold text-gray-900 tracking-wide text-lg m-0">Order Summary</h5>
                    <p class="text-xs text-gray-500 font-medium">Review your items</p>
                </div>
            </div>
            <button id="close-cart" class="w-10 h-10 rounded-full bg-gray-50 hover:bg-red-50 text-gray-500 hover:text-red-500 transition-all focus:outline-none flex items-center justify-center">
                <i class="bi bi-x-lg text-lg"></i>
            </button>
        </div>

        <!-- Cart Items -->
        <div id="cart-items-container" class="flex-1 overflow-y-auto p-6 space-y-4 custom-scrollbar bg-gray-50/50">
            <!-- Injected by script.js -->
            <!-- Placeholder for empty state: -->
            <!--
            <div class="text-center mt-12 pt-8 opacity-60">
                <i class="bi bi-cup-hot text-6xl text-gray-300 mb-4 d-block"></i>
                <h6 class="text-lg font-bold text-gray-700 m-0">Your cart is empty</h6>
                <p class="text-sm text-gray-500 mt-2">Looks like you haven't added any products yet.</p>
            </div>
            -->
        </div>

        <!-- Cart Footer -->
        <div class="p-6 bg-white border-t border-gray-100 shadow-[0_-10px_20px_rgba(0,0,0,0.02)] z-10">
            <div class="flex justify-between items-center mb-6 bg-gray-50 p-4 rounded-2xl border border-gray-100">
                <span class="text-gray-500 uppercase tracking-widest text-xs font-bold">Subtotal</span>
                <span id="cart-subtotal" class="text-2xl font-black text-transparent bg-clip-text bg-gradient-to-r from-amber-600 to-orange-600">Rp 0</span>
            </div>

            @if(session('customer_user_id'))
                @if(session('customer_role') === 'business')
                    <button id="btn-checkout"
                        class="w-full py-4 px-4 bg-gradient-to-r from-gray-900 to-gray-800 hover:from-black hover:to-gray-900 text-white rounded-2xl font-bold tracking-wide shadow-xl shadow-gray-900/20 hover:shadow-gray-900/40 transition-all hover:-translate-y-0.5 flex items-center justify-center gap-3 group"
                        data-checkout-type="business"
                        data-customer-name="{{ session('customer_name') }}"
                        data-business-name="{{ session('customer_business') }}"
                        data-admin-email="lnoviana4114@gmail.com"
                        data-nego-notify-url="{{ route('customer.nego.notify') }}"
                        data-nego-csrf="{{ csrf_token() }}">
                        <i class="bi bi-envelope-paper text-xl text-blue-300 group-hover:scale-110 transition-transform"></i>
                        <span>Nego via Email</span>
                    </button>
                    <p class="text-center text-amber-600 mt-4 text-xs font-semibold bg-amber-50 py-2 rounded-lg border border-amber-100/50">
                        <i class="bi bi-briefcase-fill me-1"></i> Business pricing applies (Negotiable)
                    </p>
                @else
                    <button id="btn-checkout"
                        class="w-full py-4 px-4 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-400 hover:to-orange-400 text-white rounded-2xl font-bold tracking-wide shadow-xl shadow-orange-500/20 hover:shadow-orange-500/40 transition-all hover:-translate-y-0.5 flex items-center justify-center gap-3 group"
                        data-checkout-type="personal"
                        data-customer-name="{{ session('customer_name') }}"
                        data-customer-id="{{ session('customer_user_id') }}"
                        data-admin-email="lnoviana4114@gmail.com"
                        data-checkout-notify-url="{{ route('customer.checkout.notify') }}"
                        data-checkout-csrf="{{ csrf_token() }}">
                        <i class="bi bi-envelope text-xl group-hover:scale-110 transition-transform"></i>
                        <span>Checkout</span>
                    </button>
                    <p class="text-center text-gray-500 mt-4 text-xs font-medium">
                        <i class="bi bi-tag-fill me-1 text-gray-400"></i> Fixed &amp; official pricing
                    </p>
                @endif
            @else
                <a href="{{ route('customer.login') }}"
                   class="w-full py-4 px-4 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded-2xl font-bold tracking-wide flex items-center justify-center gap-3 text-center transition-all border border-gray-200">
                    <i class="bi bi-person-lock text-xl text-gray-400"></i> 
                    <span>Login to Checkout</span>
                </a>
            @endif

            <p class="text-center text-gray-400 mt-3 text-[10px] font-medium uppercase tracking-wider">
                * Price before tax and shipping cost
            </p>
        </div>
    </div>

    <script>
        window.currentUserId = "{{ session('customer_user_id', '') }}";
        window.justRegistered = @json(session('just_registered', false));
        window.justLoggedIn = @json(session('just_logged_in', false));
        
        // Mobile Menu Toggle Logic
        document.addEventListener('DOMContentLoaded', () => {
            const btn = document.getElementById('mobile-menu-btn');
            const menu = document.getElementById('mobile-menu');
            const icon = document.getElementById('mobile-menu-icon');
            
            btn.addEventListener('click', () => {
                if (menu.classList.contains('max-h-0')) {
                    // Open
                    menu.classList.remove('max-h-0', 'opacity-0');
                    menu.classList.add('max-h-96', 'opacity-100');
                    icon.classList.remove('bi-list');
                    icon.classList.add('bi-x-lg');
                } else {
                    // Close
                    menu.classList.add('max-h-0', 'opacity-0');
                    menu.classList.remove('max-h-96', 'opacity-100');
                    icon.classList.remove('bi-x-lg');
                    icon.classList.add('bi-list');
                }
            });

            // Cart Toggle Logic (Override script.js classes with Tailwind classes)
            const cartBtn = document.getElementById('cart-btn');
            const cartSidebar = document.getElementById('cart-sidebar');
            const cartOverlay = document.getElementById('cart-overlay');
            const closeCart = document.getElementById('close-cart');

            function toggleTailwindCart() {
                if(cartSidebar.classList.contains('translate-x-full')) {
                    // Open Cart
                    cartSidebar.classList.remove('translate-x-full');
                    cartOverlay.classList.remove('opacity-0', 'invisible');
                    cartOverlay.classList.add('opacity-100', 'visible');
                    document.body.style.overflow = 'hidden'; // Prevent scrolling
                } else {
                    // Close Cart
                    cartSidebar.classList.add('translate-x-full');
                    cartOverlay.classList.add('opacity-0', 'invisible');
                    cartOverlay.classList.remove('opacity-100', 'visible');
                    document.body.style.overflow = '';
                }
            }

            // Remove existing event listeners from script.js if possible, 
            // but actually we can just add these since they manipulate Tailwind classes
            if(cartBtn) cartBtn.addEventListener('click', (e) => { e.preventDefault(); toggleTailwindCart(); });
            if(closeCart) closeCart.addEventListener('click', () => { toggleTailwindCart(); });
            if(cartOverlay) cartOverlay.addEventListener('click', () => { toggleTailwindCart(); });
            
            // Navbar blur effect on scroll
            const navbar = document.getElementById('navbar');
            window.addEventListener('scroll', () => {
                if (window.scrollY > 20) {
                    navbar.classList.add('shadow-md', 'backdrop-blur-xl', 'bg-white/95');
                    navbar.classList.remove('shadow-sm', 'bg-white/90');
                } else {
                    navbar.classList.remove('shadow-md', 'backdrop-blur-xl', 'bg-white/95');
                    navbar.classList.add('shadow-sm', 'bg-white/90');
                }
            });
        });
    </script>
    <script src="{{ asset('js/script.js') }}?v={{ time() }}"></script>
</body>
</html>