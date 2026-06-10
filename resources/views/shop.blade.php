@extends('layouts.main')

@section('content')

<!-- Hero Section -->
<section class="relative pt-32 pb-20 bg-[#291c11] overflow-hidden">
    <div class="absolute inset-0 z-0 opacity-40 mix-blend-overlay">
        <img src="{{ asset('img/Home_Bg.png') }}" class="w-full h-full object-cover object-center filter grayscale contrast-150" alt="Shop Hero Background">
    </div>
    <div class="absolute inset-0 bg-gradient-to-b from-[#291c11] via-[#291c11]/80 to-[#291c11] z-0"></div>
    
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center animate-fade-down">
        <h1 class="text-4xl sm:text-5xl md:text-6xl font-black text-white mb-4 tracking-tight">
            Premium Coffee <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 to-orange-500">Collection</span>
        </h1>
        <p class="text-white text-lg sm:text-xl font-medium max-w-2xl mx-auto">
            Directly sourced from the finest plantations in Indonesia. Explore our distinct flavor profiles.
        </p>
    </div>
</section>

<!-- Content Section -->
<section class="py-12 bg-[#291c11] min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Toolbar -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-10 pb-6 border-b border-white/10 animate-on-scroll">
            <span class="text-white font-medium font-mono text-sm tracking-widest uppercase">Showing <strong class="text-white">{{ $products->count() }}</strong> Product(s)</span>
            
            <div class="relative w-full sm:w-64">
                <select class="w-full appearance-none bg-[#2a1d11] border border-amber-500/30 text-white text-sm font-semibold rounded-xl px-4 py-3 pr-10 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 cursor-pointer shadow-lg transition-all" onchange="window.location.href='?sort='+this.value">
                    <option value="newest" {{ request('sort') == 'newest' || !request('sort') ? 'selected' : '' }}>Sort by: Newest</option>
                    <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-amber-500">
                    <i class="bi bi-chevron-down text-xs font-bold"></i>
                </div>
            </div>
        </div>

        <!-- Product Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 hover-group">
            @forelse($products as $name => $variants)
                @php
                    $primaryVar = $variants->first();
                    $minPrice = $variants->min('min_price');
                    $maxPrice = $variants->max('min_price');
                @endphp
                
                    <div class="animate-fade-up-load">
                        <div class="bg-transparent rounded-3xl overflow-hidden transition-all duration-300 cursor-pointer border border-white/20 relative h-full flex flex-col" onclick="openProductModal('modal-{{ $primaryVar->product_id }}')">
                            
                            <!-- Image Container -->
                            <div class="relative aspect-square bg-transparent overflow-hidden flex items-center justify-center border-b border-white/20">
                                
                                <img src="{{ asset($primaryVar->img ?? 'img/logo-white.png') }}" alt="{{ $name }}" class="w-full h-full object-cover filter transition-all duration-500 z-10">
                                
                            </div>

                        <!-- Product Info -->
                        <div class="p-5 flex-1 flex flex-col justify-between bg-transparent transition-colors text-center">
                            <div>
                                <h5 class="text-lg font-black text-white mb-2 transition-colors line-clamp-2 min-h-[3.5rem] flex items-center justify-center">{{ $name }}</h5>
                                <div class="text-amber-500 font-bold text-lg mb-4">
                                    Rp {{ number_format($minPrice, 0, ',', '.') }}
                                </div>
                            </div>
                            
                            <button class="w-full bg-white/5 hover:bg-amber-500 border border-white/10 hover:border-amber-500 text-white font-bold py-3 px-4 rounded-xl flex items-center justify-center gap-2 transition-all duration-300 hover:shadow-lg hover:shadow-amber-500/30">
                                <span>View Options</span>
                                <i class="bi bi-arrow-right text-sm"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Custom Modal for {{ $name }} -->
                <div id="modal-{{ $primaryVar->product_id }}" class="fixed inset-0 z-[100] hidden items-center justify-center pt-20 px-4 pb-4 sm:px-6 sm:pb-6 custom-modal" aria-labelledby="modal-title-{{ $primaryVar->product_id }}" role="dialog" aria-modal="true">
                    
                    <!-- Backdrop -->
                    <div class="modal-backdrop fixed inset-0 bg-gray-900/60 backdrop-blur-md opacity-0 transition-opacity duration-300 cursor-pointer" onclick="closeProductModal('modal-{{ $primaryVar->product_id }}')"></div>
                    
                    <!-- Modal Panel -->
                    <div class="modal-panel relative w-full max-w-5xl bg-white rounded-[2rem] shadow-[0_20px_60px_rgba(0,0,0,0.5)] overflow-hidden scale-95 opacity-0 transition-all duration-300 max-h-[90vh] flex flex-col">
                        
                        <div class="flex-1 overflow-y-auto overflow-x-hidden custom-scrollbar">
                            <div class="flex flex-col lg:flex-row min-h-full cart-data-provider">
                                
                                <!-- Hidden fields for script.js to read -->
                                <div class="hidden product-title">{{ $name }}</div>
                                <div class="hidden price-current">Rp {{ intval($primaryVar->min_price) }}</div>
                                <img class="hidden cart-img" src="{{ asset($primaryVar->img ?? 'img/logo-white.png') }}">
                                <input type="hidden" class="selected-variant-id" value="{{ $primaryVar->product_id }}">
                                
                                <!-- Left Panel: Image Gallery + Description -->
                                <div class="w-full lg:w-1/2 p-6 lg:p-10 flex flex-col gap-8 bg-gray-50 border-b lg:border-b-0 lg:border-r border-gray-100">
                                    
                                    <!-- Image Gallery / Carousel -->
                                    <div class="relative w-full group">
                                        @if(is_array($primaryVar->images) && count($primaryVar->images) > 0)
                                            <div class="relative w-full aspect-square carousel-container" data-current="0" id="carousel-{{ $primaryVar->product_id }}">
                                                <div class="overflow-hidden w-full h-full rounded-2xl bg-white shadow-inner relative">
                                                    <div class="carousel-track flex transition-transform duration-500 w-full h-full">
                                                        @foreach($primaryVar->images as $idx => $imgPath)
                                                            <div class="w-full h-full flex-shrink-0 flex items-center justify-center p-4 border border-gray-100/50 rounded-2xl bg-white">
                                                                <img src="{{ asset($imgPath) }}" class="w-full h-full object-contain filter drop-shadow-sm" alt="Product Image {{ $idx+1 }}">
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                
                                                <!-- Carousel Controls -->
                                                @if(count($primaryVar->images) > 1)
                                                    <button onclick="prevSlide('carousel-{{ $primaryVar->product_id }}', {{ count($primaryVar->images) }})" class="absolute left-2 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 shadow-md text-gray-800 hover:text-amber-500 hover:bg-white flex items-center justify-center transition-all opacity-0 group-hover:opacity-100 focus:outline-none">
                                                        <i class="bi bi-chevron-left text-lg"></i>
                                                    </button>
                                                    <button onclick="nextSlide('carousel-{{ $primaryVar->product_id }}', {{ count($primaryVar->images) }})" class="absolute right-2 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 shadow-md text-gray-800 hover:text-amber-500 hover:bg-white flex items-center justify-center transition-all opacity-0 group-hover:opacity-100 focus:outline-none">
                                                        <i class="bi bi-chevron-right text-lg"></i>
                                                    </button>
                                                    <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-1.5">
                                                        @foreach($primaryVar->images as $idx => $imgPath)
                                                            <button onclick="goToSlide('carousel-{{ $primaryVar->product_id }}', {{ $idx }})" class="carousel-dot w-2 h-2 rounded-full transition-all {{ $idx === 0 ? 'bg-amber-500 w-4' : 'bg-gray-300' }}"></button>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            </div>
                                        @else
                                            <div class="w-full aspect-square bg-white rounded-2xl shadow-inner border border-gray-100/50 p-6 flex items-center justify-center relative">
                                                <img src="{{ asset($primaryVar->img ?? 'img/logo-white.png') }}" alt="{{ $name }}" class="w-full h-full object-contain filter drop-shadow-md">
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Description underneath image -->
                                    <div class="prose prose-sm text-gray-600 font-medium whitespace-pre-wrap">
                                        {{ $primaryVar->description }}
                                    </div>

                                </div>
                                
                                <!-- Right Panel: Details & Actions -->
                                <div class="w-full lg:w-1/2 p-6 lg:p-10 flex flex-col bg-white">
                                    
                                    <!-- Header / Close Btn -->
                                    <div class="flex justify-between items-start mb-4">
                                        <div>
                                            <h3 class="text-3xl font-black leading-tight mb-2" style="color: #291C11;">{{ $name }}</h3>
                                            @php
                                                $typesData = [];
                                                foreach($variants as $v) {
                                                    $prices = is_array($v->variant_prices) ? $v->variant_prices : [];
                                                    $typesData[$v->variant] = [
                                                        'id' => $v->product_id,
                                                        'qty' => $v->qty,
                                                        'prices' => $prices
                                                    ];
                                                }
                                                $primaryTypesDataRaw = json_encode($typesData);
                                                $firstType = $primaryVar->variant;
                                                $firstSizes = is_array($primaryVar->variant_prices) ? $primaryVar->variant_prices : [];
                                                $firstSize = count($firstSizes) > 0 ? array_key_first($firstSizes) : '';
                                                
                                                // Calculate initial stock for default size
                                                $initialGrams = 0;
                                                $fsLower = strtolower($firstSize);
                                                if (str_contains($fsLower, 'kg')) {
                                                    $initialGrams = (float)str_replace('kg', '', $fsLower) * 1000;
                                                } elseif (str_contains($fsLower, 'gr') || str_contains($fsLower, 'g')) {
                                                    $initialGrams = (float)preg_replace('/[^0-9.]/', '', $fsLower);
                                                }
                                                $initialStock = $initialGrams > 0 ? floor($primaryVar->qty / $initialGrams) : 0;
                                                $initialStockKg = floor($primaryVar->qty / 1000);
                                            @endphp
                                            @if(session('customer_role') === 'business')
                                                <div class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gradient-to-r from-amber-500/10 to-orange-500/10 border border-amber-200 text-amber-600 rounded-lg text-xs font-bold uppercase tracking-wider mb-2">
                                                    <i class="bi bi-briefcase-fill text-amber-500"></i> Negotiable Pricing
                                                </div>
                                            @endif
                                        </div>
                                        <button onclick="closeProductModal('modal-{{ $primaryVar->product_id }}')" class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center text-gray-500 hover:bg-red-50 hover:text-red-500 transition-all focus:outline-none shrink-0">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </div>

                                    <!-- Unified Price Display -->
                                    <div class="mb-8">
                                        <div class="text-3xl font-bold text-gray-900 price-display-formatted" id="price-display-{{ $primaryVar->product_id }}">
                                            Rp {{ number_format(count($firstSizes) > 0 ? reset($firstSizes) : 0, 0, ',', '.') }}
                                        </div>
                                        <div class="text-xs text-gray-400 mt-2 font-medium tracking-wide">(Price before tax)</div>
                                    </div>
                                    
                                    <div class="space-y-6 flex-1 flex flex-col">
                                        
                                        <!-- Hidden State for Type and Size -->
                                        <input type="hidden" id="selected-type-{{$primaryVar->product_id}}" value="{{ $firstType }}">
                                        <input type="hidden" id="selected-size-{{$primaryVar->product_id}}" value="{{ $firstSize }}">
                                        <input type="hidden" id="types-data-{{$primaryVar->product_id}}" value='@json($typesData)'>

                                        <!-- Type Selection -->
                                        <div>
                                            <label class="block text-xs font-bold text-gray-700 mb-2 uppercase tracking-widest">Select Type</label>
                                            <div class="flex flex-wrap gap-2" id="type-group-{{ $primaryVar->product_id }}">
                                                @foreach($variants as $idx => $var)
                                                    <button type="button" 
                                                            class="type-btn px-5 py-2 rounded-lg text-sm font-bold transition-all {{ $idx === 0 ? 'shadow-sm' : 'bg-transparent text-gray-500 hover:bg-gray-50 border border-gray-300' }}" 
                                                            @if($idx === 0) style="background-color: #F5A00F; border: 1px solid #F5A00F; color: #ffffff;" @endif
                                                            onclick="selectType('{{ $primaryVar->product_id }}', this, '{{ $var->variant }}')">
                                                        {{ $var->variant }}
                                                    </button>
                                                @endforeach
                                            </div>
                                        </div>

                                        <!-- Size Selection -->
                                        <div>
                                            <label class="block text-xs font-bold text-gray-700 mb-2 uppercase tracking-widest">Select Size</label>
                                            <div class="flex flex-wrap gap-2" id="variant-group-{{ $primaryVar->product_id }}">
                                                <!-- Dynamic via JS, initial render via PHP -->
                                                @php $idx = 0; @endphp
                                                @foreach($firstSizes as $dSize => $dPrice)
                                                    @php 
                                                        $sizeLower = strtolower($dSize);
                                                        $grams = 0;
                                                        if (str_contains($sizeLower, 'kg')) {
                                                            $grams = (float)str_replace('kg', '', $sizeLower) * 1000;
                                                        } elseif (str_contains($sizeLower, 'gr') || str_contains($sizeLower, 'g')) {
                                                            $grams = (float)preg_replace('/[^0-9.]/', '', $sizeLower);
                                                        }
                                                        $isAvailable = $primaryVar->qty >= $grams;
                                                    @endphp
                                                    <button type="button" 
                                                            class="variant-btn px-5 py-2 rounded-lg text-sm font-bold transition-all border {{ !$isAvailable ? 'opacity-50 cursor-not-allowed bg-gray-100 text-gray-400 border-gray-200' : ($idx === 0 ? 'shadow-sm border-[#F5A00F]' : 'bg-transparent text-gray-500 hover:bg-gray-50 border-gray-300') }}"
                                                            @if($idx === 0 && $isAvailable) style="background-color: #F5A00F; border: 1px solid #F5A00F; color: #ffffff;" @endif
                                                            data-id="{{ $primaryVar->product_id }}"
                                                            data-price="{{ $dPrice }}"
                                                            data-variant="{{ $dSize }}"
                                                            {{ !$isAvailable ? 'disabled' : '' }}
                                                            onclick="selectVariant('{{ $primaryVar->product_id }}', this, '{{ $primaryVar->product_id }}', {{ $dPrice }}, '{{ $dSize }}')">
                                                        {{ $dSize }}
                                                    </button>
                                                    @php $idx++; @endphp
                                                @endforeach
                                            </div>
                                        </div>

                                        <!-- Quantity -->
                                        <div class="mt-4">
                                            <label class="block text-sm text-gray-800 mb-2">Quantity</label>
                                            <div class="flex items-center bg-white border border-gray-300 h-12" style="width: 140px;">
                                                <button type="button" style="width: 40px;" class="h-full flex items-center justify-center text-gray-400 hover:text-gray-700 hover:bg-gray-50 transition-colors focus:outline-none select-none text-2xl font-light" onclick="const inp=this.nextElementSibling; if(inp.value>1) inp.value=parseInt(inp.value)-1;">
                                                    &minus;
                                                </button>
                                                <input type="number" style="width: 60px;" class="modal-qty text-center border-0 p-0 m-0 text-xl text-gray-700 bg-transparent focus:ring-0 appearance-none pointer-events-none" value="1" min="1" data-max="{{ $initialStock }}" readonly>
                                                <button type="button" style="width: 40px;" class="h-full flex items-center justify-center text-gray-400 hover:text-gray-700 hover:bg-gray-50 transition-colors focus:outline-none select-none text-2xl font-light pb-1" onclick="const inp=this.previousElementSibling; const max=parseInt(inp.dataset.max||999); if(parseInt(inp.value)<max) inp.value=parseInt(inp.value)+1;">
                                                    +
                                                </button>
                                            </div>
                                        </div>

                                        <div class="pt-4">
                                            <div id="stock-display-{{ $primaryVar->product_id }}" class="text-sm font-bold text-amber-600 mb-3 flex items-center gap-2">
                                                <i class="bi bi-info-circle"></i>
                                                <span>Stock: {{ $initialStockKg }} kg available ({{ $initialStock }} pcs)</span>
                                            </div>
                                            @php
                                                $formattedFirstSizes = [];
                                                foreach($firstSizes as $k => $v) {
                                                    $formattedFirstSizes["{$firstType} - {$k}"] = $v;
                                                }
                                            @endphp
                                            <button type="button" class="btn-add-cart w-full bg-[#F5A00F] hover:bg-[#d97706] text-white font-bold h-12 rounded-xl text-base tracking-wide shadow-md hover:-translate-y-0.5 transition-all flex items-center justify-center gap-2 border-0" 
                                                    id="btn-add-{{ $primaryVar->product_id }}"
                                                    data-variant="{{ $firstType }} - {{ $firstSize }}"
                                                    data-id="{{ $primaryVar->product_id }}"
                                                    data-variant-prices='@json($formattedFirstSizes)'>
                                                <i class="bi bi-cart-plus"></i> Add to Cart
                                            </button>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
            @empty
                <div class="col-span-full py-20 text-center animate-on-scroll fade-up">
                    <div class="w-24 h-24 mx-auto bg-gray-800 rounded-full flex items-center justify-center text-5xl text-gray-600 mb-6 border border-gray-700">
                        <i class="bi bi-box"></i>
                    </div>
                    <h5 class="text-2xl font-bold text-white mb-2">No Products Found</h5>
                    <p class="text-white">We couldn't find any products matching your criteria.</p>
                </div>
            @endforelse
        </div>

        @if($outOfStockProducts->count() > 0)
        <!-- Out of Stock Section -->
        <div class="mt-20 pt-10 border-t border-white/10 animate-on-scroll">
            <h3 class="text-xl sm:text-2xl font-black text-white mb-8 tracking-tight flex items-center gap-3">
                <i class="bi bi-clock-history text-amber-500"></i> Currently <span class="text-white">Unavailable</span>
            </h3>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($outOfStockProducts as $name => $variants)
                    @php
                        $primaryVar = $variants->first();
                        $minPrice = $variants->min('min_price');
                    @endphp
                    
                    {{-- Card only (no modal here) — styled same as available card --}}
                    <div class="bg-transparent rounded-3xl overflow-hidden transition-all duration-300 cursor-pointer border border-white/20 relative h-full flex flex-col"
                         onclick="openProductModal('oos-modal-{{ $primaryVar->id }}')">
                        
                        <!-- Image Container -->
                        <div class="relative aspect-square bg-transparent overflow-hidden flex items-center justify-center border-b border-white/20">
                            <div class="absolute inset-0 z-20 flex items-center justify-center">
                                <span class="bg-red-500/90 text-white text-sm font-bold uppercase tracking-widest py-2 px-6 rounded-full backdrop-blur-sm shadow-xl transform rotate-[-5deg]">Out of Stock</span>
                            </div>
                            <img src="{{ asset($primaryVar->img ?? 'img/logo-white.png') }}" alt="{{ $name }}" class="w-full h-full object-cover filter transition-all duration-500 z-10">
                        </div>

                        <!-- Product Info -->
                        <div class="p-5 flex-1 flex flex-col justify-between bg-transparent transition-colors text-center">
                            <div>
                                <h5 class="text-lg font-black text-white mb-2 transition-colors line-clamp-2 min-h-[3.5rem] flex items-center justify-center">{{ $name }}</h5>
                                <div class="text-amber-500 font-bold text-lg mb-4">
                                    Rp {{ number_format($minPrice, 0, ',', '.') }}
                                </div>
                            </div>
                            <button class="w-full bg-white/5 hover:bg-amber-500 border border-white/10 hover:border-amber-500 text-white font-bold py-3 px-4 rounded-xl flex items-center justify-center gap-2 transition-all duration-300 hover:shadow-lg hover:shadow-amber-500/30">
                                <i class="bi bi-eye"></i>
                                <span>View Details</span>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>

