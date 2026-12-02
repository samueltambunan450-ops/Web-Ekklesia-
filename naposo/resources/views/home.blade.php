@extends('layouts.app')

@section('title', 'Beranda - Naposo Ekklesia')

@section('content')
<x-navbar />

<!-- Spacer for fixed navbar (updated to h-20) -->
<div class="h-20"></div>

<!-- Hero Section -->
<section class="relative min-h-screen flex items-center overflow-hidden bg-navy-dark">
    <!-- Background with gradient overlay -->
    <div class="absolute inset-0 bg-gradient-to-r from-navy-dark via-navy-dark/95 to-transparent z-0"></div>
    
    <!-- Hero image on right -->
    <div class="absolute right-0 top-0 w-full md:w-1/2 h-full opacity-30 md:opacity-100">
        <div class="w-full h-full bg-gradient-to-br from-navy to-blue-bright"></div>
    </div>
    
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 w-full">
        <div class="max-w-2xl">
            <!-- Label -->
            <p class="label-small text-cyan-bright mb-6 animate-fade-in">BERTUMBUH BERSAMA - NAPOSO EKKLESIA</p>
            
            <!-- Title -->
            <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-6 leading-tight">
                Bertumbuh dalam Iman,<br>
                <span class="text-cyan-bright">Bersama Anak Muda</span>
            </h1>
            
            <!-- Info Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8">
                <div class="glass-card p-6 rounded-card">
                    <p class="text-cyan-bright text-sm font-semibold mb-2">Ibadah berikutnya</p>
                    <p class="text-white font-medium">{{ \App\Models\Setting::get('jadwal_ibadah', '[HARI, JAM]') }}</p>
                </div>
                <div class="glass-card p-6 rounded-card">
                    <p class="text-cyan-bright text-sm font-semibold mb-2">Lokasi</p>
                    <p class="text-white font-medium">HKBP Mahanaim</p>
                </div>
            </div>
            
            <!-- CTA Button -->
            <a href="{{ route('contact') }}#join" class="inline-block bg-blue-bright text-white px-8 py-4 rounded-pill font-semibold hover:bg-cyan-bright transition-all hover:scale-105 shadow-lg">
                Gabung
            </a>
            
            <!-- Statistics -->
            <div class="grid grid-cols-3 gap-6 mt-12">
                <div>
                    <p class="text-3xl md:text-4xl font-bold text-cyan-bright">{{ \App\Models\Activity::count() }}+</p>
                    <p class="text-gray-300 text-sm mt-1">Kegiatan</p>
                </div>
                <div>
                    <p class="text-3xl md:text-4xl font-bold text-cyan-bright">{{ \App\Models\BoardMember::count() }}</p>
                    <p class="text-gray-300 text-sm mt-1">Pengurus</p>
                </div>
                <div>
                    <p class="text-3xl md:text-4xl font-bold text-cyan-bright">100+</p>
                    <p class="text-gray-300 text-sm mt-1">Anggota</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Badge at bottom -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 z-10">
        <div class="glass-card px-6 py-3 rounded-pill">
            <p class="text-white text-sm font-medium">HKBP Mahanaim, Batam</p>
        </div>
    </div>
</section>

<!-- Kegiatan Pilihan -->
<section class="py-20 bg-white scroll-reveal">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <p class="label-small text-blue-bright mb-3">KEGIATAN PILIHAN</p>
            <h2 class="text-3xl md:text-5xl font-extrabold text-navy mb-4">
                Kegiatan <span class="text-blue-bright">Unggulan</span>
            </h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Berbagai kegiatan pelayanan, persekutuan, dan pengembangan talenta anak muda</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            @foreach(\App\Models\Activity::where('is_featured', true)->take(4)->get() as $index => $activity)
            <div class="group hover-lift bg-white rounded-card overflow-hidden shadow-md scroll-reveal" style="animation-delay: {{ $index * 0.1 }}s">
                <div class="h-72 bg-gradient-to-br from-navy to-blue-bright relative overflow-hidden group">
                    @if($activity->poster_path)
                        <!-- High Quality HD Image -->
                        <img src="{{ Storage::url($activity->poster_path) }}" 
                             alt="{{ $activity->title }}" 
                             loading="lazy"
                             decoding="async"
                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                             style="image-rendering: -webkit-optimize-contrast; image-rendering: crisp-edges; image-rendering: high-quality;">
                        <!-- Subtle Vignette -->
                        <div class="absolute inset-0 bg-gradient-radial from-transparent via-transparent to-black/20"></div>
                    @else
                        <div class="absolute inset-0 flex items-center justify-center">
                            <p class="text-white/50 text-sm text-center px-4">{{ $activity->title }}</p>
                        </div>
                    @endif
                </div>
                <div class="p-6">
                    <h3 class="font-bold text-lg text-navy mb-2">{{ $activity->title }}</h3>
                    <p class="text-gray-600 text-sm">{{ $activity->description ?? 'Kegiatan pelayanan dan persekutuan' }}</p>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="text-center">
            <a href="{{ route('activities') }}" class="inline-block border-2 border-navy text-navy px-8 py-3 rounded-pill font-semibold hover:bg-navy hover:text-white transition-all">
                Lihat semua
            </a>
        </div>
    </div>
