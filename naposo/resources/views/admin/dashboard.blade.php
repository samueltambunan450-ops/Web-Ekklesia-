@extends('layouts.admin')

@section('title', 'Dashboard - Admin Naposo')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-navy mb-2">Dashboard</h1>
    <p class="text-gray-600">Selamat datang, {{ auth()->user()->name }}</p>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Kegiatan -->
    <div class="bg-white rounded-2xl shadow-md p-6 border-l-4 border-blue-bright hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-blue-bright/10 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-bright" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
                </svg>
            </div>
            <span class="text-3xl font-bold text-navy">{{ \App\Models\Activity::count() }}</span>
        </div>
        <h3 class="text-gray-600 font-medium">Total Kegiatan</h3>
        <p class="text-sm text-gray-500 mt-1">{{ \App\Models\Activity::where('is_featured', true)->count() }} unggulan</p>
    </div>

    <!-- Total Foto Galeri -->
    <div class="bg-white rounded-2xl shadow-md p-6 border-l-4 border-cyan-bright hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-cyan-bright/10 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-cyan-bright" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/>
                </svg>
            </div>
            <span class="text-3xl font-bold text-navy">{{ \App\Models\GalleryPhoto::count() }}</span>
        </div>
        <h3 class="text-gray-600 font-medium">Foto Galeri</h3>
        <p class="text-sm text-gray-500 mt-1">Total dokumentasi</p>
    </div>

    <!-- Total Pengurus -->
    <div class="bg-white rounded-2xl shadow-md p-6 border-l-4 border-blue-bright hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-blue-bright/10 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-bright" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>
                </svg>
            </div>
            <span class="text-3xl font-bold text-navy">{{ \App\Models\BoardMember::count() }}</span>
        </div>
        <h3 class="text-gray-600 font-medium">Pengurus BPH</h3>
        <p class="text-sm text-gray-500 mt-1">Periode {{ \App\Models\BoardMember::value('period') ?? '2026-2028' }}</p>
    </div>

    <!-- Pesan Masuk -->
    <div class="bg-white rounded-2xl shadow-md p-6 border-l-4 border-red-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-red-500/10 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-red-500" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                </svg>
            </div>
            <span class="text-3xl font-bold text-navy">{{ \App\Models\Message::unread()->count() }}</span>
        </div>
        <h3 class="text-gray-600 font-medium">Pesan Belum Dibaca</h3>
        <p class="text-sm text-gray-500 mt-1">{{ \App\Models\Message::count() }} total pesan</p>
    </div>
</div>

<div class="grid grid-cols-1 gap-6 mb-8 md:grid-cols-3">
    <div class="rounded-2xl border-l-4 border-cyan-bright bg-white p-6">
        <p class="text-sm font-semibold text-gray-500">Pengunjung unik hari ini</p>
        <p class="mt-2 text-3xl font-extrabold text-navy">{{ number_format($visitorsToday) }}</p>
    </div>
    <div class="rounded-2xl border-l-4 border-blue-bright bg-white p-6">
        <p class="text-sm font-semibold text-gray-500">Kunjungan unik tercatat</p>
        <p class="mt-2 text-3xl font-extrabold text-navy">{{ number_format($visitorsTotal) }}</p>
    </div>
    <div class="rounded-2xl border-l-4 border-emerald-500 bg-white p-6">
        <p class="text-sm font-semibold text-gray-500">Klik tombol Gabung</p>
        <p class="mt-2 text-3xl font-extrabold text-navy">{{ number_format($joinClicks) }}</p>
    </div>
</div>

<section class="mb-8 overflow-hidden rounded-2xl bg-white">
    <div class="border-b border-gray-100 p-6">
        <h2 class="text-xl font-bold text-navy">Agenda paling banyak dibuka</h2>
        <p class="mt-1 text-sm text-gray-500">Jumlah kunjungan halaman detail agenda.</p>
    </div>
    <div class="divide-y divide-gray-100">
        @forelse($topActivities as $activity)
        <div class="flex items-center justify-between gap-4 px-6 py-4">
            <span class="font-semibold text-navy">{{ $activity->title }}</span>
            <span class="rounded-full bg-blue-50 px-3 py-1 text-sm font-bold text-blue-bright">{{ number_format($activity->view_count) }} dibuka</span>
        </div>
        @empty
        <p class="p-6 text-gray-500">Belum ada kunjungan ke halaman detail agenda.</p>
        @endforelse
    </div>
</section>