{{-- OOS Modals: placed at ROOT level (outside any transform parent) so position:fixed works correctly --}}
@if(isset($outOfStockProducts) && $outOfStockProducts->count() > 0)
    @foreach($outOfStockProducts as $name => $variants)
        @php
            $primaryVar = $variants->first();
            $minPrice   = $variants->min('min_price');
            $oosFirstSizes = is_array($primaryVar->variant_prices) ? $primaryVar->variant_prices : [];
            $oosHasImages  = is_array($primaryVar->images) && count($primaryVar->images) > 0;
        @endphp
        <div id="oos-modal-{{ $primaryVar->id }}" class="fixed inset-0 z-[100] hidden items-center justify-center pt-20 px-4 pb-4 sm:px-6 sm:pb-6 custom-modal" role="dialog" aria-modal="true">
            
            <!-- Backdrop -->
            <div class="modal-backdrop fixed inset-0 bg-gray-900/60 backdrop-blur-md opacity-0 transition-opacity duration-300 cursor-pointer"
                 onclick="closeProductModal('oos-modal-{{ $primaryVar->id }}')">
            </div>
            
            <!-- Modal Panel -->
            <div class="modal-panel relative w-full max-w-5xl bg-white rounded-[2rem] shadow-[0_20px_60px_rgba(0,0,0,0.5)] overflow-hidden scale-95 opacity-0 transition-all duration-300 max-h-[90vh] flex flex-col">
                
                <div class="flex-1 overflow-y-auto overflow-x-hidden">
                    <div class="flex flex-col lg:flex-row min-h-full">
                        
                        <!-- Left Panel: Image + Description -->
                        <div class="w-full lg:w-1/2 p-6 lg:p-10 flex flex-col gap-8 bg-gray-50 border-b lg:border-b-0 lg:border-r border-gray-100">
                            
                            @if($oosHasImages)
                                <div class="relative w-full group">
                                    <div class="relative w-full aspect-square carousel-container" data-current="0" id="carousel-oos-{{ $primaryVar->id }}">
                                        <div class="overflow-hidden w-full h-full rounded-2xl bg-white shadow-inner">
                                            <div class="carousel-track flex transition-transform duration-500 w-full h-full">
                                                @foreach($primaryVar->images as $idx => $imgPath)
                                                    <div class="w-full h-full flex-shrink-0 flex items-center justify-center p-4 rounded-2xl bg-white">
                                                        <img src="{{ asset($imgPath) }}" class="w-full h-full object-contain drop-shadow-sm" alt="Product Image {{ $idx+1 }}">
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        @if(count($primaryVar->images) > 1)
                                            <button onclick="prevSlide('carousel-oos-{{ $primaryVar->id }}', {{ count($primaryVar->images) }})" class="absolute left-2 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 shadow-md text-gray-800 hover:text-amber-500 flex items-center justify-center transition-all opacity-0 group-hover:opacity-100">
                                                <i class="bi bi-chevron-left text-lg"></i>
                                            </button>
                                            <button onclick="nextSlide('carousel-oos-{{ $primaryVar->id }}', {{ count($primaryVar->images) }})" class="absolute right-2 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 shadow-md text-gray-800 hover:text-amber-500 flex items-center justify-center transition-all opacity-0 group-hover:opacity-100">
                                                <i class="bi bi-chevron-right text-lg"></i>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            @else
                                <div class="w-full aspect-square bg-white rounded-2xl shadow-inner border border-gray-100/50 p-6 flex items-center justify-center">
                                    <img src="{{ asset($primaryVar->img ?? 'img/logo-white.png') }}" alt="{{ $name }}" class="w-full h-full object-contain">
                                </div>
                            @endif

                            <div class="prose prose-sm text-gray-600 font-medium whitespace-pre-wrap">
                                {{ $primaryVar->description }}
                            </div>
                        </div>
                        
                        <!-- Right Panel: Details -->
                        <div class="w-full lg:w-1/2 p-6 lg:p-10 flex flex-col bg-white">
                            
                            <!-- Header / Close -->
                            <div class="flex justify-between items-start mb-4">
                                <h3 class="text-3xl font-black leading-tight mb-2" style="color:#291C11;">{{ $name }}</h3>
                                <button onclick="closeProductModal('oos-modal-{{ $primaryVar->id }}')" class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center text-gray-500 hover:bg-red-50 hover:text-red-500 transition-all focus:outline-none shrink-0">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>

                            <!-- ⚠️ Unavailability Alert -->
                            <div class="flex items-start gap-4 p-5 mb-6 rounded-2xl shadow-lg" style="background-color: #dc2626; box-shadow: 0 10px 25px -5px rgba(220, 38, 38, 0.3);">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5" style="background-color: rgba(255, 255, 255, 0.2);">
                                    <i class="bi bi-exclamation-triangle-fill text-white text-lg"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-white font-black text-base mb-1">Currently Unavailable</p>
                                    <p class="text-sm leading-relaxed font-medium" style="color: #fee2e2;">This product is temporarily out of stock. You can still view the details, but ordering is not available at this time.</p>
                                </div>
                            </div>

                            <!-- Price -->
                            <div class="mb-6">
                                <div class="text-3xl font-bold text-gray-900">
                                    Rp {{ number_format($minPrice, 0, ',', '.') }}
                                </div>
                                <div class="text-xs text-gray-400 mt-2 font-medium tracking-wide">(Price before tax)</div>
                            </div>
                            
                            <div class="space-y-6 flex-1 flex flex-col">
                                <!-- Type Selection (disabled but colored) -->
                                @if($variants->count() > 0)
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-2 uppercase tracking-widest">Select Type</label>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($variants as $idx => $var)
                                            <button type="button" disabled
                                                    class="px-5 py-2 rounded-lg text-sm font-bold opacity-60 cursor-not-allowed {{ $idx === 0 ? 'bg-amber-500 text-white shadow-sm' : 'bg-transparent text-gray-500 border border-gray-300' }}">
                                                {{ $var->variant }}
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                                @endif

                                <!-- Size Selection (disabled but colored) -->
                                @if(count($oosFirstSizes) > 0)
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-2 uppercase tracking-widest">Select Size</label>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($oosFirstSizes as $dSize => $dPrice)
                                            <button type="button" disabled
                                                    class="px-5 py-2 rounded-lg text-sm font-bold opacity-60 cursor-not-allowed {{ $loop->first ? 'bg-amber-500 text-white shadow-sm' : 'bg-transparent text-gray-500 border border-gray-300' }}">
                                                {{ $dSize }}
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                                @endif

                                <!-- Add to Cart (disabled but styled) -->
                                <div class="mt-auto pt-6">
                                    <button type="button" disabled
                                            class="w-full bg-orange-100 text-orange-400 font-bold h-12 rounded-xl text-base tracking-wide flex items-center justify-center gap-2 border border-orange-200 cursor-not-allowed">
                                        <i class="bi bi-slash-circle"></i> Out of Stock
                                    </button>
                                    <p class="text-center text-xs text-gray-400 mt-2">Restocking in progress. Check back soon.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endif

