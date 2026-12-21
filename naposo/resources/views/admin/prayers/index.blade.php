@extends('layouts.admin')

@section('title', 'Dinding Doa - Admin Naposo')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-navy">Moderasi Dinding Doa</h1>
    <p class="mt-2 text-gray-600">Tinjau setiap pokok doa sebelum ditampilkan kepada pengunjung.</p>
</div>

<div class="space-y-4">
    @forelse($prayerRequests as $prayer)
    <article class="rounded-2xl bg-white p-6">
        <div class="flex flex-col justify-between gap-5 md:flex-row">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="font-bold text-navy">{{ $prayer->is_anonymous ? 'Anonim' : ($prayer->name ?: 'Pengunjung') }}</span>
                    <span class="rounded-full px-3 py-1 text-xs font-bold {{ $prayer->is_approved ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">
                        {{ $prayer->is_approved ? 'Tampil' : 'Menunggu moderasi' }}
                    </span>
                    <span class="text-sm text-gray-500">{{ $prayer->created_at->format('d/m/Y H:i') }}</span>
                </div>
                <p class="mt-3 whitespace-pre-line text-gray-700">{{ $prayer->body }}</p>
                @if($prayer->is_approved)
                    <p class="mt-3 text-sm text-blue-bright">🙏 {{ $prayer->prayed_count }} orang mendoakan</p>
                @endif
            </div>
            <div class="flex shrink-0 items-center gap-3">
                @unless($prayer->is_approved)
                <form method="POST" action="{{ route('admin.prayers.approve', $prayer) }}">
                    @csrf
                    @method('PATCH')
                    <button class="rounded-full bg-green-600 px-4 py-2 text-sm font-bold text-white hover:bg-green-700">Setujui</button>
                </form>
                @endunless
                <form method="POST" action="{{ route('admin.prayers.destroy', $prayer) }}" onsubmit="return confirm('Hapus pokok doa ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="rounded-full border border-red-200 px-4 py-2 text-sm font-bold text-red-600 hover:bg-red-50">Hapus</button>
                </form>
            </div>
        </div>
    </article>
    @empty
    <p class="rounded-2xl bg-white p-8 text-center text-gray-500">Belum ada pokok doa yang masuk.</p>
    @endforelse
</div>

<div class="mt-6">{{ $prayerRequests->links() }}</div>
@endsection
