@extends('layouts.app')

@section('title', 'Tentang Kami - Naposo Ekklesia HKBP Mahanaim')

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
                <span>Tentang Kami • HKBP Mahanaim Batam</span>
            </div>

            <!-- Title -->
            <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-black text-white tracking-tight mb-6 leading-tight">
                Mengenal <span class="bg-gradient-to-r from-cyan-bright via-blue-300 to-white bg-clip-text text-transparent">Naposo Ekklesia</span>
            </h1>

            <!-- Subtitle -->
            <p class="text-base sm:text-lg md:text-xl text-slate-200/95 leading-relaxed mb-10 font-normal">
                Wadah persekutuan, pertumbuhan iman, serta ruang karya bagi pemuda-pemudi Kristen yang berakar dalam Kristus dan berbuah bagi sesama.
            </p>

            <!-- Quick Metrics Row -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4 max-w-3xl mx-auto pt-4 border-t border-white/15">
                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/15 text-center hover:bg-white/15 transition-all">
                    <p class="text-2xl sm:text-3xl font-black text-white">1</p>
                    <p class="text-xs sm:text-sm text-cyan-bright font-semibold mt-1">Keluarga Besar</p>
                </div>
                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/15 text-center hover:bg-white/15 transition-all">
                    <p class="text-2xl sm:text-3xl font-black text-emerald-400">100+</p>
                    <p class="text-xs sm:text-sm text-slate-200 font-semibold mt-1">Pemuda Aktif</p>
                </div>
                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/15 text-center hover:bg-white/15 transition-all">
                    <p class="text-2xl sm:text-3xl font-black text-amber-300">4</p>
                    <p class="text-xs sm:text-sm text-slate-200 font-semibold mt-1">Pilar Pelayanan</p>
                </div>
                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/15 text-center hover:bg-white/15 transition-all">
                    <p class="text-2xl sm:text-3xl font-black text-purple-300">2026-2028</p>
                    <p class="text-xs sm:text-sm text-slate-200 font-semibold mt-1">Periode BPH</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Sejarah Singkat & Photo Slide Showcase Section -->
