<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Login Admin - Naposo Ekklesia</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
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
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="font-sans antialiased bg-gradient-to-br from-navy-dark to-navy min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full">
        <!-- Logo & Title -->
        <div class="text-center mb-8">
            <img src="{{ asset('logo-ekklesia.svg') }}"
                 alt="Logo Naposo Ekklesia"
                 class="inline-block w-28 h-28 object-contain bg-white rounded-2xl p-1 shadow-xl mb-4">
            <h1 class="text-3xl font-extrabold text-white mb-2">AREA ADMIN</h1>
            <p class="text-gray-300">Naposo Ekklesia - HKBP Mahanaim</p>
        </div>

        <!-- Login Card -->
        <div class="bg-white rounded-3xl shadow-2xl p-8">
            <a href="{{ route('home') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-navy mb-6 transition-colors">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke website
            </a>

            <h2 class="text-2xl font-bold text-navy mb-2">Masuk Admin</h2>
            <p class="text-gray-600 mb-6">Khusus pengurus Sie Media Kreatif</p>

            @if($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
                <div class="flex items-start">
                    <svg class="w-5 h-5 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
                    </svg>
                    <div class="flex-1">
                        @foreach($errors->all() as $error)
                        <p class="text-sm">{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <form method="POST" action="{{ route('admin.login.post') }}">
                @csrf
                
                <div class="mb-6">
                    <label for="email" class="block text-navy font-semibold mb-2">Email</label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           value="{{ old('email') }}"
                           required
                           autofocus
                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-bright focus:outline-none transition-colors"
                           placeholder="admin@naposo.com">
                </div>

                <div class="mb-6">
                    <label for="password" class="block text-navy font-semibold mb-2">Password</label>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           required
                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-bright focus:outline-none transition-colors"
                           placeholder="••••••••">
                </div>

                <div class="mb-6 flex items-center">
                    <input type="checkbox" 
                           id="remember" 
                           name="remember"
                           class="w-4 h-4 text-blue-bright border-gray-300 rounded focus:ring-blue-bright">
                    <label for="remember" class="ml-2 text-sm text-gray-700">Ingat saya</label>
                </div>

                <button type="submit" class="w-full bg-blue-bright text-white px-8 py-4 rounded-full font-semibold hover:bg-navy transition-all hover:scale-105 shadow-lg">
                    Masuk
                </button>
            </form>

            <!-- Info -->
            <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                <p class="text-sm text-blue-900">
                    <strong>Untuk demo:</strong><br>
                    Email: admin@naposo.com<br>
                    Password: Dari .env ADMIN_PASSWORD
                </p>
            </div>
        </div>

        <!-- Security Note -->
        <div class="mt-6 text-center">
            <p class="text-gray-400 text-sm">
                <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z"/>
                </svg>
                Koneksi aman dengan enkripsi session
            </p>
        </div>
    </div>
</body>
</html>
