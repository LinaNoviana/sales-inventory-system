@extends('layouts.main')

@section('content')

<!-- Hero Section -->
<section class="relative min-h-screen flex items-center justify-center pt-4 overflow-hidden bg-[#291c11]">
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('img/Home_Bg.png') }}" class="w-full h-full object-cover object-center scale-105 transform origin-center" alt="Background">
        <div class="absolute inset-0 bg-gradient-to-r from-[#291c11]/90 via-[#291c11]/60 to-transparent"></div>
    </div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full relative z-10 py-6 lg:py-8 -mt-10 lg:-mt-20">
        <div class="max-w-4xl mx-auto text-center flex flex-col items-center">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-orange-400 text-xs font-bold tracking-widest uppercase mb-6 animate-fade-down">
                <i class="bi bi-geo-alt-fill text-orange-500"></i> Direct Origin: North Sumatra
            </div>

            <h1 class="text-5xl sm:text-6xl md:text-7xl font-extrabold text-white leading-[1.1] mb-4 animate-fade-up">
                The Soul of <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 to-orange-500">Mandheling</span>
            </h1>

            <h4 class="text-xl sm:text-2xl font-medium text-white mb-3 animate-fade-up" style="animation-delay: 100ms;">
                Exquisite Grade 1 Arabica Coffee.
            </h4>
            
            <p class="text-base sm:text-lg text-white max-w-xl mx-auto leading-relaxed mb-8 animate-fade-up" style="animation-delay: 200ms;">
                Sourced directly from farmers, processed with passion for global roasters.
            </p>

            <div class="flex flex-wrap justify-center items-center gap-4 animate-fade-up" style="animation-delay: 300ms;">
                <a href="/about" class="px-8 py-3 bg-white/10 hover:bg-white/20 text-white border border-white/20 rounded-xl font-bold tracking-wide backdrop-blur-sm hover:-translate-y-1 transition-all duration-300">
                    Discover More
                </a>
            </div>

            <!-- Stats Box -->
            <div class="mt-12 w-full max-w-5xl mx-auto bg-black/30 backdrop-blur-md rounded-2xl p-6 lg:py-8 lg:px-12 animate-fade-up" style="animation-delay: 400ms; box-shadow: inset 0 0 0 1px rgba(255,255,255,0.05);">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 w-full divide-gray-500/20">
                    <div class="flex flex-col items-center justify-center">
                        <div class="flex items-center justify-center mb-1 lg:mb-2 text-[#e3d5be]">
                            <span class="text-3xl lg:text-4xl font-extrabold counter" data-target="1400">0</span>
                            <span class="text-3xl lg:text-4xl font-extrabold">+</span>
                        </div>
                        <p class="text-[10px] sm:text-xs text-[#e3d5be] uppercase tracking-widest font-bold">Altitude (MASL)</p>
                    </div>
                    <div class="flex flex-col items-center justify-center">
                        <div class="flex items-center justify-center mb-1 lg:mb-2 text-[#e3d5be]">
                            <span class="text-3xl lg:text-4xl font-extrabold counter" data-target="13">0</span>
                            <span class="text-3xl lg:text-4xl font-extrabold">%</span>
                        </div>
                        <p class="text-[10px] sm:text-xs text-[#e3d5be] uppercase tracking-widest font-bold">Moisture Max</p>
                    </div>
                    <div class="flex flex-col items-center justify-center">
                        <div class="flex items-center justify-center mb-1 lg:mb-2 text-[#e3d5be]">
                            <span class="text-3xl lg:text-4xl font-extrabold counter" data-target="84">0</span>
                            <span class="text-3xl lg:text-4xl font-extrabold">+</span>
                        </div>
                        <p class="text-[10px] sm:text-xs text-[#e3d5be] uppercase tracking-widest font-bold">Cupping Score</p>
                    </div>
                    <div class="flex flex-col items-center justify-center">
                        <div class="flex items-center justify-center mb-1 lg:mb-2 text-[#e3d5be]">
                            <span class="text-3xl lg:text-4xl font-extrabold counter" data-target="100">0</span>
                            <span class="text-3xl lg:text-4xl font-extrabold">%</span>
                        </div>
                        <p class="text-[10px] sm:text-xs text-[#e3d5be] uppercase tracking-widest font-bold">Arabica G1</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════
     BEST SELLERS SECTION — PREMIUM REDESIGN
