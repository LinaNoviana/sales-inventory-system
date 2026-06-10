@extends('layouts.sales')

@section('content')

<!-- Header Section -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <h4 class="fw-bold text-dark mb-1">Product Catalog</h4>
        <small class="text-muted">Browse products details and variants.</small>
    </div>

    <form action="" method="GET" class="d-flex w-100 flex-column flex-md-row gap-2" style="max-width: 600px;">
        <div class="input-group">
            <span class="input-group-text bg-white border-end-0 text-muted ps-3"><i class="bi bi-search"></i></span>
            <input type="text" name="search" value="{{ request('search') }}" class="form-control border-start-0 ps-0" placeholder="Search product...">
        </div>
        
        <select name="filter" class="form-select w-auto" onchange="this.form.submit()">
            <option value="">All Availability</option>
            <option value="available" {{ request('filter') == 'available' ? 'selected' : '' }}>Available</option>
            <option value="not_available" {{ request('filter') == 'not_available' ? 'selected' : '' }}>Not Available</option>
        </select>
        
        <select name="sort" class="form-select w-auto" onchange="this.form.submit()">
            <option value="">Sort By</option>
            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Highest Price</option>
            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Lowest Price</option>
            <option value="a_z" {{ request('sort') == 'a_z' ? 'selected' : '' }}>A - Z</option>
            <option value="z_a" {{ request('sort') == 'z_a' ? 'selected' : '' }}>Z - A</option>
        </select>

        <button class="btn btn-primary fw-bold px-3 d-none d-md-block" type="submit">Search</button>
    </form>
</div>

