@extends('layouts.admin')

@section('title', 'Peserta Kegiatan - Admin Naposo')

@section('content')
<div class="mb-8">
    <a href="{{ route('admin.activities.index') }}" class="mb-4 inline-flex items-center text-gray-600 hover:text-navy">
        <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Kembali ke kegiatan
    </a>
    <h1 class="text-3xl font-bold text-navy">Daftar Peserta</h1>
    <p class="mt-2 text-gray-600">{{ $activity->title }} · {{ $activity->formatted_date }}</p>
</div>

<div class="mb-6 flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-blue-100 bg-blue-50 p-5">
    <div>
        <p class="text-sm font-semibold text-slate-600">Peserta terdaftar</p>
        <p class="text-2xl font-black text-navy">
            {{ $registrations->total() }}{{ $activity->max_participants ? ' / ' . $activity->max_participants : '' }}
        </p>
    </div>
    <a href="{{ route('activity.show', $activity->slug) }}" target="_blank" rel="noopener noreferrer"
       class="rounded-xl bg-white px-4 py-2.5 text-sm font-bold text-blue-bright shadow-sm hover:bg-blue-100">
        Lihat halaman kegiatan
    </a>
</div>

<div class="overflow-hidden rounded-2xl bg-white shadow-md">
    @if($registrations->count())
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="border-b border-gray-200 bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">Nama</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">Catatan</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">Waktu daftar</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($registrations as $registration)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-4 font-semibold text-navy">{{ $registration->name }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $registration->notes ?: '—' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $registration->created_at->locale('id')->isoFormat('D MMM Y, HH:mm') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="p-12 text-center">
        <h2 class="text-lg font-bold text-navy">Belum ada peserta</h2>
        <p class="mt-2 text-sm text-gray-500">Pendaftar kegiatan ini akan muncul di halaman ini.</p>
    </div>
    @endif

    @if($registrations->hasPages())
    <div class="border-t border-gray-200 px-6 py-4">
        {{ $registrations->links() }}
    </div>
    @endif
</div>
@endsection
