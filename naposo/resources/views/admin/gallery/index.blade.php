@extends('layouts.admin')

@section('title', 'Galeri - Admin Naposo')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-bold text-navy mb-2">Kelola Galeri</h1>
        <p class="text-gray-600">Upload dan kelola foto kegiatan Naposo</p>
    </div>
    <a href="{{ route('admin.gallery.create') }}" class="bg-blue-bright text-white px-6 py-3 rounded-full font-semibold hover:bg-navy transition-all hover:scale-105 shadow-lg inline-flex items-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Tambah Foto
    </a>
</div>

<!-- Statistics -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-2xl shadow-md p-6 border-l-4 border-blue-bright">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm mb-1">Total Foto</p>
                <p class="text-3xl font-bold text-navy">{{ \App\Models\GalleryPhoto::count() }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-bright/10 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-bright" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-md p-6 border-l-4 border-cyan-bright">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm mb-1">Foto Bulan Ini</p>
                <p class="text-3xl font-bold text-navy">{{ \App\Models\GalleryPhoto::whereMonth('taken_at', now()->month)->count() }}</p>
            </div>
            <div class="w-12 h-12 bg-cyan-bright/10 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-cyan-bright" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M9 11H7v2h2v-2zm4 0h-2v2h2v-2zm4 0h-2v2h2v-2zm2-7h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V9h14v11z"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-md p-6 border-l-4 border-blue-bright">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm mb-1">Dengan Kegiatan</p>
                <p class="text-3xl font-bold text-navy">{{ \App\Models\GalleryPhoto::whereNotNull('activity_id')->count() }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-bright/10 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-bright" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
                </svg>
            </div>
        </div>
    </div>
</div>

<!-- Gallery Grid -->
@if($photos->count() > 0)
<div class="bg-white rounded-2xl shadow-md p-6">
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        @foreach($photos as $photo)
        <div class="group relative aspect-square overflow-hidden rounded-xl bg-gray-100" x-data="{ showActions: false }">
            <img src="{{ Storage::url($photo->image_path) }}" 
                 alt="{{ $photo->title }}" 
                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
            
            <div class="absolute inset-0 bg-gradient-to-t from-navy-dark/90 via-navy-dark/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                <div class="absolute bottom-0 left-0 right-0 p-4 text-white">
                    <h3 class="font-bold text-sm mb-1 line-clamp-2">{{ $photo->title }}</h3>
                    <p class="text-xs text-gray-300 mb-1">{{ $photo->taken_at->format('d F Y') }}</p>
                    @if($photo->activity)
                    <p class="text-xs text-cyan-bright">{{ $photo->activity->title }}</p>
                    @endif
                </div>
                
                <div class="absolute top-2 right-2">
                    <form method="POST" action="{{ route('admin.gallery.destroy', $photo) }}" 
                          onsubmit="return confirm('Yakin ingin menghapus foto ini? File akan dihapus permanen.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white p-2 rounded-lg transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    @if($photos->hasPages())
    <div class="mt-8 flex justify-center">
        <div class="flex gap-2">
            @if($photos->onFirstPage())
            <span class="px-4 py-2 bg-gray-200 text-gray-400 rounded-lg">Previous</span>
            @else
            <a href="{{ $photos->previousPageUrl() }}" class="px-4 py-2 bg-white text-navy font-semibold rounded-lg hover:bg-navy hover:text-white transition-colors border-2 border-navy">Previous</a>
            @endif
            
            <span class="px-4 py-2 bg-navy text-white rounded-lg font-semibold">
                {{ $photos->currentPage() }} / {{ $photos->lastPage() }}
            </span>
            
            @if($photos->hasMorePages())
            <a href="{{ $photos->nextPageUrl() }}" class="px-4 py-2 bg-white text-navy font-semibold rounded-lg hover:bg-navy hover:text-white transition-colors border-2 border-navy">Next</a>
            @else
            <span class="px-4 py-2 bg-gray-200 text-gray-400 rounded-lg">Next</span>
            @endif
        </div>
    </div>
    @endif
</div>
@else
<div class="bg-white rounded-2xl shadow-md p-12 text-center">
    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
        <svg class="w-12 h-12 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
            <path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/>
        </svg>
    </div>
    <h3 class="text-xl font-bold text-navy mb-2">Belum Ada Foto</h3>
    <p class="text-gray-600 mb-6">Mulai upload foto kegiatan Naposo sekarang</p>
    <a href="{{ route('admin.gallery.create') }}" class="bg-blue-bright text-white px-8 py-3 rounded-full font-semibold hover:bg-navy transition-all inline-flex items-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Tambah Foto Pertama
    </a>
</div>
@endif
@endsection