</section>

<!-- Kalender Kegiatan Naposo -->
<section id="kalender" class="py-20 bg-light-bg scroll-reveal" x-data="publicCalendar()" x-init="initCalendar()">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="text-center mb-12">
            <p class="label-small text-blue-bright mb-3">JADWAL & AGENDA PELAYANAN</p>
            <h2 class="text-3xl md:text-5xl font-extrabold text-navy mb-4">
                Kalender <span class="text-blue-bright">Kegiatan Naposo</span>
            </h2>
            <p class="text-gray-600 max-w-2xl mx-auto">
                Lihat jadwal persekutuan, latihan, ibadah pemuda, dan kegiatan pelayanan yang akan datang. Tanggal yang ditandai memiliki agenda kegiatan!
            </p>
        </div>

        <!-- Filter Kategori Chips -->
        <div class="flex flex-wrap justify-center items-center gap-2 mb-8">
            <button @click="setCategoryFilter('all')" 
                    :class="activeFilter === 'all' ? 'bg-navy text-white shadow-md' : 'bg-white text-gray-700 hover:bg-gray-100'"
                    class="px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition-all">
                Semua Agenda
            </button>
            <button @click="setCategoryFilter('ibadah')" 
                    :class="activeFilter === 'ibadah' ? 'bg-blue-600 text-white shadow-md' : 'bg-white text-blue-600 hover:bg-blue-50'"
                    class="px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition-all flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                Ibadah
            </button>
            <button @click="setCategoryFilter('latihan')" 
                    :class="activeFilter === 'latihan' ? 'bg-emerald-600 text-white shadow-md' : 'bg-white text-emerald-600 hover:bg-emerald-50'"
                    class="px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition-all flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                Latihan
            </button>
            <button @click="setCategoryFilter('fellowship')" 
                    :class="activeFilter === 'fellowship' ? 'bg-amber-500 text-white shadow-md' : 'bg-white text-amber-600 hover:bg-amber-50'"
                    class="px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition-all flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                Fellowship
            </button>
            <button @click="setCategoryFilter('pelayanan')" 
                    :class="activeFilter === 'pelayanan' ? 'bg-purple-600 text-white shadow-md' : 'bg-white text-purple-600 hover:bg-purple-50'"
                    class="px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition-all flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-purple-500"></span>
                Pelayanan
            </button>
        </div>

        <!-- Main Layout: Calendar + Side Agenda -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Left: Calendar Box (8 cols) -->
            <div class="lg:col-span-8 bg-white rounded-card shadow-xl border border-gray-100 overflow-hidden">
                <!-- Calendar Header Bar -->
                <div class="p-6 bg-gradient-to-r from-navy via-navy-dark to-navy text-white flex flex-col sm:flex-row justify-between items-center gap-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center">
                            <svg class="w-5 h-5 text-cyan-bright" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10zm0-12H5V6h14v2zm-7 5h5v5h-5v-5z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-2xl font-extrabold tracking-tight" x-text="monthYearTitle"></h3>
                            <p class="text-xs text-cyan-bright" x-text="filteredEventsCount + ' kegiatan ditampilkan'"></p>
                        </div>
                    </div>

                    <div class="flex items-center space-x-2">
                        <button @click="goToToday()" 
                                class="px-3.5 py-1.5 bg-white/15 hover:bg-white/25 text-white rounded-full text-xs font-bold uppercase tracking-wider transition-all">
                            Hari Ini
                        </button>
                        <button @click="prevMonth()" 
                                class="p-2 bg-white/10 hover:bg-white/20 rounded-xl transition-all active:scale-95 text-white" 
                                title="Bulan Sebelumnya">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </button>
                        <button @click="nextMonth()" 
                                class="p-2 bg-white/10 hover:bg-white/20 rounded-xl transition-all active:scale-95 text-white" 
                                title="Bulan Berikutnya">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Days of Week Header -->
                <div class="grid grid-cols-7 bg-gray-50 border-b border-gray-200 text-center font-bold text-xs uppercase tracking-wider text-gray-500 py-3">
                    <div class="text-red-500">Min</div>
                    <div>Sen</div>
                    <div>Sel</div>
                    <div>Rab</div>
                    <div>Kam</div>
                    <div>Jum</div>
                    <div class="text-blue-bright">Sab</div>
                </div>

                <!-- Days Grid -->
                <div class="grid grid-cols-7 auto-rows-fr divide-x divide-y divide-gray-100 bg-white">
                    <!-- Blank days of previous month -->
                    <template x-for="blank in blankDays" :key="'pub-blank-' + blank">
                        <div class="min-h-[90px] sm:min-h-[115px] p-1.5 sm:p-2 bg-gray-50/50 text-gray-300 select-none"></div>
                    </template>

                    <!-- Days of Month -->
                    <template x-for="day in daysInMonth" :key="'pub-day-' + day">
                        <div @click="selectDate(day)" 
                             class="group relative min-h-[90px] sm:min-h-[115px] p-1.5 sm:p-2 transition-all cursor-pointer flex flex-col justify-between"
                             :class="{
                                 'bg-blue-50/80 ring-2 ring-blue-bright ring-inset z-10': selectedDay === day,
                                 'bg-blue-50/20 hover:bg-blue-50/40': hasEvents(day) && selectedDay !== day,
                                 'hover:bg-gray-50': !hasEvents(day) && selectedDay !== day
                             }">
                            
                            <!-- Date Number -->
                            <div class="flex items-center justify-between mb-1">
                                <span class="inline-flex items-center justify-center w-7 h-7 text-xs sm:text-sm font-bold rounded-full transition-all"
                                      :class="{
                                          'bg-blue-bright text-white shadow-md': isToday(day),
                                          'text-red-500 font-extrabold': isSunday(day) && !isToday(day),
                                          'text-gray-700': !isToday(day) && !isSunday(day)
                                      }"
                                      x-text="day"></span>

                                <!-- Event indicator dot on mobile -->
                                <template x-if="hasEvents(day)">
                                    <span class="sm:hidden w-2.5 h-2.5 rounded-full ring-2 ring-white" 
                                          :style="'background-color: ' + getFirstEvent(day).color"></span>
                                </template>
                            </div>

                            <!-- Events Chips (Desktop & Tablet) -->
                            <div class="hidden sm:block space-y-1 overflow-y-auto max-h-[75px] pr-0.5 custom-scrollbar">
                                <template x-for="event in getEventsForDate(day)" :key="event.id">
                                    <div @click.stop="openEventModal(event)" 
                                         :style="'border-left-color: ' + event.color"
                                         class="p-1 rounded text-left text-[11px] leading-tight font-semibold border-l-3 transition-all hover:scale-105 shadow-xs truncate cursor-pointer"
                                         :class="getCategoryBgClass(event.category)">
                                        <span class="uppercase tracking-wider text-[9px] font-extrabold block opacity-75" x-text="event.category_label"></span>
                                        <span class="truncate block" x-text="event.title"></span>
                                    </div>
                                </template>
                            </div>

                            <!-- Mobile Events Badges Count -->
                            <div class="sm:hidden mt-auto">
                                <template x-if="hasEvents(day)">
                                    <span class="inline-block px-1.5 py-0.5 rounded text-[10px] font-bold text-white truncate max-w-full"
                                          :style="'background-color: ' + getFirstEvent(day).color"
                                          x-text="getFirstEvent(day).category_label"></span>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Right: Agenda & Selected Date Panel (4 cols) -->
            <div class="lg:col-span-4 space-y-6">
                <!-- Selected Date Card -->
                <div class="bg-white rounded-card shadow-xl border border-gray-100 p-6">
                    <div class="flex items-center justify-between pb-4 border-b border-gray-100 mb-4">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-blue-bright">Detail Agenda</span>
                            <h4 class="text-xl font-bold text-navy" x-text="selectedDateFormatted"></h4>
                        </div>
                        <span class="w-10 h-10 rounded-xl bg-blue-bright/10 text-blue-bright flex items-center justify-center font-bold"
                              x-text="selectedEvents.length"></span>
                    </div>

                    <!-- List of events on selected date -->
                    <template x-if="selectedEvents.length > 0">
                        <div class="space-y-4">
                            <template x-for="event in selectedEvents" :key="event.id">
                                <div class="p-4 rounded-2xl border-2 transition-all hover:shadow-md"
                                     :style="'border-color: ' + event.color + '40; background-color: ' + event.color + '08'">
                                    
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold"
                                              :class="getCategoryBadgeClass(event.category)"
                                              x-text="event.category_label"></span>
                                        <span class="text-xs font-semibold text-gray-500 flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5 text-blue-bright" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            <span x-text="event.time"></span>
                                        </span>
                                    </div>

                                    <h5 class="font-extrabold text-navy text-base mb-1" x-text="event.title"></h5>
                                    
                                    <p class="text-xs text-gray-600 flex items-center gap-1.5 mb-2.5">
                                        <svg class="w-3.5 h-3.5 text-blue-bright flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        <span x-text="event.location"></span>
                                    </p>

                                    <template x-if="event.description">
                                        <p class="text-xs text-gray-600 mb-3 line-clamp-3 leading-relaxed" x-text="event.description"></p>
                                    </template>

                                    <button @click="openEventModal(event)" 
                                            class="w-full mt-1 bg-white hover:bg-gray-50 text-navy border border-gray-200 py-2 rounded-xl text-xs font-bold transition-all text-center">
                                        Lihat Rincian Lengkap
                                    </button>
                                </div>
                            </template>
                        </div>
                    </template>

                    <!-- Empty state if selected date has no events -->
                    <template x-if="selectedEvents.length === 0">
                        <div class="text-center py-8 text-gray-400">
                            <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3 text-gray-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <p class="font-semibold text-gray-600 text-sm">Tidak ada kegiatan di tanggal ini</p>
                            <p class="text-xs text-gray-400 mt-1">Pilih tanggal bertanda di kalender untuk melihat kegiatan.</p>
                        </div>
                    </template>
                </div>

                <!-- Quick Upcoming Highlights Card -->
                <div class="bg-gradient-to-br from-navy to-navy-dark text-white rounded-card shadow-xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="font-extrabold text-white text-base">Agenda Terdekat</h4>
                        <span class="text-xs text-cyan-bright font-bold">Naposo</span>
                    </div>

                    <div class="space-y-3">
                        <template x-for="item in upcomingEvents.slice(0, 3)" :key="'up-' + item.id">
                            <div @click="openEventModal(item)" 
                                 class="p-3 bg-white/10 hover:bg-white/15 rounded-xl transition-all cursor-pointer flex items-center justify-between gap-3 group">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 rounded-lg flex flex-col items-center justify-center text-navy font-bold text-xs"
                                         :style="'background-color: ' + item.color">
                                        <span class="text-white font-extrabold text-sm" x-text="item.day"></span>
                                    </div>
                                    <div>
                                        <h6 class="font-bold text-white text-xs group-hover:text-cyan-bright transition-colors line-clamp-1" x-text="item.title"></h6>
                                        <p class="text-[11px] text-gray-300" x-text="item.category_label + ' &bull; ' + item.time"></p>
                                    </div>
                                </div>
                                <svg class="w-4 h-4 text-gray-400 group-hover:text-white transition-colors flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </div>
                        </template>
                    </div>

                    <div class="mt-5 text-center">
                        <a href="{{ route('activities') }}" class="text-cyan-bright hover:underline text-xs font-bold inline-flex items-center">
                            Lihat Semua Kegiatan
                            <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Event Detail Modal (Public) -->
    <div x-show="showModal" 
         x-cloak 
         class="fixed inset-0 z-50 overflow-y-auto bg-navy-dark/75 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="showModal = false" 
             class="bg-white rounded-3xl shadow-2xl max-w-lg w-full p-6 sm:p-8 relative border border-gray-100 animate-scale-up"
             x-show="activeModalEvent">
            
            <button @click="showModal = false" 
                    class="absolute top-5 right-5 w-9 h-9 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-full flex items-center justify-center transition-colors">
                &times;
            </button>

            <template x-if="activeModalEvent">
                <div>
                    <!-- Badge & Category -->
                    <div class="flex items-center gap-2 mb-3">
                        <span class="px-3 py-1 rounded-full text-xs font-bold" 
                              :class="getCategoryBadgeClass(activeModalEvent.category)"
                              x-text="activeModalEvent.category_label"></span>
                        <span class="text-xs font-semibold text-gray-400" x-text="formatDateIndo(activeModalEvent.date)"></span>
                    </div>

                    <h3 class="text-2xl font-extrabold text-navy mb-4 leading-snug" x-text="activeModalEvent.title"></h3>

                    <template x-if="activeModalEvent.poster_url && !posterPreviewError">
                        <div class="mb-5 overflow-hidden rounded-2xl border border-gray-200 bg-gray-50">
                            <img :src="activeModalEvent.poster_url"
                                 x-on:error="posterPreviewError = true"
                                 :alt="'Poster agenda ' + activeModalEvent.title"
                                 class="max-h-64 w-full object-contain">
                        </div>
                    </template>
                    <template x-if="activeModalEvent.poster_url && posterPreviewError">
                        <p class="mb-5 rounded-xl bg-amber-50 px-4 py-3 text-sm text-amber-800">
                            Poster agenda tidak dapat dimuat. Silakan hubungi admin untuk memeriksa berkas poster.
                        </p>
                    </template>
                    <template x-if="!activeModalEvent.poster_url">
                        <p class="mb-5 rounded-xl bg-amber-50 px-4 py-3 text-sm text-amber-800">
                            Poster belum tersedia. Pesan agenda tetap dapat dibagikan.
                        </p>
                    </template>

                    <!-- Information Pills -->
                    <div class="bg-gray-50 rounded-2xl p-4 mb-5 space-y-2.5 text-sm">
                        <div class="flex items-center text-gray-700">
                            <svg class="w-5 h-5 mr-3 text-blue-bright flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span class="font-semibold" x-text="formatDateIndoFull(activeModalEvent.date)"></span>
                        </div>
                        <div class="flex items-center text-gray-700">
                            <svg class="w-5 h-5 mr-3 text-blue-bright flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span x-text="activeModalEvent.time || '19:00 WIB'"></span>
                        </div>
                        <div class="flex items-center text-gray-700">
                            <svg class="w-5 h-5 mr-3 text-blue-bright flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span x-text="activeModalEvent.location"></span>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-6">
                        <h5 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-1.5">Keterangan Kegiatan</h5>
                        <p class="text-gray-600 text-sm leading-relaxed" x-text="activeModalEvent.description || 'Kegiatan persekutuan dan pelayanan Naposo Ekklesia HKBP Mahanaim.'"></p>
                    </div>

                    <!-- Actions -->
                    <p x-show="posterShareError" x-text="posterShareError" role="status"
                       class="mb-3 rounded-xl bg-amber-50 px-4 py-3 text-sm text-amber-800"></p>
                    <div class="flex flex-col gap-3 border-t border-gray-100 pt-4 sm:flex-row">
                        <button type="button" @click="shareAgenda(activeModalEvent)"
                                :disabled="isPreparingPosterShare"
                                class="flex-1 rounded-full bg-emerald-600 py-3 text-center font-bold text-white shadow-md transition-all hover:bg-emerald-700 disabled:cursor-wait disabled:opacity-60">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.173.086.275.072.376-.044.101-.116.433-.506.549-.68.116-.173.231-.145.39-.086s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.099.824z"/>
                            </svg>
                            <span x-text="isPreparingPosterShare ? 'Menyiapkan poster...' : 'Bagikan ke WhatsApp'"></span>
                        </button>
                        <a x-show="activeModalEvent.poster_url && !posterPreviewError"
                           :href="activeModalEvent.poster_url"
                           :download="'poster-' + (activeModalEvent.slug || activeModalEvent.id)"
                           class="rounded-full border-2 border-gray-200 px-5 py-3 text-center font-bold text-gray-700 transition-all hover:bg-gray-100">
                            Unduh poster
                        </a>
                        <button type="button" @click="showModal = false"
                                class="rounded-full border-2 border-gray-200 px-5 py-3 font-bold text-gray-700 transition-all hover:bg-gray-100">
                            Tutup
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>
</section>

