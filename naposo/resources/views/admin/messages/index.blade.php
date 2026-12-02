@extends('layouts.admin')

@section('title', 'Pesan Masuk - Admin Naposo')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-navy mb-2">Pesan Masuk</h1>
    <p class="text-gray-600">Pesan dari formulir kontak website</p>
</div>

@if($messages->count() > 0)
<div class="bg-white rounded-2xl shadow-md divide-y divide-gray-200">
    @foreach($messages as $message)
    <div class="p-6 {{ $message->is_read ? 'bg-gray-50' : 'bg-white' }}">
        <div class="flex items-start justify-between mb-3">
            <div class="flex-1">
                <div class="flex items-center gap-3 mb-2">
                    <h3 class="font-bold text-navy">{{ $message->name }}</h3>
                    @if(!$message->is_read)
                    <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full">Baru</span>
                    @endif
                </div>
                <div class="flex items-center gap-4 text-sm text-gray-600">
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                        </svg>
                        {{ $message->whatsapp }}
                    </span>
                    <span>{{ $message->created_at->diffForHumans() }}</span>
                </div>
            </div>
            <div class="flex gap-2">
                @if(!$message->is_read)
                <form method="POST" action="{{ route('admin.messages.read', $message) }}">
                    @csrf
                    <button type="submit" class="text-blue-bright hover:text-navy p-2" title="Tandai dibaca">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </button>
                </form>
                @endif
                <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Yakin hapus pesan ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-500 hover:text-red-700 p-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
        @if($message->body)
        <p class="text-gray-700 bg-gray-100 p-4 rounded-lg">{{ $message->body }}</p>
        @endif
    </div>
    @endforeach
</div>

@if($messages->hasPages())
<div class="mt-6">
    {{ $messages->links() }}
</div>
@endif
@else
<div class="bg-white rounded-2xl shadow-md p-12 text-center">
    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
        <svg class="w-12 h-12 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
            <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
        </svg>
    </div>
    <h3 class="text-xl font-bold text-navy mb-2">Belum Ada Pesan</h3>
    <p class="text-gray-600">Pesan akan muncul ketika ada yang mengirim dari form kontak</p>
</div>
@endif
@endsection
