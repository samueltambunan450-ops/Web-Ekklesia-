@extends('layouts.admin')

@section('title', 'Tambah Kegiatan - Admin Naposo')

@section('content')
<div class="mb-8">
    <a href="{{ route('admin.activities.index') }}" class="text-gray-600 hover:text-navy inline-flex items-center mb-4">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Kembali
    </a>
    <h1 class="text-3xl font-bold text-navy">Tambah Kegiatan Baru</h1>
</div>

<div class="bg-white rounded-2xl shadow-md p-8 max-w-3xl">
    <form method="POST" action="{{ route('admin.activities.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-6">
            <label for="title" class="block text-navy font-semibold mb-2">Nama Kegiatan <span class="text-red-500">*</span></label>
            <input type="text" id="title" name="title" value="{{ old('title') }}" required
                   class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-bright focus:outline-none">
            @error('title')<p class="text-red-500 text-sm mt-2">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label for="category" class="block text-navy font-semibold mb-2">Kategori Kegiatan <span class="text-red-500">*</span></label>
                <select id="category" name="category" required
                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-bright focus:outline-none bg-white">
                    @foreach(\App\Models\Activity::getCategoryOptions() as $catKey => $catInfo)
                    <option value="{{ $catKey }}" {{ old('category') == $catKey ? 'selected' : '' }}>
                        {{ $catInfo['label'] }}
                    </option>
                    @endforeach
                </select>
                @error('category')<p class="text-red-500 text-sm mt-2">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="time" class="block text-navy font-semibold mb-2">Waktu / Jam (Contoh: 19:00 WIB)</label>
                <input type="text" id="time" name="time" value="{{ old('time', '19:00 WIB') }}" placeholder="19:00 WIB"
                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-bright focus:outline-none">
                @error('time')<p class="text-red-500 text-sm mt-2">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label for="date" class="block text-navy font-semibold mb-2">Tanggal <span class="text-red-500">*</span></label>
                <input type="date" id="date" name="date" value="{{ old('date') }}" required
                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-bright focus:outline-none">
                @error('date')<p class="text-red-500 text-sm mt-2">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="location" class="block text-navy font-semibold mb-2">Lokasi <span class="text-red-500">*</span></label>
                <input type="text" id="location" name="location" value="{{ old('location', 'HKBP Mahanaim') }}" required
                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-bright focus:outline-none">
                @error('location')<p class="text-red-500 text-sm mt-2">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="mb-6">
            <label for="description" class="block text-navy font-semibold mb-2">Deskripsi</label>
            <textarea id="description" name="description" rows="4"
                      class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-bright focus:outline-none">{{ old('description') }}</textarea>
            @error('description')<p class="text-red-500 text-sm mt-2">{{ $message }}</p>@enderror
        </div>

        <div class="mb-6">
            <label for="poster" class="block text-navy font-semibold mb-2">Poster (Opsional)</label>
            <input type="file" id="poster" name="poster" accept="image/*"
                   class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-bright focus:outline-none">
            <p class="text-sm text-gray-500 mt-2">Format: JPG, PNG, WEBP (Max 3MB)</p>
            @error('poster')<p class="text-red-500 text-sm mt-2">{{ $message }}</p>@enderror
        </div>

        <div class="mb-6">
            <label class="flex items-center cursor-pointer">
                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}
                       class="w-5 h-5 text-blue-bright border-gray-300 rounded focus:ring-blue-bright">
                <span class="ml-3 text-navy font-semibold">Tandai sebagai Kegiatan Unggulan</span>
            </label>
            <p class="text-sm text-gray-500 mt-2">Kegiatan unggulan akan ditampilkan di halaman depan website</p>
        </div>

        <!-- Registration Section -->
        <div class="bg-gradient-to-r from-blue-50 to-cyan-50 p-6 rounded-xl mb-6 border-2 border-blue-100">
            <h3 class="text-lg font-bold text-navy mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-blue-bright" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                </svg>
                Pendaftaran Peserta
            </h3>

            <div class="mb-4">
                <label class="flex items-center cursor-pointer">
                    <input type="checkbox" id="requires_registration" name="requires_registration" value="1" {{ old('requires_registration') ? 'checked' : '' }}
                           class="w-5 h-5 text-blue-bright border-gray-300 rounded focus:ring-blue-bright"
                           onchange="toggleRegistrationFields(this.checked)">
                    <span class="ml-3 text-navy font-semibold">Kegiatan Ini Membutuhkan Pendaftaran</span>
                </label>
                <p class="text-sm text-gray-500 mt-2 ml-8">Anggota dapat mendaftar/mengisi nama untuk kegiatan ini</p>
            </div>

            <div id="registrationFields" class="space-y-4" style="display: {{ old('requires_registration') ? 'block' : 'none' }};">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="max_participants" class="block text-navy font-semibold mb-2">Maks. Peserta (Opsional)</label>
                        <input type="number" id="max_participants" name="max_participants" value="{{ old('max_participants') }}" 
                               min="1" placeholder="Contoh: 50"
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-bright focus:outline-none">
                        <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ada batasan</p>
                                @error('max_participants')<p class="text-red-500 text-sm mt-2">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="registration_deadline" class="block text-navy font-semibold mb-2">Batas Pendaftaran (Opsional)</label>
                        <input type="datetime-local" id="registration_deadline" name="registration_deadline" 
                               value="{{ old('registration_deadline') }}"
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-bright focus:outline-none">
                        <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ada batas waktu</p>
                        @error('registration_deadline')<p class="text-red-500 text-sm mt-2">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>
            @error('requires_registration')<p class="text-red-500 text-sm mt-3">{{ $message }}</p>@enderror
        </div>

        <script>
            function toggleRegistrationFields(show) {
                document.getElementById('registrationFields').style.display = show ? 'block' : 'none';
            }
        </script>

        <div class="flex gap-4">
            <button type="submit" class="flex-1 bg-blue-bright text-white px-8 py-4 rounded-full font-semibold hover:bg-navy transition-all">
                Simpan Kegiatan
            </button>
            <a href="{{ route('admin.activities.index') }}" class="px-8 py-4 border-2 border-gray-300 text-gray-700 rounded-full font-semibold hover:bg-gray-50">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