<!-- Program Pelayanan -->
<section class="py-20 bg-navy-dark relative overflow-hidden scroll-reveal">
    <!-- Decorative background -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-20 left-20 w-64 h-64 bg-cyan-bright rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-20 w-96 h-96 bg-blue-bright rounded-full blur-3xl"></div>
    </div>
    
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <p class="label-small text-cyan-bright mb-3">PROGRAM PELAYANAN</p>
            <h2 class="text-3xl md:text-5xl font-extrabold text-white mb-4">
                Program untuk <span class="text-cyan-bright">Setiap Anggota</span>
            </h2>
            <p class="text-gray-300 max-w-2xl mx-auto">Program rutin mingguan dan program khusus pengembangan spiritual anak muda</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="glass-card p-8 rounded-card hover-lift scroll-reveal" style="animation-delay: 0.1s">
                <span class="inline-block bg-cyan-bright text-navy-dark px-4 py-1 rounded-full text-xs font-bold mb-4">RUTIN</span>
                <div class="h-32 bg-gradient-to-br from-blue-bright to-cyan-bright rounded-2xl mb-4"></div>
                <h3 class="text-xl font-bold text-white mb-2">Ibadah Minggu</h3>
                <p class="text-gray-300 text-sm">Setiap Minggu, 19:00 WIB</p>
            </div>
            
            <div class="glass-card p-8 rounded-card hover-lift scroll-reveal" style="animation-delay: 0.2s">
                <span class="inline-block bg-blue-bright text-white px-4 py-1 rounded-full text-xs font-bold mb-4">TAHUNAN</span>
                <div class="h-32 bg-gradient-to-br from-navy to-blue-bright rounded-2xl mb-4"></div>
                <h3 class="text-xl font-bold text-white mb-2">Camp Rohani</h3>
                <p class="text-gray-300 text-sm">Setiap akhir tahun</p>
            </div>
            
            <div class="glass-card p-8 rounded-card hover-lift scroll-reveal" style="animation-delay: 0.3s">
                <span class="inline-block bg-cyan-bright text-navy-dark px-4 py-1 rounded-full text-xs font-bold mb-4">KHUSUS</span>
                <div class="h-32 bg-gradient-to-br from-cyan-bright to-blue-bright rounded-2xl mb-4"></div>
                <h3 class="text-xl font-bold text-white mb-2">Pelayanan Sosial</h3>
                <p class="text-gray-300 text-sm">Bakti sosial ke masyarakat</p>
            </div>
        </div>
        
        <div class="text-center mt-8">
            <a href="{{ route('activities') }}" class="inline-block border-2 border-white text-white px-8 py-3 rounded-pill font-semibold hover:bg-white hover:text-navy-dark transition-all">
                Lihat semua program
            </a>
        </div>
    </div>
