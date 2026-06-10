<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Login - Archipelago Jaya Nusantara</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-gray-800 font-sans antialiased overflow-hidden">

    <div class="min-h-screen flex flex-col md:flex-row">
        
        <!-- SIDEBAR KIRI -->
        <div class="relative w-full md:w-5/12 bg-gradient-to-br from-[#3e2b26] to-[#1a1210] text-white flex flex-col justify-center items-center px-8 py-12 md:py-0 overflow-hidden shadow-2xl z-10">
            <!-- Decorative Elements -->
            <div class="absolute top-0 left-0 w-64 h-64 bg-amber-500/10 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2 pointer-events-none"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-orange-500/10 rounded-full blur-3xl translate-x-1/3 translate-y-1/3 pointer-events-none"></div>

            <div class="relative z-10 w-full max-w-sm text-center">
                <a href="{{ route('shop') }}" class="inline-block group">
                    <img src="{{ asset('img/logo-white.png') }}" alt="Archipelago Logo" class="h-24 sm:h-32 md:h-40 w-auto mx-auto mb-6 sm:mb-8 filter drop-shadow-xl group-hover:scale-105 transition-transform duration-500">
                </a>
                
                <div class="hidden sm:block">
                    <h3 class="font-extrabold text-2xl sm:text-3xl tracking-wide mb-2">ARCHIPELAGO</h3>
                    <p class="text-orange-400 font-medium tracking-[0.2em] uppercase text-[10px] sm:text-xs">Jaya Nusantara</p>
                    <div class="w-12 h-1 bg-gradient-to-r from-amber-500 to-orange-500 mx-auto my-6 rounded-full"></div>
                    <p class="text-sm text-gray-400 font-medium leading-relaxed px-4">
                        Premium Grade 1 Arabica Coffee, directly from North Sumatra highlands.
                    </p>
                </div>
            </div>
        </div>

        <!-- FORM KANAN -->
        <div class="w-full md:w-7/12 flex items-center justify-center p-6 sm:p-12 lg:p-24 bg-white relative overflow-y-auto custom-scrollbar h-screen">
            <div class="w-full max-w-md mx-auto">
                
                <div class="mb-10 text-center md:text-left">
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mb-3">Welcome Back</h2>
                    <p class="text-gray-500 font-medium">Please enter your email and password to access your account.</p>
                </div>

                <!-- Alerts -->
                @if(session('error'))
                    <div class="bg-red-50 border border-red-100 text-red-600 px-4 py-3 rounded-xl mb-6 flex items-start gap-3 shadow-sm" role="alert">
                        <i class="bi bi-exclamation-circle-fill mt-0.5 text-lg"></i>
                        <div class="font-medium text-sm">{{ session('error') }}</div>
                    </div>
                @endif

                @if(session('success'))
                    <div class="bg-emerald-50 border border-emerald-100 text-emerald-600 px-4 py-3 rounded-xl mb-6 flex items-start gap-3 shadow-sm" role="alert">
                        <i class="bi bi-check-circle-fill mt-0.5 text-lg"></i>
                        <div class="font-medium text-sm">{{ session('success') }}</div>
                    </div>
                @endif

                <form action="{{ route('customer.login.post') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Email Address</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="bi bi-envelope text-gray-400 group-focus-within:text-amber-500 transition-colors"></i>
                            </div>
                            <input type="email" name="email" class="block w-full pl-12 pr-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 focus:bg-white transition-all font-medium sm:text-sm" placeholder="email@example.com" value="{{ old('email') }}" autocomplete="off" required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Password</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="bi bi-lock text-gray-400 group-focus-within:text-amber-500 transition-colors"></i>
                            </div>
                            <input type="password" name="password" id="login-password" class="block w-full pl-12 pr-12 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 focus:bg-white transition-all font-medium sm:text-sm" placeholder="••••••••" autocomplete="new-password" required>
                            
                            <button type="button" onclick="togglePassword('login-password', 'login-eye-btn')" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none transition-colors">
                                <i class="bi bi-eye-slash text-lg" id="login-eye-btn"></i>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-2">
                        <div class="flex items-center">
                            <input type="checkbox" id="rememberMe" name="remember" value="1" class="w-4 h-4 text-amber-500 bg-gray-100 border-gray-300 rounded focus:ring-amber-500 focus:ring-2 cursor-pointer transition-all">
                            <label for="rememberMe" class="ml-2 block text-sm text-gray-600 font-medium cursor-pointer select-none">
                                Remember me on this device
                            </label>
                        </div>
                        <a href="{{ route('customer.password.request') }}" class="text-sm font-bold text-amber-600 hover:text-amber-500 hover:underline transition-colors">
                            Forgot Password?
                        </a>
                    </div>

                    <button type="submit" class="w-full py-4 px-4 bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-400 hover:to-orange-500 text-white rounded-xl font-bold tracking-wide shadow-xl shadow-orange-500/20 hover:shadow-orange-500/40 hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center gap-2 mt-4">
                        <i class="bi bi-box-arrow-in-right text-lg"></i> Login to Account
                    </button>

                    <div class="text-center mt-8">
                        <p class="text-sm text-gray-500 font-medium">
                            Don't have an account? <a href="{{ route('customer.register') }}" class="font-bold text-amber-600 hover:text-amber-500 hover:underline transition-colors">Register here</a>
                        </p>
                    </div>

                    <div class="text-center mt-4">
                        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm text-gray-400 font-medium hover:text-gray-600 transition-colors">
                            <i class="bi bi-arrow-left"></i> Back to Home
                        </a>
                    </div>
                </form>

            </div>
        </div>

    </div>

<script>
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        }
    }
</script>

</body>
</html>
