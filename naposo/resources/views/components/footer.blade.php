<footer class="bg-navy-dark text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Logo & Info -->
            <div>
                <div class="flex items-center space-x-3 mb-4">
                    <div class="w-10 h-10 bg-cyan-bright rounded-full flex items-center justify-center">
                        <span class="text-navy-dark font-bold text-lg">N</span>
                    </div>
                    <span class="font-bold text-lg">Naposo Ekklesia</span>
                </div>
                <a href="https://maps.app.goo.gl/moM3hXaHee3KwABK6" target="_blank" rel="noopener noreferrer" class="mb-2 block text-sm text-gray-300 hover:text-cyan-bright">
                    {{ App\Models\Setting::get('alamat', 'HKBP Mahanaim Batam') }} · Buka Maps
                </a>
            </div>
            
            <!-- Jadwal -->
            <div>
                <h4 class="font-semibold mb-4">Jadwal Ibadah</h4>
                <p class="text-gray-300 text-sm">{{ App\Models\Setting::get('jadwal_ibadah', '[HARI, JAM]') }}</p>
            </div>
            
            <!-- Kontak -->
            <div>
                <h4 class="font-semibold mb-4">Hubungi Kami</h4>
                <div class="space-y-2 text-sm">
                    <a href="https://instagram.com/{{ str_replace('@', '', App\Models\Setting::get('instagram', '@ekklesia.nhkbpmahanaimbatam')) }}" target="_blank" rel="noopener noreferrer" class="block text-gray-300 hover:text-cyan-bright">
                        <svg class="w-4 h-4 inline mr-2" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.477 2 2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.879V14.89h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.989C18.343 21.129 22 16.99 22 12c0-5.523-4.477-10-10-10z"/>
                        </svg>
                        Instagram: {{ App\Models\Setting::get('instagram', '@ekklesia.nhkbpmahanaimbatam') }}
                    </a>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', App\Models\Setting::get('whatsapp', '+62 823-6990-8303')) }}" target="_blank" rel="noopener noreferrer" class="block text-gray-300 hover:text-cyan-bright">
                        <svg class="w-4 h-4 inline mr-2" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                        </svg>
                        WhatsApp: {{ App\Models\Setting::get('whatsapp', '+62 823-6990-8303') }}
                    </a>
                </div>
            </div>
        </div>
        
        <div class="border-t border-gray-700 mt-8 pt-8 text-center text-sm text-gray-400">
            <p>&copy; {{ date('Y') }} Naposo Ekklesia HKBP Mahanaim Batam. Semua hak dilindungi.</p>
        </div>
    </div>
</footer>
