@extends('layouts.app')

@section('title', 'Agenda & Kegiatan - Naposo Ekklesia HKBP Mahanaim')

@section('content')
<x-navbar />
<div class="h-20"></div>

<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-[#071329] via-[#0B2559] to-[#0A3A8A] py-16 md:py-24 overflow-hidden text-white">
    <!-- Ambient Glowing Orbs & Mesh -->
    <div class="absolute inset-0 pointer-events-none overflow-hidden opacity-35">
        <div class="absolute -top-28 -left-28 w-96 h-96 bg-cyan-bright/30 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute -bottom-28 -right-28 w-96 h-96 bg-blue-bright/30 rounded-full blur-3xl animate-pulse" style="animation-delay: 2s;"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-purple-500/15 rounded-full blur-3xl"></div>
        <div class="absolute inset-0 bg-[radial-gradient(#ffffff_1px,transparent_1px)] [background-size:24px_24px] opacity-10"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto">
            <!-- Badge -->
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-cyan-bright text-xs sm:text-sm font-bold tracking-wider uppercase mb-6 shadow-lg shadow-black/10">
                <span class="w-2.5 h-2.5 rounded-full bg-cyan-bright animate-ping"></span>
                <span>Agenda & Pelayanan Naposo</span>
            </div>

            <!-- Title -->
            <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-black text-white tracking-tight mb-6 leading-tight">
                Kegiatan <span class="bg-gradient-to-r from-cyan-bright via-blue-300 to-white bg-clip-text text-transparent">Naposo Ekklesia</span>
            </h1>

            <!-- Subtitle -->
            <p class="text-base sm:text-lg md:text-xl text-slate-200/95 leading-relaxed mb-10 font-normal">
                Wadah persekutuan, pertumbuhan iman, serta ruang berkarya bagi pemuda-pemudi HKBP Mahanaim Batam.
            </p>

            <!-- Quick Stats Bar -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4 max-w-3xl mx-auto pt-4 border-t border-white/15">
                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/15 text-center hover:bg-white/15 transition-all">
                    <p class="text-2xl sm:text-3xl font-black text-white">{{ $totalActivities }}</p>
                    <p class="text-xs sm:text-sm text-cyan-bright font-semibold mt-1">Total Kegiatan</p>
                </div>
                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/15 text-center hover:bg-white/15 transition-all">
                    <p class="text-2xl sm:text-3xl font-black text-emerald-400">{{ $upcomingCount }}</p>
                    <p class="text-xs sm:text-sm text-slate-200 font-semibold mt-1">Akan Datang</p>
                </div>
                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/15 text-center hover:bg-white/15 transition-all">
                    <p class="text-2xl sm:text-3xl font-black text-amber-300">{{ $pastCount }}</p>
                    <p class="text-xs sm:text-sm text-slate-200 font-semibold mt-1">Terlaksana</p>
                </div>
                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/15 text-center hover:bg-white/15 transition-all">
                    <p class="text-2xl sm:text-3xl font-black text-purple-300">{{ count($categories) }}</p>
                    <p class="text-xs sm:text-sm text-slate-200 font-semibold mt-1">Kategori</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Main Activities Section with Alpine.js Controller -->
<section x-data="activitiesFilter()" class="py-12 md:py-16 bg-light-bg min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">

        <!-- Featured / Upcoming Showcase Banner (if available) -->
        @if($featuredActivity)
        <div class="bg-gradient-to-br from-[#0B1E48] via-[#0F2D6B] to-[#123E8F] rounded-3xl p-6 sm:p-8 lg:p-10 text-white shadow-xl border border-blue-600/30 relative overflow-hidden group">
            <!-- Background Visual Elements -->
            <div class="absolute -right-24 -bottom-24 w-96 h-96 bg-cyan-bright/15 rounded-full blur-3xl pointer-events-none group-hover:scale-125 transition-transform duration-700"></div>
            <div class="absolute -left-20 -top-20 w-80 h-80 bg-blue-500/10 rounded-full blur-3xl pointer-events-none"></div>

            <div class="flex flex-col lg:flex-row items-stretch gap-6 sm:gap-8 lg:gap-10 relative z-10">
                <!-- Left: Poster or Stylized Visual Illustration -->
                <div class="w-full lg:w-5/12 flex-shrink-0 flex flex-col">
                    <div class="relative w-full aspect-[16/10] sm:aspect-video rounded-2xl overflow-hidden bg-[#071329] shadow-2xl border-2 border-white/15 group-hover:border-cyan-bright/50 transition-colors flex-1 flex items-center justify-center">
                        @if($featuredActivity->poster_path)
                            <img src="{{ Storage::url($featuredActivity->poster_path) }}" 
                                 alt="{{ $featuredActivity->title }}" 
                                 class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
                        @else
                            <!-- Rich Artistic Fallback Graphic -->
                            <div class="w-full h-full bg-gradient-to-br from-[#0A2558] via-[#0F357D] to-[#164FA0] flex flex-col items-center justify-center p-6 text-center relative overflow-hidden">
                                <!-- Watermark Cross / Church Pattern -->
                                <div class="absolute inset-0 opacity-10 flex items-center justify-center pointer-events-none">
                                    <svg class="w-64 h-64 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 14h-2v-4H7v-2h4V6h2v4h4v2h-4v4z"/>
                                    </svg>
                                </div>
                                <div class="relative z-10 flex flex-col items-center">
                                    <div class="w-16 h-16 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center text-3xl mb-3 shadow-lg">
                                        @if($featuredActivity->category === 'latihan') 🎵
                                        @elseif($featuredActivity->category === 'fellowship') 🤝
                                        @elseif($featuredActivity->category === 'pelayanan') ❤️
                                        @elseif($featuredActivity->category === 'rapat') 📋
                                        @elseif($featuredActivity->category === 'khusus') ✨
                                        @else ⛪
                                        @endif
                                    </div>
                                    <span class="text-cyan-bright font-black tracking-wider uppercase text-xs">Agenda Pilihan</span>
                                    <h4 class="text-white font-extrabold text-base sm:text-lg mt-1 line-clamp-1">{{ $featuredActivity->title }}</h4>
                                </div>
                            </div>
                        @endif

                        <!-- Badges Overlaid on Poster -->
                        <div class="absolute top-3 left-3 flex flex-wrap gap-2 z-10">
                            <span class="px-3.5 py-1.5 bg-gradient-to-r from-cyan-bright to-blue-300 text-navy-dark rounded-full text-xs font-black uppercase tracking-wider shadow-lg flex items-center gap-1.5">
                                <span>⭐</span>
                                <span>Sorotan Acara</span>
                            </span>
                        </div>
                        <div class="absolute top-3 right-3 z-10">
                            <span class="px-3 py-1.5 rounded-full text-xs font-bold {{ $featuredActivity->status_badge }} backdrop-blur-md border border-white/25 shadow-lg flex items-center gap-1.5">
                                @if($featuredActivity->status === 'upcoming')
                                    <span class="relative flex h-2 w-2">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-300"></span>
                                    </span>
                                @endif
                                {{ $featuredActivity->status_label }}
                            </span>
                        </div>

                        <!-- Date Tag on Bottom of Visual -->
                        <div class="absolute bottom-3 left-3 z-10">
                            <div class="px-3.5 py-1.5 rounded-xl bg-black/60 backdrop-blur-md text-white text-xs font-bold border border-white/20 flex items-center gap-2">
                                <svg class="w-4 h-4 text-cyan-bright" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span>{{ $featuredActivity->short_date }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Content & Action Buttons -->
                <div class="w-full lg:w-7/12 flex flex-col justify-between py-1">
                    <div>
                        <!-- Category & Subtitle -->
                        <div class="flex flex-wrap items-center gap-3 text-xs sm:text-sm text-cyan-bright mb-3 font-semibold">
                            <span class="px-3 py-1 rounded-full bg-white/10 border border-white/20 text-white font-medium">
                                {{ $featuredActivity->category_meta['label'] }}
                            </span>
                            <span>•</span>
                            <span class="text-slate-200 font-medium">
                                {{ $featuredActivity->formatted_date }}
                            </span>
                        </div>

                        <!-- Title -->
                        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-white mb-4 leading-tight group-hover:text-cyan-bright transition-colors">
                            <a href="{{ route('activity.show', $featuredActivity->slug) }}">
                                {{ $featuredActivity->title }}
                            </a>
                        </h2>

                        <!-- Info Pills Row -->
                        <div class="flex flex-wrap items-center gap-3 text-xs sm:text-sm text-slate-200 mb-5">
                            @if($featuredActivity->time)
                            <div class="flex items-center gap-2 bg-white/10 backdrop-blur-md px-3.5 py-2 rounded-xl border border-white/10">
                                <svg class="w-4 h-4 text-cyan-bright" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span class="font-medium">{{ $featuredActivity->time }}</span>
                            </div>
                            @endif

                            <div class="flex items-center gap-2 bg-white/10 backdrop-blur-md px-3.5 py-2 rounded-xl border border-white/10">
                                <svg class="w-4 h-4 text-cyan-bright" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span class="truncate max-w-[200px] sm:max-w-none font-medium">{{ $featuredActivity->location }}</span>
                            </div>
                        </div>

                        <!-- Description -->
                        @if($featuredActivity->description)
                        <p class="text-slate-300 text-sm sm:text-base line-clamp-2 sm:line-clamp-3 mb-6 leading-relaxed">
                            {{ $featuredActivity->description }}
                        </p>
                        @endif
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-wrap items-center gap-3 pt-4 border-t border-white/10">
                        <a href="{{ route('activity.show', $featuredActivity->slug) }}" 
                           class="inline-flex items-center justify-center px-6 py-3.5 bg-gradient-to-r from-cyan-bright to-blue-bright text-navy-dark font-black rounded-2xl hover:shadow-xl hover:shadow-cyan-bright/25 hover:scale-[1.02] active:scale-[0.98] transition-all duration-200 text-sm">
                            Lihat Detail Lengkap
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </a>

                        <a href="{{ $featuredActivity->google_calendar_url }}" 
                           target="_blank" 
                           rel="noopener noreferrer"
                           class="inline-flex items-center justify-center px-5 py-3.5 bg-white/10 hover:bg-white/20 text-white font-semibold rounded-2xl border border-white/20 hover:border-white/40 transition-all duration-200 text-sm">
                            <svg class="w-4 h-4 mr-2 text-cyan-bright" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Simpan ke Kalender
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Filter & Search Card Toolbar -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-200/80 space-y-6">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                
                <!-- Search Input with Clear Button -->
                <div class="relative w-full lg:w-96">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input 
                        type="text" 
                        x-model="search" 
                        placeholder="Cari kegiatan, topik, atau lokasi..." 
                        class="w-full pl-11 pr-10 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm font-medium text-navy placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-bright focus:bg-white transition-all duration-200"
                    >
                    <button 
                        x-show="search.length > 0" 
                        @click="search = ''" 
                        x-cloak
                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-navy"
                        title="Hapus pencarian"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <!-- Status Filter Pills -->
                <div class="flex items-center gap-2 overflow-x-auto pb-1 lg:pb-0">
                    <span class="text-xs font-bold uppercase tracking-wider text-gray-400 mr-1 hidden sm:inline">Status:</span>
                    <button 
                        @click="selectedStatus = 'all'"
                        :class="selectedStatus === 'all' ? 'bg-navy text-white shadow-md' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                        class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all duration-200 whitespace-nowrap"
                    >
                        Semua Status
                    </button>
                    <button 
                        @click="selectedStatus = 'upcoming'"
                        :class="selectedStatus === 'upcoming' ? 'bg-blue-bright text-white shadow-md shadow-blue-500/25' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                        class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all duration-200 flex items-center gap-1.5 whitespace-nowrap"
                    >
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        Akan Datang
                    </button>
                    <button 
                        @click="selectedStatus = 'past'"
                        :class="selectedStatus === 'past' ? 'bg-slate-800 text-white shadow-md' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                        class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all duration-200 whitespace-nowrap"
                    >
                        Selesai
                    </button>
                </div>
            </div>

            <!-- Category Filter Tabs with dynamic counter badge -->
            <div class="pt-4 border-t border-slate-100 flex items-center gap-2 overflow-x-auto pb-2 -mx-2 px-2 scrollbar-none">
                <!-- All category button -->
                <button 
                    @click="selectedCategory = 'all'"
                    :class="selectedCategory === 'all' 
                        ? 'bg-blue-bright text-white shadow-lg shadow-blue-bright/25 scale-105' 
                        : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                    class="px-4 py-2.5 rounded-2xl text-xs sm:text-sm font-bold transition-all duration-200 flex items-center gap-2 whitespace-nowrap flex-shrink-0"
                >
                    <span>🌟 Semua Kategori</span>
                    <span 
                        :class="selectedCategory === 'all' ? 'bg-white/25 text-white' : 'bg-slate-200 text-slate-600'"
                        class="px-2 py-0.5 rounded-full text-xs font-black">
                        {{ $totalActivities }}
                    </span>
                </button>

                <!-- Specific category buttons -->
                @foreach($categories as $key => $meta)
                <button 
                    @click="selectedCategory = '{{ $key }}'"
                    :class="selectedCategory === '{{ $key }}' 
                        ? 'bg-navy text-white shadow-lg shadow-navy/25 scale-105' 
                        : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                    class="px-4 py-2.5 rounded-2xl text-xs sm:text-sm font-bold transition-all duration-200 flex items-center gap-2 whitespace-nowrap flex-shrink-0"
                >
                    <span>
                        @if($key === 'ibadah') ⛪
                        @elseif($key === 'latihan') 🎵
                        @elseif($key === 'fellowship') 🤝
                        @elseif($key === 'pelayanan') ❤️
                        @elseif($key === 'rapat') 📋
                        @elseif($key === 'khusus') ✨
                        @endif
                        {{ $meta['label'] }}
                    </span>
                    <span 
                        :class="selectedCategory === '{{ $key }}' ? 'bg-white/25 text-white' : 'bg-slate-200 text-slate-600'"
                        class="px-2 py-0.5 rounded-full text-xs font-black">
                        {{ $categoryCounts[$key] ?? 0 }}
                    </span>
                </button>
                @endforeach
            </div>

            <!-- Active filter feedback bar -->
            <div class="flex items-center justify-between text-xs sm:text-sm text-slate-500 pt-2 border-t border-slate-100">
                <div>
                    Menampilkan <span class="font-extrabold text-navy text-sm sm:text-base" x-text="count"></span> dari <span class="font-bold text-navy">{{ $totalActivities }}</span> kegiatan
                </div>
                <button 
                    x-show="search.length > 0 || selectedCategory !== 'all' || selectedStatus !== 'all'"
                    @click="resetFilters()"
                    x-cloak
                    class="text-blue-bright hover:text-navy font-bold flex items-center gap-1.5 transition-colors"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    Reset Filter
                </button>
            </div>
        </div>

        <!-- Activities Responsive Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            @foreach($activities as $index => $activity)
            <div 
                x-show="matchesActivity({{ $index }})"
                x-transition:enter="transition ease-out duration-300 transform"
                x-transition:enter-start="opacity-0 scale-95 translate-y-3"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                class="group bg-white rounded-[28px] overflow-hidden border border-slate-200/80 shadow-[0_10px_30px_rgba(0,0,0,0.04)] hover:shadow-[0_20px_40px_rgba(11,61,145,0.12)] hover:border-blue-400/50 transition-all duration-300 hover:-translate-y-2 flex flex-col justify-between"
            >
                <div>
                    <!-- Image Poster Container (16:10 aspect ratio) -->
                    <div class="relative w-full aspect-[16/10] bg-gradient-to-br from-[#0B1E48] via-[#0F2D6B] to-[#123E8F] overflow-hidden">
                        @if($activity->poster_path)
                            <img src="{{ Storage::url($activity->poster_path) }}" 
                                 alt="{{ $activity->title }}" 
                                 loading="lazy"
                                 decoding="async"
                                 class="w-full h-full object-cover object-center group-hover:scale-108 transition-transform duration-700 ease-out">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-transparent"></div>
                        @else
                            <!-- Stylized Fallback Visual tailored to category -->
                            <div class="w-full h-full flex flex-col items-center justify-center p-6 text-center bg-gradient-to-br from-[#0A2558] via-[#0F357D] to-[#164FA0] relative overflow-hidden group-hover:scale-105 transition-transform duration-700">
                                <div class="absolute inset-0 opacity-10 flex items-center justify-center pointer-events-none">
                                    <svg class="w-48 h-48 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 14h-2v-4H7v-2h4V6h2v4h4v2h-4v4z"/>
                                    </svg>
                                </div>
                                <div class="w-14 h-14 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center text-3xl mb-2 shadow-md">
                                    @if($activity->category === 'latihan') 🎵
                                    @elseif($activity->category === 'fellowship') 🤝
                                    @elseif($activity->category === 'pelayanan') ❤️
                                    @elseif($activity->category === 'rapat') 📋
                                    @elseif($activity->category === 'khusus') ✨
                                    @else ⛪
                                    @endif
                                </div>
                                <span class="text-white/60 font-semibold text-xs tracking-wider uppercase">Naposo Ekklesia</span>
                            </div>
                        @endif

                        <!-- Top Floating Badges -->
                        <div class="absolute top-3 left-3 z-10 flex flex-wrap gap-2">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-extrabold {{ $activity->category_meta['badge'] }} backdrop-blur-md shadow-md border border-white/30">
                                {{ $activity->category_meta['label'] }}
                            </span>
                            @if($activity->requires_registration)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-gradient-to-r from-emerald-500 to-teal-600 text-white backdrop-blur-md shadow-md border border-white/30">
                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                                </svg>
                                Buka Pendaftaran
                            </span>
                            @endif
                        </div>

                        <div class="absolute top-3 right-3 z-10">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $activity->status_badge }} backdrop-blur-md border border-white/25 shadow-md">
                                @if($activity->status === 'upcoming')
                                    <span class="relative flex h-2 w-2 mr-1.5">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-300"></span>
                                    </span>
                                @elseif($activity->status === 'today')
                                    <span class="w-2 h-2 rounded-full bg-cyan-300 mr-1.5 animate-pulse"></span>
                                @endif
                                {{ $activity->status_label }}
                            </span>
                        </div>

                        <!-- Date Floating Banner on Bottom Image -->
                        <div class="absolute bottom-3 left-3 right-3 z-10 flex items-center justify-between text-white text-xs font-medium">
                            <div class="flex items-center gap-1.5 bg-black/50 backdrop-blur-md px-3 py-1 rounded-xl border border-white/20">
                                <svg class="w-3.5 h-3.5 text-cyan-bright" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span>{{ $activity->short_date }}</span>
                            </div>

                            @if($activity->time)
                            <div class="flex items-center gap-1.5 bg-black/50 backdrop-blur-md px-3 py-1 rounded-xl border border-white/20">
                                <svg class="w-3.5 h-3.5 text-cyan-bright" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>{{ $activity->time }}</span>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Card Body -->
                    <div class="p-6">
                        <!-- Date Badge & Title Header -->
                        <div class="flex items-start gap-4 mb-3">
                            <!-- Mini Date Calendar Icon Box -->
                            <div class="w-12 h-12 rounded-2xl bg-gradient-to-b from-blue-bright to-navy text-white flex flex-col items-center justify-center flex-shrink-0 shadow-sm border border-blue-400/20 group-hover:scale-105 transition-transform">
                                <span class="text-[10px] font-bold leading-none uppercase text-cyan-bright tracking-wider">{{ $activity->month_name_short }}</span>
                                <span class="text-base font-black leading-none mt-1">{{ $activity->day_number }}</span>
                            </div>

                            <!-- Title -->
                            <h3 class="text-lg sm:text-xl font-extrabold text-navy leading-snug line-clamp-2 group-hover:text-blue-bright transition-colors">
                                <a href="{{ route('activity.show', $activity->slug) }}">
                                    {{ $activity->title }}
                                </a>
                            </h3>
                        </div>

                        <!-- Location -->
                        <div class="flex items-start gap-2.5 text-slate-600 text-sm mb-3">
                            <svg class="w-4 h-4 text-blue-bright flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span class="line-clamp-1 font-medium">{{ $activity->location }}</span>
                        </div>

                        <!-- Description Snippet -->
                        @if($activity->description)
                        <p class="text-slate-500 text-sm line-clamp-2 leading-relaxed mb-4">
                            {{ $activity->description }}
                        </p>
                        @endif

                        <!-- Registration Info -->
                        @if($activity->requires_registration)
                        <div class="mb-4 p-3 rounded-xl {{ $activity->is_registration_open ? 'bg-emerald-50 border border-emerald-200' : 'bg-slate-100 border border-slate-200' }}">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 {{ $activity->is_registration_open ? 'text-emerald-600' : 'text-slate-500' }}" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                                    </svg>
                                    <span class="text-xs font-bold {{ $activity->is_registration_open ? 'text-emerald-700' : 'text-slate-600' }}">
                                        {{ $activity->is_registration_open ? 'Buka Pendaftaran' : 'Pendaftaran Ditutup' }}
                                    </span>
                                </div>
                                <div class="text-xs font-black {{ $activity->is_registration_open ? 'text-emerald-600' : 'text-slate-500' }}">
                                    {{ $activity->registration_count }}{{ $activity->max_participants ? '/' . $activity->max_participants : '' }} peserta
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Card Footer Action -->
                <div class="px-6 py-4 bg-slate-50/80 border-t border-slate-100 flex items-center justify-between">
                    <a href="{{ route('activity.show', $activity->slug) }}" 
                       class="text-blue-bright group-hover:text-navy font-bold text-sm inline-flex items-center gap-1.5 transition-colors">
                        <span>{{ $activity->is_registration_open ? 'Daftar Sekarang' : 'Lihat Selengkapnya' }}</span>
                        <svg class="w-4 h-4 transform group-hover:translate-x-1.5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>

                    @if($activity->status === 'upcoming')
                    <a href="{{ $activity->google_calendar_url }}" 
                       target="_blank" 
                       rel="noopener noreferrer" 
                       title="Tambahkan ke Google Calendar"
                       class="p-2 text-slate-400 hover:text-blue-bright hover:bg-white rounded-xl transition-all"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        <!-- Empty State (Shown when no cards match the filters) -->
        <div x-show="count === 0" x-cloak class="text-center py-16 bg-white rounded-3xl border border-dashed border-slate-300 p-8">
            <div class="w-20 h-20 bg-blue-50 text-blue-bright rounded-3xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h3 class="text-xl font-extrabold text-navy mb-2">Tidak Ada Kegiatan yang Cocok</h3>
            <p class="text-slate-500 max-w-md mx-auto text-sm mb-6">
                Tidak ditemukan kegiatan yang cocok dengan kriteria pencarian atau filter yang Anda pilih. Coba sesuaikan kata kunci pencarian.
            </p>
            <button 
                @click="resetFilters()"
                class="inline-flex items-center px-6 py-3 bg-blue-bright text-white font-bold rounded-2xl hover:bg-navy transition-all shadow-md shadow-blue-500/20"
            >
                Reset Semua Filter
            </button>
        </div>

        <!-- Call to Action Banner -->
        <div class="bg-gradient-to-r from-navy via-blue-900 to-[#0A3A8A] rounded-3xl p-8 md:p-12 text-white shadow-xl text-center relative overflow-hidden">
            <div class="absolute -left-12 -top-12 w-64 h-64 bg-cyan-bright/20 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -right-12 -bottom-12 w-64 h-64 bg-blue-bright/20 rounded-full blur-3xl pointer-events-none"></div>
            
            <div class="relative z-10 max-w-2xl mx-auto space-y-4">
                <span class="inline-block px-4 py-1.5 rounded-full bg-white/10 text-cyan-bright text-xs font-bold uppercase tracking-wider border border-white/20">
                    Mari Bergabung & Melayani
                </span>
                <h3 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-white">
                    Punya Ide Kegiatan atau Ingin Bergabung?
                </h3>
                <p class="text-slate-300 text-sm sm:text-base leading-relaxed">
                    Pintu kami selalu terbuka untuk setiap pemuda yang rindu bertumbuh dan melayani di dalam Kristus. Hubungi pengurus Naposo sekarang!
                </p>
                <div class="pt-4 flex flex-wrap gap-4 justify-center">
                    <a href="{{ route('contact') }}" class="px-8 py-3.5 bg-gradient-to-r from-cyan-bright to-blue-bright text-navy-dark font-black rounded-2xl hover:scale-105 active:scale-95 transition-all shadow-lg shadow-cyan-bright/25">
                        Hubungi Pengurus
                    </a>
                    <a href="{{ route('home') }}#kalender" class="px-8 py-3.5 bg-white/10 hover:bg-white/20 text-white font-bold rounded-2xl border border-white/20 transition-all">
                        Lihat Kalender Lengkap
                    </a>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- Alpine Controller Script -->
