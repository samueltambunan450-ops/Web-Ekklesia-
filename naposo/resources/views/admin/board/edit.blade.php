@extends('layouts.admin')

@section('content')
<div class="mb-8">
    <a href="{{ route('admin.board.index') }}" class="text-gray-600 hover:text-navy inline-flex items-center mb-4">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Kembali
    </a>
    <h1 class="text-3xl font-bold text-navy">Edit Pengurus BPH</h1>
</div>

<div class="bg-white rounded-2xl shadow-md p-8 max-w-2xl">
    <form method="POST" action="{{ route('admin.board.update', $member) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="mb-6">
            <label class="block text-navy font-semibold mb-2">Nama <span class="text-red-500">*</span></label>
            <input type="text" name="name" value="{{ old('name', $member->name) }}" required
                   class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-bright focus:outline-none">
        </div>

        <div class="grid grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-navy font-semibold mb-2">Jabatan <span class="text-red-500">*</span></label>
                <input type="text" name="position" value="{{ old('position', $member->position) }}" required
                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-bright focus:outline-none">
            </div>
            <div>
                <label class="block text-navy font-semibold mb-2">Urutan <span class="text-red-500">*</span></label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $member->sort_order) }}" required
                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-bright focus:outline-none">
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-navy font-semibold mb-2">Periode <span class="text-red-500">*</span></label>
            <input type="text" name="period" value="{{ old('period', $member->period) }}" required
                   placeholder="Contoh: 2026-2028"
                   class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-bright focus:outline-none">
        </div>

        <div class="grid gap-6 md:grid-cols-2 mb-6">
            <div>
                <label class="block text-navy font-semibold mb-2">Unit pelayanan</label>
                <input type="text" name="unit" value="{{ old('unit', $member->unit) }}" maxlength="255"
                       placeholder="Contoh: Seksi Musik"
                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-bright focus:outline-none">
            </div>
            <div>
                <label class="block text-navy font-semibold mb-2">Kutipan favorit</label>
                <input type="text" name="favorite_quote" value="{{ old('favorite_quote', $member->favorite_quote) }}" maxlength="500"
                       placeholder="Kutipan atau ayat favorit"
                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-bright focus:outline-none">
            </div>
        </div>

        <!-- Visi, Misi, Program Kerja Section -->
        <div class="bg-blue-50 p-6 rounded-xl mb-6 border-2 border-blue-100">
            <h3 class="text-lg font-bold text-navy mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-blue-bright" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
                </svg>
                Visi, Misi & Program Kerja
            </h3>
            
            <div class="mb-6">
                <label class="block text-navy font-semibold mb-2 flex items-center">
                    <svg class="w-4 h-4 mr-2 text-blue-bright" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                    </svg>
                    Visi
                </label>
                <textarea name="vision" rows="3" 
                          placeholder="Tuliskan visi pengurus untuk periode ini..."
                          class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-bright focus:outline-none resize-none">{{ old('vision', $member->vision) }}</textarea>
                <p class="text-sm text-gray-500 mt-1">Visi akan ditampilkan di halaman detail pengurus</p>
            </div>

            <div class="mb-6">
                <label class="block text-navy font-semibold mb-2 flex items-center">
                    <svg class="w-4 h-4 mr-2 text-cyan-bright" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M9 11H7v2h2v-2zm4 0h-2v2h2v-2zm4 0h-2v2h2v-2zm2-7h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V9h14v11z"/>
                    </svg>
                    Misi
                </label>
                <textarea name="mission" rows="6" 
                          placeholder="Tuliskan misi pengurus (bisa dipisah dengan enter untuk list)&#10;Contoh:&#10;1. Misi pertama&#10;2. Misi kedua&#10;3. Misi ketiga"
                          class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-bright focus:outline-none resize-none">{{ old('mission', $member->mission) }}</textarea>
                <p class="text-sm text-gray-500 mt-1">Pisahkan setiap misi dengan enter (line break)</p>
            </div>

            <div class="mb-0">
                <label class="block text-navy font-semibold mb-2 flex items-center">
                    <svg class="w-4 h-4 mr-2 text-blue-bright" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
                    </svg>
                    Program Kerja
                </label>
                <textarea name="programs" rows="6" 
                          placeholder="Tuliskan program kerja (bisa dipisah dengan enter untuk list)&#10;Contoh:&#10;1. Program pertama&#10;2. Program kedua&#10;3. Program ketiga"
                          class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-bright focus:outline-none resize-none">{{ old('programs', $member->programs) }}</textarea>
                <p class="text-sm text-gray-500 mt-1">Pisahkan setiap program dengan enter (line break)</p>
            </div>
        </div>

        @if($member->photo_path)
        <div class="mb-6">
            <label class="block text-navy font-semibold mb-2">Foto Saat Ini</label>
            <img src="{{ Storage::url($member->photo_path) }}" alt="{{ $member->name }}" class="w-32 h-32 rounded-full object-cover">
        </div>
        @endif

        <div class="mb-6">
            <label class="block text-navy font-semibold mb-2">Ganti Foto (Opsional)</label>
            <x-image-cropper 
                inputId="photo" 
                name="photo" 
                uniqueId="Edit"
                helpText="Format: JPG, PNG, WEBP (Max 2MB). Klik untuk mengatur posisi foto agar rapi dan terpusat."
            />
        </div>

        <div class="flex gap-4">
            <button type="submit" class="flex-1 bg-blue-bright text-white px-8 py-4 rounded-full font-semibold hover:bg-navy">
                Update
            </button>
            <a href="{{ route('admin.board.index') }}" class="px-8 py-4 border-2 border-gray-300 text-gray-700 rounded-full font-semibold">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
