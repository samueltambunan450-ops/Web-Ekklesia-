@php
    $unread = \App\Models\Message::unread()->count();
    // [route, pola aktif, label, ikon]
    $menu = [
        ['admin.dashboard', 'admin.dashboard', 'Dashboard', 'M4 4h7v9H4zM13 4h7v5h-7zM13 11h7v9h-7zM4 15h7v5H4z'],
        ['admin.gallery.index', 'admin.gallery.*', 'Galeri', 'M4 5h16v14H4zM4 16l5-5 4 4 3-3 4 4'],
        ['admin.activities.index', 'admin.activities.*', 'Kegiatan', 'M6 4h12v16H6zM9 9h6M9 13h6M9 17h3'],
        ['admin.calendar.index', 'admin.calendar.*', 'Kalender Kegiatan', 'M4 6h16v14H4zM4 10h16M8 3v5M16 3v5'],
        ['admin.board.index', 'admin.board.*', 'Pengurus', 'M9 11a3 3 0 100-6 3 3 0 000 6zM3 20c0-7 12-7 12 0M16 5a3 3 0 010 6M17 14c3 0 4 3 4 6'],
        ['admin.birthdays.index', 'admin.birthdays.*', 'Ulang Tahun', 'M8 3v4M16 3v4M4 9h16M5 5h14a1 1 0 011 1v13H4V6a1 1 0 011-1zM9 13h2m2 0h2M9 16h2'],
        ['admin.prayers.index', 'admin.prayers.*', 'Moderasi Doa', 'M12 21s-8-4.5-8-11a4 4 0 018-2 4 4 0 018 2c0 6.5-8 11-8 11z'],
        ['admin.messages.index', 'admin.messages.*', 'Pesan', 'M3 5h18v14H3zM3 6l9 7 9-7'],
        ['admin.settings.index', 'admin.settings.*', 'Pengaturan', 'M4 7h10M18 7h2M4 17h2M10 17h10M16 5v4M8 15v4'],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex, nofollow">
<title>@yield('title', 'Admin Panel - Naposo Ekklesia')</title>
<link rel="icon" type="image/png" href="{{ asset('logoekklesia.png') }}">
<script src="https://cdn.tailwindcss.com/3.4.17"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.9/dist/cdn.min.js"></script>
<script>
tailwind.config = { theme: { extend: {
    fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] },
    colors: { navy: { dark: '#0B1426', DEFAULT: '#0B3D91' }, blue: { bright: '#1E6BFF' }, cyan: { bright: '#3CC8FF' } }
} } }
</script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
.ulos{height:12px;background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='12'%3E%3Cpath fill='%238e1018' d='M0 0h24v12H0z'/%3E%3Cpath fill='%23140b0d' d='M0 0h24v2H0zM0 10h24v2H0z'/%3E%3Cpath fill='%23f4ead8' d='M12 2l6 4-6 4-6-4z'/%3E%3Cpath fill='%238e1018' d='M12 4l3 2-3 2-3-2z'/%3E%3C/svg%3E");animation:tenun 3s linear infinite}
@keyframes tenun{to{background-position:24px 0}}
.langit{background:linear-gradient(160deg,#0B1426,#0B3D91)}
.menu{animation:masuk .5s backwards}
@keyframes masuk{from{opacity:0;translate:-16px 0}}
.isi{animation:naik .6s backwards}
/* hanya opacity, supaya modal position:fixed di halaman tetap benar */
@keyframes naik{from{opacity:0}}
.aktif{background:linear-gradient(90deg,#1E6BFF,#3CC8FF);box-shadow:0 8px 24px -8px #3CC8FF}
:is(a,button):focus-visible{outline:3px solid #3CC8FF;outline-offset:2px}
.ulos{height:22px!important;background:url("data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%20width%3D%2244%22%20height%3D%2228%22%3E%3Cpath%20fill%3D%22%238e1018%22%20d%3D%22M0%200h44v28H0z%22/%3E%3Cpath%20fill%3D%22%23140b0d%22%20d%3D%22M0%200h44v5H0zM0%2023h44v5H0z%22/%3E%3Cpath%20stroke%3D%22%23f4ead8%22%20d%3D%22M0%206h44M0%2022h44%22/%3E%3Cpath%20fill%3D%22%23f4ead8%22%20d%3D%22M22%207l10%207-10%207-10-7z%22/%3E%3Cpath%20fill%3D%22%238e1018%22%20d%3D%22M22%2010l6%204-6%204-6-4z%22/%3E%3Cpath%20fill%3D%22%23140b0d%22%20d%3D%22M22%2012l3%202-3%202-3-2z%22/%3E%3Cpath%20fill%3D%22%23d9a441%22%20d%3D%22M0%2010l5%204-5%204zM44%2010l-5%204%205%204z%22/%3E%3C/svg%3E") repeat-x!important;background-size:auto 22px!important;animation:tenun2 3s linear infinite!important;border-block:2px solid #e5b867}
@keyframes tenun2{to{background-position:34.571px 0}}
.langit{background:radial-gradient(circle at 20% 0,#1E6BFF,transparent 45%),linear-gradient(160deg,#0B1426,#0B3D91)}
main{background:radial-gradient(circle at 90% 10%,#3CC8FF33,transparent 35%),radial-gradient(circle at 10% 90%,#1E6BFF22,transparent 40%),#eef4ff}
main .bg-white{border-radius:20px;box-shadow:0 14px 34px -18px #0B3D9166;transition:translate .25s,box-shadow .25s}
main .bg-white:hover{box-shadow:0 24px 40px -18px #1E6BFF88}
.sambut{position:relative;overflow:hidden;min-height:190px;margin-bottom:24px;padding:28px 28px 44px;border-radius:24px;color:#fff;box-shadow:0 24px 45px -22px #0B3D91}
.sambut h2{font-size:2.4rem;font-weight:800;line-height:1.1;text-shadow:0 0 24px #3CC8FF}
.sambut .ulos{position:absolute;left:0;right:0;bottom:0}
.sambut img{position:absolute;right:28px;bottom:26px;height:170px;filter:drop-shadow(0 0 16px #8fd4ff);animation:apung 5s ease-in-out infinite}
@keyframes apung{50%{translate:0 -9px}}
.sambut::after{content:"";position:absolute;inset:0;pointer-events:none;background:linear-gradient(110deg,transparent 42%,#fff4 50%,transparent 58%) 130% 0/300% 100% no-repeat;animation:sapu 6s ease-in-out infinite}
@keyframes sapu{60%,100%{background-position:-40% 0}}
.bintang{position:absolute;color:#cfeeff;animation:kedip 3s ease-in-out infinite}
@keyframes kedip{0%,100%{opacity:.1;scale:.5}50%{opacity:1;scale:1.1}}
@media(max-width:640px){.sambut img{display:none}}
@media(prefers-reduced-motion:reduce){*,*::before,*::after,.ulos{animation:none!important;transition:none!important}}
</style>
@stack('styles')
</head>
<body class="font-sans antialiased bg-slate-100" x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">

<header class="langit fixed top-0 inset-x-0 z-50 text-white shadow-xl">
    <div class="h-[68px] px-4 sm:px-6 flex items-center justify-between gap-3">
        <div class="flex items-center gap-3 min-w-0">
            <button type="button" @click="sidebarOpen = !sidebarOpen" aria-label="Buka menu" class="lg:hidden p-2 rounded-lg hover:bg-white/10">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <img src="{{ asset('logoekklesia.png') }}" onerror="this.onerror=null;this.src='{{ asset('images/about/logoekklesia.png') }}'" alt="Logo Naposo Ekklesia" class="w-12 h-12 object-contain">
            <div class="leading-tight truncate">
                <p class="font-extrabold">Area Admin</p>
                <p class="text-xs text-cyan-bright font-semibold">Naposo Ekklesia</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            @if($unread > 0)
            <a href="{{ route('admin.messages.index') }}" class="relative p-2.5 rounded-xl hover:bg-white/10" aria-label="{{ $unread }} pesan belum dibaca">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 16v-5a6 6 0 0112 0v5l2 2H4zM10 21h4"/></svg>
                <span class="absolute top-0 right-0 min-w-5 h-5 px-1 bg-red-500 rounded-full text-xs font-bold flex items-center justify-center">{{ $unread }}</span>
            </a>
            @endif
            <a href="{{ route('home') }}" target="_blank" class="hidden sm:block px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-sm font-semibold transition">Lihat Website</a>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-red-500/20 hover:bg-red-500 text-red-200 hover:text-white text-sm font-semibold transition">Keluar</button>
            </form>
        </div>
    </div>
    <div class="ulos" aria-hidden="true"></div>
</header>

<aside class="langit fixed top-24 bottom-0 left-0 w-72 z-40 flex flex-col text-white transition-transform duration-300 lg:translate-x-0 -translate-x-full"
       :class="sidebarOpen && '!translate-x-0'">
    <div class="px-6 py-5 border-b border-white/10">
        <p class="text-2xl font-extrabold">Horas!</p>
        <p class="text-sm text-blue-200">Administrator, panel kontrol</p>
    </div>
    <nav class="flex-1 overflow-y-auto p-3 space-y-1">
        @foreach($menu as [$route, $pola, $label, $ikon])
        <a href="{{ route($route) }}" style="animation-delay:{{ $loop->index * 60 }}ms"
           class="menu flex items-center gap-3 px-4 py-3 rounded-xl font-semibold transition-all {{ request()->routeIs($pola) ? 'aktif' : 'text-blue-100 hover:bg-white/10 hover:pl-6' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="{{ $ikon }}"/></svg>
            <span class="flex-1">{{ $label }}</span>
            @if($route === 'admin.messages.index' && $unread > 0)
            <span class="px-2 py-0.5 rounded-full bg-red-500 text-xs font-bold">{{ $unread }}</span>
            @endif
        </a>
        @endforeach
    </nav>
    <div class="ulos" aria-hidden="true"></div>
</aside>

<main class="pt-24 lg:ml-72 min-h-screen">
    <div class="isi p-4 sm:p-8">
        @foreach(['success' => ['Berhasil', 'bg-green-50 border-green-500 text-green-800'], 'error' => ['Terjadi kesalahan', 'bg-red-50 border-red-500 text-red-800']] as $key => [$judul, $warna])
            @if(session($key))
            <div x-data="{ tampil: true }" x-show="tampil" x-transition role="alert" class="mb-6 flex items-start justify-between gap-4 px-5 py-4 rounded-xl border-l-4 shadow-sm {{ $warna }}">
                <div>
                    <p class="font-bold">{{ $judul }}</p>
                    <p>{{ session($key) }}</p>
                </div>
                <button type="button" @click="tampil = false" aria-label="Tutup" class="text-2xl leading-none">&times;</button>
            </div>
            @endif
        @endforeach

        @if(request()->routeIs('admin.dashboard'))
        <section class="sambut langit">
            <p class="text-blue-200 font-semibold">Selamat datang di panel admin</p>
            <h2>Horas!</h2>
            <p class="max-w-md mt-2">Naposo Ekklesia, HKBP Mahanaim. Selamat melayani.</p>
            <img src="{{ asset('images/about/gambargereja.webp') }}" alt="Gedung gereja HKBP Mahanaim">
            @foreach([[45,18],[55,60],[64,25],[35,70],[92,15]] as [$x, $y])
            <span class="bintang" aria-hidden="true" style="left:{{ $x }}%;top:{{ $y }}%;animation-delay:-{{ $loop->index * .6 }}s">✦</span>
            @endforeach
            <div class="ulos" aria-hidden="true"></div>
        </section>
        @endif

        @yield('content')
    </div>
</main>

<div x-show="sidebarOpen" x-transition.opacity style="display:none" @click="sidebarOpen = false" class="fixed inset-0 bg-black/50 z-30 lg:hidden"></div>

@stack('scripts')
</body>
</html>