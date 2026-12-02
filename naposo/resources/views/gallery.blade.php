@extends('layouts.app')

@section('title', 'Galeri - Naposo Ekklesia')

@section('content')
<x-navbar />
<div class="h-20"></div>

<!-- Hero -->
<section class="bg-gradient-to-br from-navy-dark to-navy py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <p class="label-small text-cyan-bright mb-4">GALERI FOTO</p>
        <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-6">
            Dokumentasi <span class="text-cyan-bright">Kegiatan</span>
        </h1>
        <p class="text-xl text-gray-300 max-w-3xl mx-auto">
            Momen-momen berharga dalam setiap kegiatan Naposo Ekklesia
        </p>
    </div>
</section>

<!-- Gallery Grid -->
<section class="py-20 bg-light-bg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @php
            $photos = \App\Models\GalleryPhoto::orderBy('taken_at', 'desc')->paginate(12);
        @endphp
        
        @if($photos->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($photos as $index => $photo)
            <div class="scroll-reveal group relative overflow-hidden rounded-3xl shadow-layered hover-lift cursor-pointer bg-white"
                 style="animation-delay: {{ $index * 0.1 }}s">
                <div class="aspect-square bg-gradient-to-br from-navy to-blue-bright relative overflow-hidden">
                    <!-- High Quality Image with Sharp Rendering -->
                    <img src="{{ Storage::url($photo->image_path) }}" 
                         alt="{{ $photo->title }}" 
                         loading="lazy"
                         decoding="async"
                         class="w-full h-full object-cover transition-all duration-700 group-hover:scale-110 group-hover:rotate-2"
                         style="image-rendering: -webkit-optimize-contrast; image-rendering: crisp-edges; image-rendering: high-quality;">
                    
                    <!-- Subtle Vignette for Depth -->
                    <div class="absolute inset-0 bg-gradient-radial from-transparent via-transparent to-black/20"></div>
                    
                    <!-- Gradient Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-navy-dark via-transparent to-transparent opacity-40"></div>
                    
                    <!-- Info Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-navy-dark/95 via-navy-dark/70 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500">
                        <div class="absolute inset-0 flex flex-col justify-end p-6">
                            <div class="transform translate-y-6 group-hover:translate-y-0 transition-transform duration-500">
                                <h3 class="font-bold text-white text-lg mb-2 line-clamp-2">{{ $photo->title }}</h3>
                                <div class="flex items-center text-cyan-bright text-sm mb-2">
                                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M9 11H7v2h2v-2zm4 0h-2v2h2v-2zm4 0h-2v2h2v-2zm2-7h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V9h14v11z"/>
                                    </svg>
                                    {{ $photo->taken_at->format('d F Y') }}
                                </div>
                                @if($photo->activity)
                                <div class="flex items-center text-white/80 text-sm">
                                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1z"/>
                                    </svg>
                                    {{ $photo->activity->title }}
                                </div>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Zoom Icon -->
                        <div class="absolute top-4 right-4 w-12 h-12 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transform scale-75 group-hover:scale-100 transition-all duration-500">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        @if($photos->hasPages())
        <div class="mt-12 flex justify-center scroll-reveal">
            <div class="flex gap-3">
                @if($photos->onFirstPage())
                <span class="px-6 py-3 bg-gray-200 text-gray-400 rounded-full font-semibold">
                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Previous
                </span>
                @else
                <a href="{{ $photos->previousPageUrl() }}" class="px-6 py-3 bg-white text-navy font-semibold rounded-full hover:bg-navy hover:text-white transition-all shadow-md hover:shadow-lg border-2 border-navy btn-press">
                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Previous
                </a>
                @endif
                
                <span class="px-6 py-3 bg-gradient-to-r from-navy to-blue-bright text-white rounded-full font-bold shadow-lg">
                    {{ $photos->currentPage() }} / {{ $photos->lastPage() }}
                </span>
                
                @if($photos->hasMorePages())
                <a href="{{ $photos->nextPageUrl() }}" class="px-6 py-3 bg-white text-navy font-semibold rounded-full hover:bg-navy hover:text-white transition-all shadow-md hover:shadow-lg border-2 border-navy btn-press">
                    Next
                    <svg class="w-5 h-5 inline ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
                @else
                <span class="px-6 py-3 bg-gray-200 text-gray-400 rounded-full font-semibold">
                    Next
                    <svg class="w-5 h-5 inline ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </span>
                @endif
            </div>
        </div>
        @endif
        @else
        <div class="text-center py-20 scroll-reveal">
            <div class="w-32 h-32 bg-gradient-to-br from-navy/10 to-blue-bright/10 rounded-full flex items-center justify-center mx-auto mb-8 animate-pulse">
                <svg class="w-16 h-16 text-navy/40" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/>
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-navy mb-3">Belum Ada Foto</h3>
            <p class="text-gray-600 text-lg">Foto kegiatan akan ditambahkan segera</p>
        </div>
        @endif
    </div>
</section>

<x-footer />
@endsection