<section class="py-16 md:py-24 bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center mb-20">
            
            <!-- LEFT: Sejarah Singkat & Nilai Perjalanan (lg:col-span-6) -->
            <div class="lg:col-span-6 space-y-6">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-blue-50 text-blue-bright text-xs font-bold tracking-wider uppercase">
                    <span>📖</span>
                    <span>Sejarah & Perjalanan</span>
                </div>

                <h2 class="text-3xl sm:text-4xl font-black text-navy leading-tight">
                    Bertumbuh Bersama Dalam <span class="text-blue-bright">Kasih & Pelayanan</span>
                </h2>

                <div class="prose prose-slate text-slate-600 leading-relaxed text-base sm:text-lg space-y-4">
                    <p>
                        <strong class="text-navy font-bold">Naposo Ekklesia</strong> merupakan wadah persekutuan pemuda-pemudi gerejawi di bawah naungan <strong class="text-navy">HKBP Mahanaim Batam</strong> (Resort Mahanaim, Distrik XX Kepri). Terlahir dari kerinduan generasi muda untuk saling menopang di tanah perantauan Kota Batam, Naposo Ekklesia telah menjelma menjadi rumah kedua yang hangat bagi setiap pemuda untuk berakar dalam firman Tuhan.
                    </p>
                    <p>
                        Melalui berbagai kegiatan rutin seperti ibadah pemuda, persekutuan doa, latihan musik dan paduan suara, pembinaan kepemimpinan, hingga aksi diakonia sosial bagi sesama, kami berkomitmen untuk melahirkan generasi muda Kristen yang berkarakter teguh, berdaya saing, dan berjiwa melayani.
                    </p>
                </div>

                <!-- 3 Key Highlights with Icons -->
                <div class="pt-4 grid grid-cols-1 sm:grid-cols-3 gap-3 border-t border-slate-100">
                    <div class="bg-slate-50 rounded-2xl p-3.5 border border-slate-100 hover:border-blue-200 transition-colors">
                        <div class="w-8 h-8 rounded-xl bg-blue-100 text-blue-bright flex items-center justify-center font-bold text-sm mb-2">
                            ✝️
                        </div>
                        <h4 class="font-bold text-navy text-xs sm:text-sm">Berakar Rohani</h4>
                        <p class="text-[11px] text-slate-500 mt-0.5">Ibadah hidup & pendalaman firman</p>
                    </div>

                    <div class="bg-slate-50 rounded-2xl p-3.5 border border-slate-100 hover:border-cyan-200 transition-colors">
                        <div class="w-8 h-8 rounded-xl bg-cyan-100 text-cyan-600 flex items-center justify-center font-bold text-sm mb-2">
                            🤝
                        </div>
                        <h4 class="font-bold text-navy text-xs sm:text-sm">Persaudaraan Erat</h4>
                        <p class="text-[11px] text-slate-500 mt-0.5">Keluarga saling menguatkan</p>
                    </div>

                    <div class="bg-slate-50 rounded-2xl p-3.5 border border-slate-100 hover:border-purple-200 transition-colors">
                        <div class="w-8 h-8 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center font-bold text-sm mb-2">
                            🎵
                        </div>
                        <h4 class="font-bold text-navy text-xs sm:text-sm">Pengembangan Talenta</h4>
                        <p class="text-[11px] text-slate-500 mt-0.5">Wadah berkarya & berekspresi</p>
                    </div>
                </div>
            </div>

            <!-- RIGHT: Modern High-End Photo Slider (No Black Bars, Ken Burns Effect, Smooth Progress) (lg:col-span-6) -->
            <div class="lg:col-span-6" 
                 x-data="aboutSlider()" 
                 x-init="init()"
                 @mouseenter="pause()" 
                 @mouseleave="resume()"
                 @touchstart="handleTouchStart($event)"
                 @touchend="handleTouchEnd($event)">
                
                <!-- Main Slider Card Frame with High-End Styling -->
                <div class="relative aspect-[4/3] sm:aspect-[16/11] rounded-[28px] overflow-hidden shadow-2xl border border-slate-100 ring-4 ring-white/70 bg-gradient-to-br from-[#0B2559] to-[#071329] select-none group">
                    
                    <!-- Progress Bar on Top Edge -->
                    <div class="absolute top-0 inset-x-0 z-30 h-1.5 bg-black/30 backdrop-blur-xs">
                        <div class="h-full bg-gradient-to-r from-cyan-bright via-blue-400 to-blue-bright transition-all duration-75 shadow-sm shadow-cyan-bright/50" 
                             :style="'width: ' + progress + '%'"></div>
                    </div>

                    <!-- Slide Items -->
                    <template x-for="(slide, index) in slides" :key="index">
                        <div class="absolute inset-0 transition-all duration-700 ease-in-out"
                             :class="activeSlide === index ? 'opacity-100 z-10 pointer-events-auto' : 'opacity-0 z-0 pointer-events-none'">
                            
                            <!-- Image Slide: FULL COVER, ZERO BLACK BARS, KEN BURNS ZOOM EFFECT -->
                            <template x-if="slide.type === 'image'">
                                <div class="w-full h-full relative overflow-hidden bg-slate-900">
                                    <img :src="slide.src" 
                                         :alt="slide.alt"
                                         class="w-full h-full object-cover object-center transform transition-transform duration-[6000ms] ease-out will-change-transform"
                                         :class="activeSlide === index ? 'scale-106' : 'scale-100'">
                                    <!-- Subtle Cinematic Vignette Gradient -->
                                    <div class="absolute inset-0 bg-gradient-to-t from-[#0B1426]/90 via-[#0B1426]/20 to-black/20 pointer-events-none"></div>
                                </div>
                            </template>

                            <!-- Video Slide: Clean responsive video player -->
                            <template x-if="slide.type === 'video'">
                                <div class="w-full h-full relative bg-slate-900">
                                    <video :src="slide.src" 
                                           :aria-label="slide.alt"
                                           controls 
                                           playsinline 
                                           preload="metadata"
                                           class="w-full h-full object-cover object-center"></video>
                                    <div class="absolute inset-0 bg-gradient-to-t from-[#0B1426]/80 via-transparent to-transparent pointer-events-none"></div>
                                </div>
                            </template>

                            <!-- Slide Bottom Caption Bar -->
                            <div class="absolute inset-x-0 bottom-0 z-20 p-5 sm:p-7 pt-12 flex flex-col justify-end text-white pointer-events-none">
                                <div class="flex items-center gap-2 mb-1.5">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-cyan-bright/20 border border-cyan-bright/40 text-cyan-bright text-[10px] font-bold uppercase tracking-wider backdrop-blur-md">
                                        Momen Ekklesia
                                    </span>
                                </div>
                                <h3 class="text-base sm:text-xl font-extrabold text-white leading-snug drop-shadow-md" x-text="slide.caption"></h3>
                            </div>
                        </div>
                    </template>

                    <!-- Top Floating Header: Category Tag & Slide Counter -->
                    <div class="pointer-events-none absolute inset-x-0 top-3 z-30 flex items-center justify-between px-4 sm:px-6">
                        <span class="rounded-full border border-white/25 bg-black/40 px-3.5 py-1.5 text-[10px] sm:text-xs font-bold uppercase tracking-wider text-white backdrop-blur-md shadow-md flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-cyan-bright animate-ping"></span>
                            <span>Galeri Dokumentasi</span>
                        </span>
                        
                        <div class="rounded-full bg-white/95 px-3.5 py-1.5 text-xs font-black text-navy shadow-lg backdrop-blur-md flex items-center gap-1">
                            <span x-text="String(activeSlide + 1).padStart(2, '0')" class="text-blue-bright">01</span>
                            <span class="text-slate-300">/</span>
                            <span x-text="String(slides.length).padStart(2, '0')" class="text-slate-500">07</span>
                        </div>
                    </div>

                    <!-- Navigation Arrow Controls with Frosted Glass -->
                    <button type="button" 
                            @click="previousSlide()" 
                            aria-label="Slide Sebelumnya" 
                            class="absolute left-3.5 top-1/2 -translate-y-1/2 z-30 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-white/20 hover:bg-white text-white hover:text-navy border border-white/30 backdrop-blur-md shadow-xl flex items-center justify-center transition-all duration-300 hover:scale-110 active:scale-95 group/btn">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 transform group-hover/btn:-translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </button>

                    <button type="button" 
                            @click="nextSlide()" 
                            aria-label="Slide Berikutnya" 
                            class="absolute right-3.5 top-1/2 -translate-y-1/2 z-30 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-white/20 hover:bg-white text-white hover:text-navy border border-white/30 backdrop-blur-md shadow-xl flex items-center justify-center transition-all duration-300 hover:scale-110 active:scale-95 group/btn">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 transform group-hover/btn:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>
                </div>

                <!-- Bottom Indicators & Controls Bar -->
                <div class="mt-4 flex flex-col sm:flex-row items-center justify-between gap-3 px-2">
                    <div class="flex items-center gap-2 text-xs text-slate-500">
                        <span class="inline-block w-2 h-2 rounded-full bg-emerald-400"></span>
                        <span>Otomatis berganti setiap 5 detik • Arahkan kursor untuk jeda</span>
                    </div>

                    <!-- Slide Pill Indicators with Active Expansion -->
                    <div class="flex items-center gap-1.5" aria-label="Pilih Slide">
                        <template x-for="(slide, index) in slides" :key="index">
                            <button type="button"
                                    @click="showSlide(index)"
                                    :aria-label="`Tampilkan slide ${index + 1}`"
                                    :class="activeSlide === index 
                                        ? 'w-8 bg-gradient-to-r from-blue-bright to-cyan-bright shadow-md shadow-blue-500/30' 
                                        : 'w-2.5 bg-slate-200 hover:bg-slate-300'"
                                    class="h-2.5 rounded-full transition-all duration-300 focus:outline-none"></button>
                        </template>
                    </div>
                </div>

            </div>
        </div>

        <!-- Visi & Misi Modern Showcase Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-20">
            <!-- Visi Card -->
            <div class="bg-gradient-to-br from-[#0B2559] via-[#0F357D] to-[#164FA0] rounded-3xl p-8 sm:p-10 text-white shadow-xl relative overflow-hidden group hover:-translate-y-1 transition-all duration-300">
                <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-cyan-bright/15 rounded-full blur-2xl group-hover:scale-125 transition-transform"></div>
                <div class="relative z-10">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-14 h-14 bg-white/10 backdrop-blur-md rounded-2xl border border-white/20 flex items-center justify-center text-cyan-bright text-2xl shadow-inner">
                            🎯
                        </div>
                        <div>
                            <span class="text-cyan-bright font-black uppercase tracking-wider text-xs">Arah & Panduan</span>
                            <h3 class="text-2xl sm:text-3xl font-black text-white">Visi Kami</h3>
                        </div>
                    </div>
                    <p class="text-slate-100 text-base sm:text-lg leading-relaxed font-medium">
                        "Menjadi persekutuan pemuda Kristen yang berakar kuat dalam Kristus, bertumbuh dalam kasih dan kebenaran, serta berbuah lebat melalui karya pelayanan yang nyata bagi gereja, masyarakat, dan bangsa."
                    </p>
                </div>
            </div>

            <!-- Misi Card -->
            <div class="bg-gradient-to-br from-white to-slate-50 rounded-3xl p-8 sm:p-10 border border-slate-200 shadow-xl relative overflow-hidden group hover:-translate-y-1 transition-all duration-300">
                <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-blue-100/50 rounded-full blur-2xl group-hover:scale-125 transition-transform"></div>
                <div class="relative z-10">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-14 h-14 bg-blue-50 rounded-2xl border border-blue-100 flex items-center justify-center text-blue-bright text-2xl shadow-xs">
                            🚀
                        </div>
                        <div>
                            <span class="text-blue-bright font-black uppercase tracking-wider text-xs">Langkah Nyata</span>
                            <h3 class="text-2xl sm:text-3xl font-black text-navy">Misi Kami</h3>
                        </div>
                    </div>
                    
                    <ul class="space-y-3 text-slate-700 text-sm sm:text-base">
                        <li class="flex items-start gap-3">
                            <span class="w-5 h-5 rounded-full bg-blue-100 text-blue-bright flex items-center justify-center text-xs font-bold flex-shrink-0 mt-0.5">✓</span>
                            <span>Membangun kehidupan rohani pemuda melalui ibadah yang hidup, pendalaman firman, dan doa yang setia.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="w-5 h-5 rounded-full bg-blue-100 text-blue-bright flex items-center justify-center text-xs font-bold flex-shrink-0 mt-0.5">✓</span>
                            <span>Menumbuhkan rasa kekeluargaan yang erat, inklusif, dan saling menopang antar sesama anggota Naposo.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="w-5 h-5 rounded-full bg-blue-100 text-blue-bright flex items-center justify-center text-xs font-bold flex-shrink-0 mt-0.5">✓</span>
                            <span>Menggali, membina, dan mempersembahkan potensi serta talenta pemuda bagi kemuliaan nama Tuhan.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="w-5 h-5 rounded-full bg-blue-100 text-blue-bright flex items-center justify-center text-xs font-bold flex-shrink-0 mt-0.5">✓</span>
                            <span>Mewujudkan kepedulian sosial melalui aksi kasih dan diakonia nyata di tengah masyarakat.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- 4 Nilai Utama (Core Values / 4F Values) -->
        <div class="mb-12">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs font-bold text-blue-bright uppercase tracking-wider">FONDASI KAMI</span>
                <h2 class="text-3xl sm:text-4xl font-black text-navy mt-1">Nilai-Nilai Utama Naposo</h2>
                <p class="text-slate-500 text-sm sm:text-base mt-2">Empat pilar nilai yang menuntun setiap pemikiran, perkataan, dan karya pelayanan kami.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Faith -->
                <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs hover:shadow-xl hover:border-blue-400/50 hover:-translate-y-2 transition-all duration-300">
                    <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-bright flex items-center justify-center text-2xl font-bold mb-4">
                        ✝️
                    </div>
                    <span class="text-[11px] font-black uppercase tracking-wider text-blue-bright">Nilai 01</span>
                    <h3 class="text-xl font-black text-navy mt-0.5 mb-2">Faith (Iman)</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Menjadikan firman Tuhan sebagai pedoman utama dan menaruh iman seutuhnya dalam Kristus.
                    </p>
                </div>

                <!-- Fellowship -->
                <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs hover:shadow-xl hover:border-cyan-400/50 hover:-translate-y-2 transition-all duration-300">
                    <div class="w-14 h-14 rounded-2xl bg-cyan-50 text-cyan-600 flex items-center justify-center text-2xl font-bold mb-4">
                        🤝
                    </div>
                    <span class="text-[11px] font-black uppercase tracking-wider text-cyan-600">Nilai 02</span>
                    <h3 class="text-xl font-black text-navy mt-0.5 mb-2">Fellowship (Kasih)</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Membangun persaudaraan yang hangat, inklusif, saling menghargai, dan menopang satu sama lain.
                    </p>
                </div>

                <!-- Faithfulness -->
                <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs hover:shadow-xl hover:border-emerald-400/50 hover:-translate-y-2 transition-all duration-300">
                    <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl font-bold mb-4">
                        🛡️
                    </div>
                    <span class="text-[11px] font-black uppercase tracking-wider text-emerald-600">Nilai 03</span>
                    <h3 class="text-xl font-black text-navy mt-0.5 mb-2">Faithfulness (Setia)</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Berintegritas, bertanggung jawab, dan setia dalam setiap kepercayaan tugas pelayanan.
                    </p>
                </div>

                <!-- Fruitfulness -->
                <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs hover:shadow-xl hover:border-purple-400/50 hover:-translate-y-2 transition-all duration-300">
                    <div class="w-14 h-14 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-2xl font-bold mb-4">
                        🍇
                    </div>
                    <span class="text-[11px] font-black uppercase tracking-wider text-purple-600">Nilai 04</span>
                    <h3 class="text-xl font-black text-navy mt-0.5 mb-2">Fruitfulness (Berbuah)</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Mewujudkan buah pelayanan yang nyata dan menjadi berkat yang berdampak bagi gereja dan masyarakat.
                    </p>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- Bidang Pelayanan Section -->
