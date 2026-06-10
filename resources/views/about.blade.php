@extends('layouts.main')

@section('content')

<!-- Hero Section -->
<section class="relative min-h-[60vh] flex items-center justify-center pt-20 overflow-hidden bg-[#291c11]">
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('img/coffee.png') }}" class="w-full h-full object-cover object-center scale-105 transform origin-center opacity-80" alt="Background">
        <div class="absolute inset-0 bg-gradient-to-b from-[#291c11]/90 via-[#291c11]/70 to-[#291c11]"></div>
    </div>
    
    <div class="relative z-10 container mx-auto px-4 text-center">
        <span class="inline-block text-amber-500 font-black tracking-[0.2em] uppercase text-xs md:text-sm mb-4 animate-on-scroll fade-up bg-amber-500/10 px-4 py-1.5 rounded-full border border-amber-500/20 backdrop-blur-sm">
            About Our Company
        </span>
        <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold text-white mb-6 leading-tight animate-on-scroll fade-up delay-100">
            Bridging Indonesia <br> 
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 to-orange-500">to the World</span>
        </h1>
        <p class="text-white max-w-2xl mx-auto text-base sm:text-lg leading-relaxed font-medium animate-on-scroll fade-up delay-200">
            PT. Archipelago Jaya Nusantara is a premier export company dedicated to sourcing and delivering the finest Indonesian commodities to the global market.
        </p>
    </div>
</section>

<!-- Our Story Section -->
<section class="py-24 bg-[#291c11] relative overflow-hidden">
    <!-- Decorative Blob -->
    <div class="absolute top-0 left-0 w-96 h-96 bg-amber-900/10 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            
            <div class="relative animate-on-scroll slide-right group hidden md:block">
                <div class="animate-float">
                    <div class="absolute -top-4 -left-4 w-24 h-24 border-t-4 border-l-4 border-amber-500 z-0 transition-transform group-hover:-translate-x-2 group-hover:-translate-y-2"></div>
                    <div class="relative z-10 rounded-3xl overflow-hidden shadow-2xl border border-white/10">
                        <img src="{{ asset('img/Coffee Plantation.png') }}" class="w-full h-auto object-cover transform scale-[1.02] group-hover:scale-105 transition-transform duration-700" alt="Coffee Plantation">
                        <div class="absolute inset-0 bg-gradient-to-tr from-[#291c11]/60 to-transparent"></div>
                    </div>
                    <div class="absolute -bottom-4 -right-4 w-24 h-24 border-b-4 border-r-4 border-amber-500 z-0 transition-transform group-hover:translate-x-2 group-hover:translate-y-2"></div>
                </div>
            </div>
            
            <div class="space-y-6 animate-on-scroll slide-left">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-white leading-tight">
                    Our Journey & <br class="hidden sm:block"> <span class="text-amber-500">Heritage</span>
                </h2>
                
                <p class="text-white text-lg leading-relaxed">
                    Founded with a passion for Indonesia's rich agricultural heritage, <strong class="text-gray-200">PT. Archipelago Jaya Nusantara</strong> started as a bridge between local farmers in the highlands of Sumatra and Sulawesi with coffee connoisseurs worldwide.
                </p>
                <p class="text-white text-lg leading-relaxed">
                    We believe that every bean tells a story. From the volcanic soil where it grows to the hands that carefully pick it, our mission is to ensure that story reaches your cup with integrity, quality, and sustainability at the forefront.
                </p>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mt-10 pt-8 border-t border-gray-800">
                    <div class="flex items-center gap-4 group">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-amber-500/20 to-orange-500/20 flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform duration-300 border border-amber-500/20">
                            <i class="bi bi-patch-check-fill text-2xl text-amber-500"></i>
                        </div>
                        <div>
                            <h6 class="text-white font-bold text-base mb-1">Certified</h6>
                            <p class="text-white text-xs font-semibold uppercase tracking-wider">Global Standards</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4 group">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-amber-500/20 to-orange-500/20 flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform duration-300 border border-amber-500/20">
                            <i class="bi bi-globe-americas text-2xl text-amber-500"></i>
                        </div>
                        <div>
                            <h6 class="text-white font-bold text-base mb-1">Worldwide</h6>
                            <p class="text-white text-xs font-semibold uppercase tracking-wider">Shipping Coverage</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Core Values Section -->
