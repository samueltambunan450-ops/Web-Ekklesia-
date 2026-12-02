@extends('layouts.admin')

@section('title', 'Pengurus BPH - Admin Naposo')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h1 class="text-3xl font-bold text-navy mb-2">Kelola Pengurus BPH</h1>
        <p class="text-gray-600">Kelola data kepengurusan BPH Naposo</p>
    </div>
    <a href="{{ route('admin.board.create') }}" class="bg-blue-bright text-white px-6 py-3 rounded-full font-semibold hover:bg-navy transition-all inline-flex items-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Tambah Pengurus
    </a>
</div>

<div class="grid grid-cols-2 md:grid-cols-4 gap-6">
    @foreach($members as $member)
    <div class="bg-white rounded-2xl shadow-md p-6 text-center">
        <div class="w-24 h-24 mx-auto mb-4 bg-gradient-to-br from-navy to-blue-bright rounded-full overflow-hidden">
            @if($member->photo_path)
            <img src="{{ Storage::url($member->photo_path) }}" alt="{{ $member->name }}" class="w-full h-full object-cover">
            @endif
        </div>
        <p class="text-sm font-semibold text-cyan-bright mb-1">{{ $member->position }}</p>
        <h3 class="font-bold text-navy mb-4">{{ $member->name }}</h3>
        <div class="flex justify-center gap-2">
            <a href="{{ route('admin.board.edit', $member) }}" class="text-blue-bright hover:text-navy">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
            </a>
            <form method="POST" action="{{ route('admin.board.destroy', $member) }}" onsubmit="return confirm('Yakin hapus?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-500 hover:text-red-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>
    @endforeach
</div>
@endsection