<script>
    function activitiesFilter() {
        return {
            search: '',
            selectedCategory: 'all',
            selectedStatus: 'all',
            items: @json($itemsForFilter),
            get count() {
                var self = this;
                return this.items.filter(function(item) {
                    if (self.selectedCategory !== 'all' && self.selectedCategory !== item.category) return false;
                    if (self.selectedStatus !== 'all' && self.selectedStatus !== item.status) return false;
                    if (self.search.trim() !== '') {
                        var q = self.search.toLowerCase().trim();
                        if (item.text.indexOf(q) === -1) return false;
                    }
                    return true;
                }).length;
            },
            matches: function(cat, stat, text) {
                if (this.selectedCategory !== 'all' && this.selectedCategory !== cat) return false;
                if (this.selectedStatus !== 'all' && this.selectedStatus !== stat) return false;
                if (this.search.trim() !== '') {
                    var q = this.search.toLowerCase().trim();
                    if (text.toLowerCase().indexOf(q) === -1) return false;
                }
                return true;
            },
            matchesActivity: function(index) {
                var item = this.items[index];
                return item ? this.matches(item.category, item.status, item.text) : false;
            },
            resetFilters: function() {
                this.search = '';
                this.selectedCategory = 'all';
                this.selectedStatus = 'all';
            }
        };
    }
</script>

<x-footer />
@endsection