<!-- Quick Actions -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Recent Messages -->
    <div class="bg-white rounded-2xl shadow-md overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold text-navy">Pesan Terbaru</h2>
                <a href="{{ route('admin.messages.index') }}" class="text-sm text-blue-bright hover:underline">Lihat semua</a>
            </div>
        </div>
        <div class="divide-y divide-gray-200">
            @forelse(\App\Models\Message::latest()->take(5)->get() as $message)
            <div class="p-4 hover:bg-gray-50 transition-colors">
                <div class="flex items-start justify-between mb-2">
                    <h3 class="font-semibold text-navy">{{ $message->name }}</h3>
                    @if(!$message->is_read)
                    <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full">Baru</span>
                    @endif
                </div>
                <p class="text-sm text-gray-600 mb-2 line-clamp-2">{{ $message->body ?? 'Ingin bergabung dengan Naposo' }}</p>
                <div class="flex items-center text-xs text-gray-500">
                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                    </svg>
                    {{ $message->whatsapp }}
                    <span class="mx-2">•</span>
                    {{ $message->created_at->diffForHumans() }}
                </div>
            </div>
            @empty
            <div class="p-8 text-center text-gray-500">
                <svg class="w-12 h-12 mx-auto mb-3 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                </svg>
                <p>Belum ada pesan masuk</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Quick Links -->
    <div class="space-y-4">
        <div class="bg-gradient-to-br from-blue-bright to-cyan-bright rounded-2xl shadow-md p-6 text-white">
            <h2 class="text-xl font-bold mb-2">Menu Prioritas</h2>
            <p class="mb-4 text-white/90">Kelola foto kegiatan dengan mudah</p>
            <a href="{{ route('admin.gallery.index') }}" class="inline-flex items-center bg-white text-blue-bright px-6 py-3 rounded-full font-semibold hover:bg-gray-100 transition-colors">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/>
                </svg>
                Kelola Galeri
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-md p-6">
            <h2 class="text-xl font-bold text-navy mb-4">Menu Lainnya</h2>
            <div class="space-y-3">
                <a href="{{ route('admin.activities.index') }}" class="flex items-center p-3 rounded-lg hover:bg-gray-50 transition-colors">
                    <div class="w-10 h-10 bg-blue-bright/10 rounded-lg flex items-center justify-center mr-3">
                        <svg class="w-5 h-5 text-blue-bright" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
                        </svg>
                    </div>
                    <span class="font-medium text-navy">Kelola Kegiatan</span>
                </a>

                <a href="{{ route('admin.board.index') }}" class="flex items-center p-3 rounded-lg hover:bg-gray-50 transition-colors">
                    <div class="w-10 h-10 bg-cyan-bright/10 rounded-lg flex items-center justify-center mr-3">
                        <svg class="w-5 h-5 text-cyan-bright" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>
                        </svg>
                    </div>
                    <span class="font-medium text-navy">Kelola Pengurus</span>
                </a>

                <a href="{{ route('admin.settings.index') }}" class="flex items-center p-3 rounded-lg hover:bg-gray-50 transition-colors">
                    <div class="w-10 h-10 bg-blue-bright/10 rounded-lg flex items-center justify-center mr-3">
                        <svg class="w-5 h-5 text-blue-bright" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M19.14 12.94c.04-.3.06-.61.06-.94 0-.32-.02-.64-.07-.94l2.03-1.58c.18-.14.23-.41.12-.61l-1.92-3.32c-.12-.22-.37-.29-.59-.22l-2.39.96c-.5-.38-1.03-.7-1.62-.94l-.36-2.54c-.04-.24-.24-.41-.48-.41h-3.84c-.24 0-.43.17-.47.41l-.36 2.54c-.59.24-1.13.57-1.62.94l-2.39-.96c-.22-.08-.47 0-.59.22L2.74 8.87c-.12.21-.08.47.12.61l2.03 1.58c-.05.3-.09.63-.09.94s.02.64.07.94l-2.03 1.58c-.18.14-.23.41-.12.61l1.92 3.32c.12.22.37.29.59.22l2.39-.96c.5.38 1.03.7 1.62.94l.36 2.54c.05.24.24.41.48.41h3.84c.24 0 .44-.17.47-.41l.36-2.54c.59-.24 1.13-.56 1.62-.94l2.39.96c.22.08.47 0 .59-.22l1.92-3.32c.12-.22.07-.47-.12-.61l-2.01-1.58zM12 15.6c-1.98 0-3.6-1.62-3.6-3.6s1.62-3.6 3.6-3.6 3.6 1.62 3.6 3.6-1.62 3.6-3.6 3.6z"/>
                        </svg>
                    </div>
                    <span class="font-medium text-navy">Pengaturan Situs</span>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Info Box -->
<div class="bg-blue-50 border border-blue-200 rounded-2xl p-6">
    <div class="flex items-start">
        <div class="flex-shrink-0">
            <svg class="w-6 h-6 text-blue-bright" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/>
            </svg>
        </div>
        <div class="ml-4">
            <h3 class="text-lg font-semibold text-navy mb-1">Informasi Penting</h3>
            <ul class="text-sm text-gray-700 space-y-1">
                <li>• <strong>Menu Prioritas:</strong> Fokus pada pengelolaan Galeri foto kegiatan</li>
                <li>• <strong>Upload File:</strong> Maksimal 3 MB, format: jpg, jpeg, png, webp</li>
                <li>• <strong>Keamanan:</strong> URL admin tidak ada link dari halaman publik</li>
                <li>• <strong>Logout:</strong> Selalu logout setelah selesai menggunakan panel admin</li>
            </ul>
        </div>
    </div>
</div>
@endsection
