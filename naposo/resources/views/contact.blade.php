@extends('layouts.app')

@section('title', 'Kontak - Naposo Ekklesia')

@section('content')
<x-navbar />
<div class="h-20"></div>

<!-- Hero -->
<section class="bg-gradient-to-br from-navy-dark to-navy py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <p class="label-small text-cyan-bright mb-4">HUBUNGI KAMI</p>
        <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-6">
            Kontak & <span class="text-cyan-bright">Bergabung</span>
        </h1>
        <p class="text-xl text-gray-300 max-w-3xl mx-auto">
            Tertarik bergabung dengan Naposo Ekklesia? Hubungi kami atau isi formulir di bawah ini
        </p>
    </div>
</section>

<!-- Contact Content -->
<section class="py-20 bg-light-bg scroll-reveal">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Contact Info -->
            <div class="scroll-reveal" style="animation-delay: 0.1s">
                <h2 class="text-3xl font-bold text-navy mb-8">Informasi Kontak</h2>
                
                <div class="space-y-6">
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0 w-12 h-12 bg-blue-bright rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg text-navy mb-1">Alamat</h3>
                            <a href="https://maps.app.goo.gl/moM3hXaHee3KwABK6" target="_blank" rel="noopener noreferrer" class="text-blue-bright hover:underline">
                                {{ \App\Models\Setting::get('alamat', 'HKBP Mahanaim Batam') }}
                                <span class="block text-sm">Lihat petunjuk arah di Google Maps</span>
                            </a>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0 w-12 h-12 bg-cyan-bright rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-navy-dark" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg text-navy mb-1">Jadwal Ibadah</h3>
                            <p class="text-gray-600">{{ \App\Models\Setting::get('jadwal_ibadah', '[HARI, JAM]') }}</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0 w-12 h-12 bg-gradient-to-br from-purple-600 via-pink-500 to-orange-400 rounded-xl flex items-center justify-center shadow-lg shadow-pink-500/20">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M7 2h10a5 5 0 0 1 5 5v10a5 5 0 0 1-5 5H7a5 5 0 0 1-5-5V7a5 5 0 0 1 5-5zm0 2a3 3 0 0 0-3 3v10a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3V7a3 3 0 0 0-3-3H7zm5 3a5 5 0 1 1 0 10 5 5 0 0 1 0-10zm0 2a3 3 0 1 0 0 6 3 3 0 0 0 0-6zm5.5-3a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg text-navy mb-1">Instagram</h3>
                            <a href="https://instagram.com/{{ str_replace('@', '', \App\Models\Setting::get('instagram', '@ekklesia.nhkbpmahanaimbatam')) }}" target="_blank" rel="noopener noreferrer" class="text-blue-bright hover:underline">
                                {{ \App\Models\Setting::get('instagram', '@ekklesia.nhkbpmahanaimbatam') }}
                            </a>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4">
                        <div class="flex-shrink-0 w-12 h-12 bg-cyan-bright rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-navy-dark" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg text-navy mb-1">WhatsApp</h3>
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', \App\Models\Setting::get('whatsapp', '+62 823-6990-8303')) }}" target="_blank" rel="noopener noreferrer" class="text-blue-bright hover:underline">
                                {{ \App\Models\Setting::get('whatsapp', '+62 823-6990-8303') }}
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="mt-8 rounded-card bg-gradient-to-br from-navy to-blue-bright p-8 text-center text-white">
                    <h3 class="text-xl font-bold mb-2">Lokasi Gereja</h3>
                    <p class="mb-5 text-white/80">HKBP Mahanaim Batam</p>
                    <a href="https://maps.app.goo.gl/moM3hXaHee3KwABK6" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 rounded-full bg-white px-6 py-3 font-semibold text-navy hover:bg-cyan-bright transition-colors">
                        Buka Google Maps
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5h5v5m-1-4L10 14m-5-4v8a1 1 0 001 1h8"/>
                        </svg>
                    </a>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div id="join" class="scroll-reveal" style="animation-delay: 0.2s">
                <div class="bg-white p-8 rounded-card shadow-lg">
                    <h2 class="text-3xl font-bold text-navy mb-2">Formulir Pendaftaran</h2>
                    <p class="text-gray-600 mb-6">Isi formulir di bawah untuk bergabung dengan kami</p>
                    
                    @if(session('success'))
                    <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-6">
                        <p class="font-semibold">Terima kasih!</p>
                        <p class="text-sm">Pesan Anda telah terkirim. Kami akan menghubungi Anda segera.</p>
                    </div>
                    @endif
                    
                    @if($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-6">
                        <p class="font-semibold">Terjadi kesalahan:</p>
                        <ul class="text-sm list-disc list-inside">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    
                    <form method="POST" action="{{ route('contact.store') }}">
                        @csrf
                        
                        <div class="mb-6">
                            <label for="name" class="block text-navy font-semibold mb-2">Nama lengkap <span class="text-red-500">*</span></label>
                            <input type="text" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name') }}"
                                   required
                                   class="w-full px-4 py-3 border-2 border-light-border rounded-xl focus:border-blue-bright focus:outline-none transition-colors">
                        </div>
                        
                        <div class="mb-6">
                            <label for="whatsapp" class="block text-navy font-semibold mb-2">Nomor WhatsApp <span class="text-red-500">*</span></label>
                            <input type="tel" 
                                   id="whatsapp" 
                                   name="whatsapp" 
                                   value="{{ old('whatsapp') }}"
                                   required
                                   placeholder="contoh: 08123456789"
                                   class="w-full px-4 py-3 border-2 border-light-border rounded-xl focus:border-blue-bright focus:outline-none transition-colors">
                        </div>
                        
                        <div class="mb-6">
                            <label for="body" class="block text-navy font-semibold mb-2">Pesan</label>
                            <textarea id="body" 
                                      name="body" 
                                      rows="4"
                                      class="w-full px-4 py-3 border-2 border-light-border rounded-xl focus:border-blue-bright focus:outline-none transition-colors">{{ old('body') }}</textarea>
                        </div>
                        
                        <button type="submit" class="w-full bg-blue-bright text-white px-8 py-4 rounded-pill font-semibold hover:bg-cyan-bright transition-all hover:scale-105 shadow-lg">
                            Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<x-footer />
@endsection