</section>

<!-- Media Kreatif -->
<section class="py-20 bg-white scroll-reveal">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <p class="label-small text-blue-bright mb-3">MEDIA KREATIF</p>
            <h2 class="text-3xl md:text-5xl font-extrabold text-navy mb-4">
                Semua Info Naposo di <span class="text-blue-bright">Satu Tempat</span>
            </h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Ikuti kegiatan dan informasi terbaru kami melalui website dan media sosial</p>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Phone Mockup -->
            <div class="flex justify-center">
                <div class="relative">
                    <div class="w-80 h-[600px] bg-gradient-to-br from-navy to-blue-bright rounded-[3rem] p-4 shadow-2xl transform rotate-3">
                        <div class="w-full h-full bg-white rounded-[2.5rem] overflow-hidden">
                            <div class="h-full flex flex-col">
                                <div class="bg-navy p-4 text-white text-center">
                                    <p class="font-bold">{{ \App\Models\Setting::get('instagram', '@ekklesia.nhkbpmahanaimbatam') }}</p>
                                </div>
                                <div class="flex-1 grid grid-cols-2 gap-1 p-2">
                                    @for($i = 1; $i <= 6; $i++)
                                    <div class="bg-gradient-to-br from-navy/20 to-blue-bright/20 rounded-lg"></div>
                                    @endfor
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Features -->
            <div class="space-y-6">
                <div class="flex items-start space-x-4 scroll-reveal" style="animation-delay: 0.1s">
                    <div class="flex-shrink-0 w-12 h-12 bg-blue-bright/10 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-bright" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.477 2 2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.879V14.89h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.989C18.343 21.129 22 16.99 22 12c0-5.523-4.477-10-10-10z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg text-navy mb-1">Update Kegiatan</h3>
                        <p class="text-gray-600">Informasi terbaru tentang kegiatan dan acara Naposo</p>
                    </div>
                </div>
                
                <div class="flex items-start space-x-4 scroll-reveal" style="animation-delay: 0.2s">
                    <div class="flex-shrink-0 w-12 h-12 bg-blue-bright/10 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-bright" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg text-navy mb-1">Galeri Foto</h3>
                        <p class="text-gray-600">Dokumentasi lengkap setiap kegiatan dan momen berharga</p>
                    </div>
                </div>
                
                <div class="flex items-start space-x-4 scroll-reveal" style="animation-delay: 0.3s">
                    <div class="flex-shrink-0 w-12 h-12 bg-blue-bright/10 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-bright" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg text-navy mb-1">Kontak Mudah</h3>
                        <p class="text-gray-600">Hubungi kami kapan saja melalui WhatsApp dan Instagram</p>
                    </div>
                </div>
                
                <div class="flex items-start space-x-4 scroll-reveal" style="animation-delay: 0.4s">
                    <div class="flex-shrink-0 w-12 h-12 bg-blue-bright/10 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-bright" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg text-navy mb-1">Komunitas Aktif</h3>
                        <p class="text-gray-600">Bergabung dengan komunitas anak muda yang solid dan inspiring</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-12">
            <a href="{{ route('gallery') }}" class="inline-block border-2 border-navy text-navy px-8 py-3 rounded-pill font-semibold hover:bg-navy hover:text-white transition-all">
                Lihat Galeri
            </a>
        </div>
    </div>