<!-- Product Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="auto-update-grid">
    @forelse($products as $name => $variants)
        @php
            $primaryVar = $variants->first();
            $minPrice = $variants->min('min_price');
            $maxPrice = $variants->max('max_price');
        @endphp
        
        <div class="animate-fade-up-load">
            <div class="bg-white rounded-3xl overflow-hidden transition-all duration-300 cursor-pointer border border-gray-100 shadow-sm hover:shadow-xl relative h-full flex flex-col" 
                 data-bs-toggle="modal" data-bs-target="#modal-{{ $primaryVar->product_id }}">
                
                <!-- Image Container -->
                <div class="relative aspect-square bg-gray-50 overflow-hidden flex items-center justify-center border-b border-gray-50">
                    <img src="{{ asset($primaryVar->img ?? 'img/logo-white.png') }}" alt="{{ $name }}" class="w-full h-full object-cover transition-all duration-500">
                </div>

                <!-- Product Info -->
                <div class="px-4 py-5 flex-1 flex flex-col justify-between bg-white text-center">
                    <div>
                        <div class="mb-2 min-h-[2.8rem] flex items-center justify-center w-full px-1">
                            <h5 class="text-[0.85rem] leading-snug font-black text-gray-900 line-clamp-2 m-0">{{ $name }}</h5>
                        </div>
                        <div class="text-amber-600 font-bold text-lg mb-4 min-h-[3.5rem] flex items-center justify-center text-center leading-tight">
                            @if($minPrice == $maxPrice)
                                <span>Rp {{ number_format($minPrice, 0, ',', '.') }}</span>
                            @else
                                <span>Rp {{ number_format($minPrice, 0, ',', '.') }} &ndash;<br>Rp {{ number_format($maxPrice, 0, ',', '.') }}</span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="w-full bg-gray-50 text-gray-600 font-bold py-2.5 px-4 rounded-xl flex items-center justify-center gap-2 border border-gray-100 transition-colors hover:bg-gray-100">
                        <span>View Details</span>
                        <i class="bi bi-arrow-right text-sm"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Custom Modal for {{ $name }} (Using Bootstrap Modal Structure for Reliability) -->
        <div class="modal fade" id="modal-{{ $primaryVar->product_id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content border-0 overflow-hidden" style="border-radius: 2rem; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
                    <div class="modal-body p-0">
                        <div class="flex flex-col lg:flex-row min-h-full bg-white">
                            
                            <!-- Left Panel: Image Gallery + Description -->
                            <div class="w-full lg:w-1/2 p-6 lg:p-10 flex flex-col gap-8 bg-gray-50 border-b lg:border-b-0 lg:border-r border-gray-100">
                                <!-- Carousel Structure -->
                                <div class="relative w-full group mx-auto" style="max-width: 400px;">
                                    @php $images = is_array($primaryVar->images) ? $primaryVar->images : []; @endphp
                                    @if(count($images) > 0)
                                        <div class="relative w-full aspect-square carousel-container" data-current="0" id="carousel-{{ $primaryVar->product_id }}">
                                            <div class="overflow-hidden w-full h-full rounded-2xl bg-white shadow-inner relative">
                                                <div class="carousel-track flex transition-transform duration-500 w-full h-full">
                                                    @foreach($images as $idx => $imgPath)
                                                        <div class="w-full h-full flex-shrink-0 flex items-center justify-center p-4">
                                                            <img src="{{ asset($imgPath) }}" class="w-full h-full object-contain" alt="Product Image {{ $idx+1 }}">
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                            @if(count($images) > 1)
                                                <button onclick="prevSlide('carousel-{{ $primaryVar->product_id }}', {{ count($images) }})" class="absolute left-2 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 shadow-md text-gray-800 hover:text-amber-500 flex items-center justify-center transition-all opacity-0 group-hover:opacity-100 border-0">
                                                    <i class="bi bi-chevron-left text-lg"></i>
                                                </button>
                                                <button onclick="nextSlide('carousel-{{ $primaryVar->product_id }}', {{ count($images) }})" class="absolute right-2 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 shadow-md text-gray-800 hover:text-amber-500 flex items-center justify-center transition-all opacity-0 group-hover:opacity-100 border-0">
                                                    <i class="bi bi-chevron-right text-lg"></i>
                                                </button>
                                            @endif
                                        </div>
                                    @else
                                        <div class="w-full aspect-square bg-white rounded-2xl shadow-inner border border-gray-100/50 p-6 flex items-center justify-center">
                                            <img src="{{ asset($primaryVar->img ?? 'img/logo-white.png') }}" class="w-full h-full object-contain">
                                        </div>
                                    @endif
                                </div>

                                <div class="prose prose-sm text-gray-600 font-medium whitespace-pre-wrap px-2">
                                    {{ $primaryVar->description }}
                                </div>
                            </div>
                            
                            <!-- Right Panel: Details -->
                            <div class="w-full lg:w-1/2 p-6 lg:p-10 flex flex-col bg-white">
                                <div class="flex justify-between items-start mb-4">
                                    <h3 class="text-3xl font-black leading-tight mb-2 text-dark">{{ $name }}</h3>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                @php
                                    $typesData = [];
                                    foreach($variants as $v) {
                                        $typesData[$v->variant] = [
                                            'prices' => is_array($v->variant_prices) ? $v->variant_prices : []
                                        ];
                                    }
                                    $firstType = $primaryVar->variant;
                                    $firstSizes = is_array($primaryVar->variant_prices) ? $primaryVar->variant_prices : [];
                                    $firstPrice = count($firstSizes) > 0 ? reset($firstSizes) : 0;
                                @endphp

                                <div class="mb-8">
                                    <div class="text-3xl font-bold text-gray-900" id="price-display-{{ $primaryVar->product_id }}">
                                        @if($minPrice == $maxPrice)
                                            Rp {{ number_format($minPrice, 0, ',', '.') }}
                                        @else
                                            Rp {{ number_format($minPrice, 0, ',', '.') }} – {{ number_format($maxPrice, 0, ',', '.') }}
                                        @endif
                                    </div>
                                    <div class="text-xs text-gray-400 mt-2 font-medium tracking-wide">(Price Range)</div>
                                </div>

                                <div class="space-y-6 flex-1 flex flex-col">
                                    <input type="hidden" id="types-data-{{$primaryVar->product_id}}" value='@json($typesData)'>
                                    
                                    <!-- Type Selection -->
                                    <div>
                                        <label class="block text-xs font-bold text-gray-700 mb-2 uppercase tracking-widest">Select Type</label>
                                        <div class="flex flex-wrap gap-2" id="type-group-{{ $primaryVar->product_id }}">
                                            @foreach($variants as $idx => $var)
                                                <button type="button" 
                                                        class="type-btn px-5 py-2 rounded-lg text-sm font-bold transition-all {{ $idx === 0 ? 'bg-amber-500 text-white shadow-sm' : 'bg-transparent text-gray-500 border border-gray-300 hover:bg-gray-50' }}" 
                                                        onclick="selectTypeSales('{{ $primaryVar->product_id }}', this, '{{ $var->variant }}')">
                                                    {{ $var->variant }}
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>

                                    <!-- Size Selection -->
                                    <div>
                                        <label class="block text-xs font-bold text-gray-700 mb-2 uppercase tracking-widest">Select Size</label>
                                        <div class="flex flex-wrap gap-2" id="variant-group-{{ $primaryVar->product_id }}">
                                            @foreach($firstSizes as $sizeName => $price)
                                                <button type="button" 
                                                        class="variant-btn px-5 py-2 rounded-lg text-sm font-bold transition-all {{ $loop->first ? 'bg-amber-500 text-white shadow-sm' : 'bg-transparent text-gray-500 border border-gray-300 hover:bg-gray-50' }}"
                                                        onclick="selectVariantSales('{{ $primaryVar->product_id }}', this, {{ $price }})">
                                                    {{ $sizeName }}
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="mt-auto pt-8">
                                        <button type="button" data-bs-dismiss="modal" class="w-full bg-dark text-white font-bold h-12 rounded-xl text-base tracking-wide shadow-md hover:bg-gray-800 transition-all flex items-center justify-center gap-2 border-0">
                                            Close Details
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full py-20 text-center">
            <div class="w-24 h-24 mx-auto bg-gray-100 rounded-full flex items-center justify-center text-5xl text-gray-400 mb-6 border border-gray-200">
                <i class="bi bi-box"></i>
            </div>
            <h5 class="text-2xl font-bold text-gray-400 mb-2">No Products Found</h5>
            <p class="text-gray-400">Try adjusting your filters or search criteria.</p>
        </div>
    @endforelse