<section class="py-16 md:py-24 bg-light-bg border-t border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <span class="text-xs font-bold text-blue-bright uppercase tracking-wider">RUANG BERKARYA</span>
            <h2 class="text-3xl sm:text-5xl font-black text-navy mt-1">
                Bidang <span class="text-blue-bright">Pelayanan</span>
            </h2>
            <p class="text-slate-500 text-sm sm:text-base mt-3">
                Berbagai wadah pelayanan tempat pemuda-pemudi mengekspresikan iman dan mengembangkan potensi diri.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Pelayanan 1 -->
            <div class="bg-white rounded-3xl p-8 shadow-xs hover:shadow-xl hover:border-blue-400/40 border border-slate-200/80 hover:-translate-y-2 transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="w-16 h-16 bg-blue-50 text-blue-bright rounded-2xl flex items-center justify-center text-3xl mb-6 shadow-xs">
                        ⛪
                    </div>
                    <span class="text-xs font-bold text-blue-bright uppercase tracking-wider">Seksi 01</span>
                    <h3 class="text-xl font-black text-navy mt-1 mb-3">Ibadah & Kerohanian</h3>
                    <p class="text-slate-600 text-sm leading-relaxed mb-4">
                        Mengkoordinasikan ibadah rutin pemuda, saat teduh, pendalaman Alkitab (PA), serta persekutuan doa malam.
                    </p>
                </div>
                <div class="pt-4 border-t border-slate-100 flex items-center gap-2 text-xs font-bold text-navy">
                    <span class="w-2 h-2 rounded-full bg-blue-bright"></span>
                    <span>Ibadah • Doa • Firman</span>
                </div>
            </div>

            <!-- Pelayanan 2 -->
            <div class="bg-white rounded-3xl p-8 shadow-xs hover:shadow-xl hover:border-cyan-400/40 border border-slate-200/80 hover:-translate-y-2 transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="w-16 h-16 bg-cyan-50 text-cyan-600 rounded-2xl flex items-center justify-center text-3xl mb-6 shadow-xs">
                        🎵
                    </div>
                    <span class="text-xs font-bold text-cyan-600 uppercase tracking-wider">Seksi 02</span>
                    <h3 class="text-xl font-black text-navy mt-1 mb-3">Seni Musik & Koor</h3>
                    <p class="text-slate-600 text-sm leading-relaxed mb-4">
                        Membina paduan suara (koor pemuda), tim song leader, pemain musik liturgi, serta penampilan pujian ibadah raya.
                    </p>
                </div>
                <div class="pt-4 border-t border-slate-100 flex items-center gap-2 text-xs font-bold text-navy">
                    <span class="w-2 h-2 rounded-full bg-cyan-bright"></span>
                    <span>Paduan Suara • Musik • Pujian</span>
                </div>
            </div>

            <!-- Pelayanan 3 -->
            <div class="bg-white rounded-3xl p-8 shadow-xs hover:shadow-xl hover:border-amber-400/40 border border-slate-200/80 hover:-translate-y-2 transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="w-16 h-16 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center text-3xl mb-6 shadow-xs">
                        🤝
                    </div>
                    <span class="text-xs font-bold text-amber-600 uppercase tracking-wider">Seksi 03</span>
                    <h3 class="text-xl font-black text-navy mt-1 mb-3">Fellowship & Humas</h3>
                    <p class="text-slate-600 text-sm leading-relaxed mb-4">
                        Mengadakan malam keakraban (makrab), olahraga bersama, seminar kepemudaan, serta menyambut anggota pemuda baru.
                    </p>
                </div>
                <div class="pt-4 border-t border-slate-100 flex items-center gap-2 text-xs font-bold text-navy">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                    <span>Makrab • Olahraga • Komunikasi</span>
                </div>
            </div>

            <!-- Pelayanan 4 -->
            <div class="bg-white rounded-3xl p-8 shadow-xs hover:shadow-xl hover:border-purple-400/40 border border-slate-200/80 hover:-translate-y-2 transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="w-16 h-16 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center text-3xl mb-6 shadow-xs">
                        ❤️
                    </div>
                    <span class="text-xs font-bold text-purple-600 uppercase tracking-wider">Seksi 04</span>
                    <h3 class="text-xl font-black text-navy mt-1 mb-3">Diakonia & Sosial</h3>
                    <p class="text-slate-600 text-sm leading-relaxed mb-4">
                        Menyalurkan kasih Kristus melalui kunjungan rekan sakit, bakti sosial ke panti asuhan, donor darah, dan aksi kemanusiaan.
                    </p>
                </div>
                <div class="pt-4 border-t border-slate-100 flex items-center gap-2 text-xs font-bold text-navy">
                    <span class="w-2 h-2 rounded-full bg-purple-600"></span>
                    <span>Bakti Sosial • Kunjungan Kasih</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- BPH (Badan Pengurus Harian) Section -->