</section>

<!-- Testimoni -->
<section class="py-20 bg-navy-dark scroll-reveal">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <p class="label-small text-cyan-bright mb-3">CERITA ANGGOTA</p>
            <h2 class="text-3xl md:text-5xl font-extrabold text-white mb-4">
                Cerita <span class="text-cyan-bright">Bertumbuh Bersama</span>
            </h2>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="glass-card p-8 rounded-card scroll-reveal" style="animation-delay: 0.1s">
                <div class="flex items-center mb-4">
                    <div class="w-16 h-16 bg-gradient-to-br from-cyan-bright to-blue-bright rounded-full mr-4"></div>
                    <div>
                        <h4 class="font-bold text-white">[NAMA ANGGOTA 1]</h4>
                        <p class="text-sm text-gray-300">[SEKTOR / ANGKATAN]</p>
                    </div>
                </div>
                <p class="text-gray-300 italic">"[KUTIPAN TESTIMONI ANGGOTA TENTANG PENGALAMAN DI NAPOSO]"</p>
            </div>
            
            <div class="glass-card p-8 rounded-card scroll-reveal" style="animation-delay: 0.2s">
                <div class="flex items-center mb-4">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-bright to-cyan-bright rounded-full mr-4"></div>
                    <div>
                        <h4 class="font-bold text-white">[NAMA ANGGOTA 2]</h4>
                        <p class="text-sm text-gray-300">[SEKTOR / ANGKATAN]</p>
                    </div>
                </div>
                <p class="text-gray-300 italic">"[KUTIPAN TESTIMONI ANGGOTA TENTANG PENGALAMAN DI NAPOSO]"</p>
            </div>
            
            <div class="glass-card p-8 rounded-card scroll-reveal" style="animation-delay: 0.3s">
                <div class="flex items-center mb-4">
                    <div class="w-16 h-16 bg-gradient-to-br from-cyan-bright to-navy rounded-full mr-4"></div>
                    <div>
                        <h4 class="font-bold text-white">[NAMA ANGGOTA 3]</h4>
                        <p class="text-sm text-gray-300">[SEKTOR / ANGKATAN]</p>
                    </div>
                </div>
                <p class="text-gray-300 italic">"[KUTIPAN TESTIMONI ANGGOTA TENTANG PENGALAMAN DI NAPOSO]"</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="relative min-h-[500px] flex items-center justify-center overflow-hidden scroll-reveal">
    <div class="absolute inset-0 bg-gradient-to-br from-navy via-navy-dark to-blue-bright"></div>
    <div class="absolute inset-0 opacity-20">
        <div class="absolute top-1/4 left-1/4 w-64 h-64 bg-cyan-bright rounded-full blur-3xl"></div>
        <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-blue-bright rounded-full blur-3xl"></div>
    </div>
    
    <div class="relative z-10 text-center px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto">
        <h2 class="text-4xl md:text-6xl font-extrabold text-white mb-4">
            SIAP BERTUMBUH BERSAMA?
        </h2>
        <p class="text-2xl md:text-3xl text-cyan-bright font-semibold mb-4">
            Mari Bergabung di Naposo Ekklesia
        </p>
        <p class="text-xl text-gray-300 mb-8">
            Ayo menjadi bagian dari keluarga besar Naposo dan bertumbuh bersama dalam iman
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('contact') }}#join" class="bg-blue-bright text-white px-8 py-4 rounded-pill font-semibold hover:bg-cyan-bright transition-all hover:scale-105 shadow-lg">
                Gabung Sekarang
            </a>
            <a href="{{ route('contact') }}" class="border-2 border-white text-white px-8 py-4 rounded-pill font-semibold hover:bg-white hover:text-navy transition-all">
                Hubungi Kami
            </a>
        </div>
    </div>
