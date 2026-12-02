@extends('layouts.admin')

@section('title', 'Pengaturan Situs - Admin Naposo')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-navy mb-2">Pengaturan Situs</h1>
    <p class="text-gray-600">Kelola informasi kontak dan pengaturan website</p>
</div>

<div class="bg-white rounded-2xl shadow-md p-8 max-w-3xl">
    <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf
        @method('PUT')

        <div class="mb-6">
            <label for="alamat" class="block text-navy font-semibold mb-2">
                Alamat Gereja <span class="text-red-500">*</span>
            </label>
            <textarea id="alamat" name="alamat" rows="3" required
                      class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-bright focus:outline-none">{{ old('alamat', $settings['alamat'] ?? 'HKBP Mahanaim Batam') }}</textarea>
            @error('alamat')<p class="text-red-500 text-sm mt-2">{{ $message }}</p>@enderror
            <p class="text-sm text-gray-500 mt-2">Alamat lengkap HKBP Mahanaim Batam</p>
        </div>

        <div class="mb-6">
            <label for="jadwal_ibadah" class="block text-navy font-semibold mb-2">
                Jadwal Ibadah <span class="text-red-500">*</span>
            </label>
            <input type="text" id="jadwal_ibadah" name="jadwal_ibadah" value="{{ old('jadwal_ibadah', $settings['jadwal_ibadah'] ?? '[HARI, JAM]') }}" required
                   placeholder="Contoh: Setiap Minggu, 19:00 WIB"
                   class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-bright focus:outline-none">
            @error('jadwal_ibadah')<p class="text-red-500 text-sm mt-2">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-2 gap-6 mb-6">
            <div>
                <label for="instagram" class="block text-navy font-semibold mb-2">
                    Instagram <span class="text-red-500">*</span>
                </label>
                <input type="text" id="instagram" name="instagram" value="{{ old('instagram', $settings['instagram'] ?? '@ekklesia.nhkbpmahanaimbatam') }}" required
                       placeholder="@ekklesia.nhkbpmahanaimbatam"
                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-bright focus:outline-none">
                @error('instagram')<p class="text-red-500 text-sm mt-2">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="whatsapp" class="block text-navy font-semibold mb-2">
                    WhatsApp <span class="text-red-500">*</span>
                </label>
                <input type="text" id="whatsapp" name="whatsapp" value="{{ old('whatsapp', $settings['whatsapp'] ?? '+62 823-6990-8303') }}" required
                       placeholder="+62 823-6990-8303"
                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-bright focus:outline-none">
                @error('whatsapp')<p class="text-red-500 text-sm mt-2">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="mb-6">
            <label for="tagline" class="block text-navy font-semibold mb-2">
                Tagline <span class="text-red-500">*</span>
            </label>
            <input type="text" id="tagline" name="tagline" value="{{ old('tagline', $settings['tagline'] ?? 'PELAYANAN, PERSEKUTUAN, DAN KREATIVITAS ANAK MUDA HKBP MAHANAIM') }}" required
                   class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-bright focus:outline-none">
            @error('tagline')<p class="text-red-500 text-sm mt-2">{{ $message }}</p>@enderror
            <p class="text-sm text-gray-500 mt-2">Ditampilkan di hero section homepage</p>
        </div>

        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-6">
            <div class="flex items-start">
                <svg class="w-5 h-5 text-blue-bright mr-3 mt-0.5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/>
                </svg>
                <div class="text-sm text-gray-700">
                    <p class="font-semibold mb-1">Informasi Penting:</p>
                    <p>Perubahan pengaturan akan langsung terlihat di semua halaman website setelah disimpan.</p>
                </div>
            </div>
        </div>

        <button type="submit" class="w-full bg-blue-bright text-white px-8 py-4 rounded-full font-semibold hover:bg-navy transition-all hover:scale-105 shadow-lg">
            Simpan Pengaturan
        </button>
    </form>
</div>
@endsection
