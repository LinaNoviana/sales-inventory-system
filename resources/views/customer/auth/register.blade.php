<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Register - Archipelago Jaya Nusantara</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-gray-800 font-sans antialiased overflow-hidden">

    <div class="min-h-screen flex flex-col md:flex-row">
        
        <!-- SIDEBAR KIRI -->
        <div class="relative w-full md:w-5/12 bg-gradient-to-br from-[#3e2b26] to-[#1a1210] text-white flex flex-col justify-center items-center px-8 py-12 md:py-0 overflow-hidden shadow-2xl z-10 hidden md:flex">
            <!-- Decorative Elements -->
            <div class="absolute top-0 left-0 w-64 h-64 bg-amber-500/10 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2 pointer-events-none"></div>
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-orange-500/10 rounded-full blur-3xl translate-x-1/3 translate-y-1/3 pointer-events-none"></div>

            <div class="relative z-10 w-full max-w-sm text-center">
                <a href="{{ route('home') }}" class="inline-block group">
                    <img src="{{ asset('img/logo-white.png') }}" alt="Archipelago Logo" class="h-24 sm:h-32 md:h-40 w-auto mx-auto mb-6 sm:mb-8 filter drop-shadow-xl group-hover:scale-105 transition-transform duration-500">
                </a>
                
                <div>
                    <h3 class="font-extrabold text-2xl sm:text-3xl tracking-wide mb-2">ARCHIPELAGO</h3>
                    <p class="text-orange-400 font-medium tracking-[0.2em] uppercase text-[10px] sm:text-xs">Jaya Nusantara</p>
                    <div class="w-12 h-1 bg-gradient-to-r from-amber-500 to-orange-500 mx-auto my-6 rounded-full"></div>
                    <p class="text-sm text-gray-400 font-medium leading-relaxed px-4">
                        Join our global network of coffee professionals. Source premium beans directly from the origin.
                    </p>
                </div>
            </div>
        </div>

        <!-- FORM KANAN -->
        <div class="w-full md:w-7/12 flex items-start justify-center p-6 sm:p-10 lg:p-16 bg-white relative overflow-y-auto custom-scrollbar h-screen">
            <!-- Mobile Logo -->
            <div class="w-full max-w-xl mx-auto pb-12">
                <div class="md:hidden flex justify-center mb-8">
                    <img src="{{ asset('img/logo.png') }}" alt="Archipelago Logo" class="h-16 w-auto mix-blend-multiply">
                </div>
                
                <div class="mb-8 text-center md:text-left">
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mb-3">Create Account</h2>
                    <p class="text-gray-500 font-medium">Choose your account type and fill out the details below.</p>
                </div>

                @if ($errors->any())
                    <div class="bg-red-50 border border-red-100 text-red-600 px-4 py-3 rounded-xl mb-6 flex items-start gap-3 shadow-sm">
                        <i class="bi bi-exclamation-circle-fill mt-0.5 text-lg"></i>
                        <div class="font-medium text-sm">{{ $errors->first() }}</div>
                    </div>
                @endif

                <!-- TYPE TOGGLE -->
                <div class="flex bg-gray-100 p-1.5 rounded-[1rem] mb-8" id="typeToggle">
                    <button type="button" id="btn-personal" onclick="switchType('personal')" class="flex-1 rounded-[12px] py-3 text-sm font-bold transition-all duration-300 flex items-center justify-center gap-2 active-toggle">
                        <i class="bi bi-person-fill"></i> Personal
                    </button>
                    <button type="button" id="btn-business" onclick="switchType('business')" class="flex-1 rounded-[12px] py-3 text-sm font-bold text-gray-500 transition-all duration-300 flex items-center justify-center gap-2">
                        <i class="bi bi-building"></i> Business
                    </button>
                </div>

                <form action="{{ route('customer.register.post') }}" method="POST" enctype="multipart/form-data" id="registerForm" class="space-y-5">
                    @csrf
                    <input type="hidden" name="role" id="role-input" value="{{ old('role', 'personal') }}">

                    <!-- PERSONAL INFO -->
                    <div>
                        <label class="block text-xs font-extrabold text-gray-500 uppercase tracking-widest mb-2">Full Name</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="bi bi-person text-gray-400 group-focus-within:text-amber-500 transition-colors"></i>
                            </div>
                            <input type="text" name="name" class="block w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 focus:bg-white transition-all font-medium sm:text-sm" placeholder="Your full name" value="{{ old('name') }}" autocomplete="off" required>
                        </div>
                    </div>

                    <!-- BUSINESS NAME -->
                    <div id="field-business-name" class="hidden">
                        <label class="block text-xs font-extrabold text-gray-500 uppercase tracking-widest mb-2">Company / Store Name</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="bi bi-briefcase text-gray-400 group-focus-within:text-amber-500 transition-colors"></i>
                            </div>
                            <input type="text" name="business_name" class="block w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 focus:bg-white transition-all font-medium sm:text-sm" placeholder="PT. / CV. / Store Name" value="{{ old('business_name') }}" autocomplete="off">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-extrabold text-gray-500 uppercase tracking-widest mb-2">Email</label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="bi bi-envelope text-gray-400 group-focus-within:text-amber-500 transition-colors"></i>
                                </div>
                                <input type="email" name="email" class="block w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 focus:bg-white transition-all font-medium sm:text-sm" placeholder="email@example.com" value="{{ old('email') }}" autocomplete="off" required>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-extrabold text-gray-500 uppercase tracking-widest mb-2">Phone / WhatsApp</label>
                            <div class="flex gap-2">
                                <!-- Custom Phone Code Dropdown -->
                                <div class="relative" id="phone-code-wrapper">
                                    <input type="hidden" name="phone_code" id="phone_code" value="{{ old('phone_code', '+62') }}">
                                    <button type="button" id="phone-code-btn"
                                        class="flex items-center justify-between gap-1 h-full px-3 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-900 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 font-medium sm:text-sm cursor-pointer whitespace-nowrap"
                                        style="min-width:80px">
                                        <span id="phone-code-display">{{ old('phone_code', '+62') }}</span>
                                        <i class="bi bi-chevron-down text-gray-400 text-xs"></i>
                                    </button>
                                    <div id="phone-code-list"
                                        class="absolute left-0 top-full mt-1 bg-white border border-gray-200 rounded-xl shadow-xl z-50 overflow-y-auto hidden"
                                        style="min-width:200px; max-height:220px;">
                                        @php
                                        $phoneCodes = [
                                            '+62'  => '🇮🇩 Indonesia +62',
                                            '+60'  => '🇲🇾 Malaysia +60',
                                            '+65'  => '🇸🇬 Singapore +65',
                                            '+66'  => '🇹🇭 Thailand +66',
                                            '+63'  => '🇵🇭 Philippines +63',
                                            '+84'  => '🇻🇳 Vietnam +84',
                                            '+95'  => '🇲🇲 Myanmar +95',
                                            '+855' => '🇰🇭 Cambodia +855',
                                            '+856' => '🇱🇦 Laos +856',
                                            '+673' => '🇧🇳 Brunei +673',
                                            '+670' => '🇹🇱 Timor-Leste +670',
                                        ];
                                        @endphp
                                        @foreach($phoneCodes as $code => $label)
                                        <div class="phone-code-option px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-amber-50 hover:text-amber-700 cursor-pointer {{ old('phone_code', '+62') == $code ? 'bg-amber-50 text-amber-700' : '' }}"
                                            data-code="{{ $code }}">{{ $label }}</div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="relative group flex-1">
                                    <input type="text" name="phone" class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 focus:bg-white transition-all font-medium sm:text-sm" placeholder="8xxxxxxxxxx" value="{{ old('phone') }}" autocomplete="off" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-gray-500 uppercase tracking-widest mb-2">Full Address</label>
                        <div class="relative group">
                            <div class="absolute top-3.5 left-0 pl-4 flex items-start pointer-events-none">
                                <i class="bi bi-geo-alt text-gray-400 group-focus-within:text-amber-500 transition-colors"></i>
                            </div>
                            <textarea name="address" rows="2" class="block w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 focus:bg-white transition-all font-medium sm:text-sm" placeholder="Street, Province" autocomplete="off" required>{{ old('address') }}</textarea>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-extrabold text-gray-500 uppercase tracking-widest mb-2">Country</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="bi bi-globe-asia-australia text-gray-400"></i>
                                </div>
                                <select name="country" class="block w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-900 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 focus:bg-white transition-all font-medium sm:text-sm cursor-pointer" required>
                                    <option value="" disabled {{ old('country') ? '' : 'selected' }}>Select country...</option>
                                    <option value="Indonesia" {{ old('country') == 'Indonesia' ? 'selected' : '' }}>🇮🇩 Indonesia</option>
                                    <option value="Malaysia" {{ old('country') == 'Malaysia' ? 'selected' : '' }}>🇲🇾 Malaysia</option>
                                    <option value="Singapore" {{ old('country') == 'Singapore' ? 'selected' : '' }}>🇸🇬 Singapore</option>
                                    <option value="Thailand" {{ old('country') == 'Thailand' ? 'selected' : '' }}>🇹🇭 Thailand</option>
                                    <option value="Philippines" {{ old('country') == 'Philippines' ? 'selected' : '' }}>🇵🇭 Philippines</option>
                                    <option value="Vietnam" {{ old('country') == 'Vietnam' ? 'selected' : '' }}>🇻🇳 Vietnam</option>
                                    <option value="Myanmar" {{ old('country') == 'Myanmar' ? 'selected' : '' }}>🇲🇲 Myanmar</option>
                                    <option value="Cambodia" {{ old('country') == 'Cambodia' ? 'selected' : '' }}>🇰🇭 Cambodia</option>
                                    <option value="Laos" {{ old('country') == 'Laos' ? 'selected' : '' }}>🇱🇦 Laos</option>
                                    <option value="Brunei" {{ old('country') == 'Brunei' ? 'selected' : '' }}>🇧🇳 Brunei</option>
                                    <option value="Timor-Leste" {{ old('country') == 'Timor-Leste' ? 'selected' : '' }}>🇹🇱 Timor-Leste</option>
                                </select>
                            </div>
                        </div>

                        <!-- CITY -->
                        <div>
                            <label class="block text-xs font-extrabold text-gray-500 uppercase tracking-widest mb-2">City</label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="bi bi-building text-gray-400 group-focus-within:text-amber-500 transition-colors"></i>
                                </div>
                                <input type="text" name="city" class="block w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 focus:bg-white transition-all font-medium sm:text-sm" placeholder="e.g. Jakarta" value="{{ old('city') }}" autocomplete="off" required>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-extrabold text-gray-500 uppercase tracking-widest mb-2">Password</label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="bi bi-lock text-gray-400 group-focus-within:text-amber-500 transition-colors"></i>
                                </div>
                                <input type="password" name="password" id="reg-password" class="block w-full pl-11 pr-12 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 focus:bg-white transition-all font-medium sm:text-sm" placeholder="Min. 6 characters" autocomplete="new-password" required>
                                
                                <button type="button" onclick="togglePassword('reg-password', 'reg-eye-btn')" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none transition-colors">
                                    <i class="bi bi-eye-slash text-lg" id="reg-eye-btn"></i>
                                </button>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-extrabold text-gray-500 uppercase tracking-widest mb-2">Confirm Password</label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="bi bi-lock-fill text-gray-400 group-focus-within:text-amber-500 transition-colors"></i>
                                </div>
                                <input type="password" name="password_confirmation" id="reg-password-confirm" class="block w-full pl-11 pr-12 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 focus:bg-white transition-all font-medium sm:text-sm" placeholder="Repeat password" autocomplete="new-password" required>
                                
                                <button type="button" onclick="togglePassword('reg-password-confirm', 'reg-eye-confirm-btn')" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none transition-colors">
                                    <i class="bi bi-eye-slash text-lg" id="reg-eye-confirm-btn"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- NPWP UPLOAD (only business) -->
                    <div id="field-npwp" class="hidden">
                        <label class="block text-xs font-extrabold text-gray-500 uppercase tracking-widest mb-2">Upload NPWP (Tax ID) <span class="font-normal normal-case opacity-70">(PDF/JPG/PNG max 2MB)</span></label>
                        <div class="border-2 border-dashed border-gray-300 rounded-2xl p-6 text-center cursor-pointer hover:border-amber-500 hover:bg-amber-50/50 transition-all duration-300 group" onclick="document.getElementById('npwp-file').click()">
                            <i class="bi bi-file-earmark-text-fill text-4xl text-gray-300 group-hover:text-amber-500 mb-2 block transition-colors" id="upload-icon"></i>
                            <div class="font-bold text-gray-600 group-hover:text-amber-600 transition-colors text-sm mb-1" id="upload-label">Click to upload NPWP</div>
                            <small class="text-gray-400 font-medium">or drag & drop file here</small>
                        </div>
                        <input type="file" name="npwp" id="npwp-file" accept=".pdf,.jpg,.jpeg,.png" class="hidden" onchange="handleFileSelect(this)">
                    </div>

                    <!-- BUSINESS INFO BADGE -->
                    <div id="business-info-badge" class="hidden">
                        <div class="bg-amber-50 border border-amber-200 p-4 rounded-xl flex gap-3 text-amber-800">
                            <i class="bi bi-info-circle-fill text-amber-500 text-lg shrink-0"></i>
                            <span class="text-sm font-medium leading-relaxed">
                                A <strong>Business</strong> account allows you to negotiate prices directly with our team via WhatsApp after verification.
                            </span>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-4 px-4 bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-400 hover:to-orange-500 text-white rounded-xl font-bold tracking-wide shadow-xl shadow-orange-500/20 hover:shadow-orange-500/40 hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center gap-2 mt-2">
                        <i class="bi bi-person-plus-fill text-lg"></i> Create Account Now
                    </button>

                    <div class="text-center mt-8">
                        <p class="text-sm text-gray-500 font-medium">
                            Already have an account? <a href="{{ route('customer.login') }}" class="font-bold text-amber-600 hover:text-amber-500 hover:underline transition-colors">Login here</a>
                        </p>
                    </div>

                    <div class="text-center mt-2">
                        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm text-gray-400 font-medium hover:text-gray-600 transition-colors">
                            <i class="bi bi-arrow-left"></i> Back to Home
                        </a>
                    </div>
                </form>

            </div>
        </div>

    </div>

