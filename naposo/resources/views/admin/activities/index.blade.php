@extends('layouts.admin')

@section('title', 'Kegiatan - Admin Naposo')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h1 class="text-3xl font-bold text-navy mb-2">Kelola Kegiatan</h1>
        <p class="text-gray-600">Tambah, edit, tandai di kalender, dan kelola kegiatan Naposo</p>
    </div>
    <div class="flex gap-3">
        <a href="{{ route('admin.calendar.index') }}" class="bg-cyan-500 hover:bg-cyan-600 text-white px-5 py-3 rounded-full font-semibold transition-all hover:scale-105 shadow-md inline-flex items-center">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                <path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10zm0-12H5V6h14v2zm-7 5h5v5h-5v-5z"/>
            </svg>
            Tandai di Kalender
        </a>
        <a href="{{ route('admin.activities.create') }}" class="bg-blue-bright text-white px-5 py-3 rounded-full font-semibold hover:bg-navy transition-all hover:scale-105 shadow-lg inline-flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Kegiatan
        </a>
    </div>
</div>

@if(session('success'))
<div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 rounded-xl font-medium shadow-sm flex items-center justify-between">
    <div class="flex items-center">
        <svg class="w-5 h-5 mr-2 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
        </svg>
        {{ session('success') }}
    </div>
</div>
@endif

@if($activities->count() > 0)
<div class="bg-white rounded-2xl shadow-md overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50 border-b-2 border-gray-200">
            <tr>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Kegiatan</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Kategori</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tanggal & Jam</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Lokasi</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                <th class="px-6 py-4 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @foreach($activities as $activity)
            @php $meta = $activity->category_meta; @endphp
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-6 py-4">
                    <div class="flex items-center">
                        @if($activity->poster_path)
                        <img src="{{ Storage::url($activity->poster_path) }}" alt="{{ $activity->title }}" class="w-16 h-16 object-cover rounded-lg mr-4">
                        @else
                        <div class="w-16 h-16 bg-gradient-to-br from-navy to-blue-bright rounded-lg mr-4 flex items-center justify-center text-white font-bold text-lg">
                            {{ $activity->date->format('d') }}
                        </div>
                        @endif
                        <div>
                            <p class="font-semibold text-navy">{{ $activity->title }}</p>
                            @if($activity->description)
                            <p class="text-sm text-gray-600 line-clamp-1">{{ $activity->description }}</p>
                            @endif
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $meta['badge'] }}">
                        <span class="w-2 h-2 rounded-full mr-1.5" style="background-color: {{ $meta['color'] }};"></span>
                        {{ $meta['label'] }}
                    </span>
                </td>
                <td class="px-6 py-4 text-sm text-gray-700">
                    <div class="font-semibold">{{ $activity->date->format('d M Y') }}</div>
                    <div class="text-xs text-gray-500">{{ $activity->time ?? '19:00 WIB' }}</div>
                </td>
                <td class="px-6 py-4 text-sm text-gray-600">
                    {{ $activity->location }}
                </td>
                <td class="px-6 py-4">
                    @if($activity->is_featured)
                    <span class="bg-cyan-bright text-navy-dark text-xs px-3 py-1 rounded-full font-semibold">Unggulan</span>
                    @else
                    <span class="bg-gray-200 text-gray-600 text-xs px-3 py-1 rounded-full">Biasa</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-right">
                    <div class="flex justify-end gap-2">
                        @if($activity->requires_registration || $activity->registration_count > 0)
                        <a href="{{ route('admin.activities.registrations', $activity) }}"
                           class="inline-flex items-center gap-1 rounded-lg bg-blue-50 px-3 py-2 text-xs font-bold text-blue-bright hover:bg-blue-100"
                           aria-label="Lihat {{ $activity->registration_count }} peserta {{ $activity->title }}">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/>
                            </svg>
                            Peserta {{ $activity->registration_count }}
                        </a>
                        @endif
                        <a href="{{ route('admin.activities.edit', $activity) }}" class="text-blue-bright hover:text-navy p-2 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </a>
                        <form method="POST" action="{{ route('admin.activities.destroy', $activity) }}" 
                              onsubmit="return confirm('Yakin ingin menghapus kegiatan ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 p-2 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @if($activities->hasPages())
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $activities->links() }}
    </div>
    @endif
</div>
@else
<div class="bg-white rounded-2xl shadow-md p-12 text-center">
    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
        <svg class="w-12 h-12 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
            <path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
        </svg>
    </div>
    <h3 class="text-xl font-bold text-navy mb-2">Belum Ada Kegiatan</h3>
    <p class="text-gray-600 mb-6">Mulai tambahkan kegiatan Naposo sekarang</p>
    <a href="{{ route('admin.activities.create') }}" class="bg-blue-bright text-white px-8 py-3 rounded-full font-semibold hover:bg-navy transition-all inline-flex items-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Tambah Kegiatan Pertama
    </a>
</div>
@endif
@endsection