<section id="bph" class="py-16 md:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <span class="text-xs font-bold text-blue-bright uppercase tracking-wider">STRUKTUR KEPENGURUSAN</span>
            <h2 class="text-3xl sm:text-5xl font-black text-navy mt-1">
                BPH <span class="bg-gradient-to-r from-blue-bright to-cyan-bright bg-clip-text text-transparent">2026-2028</span>
            </h2>
            <p class="text-slate-500 text-sm sm:text-base mt-3">
                Badan Pengurus Harian Naposo Ekklesia yang siap melayani dengan hati dan integritas.
            </p>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6 sm:gap-8">
            @foreach(\App\Models\BoardMember::orderBy('sort_order')->get() as $index => $member)
            <a href="{{ route('board.detail', $member->slug) }}" 
               class="group bg-slate-50 hover:bg-white rounded-[28px] p-6 text-center border border-slate-200/80 hover:border-blue-400/50 shadow-xs hover:shadow-xl transition-all duration-300 hover:-translate-y-2 flex flex-col items-center">
                
                <!-- Circular Portrait Container with Triple Gradient Ring -->
                <div class="relative w-36 h-36 sm:w-44 sm:h-44 mx-auto mb-5">
                    <div class="absolute inset-0 rounded-full bg-gradient-to-tr from-blue-bright via-cyan-bright to-navy p-1 group-hover:rotate-6 transition-transform duration-500 shadow-md">
                        <div class="w-full h-full rounded-full bg-white p-1">
                            <div class="w-full h-full rounded-full overflow-hidden bg-slate-100 relative">
                                @if($member->photo_path)
                                    <img src="{{ Storage::url($member->photo_path) }}" 
                                         alt="{{ $member->name }}" 
                                         loading="lazy"
                                         decoding="async"
                                         class="w-full h-full object-cover object-center group-hover:scale-110 transition-transform duration-700">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-blue-50 to-cyan-50 text-blue-bright/40 text-4xl">
                                        👤
                                    </div>
                                @endif
                                
                                <!-- Hover Zoom Lens Icon -->
                                <div class="absolute inset-0 bg-navy/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                    <span class="w-10 h-10 rounded-full bg-white text-navy flex items-center justify-center shadow-lg transform scale-75 group-hover:scale-100 transition-transform">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Position Badge -->
                <span class="inline-block px-3 py-1 rounded-full bg-blue-50 text-blue-bright text-[11px] font-extrabold uppercase tracking-wider mb-2 group-hover:bg-blue-bright group-hover:text-white transition-colors">
                    {{ $member->position }}
                </span>

                <!-- Name -->
                <h4 class="font-extrabold text-navy text-base sm:text-lg group-hover:text-blue-bright transition-colors line-clamp-1">
                    {{ $member->name }}
                </h4>

                <!-- Action Subtext -->
                <span class="mt-2 text-xs font-semibold text-slate-400 group-hover:text-navy inline-flex items-center gap-1 transition-colors">
                    <span>Lihat Profil</span>
                    <svg class="w-3.5 h-3.5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </span>
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Call to Action Banner -->
<section class="py-16 bg-light-bg border-t border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-r from-navy via-blue-900 to-[#0A3A8A] rounded-[32px] p-8 md:p-14 text-white shadow-xl text-center relative overflow-hidden">
            <div class="absolute -left-16 -top-16 w-72 h-72 bg-cyan-bright/20 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -right-16 -bottom-16 w-72 h-72 bg-blue-bright/20 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative z-10 max-w-2xl mx-auto space-y-5">
                <span class="inline-block px-4 py-1.5 rounded-full bg-white/10 text-cyan-bright text-xs font-bold uppercase tracking-wider border border-white/20">
                    Mari Terhubung & Bertumbuh Bersama
                </span>
                
                <h3 class="text-2xl sm:text-3xl md:text-4xl font-black text-white leading-tight">
                    Rindu Menjadi Bagian Dari Keluarga Naposo Ekklesia?
                </h3>
                
                <p class="text-slate-300 text-sm sm:text-base leading-relaxed">
                    Setiap pemuda-pemudi di HKBP Mahanaim Batam selalu disambut dengan sukacita dan kasih persaudaraan. Bergabunglah dalam ibadah dan persekutuan kami!
                </p>

                <div class="pt-4 flex flex-wrap gap-4 justify-center">
                    <a href="{{ route('contact') }}" class="px-8 py-3.5 bg-gradient-to-r from-cyan-bright to-blue-bright text-navy-dark font-black rounded-2xl hover:scale-105 active:scale-95 transition-all shadow-lg shadow-cyan-bright/25">
                        Hubungi Pengurus
                    </a>
                    <a href="{{ route('activities') }}" class="px-8 py-3.5 bg-white/10 hover:bg-white/20 text-white font-bold rounded-2xl border border-white/20 transition-all">
                        Lihat Agenda Kegiatan
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Script Controller for Modern Photo Slider -->
<script>
    function aboutSlider() {
        return {
            activeSlide: 0,
            progress: 0,
            progressInterval: null,
            duration: 5000,
            isPaused: false,
            touchStartX: 0,
            touchEndX: 0,
            slides: [
                { 
                    type: 'image', 
                    src: '{{ asset('images/about/ekklesia-ungu.jpeg') }}', 
                    alt: 'Anggota Naposo Ekklesia mengenakan seragam ungu di gereja', 
                    caption: 'Persekutuan Kasih & Kebersamaan Pemuda' 
                },
                { 
                    type: 'image', 
                    src: '{{ asset('images/about/ekklesia-putih.jpeg') }}', 
                    alt: 'Anggota Naposo Ekklesia mengenakan pakaian putih di gereja', 
                    caption: 'Bertumbuh Bersama dalam Iman & Kebenaran' 
                },
                { 
                    type: 'image', 
                    src: '{{ asset('images/about/ekklesia-pelayanan.jpeg') }}', 
                    alt: 'Anggota Naposo Ekklesia dalam pelayanan di gereja', 
                    caption: 'Melayani dengan Sukacita & Ketulusan Hati' 
                },
                { 
                    type: 'image', 
                    src: '{{ asset('images/about/ekklesia-ibadah.jpeg') }}', 
                    alt: 'Anggota Naposo Ekklesia merayakan ibadah bersama', 
                    caption: 'Satu Hati Memuji & Memuliakan Tuhan' 
                },
                { 
                    type: 'image', 
                    src: '{{ asset('images/about/ekklesia-natal.jpeg') }}', 
                    alt: 'Anggota Naposo Ekklesia merayakan Natal bersama', 
                    caption: 'Sukacita Perayaan Natal Naposo Ekklesia' 
                },
                { 
                    type: 'video', 
                    src: '{{ asset('videos/about/ekklesia-malam-keakraban.mp4') }}', 
                    alt: 'Video malam keakraban Naposo Ekklesia', 
                    caption: 'Malam Keakraban Naposo Ekklesia' 
                },
                { 
                    type: 'video', 
                    src: '{{ asset('videos/about/ekklesia-kebersamaan.mp4') }}', 
                    alt: 'Video kebersamaan Naposo Ekklesia', 
                    caption: 'Momen Kehangatan & Persaudaraan Naposo' 
                }
            ],
            init: function() {
                this.startTimer();
            },
            startTimer: function() {
                var self = this;
                this.clearTimers();
                this.progress = 0;
                var step = 50;
                this.progressInterval = setInterval(function() {
                    if (!self.isPaused) {
                        self.progress += (step / self.duration) * 100;
                        if (self.progress >= 100) {
                            self.nextSlide();
                        }
                    }
                }, step);
            },
            clearTimers: function() {
                if (this.progressInterval) {
                    clearInterval(this.progressInterval);
                    this.progressInterval = null;
                }
            },
            showSlide: function(index) {
                this.activeSlide = index;
                this.startTimer();
            },
            nextSlide: function() {
                this.activeSlide = (this.activeSlide + 1) % this.slides.length;
                this.startTimer();
            },
            previousSlide: function() {
                this.activeSlide = (this.activeSlide - 1 + this.slides.length) % this.slides.length;
                this.startTimer();
            },
            pause: function() {
                this.isPaused = true;
            },
            resume: function() {
                this.isPaused = false;
            },
            handleTouchStart: function(e) {
                if (e.changedTouches && e.changedTouches[0]) {
                    this.touchStartX = e.changedTouches[0].screenX;
                }
            },
            handleTouchEnd: function(e) {
                if (e.changedTouches && e.changedTouches[0]) {
                    this.touchEndX = e.changedTouches[0].screenX;
                    var diff = this.touchStartX - this.touchEndX;
                    if (diff > 50) {
                        this.nextSlide();
                    } else if (diff < -50) {
                        this.previousSlide();
                    }
                }
            }
        };
    }
</script>

<x-footer />
@endsection
