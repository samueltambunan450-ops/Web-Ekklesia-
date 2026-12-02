@extends('layouts.admin')

@section('title', 'Tambah Foto - Admin Naposo')

@section('content')
<div class="mb-8">
    <div class="flex items-center mb-4">
        <a href="{{ route('admin.gallery.index') }}" class="text-gray-600 hover:text-navy mr-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <div>
            <h1 class="text-3xl font-bold text-navy mb-2">Tambah Foto Galeri</h1>
            <p class="text-gray-600">Upload foto kegiatan baru ke galeri</p>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Form -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl shadow-md p-8">
            <form method="POST" action="{{ route('admin.gallery.store') }}" enctype="multipart/form-data" x-data="{ 
                imagePreview: null,
                fileName: '',
                fileSize: '',
                handleFileSelect(event) {
                    const file = event.target.files[0];
                    if (file) {
                        this.fileName = file.name;
                        this.fileSize = (file.size / 1024 / 1024).toFixed(2) + ' MB';
                        
                        const reader = new FileReader();
                        reader.onload = (e) => {
                            this.imagePreview = e.target.result;
                        };
                        reader.readAsDataURL(file);
                    }
                }
            }">
                @csrf

                <!-- Upload Image -->
                <div class="mb-6">
                    <label class="block text-navy font-semibold mb-2">
                        Upload Foto <span class="text-red-500">*</span>
                    </label>
                    <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-blue-bright transition-colors cursor-pointer"
                         @click="$refs.fileInput.click()">
                        <input type="file" 
                               name="image" 
                               x-ref="fileInput"
                               @change="handleFileSelect"
                               accept="image/jpeg,image/jpg,image/png,image/webp"
                               class="hidden"
                               required>
                        
                        <template x-if="!imagePreview">
                            <div>
                                <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                </svg>
                                <p class="text-gray-600 font-medium mb-1">Klik untuk upload foto</p>
                                <p class="text-sm text-gray-500">Format: JPG, JPEG, PNG, WEBP (Maks. 3 MB)</p>
                            </div>
                        </template>
                        
                        <template x-if="imagePreview">
                            <div>
                                <img :src="imagePreview" alt="Preview" class="max-h-64 mx-auto rounded-lg mb-4">
                                <div class="flex items-center justify-center gap-4 text-sm text-gray-600">
                                    <span x-text="fileName"></span>
                                    <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded" x-text="fileSize"></span>
                                </div>
                                <button type="button" 
                                        @click.stop="imagePreview = null; fileName = ''; fileSize = ''; $refs.fileInput.value = ''"
                                        class="mt-4 text-red-500 hover:text-red-700 text-sm font-medium">
                                    Hapus & Pilih Lagi
                                </button>
                            </div>
                        </template>
                    </div>
                    @error('image')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Title -->
                <div class="mb-6">
                    <label for="title" class="block text-navy font-semibold mb-2">
                        Judul Foto <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="title" 
                           name="title" 
                           value="{{ old('title') }}"
                           required
                           placeholder="Contoh: Ibadah Minggu 15 Desember 2024"
                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-bright focus:outline-none transition-colors">
                    @error('title')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tanggal -->
                <div class="mb-6">
                    <label for="taken_at" class="block text-navy font-semibold mb-2">
                        Tanggal Foto <span class="text-red-500">*</span>
                    </label>
                    <input type="date" 
                           id="taken_at" 
                           name="taken_at" 
                           value="{{ old('taken_at', date('Y-m-d')) }}"
                           required
                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-bright focus:outline-none transition-colors">
                    @error('taken_at')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Activity -->
                <div class="mb-6">
                    <label for="activity_id" class="block text-navy font-semibold mb-2">
                        Kegiatan Terkait <span class="text-gray-500 text-sm font-normal">(Opsional)</span>
                    </label>
                    <select id="activity_id" 
                            name="activity_id" 
                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-bright focus:outline-none transition-colors">
                        <option value="">-- Pilih Kegiatan (Opsional) --</option>
                        @foreach($activities as $activity)
                        <option value="{{ $activity->id }}" {{ old('activity_id') == $activity->id ? 'selected' : '' }}>
                            {{ $activity->title }} ({{ $activity->date->format('d M Y') }})
                        </option>
                        @endforeach
                    </select>
                    @error('activity_id')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                    <p class="text-sm text-gray-500 mt-2">
                        <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/>
                        </svg>
                        Menghubungkan foto dengan kegiatan membantu organisasi galeri
                    </p>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-4">
                    <button type="submit" class="flex-1 bg-blue-bright text-white px-8 py-4 rounded-full font-semibold hover:bg-navy transition-all hover:scale-105 shadow-lg">
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Upload Foto
                    </button>
                    <a href="{{ route('admin.gallery.index') }}" class="px-8 py-4 border-2 border-gray-300 text-gray-700 rounded-full font-semibold hover:bg-gray-50 transition-colors">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Info Sidebar -->
    <div class="space-y-6">
        <!-- Requirements -->
        <div class="bg-blue-50 border border-blue-200 rounded-2xl p-6">
            <h3 class="font-bold text-navy mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-blue-bright" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/>
                </svg>
                Persyaratan Upload
            </h3>
            <ul class="space-y-2 text-sm text-gray-700">
                <li class="flex items-start">
                    <svg class="w-5 h-5 mr-2 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                    </svg>
                    Format: JPG, JPEG, PNG, WEBP
                </li>
                <li class="flex items-start">
                    <svg class="w-5 h-5 mr-2 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                    </svg>
                    Ukuran maksimal: 3 MB
                </li>
                <li class="flex items-start">
                    <svg class="w-5 h-5 mr-2 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                    </svg>
                    Judul wajib diisi
                </li>
                <li class="flex items-start">
                    <svg class="w-5 h-5 mr-2 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                    </svg>
                    Tanggal wajib diisi
                </li>
            </ul>
        </div>

        <!-- Tips -->
        <div class="bg-cyan-50 border border-cyan-200 rounded-2xl p-6">
            <h3 class="font-bold text-navy mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-cyan-bright" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
                Tips Upload Foto
            </h3>
            <ul class="space-y-2 text-sm text-gray-700">
                <li>• Gunakan foto berkualitas tinggi</li>
                <li>• Pastikan foto tidak blur</li>
                <li>• Hindari watermark yang mengganggu</li>
                <li>• Berikan judul yang deskriptif</li>
                <li>• Hubungkan dengan kegiatan terkait</li>
            </ul>
        </div>

        <!-- Security -->
        <div class="bg-green-50 border border-green-200 rounded-2xl p-6">
            <h3 class="font-bold text-navy mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/>
                </svg>
                Keamanan File
            </h3>
            <p class="text-sm text-gray-700">
                File disimpan dengan nama acak dan validasi MIME type untuk keamanan. Hanya admin yang dapat menghapus foto.
            </p>
        </div>
    </div>
</div>
@endsection