<!-- Animation Logic & Custom Modal/Carousel Scripts -->
<style>
    .animate-on-scroll { opacity: 0; transform: translateY(20px); transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1); }
    .animate-on-scroll.visible { opacity: 1; transform: translateY(0); }
    .fade-up { transform: translateY(30px); }
    .fade-up.visible { transform: translateY(0); }
    
    .animate-fade-up-load {
        animation: fadeUpLoad 0.8s cubic-bezier(0.4, 0, 0.2, 1) forwards;
    }
    @keyframes fadeUpLoad {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    /* Input number hide arrows */
    input[type=number]::-webkit-inner-spin-button, 
    input[type=number]::-webkit-outer-spin-button { 
        -webkit-appearance: none; 
        margin: 0; 
    }
</style>

<script>
    // --- MODAL LOGIC ---
    function openProductModal(modalId) {
        const modal = document.getElementById(modalId);
        if(!modal) return;
        
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        
        // Disable body scroll
        document.body.style.overflow = 'hidden';
        
        // Trigger animations next frame
        requestAnimationFrame(() => {
            const backdrop = modal.querySelector('.modal-backdrop');
            const panel = modal.querySelector('.modal-panel');
            const navbar = document.getElementById('navbar');
            
            if(backdrop) {
                backdrop.classList.remove('opacity-0');
                backdrop.classList.add('opacity-100');
            }
            if(panel) {
                panel.classList.remove('opacity-0', 'scale-95');
                panel.classList.add('opacity-100', 'scale-100');
            }
            if(navbar) {
                navbar.style.filter = 'blur(8px)';
                navbar.style.transition = 'filter 0.3s ease';
            }
        });
    }

    function closeProductModal(modalId) {
        const modal = document.getElementById(modalId);
        if(!modal) return;
        
        const backdrop = modal.querySelector('.modal-backdrop');
        const panel = modal.querySelector('.modal-panel');
        const navbar = document.getElementById('navbar');
        
        if(backdrop) {
            backdrop.classList.remove('opacity-100');
            backdrop.classList.add('opacity-0');
        }
        if(panel) {
            panel.classList.remove('opacity-100', 'scale-100');
            panel.classList.add('opacity-0', 'scale-95');
        }
        if(navbar) {
            navbar.style.filter = '';
        }
        
        // Enable body scroll
        document.body.style.overflow = '';
        
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }, 300); // Wait for transition
    }

    // Escape key listener
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            const openModals = document.querySelectorAll('.custom-modal:not(.hidden)');
            openModals.forEach(modal => {
                closeProductModal(modal.id);
            });
        }
    });

    // --- CAROUSEL LOGIC ---
    function updateCarouselTrack(containerId, index, totalSlides) {
        const container = document.getElementById(containerId);
        if(!container) return;
        
        const track = container.querySelector('.carousel-track');
        if(!track) return;
        
        container.dataset.current = index;
        track.style.transform = `translateX(-${index * 100}%)`;
        
        // Update dots
        const dots = container.querySelectorAll('.carousel-dot');
        dots.forEach((dot, i) => {
            if (i === index) {
                dot.classList.remove('bg-gray-300');
                dot.classList.add('bg-amber-500', 'w-4');
            } else {
                dot.classList.add('bg-gray-300');
                dot.classList.remove('bg-amber-500', 'w-4');
            }
        });
    }

    function nextSlide(containerId, totalSlides) {
        const container = document.getElementById(containerId);
        if(!container) return;
        let current = parseInt(container.dataset.current || 0);
        current = (current + 1) % totalSlides;
        updateCarouselTrack(containerId, current, totalSlides);
    }

    function prevSlide(containerId, totalSlides) {
        const container = document.getElementById(containerId);
        if(!container) return;
        let current = parseInt(container.dataset.current || 0);
        current = (current - 1 + totalSlides) % totalSlides;
        updateCarouselTrack(containerId, current, totalSlides);
    }

    function goToSlide(containerId, index) {
        const container = document.getElementById(containerId);
        if(!container) return;
        updateCarouselTrack(containerId, index, null);
    }

    // --- TYPE SELECTION LOGIC ---
    function selectType(productId, btnElement, typeName) {
        const group = document.getElementById(`type-group-${productId}`);
        const buttons = group.querySelectorAll('.type-btn');
        buttons.forEach(btn => {
            btn.classList.add('bg-transparent', 'text-gray-500', 'border-gray-300');
            btn.classList.remove('shadow-sm', 'border-[#F5A00F]');
            btn.removeAttribute('style');
        });
        
        btnElement.classList.remove('bg-transparent', 'text-gray-500', 'border-gray-300');
        btnElement.classList.add('shadow-sm', 'border-[#F5A00F]');
        btnElement.setAttribute('style', 'background-color: #F5A00F; border: 1px solid #F5A00F; color: #ffffff;');
        
        document.getElementById(`selected-type-${productId}`).value = typeName;
        
        // Render variant sizes for this type
        const typesDataInput = document.getElementById(`types-data-${productId}`);
        if(typesDataInput) {
            try {
                const typesData = JSON.parse(typesDataInput.value);
                const typeInfo = typesData[typeName];
                if(typeInfo) {
                    const variantGroup = document.getElementById(`variant-group-${productId}`);
                    variantGroup.innerHTML = '';
                    
                    let firstAvailableSize = null;
                    let firstAvailablePrice = 0;
                    let firstSizeName = '';
                    
                    let idx = 0;
                    for(const [sizeName, price] of Object.entries(typeInfo.prices)) {
                        const sizeLower = sizeName.toLowerCase();
                        let grams = 0;
                        if(sizeLower.includes('kg')) {
                            grams = parseFloat(sizeLower.replace('kg', '')) * 1000;
                        } else if(sizeLower.includes('gr') || sizeLower.includes('g')) {
                            grams = parseFloat(sizeLower.replace(/[^0-9.]/g, ''));
                        }
                        
                        const isAvailable = typeInfo.qty >= grams;
                        
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = `variant-btn px-5 py-2 rounded-lg text-sm font-bold transition-all`;
                        
                        if(!isAvailable) {
                            btn.className += ` opacity-50 cursor-not-allowed bg-gray-100 text-gray-400 border-gray-200`;
                            btn.disabled = true;
                        } else {
                            if(firstAvailableSize === null) {
                                firstAvailableSize = btn;
                                firstAvailablePrice = price;
                                firstSizeName = sizeName;
                            }
                            btn.className += ` bg-transparent text-gray-500 hover:bg-gray-50 border-gray-300`;
                        }
                        
                        btn.dataset.id = typeInfo.id;
                        btn.dataset.price = price;
                        btn.dataset.variant = sizeName;
                        btn.innerText = sizeName;
                        
                        btn.onclick = function() {
                            selectVariant(productId, this, typeInfo.id, price, sizeName);
                        };
                        
                        variantGroup.appendChild(btn);
                        idx++;
                    }
                    
                    if(firstAvailableSize) {
                        selectVariant(productId, firstAvailableSize, typeInfo.id, firstAvailablePrice, firstSizeName);
                    }
                    
                    // Update main variant button prices JSON
                    const btnAdd = document.getElementById(`btn-add-${productId}`);
                    if(btnAdd) {
                        const formattedPrices = {};
                        for (const [sizeName, p] of Object.entries(typeInfo.prices)) {
                            formattedPrices[`${typeName} - ${sizeName}`] = p;
                        }
                        btnAdd.dataset.variantPrices = JSON.stringify(formattedPrices);
                    }
                }
            } catch (e) {
                console.error("Error parsing types data", e);
            }
        }
        
        updateAddButton(productId);
    }

    // --- VARIANT SELECTION LOGIC ---
    function selectVariant(productId, btnElement, variantId, variantPrice, variantName) {
        const group = document.getElementById(`variant-group-${productId}`);
        const buttons = group.querySelectorAll('.variant-btn');
        buttons.forEach(btn => {
            btn.classList.add('bg-transparent', 'text-gray-500', 'border-gray-300');
            btn.classList.remove('shadow-sm', 'border-[#F5A00F]');
            btn.removeAttribute('style');
        });
        
        btnElement.classList.remove('bg-transparent', 'text-gray-500', 'border-gray-300');
        btnElement.classList.add('shadow-sm', 'border-[#F5A00F]');
        btnElement.setAttribute('style', 'background-color: #F5A00F; border: 1px solid #F5A00F; color: #ffffff;');
        
        // Update Price Display
        const priceDisplay = document.getElementById(`price-display-${productId}`);
        if(priceDisplay) {
            priceDisplay.innerText = "Rp " + new Intl.NumberFormat('id-ID').format(variantPrice);
        }
        
        // Update hidden fields
        const modal = document.getElementById(`modal-${productId}`);
        const priceCurrent = modal.querySelector('.price-current');
        if(priceCurrent) {
            priceCurrent.innerText = "Rp " + variantPrice; 
        }

        // Update Stock Display & Max Qty
        const typeName = document.getElementById(`selected-type-${productId}`).value;
        const typesDataInput = document.getElementById(`types-data-${productId}`);
        if (typesDataInput) {
            try {
                const typesData = JSON.parse(typesDataInput.value);
                const typeInfo = typesData[typeName];
                
                if(typeInfo) {
                    const sizeLower = variantName.toLowerCase();
                    let grams = 0;
                    if(sizeLower.includes('kg')) {
                        grams = parseFloat(sizeLower.replace('kg', '')) * 1000;
                    } else if(sizeLower.includes('gr') || sizeLower.includes('g')) {
                        grams = parseFloat(sizeLower.replace(/[^0-9.]/g, ''));
                    }
                    
                    const stockInUnits = grams > 0 ? Math.floor(typeInfo.qty / grams) : 0;
                    const stockKg = Math.floor(typeInfo.qty / 1000);
                    const stockDisplay = document.getElementById(`stock-display-${productId}`);
                    if(stockDisplay) {
                        stockDisplay.querySelector('span').innerText = `Stock: ${stockKg} kg available (${stockInUnits} units)`;
                    }
                    
                    // Set max quantity
                    const qtyInput = modal.querySelector('.modal-qty');
                    if(qtyInput) {
                        qtyInput.dataset.max = stockInUnits;
                        if(parseInt(qtyInput.value) > stockInUnits) {
                            qtyInput.value = stockInUnits > 0 ? 1 : 0;
                        }
                    }
                }
            } catch (e) {
                console.error("Error updating stock display", e);
            }
        }
        
        document.getElementById(`selected-size-${productId}`).value = variantName;
        
        const btnAdd = document.getElementById(`btn-add-${productId}`);
        if(btnAdd) {
            btnAdd.dataset.id = variantId;
        }
        updateAddButton(productId);
    }
    
    function updateAddButton(productId) {
        const type = document.getElementById(`selected-type-${productId}`).value;
        const size = document.getElementById(`selected-size-${productId}`).value;
        const btnAdd = document.getElementById(`btn-add-${productId}`);
        if(btnAdd) {
            btnAdd.dataset.variant = `${type} - ${size}`;
        }
    }
</script>

@endsection