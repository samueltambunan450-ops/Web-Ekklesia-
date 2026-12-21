@extends('layouts.app')

@section('title', $member->name . ' - ' . $member->position . ' - Naposo Ekklesia')

@section('content')
<x-navbar />
<div class="h-20"></div>

<!-- Hero Section with Photo -->
<section class="bg-gradient-to-br from-navy-dark via-navy to-blue-bright py-20 relative overflow-hidden">
    <!-- Decorative Background -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-20 left-20 w-96 h-96 bg-cyan-bright rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-20 w-96 h-96 bg-blue-bright rounded-full blur-3xl"></div>
    </div>
    
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row items-center gap-12">
            <!-- Photo -->
            <div class="flex-shrink-0">
                <div class="w-64 h-64 mx-auto rounded-full overflow-hidden shadow-2xl" style="background: linear-gradient(135deg, #1E6BFF 0%, #3CC8FF 100%); padding: 6px;">
                    <div class="w-full h-full rounded-full" style="background: white; padding: 4px;">
                        <div class="w-full h-full rounded-full overflow-hidden bg-gradient-to-br from-gray-100 to-gray-200">
                            @if($member->photo_path)
                                <img src="{{ Storage::url($member->photo_path) }}" 
                                     alt="{{ $member->name }}" 
                                     class="w-full h-full object-cover object-center"
                                     style="image-rendering: -webkit-optimize-contrast; image-rendering: crisp-edges; image-rendering: high-quality;">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-blue-bright/10 to-cyan-bright/10">
                                    <svg class="w-32 h-32 text-blue-bright/40" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
                                    </svg>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Info -->
            <div class="flex-1 text-center lg:text-left">
                <p class="label-small text-cyan-bright mb-4 uppercase tracking-wider">{{ $member->position }}</p>
                <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-4">
                    {{ $member->name }}
                </h1>
                <p class="text-xl text-gray-300">
                    BPH Naposo Ekklesia {{ $member->period }}
                </p>
                @if($member->unit)
                    <p class="mt-3 text-cyan-bright">{{ $member->unit }}</p>
                @endif
                @if($member->favorite_quote)
                    <blockquote class="mt-5 max-w-2xl text-lg italic text-white/90">&ldquo;{{ $member->favorite_quote }}&rdquo;</blockquote>
                @endif
                
                <!-- Back Button -->
                <div class="mt-8">
                    <a href="{{ route('about') }}#bph" class="inline-flex items-center px-6 py-3 bg-white/10 hover:bg-white/20 text-white rounded-full font-semibold transition-all backdrop-blur-md border border-white/20">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                        Kembali ke Tentang Kami
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Content Section -->
<section class="py-20 bg-light-bg">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        
        @if($member->vision)
        <!-- Vision -->
        <div class="mb-16 scroll-reveal">
            <div class="flex items-center mb-6">
                <div class="w-12 h-12 bg-blue-bright rounded-xl flex items-center justify-center mr-4">
                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                    </svg>
                </div>
                <h2 class="text-3xl font-extrabold text-navy">Visi</h2>
            </div>
            <div class="bg-white p-8 rounded-card shadow-md border-l-4 border-blue-bright">
                <p class="text-lg text-gray-700 leading-relaxed">{{ $member->vision }}</p>
            </div>
        </div>
        @endif
        
        @if($member->mission)
        <!-- Mission -->
        <div class="mb-16 scroll-reveal" style="animation-delay: 0.1s">
            <div class="flex items-center mb-6">
                <div class="w-12 h-12 bg-cyan-bright rounded-xl flex items-center justify-center mr-4">
                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M9 11H7v2h2v-2zm4 0h-2v2h2v-2zm4 0h-2v2h2v-2zm2-7h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V9h14v11z"/>
                    </svg>
                </div>
                <h2 class="text-3xl font-extrabold text-navy">Misi</h2>
            </div>
            <div class="bg-white p-8 rounded-card shadow-md border-l-4 border-cyan-bright">
                <div class="prose prose-lg max-w-none text-gray-700">
                    {!! nl2br(e($member->mission)) !!}
                </div>
            </div>
        </div>
        @endif
        
        @if($member->programs)
        <!-- Programs -->
        <div class="mb-16 scroll-reveal" style="animation-delay: 0.2s">
            <div class="flex items-center mb-6">
                <div class="w-12 h-12 bg-gradient-to-br from-blue-bright to-cyan-bright rounded-xl flex items-center justify-center mr-4">
                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
                    </svg>
                </div>
                <h2 class="text-3xl font-extrabold text-navy">Program Kerja</h2>
            </div>
            <div class="bg-white p-8 rounded-card shadow-md border-l-4 border-blue-bright">
                <div class="prose prose-lg max-w-none text-gray-700">
                    {!! nl2br(e($member->programs)) !!}
                </div>
            </div>
        </div>
        @endif
        
        <!-- CTA Section -->
        <div class="mt-16 bg-gradient-to-r from-navy to-blue-bright p-10 rounded-card text-center text-white scroll-reveal" style="animation-delay: 0.3s">
            <h3 class="text-2xl font-bold mb-4">Mari Bergabung Bersama Kami!</h3>
            <p class="text-lg mb-6 text-gray-200">Ingin mengenal lebih dekat atau bergabung dengan Naposo Ekklesia?</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-8 py-4 bg-white text-navy font-bold rounded-full hover:bg-gray-100 transition-all hover:scale-105">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    Hubungi Kami
                </a>
                <a href="{{ route('about') }}" class="inline-flex items-center justify-center px-8 py-4 bg-white/10 text-white font-bold rounded-full hover:bg-white/20 transition-all backdrop-blur-md border border-white/30">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    Lihat Pengurus Lainnya
                </a>
            </div>
        </div>
        
    </div>
</section>

<x-footer />
@endsection