</div>

<style>
    .animate-fade-up-load { animation: fadeUpLoad 0.8s cubic-bezier(0.4, 0, 0.2, 1) forwards; }
    @keyframes fadeUpLoad { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e5e7eb; border-radius: 10px; }
    
    /* Enforce line clamping for product names */
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;  
        overflow: hidden;
    }

    /* Bootstrap Modal Adjustments */
    .modal-backdrop.show { opacity: 0.6 !important; background-color: #111827 !important; backdrop-filter: blur(4px); }
    .modal-xl { max-width: 1140px; }
</style>

@endsection

@section('scripts')
<script>
    // --- CAROUSEL LOGIC ---
    function updateCarousel(containerId, index) {
        const container = document.getElementById(containerId);
        if(!container) return;
        const track = container.querySelector('.carousel-track');
        if(track) track.style.transform = `translateX(-${index * 100}%)`;
        container.dataset.current = index;
    }
    function nextSlide(id, total) { const c = document.getElementById(id); let cur = (parseInt(c.dataset.current)+1)%total; updateCarousel(id, cur); }
    function prevSlide(id, total) { const c = document.getElementById(id); let cur = (parseInt(c.dataset.current)-1+total)%total; updateCarousel(id, cur); }

    // --- SELECTION LOGIC ---
    function selectTypeSales(productId, btn, typeName) {
        const group = document.getElementById(`type-group-${productId}`);
        group.querySelectorAll('.type-btn').forEach(b => {
            b.className = "type-btn px-5 py-2 rounded-lg text-sm font-bold transition-all bg-transparent text-gray-500 border border-gray-300 hover:bg-gray-50";
        });
        btn.className = "type-btn px-5 py-2 rounded-lg text-sm font-bold transition-all bg-amber-500 text-white shadow-sm";
        
        const typesData = JSON.parse(document.getElementById(`types-data-${productId}`).value);
        const typeInfo = typesData[typeName];
        if(typeInfo) {
            const variantGroup = document.getElementById(`variant-group-${productId}`);
            variantGroup.innerHTML = '';
            Object.entries(typeInfo.prices).forEach(([size, price], idx) => {
                const b = document.createElement('button');
                b.className = `variant-btn px-5 py-2 rounded-lg text-sm font-bold transition-all ${idx === 0 ? 'bg-amber-500 text-white shadow-sm' : 'bg-transparent text-gray-500 border border-gray-300 hover:bg-gray-50'}`;
                b.innerText = size;
                b.onclick = () => selectVariantSales(productId, b, price);
                variantGroup.appendChild(b);
                
                if (idx === 0) {
                    document.getElementById(`price-display-${productId}`).innerText = "Rp " + new Intl.NumberFormat('id-ID').format(price);
                }
            });
        }
    }

    function selectVariantSales(productId, btn, price) {
        const group = document.getElementById(`variant-group-${productId}`);
        group.querySelectorAll('.variant-btn').forEach(b => {
            b.className = "variant-btn px-5 py-2 rounded-lg text-sm font-bold transition-all bg-transparent text-gray-500 border border-gray-300 hover:bg-gray-50";
        });
        btn.className = "variant-btn px-5 py-2 rounded-lg text-sm font-bold transition-all bg-amber-500 text-white shadow-sm";
        document.getElementById(`price-display-${productId}`).innerText = "Rp " + new Intl.NumberFormat('id-ID').format(price);
    }

    // Auto Refresh Logic
    if (typeof initAutoRefresh === 'function') {
        initAutoRefresh(['#auto-update-grid'], 15000);
    }
</script>
@endsection