<section class="py-24 bg-[#291c11] relative border-t border-b border-white/5">
    <!-- Pattern Overlay -->
    <div class="absolute inset-0 opacity-[0.03] pointer-events-none" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <div class="text-center mb-20 animate-on-scroll fade-up">
            <span class="inline-block text-orange-500 font-bold tracking-[0.2em] uppercase text-xs mb-3 bg-orange-500/10 px-3 py-1 rounded border border-orange-500/20">Core Values</span>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white">What Drives Us</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Value 1 -->
            <div class="bg-[#291c11] p-8 sm:p-10 rounded-3xl border border-white/5 text-center group hover:-translate-y-3 hover:bg-gradient-to-br hover:from-[#291c11] hover:to-[#2a1d11] transition-all duration-300 animate-on-scroll fade-up delay-0 shadow-lg hover:shadow-2xl hover:border-amber-500/30 hover:shadow-amber-900/20 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-amber-500/5 rounded-bl-[100px] -mr-8 -mt-8 transition-transform group-hover:scale-110"></div>
                <div class="w-20 h-20 mx-auto rounded-full bg-amber-500/10 text-amber-500 flex items-center justify-center mb-8 text-4xl group-hover:bg-amber-500 group-hover:text-white group-hover:scale-110 transition-all duration-300 shadow-inner relative z-10">
                    <i class="bi bi-gem"></i>
                </div>
                <h4 class="text-xl font-bold text-white mb-4 relative z-10">Premium Quality</h4>
                <p class="text-white leading-relaxed font-medium relative z-10">
                    We implement strict quality control from harvest to packaging, ensuring only Grade 1 beans make it to our shipment.
                </p>
            </div>

            <!-- Value 2 -->
            <div class="bg-gradient-to-br from-[#2a1d11] to-[#291c11] p-8 sm:p-10 rounded-3xl border border-amber-500/30 text-center group hover:-translate-y-3 hover:border-amber-500 transition-all duration-300 animate-on-scroll fade-up delay-100 shadow-2xl shadow-amber-900/20 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-amber-500/10 rounded-bl-[100px] -mr-8 -mt-8 transition-transform group-hover:scale-110"></div>
                <div class="w-20 h-20 mx-auto rounded-full bg-amber-500 text-white flex items-center justify-center mb-8 text-4xl group-hover:scale-110 transition-transform duration-300 shadow-[0_0_30px_rgba(245,158,11,0.3)] relative z-10">
                    <i class="bi bi-people-fill"></i>
                </div>
                <h4 class="text-xl font-bold text-white mb-4 relative z-10">Farmer Partnership</h4>
                <p class="text-white leading-relaxed font-medium relative z-10">
                    Empowering local communities by providing fair trade prices and education on sustainable farming practices.
                </p>
            </div>

            <!-- Value 3 -->
            <div class="bg-[#291c11] p-8 sm:p-10 rounded-3xl border border-white/5 text-center group hover:-translate-y-3 hover:bg-gradient-to-br hover:from-[#291c11] hover:to-[#2a1d11] transition-all duration-300 animate-on-scroll fade-up delay-200 shadow-lg hover:shadow-2xl hover:border-orange-500/30 hover:shadow-orange-900/20 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-orange-500/5 rounded-bl-[100px] -mr-8 -mt-8 transition-transform group-hover:scale-110"></div>
                <div class="w-20 h-20 mx-auto rounded-full bg-orange-500/10 text-orange-500 flex items-center justify-center mb-8 text-4xl group-hover:bg-orange-500 group-hover:text-white group-hover:scale-110 transition-all duration-300 shadow-inner relative z-10">
                    <i class="bi bi-box-seam-fill"></i>
                </div>
                <h4 class="text-xl font-bold text-white mb-4 relative z-10">Global Logistics</h4>
                <p class="text-white leading-relaxed font-medium relative z-10">
                    Reliable shipping network ensuring freshness and timely delivery to partners across Asia, Europe, and America.
                </p>
            </div>
        </div>

    </div>
</section>

<!-- Call To Action -->
<section class="relative py-32 text-center bg-[#291c11]">
    <div class="absolute inset-0 z-0">
        <!-- <img src="https://images.unsplash.com/photo-1611162458324-a2286692561e?q=80&w=1920" class="w-full h-full object-cover opacity-30 mix-blend-overlay" alt="Background"> -->
        <div class="absolute inset-0 bg-gradient-to-t from-[#291c11] via-[#291c11]/90 to-[#291c11]/40"></div>
    </div>
    
    <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl sm:text-5xl font-extrabold text-white mb-6 leading-tight animate-on-scroll fade-up">
            Ready to Experience the <br class="hidden sm:block"> <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 to-orange-500">Finest Coffee?</span>
        </h2>
        <p class="text-white text-lg mb-12 max-w-2xl mx-auto leading-relaxed animate-on-scroll fade-up delay-100">
            Whether you are a local cafe or a global distributor, we have the capacity and quality craftsmanship to meet your exact specifications.
        </p>
        
        <div class="flex flex-col sm:flex-row justify-center items-center gap-5 animate-on-scroll fade-up delay-200">
            <a href="/shop" class="w-full sm:w-auto px-10 py-4 bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-400 hover:to-orange-500 text-white rounded-full font-bold tracking-wide shadow-xl shadow-orange-600/20 hover:shadow-orange-600/40 hover:-translate-y-1 transition-all duration-300 flex items-center justify-center gap-2">
                <i class="bi bi-cart3"></i> Browse Catalog
            </a>
            <a href="/contact" class="w-full sm:w-auto px-10 py-4 bg-white/5 hover:bg-white/10 text-white border border-white/10 rounded-full font-bold tracking-wide backdrop-blur-sm hover:-translate-y-1 hover:border-white/30 transition-all duration-300 flex items-center justify-center gap-2">
                <i class="bi bi-envelope"></i> Contact Us
            </a>
        </div>
    </div>
</section>

<!-- Animation Logic definition fallback -->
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
    .fade-up { transform: translateY(40px); }
    .fade-up.visible { transform: translateY(0); }
    .slide-left { transform: translateX(-40px); }
    .slide-left.visible { transform: translateX(0); }
    .slide-right { transform: translateX(40px); }
    .slide-right.visible { transform: translateX(0); }
    
    .delay-0 { transition-delay: 0ms; }
    .delay-100 { transition-delay: 100ms; }
    .delay-200 { transition-delay: 200ms; }
    .delay-300 { transition-delay: 300ms; }
</style>

@endsection