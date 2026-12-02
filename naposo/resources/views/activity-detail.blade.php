@extends('layouts.app')

@section('title', $activity->title . ' - Kegiatan Naposo Ekklesia HKBP Mahanaim')

@section('content')
<x-navbar />
<div class="h-20"></div>

<!-- Main Detail Page Component with Alpine.js -->
<div 
    id="activity-detail-page"
    x-data="{ 
        lightboxOpen: false, 
        lightboxImage: '{{ $activity->poster_path ? Storage::url($activity->poster_path) : '' }}',
        lightboxCaption: '{{ addslashes($activity->title) }}',
        copied: false,
        openLightbox(url, caption) {
            this.lightboxImage = url;
            this.lightboxCaption = caption;D:\web_ekklesia\naposo
            this.lightboxOpen = true;
        },
        copyLink() {
            navigator.clipboard.writeText(window.location.href);
            this.copied = true;
            setTimeout(() => { this.copied = false; }, 2500);
        }
    }"
    class="min-h-screen bg-light-bg"
>

    <!-- Breadcrumb Header Bar -->
    <div class="bg-white border-b border-slate-200 py-3.5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center text-xs sm:text-sm font-medium text-slate-500 overflow-x-auto whitespace-nowrap">
                <a href="{{ route('home') }}" class="hover:text-blue-bright transition-colors flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span>Beranda</span>
                </a>
                <span class="mx-2 text-slate-300">/</span>
                <a href="{{ route('activities') }}" class="hover:text-blue-bright transition-colors">
                    Kegiatan
                </a>
                <span class="mx-2 text-slate-300">/</span>
                <span class="text-blue-bright font-semibold">
                    {{ $activity->category_meta['label'] }}
                </span>
                <span class="mx-2 text-slate-300">/</span>
                <span class="text-navy font-bold truncate max-w-xs sm:max-w-md">
                    {{ $activity->title }}
                </span>
            </nav>
        </div>
    </div>

    <!-- Hero Section -->
    <section class="relative bg-gradient-to-br from-navy-dark via-navy to-[#0F2D6B] py-12 md:py-16 overflow-hidden text-white">
        <!-- Ambient Glowing Orbs -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden opacity-25">
            <div class="absolute -top-16 -left-16 w-80 h-80 bg-cyan-bright/30 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute -bottom-16 -right-16 w-80 h-80 bg-blue-bright/30 rounded-full blur-3xl animate-pulse" style="animation-delay: 1.5s;"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-purple-500/10 rounded-full blur-3xl"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-4xl">
                <!-- Badges Row & Navigation Back -->
                <div class="flex flex-wrap items-center gap-3 mb-6">
                    <a href="{{ route('activities') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/10 hover:bg-white/20 text-white text-xs font-semibold backdrop-blur-md border border-white/20 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                        Semua Kegiatan
                    </a>

                    <!-- Category Badge -->
                    <span class="px-3.5 py-1.5 rounded-full text-xs font-black uppercase tracking-wider {{ $activity->category_meta['badge'] }} shadow-md border border-white/20">
                        {{ $activity->category_meta['label'] }}
                    </span>

                    <!-- Status Badge -->
                    <span class="px-3.5 py-1.5 rounded-full text-xs font-bold {{ $activity->status_badge }} border border-white/20 shadow-md inline-flex items-center gap-1.5">
                        @if($activity->status === 'upcoming')
                            <span class="relative flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-300"></span>
                            </span>
                        @elseif($activity->status === 'today')
                            <span class="w-2 h-2 rounded-full bg-cyan-300 animate-pulse"></span>
                        @endif
                        {{ $activity->status_label }}
                    </span>
                </div>

                <!-- Activity Title -->
                <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-black text-white tracking-tight leading-tight mb-6">
                    {{ $activity->title }}
                </h1>

                <!-- Key Meta Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4 max-w-3xl pt-4 border-t border-white/15">
                    <!-- Date -->
                    <div class="flex items-center gap-3 bg-white/10 backdrop-blur-md px-4 py-3 rounded-2xl border border-white/15">
                        <div class="w-10 h-10 rounded-xl bg-cyan-bright/20 text-cyan-bright flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-[10px] sm:text-xs text-slate-300 uppercase tracking-wider font-semibold">Tanggal</p>
                            <p class="text-sm sm:text-base font-bold text-white">{{ $activity->formatted_date }}</p>
                        </div>
                    </div>

                    <!-- Time -->
                    <div class="flex items-center gap-3 bg-white/10 backdrop-blur-md px-4 py-3 rounded-2xl border border-white/15">
                        <div class="w-10 h-10 rounded-xl bg-blue-bright/20 text-blue-300 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-[10px] sm:text-xs text-slate-300 uppercase tracking-wider font-semibold">Waktu</p>
                            <p class="text-sm sm:text-base font-bold text-white">{{ $activity->time ?? '19:00 WIB' }}</p>
                        </div>
                    </div>

                    <!-- Location -->
                    <div class="flex items-center gap-3 bg-white/10 backdrop-blur-md px-4 py-3 rounded-2xl border border-white/15">
                        <div class="w-10 h-10 rounded-xl bg-emerald-400/20 text-emerald-300 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] sm:text-xs text-slate-300 uppercase tracking-wider font-semibold">Tempat</p>
                            <p class="text-sm sm:text-base font-bold text-white truncate">{{ $activity->location }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content Section: 2 Column Layout -->
    <section class="py-12 md:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
                
                <!-- LEFT COLUMN: Main Information (8 cols) -->
                <div class="lg:col-span-8 space-y-10">

                    <!-- Poster Card (Ultra HD with Lightbox Preview) -->
                    @if($activity->poster_path)
                    <div class="bg-white rounded-3xl p-3 sm:p-4 shadow-sm border border-slate-200/80 group">
                        <div class="relative rounded-2xl overflow-hidden bg-slate-900 aspect-video sm:aspect-[16/9] flex items-center justify-center">
                            <img 
                                src="{{ Storage::url($activity->poster_path) }}" 
                                alt="{{ $activity->title }}" 
                                class="w-full h-full object-contain object-center transition-transform duration-700 group-hover:scale-102"
                            >
                            
                            <!-- Lightbox Trigger Overlay -->
                            <div 
                                @click="openLightbox('{{ Storage::url($activity->poster_path) }}', '{{ addslashes($activity->title) }}')"
                                class="absolute inset-0 bg-navy/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center cursor-pointer backdrop-blur-[2px]"
                            >
                                <span class="px-5 py-2.5 rounded-full bg-white/90 text-navy font-bold text-sm shadow-xl flex items-center gap-2 transform translate-y-2 group-hover:translate-y-0 transition-transform duration-300">
                                    <svg class="w-5 h-5 text-blue-bright" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                                    </svg>
                                    Klik untuk Perbesar Poster
                                </span>
                            </div>
                        </div>
                        <div class="px-3 py-2 text-xs text-slate-400 flex items-center justify-between">
                            <span>Poster Resmi Kegiatan Naposo Ekklesia</span>
                            <button 
                                @click="openLightbox('{{ Storage::url($activity->poster_path) }}', '{{ addslashes($activity->title) }}')"
                                class="text-blue-bright hover:underline font-semibold flex items-center gap-1"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/>
                                </svg>
                                Perbesar
                            </button>
                        </div>
                    </div>
                    @else
                    <!-- Fallback Visual Banner when no poster is uploaded -->
                    <div class="bg-gradient-to-br from-[#0B1E48] via-[#0F2D6B] to-[#123E8F] rounded-3xl p-8 sm:p-12 text-white shadow-sm border border-blue-600/30 relative overflow-hidden text-center">
                        <div class="absolute inset-0 opacity-10 flex items-center justify-center pointer-events-none">
                            <svg class="w-96 h-96 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 14h-2v-4H7v-2h4V6h2v4h4v2h-4v4z"/>
                            </svg>
                        </div>
                        <div class="relative z-10 max-w-xl mx-auto flex flex-col items-center">
                            <div class="w-20 h-20 rounded-3xl bg-white/10 backdrop-blur-md border border-white/25 flex items-center justify-center text-4xl mb-4 shadow-xl">
                                @if($activity->category === 'latihan') 🎵
                                @elseif($activity->category === 'fellowship') 🤝
                                @elseif($activity->category === 'pelayanan') ❤️
                                @elseif($activity->category === 'rapat') 📋
                                @elseif($activity->category === 'khusus') ✨
                                @else ⛪
                                @endif
                            </div>
                            <span class="inline-block px-3.5 py-1 rounded-full text-xs font-black uppercase tracking-wider {{ $activity->category_meta['badge'] }} mb-3 shadow-md">
                                {{ $activity->category_meta['label'] }}
                            </span>
                            <h3 class="text-2xl sm:text-3xl font-extrabold text-white mb-3 leading-tight">{{ $activity->title }}</h3>
                            <p class="text-slate-300 text-sm leading-relaxed max-w-md">
                                {{ $activity->formatted_date }} • {{ $activity->time ?? '19:00 WIB' }} • {{ $activity->location }}
                            </p>
                        </div>
                    </div>
                    @endif

                    <!-- About / Description Card -->
                    <div class="bg-white rounded-3xl p-6 sm:p-8 md:p-10 shadow-sm border border-slate-200/80">
                        <div class="flex items-center gap-3.5 pb-6 mb-6 border-b border-slate-100">
                            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-bright flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-2xl font-black text-navy">Tentang Kegiatan</h2>
                                <p class="text-xs sm:text-sm text-slate-500 font-medium">Informasi rincian, maksud, dan tujuan pelaksanaan kegiatan</p>
                            </div>
                        </div>

                        <!-- Description Text -->
                        <div class="prose prose-slate max-w-none text-slate-700 leading-relaxed text-base sm:text-lg">
                            @if($activity->description)
                                {!! nl2br(e($activity->description)) !!}
                            @else
                                <p class="text-slate-400 italic">Belum ada keterangan rinci yang ditambahkan untuk kegiatan ini.</p>
                            @endif
                        </div>
                    </div>

                    <!-- Practical Guidelines & Highlight Box -->
                    <div class="bg-gradient-to-br from-blue-50/70 via-cyan-50/30 to-white rounded-3xl p-6 sm:p-8 border border-blue-100 shadow-sm">
                        <h3 class="text-lg font-black text-navy mb-4 flex items-center gap-2">
                            <span class="text-blue-bright">📌</span> Panduan & Catatan Kehadiran
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div class="bg-white p-4 rounded-2xl border border-blue-100/80 shadow-xs">
                                <div class="w-8 h-8 rounded-xl bg-blue-100 text-blue-bright flex items-center justify-center font-bold text-sm mb-2">
                                    👔
                                </div>
                                <h4 class="font-bold text-navy text-sm mb-1">Pakaian / Dresscode</h4>
                                <p class="text-xs text-slate-600 leading-relaxed">Sopan, rapi, dan pantas untuk kegiatan persekutuan rumah doa.</p>
                            </div>
                            <div class="bg-white p-4 rounded-2xl border border-blue-100/80 shadow-xs">
                                <div class="w-8 h-8 rounded-xl bg-cyan-100 text-cyan-bright flex items-center justify-center font-bold text-sm mb-2">
                                    📖
                                </div>
                                <h4 class="font-bold text-navy text-sm mb-1">Perlengkapan</h4>
                                <p class="text-xs text-slate-600 leading-relaxed">Membawa Alkitab, buku catatan, atau aplikasi Alkitab digital.</p>
                            </div>
                            <div class="bg-white p-4 rounded-2xl border border-blue-100/80 shadow-xs">
                                <div class="w-8 h-8 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center font-bold text-sm mb-2">
                                    ⏰
                                </div>
                                <h4 class="font-bold text-navy text-sm mb-1">Waktu Kehadiran</h4>
                                <p class="text-xs text-slate-600 leading-relaxed">Hadir 15 menit lebih awal untuk persiapan hati dan doa bersama.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Venue & Location Details Card -->
                    <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-200/80">
                        <div class="flex items-center justify-between gap-4 pb-6 mb-6 border-b border-slate-100">
                            <div class="flex items-center gap-3.5">
                                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-2xl font-black text-navy">Lokasi & Tempat Acara</h2>
                                    <p class="text-xs sm:text-sm text-slate-500 font-medium">Petunjuk lokasi dan tempat kegiatan berlangsung</p>
                                </div>
                            </div>

                            <a href="{{ $activity->google_maps_url }}" 
                               target="_blank" 
                               rel="noopener noreferrer"
                               class="hidden sm:inline-flex items-center gap-2 px-4 py-2.5 bg-slate-100 hover:bg-blue-bright hover:text-white text-navy text-xs font-bold rounded-xl transition-all">
                                <span>Petunjuk Arah</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                            </a>
                        </div>

                        <div class="bg-slate-50 rounded-2xl p-5 border border-slate-200/80 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 rounded-xl bg-white shadow-xs border border-slate-200 flex items-center justify-center flex-shrink-0 text-red-500 mt-0.5">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-extrabold text-navy text-base sm:text-lg">{{ $activity->location }}</h4>
                                    <p class="text-xs sm:text-sm text-slate-500 mt-1">HKBP Mahanaim Batam • Resort Mahanaim Distrik XX Kepri</p>
                                </div>
                            </div>

                            <a href="{{ $activity->google_maps_url }}" 
                               target="_blank" 
                               rel="noopener noreferrer"
                               class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-blue-bright text-white text-xs font-bold rounded-xl hover:bg-navy transition-all shadow-md shadow-blue-500/20">
                                <span>Buka Google Maps</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Gallery Photos Section (if exists) -->
                    @if($activity->galleryPhotos && $activity->galleryPhotos->count() > 0)
                    <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-200/80">
                        <div class="flex items-center gap-3.5 pb-6 mb-6 border-b border-slate-100">
                            <div class="w-12 h-12 rounded-2xl bg-cyan-50 text-cyan-bright flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-2xl font-black text-navy">Dokumentasi & Galeri</h2>
                                <p class="text-xs sm:text-sm text-slate-500 font-medium">Momen kebersamaan dan kenangan pelayanan dalam kegiatan ini</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($activity->galleryPhotos as $photo)
                            <div 
                                @click="openLightbox('{{ Storage::url($photo->image_path) }}', '{{ addslashes($photo->title ?? $activity->title) }}')"
                                class="group relative aspect-square rounded-2xl overflow-hidden bg-slate-100 cursor-pointer border border-slate-200 hover:shadow-lg transition-all duration-300"
                            >
                                <img 
                                    src="{{ Storage::url($photo->image_path) }}" 
                                    alt="{{ $photo->title ?? $activity->title }}" 
                                    loading="lazy"
                                    class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-500 ease-out"
                                >
                                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-3">
                                    <p class="text-white text-xs font-semibold line-clamp-1">
                                        {{ $photo->title ?? $activity->title }}
                                    </p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                </div>

                <!-- RIGHT COLUMN: Sticky Action Sidebar (4 cols) -->
                <div class="lg:col-span-4 space-y-6 lg:sticky lg:top-28">

                    @if($activity->requires_registration)
                    <!-- Registration Card - More Prominent with Gradient -->
                    <div id="pendaftaran" class="bg-gradient-to-br from-blue-50 via-white to-cyan-50 rounded-3xl p-6 sm:p-7 shadow-2xl border-2 border-blue-200 relative overflow-hidden">
                        <!-- Decorative Background -->
                        <div class="absolute top-0 right-0 w-40 h-40 bg-blue-100/40 rounded-full blur-3xl -z-0"></div>
                        <div class="absolute bottom-0 left-0 w-32 h-32 bg-cyan-100/40 rounded-full blur-2xl -z-0"></div>
                        
                        <div class="relative z-10">
                            <div class="flex items-start justify-between gap-4 pb-5 mb-5 border-b-2 border-blue-100">
                                <div>
                                    <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-blue-bright/10 rounded-full mb-2">
                                        <svg class="w-4 h-4 text-blue-bright" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                                        </svg>
                                        <span class="text-xs font-bold uppercase tracking-wider text-blue-bright">Untuk Anggota</span>
                                    </div>
                                    <h2 class="text-2xl font-black text-navy">Daftar Kegiatan</h2>
                                    <p class="text-sm text-slate-600 mt-1">Ikuti kegiatan dengan mendaftar di bawah</p>
                                </div>
                                <div class="rounded-2xl bg-gradient-to-br from-blue-bright to-navy px-4 py-3 text-right shadow-lg">
                                    <p class="text-2xl font-black text-white">{{ $activity->registration_count }}{{ $activity->max_participants ? ' / ' . $activity->max_participants : '' }}</p>
                                    <p class="text-[10px] font-semibold text-cyan-200 uppercase tracking-wider">Terdaftar</p>
                                </div>
                            </div>
                        
                        <div class="relative z-10">
                            @if(session('registration_success'))
                            <!-- Success Message with Animation -->
                            <div role="status" class="mb-5 rounded-2xl border-2 border-emerald-300 bg-gradient-to-r from-emerald-50 to-teal-50 px-5 py-4 shadow-lg animate-bounce-once">
                                <div class="flex items-start gap-3">
                                    <div class="w-10 h-10 rounded-full bg-emerald-500 flex items-center justify-center flex-shrink-0">
                                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-base font-black text-emerald-900">Pendaftaran Berhasil! 🎉</p>
                                        <p class="text-sm text-emerald-700 mt-1">{{ session('registration_success') }}</p>
                                    </div>
                                </div>
                            </div>
                            @endif

                            @if($errors->has('registration'))
                            <!-- Error Message -->
                            <div role="alert" class="mb-5 rounded-2xl border-2 border-red-300 bg-gradient-to-r from-red-50 to-orange-50 px-5 py-4 shadow-lg">
                                <div class="flex items-start gap-3">
                                    <div class="w-10 h-10 rounded-full bg-red-500 flex items-center justify-center flex-shrink-0">
                                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M13 13h-2V7h2m0 10h-2v-2h2M12 2A10 10 0 0 0 2 12a10 10 0 0 0 10 10 10 10 0 0 0 10-10A10 10 0 0 0 12 2z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-base font-black text-red-900">Pendaftaran Gagal</p>
                                        <p class="text-sm text-red-700 mt-1">{{ $errors->first('registration') }}</p>
                                    </div>
                                </div>
                            </div>
                            @endif

                        <div class="relative z-10">
                            @if($activity->is_registration_open)
                            <!-- Instructions Box -->
                            <div class="bg-blue-50 border-l-4 border-blue-bright rounded-lg p-4 mb-5">
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-full bg-blue-bright/10 flex items-center justify-center flex-shrink-0 mt-0.5">
                                        <svg class="w-4 h-4 text-blue-bright" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M13 9h-2V7h2m0 10h-2v-6h2m-1-9A10 10 0 0 0 2 12a10 10 0 0 0 10 10 10 10 0 0 0 10-10A10 10 0 0 0 12 2z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-navy mb-1">Cara Mendaftar:</p>
                                        <p class="text-sm text-slate-700 leading-relaxed">
                                            Isi formulir di bawah dengan nama lengkap Anda. Setelah mendaftar, nama Anda akan muncul di daftar peserta.
                                        </p>
                                        @if($activity->registration_deadline)
                                        <p class="mt-2 text-xs font-bold text-amber-700 flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10 10-4.5 10-10S17.5 2 12 2zm4.2 14.2L11 13V7h1.5v5.2l4.5 2.7-.8 1.3z"/>
                                            </svg>
                                            Batas: {{ $activity->registration_deadline->locale('id')->isoFormat('D MMMM Y, HH:mm') }}
                                        </p>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Registration Form -->
                            <form method="POST" action="{{ route('activity.register', $activity) }}" class="space-y-4">
                                @csrf
                                <div>
                                    <label for="registration_name" class="block text-sm font-bold text-navy mb-2 flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-blue-bright" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                                        </svg>
                                        Nama Lengkap <span class="text-red-500">*</span>
                                    </label>
                                    <input id="registration_name" name="name" type="text" value="{{ old('name') }}" required maxlength="255" autocomplete="name"
                                           class="w-full rounded-xl border-2 border-slate-300 px-4 py-3.5 text-sm font-medium focus:border-blue-bright focus:outline-none focus:ring-4 focus:ring-blue-100 transition-all"
                                           placeholder="Contoh: Johanes Sitanggang">
                                    @error('name')<p class="mt-2 text-xs text-red-600 font-semibold">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label for="registration_notes" class="block text-sm font-bold text-navy mb-2 flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-slate-500" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M20 2H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h14l4 4V4c0-1.1-.9-2-2-2zm-2 12H6v-2h12v2zm0-3H6V9h12v2zm0-3H6V6h12v2z"/>
                                        </svg>
                                        Catatan <span class="text-slate-400 font-normal text-xs">(opsional)</span>
                                    </label>
                                    <textarea id="registration_notes" name="notes" rows="3" maxlength="500"
                                              class="w-full rounded-xl border-2 border-slate-300 px-4 py-3 text-sm font-medium focus:border-blue-bright focus:outline-none focus:ring-4 focus:ring-blue-100 transition-all resize-none"
                                              placeholder="Contoh: Saya bisa bantu persiapan sebelum acara">{{ old('notes') }}</textarea>
                                    @error('notes')<p class="mt-2 text-xs text-red-600 font-semibold">{{ $message }}</p>@enderror
                                    <p class="mt-1.5 text-xs text-slate-500">Bisa diisi untuk koordinasi dengan pengurus</p>
                                </div>
                                <button type="submit" class="w-full inline-flex items-center justify-center gap-3 rounded-xl bg-gradient-to-r from-blue-bright via-blue-600 to-navy px-6 py-4 text-base font-extrabold text-white shadow-xl shadow-blue-500/30 transition-all hover:shadow-2xl hover:shadow-blue-500/40 hover:scale-[1.02] active:scale-[0.98] focus:outline-none focus:ring-4 focus:ring-blue-300 focus:ring-offset-2">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                                    </svg>
                                    <span>Daftar Kegiatan Sekarang</span>
                                </button>
                            </form>
                            @else
                            <!-- Registration Closed Message -->
                            <div class="rounded-xl bg-slate-100 border-2 border-slate-200 p-5 text-center">
                                <div class="w-14 h-14 rounded-full bg-slate-200 flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-7 h-7 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                </div>
                                <p class="text-base font-bold text-navy mb-1">Pendaftaran Ditutup</p>
                                <p class="text-sm text-slate-600">
                                    @if($activity->date->isBefore(today()))
                                        Kegiatan ini sudah terlaksana.
                                    @elseif($activity->registration_deadline && now()->greaterThanOrEqualTo($activity->registration_deadline))
                                        Batas waktu pendaftaran telah berakhir.
                                    @else
                                        Kuota peserta sudah penuh. Terima kasih!
                                    @endif
                                </p>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Registered Participants List -->
                    @if($activity->registration_count > 0)
                    <div class="bg-white rounded-3xl p-6 sm:p-7 shadow-sm border border-slate-200/80">
                        <div class="flex items-center gap-3 pb-4 mb-4 border-b border-slate-100">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-black text-navy">Daftar Peserta</h3>
                                <p class="text-xs text-slate-500">{{ $activity->registration_count }} anggota terdaftar</p>
                            </div>
                        </div>
                        <div class="space-y-2 max-h-96 overflow-y-auto">
                            @forelse($activity->registrations()->where('status', 'confirmed')->orderBy('created_at')->get() as $registration)
                            <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 hover:bg-slate-100 transition-colors">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-bright to-cyan-bright text-white flex items-center justify-center font-bold text-sm flex-shrink-0">
                                    {{ $loop->iteration }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="font-bold text-navy text-sm truncate">{{ $registration->name }}</p>
                                    @if($registration->notes)
                                    <p class="text-xs text-slate-500 truncate">{{ $registration->notes }}</p>
                                    @endif
                                </div>
                                <div class="text-right flex-shrink-0">
                                    <p class="text-[10px] text-slate-400 font-medium">
                                        {{ $registration->created_at->locale('id')->diffForHumans() }}
                                    </p>
                                </div>
                            </div>
                            @empty
                            <p class="text-sm text-slate-400 text-center py-4">Belum ada peserta terdaftar</p>
                            @endforelse
                        </div>
                    </div>
                    @endif
                    @endif

                    <!-- Event Information Card -->
                    <div class="bg-white rounded-3xl p-6 sm:p-7 shadow-sm border border-slate-200/80 space-y-6">
                        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Ringkasan Acara</span>
                            <span class="px-2.5 py-1 rounded-full text-xs font-extrabold {{ $activity->category_meta['badge'] }}">
                                {{ $activity->category_meta['label'] }}
                            </span>
                        </div>

                        <!-- Schedule Items -->
                        <div class="space-y-4">
                            <!-- Date Row -->
                            <div class="flex items-start gap-3">
                                <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-bright flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-400 font-medium">Hari & Tanggal</p>
                                    <p class="text-sm font-bold text-navy">{{ $activity->formatted_date }}</p>
                                </div>
                            </div>

                            <!-- Time Row -->
                            <div class="flex items-start gap-3">
                                <div class="w-9 h-9 rounded-xl bg-cyan-50 text-cyan-bright flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-400 font-medium">Waktu Mulai</p>
                                    <p class="text-sm font-bold text-navy">{{ $activity->time ?? '19:00 WIB' }}</p>
                                </div>
                            </div>

                            <!-- Venue Row -->
                            <div class="flex items-start gap-3">
                                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-400 font-medium">Lokasi Kegiatan</p>
                                    <p class="text-sm font-bold text-navy leading-snug">{{ $activity->location }}</p>
                                </div>
                            </div>

                            <!-- Organizer Row -->
                            <div class="flex items-start gap-3">
                                <div class="w-9 h-9 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-400 font-medium">Penyelenggara</p>
                                    <p class="text-sm font-bold text-navy leading-snug">Naposo Ekklesia HKBP Mahanaim</p>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="pt-4 border-t border-slate-100 space-y-3">
                            <!-- Add to Google Calendar -->
                            <a href="{{ $activity->google_calendar_url }}" 
                               target="_blank" 
                               rel="noopener noreferrer"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3.5 bg-gradient-to-r from-blue-bright to-navy text-white text-sm font-bold rounded-2xl hover:shadow-lg hover:shadow-blue-500/25 hover:scale-[1.02] active:scale-[0.98] transition-all duration-200">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span>Simpan ke Google Calendar</span>
                            </a>

                            <!-- Share to WhatsApp -->
                            <a href="https://api.whatsapp.com/send?text={{ urlencode('Halo rekan pemuda! Yuk ikuti kegiatan: *' . $activity->title . "*\n📅 Tanggal: " . $activity->formatted_date . "\n⏰ Waktu: " . ($activity->time ?? '19:00 WIB') . "\n📍 Lokasi: " . $activity->location . "\n\nInformasi lengkap: " . url()->current()) }}" 
                               target="_blank" 
                               rel="noopener noreferrer"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3.5 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-bold rounded-2xl hover:shadow-lg hover:shadow-emerald-500/25 hover:scale-[1.02] active:scale-[0.98] transition-all duration-200">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.312.045-.694.074-2.146-.525-1.745-.722-2.884-2.484-2.971-2.6-.088-.117-.706-.94-.706-1.792 0-.853.448-1.273.608-1.446.16-.174.348-.217.464-.217.116 0 .232.001.333.006.106.005.249-.04.39.299.144.35.493 1.202.536 1.29.043.087.072.19.014.305-.058.115-.088.19-.175.29-.087.102-.183.227-.261.305-.088.087-.179.182-.077.357.101.174.45 1.082 1.488 1.57.18.086.326.138.438.174.183.058.35.05.482.03.147-.022.45-.184.513-.362.064-.178.064-.33.045-.362-.019-.033-.072-.054-.144-.09zM12 2C6.477 2 2 6.477 2 12c0 1.89.525 3.66 1.438 5.168L2 22l4.981-1.411A9.957 9.957 0 0012 22c5.523 0 10-4.477 10-10S17.523 2 12 2z"/>
                                </svg>
                                <span>Bagikan ke WhatsApp</span>
                            </a>

                            <!-- Copy Link with Toast notification -->
                            <button 
                                @click="copyLink()"
                                class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold rounded-2xl transition-all duration-200">
                                <svg x-show="!copied" class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/>
                                </svg>
                                <svg x-show="copied" x-cloak class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span x-text="copied ? 'Tautan Berhasil Disalin!' : 'Salin Tautan Kegiatan'"></span>
                            </button>
                        </div>
                    </div>

                    <!-- Ask Organizer Box -->
                    <div class="bg-gradient-to-br from-navy via-navy to-blue-900 rounded-3xl p-6 text-white shadow-md relative overflow-hidden">
                        <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-cyan-bright/10 rounded-full blur-2xl"></div>
                        <h4 class="font-extrabold text-base mb-2">Punya Pertanyaan?</h4>
                        <p class="text-xs text-slate-300 mb-4 leading-relaxed">
                            Ingin tahu info lebih detail mengenai kegiatan ini atau ingin bergabung dalam tim pelayan?
                        </p>
                        <a href="{{ route('contact') }}" 
                           class="inline-flex items-center justify-center gap-2 w-full py-2.5 px-4 rounded-xl bg-white/10 hover:bg-white/20 text-white font-bold text-xs border border-white/20 transition-all">
                            <span>Hubungi Pengurus Naposo</span>
                            <svg class="w-4 h-4 text-cyan-bright" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </a>
                    </div>

                </div>

            </div>
        </div>
    </section>

    <!-- Related / Upcoming Activities Carousel or Grid -->
    @if(isset($relatedActivities) && $relatedActivities->count() > 0)
    <section class="py-16 bg-white border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
                <div>
                    <p class="text-xs font-bold text-blue-bright uppercase tracking-wider mb-2">KEGIATAN LAINNYA</p>
                    <h2 class="text-2xl sm:text-3xl font-black text-navy">Agenda Naposo Mendatang</h2>
                </div>
                <a href="{{ route('activities') }}" class="inline-flex items-center gap-1.5 text-blue-bright hover:text-navy font-bold text-sm transition-colors">
                    <span>Lihat Semua Kegiatan</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8">
                @foreach($relatedActivities as $rel)
                <div class="group bg-slate-50 hover:bg-white rounded-3xl overflow-hidden border border-slate-200 hover:border-blue-400/50 shadow-xs hover:shadow-xl transition-all duration-300 hover:-translate-y-2 flex flex-col justify-between">
                    <div>
                        <div class="relative aspect-[16/10] bg-navy overflow-hidden">
                            @if($rel->poster_path)
                                <img src="{{ Storage::url($rel->poster_path) }}" 
                                     alt="{{ $rel->title }}" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-navy to-blue-900 text-3xl">
                                    ⛪
                                </div>
                            @endif
                            <div class="absolute top-3 left-3">
                                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $rel->category_meta['badge'] }} shadow-md border border-white/20">
                                    {{ $rel->category_meta['label'] }}
                                </span>
                            </div>
                            <div class="absolute bottom-3 left-3 text-white text-xs font-medium bg-black/50 backdrop-blur-md px-3 py-1 rounded-xl">
                                {{ $rel->short_date }}
                            </div>
                        </div>

                        <div class="p-5">
                            <h3 class="text-base font-extrabold text-navy line-clamp-2 group-hover:text-blue-bright transition-colors mb-2">
                                <a href="{{ route('activity.show', $rel->slug) }}">
                                    {{ $rel->title }}
                                </a>
                            </h3>
                            <div class="flex items-center gap-1.5 text-xs text-slate-500 line-clamp-1">
                                <svg class="w-3.5 h-3.5 text-blue-bright flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                </svg>
                                <span>{{ $rel->location }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="p-5 pt-0">
                        <a href="{{ route('activity.show', $rel->slug) }}" class="text-blue-bright font-bold text-xs inline-flex items-center gap-1 group-hover:gap-2 transition-all">
                            Lihat Detail
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Alpine.js Lightbox Modal for Poster/Photos -->
    <div 
        x-show="lightboxOpen" 
        x-cloak
        @keydown.escape.window="lightboxOpen = false"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-navy-dark/90 backdrop-blur-md"
        @click="lightboxOpen = false"
    >
        <div 
            @click.stop
            class="relative max-w-4xl w-full max-h-[90vh] flex flex-col items-center bg-transparent"
        >
            <!-- Close Button -->
            <button 
                @click="lightboxOpen = false" 
                class="absolute -top-12 right-0 p-2 text-white/80 hover:text-white bg-white/10 hover:bg-white/20 rounded-full transition-colors"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            <!-- Image View -->
            <div class="relative rounded-3xl overflow-hidden max-h-[80vh] shadow-2xl border border-white/20 bg-black/40">
                <img 
                    :src="lightboxImage" 
                    :alt="lightboxCaption" 
                    class="max-w-full max-h-[80vh] object-contain rounded-2xl"
                >
            </div>

            <!-- Caption -->
            <p x-text="lightboxCaption" class="mt-4 text-white text-center text-sm font-semibold max-w-lg truncate"></p>
        </div>
    </div>

</div>

<x-footer />
@endsection

@push('styles')
<style>
    #activity-detail-page .bg-white.rounded-3xl {
        border-radius: 1.25rem;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.045);
    }

    #activity-detail-page section.py-12 {
        padding-top: 3rem;
        padding-bottom: 3.5rem;
    }

    #activity-detail-page h1,
    #activity-detail-page h2,
    #activity-detail-page h3 {
        text-wrap: balance;
    }

    #activity-detail-page .prose {
        overflow-wrap: anywhere;
    }

    #activity-detail-page :is(a, button):focus-visible {
        outline: 3px solid rgba(60, 200, 255, 0.8);
        outline-offset: 3px;
    }

    @keyframes bounce-once {
        0%, 100% { transform: translateY(0); }
        25% { transform: translateY(-10px); }
        50% { transform: translateY(0); }
        75% { transform: translateY(-5px); }
    }

    .animate-bounce-once {
        animation: bounce-once 0.6s ease-out;
    }

    @media (max-width: 640px) {
        #activity-detail-page section.py-12 {
            padding-top: 2rem;
            padding-bottom: 2.5rem;
        }

        #activity-detail-page .bg-white.rounded-3xl {
            border-radius: 1rem;
        }
    }
</style>
@endpush
