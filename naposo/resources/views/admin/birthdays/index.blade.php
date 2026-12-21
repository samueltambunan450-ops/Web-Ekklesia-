@extends('layouts.admin')

@section('title', 'Ulang Tahun Anggota - Admin Naposo')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-navy">Ulang Tahun Anggota</h1>
    <p class="mt-2 text-gray-600">Tanggal lahir dipakai untuk ucapan bulan ini. Tahun lahir tidak ditampilkan ke publik.</p>
</div>

<form method="POST" action="{{ route('admin.birthdays.store') }}" class="mb-8 grid gap-4 rounded-2xl bg-white p-6 sm:grid-cols-[1fr_1fr_auto] sm:items-end">
    @csrf
    <div>
        <label for="birthday-name" class="mb-2 block font-semibold text-navy">Nama anggota</label>
        <input id="birthday-name" name="name" value="{{ old('name') }}" required maxlength="255"
               class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-blue-bright focus:outline-none">
        @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="birthday-date" class="mb-2 block font-semibold text-navy">Tanggal lahir</label>
        <input id="birthday-date" type="date" name="birth_date" value="{{ old('birth_date') }}" required max="{{ today()->toDateString() }}"
               class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-blue-bright focus:outline-none">
        @error('birth_date')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <button class="rounded-full bg-blue-bright px-6 py-3 font-bold text-white hover:bg-navy">Tambah anggota</button>
</form>

<div class="space-y-3">
    @forelse($birthdayMembers as $birthday)
    <div class="rounded-2xl bg-white p-5">
        <form method="POST" action="{{ route('admin.birthdays.update', $birthday) }}" class="grid gap-3 sm:grid-cols-[1fr_1fr_auto_auto] sm:items-center">
            @csrf
            @method('PATCH')
            <label class="sr-only" for="birthday-name-{{ $birthday->id }}">Nama anggota</label>
            <input id="birthday-name-{{ $birthday->id }}" name="name" value="{{ $birthday->name }}" required maxlength="255"
                   class="rounded-xl border border-gray-300 px-4 py-3 focus:border-blue-bright focus:outline-none">
            <label class="sr-only" for="birthday-date-{{ $birthday->id }}">Tanggal lahir</label>
            <input id="birthday-date-{{ $birthday->id }}" type="date" name="birth_date" value="{{ $birthday->birth_date->format('Y-m-d') }}" required max="{{ today()->toDateString() }}"
                   class="rounded-xl border border-gray-300 px-4 py-3 focus:border-blue-bright focus:outline-none">
            <button class="rounded-full border border-blue-200 px-5 py-3 font-bold text-blue-bright hover:bg-blue-50">Simpan</button>
        </form>
        <form method="POST" action="{{ route('admin.birthdays.destroy', $birthday) }}" class="mt-2 text-right" onsubmit="return confirm('Hapus data ulang tahun {{ $birthday->name }}?')">
            @csrf
            @method('DELETE')
            <button class="px-3 py-1 text-sm font-semibold text-red-600 hover:underline">Hapus</button>
        </form>
    </div>
    @empty
    <p class="rounded-2xl bg-white p-8 text-center text-gray-500">Belum ada anggota yang dicatat.</p>
    @endforelse
</div>

<div class="mt-6">{{ $birthdayMembers->links() }}</div>
@endsection