═══════════════════════════════════════════════════════ --}}
<style>
    /* ── Best Sellers section ── */
    .bs-section {
        background: #2a1d11;
        position: relative;
        overflow: hidden;
    }
    .bs-section::before {
        content: '';
        position: absolute;
        inset: 0;
        background-image:
            radial-gradient(ellipse 80% 40% at 70% 0%, rgba(245,158,11,.06) 0%, transparent 70%),
            radial-gradient(ellipse 50% 50% at 10% 100%, rgba(234,88,12,.05) 0%, transparent 70%);
        pointer-events: none;
    }

    /* Featured (rank #1) card */
    .bs-featured-card {
        position: relative;
        border-radius: 20px;
        overflow: hidden;
        cursor: pointer;
        background: #291c11;
        border: 1px solid rgba(255,255,255,0.08);
        transition: transform .35s ease, box-shadow .35s ease, border-color .35s ease;
    }
    .bs-featured-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 32px 64px rgba(0,0,0,.5), 0 0 0 1px rgba(245,158,11,.35);
        border-color: rgba(245,158,11,.35);
    }
    .bs-featured-card .bs-img {
        width: 100%;
        height: 340px;
        object-fit: cover;
        display: block;
        transition: transform .6s ease;
    }
    .bs-featured-card:hover .bs-img { transform: scale(1.06); }

    .bs-featured-card .bs-card-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(20,13,8,.95) 0%, rgba(20,13,8,.35) 50%, transparent 100%);
        pointer-events: none;
    }
    .bs-featured-card .bs-card-body {
        position: absolute;
        bottom: 0; left: 0; right: 0;
        padding: 20px;
    }

    /* Small grid cards */
    .bs-small-card {
        position: relative;
        border-radius: 16px;
        overflow: hidden;
        cursor: pointer;
        background: #291c11;
        border: 1px solid rgba(255,255,255,0.07);
        transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease;
        display: flex;
        flex-direction: column;
    }
    .bs-small-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 48px rgba(0,0,0,.45), 0 0 0 1px rgba(245,158,11,.3);
        border-color: rgba(245,158,11,.3);
    }
    .bs-small-card .bs-img {
        width: 100%;
        height: 140px;
        object-fit: cover;
        display: block;
        transition: transform .5s ease;
        flex-shrink: 0;
    }
    .bs-small-card:hover .bs-img { transform: scale(1.07); }

    /* Rank badge */
    .bs-rank-badge {
        position: absolute;
        top: 10px; left: 10px;
        z-index: 10;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 10px;
        border-radius: 99px;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .04em;
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
    }
    .bs-rank-1 { background: linear-gradient(135deg,#f59e0b,#d97706); color:#fff; box-shadow: 0 4px 12px rgba(245,158,11,.4); }
    .bs-rank-other { background: rgba(0,0,0,.55); color: rgba(255,255,255,.9); border: 1px solid rgba(255,255,255,.15); }

    /* Hover "View" chip */
    .bs-view-chip {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: flex-end;
        justify-content: center;
        padding-bottom: 12px;
        background: rgba(245,158,11,.08);
        opacity: 0;
        transition: opacity .3s;
        pointer-events: none;
    }
    .bs-featured-card:hover .bs-view-chip,
    .bs-small-card:hover .bs-view-chip { opacity: 1; }
    .bs-view-chip span {
        padding: 5px 14px;
        border-radius: 99px;
        background: rgba(255,255,255,.2);
        backdrop-filter: blur(8px);
        color: #fff;
        font-size: 11px;
        font-weight: 700;
    }

    /* Stock pill */
    .bs-stock-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 2px 8px;
        border-radius: 99px;
        font-size: 10px;
        font-weight: 700;
    }
    .bs-stock-in   { background: rgba(34,197,94,.15); color:#4ade80; border: 1px solid rgba(34,197,94,.25); }
    .bs-stock-low  { background: rgba(251,191,36,.15); color:#fbbf24; border: 1px solid rgba(251,191,36,.25); }
    .bs-stock-out  { background: rgba(239,68,68,.15);  color:#f87171; border: 1px solid rgba(239,68,68,.25); }

    /* Price */
    .bs-price-from { font-size: 9px; color: rgba(255,255,255,.35); letter-spacing: .1em; text-transform: uppercase; }
    .bs-price-val  { font-size: 15px; font-weight: 800; color: #fbbf24; line-height: 1.1; }
    .bs-price-val-sm { font-size: 13px; font-weight: 800; color: #fbbf24; line-height: 1.1; }

    /* Section header decorative line */
    .bs-header-line {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        color: rgba(255,255,255,.12);
        font-size: 12px;
    }
    .bs-header-line::before,
    .bs-header-line::after {
        content: '';
        display: block;
        width: 40px;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(245,158,11,.5));
    }
    .bs-header-line::after { background: linear-gradient(90deg, rgba(245,158,11,.5), transparent); }

    /* View-all button */
    .bs-cta-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 14px 36px;
        background: linear-gradient(135deg,#f59e0b,#ea580c);
        color: #fff;
        font-weight: 800;
        font-size: 15px;
        border-radius: 14px;
        text-decoration: none;
        box-shadow: 0 8px 32px rgba(245,158,11,.3);
        transition: transform .25s ease, box-shadow .25s ease, filter .25s ease;
        letter-spacing: .02em;
    }
    .bs-cta-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 16px 40px rgba(245,158,11,.4);
        filter: brightness(1.08);
        color: #fff;
        text-decoration: none;
    }
    .bs-cta-btn i.arrow { transition: transform .2s; }
    .bs-cta-btn:hover i.arrow { transform: translateX(4px); }
</style>

<section class="bs-section py-20 border-t border-white/5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        {{-- ── Section Header ── --}}
        <div class="text-center mb-10 animate-on-scroll fade-up">
            <div class="bs-header-line justify-center mb-4">
                <span class="inline-flex items-center gap-2 px-5 py-2 rounded-full
                             bg-orange-500/15 border border-orange-500/40
                             text-orange-400 text-xs font-black tracking-widest uppercase
                             shadow-[0_0_16px_rgba(249,115,22,0.25)]">
                    <i class="bi bi-trophy-fill" style="font-size:11px;"></i> Best Sellers
                </span>
            </div>
            <h2 class="text-4xl sm:text-5xl font-extrabold text-white leading-tight">
                Our Top
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 via-orange-400 to-orange-500">
                    Picks
                </span>
            </h2>
            <p class="text-white mt-4 max-w-md mx-auto text-sm leading-relaxed">
                The most loved selections by global roasters and importers — trusted for quality, flavor, and consistency.
            </p>
        </div>

        @php
            $bsIcons  = ['trophy-fill','star-fill','heart-fill','gem','award'];
            $bsLabels = ['#1','#2','#3','#4','#5'];
            $bsDelays = [0, 100, 100, 200, 200];

            function bsMinPrice($product) {
                $cardMinPrice = null;
                if (!empty($product->variant_prices) && is_array($product->variant_prices)) {
                    $vp = array_filter(array_values($product->variant_prices), fn($v) => $v > 0);
                    if ($vp) $cardMinPrice = min($vp);
                }
                return $cardMinPrice ?: $product->min_price;
            }

            function bsCardImage($item) {
                // If it's a variant, use its product's images
                $product = $item instanceof \App\Models\ProductVariant ? $item->product : $item;
                if (!empty($product->product_images) && is_array($product->product_images)) return asset($product->product_images[0]);
                if ($product->img) return asset($product->img);
                return null;
            }

            function bsStockClass($status) {
                if ($status === 'In Stock')  return 'bs-stock-in';
                if ($status === 'Low Stock') return 'bs-stock-low';
                return 'bs-stock-out';
            }
            function bsStockIcon($status) {
                if ($status === 'In Stock')  return 'check-circle-fill';
                if ($status === 'Low Stock') return 'exclamation-triangle-fill';
                return 'x-circle-fill';
            }
        @endphp

        @if($bestSellers->isEmpty())
            <div class="text-center text-white py-16 animate-on-scroll fade-up">
                <i class="bi bi-cup-hot text-5xl mb-4 block text-white/50"></i>
                <p class="text-sm text-white/70">No best seller products yet.</p>
            </div>
        @else

        {{-- ── Uniform Centered Layout (Top 3) ── --}}
        <div class="flex flex-wrap justify-center gap-6">
            @foreach($bestSellers->take(3) as $index => $product)
            @php
                $realIndex = $index + 1;
                $img       = bsCardImage($product);
            @endphp
            <div class="bs-featured-card w-full sm:w-[calc(50%-12px)] lg:w-[calc(33.333%-16px)] max-w-sm flex-shrink-0 animate-on-scroll fade-up"
                 style="transition-delay: {{ $bsDelays[$realIndex] ?? 100 }}ms;"
                 onclick="openProductModal('{{ $product->product_id }}')">

                {{-- Rank badge --}}
                <div class="bs-rank-badge {{ $index == 0 ? 'bs-rank-1' : 'bs-rank-other' }}">
                    @if($index == 0)
                        <i class="bi bi-trophy-fill" style="font-size:9px;"></i> #1 Best Seller
                    @else
                        <i class="bi bi-{{ $bsIcons[$realIndex] ?? 'star-fill' }}" style="font-size:8px;"></i> #{{ $realIndex }}
                    @endif
                </div>

                {{-- Image --}}
                <div class="relative overflow-hidden" style="height:340px;">
                    @if($img)
                        <img src="{{ $img }}" alt="{{ $product->name }}" class="bs-img" style="height:340px;">
                    @else
                        <div style="width:100%;height:340px;background:#291c11;display:flex;align-items:center;justify-content:center;">
                            <i class="bi bi-cup-hot" style="font-size:4rem;color:rgba(245,158,11,.15);"></i>
                        </div>
                    @endif
                    <div class="bs-card-overlay"></div>
                </div>

                {{-- Body overlaid on image bottom --}}
                <div class="bs-card-body">
                    <h3 style="font-size:22px;font-weight:900;color:#fff;margin:0 0 12px;line-height:1.2;text-shadow:0 2px 8px rgba(0,0,0,.5);">
                        {{ $product->product->product_name ?? 'Coffee Product' }}
                    </h3>

                    @php
                        $displayVariant = $product->product_variant_type . ' ' . $product->product_variant_size;
                    @endphp

                    <div class="flex items-center gap-2 mb-2 flex-wrap">
                        @php
                            $rawName = $product->product->product_name ?? '';
                            $parts = explode(' | ', $rawName);
                            $grade = count($parts) > 1 ? trim($parts[0]) : null;
                        @endphp
                        @if($grade)
                        <span style="padding:4px 12px;border-radius:99px;font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:.05em;background:rgba(245,158,11,.2);color:#fbbf24;border:1px solid rgba(245,158,11,.4);">
                            {{ $grade }}
                        </span>
                        @endif
                        @if($displayVariant)
                        <span style="padding:4px 12px;border-radius:99px;font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:.05em;background:rgba(255,255,255,.15);color:#fff;border:1px solid rgba(255,255,255,.3);">
                            {{ $displayVariant }}
                        </span>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif

        {{-- ── View All CTA ── --}}
        <div class="text-center mt-6 pt-4 animate-on-scroll fade-up delay-300">
            <a href="{{ route('shop') }}" class="bs-cta-btn">
                <i class="bi bi-grid-3x3-gap-fill"></i>
                Explore All Products
                <i class="bi bi-arrow-right arrow"></i>
            </a>
        </div>

    </div>
</section>

{{-- ═══════════ PRODUCT DETAIL MODAL ═══════════ --}}
<div id="product-modal"
     style="display:none; position:fixed; inset:0; z-index:9999; align-items:center; justify-content:center; padding:1rem; background:rgba(0,0,0,0.6); backdrop-filter:blur(4px);"
     onclick="closeProductModalBackdrop(event)">

    {{-- Modal Box: WHITE background --}}
    <div id="product-modal-box"
         style="position:relative; background:#fff; border-radius:16px; box-shadow:0 25px 60px rgba(0,0,0,0.3); width:100%; max-width:560px; max-height:88vh; overflow-y:auto; animation:modalIn 0.25s cubic-bezier(0.34,1.4,0.64,1) both;">

        {{-- Close button --}}
        <button onclick="closeProductModal()"
                style="position:absolute; top:12px; right:12px; width:32px; height:32px; border-radius:50%; background:#f3f4f6; border:none; cursor:pointer; display:flex; align-items:center; justify-content:center; color:#6b7280; z-index:20; font-size:13px;">
            <i class="bi bi-x-lg"></i>
        </button>

        {{-- Modal content (filled by JS) --}}
        <div id="product-modal-content" style="padding:24px;">
            <div style="display:flex; align-items:center; justify-content:center; height:100px;">
                <div style="width:28px; height:28px; border:3px solid #f59e0b; border-top-color:transparent; border-radius:50%; animation:spin 0.8s linear infinite;"></div>
            </div>
        </div>
    </div>
</div>

{{-- ═══════════ MODAL STYLES & SCRIPT ═══════════ --}}
<style>
    @keyframes modalIn {
        from { opacity: 0; transform: scale(0.94) translateY(16px); }
        to   { opacity: 1; transform: scale(1) translateY(0); }
    }
    @keyframes spin { to { transform: rotate(360deg); } }
    .line-clamp-1 { display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; }
    .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
</style>

@php
$_bsData = $bestSellers->map(function($item) {
    $product = $item instanceof \App\Models\ProductVariant ? $item->product : $item;
    $image = null;
    if (!empty($product->product_images) && is_array($product->product_images)) {
        $image = asset($product->product_images[0]);
    } elseif ($product->img) {
        $image = asset($product->img);
    }
    
    $prices = [];
    if ($item instanceof \App\Models\ProductVariant) {
        $prices[$item->product_variant_size] = (float) $item->product_variant_prices;
    } else {
        if (!empty($product->product_variant_prices) && is_array($product->product_variant_prices)) {
            $prices = $product->product_variant_prices;
        }
    }
    
    $minPrice = count($prices) > 0 ? min($prices) : 0;

    return [
        'id'             => $product->product_id,
        'name'           => $product->product_name,
        'description'    => $product->product_description ?? 'Premium coffee sourced directly from the highlands of Sumatra.',
        'category'       => count(explode(' | ', $product->product_name)) > 1 ? explode(' | ', $product->product_name)[0] : 'Premium',
        'variant'        => $item instanceof \App\Models\ProductVariant ? $item->product_variant_type : 'Whole Bean',
        'variant_prices' => $prices,
        'min_price'      => $minPrice,
        'stock'          => $product->product_total_stock,
        'status'         => $product->product_stock_status,
        'image'          => $image,
    ];
})->keyBy('id');
@endphp

<script>
const _productData = {!! json_encode($_bsData) !!};

function openProductModal(id) {
    const product = _productData.find(p => p.id === id);
    if (!product) return;

    const modal   = document.getElementById('product-modal');
    const content = document.getElementById('product-modal-content');

    // Variant price rows using inline styles
    let priceRows = '';
    if (product.variant_prices && Object.keys(product.variant_prices).length > 0) {
        priceRows = Object.entries(product.variant_prices).map(([size, price]) => `
            <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid #f3f4f6;">
                <span style="font-size:14px;color:#374151;">${product.variant ? product.variant + ' – ' : ''}${size}</span>
                <span style="font-size:14px;font-weight:700;color:#d97706;">Rp ${Number(price).toLocaleString('id-ID')}</span>
            </div>
        `).join('');
    }

    const stockStyle = product.stock_status === 'In Stock'
        ? 'background:#d1fae5;color:#065f46;'
        : product.stock_status === 'Low Stock'
        ? 'background:#fef3c7;color:#92400e;'
        : 'background:#fee2e2;color:#991b1b;';

    const imgHtml = product.image
        ? `<img src="${product.image}" alt="${product.name}" style="width:100%;height:100%;object-fit:cover;">`
        : `<div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;"><i class="bi bi-cup-hot" style="font-size:2.5rem;color:#d1d5db;"></i></div>`;

    content.innerHTML = `
        <div style="display:flex;gap:16px;align-items:flex-start;margin-bottom:20px;flex-wrap:wrap;">
            <div style="width:120px;height:120px;border-radius:12px;overflow:hidden;background:#f3f4f6;flex-shrink:0;">
                ${imgHtml}
            </div>
            <div style="flex:1;min-width:180px;">
                <div style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:8px;">
                    ${product.category ? `<span style="padding:2px 8px;border-radius:99px;font-size:10px;font-weight:700;letter-spacing:0.05em;background:#fef3c7;color:#b45309;text-transform:uppercase;">${product.category}</span>` : ''}
                    ${product.variant  ? `<span style="padding:2px 8px;border-radius:99px;font-size:10px;font-weight:700;letter-spacing:0.05em;background:#f3f4f6;color:#6b7280;text-transform:uppercase;">${product.variant}</span>` : ''}
                </div>
                <h3 style="font-size:20px;font-weight:800;color:#111827;margin:0 0 8px;line-height:1.3;">${product.name}</h3>
                <p style="font-size:13px;color:#6b7280;line-height:1.6;margin:0;">${product.description}</p>
            </div>
        </div>

        <hr style="border:none;border-top:1px solid #f3f4f6;margin-bottom:16px;">

        ${priceRows
            ? `<div style="margin-bottom:16px;">
                   <p style="font-size:11px;font-weight:700;color:#9ca3af;letter-spacing:0.1em;text-transform:uppercase;margin-bottom:8px;">Variants & Pricing</p>
                   <div style="border:1px solid #f3f4f6;border-radius:12px;padding:0 12px;">
                       ${priceRows}
                       <div style="height:0;border-bottom:none;"></div>
                   </div>
               </div>`
            : `<div style="display:flex;justify-content:space-between;align-items:center;padding:12px 16px;background:#f9fafb;border-radius:12px;margin-bottom:16px;">
                   <span style="font-size:14px;color:#6b7280;">Price</span>
                   <span style="font-size:16px;font-weight:800;color:#d97706;">Rp ${Number(product.min_price).toLocaleString('id-ID')}</span>
               </div>`
        }

        <div style="display:flex;gap:10px;">
            <a href="{{ route('shop') }}"
               style="flex:1;display:flex;align-items:center;justify-content:center;gap:8px;padding:10px 16px;background:#f59e0b;color:#fff;font-weight:700;border-radius:10px;text-decoration:none;font-size:14px;transition:background 0.2s;"
               onmouseover="this.style.background='#d97706'" onmouseout="this.style.background='#f59e0b'">
                <i class="bi bi-bag-plus"></i> Shop Now
            </a>
            <button onclick="closeProductModal()"
                    style="flex:1;padding:10px 16px;background:#f3f4f6;color:#374151;font-weight:600;border-radius:10px;border:none;cursor:pointer;font-size:14px;transition:background 0.2s;"
                    onmouseover="this.style.background='#e5e7eb'" onmouseout="this.style.background='#f3f4f6'">
                Close
            </button>
        </div>
    `;

    // Show modal using display:flex directly (avoids Tailwind hidden !important conflict)
    modal.style.display = 'flex';
    // Re-trigger animation on box
    const box = document.getElementById('product-modal-box');
    box.style.animation = 'none';
    box.offsetHeight;
    box.style.animation = 'modalIn 0.25s cubic-bezier(0.34,1.4,0.64,1) both';
    document.body.style.overflow = 'hidden';
}

function closeProductModal() {
    document.getElementById('product-modal').style.display = 'none';
    document.body.style.overflow = '';
}

function closeProductModalBackdrop(event) {
    if (!event.target.closest('#product-modal-box')) {
        closeProductModal();
    }
}

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeProductModal();
});
</script>

<!-- About Section -->
<section class="py-24 bg-[#291c11] overflow-hidden relative border-t border-white/5">
    <div class="absolute top-0 left-0 w-64 h-64 bg-amber-500/5 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-orange-500/5 rounded-full blur-3xl translate-x-1/3 translate-y-1/3"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <div class="text-center mb-10 max-w-3xl mx-auto">
            <h6 class="text-amber-600 font-bold tracking-[0.2em] uppercase text-sm mb-3 animate-on-scroll fade-up">About Us</h6>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white leading-tight mb-6 typewriter-wrapper animate-on-scroll fade-up delay-100">
                <span class="typewriter-text">Bridging Indonesian <span class="text-amber-500">Coffee</span> to the World</span>
            </h2>
            <p class="text-white text-lg leading-relaxed animate-on-scroll fade-up delay-200">
                PT Archipelago Jaya Nusantara curates the finest, traceable Arabica Green Beans from Sumatra for Roasters and Importers worldwide.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div class="relative animate-on-scroll slide-right hidden md:block lg:-mt-20">
                <div class="animate-float relative" style="padding: 0 1.5rem 1.5rem 0;">
                    <!-- Decorative border behind image -->
                    <!-- <div class="absolute bottom-0 right-0 w-full h-full rounded-[2rem] border-2 border-orange-500 z-0" style="left: 1.5rem; top: 1.5rem;"></div> -->

                    <div class="aspect-[4/3] w-full relative rounded-[2rem] overflow-hidden shadow-2xl z-10 bg-[#1c130d]">
                        <img src="{{ asset('img/Coffee Hands.jpg') }}" alt="Coffee Hands" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>

            <div class="space-y-8">
                <!-- Vision Card -->
                <div class="bg-white/5 p-8 rounded-3xl shadow-xl shadow-amber-900/10 hover:-translate-y-1 transition-transform duration-300 animate-on-scroll slide-left delay-100 border border-white/5 relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-amber-500/10 to-transparent rounded-bl-full -mr-8 -mt-8 transition-transform group-hover:scale-110"></div>
                    <div class="flex flex-col sm:flex-row gap-6 relative z-10">
                        <div class="w-14 h-14 rounded-2xl bg-amber-500/10 flex items-center justify-center flex-shrink-0 text-amber-500 text-2xl shadow-inner group-hover:bg-amber-500 group-hover:text-white transition-colors duration-300">
                            <i class="bi bi-eye"></i>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-white mb-3">Our Vision</h4>
                            <p class="text-white leading-relaxed font-medium">
                                "To introduce premium Nusantara coffee to the Taiwanese market via international standards, modern branding, and enduring partnerships with local distributors, roasters, and cafe chains."
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Mission Card -->
                <div class="bg-white/5 p-8 rounded-3xl shadow-xl shadow-amber-900/10 hover:-translate-y-1 transition-transform duration-300 animate-on-scroll slide-left delay-200 border border-white/5 relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-orange-500/10 to-transparent rounded-bl-full -mr-8 -mt-8 transition-transform group-hover:scale-110"></div>
                    <div class="flex flex-col sm:flex-row gap-6 relative z-10">
                        <div class="w-14 h-14 rounded-2xl bg-orange-500/10 flex items-center justify-center flex-shrink-0 text-orange-500 text-2xl shadow-inner group-hover:bg-orange-500 group-hover:text-white transition-colors duration-300">
                            <i class="bi bi-bullseye"></i>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-white mb-3">Our Mission</h4>
                            <p class="text-white leading-relaxed font-medium">
                                "Our mission is to establish Nusantara coffee as a premium choice in Taiwan by guaranteeing international quality standards, implementing modern branding strategies, and fostering long-term synergies with local distributors and roasters."
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Philosophy Section -->
<section class="py-24 bg-[#291c11] relative text-white border-t border-b border-white/5">
    <!-- Subtle Pattern -->
    <div class="absolute inset-0 opacity-[0.02] pointer-events-none" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16 animate-on-scroll fade-up">
            <h2 class="text-3xl sm:text-4xl font-extrabold mb-4">The Farm to Cup Philosophy</h2>
            <p class="text-white text-lg max-w-2xl mx-auto">Our holistic approach to guaranteed quality and sustainability at every step.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6">
            <!-- Card 1 -->
            <div class="bg-white/5 border border-white/10 p-5 rounded-3xl text-center aspect-square flex flex-col items-center justify-center hover:bg-white/10 hover:-translate-y-2 hover:shadow-2xl hover:shadow-orange-500/10 hover:border-orange-500/30 transition-all duration-300 animate-on-scroll fade-up delay-0 group">
                <div class="w-14 h-14 mx-auto bg-gradient-to-br from-amber-500/20 to-orange-500/20 rounded-2xl flex items-center justify-center mb-4 text-2xl text-amber-500 group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300">
                    <i class="bi bi-flower1"></i>
                </div>
                <div class="text-[9px] font-bold tracking-widest text-orange-400 mb-1">#WE GROW</div>
                <h5 class="text-base font-bold text-white mb-2">Naturally Grown</h5>
                <p class="text-[13px] text-white/90 leading-snug group-hover:text-white transition-colors px-2">Cultivated in eco-friendly shaded plantations.</p>
            </div>
            <!-- Card 2 -->
            <div class="bg-white/5 border border-white/10 p-5 rounded-3xl text-center aspect-square flex flex-col items-center justify-center hover:bg-white/10 hover:-translate-y-2 hover:shadow-2xl hover:shadow-orange-500/10 hover:border-orange-500/30 transition-all duration-300 animate-on-scroll fade-up delay-100 group">
                <div class="w-14 h-14 mx-auto bg-gradient-to-br from-amber-500/20 to-orange-500/20 rounded-2xl flex items-center justify-center mb-4 text-2xl text-amber-500 group-hover:scale-110 group-hover:-rotate-3 transition-transform duration-300">
                    <i class="bi bi-tree"></i>
                </div>
                <div class="text-[9px] font-bold tracking-widest text-orange-400 mb-1">#WE FARM</div>
                <h5 class="text-base font-bold text-white mb-2">Farmers Dedication</h5>
                <p class="text-[13px] text-white/90 leading-snug group-hover:text-white transition-colors px-2">Nurtured by committed local farming families.</p>
            </div>
            <!-- Card 3 -->
            <div class="bg-white/5 border border-white/10 p-5 rounded-3xl text-center aspect-square flex flex-col items-center justify-center hover:bg-white/10 hover:-translate-y-2 hover:shadow-2xl hover:shadow-orange-500/10 hover:border-orange-500/30 transition-all duration-300 animate-on-scroll fade-up delay-200 group">
                <div class="w-14 h-14 mx-auto bg-gradient-to-br from-amber-500/20 to-orange-500/20 rounded-2xl flex items-center justify-center mb-4 text-2xl text-amber-500 group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300">
                    <i class="bi bi-buildings"></i>
                </div>
                <div class="text-[9px] font-bold tracking-widest text-orange-400 mb-1">#WE PROCESS</div>
                <h5 class="text-base font-bold text-white mb-2">Quality Control</h5>
                <p class="text-[13px] text-white/90 leading-snug group-hover:text-white transition-colors px-2">Full traceability and control in our facilities.</p>
            </div>
            <!-- Card 4 -->
            <div class="bg-white/5 border border-white/10 p-5 rounded-3xl text-center aspect-square flex flex-col items-center justify-center hover:bg-white/10 hover:-translate-y-2 hover:shadow-2xl hover:shadow-orange-500/10 hover:border-orange-500/30 transition-all duration-300 animate-on-scroll fade-up delay-300 group">
                <div class="w-14 h-14 mx-auto bg-gradient-to-br from-amber-500/20 to-orange-500/20 rounded-2xl flex items-center justify-center mb-4 text-2xl text-amber-500 group-hover:scale-110 group-hover:-rotate-3 transition-transform duration-300">
                    <i class="bi bi-fire"></i>
                </div>
                <div class="text-[9px] font-bold tracking-widest text-orange-400 mb-1">#WE ROAST</div>
                <h5 class="text-base font-bold text-white mb-2">Precision Profiling</h5>
                <p class="text-[13px] text-white/90 leading-snug group-hover:text-white transition-colors px-2">Processed with modern machinery and data logging.</p>
            </div>
            <!-- Card 5 -->
            <div class="bg-white/5 border border-white/10 p-5 rounded-3xl text-center aspect-square flex flex-col items-center justify-center hover:bg-white/10 hover:-translate-y-2 hover:shadow-2xl hover:shadow-orange-500/10 hover:border-orange-500/30 transition-all duration-300 animate-on-scroll fade-up delay-400 group sm:col-span-2 lg:col-span-1">
                <div class="w-14 h-14 mx-auto bg-gradient-to-br from-amber-500/20 to-orange-500/20 rounded-2xl flex items-center justify-center mb-4 text-2xl text-amber-500 group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300">
                    <i class="bi bi-truck"></i>
                </div>
                <div class="text-[9px] font-bold tracking-widest text-orange-400 mb-1">#WE DELIVER</div>
                <h5 class="text-base font-bold text-white mb-2">Direct Trade</h5>
                <p class="text-[13px] text-white/90 leading-snug group-hover:text-white transition-colors px-2">Shipped directly from origin to your warehouse.</p>
            </div>
        </div>
    </div>
</section>

<!-- Product Showcase -->
<section class="py-24 bg-[#291c11] relative overflow-hidden border-b border-white/5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24 items-center">
            
            <div class="relative animate-on-scroll slide-right hidden md:block group">
                <div class="animate-float">
                    <div class="relative rounded-3xl overflow-hidden shadow-2xl aspect-[4/3] border border-white/10">
                        <img src="{{ asset('img/mandelin.png') }}" alt="Sumatra Mandeling Product" class="w-full h-full object-cover transform scale-[1.02] group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-gray-900/80 via-transparent to-transparent"></div>
                    </div>
                    
                    <!-- Certified Badge -->
                    <div class="absolute -bottom-6 -right-6 bg-[#2a1d11]/80 backdrop-blur-md p-6 rounded-3xl shadow-2xl border border-white/10 flex items-center gap-4 animate-on-scroll zoom-in delay-300">
                        <div class="bg-amber-500/20 p-3 rounded-2xl">
                            <i class="bi bi-patch-check-fill text-amber-500 text-3xl"></i>
                        </div>
                        <div class="flex flex-col text-start">
                            <span class="text-[10px] font-bold text-white tracking-widest uppercase mb-1">CERTIFIED</span>
                            <span class="font-bold text-white text-lg leading-none">Export Quality</span>
                        </div>
                    </div>
                    <!-- Pattern Blob -->
                    <div class="absolute top-1/4 -left-12 w-48 h-48 bg-amber-500/10 rounded-full blur-3xl -z-10 mix-blend-multiply"></div>
                </div>
            </div>

            <div class="space-y-8">
                <div>
                    <h6 class="text-amber-500 font-bold tracking-[0.2em] uppercase text-sm mb-3 animate-on-scroll fade-up">The Crown Jewel of Sumatra</h6>
                    <h2 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white leading-[1.1] mb-6 animate-on-scroll fade-up delay-100">
                        Sumatra <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-500 to-orange-500">Mandheling G1</span>
                    </h2>
                    
                    <div class="flex gap-6 animate-on-scroll fade-up delay-200">
                        <p class="text-white text-lg leading-relaxed font-medium">
                            Known for it's legendary <strong class="text-white font-bold">Heavy Body</strong> and low acidity. Experience a complex flavor profile featuring <em class="italic">Exotic Earthy</em> notes, <em class="italic">Herbal Spice</em>, and a lingering <em class="italic">Dark Chocolate</em> finish. The preferred choice for roasters worldwide.
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 sm:gap-6 mt-8">
                    <div class="bg-white/5 border border-white/5 p-5 rounded-2xl shadow-sm hover:shadow-md hover:border-amber-500/30 transition-all duration-300 animate-on-scroll zoom-in delay-100 group">
                        <i class="bi bi-geo-fill text-2xl text-amber-500 mb-2 block group-hover:-translate-y-1 transition-transform"></i>
                        <span class="text-xs text-gray-400 font-bold tracking-widest uppercase block mb-1">Altitude</span>
                        <h5 class="text-lg font-bold text-white">1,400+ masl</h5>
                    </div>
                    <div class="bg-white/5 border border-white/5 p-5 rounded-2xl shadow-sm hover:shadow-md hover:border-amber-500/30 transition-all duration-300 animate-on-scroll zoom-in delay-200 group">
                        <i class="bi bi-cup-hot-fill text-2xl text-amber-500 mb-2 block group-hover:-translate-y-1 transition-transform"></i>
                        <span class="text-xs text-gray-400 font-bold tracking-widest uppercase block mb-1">Process</span>
                        <h5 class="text-lg font-bold text-white">Wet Hulled</h5>
                    </div>
                    <div class="bg-white/5 border border-white/5 p-5 rounded-2xl shadow-sm hover:shadow-md hover:border-amber-500/30 transition-all duration-300 animate-on-scroll zoom-in delay-300 group">
                        <i class="bi bi-droplet-half text-2xl text-amber-500 mb-2 block group-hover:-translate-y-1 transition-transform"></i>
                        <span class="text-xs text-gray-400 font-bold tracking-widest uppercase block mb-1">Moisture</span>
                        <h5 class="text-lg font-bold text-white">11-13%</h5>
                    </div>
                    <div class="bg-white/5 border border-white/5 p-5 rounded-2xl shadow-sm hover:shadow-md hover:border-amber-500/30 transition-all duration-300 animate-on-scroll zoom-in delay-400 group">
                        <i class="bi bi-star-fill text-2xl text-amber-500 mb-2 block group-hover:-translate-y-1 transition-transform"></i>
                        <span class="text-xs text-gray-400 font-bold tracking-widest uppercase block mb-1">Grade</span>
                        <h5 class="text-lg font-bold text-white">Grade 1</h5>
                    </div>
                </div>

                <div class="mt-8 animate-on-scroll fade-up delay-500">
                    <a href="/shop" class="inline-flex items-center gap-2 text-amber-500 font-bold hover:text-amber-400 transition-colors group">
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Founder Section -->
<section class="py-24 bg-[#291c11] relative text-center overflow-hidden">
    <!-- Indonesia Map Overlay -->
    <div class="absolute inset-0 z-0 opacity-15 overflow-hidden">
        <img src="{{ asset('img/Indonesia Map.png') }}" class="w-full h-full object-cover object-center filter grayscale contrast-150" alt="Indonesia Map">
        <div class="absolute inset-0 bg-[#291c11]/60"></div>
    </div>
    
    <div class="max-w-4xl mx-auto px-4 sm:px-6 relative z-10">
        
        <div class="w-16 h-16 sm:w-20 sm:h-20 mx-auto mb-8 bg-gradient-to-br from-amber-500 to-orange-600 text-white rounded-full flex items-center justify-center text-3xl sm:text-4xl shadow-xl shadow-orange-500/30 animate-on-scroll zoom-in">
            <i class="bi bi-quote"></i>
        </div>

        <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-white mb-10 leading-snug animate-on-scroll fade-up delay-100">
            We provide efficient and <br class="hidden sm:block"> high-quality services 
            <span class="relative whitespace-nowrap">
                <span class="relative z-10">worldwide.</span>
                <span class="absolute bottom-1 sm:bottom-2 left-0 w-full h-3 sm:h-4 bg-orange-500/40 -rotate-2 -z-0 rounded-sm"></span>
            </span>
        </h2>

        <div class="inline-flex flex-col items-center justify-center relative px-12 py-6 animate-on-scroll fade-up delay-200 group">
            <div class="absolute left-0 top-1/2 -translate-y-1/2 w-4 h-4 bg-amber-500 rotate-45 group-hover:rotate-90 transition-transform duration-500"></div>
            <p class="text-xs sm:text-sm font-bold tracking-widest text-amber-500 uppercase">Founder of Archipelago Jaya Nusantara</p>
            <div class="absolute right-0 top-1/2 -translate-y-1/2 w-4 h-4 bg-amber-500 rotate-45 group-hover:rotate-90 transition-transform duration-500"></div>
        </div>

    </div>
</section>

<!-- Animation Logic definition fallback if script.js relies on them -->
<style>
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-15px); }
    }
    .animate-float {
        animation: float 5s ease-in-out infinite;
    }

    .animate-on-scroll { opacity: 0; transform: translateY(20px); transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1); }
    .animate-on-scroll.visible { opacity: 1; transform: translateY(0); }
    .fade-up { transform: translateY(30px); }
    .fade-up.visible { transform: translateY(0); }
    .slide-left { transform: translateX(-40px); }
    .slide-left.visible { transform: translateX(0); }
    .slide-right { transform: translateX(40px); }
    .slide-right.visible { transform: translateX(0); }
    .zoom-in { transform: scale(0.95); }
    .zoom-in.visible { transform: scale(1); }
    
    .delay-0 { transition-delay: 0ms; }
    .delay-100 { transition-delay: 100ms; }
    .delay-200 { transition-delay: 200ms; }
    .delay-300 { transition-delay: 300ms; }
    .delay-400 { transition-delay: 400ms; }
    .delay-500 { transition-delay: 500ms; }
</style>

<!-- WhatsApp Floating Button -->
<div class="fixed bottom-6 right-6 z-50 flex items-center gap-4 animate-fade-up delay-500">
    <div class="bg-white px-4 py-2.5 rounded-xl shadow-[0_4px_20px_rgba(0,0,0,0.1)] border border-gray-100 hidden sm:block relative after:content-[''] after:absolute after:top-1/2 after:-right-2 after:-translate-y-1/2 after:border-8 after:border-transparent after:border-l-white">
        <span class="text-xs sm:text-sm font-bold text-gray-800">Need a Help? Chat us on WhatsApp!</span>
    </div>
    <a href="https://wa.me/6285700800872" target="_blank" class="w-14 h-14 bg-orange-500 text-white rounded-full shadow-xl shadow-orange-500/30 flex items-center justify-center text-2xl hover:scale-110 hover:-translate-y-1 transition-transform duration-300">
        <i class="bi bi-chat-fill"></i>
    </a>
</div>

@endsection