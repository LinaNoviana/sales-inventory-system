@extends('layouts.main')

@section('content')
<style>
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes shimmer {
        0% { background-position: -200% 0; }
        100% { background-position: 200% 0; }
    }
    .animate-fadeup { animation: fadeUp 0.6s ease-out both; }
    .animate-fadeup-delay-1 { animation: fadeUp 0.6s ease-out 0.1s both; }
    .animate-fadeup-delay-2 { animation: fadeUp 0.6s ease-out 0.2s both; }
    .animate-fadeup-delay-3 { animation: fadeUp 0.6s ease-out 0.3s both; }

    .input-field {
        width: 100%;
        background: rgba(255,255,255,0.05);
        border: 1.5px solid rgba(255,255,255,0.08);
        color: white;
        border-radius: 16px;
        padding: 16px 18px 16px 50px;
        font-weight: 600;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        outline: none;
        resize: none;
    }
    .input-field:focus {
        border-color: rgba(245,158,11,0.6);
        background: rgba(245,158,11,0.06);
        box-shadow: 0 0 0 4px rgba(245,158,11,0.08), inset 0 0 0 1px rgba(245,158,11,0.2);
    }
    .input-field::placeholder { color: rgba(156,163,175,0.5); }
    .input-field:disabled {
        background: rgba(255,255,255,0.02);
        color: rgba(156,163,175,0.4);
        border-color: rgba(255,255,255,0.04);
        cursor: not-allowed;
    }

    .glass-card {
        background: rgba(255,255,255,0.03);
        border: 1.5px solid rgba(255,255,255,0.08);
        backdrop-filter: blur(24px);
        -webkit-backdrop-filter: blur(24px);
    }

    .avatar-ring {
        padding: 3px;
        border-radius: 50%;
        background: linear-gradient(135deg, #f59e0b, #ea580c);
    }
    .avatar-inner {
        border-radius: 50%;
        background: #1a1210;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
    }

    .stat-pill {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 18px;
        background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 14px;
        transition: all 0.2s;
    }
    .stat-pill:hover {
        background: rgba(255,255,255,0.07);
        border-color: rgba(255,255,255,0.12);
    }

    .section-label {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }
    .section-label-line {
        height: 2px;
        width: 30px;
        border-radius: 99px;
    }
    .section-label-text {
        font-size: 11px;
        font-weight: 900;
        color: rgba(156,163,175,0.8);
        text-transform: uppercase;
        letter-spacing: 0.18em;
    }
</style>

<section class="min-h-screen relative overflow-hidden" style="background: linear-gradient(160deg, #120a06 0%, #1c0f08 40%, #1a1210 100%); padding-top: 120px; padding-bottom: 80px;">

    <!-- Ambient Background Glows -->
    <div class="pointer-events-none" style="position: absolute; top: -100px; right: -100px; width: 600px; height: 600px; background: radial-gradient(circle, rgba(245,158,11,0.06) 0%, transparent 70%); border-radius: 50%;"></div>
    <div class="pointer-events-none" style="position: absolute; bottom: -100px; left: -100px; width: 500px; height: 500px; background: radial-gradient(circle, rgba(234,88,12,0.05) 0%, transparent 70%); border-radius: 50%;"></div>
    <div class="pointer-events-none" style="position: absolute; top: 40%; left: 30%; width: 800px; height: 400px; background: radial-gradient(ellipse, rgba(245,158,11,0.03) 0%, transparent 60%);"></div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative" style="z-index: 10;">

        <!-- Page Header -->
        <div class="mb-12 animate-fadeup">
            <div class="flex items-center gap-3 mb-4">
                <a href="/" class="flex items-center gap-2 text-gray-500 hover:text-amber-400 transition-colors text-sm font-semibold">
                    <i class="bi bi-house-door"></i> Home
                </a>
                <i class="bi bi-chevron-right text-gray-700 text-xs"></i>
                <span class="text-amber-400 text-sm font-semibold">Account Settings</span>
            </div>
            <h1 class="text-white font-black mb-3" style="font-size: clamp(2rem, 4vw, 3.5rem); letter-spacing: -0.03em; line-height: 1.1;">
                Your <span style="background: linear-gradient(90deg, #f59e0b, #ea580c); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Profile</span>
            </h1>
            <p class="text-gray-500 font-medium max-w-xl" style="font-size: 1rem; line-height: 1.7;">Keep your details accurate and your account secure. Changes apply immediately.</p>
        </div>

        <!-- Flash Messages -->
        @if(session('success'))
        <div class="animate-fadeup-delay-1 flex items-center gap-4 mb-10 p-5 rounded-2xl" style="background: rgba(16,185,129,0.08); border: 1.5px solid rgba(16,185,129,0.2);">
            <div class="flex-shrink-0 w-10 h-10 rounded-full flex items-center justify-center" style="background: rgba(16,185,129,0.15);">
                <i class="bi bi-check2-all" style="color: #10b981; font-size: 1.2rem;"></i>
            </div>
            <span class="font-bold text-sm" style="color: #34d399;">{{ session('success') }}</span>
        </div>
        @endif

        @if($errors->any())
        <div class="animate-fadeup-delay-1 flex items-start gap-4 mb-10 p-5 rounded-2xl" style="background: rgba(239,68,68,0.07); border: 1.5px solid rgba(239,68,68,0.2);">
            <div class="flex-shrink-0 w-10 h-10 rounded-full flex items-center justify-center" style="background: rgba(239,68,68,0.12);">
                <i class="bi bi-exclamation-triangle-fill" style="color: #f87171; font-size: 1rem;"></i>
            </div>
            <div>
                <p class="font-bold text-sm mb-2" style="color: #f87171;">Please fix the following:</p>
                <ul class="space-y-1">
                    @foreach($errors->all() as $error)
                        <li class="text-sm font-medium" style="color: rgba(248,113,113,0.8);">• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        @endif

        <!-- Main Grid -->
        <form action="{{ route('customer.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="file" id="photo-upload" name="photo" class="hidden" accept="image/*">

            <div style="display: grid; grid-template-columns: 1fr; gap: 28px;">
                <!-- Top: Profile Hero Card -->
                <div class="glass-card animate-fadeup-delay-1 relative overflow-hidden" style="border-radius: 28px; padding: 36px;">
                    <div class="pointer-events-none" style="position: absolute; top: -60px; right: -60px; width: 250px; height: 250px; background: radial-gradient(circle, rgba(245,158,11,0.08) 0%, transparent 70%); border-radius: 50%;"></div>

                    <div class="flex flex-col sm:flex-row items-center sm:items-start gap-8 relative">

                        <!-- Avatar Section -->
                        <div style="flex-shrink: 0; text-align: center;">
                            <div style="position: relative; display: inline-block; margin-bottom: 16px;">
                                <div class="avatar-ring" style="width: 110px; height: 110px; box-shadow: 0 20px 60px rgba(245,158,11,0.25);">
                                    <div class="avatar-inner">
                                        @if($user->photo)
                                            <img src="{{ asset($user->photo) }}" id="profile-preview-large" class="w-full h-full object-cover" style="border-radius: 50%;">
                                        @else
                                            <div id="profile-initial-large" style="font-size: 2.8rem; color: white; font-weight: 900;">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <label for="photo-upload" style="position: absolute; bottom: -6px; right: -6px; width: 36px; height: 36px; background: linear-gradient(135deg, #f59e0b, #ea580c); border-radius: 12px; display: flex; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 6px 20px rgba(245,158,11,0.4); border: 3px solid #1a1210; transition: all 0.3s;"
                                    onmouseover="this.style.transform='scale(1.15)'" onmouseout="this.style.transform='scale(1)'">
                                    <i class="bi bi-camera-fill" style="color: white; font-size: 0.85rem;"></i>
                                </label>
                            </div>
                            <p id="photo-label" class="text-xs font-bold" style="color: rgba(156,163,175,0.6); letter-spacing: 0.05em;">CLICK TO CHANGE</p>
                        </div>

                        <!-- User Info -->
                        <div style="flex: 1; min-width: 0;">
                            <div class="flex flex-wrap items-center gap-3 mb-2">
                                <h2 class="text-white font-black" style="font-size: 1.75rem; letter-spacing: -0.02em;">{{ $user->name }}</h2>
                                <span style="display: inline-flex; align-items: center; gap: 6px; padding: 5px 14px; border-radius: 100px; font-size: 10px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.1em;
                                    {{ $user->role === 'business' ? 'background: rgba(245,158,11,0.12); color: #fbbf24; border: 1px solid rgba(245,158,11,0.25);' : 'background: rgba(96,165,250,0.12); color: #93c5fd; border: 1px solid rgba(96,165,250,0.25);' }}">
                                    <i class="bi {{ $user->role === 'business' ? 'bi-building' : 'bi-person-fill' }}"></i>
                                    {{ ucfirst($user->role) }}
                                </span>
                            </div>
                            <p class="mb-6" style="color: rgba(156,163,175,0.7); font-size: 0.9rem; font-weight: 600;">{{ $user->email }}</p>

                            <!-- Quick Stats Row -->
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 12px;">
                                <div class="stat-pill">
                                    <div>
                                        <p style="color: rgba(156,163,175,0.5); font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.12em;">Member Since</p>
                                        <p style="color: white; font-size: 0.85rem; font-weight: 700; margin-top: 4px;">{{ $user->customer_created_at->format('M Y') }}</p>
                                    </div>
                                    <i class="bi bi-calendar3" style="color: rgba(245,158,11,0.5);"></i>
                                </div>
                                <div class="stat-pill">
                                    <div>
                                        <p style="color: rgba(156,163,175,0.5); font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.12em;">Account Status</p>
                                        <p style="color: #34d399; font-size: 0.85rem; font-weight: 700; margin-top: 4px;">Active</p>
                                    </div>
                                    <div style="width: 8px; height: 8px; background: #34d399; border-radius: 50%; box-shadow: 0 0 8px rgba(52,211,153,0.5);"></div>
                                </div>
                                <div class="stat-pill">
                                    <div>
                                        <p style="color: rgba(156,163,175,0.5); font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.12em;">Last Updated</p>
                                        <p style="color: white; font-size: 0.85rem; font-weight: 700; margin-top: 4px;">{{ $user->customer_updated_at->format('d M Y') }}</p>
                                    </div>
                                    <i class="bi bi-arrow-repeat" style="color: rgba(156,163,175,0.4);"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bottom: Two-column Form -->
                <div style="display: grid; grid-template-columns: 1fr; gap: 20px;" class="lg-two-cols">
                    
                    <!-- Left Column: Identity -->
                    <div class="glass-card animate-fadeup-delay-2" style="border-radius: 28px; padding: 36px;">
                        <div class="section-label">
                            <div class="section-label-line" style="background: linear-gradient(90deg, #f59e0b, #ea580c);"></div>
                            <span class="section-label-text">Identity Details</span>
                        </div>

                        <div class="space-y-5">
                            @if($user->role === 'business')
                                <div>
                                    <label class="block mb-2" style="color: rgba(156,163,175,0.7); font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.15em;">Contact Name</label>
                                    <div style="position: relative;">
                                        <i class="bi bi-person" style="position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: rgba(156,163,175,0.3); font-size: 1rem;"></i>
                                        <input type="text" value="{{ $user->name }}" disabled class="input-field">
                                    </div>
                                    <p style="color: rgba(156,163,175,0.4); font-size: 11px; font-weight: 600; margin-top: 6px; padding-left: 4px;"><i class="bi bi-info-circle me-1"></i>Contact support to modify legal name.</p>
                                </div>
                                <div>
                                    <label class="block mb-2" style="color: rgba(156,163,175,0.7); font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.15em;">Business Entity</label>
                                    <div style="position: relative;">
                                        <i class="bi bi-building" style="position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: rgba(156,163,175,0.3); font-size: 1rem;"></i>
                                        <input type="text" value="{{ $user->business_name ?? '—' }}" disabled class="input-field">
                                    </div>
                                </div>
                            @else
                                <div>
                                    <label for="name" class="block mb-2" style="color: rgba(156,163,175,0.7); font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.15em;">Full Name</label>
                                    <div style="position: relative;">
                                        <i class="bi bi-person" id="icon-name" style="position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: rgba(156,163,175,0.5); font-size: 1rem; transition: color 0.2s;"></i>
                                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required class="input-field"
                                            onfocus="document.getElementById('icon-name').style.color='rgba(245,158,11,0.8)'"
                                            onblur="document.getElementById('icon-name').style.color='rgba(156,163,175,0.5)'">
                                    </div>
                                </div>
                            @endif

                            <div>
                                <label class="block mb-2" style="color: rgba(156,163,175,0.7); font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.15em;">Email Address</label>
                                <div style="position: relative;">
                                    <i class="bi bi-envelope" style="position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: rgba(156,163,175,0.3); font-size: 1rem;"></i>
                                    <input type="text" value="{{ $user->email }}" disabled class="input-field">
                                </div>
                                <p style="color: rgba(156,163,175,0.4); font-size: 11px; font-weight: 600; margin-top: 6px; padding-left: 4px;"><i class="bi bi-lock me-1"></i>Email cannot be changed here.</p>
                            </div>

                            <div>
                                <label for="phone" class="block mb-2" style="color: rgba(156,163,175,0.7); font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.15em;">WhatsApp Number</label>
                                <div style="position: relative;">
                                    <i class="bi bi-whatsapp" id="icon-phone" style="position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: rgba(156,163,175,0.5); font-size: 1rem; transition: color 0.2s;"></i>
                                    <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" required class="input-field" placeholder="e.g. 628123456789"
                                        onfocus="document.getElementById('icon-phone').style.color='rgba(245,158,11,0.8)'"
                                        onblur="document.getElementById('icon-phone').style.color='rgba(156,163,175,0.5)'">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Shipping -->
                    <div class="glass-card animate-fadeup-delay-3" style="border-radius: 28px; padding: 36px;">
                        <div class="section-label">
                            <div class="section-label-line" style="background: linear-gradient(90deg, #ea580c, #dc2626);"></div>
                            <span class="section-label-text">Shipping Information</span>
                        </div>

                        <div class="space-y-5">
                            <div>
                                <label for="address" class="block mb-2" style="color: rgba(156,163,175,0.7); font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.15em;">Default Delivery Address</label>
                                <div style="position: relative;">
                                    <i class="bi bi-geo-alt" id="icon-address" style="position: absolute; left: 18px; top: 18px; color: rgba(156,163,175,0.5); font-size: 1rem; transition: color 0.2s;"></i>
                                    <textarea id="address" name="address" rows="5" required class="input-field" placeholder="Enter your complete shipping address, including city and postal code..."
                                        onfocus="document.getElementById('icon-address').style.color='rgba(245,158,11,0.8)'"
                                        onblur="document.getElementById('icon-address').style.color='rgba(156,163,175,0.5)'"
                                        style="padding-top: 16px;">{{ old('address', $user->address) }}</textarea>
                                </div>
                            </div>

                            <!-- Contact Support Box -->
                            <div style="padding: 20px; border-radius: 18px; background: linear-gradient(135deg, rgba(245,158,11,0.07), rgba(234,88,12,0.07)); border: 1px solid rgba(245,158,11,0.15);">
                                <div class="flex items-start gap-4">
                                    <div style="width: 38px; height: 38px; border-radius: 12px; background: rgba(245,158,11,0.15); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                        <i class="bi bi-headset" style="color: #fbbf24; font-size: 1.1rem;"></i>
                                    </div>
                                    <div>
                                        <p style="color: white; font-size: 0.875rem; font-weight: 800; margin-bottom: 4px;">Need Assistance?</p>
                                        <p style="color: rgba(156,163,175,0.7); font-size: 0.8rem; font-weight: 500; line-height: 1.6; margin-bottom: 10px;">To change your email address or registered business name, please contact our support team directly.</p>
                                        <a href="https://wa.me/6285175164114" target="_blank" class="inline-flex items-center gap-2 font-bold text-sm hover:underline" style="color: #fbbf24;">
                                            <i class="bi bi-whatsapp"></i> Chat on WhatsApp
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Save Button Row -->
                <div class="animate-fadeup-delay-3 flex flex-col sm:flex-row items-center justify-between gap-4" style="padding: 28px 36px; background: rgba(255,255,255,0.02); border: 1.5px solid rgba(255,255,255,0.07); border-radius: 24px;">
                    <div class="flex items-center gap-3">
                        <div style="width: 8px; height: 8px; background: #f59e0b; border-radius: 50%; box-shadow: 0 0 12px rgba(245,158,11,0.5);"></div>
                        <p style="color: rgba(156,163,175,0.6); font-size: 0.8rem; font-weight: 600;">Unsaved changes will not be retained after leaving this page.</p>
                    </div>
                    <button type="submit"
                        style="display: inline-flex; align-items: center; gap: 10px; padding: 14px 40px; border-radius: 16px; font-weight: 900; font-size: 0.9rem; color: white; background: linear-gradient(135deg, #f59e0b 0%, #ea580c 100%); border: none; cursor: pointer; box-shadow: 0 10px 40px rgba(234,88,12,0.3); transition: all 0.3s; white-space: nowrap; letter-spacing: 0.03em;"
                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 18px 50px rgba(234,88,12,0.45)';"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 40px rgba(234,88,12,0.3)';">
                        <i class="bi bi-check-lg" style="font-size: 1.1rem;"></i>
                        Save Changes
                    </button>
                </div>

            </div>
        </form>

    </div>
</section>

<style>
    @media (min-width: 1024px) {
        .lg-two-cols {
            grid-template-columns: 1fr 1fr !important;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const photoInput = document.getElementById('photo-upload');
        const profilePreviewLarge = document.getElementById('profile-preview-large');
        const profileInitialLarge = document.getElementById('profile-initial-large');
        const photoLabel = document.getElementById('photo-label');

        photoInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const parent = profilePreviewLarge
                        ? profilePreviewLarge.parentElement
                        : profileInitialLarge.parentElement;

                    if (profileInitialLarge) profileInitialLarge.remove();
                    if (profilePreviewLarge) profilePreviewLarge.remove();

                    const img = document.createElement('img');
                    img.id = 'profile-preview-large';
                    img.src = e.target.result;
                    img.style.cssText = 'width:100%; height:100%; object-fit:cover; border-radius:50%;';
                    parent.appendChild(img);

                    if (photoLabel) {
                        photoLabel.textContent = '📸 ' + file.name.substring(0, 16) + (file.name.length > 16 ? '…' : '');
                        photoLabel.style.color = 'rgba(245,158,11,0.7)';
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    });
</script>
@endsection