<style>
    /* Custom Toggle Styles */
    .active-toggle {
        background-color: white;
        color: #111827 !important; /* text-gray-900 */
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }
</style>

<script>
    // Init from old input
    const oldRole = '{{ old("role", "personal") }}';
    if (oldRole === 'business') {
        setTimeout(() => switchType('business'), 0);
    }

    // ── Custom Phone Code Dropdown ──────────────────────────────
    const phoneBtn     = document.getElementById('phone-code-btn');
    const phoneList    = document.getElementById('phone-code-list');
    const phoneInput   = document.getElementById('phone_code');
    const phoneDisplay = document.getElementById('phone-code-display');

    phoneBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        phoneList.classList.toggle('hidden');
        phoneBtn.classList.toggle('ring-2');
        phoneBtn.classList.toggle('ring-amber-500');
        phoneBtn.classList.toggle('border-amber-500');
    });

    document.querySelectorAll('.phone-code-option').forEach(opt => {
        opt.addEventListener('click', () => {
            const code = opt.dataset.code;
            phoneInput.value  = code;
            phoneDisplay.textContent = code;
            phoneList.classList.add('hidden');
            phoneBtn.classList.remove('ring-2', 'ring-amber-500', 'border-amber-500');
            // highlight active
            document.querySelectorAll('.phone-code-option').forEach(o => {
                o.classList.remove('bg-amber-50', 'text-amber-700');
            });
            opt.classList.add('bg-amber-50', 'text-amber-700');
        });
    });

    document.addEventListener('click', (e) => {
        if (!document.getElementById('phone-code-wrapper').contains(e.target)) {
            phoneList.classList.add('hidden');
            phoneBtn.classList.remove('ring-2', 'ring-amber-500', 'border-amber-500');
        }
    });
    // ────────────────────────────────────────────────────────────

    function switchType(type) {
        document.getElementById('role-input').value = type;

        const btnPersonal = document.getElementById('btn-personal');
        const btnBusiness = document.getElementById('btn-business');
        const fieldBiz    = document.getElementById('field-business-name');
        const fieldNpwp   = document.getElementById('field-npwp');
        const bizBadge    = document.getElementById('business-info-badge');
        const npwpInput   = document.getElementById('npwp-file');

        if (type === 'personal') {
            btnPersonal.classList.add('active-toggle');
            btnPersonal.classList.remove('text-gray-500');
            
            btnBusiness.classList.remove('active-toggle');
            btnBusiness.classList.add('text-gray-500');
            
            fieldBiz.classList.add('hidden');
            fieldNpwp.classList.add('hidden');
            bizBadge.classList.add('hidden');
            
            npwpInput.removeAttribute('required');
            document.querySelector('[name="business_name"]').removeAttribute('required');
        } else {
            btnBusiness.classList.add('active-toggle');
            btnBusiness.classList.remove('text-gray-500');
            
            btnPersonal.classList.remove('active-toggle');
            btnPersonal.classList.add('text-gray-500');
            
            fieldBiz.classList.remove('hidden');
            fieldNpwp.classList.remove('hidden');
            bizBadge.classList.remove('hidden');
            
            npwpInput.setAttribute('required', 'required');
            document.querySelector('[name="business_name"]').setAttribute('required', 'required');
        }
    }

    function handleFileSelect(input) {
        if (input.files && input.files[0]) {
            const fileName = input.files[0].name;
            const label = document.getElementById('upload-label');
            const icon = document.getElementById('upload-icon');
            
            label.textContent = fileName;
            label.classList.add('text-amber-600');
            
            icon.className = 'bi bi-file-earmark-check-fill text-4xl text-amber-500 mb-2 block transition-colors';
        }
    }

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
