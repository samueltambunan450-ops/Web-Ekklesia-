<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin Panel - Naposo Ekklesia')</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo-ekklesia.svg') }}">
    <link rel="alternate icon" href="{{ asset('logo-ekklesia.svg') }}">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Custom Tailwind Config -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        navy: {
                            dark: '#0B1426',
                            DEFAULT: '#0B3D91',
                        },
                        blue: {
                            bright: '#1E6BFF',
                        },
                        cyan: {
                            bright: '#3CC8FF',
                        },
                    },
                },
            },
        }
    </script>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    @stack('styles')
</head>
<body class="font-sans antialiased bg-gray-100" x-data="{ sidebarOpen: false }">
    <!-- Top Bar -->
    <nav class="bg-gradient-to-r from-navy-dark via-navy to-navy-dark text-white fixed w-full top-0 z-50 shadow-2xl border-b border-white/10">
        <div class="px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <div class="flex items-center space-x-4">
                    <!-- Mobile Menu Button -->
                    <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-2.5 rounded-xl hover:bg-white/10 transition-all active:scale-95">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    
                    <!-- Admin Logo & Title -->
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-lg p-1.5">
                            <img src="{{ asset('logo-ekklesia.svg') }}" alt="Logo Naposo Ekklesia" class="w-full h-full object-contain">
                        </div>
                        <div class="flex flex-col">
                            <span class="text-lg font-extrabold leading-tight">AREA ADMIN</span>
                            <span class="text-xs text-cyan-bright font-semibold">Naposo Ekklesia</span>
                        </div>
                    </div>
                </div>
                
                <!-- Top Bar Actions -->
                <div class="flex items-center space-x-3">
                    <!-- Notification Badge (Optional) -->
                    @if(\App\Models\Message::unread()->count() > 0)
                    <a href="{{ route('admin.messages.index') }}" class="relative p-2.5 rounded-xl hover:bg-white/10 transition-all group">
                        <svg class="w-6 h-6 text-white group-hover:text-cyan-bright transition-colors" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 22c1.1 0 2-.9 2-2h-4c0 1.1.9 2 2 2zm6-6v-5c0-3.07-1.63-5.64-4.5-6.32V4c0-.83-.67-1.5-1.5-1.5s-1.5.67-1.5 1.5v.68C7.64 5.36 6 7.92 6 11v5l-2 2v1h16v-1l-2-2zm-2 1H8v-6c0-2.48 1.51-4.5 4-4.5s4 2.02 4 4.5v6z"/>
                        </svg>
                        <span class="absolute top-1 right-1 w-5 h-5 bg-red-500 text-white text-xs font-bold rounded-full flex items-center justify-center animate-pulse">
                            {{ \App\Models\Message::unread()->count() }}
                        </span>
                    </a>
                    @endif
                    
                    <!-- Back to Website -->
                    <a href="{{ route('home') }}" target="_blank" class="hidden sm:flex items-center px-4 py-2.5 bg-white/10 hover:bg-white/20 rounded-xl font-semibold transition-all text-sm group">
                        <svg class="w-4 h-4 mr-2 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                        <span class="hidden md:inline">Lihat Website</span>
                    </a>
                    
                    <!-- Logout -->
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center px-4 py-2.5 bg-red-500/20 hover:bg-red-500 text-red-300 hover:text-white rounded-xl font-semibold transition-all text-sm group">
                            <svg class="w-4 h-4 mr-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            <span class="hidden sm:inline">Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="flex h-screen pt-20">
        <!-- Sidebar -->
        <aside class="fixed inset-y-0 left-0 pt-20 w-72 bg-white shadow-2xl transform transition-transform duration-300 ease-in-out lg:translate-x-0 z-40 border-r border-gray-200"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
            <div class="h-full overflow-y-auto">
                <!-- User Info -->
                <div class="p-6 bg-gradient-to-br from-navy to-blue-bright text-white">
                    <div class="flex items-center space-x-4">
                        <div class="w-14 h-14 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center border-2 border-white/30">
                            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-bold text-lg">Administrator</p>
                            <p class="text-sm text-cyan-bright">Panel Kontrol</p>
                        </div>
                    </div>
                </div>
                
                <!-- Navigation -->
                <nav class="p-4 space-y-2">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3.5 rounded-xl font-semibold transition-all group {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-blue-bright to-cyan-bright text-white shadow-lg' : 'text-gray-700 hover:bg-gray-100' }}">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center mr-3 {{ request()->routeIs('admin.dashboard') ? 'bg-white/20' : 'bg-blue-bright/10 group-hover:bg-blue-bright/20' }}">
                            <svg class="w-5 h-5 {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-blue-bright' }}" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/>
                            </svg>
                        </div>
                        <span class="flex-1">Dashboard</span>
                    </a>
                    
                    <a href="{{ route('admin.gallery.index') }}" class="flex items-center px-4 py-3.5 rounded-xl font-semibold transition-all group {{ request()->routeIs('admin.gallery.*') ? 'bg-gradient-to-r from-blue-bright to-cyan-bright text-white shadow-lg' : 'text-gray-700 hover:bg-gray-100' }}">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center mr-3 {{ request()->routeIs('admin.gallery.*') ? 'bg-white/20' : 'bg-blue-bright/10 group-hover:bg-blue-bright/20' }}">
                            <svg class="w-5 h-5 {{ request()->routeIs('admin.gallery.*') ? 'text-white' : 'text-blue-bright' }}" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/>
                            </svg>
                        </div>
                        <span class="flex-1">Galeri</span>
                        <span class="bg-yellow-400 text-yellow-900 text-xs px-2.5 py-1 rounded-full font-bold">
                            Top
                        </span>
                    </a>
                    
                    <a href="{{ route('admin.activities.index') }}" class="flex items-center px-4 py-3.5 rounded-xl font-semibold transition-all group {{ request()->routeIs('admin.activities.*') ? 'bg-gradient-to-r from-blue-bright to-cyan-bright text-white shadow-lg' : 'text-gray-700 hover:bg-gray-100' }}">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center mr-3 {{ request()->routeIs('admin.activities.*') ? 'bg-white/20' : 'bg-blue-bright/10 group-hover:bg-blue-bright/20' }}">
                            <svg class="w-5 h-5 {{ request()->routeIs('admin.activities.*') ? 'text-white' : 'text-blue-bright' }}" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
                            </svg>
                        </div>
                        <span class="flex-1">Kegiatan</span>
                    </a>

                    <a href="{{ route('admin.calendar.index') }}" class="flex items-center px-4 py-3.5 rounded-xl font-semibold transition-all group {{ request()->routeIs('admin.calendar.*') ? 'bg-gradient-to-r from-blue-bright to-cyan-bright text-white shadow-lg' : 'text-gray-700 hover:bg-gray-100' }}">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center mr-3 {{ request()->routeIs('admin.calendar.*') ? 'bg-white/20' : 'bg-blue-bright/10 group-hover:bg-blue-bright/20' }}">
                            <svg class="w-5 h-5 {{ request()->routeIs('admin.calendar.*') ? 'text-white' : 'text-blue-bright' }}" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10zm0-12H5V6h14v2zm-7 5h5v5h-5v-5z"/>
                            </svg>
                        </div>
                        <span class="flex-1">Kalender Kegiatan</span>
                        <span class="bg-cyan-100 text-navy-dark text-xs px-2.5 py-0.5 rounded-full font-bold">Baru</span>
                    </a>
                    
                    <a href="{{ route('admin.board.index') }}" class="flex items-center px-4 py-3.5 rounded-xl font-semibold transition-all group {{ request()->routeIs('admin.board.*') ? 'bg-gradient-to-r from-blue-bright to-cyan-bright text-white shadow-lg' : 'text-gray-700 hover:bg-gray-100' }}">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center mr-3 {{ request()->routeIs('admin.board.*') ? 'bg-white/20' : 'bg-blue-bright/10 group-hover:bg-blue-bright/20' }}">
                            <svg class="w-5 h-5 {{ request()->routeIs('admin.board.*') ? 'text-white' : 'text-blue-bright' }}" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>
                            </svg>
                        </div>
                        <span class="flex-1">Pengurus</span>
                    </a>
                    
                    <a href="{{ route('admin.messages.index') }}" class="flex items-center px-4 py-3.5 rounded-xl font-semibold transition-all group {{ request()->routeIs('admin.messages.*') ? 'bg-gradient-to-r from-blue-bright to-cyan-bright text-white shadow-lg' : 'text-gray-700 hover:bg-gray-100' }}">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center mr-3 {{ request()->routeIs('admin.messages.*') ? 'bg-white/20' : 'bg-blue-bright/10 group-hover:bg-blue-bright/20' }}">
                            <svg class="w-5 h-5 {{ request()->routeIs('admin.messages.*') ? 'text-white' : 'text-blue-bright' }}" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                            </svg>
                        </div>
                        <span class="flex-1">Pesan</span>
                        @if(\App\Models\Message::unread()->count() > 0)
                        <span class="bg-red-500 text-white text-xs px-2.5 py-1 rounded-full font-bold animate-pulse">
                            {{ \App\Models\Message::unread()->count() }}
                        </span>
                        @endif
                    </a>
                    
                    <a href="{{ route('admin.settings.index') }}" class="flex items-center px-4 py-3.5 rounded-xl font-semibold transition-all group {{ request()->routeIs('admin.settings.*') ? 'bg-gradient-to-r from-blue-bright to-cyan-bright text-white shadow-lg' : 'text-gray-700 hover:bg-gray-100' }}">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center mr-3 {{ request()->routeIs('admin.settings.*') ? 'bg-white/20' : 'bg-blue-bright/10 group-hover:bg-blue-bright/20' }}">
                            <svg class="w-5 h-5 {{ request()->routeIs('admin.settings.*') ? 'text-white' : 'text-blue-bright' }}" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19.14 12.94c.04-.3.06-.61.06-.94 0-.32-.02-.64-.07-.94l2.03-1.58c.18-.14.23-.41.12-.61l-1.92-3.32c-.12-.22-.37-.29-.59-.22l-2.39.96c-.5-.38-1.03-.7-1.62-.94l-.36-2.54c-.04-.24-.24-.41-.48-.41h-3.84c-.24 0-.43.17-.47.41l-.36 2.54c-.59.24-1.13.57-1.62.94l-2.39-.96c-.22-.08-.47 0-.59.22L2.74 8.87c-.12.21-.08.47.12.61l2.03 1.58c-.05.3-.09.63-.09.94s.02.64.07.94l-2.03 1.58c-.18.14-.23.41-.12.61l1.92 3.32c.12.22.37.29.59.22l2.39-.96c.5.38 1.03.7 1.62.94l.36 2.54c.05.24.24.41.48.41h3.84c.24 0 .44-.17.47-.41l.36-2.54c.59-.24 1.13-.56 1.62-.94l2.39.96c.22.08.47 0 .59-.22l1.92-3.32c.12-.22.07-.47-.12-.61l-2.01-1.58zM12 15.6c-1.98 0-3.6-1.62-3.6-3.6s1.62-3.6 3.6-3.6 3.6 1.62 3.6 3.6-1.62 3.6-3.6 3.6z"/>
                            </svg>
                        </div>
                        <span class="flex-1">Pengaturan</span>
                    </a>
                </nav>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 lg:ml-72 overflow-y-auto bg-gray-50">
            <div class="p-6 sm:p-8">
                @if(session('success'))
                <div class="mb-6 bg-green-50 border-l-4 border-green-500 text-green-800 px-6 py-4 rounded-xl shadow-sm flex items-start">
                    <div class="flex-shrink-0 w-10 h-10 bg-green-500 rounded-lg flex items-center justify-center mr-4">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-bold text-lg">Berhasil!</p>
                        <p>{{ session('success') }}</p>
                    </div>
                </div>
                @endif

                @if(session('error'))
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 text-red-800 px-6 py-4 rounded-xl shadow-sm flex items-start">
                    <div class="flex-shrink-0 w-10 h-10 bg-red-500 rounded-lg flex items-center justify-center mr-4">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-bold text-lg">Terjadi Kesalahan!</p>
                        <p>{{ session('error') }}</p>
                    </div>
                </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <!-- Overlay for mobile sidebar -->
    <div x-show="sidebarOpen" 
         @click="sidebarOpen = false"
         x-transition:enter="transition-opacity ease-linear duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-black bg-opacity-50 z-30 lg:hidden"></div>

    @stack('scripts')
</body>
</html>
