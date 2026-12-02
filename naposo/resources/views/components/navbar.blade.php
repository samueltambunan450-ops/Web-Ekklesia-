<nav x-data="{ open: false, scrolled: false }" 
     @scroll.window="scrolled = window.pageYOffset > 50"
     :class="scrolled ? 'shadow-lg bg-white/95 backdrop-blur-md' : 'shadow-sm bg-white'"
     class="fixed w-full top-0 z-50 transition-all duration-300">
    <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-blue-bright via-cyan-bright to-blue-bright"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
                <div class="relative">
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-bright to-cyan-bright rounded-xl blur-md opacity-0 group-hover:opacity-50 transition-opacity duration-300"></div>
                    <div class="relative w-14 h-14 bg-white rounded-xl flex items-center justify-center transition-all duration-300 group-hover:scale-110 group-hover:rotate-3 shadow-lg p-1">
                        <img src="{{ asset('logo-ekklesia.svg') }}" alt="Logo Naposo Ekklesia" class="w-full h-full object-contain">
                    </div>
                </div>
                <div class="flex flex-col">
                    <span class="font-extrabold text-xl text-navy transition-colors group-hover:text-blue-bright leading-tight">Naposo Ekklesia</span>
                    <span class="text-xs text-gray-500 font-medium">HKBP Mahanaim</span>
                </div>
            </a>
            
            <!-- Desktop Menu -->
            <div class="hidden xl:flex items-center space-x-1 rounded-full border border-blue-100/80 bg-blue-50/50 p-1 shadow-inner shadow-blue-900/5">
                <a href="{{ route('home') }}" class="relative text-gray-700 hover:text-navy px-3 py-2 rounded-full font-semibold transition-all duration-200 group hover:-translate-y-0.5 {{ request()->routeIs('home') ? 'text-navy bg-white shadow-sm' : '' }}">
                    <span class="relative z-10">Beranda</span>
                    <div class="absolute inset-0 bg-white rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-200"></div>
                    @if(request()->routeIs('home'))
                    <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-5 h-1 bg-gradient-to-r from-blue-bright to-cyan-bright rounded-full"></div>
                    @endif
                </a>
                <a href="{{ route('about') }}" class="relative text-gray-700 hover:text-navy px-3 py-2 rounded-full font-semibold transition-all duration-200 group hover:-translate-y-0.5 {{ request()->routeIs('about') ? 'text-navy bg-white shadow-sm' : '' }}">
                    <span class="relative z-10">Tentang Kami</span>
                    <div class="absolute inset-0 bg-white rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-200"></div>
                    @if(request()->routeIs('about'))
                    <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-5 h-1 bg-gradient-to-r from-blue-bright to-cyan-bright rounded-full"></div>
                    @endif
                </a>
                <a href="{{ route('activities') }}" class="relative text-gray-700 hover:text-navy px-3 py-2 rounded-full font-semibold transition-all duration-200 group hover:-translate-y-0.5 {{ (request()->routeIs('activities') || request()->routeIs('activity.show')) ? 'text-navy bg-white shadow-sm' : '' }}">
                    <span class="relative z-10">Kegiatan</span>
                    <div class="absolute inset-0 bg-white rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-200"></div>
                    @if(request()->routeIs('activities') || request()->routeIs('activity.show'))
                    <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-5 h-1 bg-gradient-to-r from-blue-bright to-cyan-bright rounded-full"></div>
                    @endif
                </a>
                <a href="{{ route('home') }}#kalender" class="relative text-gray-700 hover:text-navy px-3 py-2 rounded-full font-semibold transition-all duration-200 group hover:-translate-y-0.5">
                    <span class="relative z-10">Kalender</span>
                    <div class="absolute inset-0 bg-white rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-200"></div>
                </a>
                <a href="{{ route('gallery') }}" class="relative text-gray-700 hover:text-navy px-3 py-2 rounded-full font-semibold transition-all duration-200 group hover:-translate-y-0.5 {{ request()->routeIs('gallery') ? 'text-navy bg-white shadow-sm' : '' }}">
                    <span class="relative z-10">Galeri</span>
                    <div class="absolute inset-0 bg-white rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-200"></div>
                    @if(request()->routeIs('gallery'))
                    <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-5 h-1 bg-gradient-to-r from-blue-bright to-cyan-bright rounded-full"></div>
                    @endif
                </a>
                <a href="{{ route('contact') }}" class="relative text-gray-700 hover:text-navy px-3 py-2 rounded-full font-semibold transition-all duration-200 group hover:-translate-y-0.5 {{ request()->routeIs('contact') ? 'text-navy bg-white shadow-sm' : '' }}">
                    <span class="relative z-10">Kontak</span>
                    <div class="absolute inset-0 bg-white rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-200"></div>
                    @if(request()->routeIs('contact'))
                    <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-5 h-1 bg-gradient-to-r from-blue-bright to-cyan-bright rounded-full"></div>
                    @endif
                </a>
                
                <!-- CTA Button -->
                <a href="{{ route('contact') }}#join" class="ml-4 relative bg-gradient-to-r from-blue-bright to-cyan-bright text-white px-6 py-3 rounded-full font-bold hover:shadow-xl transition-all duration-300 hover:scale-105 inline-flex items-center group overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-r from-cyan-bright to-blue-bright opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <svg class="w-5 h-5 mr-2 relative z-10 group-hover:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                    <span class="relative z-10">Gabung Sekarang</span>
                </a>
            </div>
            
            <!-- Mobile Menu Button -->
            <button @click="open = !open" :aria-expanded="open.toString()" :aria-label="open ? 'Tutup menu navigasi' : 'Buka menu navigasi'" aria-controls="mobile-navigation" class="xl:hidden p-2.5 rounded-xl text-navy hover:bg-gray-100 transition-all duration-200 active:scale-95">
                <svg class="w-6 h-6 transition-all duration-300" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"/>
                    <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>
    
    <!-- Mobile Menu -->
    <div x-show="open" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-4"
         id="mobile-navigation"
         class="xl:hidden bg-white/95 backdrop-blur-md border-t border-blue-100 shadow-2xl">
        <div class="px-4 py-4 space-y-2 max-h-[80vh] overflow-y-auto">
            <a href="{{ route('home') }}" class="flex items-center text-gray-700 hover:text-navy hover:bg-blue-bright/10 px-4 py-3 rounded-xl font-semibold transition-all {{ request()->routeIs('home') ? 'bg-blue-bright/10 text-navy' : '' }}">
                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
                </svg>
                Beranda
            </a>
            <a href="{{ route('about') }}" class="flex items-center text-gray-700 hover:text-navy hover:bg-blue-bright/10 px-4 py-3 rounded-xl font-semibold transition-all {{ request()->routeIs('about') ? 'bg-blue-bright/10 text-navy' : '' }}">
                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
                </svg>
                Tentang Kami
            </a>
            <a href="{{ route('activities') }}" class="flex items-center text-gray-700 hover:text-navy hover:bg-blue-bright/10 px-4 py-3 rounded-xl font-semibold transition-all {{ (request()->routeIs('activities') || request()->routeIs('activity.show')) ? 'bg-blue-bright/10 text-navy' : '' }}">
                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
                </svg>
                Kegiatan
            </a>
            <a href="{{ route('home') }}#kalender" @click="open = false" class="flex items-center text-gray-700 hover:text-navy hover:bg-blue-bright/10 px-4 py-3 rounded-xl font-semibold transition-all">
                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10zm0-12H5V6h14v2zm-7 5h5v5h-5v-5z"/>
                </svg>
                Kalender Kegiatan
            </a>
            <a href="{{ route('gallery') }}" class="flex items-center text-gray-700 hover:text-navy hover:bg-blue-bright/10 px-4 py-3 rounded-xl font-semibold transition-all {{ request()->routeIs('gallery') ? 'bg-blue-bright/10 text-navy' : '' }}">
                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/>
                </svg>
                Galeri
            </a>
            <a href="{{ route('contact') }}" class="flex items-center text-gray-700 hover:text-navy hover:bg-blue-bright/10 px-4 py-3 rounded-xl font-semibold transition-all {{ request()->routeIs('contact') ? 'bg-blue-bright/10 text-navy' : '' }}">
                <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                </svg>
                Kontak
            </a>
            
            <!-- Mobile CTA -->
            <a href="{{ route('contact') }}#join" class="flex items-center justify-center bg-gradient-to-r from-blue-bright to-cyan-bright text-white px-6 py-4 rounded-xl font-bold text-center transition-all hover:shadow-xl mt-4 group">
                <svg class="w-5 h-5 mr-2 group-hover:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                </svg>
                Gabung Sekarang
            </a>
        </div>
    </div>
</nav>