</section>

<x-footer />

@push('styles')
<style>
    [x-cloak] { display: none !important; }

    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background-color: rgba(200, 200, 200, 0.6);
        border-radius: 4px;
    }
    
    @keyframes scaleUp {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }
    .animate-scale-up {
        animation: scaleUp 0.2s ease-out;
    }

    @keyframes fade-in {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .animate-fade-in {
        animation: fade-in 1s ease-out;
    }
</style>
@endpush

@push('scripts')
<script src="{{ asset('js/agenda-whatsapp-share.js') }}" defer></script>
<script>
function publicCalendar() {
    return {
        currentDate: new Date(2026, 10, 1), // November 2026 default
        today: new Date(),
        blankDays: [],
        daysInMonth: [],
        selectedDay: 2, // default select 2 (Latihan)
        activeFilter: 'all',
        showModal: false,
        activeModalEvent: null,
        isPreparingPosterShare: false,
        posterShareError: '',
        posterPreviewError: false,

        events: @json($calendarEvents),

        initCalendar() {
            this.currentDate = new Date(2026, 10, 1);
            this.calculateCalendar();
            // Default select date 2 if present
            const curMonthEvents = this.events.filter(e => e.month === 10 && e.year === 2026);
            if (curMonthEvents.some(e => e.day === 2)) {
                this.selectedDay = 2;
            } else if (curMonthEvents.length > 0) {
                this.selectedDay = curMonthEvents[0].day;
            } else {
                this.selectedDay = 1;
            }
        },

        calculateCalendar() {
            const year = this.currentDate.getFullYear();
            const month = this.currentDate.getMonth();
            const firstDayIndex = new Date(year, month, 1).getDay();
            const totalDays = new Date(year, month + 1, 0).getDate();

            this.blankDays = Array.from({ length: firstDayIndex }, (_, i) => i);
            this.daysInMonth = Array.from({ length: totalDays }, (_, i) => i + 1);
        },

        get monthYearTitle() {
            const monthNames = [
                'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
            ];
            return monthNames[this.currentDate.getMonth()] + ' ' + this.currentDate.getFullYear();
        },

        get filteredEvents() {
            const curMonth = this.currentDate.getMonth();
            const curYear = this.currentDate.getFullYear();
            return this.events.filter(e => {
                const matchDate = e.month === curMonth && e.year === curYear;
                const matchCat = this.activeFilter === 'all' || e.category === this.activeFilter;
                return matchDate && matchCat;
            });
        },

        get filteredEventsCount() {
            return this.filteredEvents.length;
        },

        get upcomingEvents() {
            const curMonth = this.currentDate.getMonth();
            const curYear = this.currentDate.getFullYear();
            return this.events
                .filter(e => (e.year > curYear) || (e.year === curYear && e.month >= curMonth))
                .sort((a, b) => new Date(a.date) - new Date(b.date));
        },

        get selectedEvents() {
            const curMonth = this.currentDate.getMonth();
            const curYear = this.currentDate.getFullYear();
            return this.events.filter(e => e.day === this.selectedDay && e.month === curMonth && e.year === curYear);
        },

        get selectedDateFormatted() {
            const d = new Date(this.currentDate.getFullYear(), this.currentDate.getMonth(), this.selectedDay);
            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            return `${days[d.getDay()]}, ${this.selectedDay} ${months[d.getMonth()]}`;
        },

        prevMonth() {
            this.currentDate = new Date(this.currentDate.getFullYear(), this.currentDate.getMonth() - 1, 1);
            this.calculateCalendar();
            this.autoSelectFirstEvent();
        },

        nextMonth() {
            this.currentDate = new Date(this.currentDate.getFullYear(), this.currentDate.getMonth() + 1, 1);
            this.calculateCalendar();
            this.autoSelectFirstEvent();
        },

        goToToday() {
            this.currentDate = new Date();
            this.calculateCalendar();
            this.selectedDay = this.currentDate.getDate();
        },

        autoSelectFirstEvent() {
            const curEvents = this.filteredEvents;
            if (curEvents.length > 0) {
                this.selectedDay = curEvents[0].day;
            } else {
                this.selectedDay = 1;
            }
        },

        setCategoryFilter(cat) {
            this.activeFilter = cat;
        },

        selectDate(day) {
            this.selectedDay = day;
        },

        hasEvents(day) {
            return this.getEventsForDate(day).length > 0;
        },

        getEventsForDate(day) {
            const curMonth = this.currentDate.getMonth();
            const curYear = this.currentDate.getFullYear();
            return this.events.filter(e => {
                const matchDay = e.day === day && e.month === curMonth && e.year === curYear;
                const matchCat = this.activeFilter === 'all' || e.category === this.activeFilter;
                return matchDay && matchCat;
            });
        },

        getFirstEvent(day) {
            const evs = this.getEventsForDate(day);
            return evs.length > 0 ? evs[0] : { color: '#1E6BFF', category_label: 'Event' };
        },

        isToday(day) {
            const today = new Date();
            return today.getDate() === day &&
                   today.getMonth() === this.currentDate.getMonth() &&
                   today.getFullYear() === this.currentDate.getFullYear();
        },

        isSunday(day) {
            const d = new Date(this.currentDate.getFullYear(), this.currentDate.getMonth(), day);
            return d.getDay() === 0;
        },

        openEventModal(event) {
            this.activeModalEvent = event;
            this.showModal = true;
            this.posterShareError = '';
            this.isPreparingPosterShare = false;
            this.posterPreviewError = false;

            if (event.poster_url && window.agendaWhatsAppShare.supportsFileSharing()) {
                this.isPreparingPosterShare = true;
                window.agendaWhatsAppShare.prepare(event).then(() => {
                    if (this.activeModalEvent && this.activeModalEvent.id === event.id) {
                        this.isPreparingPosterShare = false;
                    }
                }).catch(error => {
                    console.error('Poster agenda gagal disiapkan untuk dibagikan.', error);
                    if (this.activeModalEvent && this.activeModalEvent.id === event.id) {
                        this.isPreparingPosterShare = false;
                        this.posterShareError = 'Poster tidak dapat disiapkan sebagai gambar. Anda masih dapat mengirim tautannya melalui WhatsApp atau mengunduh poster.';
                    }
                });
            }
        },

        shareAgenda(event) {
            this.posterShareError = '';
            const result = window.agendaWhatsAppShare.share(event);
            if (result && typeof result.catch === 'function') {
                result.catch(error => {
                    if (error.name === 'AbortError') return;
                    console.error('Berbagi agenda gagal.', error);
                    if (this.activeModalEvent && this.activeModalEvent.id === event.id) {
                        this.posterShareError = 'Berbagi tidak berhasil. Coba lagi atau unduh poster untuk dikirim secara manual.';
                    }
                });
            }
        },

        getCategoryBgClass(category) {
            switch(category) {
                case 'latihan': return 'bg-emerald-50 text-emerald-900 border-emerald-500 hover:bg-emerald-100';
                case 'ibadah': return 'bg-blue-50 text-blue-900 border-blue-600 hover:bg-blue-100';
                case 'fellowship': return 'bg-amber-50 text-amber-900 border-amber-500 hover:bg-amber-100';
                case 'pelayanan': return 'bg-purple-50 text-purple-900 border-purple-600 hover:bg-purple-100';
                case 'rapat': return 'bg-pink-50 text-pink-900 border-pink-500 hover:bg-pink-100';
                case 'khusus': return 'bg-cyan-50 text-cyan-900 border-cyan-500 hover:bg-cyan-100';
                default: return 'bg-blue-50 text-blue-900 border-blue-500 hover:bg-blue-100';
            }
        },

        getCategoryBadgeClass(category) {
            switch(category) {
                case 'latihan': return 'bg-emerald-100 text-emerald-800';
                case 'ibadah': return 'bg-blue-100 text-blue-800';
                case 'fellowship': return 'bg-amber-100 text-amber-800';
                case 'pelayanan': return 'bg-purple-100 text-purple-800';
                case 'rapat': return 'bg-pink-100 text-pink-800';
                case 'khusus': return 'bg-cyan-100 text-cyan-800';
                default: return 'bg-blue-100 text-blue-800';
            }
        },

        formatDateIndo(dateStr) {
            if (!dateStr) return '';
            const d = new Date(dateStr);
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            return `${d.getDate()} ${months[d.getMonth()]} ${d.getFullYear()}`;
        },

        formatDateIndoFull(dateStr) {
            if (!dateStr) return '';
            const d = new Date(dateStr);
            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            return `${days[d.getDay()]}, ${d.getDate()} ${months[d.getMonth()]} ${d.getFullYear()}`;
        }
    };
}
</script>
@endpush
@endsection
