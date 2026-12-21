@extends('layouts.app')

@section('title', 'Beranda - Naposo Ekklesia')

@section('content')
<x-navbar />

<!-- Spacer for fixed navbar (updated to h-20) -->
<div class="h-20"></div>

<!-- Hero Section + Interactive 3D Welcome Robot -->
<section class="ekklesia-hero relative min-h-screen flex items-center overflow-hidden bg-navy-dark">
    <div class="absolute inset-0 bg-gradient-to-br from-navy-dark via-navy to-[#102f66] z-0"></div>
    <div class="ekklesia-hero-orb ekklesia-hero-orb-one"></div>
    <div class="ekklesia-hero-orb ekklesia-hero-orb-two"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 w-full">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-10 items-center">
            <div class="max-w-2xl">
                <p class="label-small text-cyan-bright mb-6 animate-fade-in">BERTUMBUH BERSAMA - NAPOSO EKKLESIA</p>

                <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-6 leading-tight">
                    Bertumbuh dalam Iman,<br>
                    <span class="text-cyan-bright">Bersama Anak Muda</span>
                </h1>

                <p class="text-gray-300 text-base md:text-lg leading-relaxed max-w-xl mb-7">
                    Selamat datang di Naposo Ekklesia HKBP Mahanaim. Tempat kita bertumbuh dalam iman,
                    membangun persaudaraan, dan melayani bersama.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8">
                    <!-- Hitung mundur ibadah berikutnya (day: 0=Minggu ... 6=Sabtu, WIB) -->
                    <div class="glass-card p-5 rounded-card" id="ibadahCountdown" data-day="0" data-hour="19" data-minute="0">
                        <p class="text-cyan-bright text-sm font-semibold mb-2">Ibadah berikutnya</p>
                        <p class="text-white font-medium">{{ \App\Models\Setting::get('jadwal_ibadah', 'Minggu, 19:00 WIB') }}</p>
                        <div id="cdBoxes" class="cd-row">
                            <div class="cd-box"><b data-cd="d">0</b><small>hari</small></div>
                            <div class="cd-box"><b data-cd="h">00</b><small>jam</small></div>
                            <div class="cd-box"><b data-cd="m">00</b><small>menit</small></div>
                            <div class="cd-box"><b data-cd="s">00</b><small>detik</small></div>
                        </div>
                        <p id="cdLive" class="hidden text-emerald-300 font-bold mt-3 text-sm">🔴 Ibadah sedang berlangsung</p>
                    </div>
                    <div class="glass-card p-5 rounded-card">
                        <p class="text-cyan-bright text-sm font-semibold mb-2">Lokasi</p>
                        <p class="text-white font-medium">HKBP Mahanaim</p>
                    </div>
                </div>

                <a href="{{ route('join.click') }}" class="inline-block bg-blue-bright text-white px-8 py-4 rounded-pill font-semibold hover:bg-cyan-bright transition-all hover:scale-105 shadow-lg">
                    Gabung
                </a>

                @php
                    $jumlahKegiatan = \App\Models\Activity::count();
                    $jumlahPengurus = \App\Models\BoardMember::count();
                    $jumlahAnggota  = max(0, (int) \App\Models\Setting::get('jumlah_anggota', 100));
                @endphp
                <div class="grid grid-cols-3 gap-4 sm:gap-6 mt-10 max-w-lg">
                    <div>
                        <svg class="w-6 h-6 text-cyan-bright mb-1" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M8 3v4M16 3v4M3 10h18"/></svg>
                        <p class="text-3xl md:text-4xl font-bold text-cyan-bright" data-count="{{ $jumlahKegiatan }}" data-suffix="+">{{ $jumlahKegiatan }}+</p>
                        <p class="text-gray-300 text-sm mt-1">Kegiatan</p>
                    </div>
                    <div>
                        <svg class="w-6 h-6 text-cyan-bright mb-1" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M12 3l2.6 5.3 5.9.9-4.3 4.1 1 5.8L12 16.3 6.8 19.1l1-5.8L3.5 9.2l5.9-.9L12 3z"/></svg>
                        <p class="text-3xl md:text-4xl font-bold text-cyan-bright" data-count="{{ $jumlahPengurus }}" data-suffix="">{{ $jumlahPengurus }}</p>
                        <p class="text-gray-300 text-sm mt-1">Pengurus</p>
                    </div>
                    <div>
                        <svg class="w-6 h-6 text-cyan-bright mb-1" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.2"/><path d="M3 20c0-3.3 2.7-5.5 6-5.5s6 2.2 6 5.5"/><circle cx="17" cy="9" r="2.4"/><path d="M16 14.6c3 .1 5 2 5 5.4"/></svg>
                        <p class="text-3xl md:text-4xl font-bold text-cyan-bright" data-count="{{ $jumlahAnggota }}" data-suffix="+">{{ number_format($jumlahAnggota, 0, ',', '.') }}+</p>
                        <p class="text-gray-300 text-sm mt-1">Anggota</p>
                    </div>
                </div>
            </div>

            <!-- Robot 3D menyambut pengunjung -->
            <div class="ekklesia-robot-panel">
                <div class="ekklesia-robot-glow"></div>
                <div class="ekklesia-robot-message" id="robotMessage" role="status" aria-live="polite">
                    <span class="ekklesia-robot-wave-emoji">👋</span>
                    <span>Halooo! Selamat datang di Ekklesia!</span>
                </div>
                <div id="ekklesia-robot" aria-label="Robot 3D Ekklesia. Geser untuk memutar robot, klik untuk menyapa, klik cepat tiga kali untuk kejutan."></div>
                <div class="ekklesia-robot-footer">
                    <button type="button" id="robotWaveButton" class="ekklesia-robot-greet">
                        <span class="ekklesia-robot-greet-emoji">👋</span> Sapa robot
                    </button>
                    <div class="ekklesia-robot-moves" role="group" aria-label="Gerakan robot">
                        <button type="button" data-robot-move="dance" class="ekklesia-robot-chip"><span>🕺</span> Goyang</button>
                        <button type="button" data-robot-move="pray" class="ekklesia-robot-chip"><span>🙏</span> Doa</button>
                        <button type="button" data-robot-move="flip" class="ekklesia-robot-chip"><span>🤸</span> Salto</button>
                        <button type="button" data-robot-move="heart" class="ekklesia-robot-chip"><span>💖</span> Cinta</button>
                    </div>
                    <div class="ekklesia-robot-caption"><span></span> EKKLESIA FRIEND BOT</div>
                    <p class="ekklesia-robot-hint">Klik robot untuk gerakan lain &middot; geser untuk memutar &middot; klik cepat 3x untuk kejutan</p>
                </div>
            </div>
        </div>
    </div>

    <div class="absolute bottom-7 left-1/2 transform -translate-x-1/2 z-10 hidden sm:block">
        <div class="glass-card px-6 py-3 rounded-pill">
            <p class="text-white text-sm font-medium">HKBP Mahanaim, Batam</p>
        </div>
    </div>
</section>

<!-- Ayat Harian -->
@php
    // 'isi' = intisari dengan kata sendiri. Boleh diganti dengan teks ayat dari terjemahan yang kamu pakai.
    $ayatList = [
        ['ref' => 'Mazmur 23:1',      'isi' => 'Tuhan menggembalakan kita, sehingga kita tidak akan kekurangan.'],
        ['ref' => 'Yosua 1:9',        'isi' => 'Jangan takut dan gentar, karena Tuhan menyertai ke mana pun kita melangkah.'],
        ['ref' => 'Filipi 4:13',      'isi' => 'Di dalam Kristus kita diberi kekuatan untuk menghadapi segala keadaan.'],
        ['ref' => 'Yeremia 29:11',    'isi' => 'Tuhan punya rancangan damai sejahtera dan masa depan penuh harapan bagi kita.'],
        ['ref' => 'Amsal 3:5-6',      'isi' => 'Percayakan hidupmu sepenuh hati kepada Tuhan, dan Ia akan meluruskan jalanmu.'],
        ['ref' => '1 Timotius 4:12',  'isi' => 'Anak muda, jadilah teladan dalam perkataan, tingkah laku, kasih, iman, dan kesucian.'],
        ['ref' => 'Matius 11:28',     'isi' => 'Yesus mengundang yang letih dan berbeban berat untuk datang dan menerima kelegaan.'],
        ['ref' => 'Roma 8:28',        'isi' => 'Dalam segala hal Tuhan turut bekerja untuk kebaikan mereka yang mengasihi-Nya.'],
        ['ref' => 'Yesaya 41:10',     'isi' => 'Jangan takut, sebab Tuhan menyertai, meneguhkan, dan menolong kita.'],
        ['ref' => 'Mazmur 119:105',   'isi' => 'Firman Tuhan menjadi pelita bagi langkah dan terang bagi jalan kita.'],
        ['ref' => 'Pengkhotbah 12:1', 'isi' => 'Ingatlah akan Penciptamu sejak masa muda.'],
        ['ref' => 'Ibrani 11:1',      'isi' => 'Iman adalah dasar dari segala yang kita harapkan dan bukti dari yang belum kita lihat.'],
    ];
    $hariIni = \Illuminate\Support\Carbon::now('Asia/Jakarta');
    $ayat = $ayatList[$hariIni->dayOfYear % count($ayatList)];
@endphp
<section id="ayat-harian" class="py-12 bg-white">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-card p-8 text-center text-white shadow-xl" style="background: linear-gradient(135deg, #0B2A5B, #1E6BFF);">
            <div class="absolute -top-10 -right-10 w-40 h-40 rounded-full bg-cyan-bright opacity-20 blur-2xl"></div>
            <p class="label-small text-cyan-bright mb-2">AYAT HARI INI &middot; {{ $hariIni->locale('id')->translatedFormat('l, j F Y') }}</p>
            <h3 class="text-2xl md:text-3xl font-extrabold mb-3">{{ $ayat['ref'] }}</h3>
            <p class="text-gray-100 text-lg leading-relaxed max-w-xl mx-auto">{{ $ayat['isi'] }}</p>
            <button type="button" id="ayatRobotBtn" data-ref="{{ $ayat['ref'] }}" data-isi="{{ $ayat['isi'] }}"
                    class="mt-6 inline-flex items-center gap-2 bg-white text-navy px-6 py-3 rounded-pill font-bold text-sm hover:scale-105 transition-transform">
                🤖 Minta robot membacakan
            </button>
        </div>
    </div>
</section>

<!-- Kegiatan Pilihan (rasio adaptif, siap videotron) -->
@php
    $kgItems = \App\Models\Activity::where('is_featured', true)->take(6)->get();

    // Rasio lebar/tinggi poster (di-cache 30 hari). JavaScript akan mengoreksi bila perlu.
    $kgRatio = function ($path) {
        if (!$path) { return 1.0; }
        $calc = function () use ($path) {
            try {
                $s = @getimagesize(\Illuminate\Support\Facades\Storage::disk('public')->path($path));
                return ($s && $s[1] > 0) ? round($s[0] / $s[1], 3) : 1.0;
            } catch (\Throwable $e) { return 1.0; }
        };
        try { return \Illuminate\Support\Facades\Cache::remember('kg_ratio_'.md5($path), 60 * 60 * 24 * 30, $calc); }
        catch (\Throwable $e) { return $calc(); }
    };
@endphp

<section id="kegiatan-unggulan" class="py-20 scroll-reveal" style="background: linear-gradient(180deg, #ffffff 0%, #eef4ff 100%);">
<style>
    .kg-wrap { --kg-blue: #1E6BFF; --kg-cyan: #22D3EE; --kg-navy: #0B2A5B; --kg-dark: #06163a; --kg-dur: 9000ms; position: relative; }
    .kg-wrap, .kg-wrap * { box-sizing: border-box; }

    /* ---------- Panggung: semua ukuran bertumpu pada --u (1% lebar panggung) ---------- */
    .kg-stage { --u: min(1vw, 12px); --tm: 7.2; --mm: 3.7; --dm: 3.3; --bm: 2.8; --pad: 5; --gap: 2.6; --ctl: 8;
                position: relative; overflow: hidden; border-radius: 2rem; color: #fff; container-type: inline-size;
                height: clamp(38rem, 150vw, 56rem);
                background: radial-gradient(120% 120% at 0% 0%, #123e8f 0%, var(--kg-navy) 45%, var(--kg-dark) 100%);
                box-shadow: 0 40px 80px -30px rgba(11, 42, 91, .65); }
    @supports (width: 1cqw) { .kg-stage { --u: 1cqw; } }
    .kg-stage::before { content: ""; position: absolute; width: 38rem; height: 38rem; right: -10rem; top: -12rem; border-radius: 9999px;
                        background: var(--kg-cyan); opacity: .14; filter: blur(80px); pointer-events: none; }

    /* Layar lebar: poster dan info berdampingan */
    .kg-wrap[data-layout="side"] .kg-stage { --tm: 3.5; --mm: 1.5; --dm: 1.25; --bm: .95; --pad: 3.6; --gap: 1.5; --ctl: 3;
                                              height: auto; aspect-ratio: 16 / 9; min-height: 34rem; max-height: 82vh; }

    /* ---------- Slide: proporsi kolom/baris mengikuti bentuk poster ---------- */
    .kg-slide { --cols: minmax(0, 5fr) minmax(0, 7fr); --rows: minmax(0, 48fr) minmax(0, 52fr);
                position: absolute; inset: 0; display: grid; grid-template-columns: minmax(0, 1fr); grid-template-rows: var(--rows);
                opacity: 0; visibility: hidden; pointer-events: none; transform: scale(1.02);
                transition: opacity .8s ease, transform 1.1s cubic-bezier(.22, .8, .25, 1), visibility 0s linear .8s; }
    .kg-slide.is-active { opacity: 1; visibility: visible; pointer-events: auto; transform: none; transition-delay: 0s; }
    .kg-slide[data-o="portrait"]  { --cols: minmax(0, 4fr) minmax(0, 8fr); --rows: minmax(0, 57fr) minmax(0, 43fr); }
    .kg-slide[data-o="square"]    { --cols: minmax(0, 5fr) minmax(0, 7fr); --rows: minmax(0, 48fr) minmax(0, 52fr); }
    .kg-slide[data-o="landscape"] { --cols: minmax(0, 7fr) minmax(0, 5fr); --rows: minmax(0, 38fr) minmax(0, 62fr); }
    .kg-wrap[data-layout="side"] .kg-slide { grid-template-columns: var(--cols); grid-template-rows: minmax(0, 1fr); }

    /* ---------- Poster: tampil utuh sesuai bentuk aslinya ---------- */
    .kg-poster { position: relative; overflow: hidden; background: #0a1f4d; }
    .kg-poster .kg-bg { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover;
                        filter: blur(30px) brightness(.5) saturate(1.2); transform: scale(1.3); }
    .kg-poster .kg-img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: contain;
                         padding: calc(var(--u) * 1.6); filter: drop-shadow(0 22px 36px rgba(0, 0, 0, .55));
                         transition: transform 8s ease-out; }
    .kg-slide.is-active .kg-img { transform: scale(1.03); }
    .kg-noposter { position: absolute; inset: 0; display: grid; place-items: center; padding: 2rem; text-align: center; font-weight: 800;
                   font-size: max(1.3rem, calc(var(--u) * 3)); color: rgba(255, 255, 255, .88);
                   background: linear-gradient(135deg, #123e8f, #1E6BFF 60%, #22D3EE); }

    /* ---------- Panel info: rapi, rata kiri, terpusat vertikal ---------- */
    .kg-info { position: relative; z-index: 2; display: flex; flex-direction: column; justify-content: center; align-items: flex-start; min-width: 0; min-height: 0;
               padding: calc(var(--u) * var(--pad)); padding-bottom: calc(var(--u) * var(--pad) + var(--u) * 1.5); gap: calc(var(--u) * var(--gap)); }
    .kg-badge { padding: .45em 1.1em; border-radius: 9999px; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; line-height: 1;
                font-size: max(.72rem, calc(var(--u) * var(--bm))); color: var(--kg-dark); background: linear-gradient(90deg, var(--kg-cyan), #7ee7f7); }
    .kg-title { margin: 0; width: 100%; font-weight: 800; line-height: 1.08; text-wrap: balance; overflow-wrap: anywhere;
                font-size: max(1.5rem, calc(var(--u) * var(--tm)));
                display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    .kg-rule { width: calc(var(--u) * 7); height: max(3px, calc(var(--u) * .35)); border-radius: 9999px; background: linear-gradient(90deg, var(--kg-cyan), transparent); }

    .kg-meta { list-style: none; margin: 0; padding: 0; width: 100%; display: grid; gap: calc(var(--u) * 1.2); font-weight: 600; font-size: max(.95rem, calc(var(--u) * var(--mm))); }
    .kg-meta li { display: flex; align-items: center; gap: .8em; min-width: 0; line-height: 1.25; }
    .kg-meta li > span { min-width: 0; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .kg-ico { flex: none; width: 2.2em; height: 2.2em; border-radius: .7em; display: grid; place-items: center; background: rgba(255, 255, 255, .12); color: var(--kg-cyan); }
    .kg-ico svg { width: 1.2em; height: 1.2em; }
    .kg-date { flex: none; width: 2.2em; height: 2.2em; border-radius: .7em; display: flex; flex-direction: column; align-items: center; justify-content: center; line-height: 1;
               background: linear-gradient(160deg, var(--kg-blue), var(--kg-cyan)); color: #fff; box-shadow: 0 8px 18px -8px rgba(34, 211, 238, .7); }
    .kg-date b { font-size: .95em; font-weight: 800; }
    .kg-date small { margin-top: .12em; font-size: .42em; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }

    .kg-desc { margin: 0; width: 100%; color: rgba(255, 255, 255, .8); line-height: 1.5; font-size: max(.9rem, calc(var(--u) * var(--dm)));
               display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    .kg-cta { display: inline-flex; align-items: center; gap: .6em; padding: .85em 1.7em; border-radius: 9999px; text-decoration: none; font-weight: 800;
              font-size: max(.85rem, calc(var(--u) * var(--dm))); color: var(--kg-dark); background: #fff; transition: transform .3s, box-shadow .3s; }
    .kg-cta:hover { transform: translateY(-3px); box-shadow: 0 16px 30px -12px rgba(255, 255, 255, .55); }
    .kg-cta svg { width: 1.1em; height: 1.1em; }

    /* Teks masuk berurutan */
    .kg-slide .kg-info > * { opacity: 0; transform: translateY(16px); }
    .kg-slide.is-active .kg-info > * { animation: kgUp .7s cubic-bezier(.22, .8, .25, 1) forwards; }
    .kg-slide.is-active .kg-info > *:nth-child(1) { animation-delay: .15s; }
    .kg-slide.is-active .kg-info > *:nth-child(2) { animation-delay: .25s; }
    .kg-slide.is-active .kg-info > *:nth-child(3) { animation-delay: .33s; }
    .kg-slide.is-active .kg-info > *:nth-child(4) { animation-delay: .43s; }
    .kg-slide.is-active .kg-info > *:nth-child(5) { animation-delay: .53s; }
    .kg-slide.is-active .kg-info > *:nth-child(6) { animation-delay: .63s; }
    @keyframes kgUp { to { opacity: 1; transform: none; } }

    /* ---------- Kontrol ---------- */
    .kg-count { position: absolute; z-index: 3; top: calc(var(--u) * 1.8); left: calc(var(--u) * 1.8); padding: .4em .9em; border-radius: 9999px; font-weight: 800;
                font-size: max(.78rem, calc(var(--u) * 1.1)); font-variant-numeric: tabular-nums; background: rgba(6, 22, 58, .62);
                -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); border: 1px solid rgba(255, 255, 255, .18); }
    .kg-ctrl, .kg-nav { position: absolute; z-index: 3; display: flex; gap: .45rem; transition: opacity .4s; }
    .kg-ctrl { top: calc(var(--u) * 1.8); right: calc(var(--u) * 1.8); }
    .kg-nav  { bottom: calc(var(--u) * 1.8); right: calc(var(--u) * 1.8); }
    .kg-btn { width: max(2.4rem, calc(var(--u) * var(--ctl))); height: max(2.4rem, calc(var(--u) * var(--ctl))); display: grid; place-items: center; cursor: pointer; color: #fff;
              border: 1px solid rgba(255, 255, 255, .22); border-radius: 9999px; background: rgba(6, 22, 58, .62);
              -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); transition: background .25s, transform .25s; }
    .kg-btn:hover { background: rgba(30, 107, 255, .85); transform: translateY(-2px); }
    .kg-btn svg { width: 48%; height: 48%; }
    .kg-btn:focus-visible, .kg-thumb:focus-visible, .kg-cta:focus-visible { outline: 3px solid var(--kg-cyan); outline-offset: 3px; }

    /* ---------- Daftar kegiatan ---------- */
    .kg-thumbs { display: grid; grid-template-columns: repeat(var(--kg-n, 4), minmax(0, 1fr)); gap: .75rem; margin-top: 1rem; }
    .kg-thumb { position: relative; display: flex; align-items: center; gap: .7rem; padding: .55rem; border: 2px solid transparent; border-radius: 1.1rem; cursor: pointer; text-align: left;
                background: #fff; color: var(--kg-navy); box-shadow: 0 8px 20px -12px rgba(11, 42, 91, .45); overflow: hidden; transition: transform .3s, border-color .3s; }
    .kg-thumb:hover { transform: translateY(-3px); }
    .kg-thumb.is-active { border-color: var(--kg-blue); }
    .kg-thumb img, .kg-thumb .kg-tph { flex: none; width: 3.4rem; height: 3.4rem; border-radius: .7rem; object-fit: cover; background: linear-gradient(135deg, #123e8f, #1E6BFF); }
    .kg-thumb span { min-width: 0; font-weight: 700; font-size: .82rem; line-height: 1.25; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .kg-prog { position: absolute; left: 0; right: 0; bottom: 0; height: 4px; background: rgba(30, 107, 255, .12); }
    .kg-prog i { display: block; height: 100%; width: 0; background: linear-gradient(90deg, var(--kg-blue), var(--kg-cyan)); }
    .kg-thumb.is-active .kg-prog i { animation: kgProg var(--kg-dur) linear forwards; }
    .kg-wrap.is-paused .kg-thumb.is-active .kg-prog i { animation-play-state: paused; }
    @keyframes kgProg { to { width: 100%; } }
    @media (max-width: 767px) { .kg-thumb span { display: none; } .kg-thumb { justify-content: center; padding: .4rem; } }

    /* ---------- Layar penuh / videotron ---------- */
    .kg-wrap.is-full { position: fixed; inset: 0; z-index: 9999; display: flex; flex-direction: column; padding: 1vw; background: #040c24; }
    .kg-wrap.is-full .kg-stage { flex: 1; min-height: 0; height: auto; max-height: none; aspect-ratio: auto; border-radius: 1.4rem; }
    .kg-wrap.is-full[data-layout="side"] .kg-stage { --tm: 3.9; --mm: 1.7; --dm: 1.4; --bm: 1; --ctl: 2.6; }
    .kg-wrap.is-full[data-layout="stack"] .kg-stage { --tm: 7.6; --mm: 3.9; --dm: 3.4; --bm: 2.9; }
    .kg-wrap.is-full .kg-cta { display: none; }
    .kg-wrap.is-full .kg-thumbs { margin-top: .8vw; gap: .6vw; }
    .kg-wrap.is-full .kg-thumb { background: rgba(255, 255, 255, .08); color: #fff; box-shadow: none; }
    .kg-wrap.is-full .kg-thumb span { font-size: max(.8rem, 1vw); }
    .kg-wrap.is-full .kg-thumb img, .kg-wrap.is-full .kg-thumb .kg-tph { width: max(3rem, 3.6vw); height: max(3rem, 3.6vw); }
    .kg-wrap.is-full.is-idle { cursor: none; }
    .kg-wrap.is-full.is-idle .kg-ctrl, .kg-wrap.is-full.is-idle .kg-nav { opacity: 0; pointer-events: none; }
    .kg-wrap .i-exit { display: none; }
    .kg-wrap.is-full .i-exit { display: block; }
    .kg-wrap.is-full .i-enter { display: none; }

    .kg-wrap.is-single .kg-nav, .kg-wrap.is-single .kg-count, .kg-wrap.is-single .kg-thumbs, .kg-wrap.is-single [data-kg="toggle"] { display: none; }

    @media (prefers-reduced-motion: reduce) {
        .kg-slide, .kg-slide .kg-info > *, .kg-img { transition: none !important; animation: none !important; }
        .kg-slide .kg-info > * { opacity: 1; transform: none; }
        .kg-prog i { animation: none !important; }
    }
</style>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <p class="label-small text-blue-bright mb-3">KEGIATAN PILIHAN</p>
            <h2 class="text-3xl md:text-5xl font-extrabold text-navy mb-4">
                Kegiatan <span class="text-blue-bright">Unggulan</span>
            </h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Berbagai kegiatan pelayanan, persekutuan, dan pengembangan talenta anak muda</p>
        </div>

        @if($kgItems->count() > 0)
        <div class="kg-wrap {{ $kgItems->count() === 1 ? 'is-single' : '' }}" id="kgWrap" data-layout="stack" style="--kg-n: {{ $kgItems->count() }}" aria-roledescription="carousel" aria-label="Kegiatan unggulan">
            <div class="kg-stage" id="kgStage">
                <div class="kg-count" id="kgCount" aria-hidden="true">01 / {{ str_pad($kgItems->count(), 2, '0', STR_PAD_LEFT) }}</div>

                <div class="kg-ctrl">
                    <button type="button" class="kg-btn" data-kg="toggle" aria-label="Jeda atau lanjutkan putar otomatis" title="Jeda / lanjutkan">
                        <svg class="i-pause" fill="currentColor" viewBox="0 0 24 24"><path d="M7 5h4v14H7zM13 5h4v14h-4z"/></svg>
                        <svg class="i-play" style="display:none" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    </button>
                    <button type="button" class="kg-btn" data-kg="full" aria-label="Layar penuh (mode videotron)" title="Layar penuh">
                        <svg class="i-enter" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/></svg>
                        <svg class="i-exit" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 4v5H4M15 4v5h5M9 20v-5H4M15 20v-5h5"/></svg>
                    </button>
                </div>

                @foreach($kgItems as $activity)
                @php
                    $kgDate = null;
                    try { $kgDate = $activity->date ? \Illuminate\Support\Carbon::parse($activity->date)->locale('id') : null; } catch (\Throwable $e) { $kgDate = null; }
                    $kgDesc = trim((string) $activity->description);
                    if ($kgDesc === '' || $kgDesc === '-') { $kgDesc = 'Kegiatan pelayanan dan persekutuan Naposo Ekklesia HKBP Mahanaim.'; }
                    $kgPoster = $activity->poster_path ? Storage::url($activity->poster_path) : null;
                    $kgUrl = !empty($activity->slug) ? url('/kegiatan/'.$activity->slug) : route('activities');
                    $kgR = $kgRatio($activity->poster_path);
                    $kgO = $kgR < 0.85 ? 'portrait' : ($kgR > 1.2 ? 'landscape' : 'square');
                @endphp
                <article class="kg-slide {{ $loop->first ? 'is-active' : '' }}" data-kg-slide="{{ $loop->index }}" data-o="{{ $kgO }}"
                         role="group" aria-roledescription="slide" aria-label="{{ $loop->iteration }} dari {{ $kgItems->count() }}"
                         @if(!$loop->first) aria-hidden="true" @endif>
                    <div class="kg-poster">
                        @if($kgPoster)
                            <img class="kg-bg" src="{{ $kgPoster }}" alt="" aria-hidden="true" @if(!$loop->first) loading="lazy" @endif decoding="async">
                            <img class="kg-img" src="{{ $kgPoster }}" alt="Poster {{ $activity->title }}" @if(!$loop->first) loading="lazy" @else fetchpriority="high" @endif decoding="async">
                        @else
                            <div class="kg-noposter">{{ $activity->title }}</div>
                        @endif
                    </div>

                    <div class="kg-info">
                        <span class="kg-badge">{{ !empty($activity->category) ? ucfirst($activity->category) : 'Kegiatan' }}</span>

                        <h3 class="kg-title">{{ $activity->title }}</h3>

                        <div class="kg-rule"></div>

                        <ul class="kg-meta">
                            @if($kgDate)
                            <li>
                                <div class="kg-date"><b>{{ $kgDate->format('d') }}</b><small>{{ $kgDate->translatedFormat('M') }}</small></div>
                                <span>{{ $kgDate->translatedFormat('l, j F Y') }}</span>
                            </li>
                            @endif
                            @if(!empty($activity->time))
                            <li>
                                <i class="kg-ico"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></i>
                                <span>{{ $activity->time }}</span>
                            </li>
                            @endif
                            @if(!empty($activity->location))
                            <li>
                                <i class="kg-ico"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg></i>
                                <span>{{ $activity->location }}</span>
                            </li>
                            @endif
                        </ul>

                        <p class="kg-desc">{{ $kgDesc }}</p>

                        <a href="{{ $kgUrl }}" class="kg-cta">
                            Lihat Detail
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                </article>
                @endforeach

                <div class="kg-nav">
                    <button type="button" class="kg-btn" data-kg="prev" aria-label="Kegiatan sebelumnya">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.6" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <button type="button" class="kg-btn" data-kg="next" aria-label="Kegiatan berikutnya">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.6" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>

            <div class="kg-thumbs" role="tablist" aria-label="Pilih kegiatan">
                @foreach($kgItems as $activity)
                <button type="button" class="kg-thumb {{ $loop->first ? 'is-active' : '' }}" data-kg-thumb="{{ $loop->index }}" role="tab"
                        aria-selected="{{ $loop->first ? 'true' : 'false' }}" aria-label="Tampilkan {{ $activity->title }}">
                    @if($activity->poster_path)
                        <img src="{{ Storage::url($activity->poster_path) }}" alt="" loading="lazy" decoding="async">
                    @else
                        <i class="kg-tph"></i>
                    @endif
                    <span>{{ $activity->title }}</span>
                    <div class="kg-prog"><i></i></div>
                </button>
                @endforeach
            </div>
        </div>
        @else
        <p class="text-center text-gray-500">Belum ada kegiatan unggulan.</p>
        @endif

        <div class="text-center mt-10">
            <a href="{{ route('activities') }}" class="inline-block border-2 border-navy text-navy px-8 py-3 rounded-pill font-semibold hover:bg-navy hover:text-white transition-all">
                Lihat semua
            </a>
        </div>
    </div>

<script>
(function () {
    var wrap = document.getElementById('kgWrap');
    if (!wrap) return;

    var slides = [].slice.call(wrap.querySelectorAll('.kg-slide'));
    var thumbs = [].slice.call(wrap.querySelectorAll('.kg-thumb'));
    var count = document.getElementById('kgCount');
    var stage = document.getElementById('kgStage');
    var n = slides.length;
    if (n < 1) return;

    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var DUR = 9000;                  // lama tiap kegiatan tampil (ms): ubah di sini
    var i = 0, timer = null, userPaused = reduce, hovering = false, idleTimer = null, wake = null;

    wrap.style.setProperty('--kg-dur', DUR + 'ms');

    function pad(x) { return (x < 10 ? '0' : '') + x; }
    function running() { return !userPaused && !hovering && !document.hidden && n > 1; }

    /* Susunan mengikuti rasio layar: lebar = berdampingan, tegak = poster di atas */
    function layout() {
        var full = wrap.classList.contains('is-full');
        var w = window.innerWidth, h = window.innerHeight;
        var side = full ? (w / h >= 1.25) : (w >= 1024);
        wrap.setAttribute('data-layout', side ? 'side' : 'stack');
    }

    /* Susunan mengikuti bentuk poster (mengoreksi tebakan server dengan ukuran asli gambar) */
    function orient(slide) {
        var img = slide.querySelector('.kg-img');
        if (!img) return;
        function set() {
            if (!img.naturalWidth || !img.naturalHeight) return;
            var r = img.naturalWidth / img.naturalHeight;
            slide.setAttribute('data-o', r < 0.85 ? 'portrait' : (r > 1.2 ? 'landscape' : 'square'));
        }
        if (img.complete) set(); else img.addEventListener('load', set);
    }
    slides.forEach(orient);

    function schedule() {
        clearTimeout(timer);
        wrap.classList.toggle('is-paused', !running());
        if (running()) timer = setTimeout(function () { show(i + 1); }, DUR);
    }

    function show(k) {
        i = (k + n) % n;
        slides.forEach(function (s, idx) {
            var on = idx === i;
            s.classList.toggle('is-active', on);
            s.setAttribute('aria-hidden', on ? 'false' : 'true');
        });
        thumbs.forEach(function (t, idx) {
            var on = idx === i;
            t.classList.remove('is-active');
            t.setAttribute('aria-selected', on ? 'true' : 'false');
            if (on) { void t.offsetWidth; t.classList.add('is-active'); }   // mulai ulang bilah progres
        });
        if (count) count.textContent = pad(i + 1) + ' / ' + pad(n);
        schedule();
    }

    function setToggleIcon() {
        var b = wrap.querySelector('[data-kg="toggle"]');
        if (!b) return;
        b.querySelector('.i-pause').style.display = userPaused ? 'none' : 'block';
        b.querySelector('.i-play').style.display  = userPaused ? 'block' : 'none';
    }

    wrap.querySelector('[data-kg="prev"]').addEventListener('click', function () { show(i - 1); });
    wrap.querySelector('[data-kg="next"]').addEventListener('click', function () { show(i + 1); });
    wrap.querySelector('[data-kg="toggle"]').addEventListener('click', function () { userPaused = !userPaused; setToggleIcon(); show(i); });
    thumbs.forEach(function (t) { t.addEventListener('click', function () { show(parseInt(t.getAttribute('data-kg-thumb'), 10)); }); });

    stage.addEventListener('mouseenter', function () { if (!wrap.classList.contains('is-full')) { hovering = true; schedule(); } });
    stage.addEventListener('mouseleave', function () { hovering = false; schedule(); });
    document.addEventListener('visibilitychange', schedule);

    var sx = null;
    stage.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; }, { passive: true });
    stage.addEventListener('touchend', function (e) {
        if (sx === null) return;
        var dx = e.changedTouches[0].clientX - sx;
        if (Math.abs(dx) > 50) show(dx < 0 ? i + 1 : i - 1);
        sx = null;
    });

    document.addEventListener('keydown', function (e) {
        var full = wrap.classList.contains('is-full');
        if (!full && !wrap.contains(document.activeElement)) return;
        if (e.key === 'ArrowLeft') { show(i - 1); }
        else if (e.key === 'ArrowRight') { show(i + 1); }
        else if (e.key === ' ' && full) { e.preventDefault(); userPaused = !userPaused; setToggleIcon(); show(i); }
        else if (e.key === 'Escape' && full && !document.fullscreenElement) { setFull(false); }
    });

    function idleReset() {
        wrap.classList.remove('is-idle');
        clearTimeout(idleTimer);
        if (wrap.classList.contains('is-full')) idleTimer = setTimeout(function () { wrap.classList.add('is-idle'); }, 3000);
    }
    function keepAwake(on) {
        try {
            if (on && 'wakeLock' in navigator) { navigator.wakeLock.request('screen').then(function (l) { wake = l; }).catch(function () {}); }
            else if (!on && wake) { wake.release(); wake = null; }
        } catch (err) {}
    }
    function setFull(on) {
        wrap.classList.toggle('is-full', on);
        document.documentElement.style.overflow = on ? 'hidden' : '';
        if (on) {
            userPaused = false; setToggleIcon();
            var req = wrap.requestFullscreen || wrap.webkitRequestFullscreen;
            if (req) { try { var p = req.call(wrap); if (p && p.catch) p.catch(function () {}); } catch (err) {} }
            keepAwake(true);
        } else {
            var ex = document.exitFullscreen || document.webkitExitFullscreen;
            if (document.fullscreenElement && ex) { try { ex.call(document); } catch (err) {} }
            keepAwake(false);
        }
        layout(); idleReset(); show(i);
    }
    wrap.querySelector('[data-kg="full"]').addEventListener('click', function () { setFull(!wrap.classList.contains('is-full')); });
    document.addEventListener('fullscreenchange', function () {
        if (!document.fullscreenElement && wrap.classList.contains('is-full')) setFull(false);
        else layout();
    });
    window.addEventListener('resize', layout);
    wrap.addEventListener('mousemove', idleReset);
    wrap.addEventListener('pointerdown', idleReset);

    layout();
    setToggleIcon();
    show(0);
})();
</script>
</section>

<!-- Kalender Kegiatan Naposo -->
<section id="kalender" class="py-20 bg-light-bg scroll-reveal" x-data="publicCalendar()" x-init="initCalendar()">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="text-center mb-12">
            <p class="label-small text-blue-bright mb-3">JADWAL & AGENDA PELAYANAN</p>
            <h2 class="text-3xl md:text-5xl font-extrabold text-navy mb-4">
                Kalender <span class="text-blue-bright">Kegiatan Naposo</span>
            </h2>
            <p class="text-gray-600 max-w-2xl mx-auto">
                Lihat jadwal persekutuan, latihan, ibadah pemuda, dan kegiatan pelayanan yang akan datang. Tanggal yang ditandai memiliki agenda kegiatan!
            </p>
        </div>

        <!-- Filter Kategori Chips -->
        <div class="flex flex-wrap justify-center items-center gap-2 mb-8">
            <button @click="setCategoryFilter('all')" 
                    :class="activeFilter === 'all' ? 'bg-navy text-white shadow-md' : 'bg-white text-gray-700 hover:bg-gray-100'"
                    class="px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition-all">
                Semua Agenda
            </button>
            <button @click="setCategoryFilter('ibadah')" 
                    :class="activeFilter === 'ibadah' ? 'bg-blue-600 text-white shadow-md' : 'bg-white text-blue-600 hover:bg-blue-50'"
                    class="px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition-all flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                Ibadah
            </button>
            <button @click="setCategoryFilter('latihan')" 
                    :class="activeFilter === 'latihan' ? 'bg-emerald-600 text-white shadow-md' : 'bg-white text-emerald-600 hover:bg-emerald-50'"
                    class="px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition-all flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                Latihan
            </button>
            <button @click="setCategoryFilter('fellowship')" 
                    :class="activeFilter === 'fellowship' ? 'bg-amber-500 text-white shadow-md' : 'bg-white text-amber-600 hover:bg-amber-50'"
                    class="px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition-all flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                Fellowship
            </button>
            <button @click="setCategoryFilter('pelayanan')" 
                    :class="activeFilter === 'pelayanan' ? 'bg-purple-600 text-white shadow-md' : 'bg-white text-purple-600 hover:bg-purple-50'"
                    class="px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition-all flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-purple-500"></span>
                Pelayanan
            </button>
        </div>

        <!-- Main Layout: Calendar + Side Agenda -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Left: Calendar Box (8 cols) -->
            <div class="lg:col-span-8 bg-white rounded-card shadow-xl border border-gray-100 overflow-hidden">
                <!-- Calendar Header Bar -->
                <div class="p-6 bg-gradient-to-r from-navy via-navy-dark to-navy text-white flex flex-col sm:flex-row justify-between items-center gap-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center">
                            <svg class="w-5 h-5 text-cyan-bright" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10zm0-12H5V6h14v2zm-7 5h5v5h-5v-5z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-2xl font-extrabold tracking-tight" x-text="monthYearTitle"></h3>
                            <p class="text-xs text-cyan-bright" x-text="filteredEventsCount + ' kegiatan ditampilkan'"></p>
                        </div>
                    </div>

                    <div class="flex items-center space-x-2">
                        <button @click="goToToday()" 
                                class="px-3.5 py-1.5 bg-white/15 hover:bg-white/25 text-white rounded-full text-xs font-bold uppercase tracking-wider transition-all">
                            Hari Ini
                        </button>
                        <button @click="prevMonth()" 
                                class="p-2 bg-white/10 hover:bg-white/20 rounded-xl transition-all active:scale-95 text-white" 
                                title="Bulan Sebelumnya">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </button>
                        <button @click="nextMonth()" 
                                class="p-2 bg-white/10 hover:bg-white/20 rounded-xl transition-all active:scale-95 text-white" 
                                title="Bulan Berikutnya">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Days of Week Header -->
                <div class="grid grid-cols-7 bg-gray-50 border-b border-gray-200 text-center font-bold text-xs uppercase tracking-wider text-gray-500 py-3">
                    <div class="text-red-500">Min</div>
                    <div>Sen</div>
                    <div>Sel</div>
                    <div>Rab</div>
                    <div>Kam</div>
                    <div>Jum</div>
                    <div class="text-blue-bright">Sab</div>
                </div>

                <!-- Days Grid -->
                <div class="grid grid-cols-7 auto-rows-fr divide-x divide-y divide-gray-100 bg-white">
                    <!-- Blank days of previous month -->
                    <template x-for="blank in blankDays" :key="'pub-blank-' + blank">
                        <div class="min-h-[90px] sm:min-h-[115px] p-1.5 sm:p-2 bg-gray-50/50 text-gray-300 select-none"></div>
                    </template>

                    <!-- Days of Month -->
                    <template x-for="day in daysInMonth" :key="'pub-day-' + day">
                        <div @click="selectDate(day)" 
                             class="group relative min-h-[90px] sm:min-h-[115px] p-1.5 sm:p-2 transition-all cursor-pointer flex flex-col justify-between"
                             :class="{
                                 'bg-blue-50/80 ring-2 ring-blue-bright ring-inset z-10': selectedDay === day,
                                 'bg-blue-50/20 hover:bg-blue-50/40': hasEvents(day) && selectedDay !== day,
                                 'hover:bg-gray-50': !hasEvents(day) && selectedDay !== day
                             }">
                            
                            <!-- Date Number -->
                            <div class="flex items-center justify-between mb-1">
                                <span class="inline-flex items-center justify-center w-7 h-7 text-xs sm:text-sm font-bold rounded-full transition-all"
                                      :class="{
                                          'bg-blue-bright text-white shadow-md': isToday(day),
                                          'text-red-500 font-extrabold': isSunday(day) && !isToday(day),
                                          'text-gray-700': !isToday(day) && !isSunday(day)
                                      }"
                                      x-text="day"></span>

                                <!-- Event indicator dot on mobile -->
                                <template x-if="hasEvents(day)">
                                    <span class="sm:hidden w-2.5 h-2.5 rounded-full ring-2 ring-white" 
                                          :style="'background-color: ' + getFirstEvent(day).color"></span>
                                </template>
                            </div>

                            <!-- Events Chips (Desktop & Tablet) -->
                            <div class="hidden sm:block space-y-1 overflow-y-auto max-h-[75px] pr-0.5 custom-scrollbar">
                                <template x-for="event in getEventsForDate(day)" :key="event.id">
                                    <div @click.stop="openEventModal(event)" 
                                         :style="'border-left-color: ' + event.color"
                                         class="p-1 rounded text-left text-[11px] leading-tight font-semibold border-l-3 transition-all hover:scale-105 shadow-xs truncate cursor-pointer"
                                         :class="getCategoryBgClass(event.category)">
                                        <span class="uppercase tracking-wider text-[9px] font-extrabold block opacity-75" x-text="event.category_label"></span>
                                        <span class="truncate block" x-text="event.title"></span>
                                    </div>
                                </template>
                            </div>

                            <!-- Mobile Events Badges Count -->
                            <div class="sm:hidden mt-auto">
                                <template x-if="hasEvents(day)">
                                    <span class="inline-block px-1.5 py-0.5 rounded text-[10px] font-bold text-white truncate max-w-full"
                                          :style="'background-color: ' + getFirstEvent(day).color"
                                          x-text="getFirstEvent(day).category_label"></span>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Right: Agenda & Selected Date Panel (4 cols) -->
            <div class="lg:col-span-4 space-y-6">
                <!-- Selected Date Card -->
                <div class="bg-white rounded-card shadow-xl border border-gray-100 p-6">
                    <div class="flex items-center justify-between pb-4 border-b border-gray-100 mb-4">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-blue-bright">Detail Agenda</span>
                            <h4 class="text-xl font-bold text-navy" x-text="selectedDateFormatted"></h4>
                        </div>
                        <span class="w-10 h-10 rounded-xl bg-blue-bright/10 text-blue-bright flex items-center justify-center font-bold"
                              x-text="selectedEvents.length"></span>
                    </div>

                    <!-- List of events on selected date -->
                    <template x-if="selectedEvents.length > 0">
                        <div class="space-y-4">
                            <template x-for="event in selectedEvents" :key="event.id">
                                <div class="p-4 rounded-2xl border-2 transition-all hover:shadow-md"
                                     :style="'border-color: ' + event.color + '40; background-color: ' + event.color + '08'">
                                    
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold"
                                              :class="getCategoryBadgeClass(event.category)"
                                              x-text="event.category_label"></span>
                                        <span class="text-xs font-semibold text-gray-500 flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5 text-blue-bright" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            <span x-text="event.time"></span>
                                        </span>
                                    </div>

                                    <h5 class="font-extrabold text-navy text-base mb-1" x-text="event.title"></h5>
                                    
                                    <p class="text-xs text-gray-600 flex items-center gap-1.5 mb-2.5">
                                        <svg class="w-3.5 h-3.5 text-blue-bright flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        <span x-text="event.location"></span>
                                    </p>

                                    <template x-if="event.description">
                                        <p class="text-xs text-gray-600 mb-3 line-clamp-3 leading-relaxed" x-text="event.description"></p>
                                    </template>

                                    <button @click="openEventModal(event)" 
                                            class="w-full mt-1 bg-white hover:bg-gray-50 text-navy border border-gray-200 py-2 rounded-xl text-xs font-bold transition-all text-center">
                                        Lihat Rincian Lengkap
                                    </button>
                                </div>
                            </template>
                        </div>
                    </template>

                    <!-- Empty state if selected date has no events -->
                    <template x-if="selectedEvents.length === 0">
                        <div class="text-center py-8 text-gray-400">
                            <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3 text-gray-400">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <p class="font-semibold text-gray-600 text-sm">Tidak ada kegiatan di tanggal ini</p>
                            <p class="text-xs text-gray-400 mt-1">Pilih tanggal bertanda di kalender untuk melihat kegiatan.</p>
                        </div>
                    </template>
                </div>

                <!-- Quick Upcoming Highlights Card -->
                <div class="bg-gradient-to-br from-navy to-navy-dark text-white rounded-card shadow-xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="font-extrabold text-white text-base">Agenda Terdekat</h4>
                        <span class="text-xs text-cyan-bright font-bold">Naposo</span>
                    </div>

                    <div class="space-y-3">
                        <template x-for="item in upcomingEvents.slice(0, 3)" :key="'up-' + item.id">
                            <div @click="openEventModal(item)" 
                                 class="p-3 bg-white/10 hover:bg-white/15 rounded-xl transition-all cursor-pointer flex items-center justify-between gap-3 group">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 rounded-lg flex flex-col items-center justify-center text-navy font-bold text-xs"
                                         :style="'background-color: ' + item.color">
                                        <span class="text-white font-extrabold text-sm" x-text="item.day"></span>
                                    </div>
                                    <div>
                                        <h6 class="font-bold text-white text-xs group-hover:text-cyan-bright transition-colors line-clamp-1" x-text="item.title"></h6>
                                        <p class="text-[11px] text-gray-300" x-text="item.category_label + ' &bull; ' + item.time"></p>
                                    </div>
                                </div>
                                <svg class="w-4 h-4 text-gray-400 group-hover:text-white transition-colors flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </div>
                        </template>
                    </div>

                    <div class="mt-5 text-center">
                        <a href="{{ route('activities') }}" class="text-cyan-bright hover:underline text-xs font-bold inline-flex items-center">
                            Lihat Semua Kegiatan
                            <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Event Detail Modal (Public) -->
    <div x-show="showModal" 
         x-cloak 
         class="fixed inset-0 z-50 overflow-y-auto bg-navy-dark/75 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.away="showModal = false" 
             class="bg-white rounded-3xl shadow-2xl max-w-lg w-full p-6 sm:p-8 relative border border-gray-100 animate-scale-up"
             x-show="activeModalEvent">
            
            <button @click="showModal = false" 
                    class="absolute top-5 right-5 w-9 h-9 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-full flex items-center justify-center transition-colors">
                &times;
            </button>

            <template x-if="activeModalEvent">
                <div>
                    <!-- Badge & Category -->
                    <div class="flex items-center gap-2 mb-3">
                        <span class="px-3 py-1 rounded-full text-xs font-bold" 
                              :class="getCategoryBadgeClass(activeModalEvent.category)"
                              x-text="activeModalEvent.category_label"></span>
                        <span class="text-xs font-semibold text-gray-400" x-text="formatDateIndo(activeModalEvent.date)"></span>
                    </div>

                    <h3 class="text-2xl font-extrabold text-navy mb-4 leading-snug" x-text="activeModalEvent.title"></h3>

                    <template x-if="activeModalEvent.poster_url && !posterPreviewError">
                        <div class="mb-5 overflow-hidden rounded-2xl border border-gray-200 bg-gray-50">
                            <img :src="activeModalEvent.poster_url"
                                 x-on:error="posterPreviewError = true"
                                 :alt="'Poster agenda ' + activeModalEvent.title"
                                 class="max-h-64 w-full object-contain">
                        </div>
                    </template>
                    <template x-if="activeModalEvent.poster_url && posterPreviewError">
                        <p class="mb-5 rounded-xl bg-amber-50 px-4 py-3 text-sm text-amber-800">
                            Poster agenda tidak dapat dimuat. Silakan hubungi admin untuk memeriksa berkas poster.
                        </p>
                    </template>
                    <template x-if="!activeModalEvent.poster_url">
                        <p class="mb-5 rounded-xl bg-amber-50 px-4 py-3 text-sm text-amber-800">
                            Poster belum tersedia. Pesan agenda tetap dapat dibagikan.
                        </p>
                    </template>

                    <!-- Information Pills -->
                    <div class="bg-gray-50 rounded-2xl p-4 mb-5 space-y-2.5 text-sm">
                        <div class="flex items-center text-gray-700">
                            <svg class="w-5 h-5 mr-3 text-blue-bright flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span class="font-semibold" x-text="formatDateIndoFull(activeModalEvent.date)"></span>
                        </div>
                        <div class="flex items-center text-gray-700">
                            <svg class="w-5 h-5 mr-3 text-blue-bright flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span x-text="activeModalEvent.time || '19:00 WIB'"></span>
                        </div>
                        <div class="flex items-center text-gray-700">
                            <svg class="w-5 h-5 mr-3 text-blue-bright flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span x-text="activeModalEvent.location"></span>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-6">
                        <h5 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-1.5">Keterangan Kegiatan</h5>
                        <p class="text-gray-600 text-sm leading-relaxed" x-text="activeModalEvent.description || 'Kegiatan persekutuan dan pelayanan Naposo Ekklesia HKBP Mahanaim.'"></p>
                    </div>

                    <!-- Actions -->
                    <p x-show="posterShareError" x-text="posterShareError" role="status"
                       class="mb-3 rounded-xl bg-amber-50 px-4 py-3 text-sm text-amber-800"></p>
                    <div class="flex flex-col gap-3 border-t border-gray-100 pt-4 sm:flex-row">
                        <button type="button" @click="shareAgenda(activeModalEvent)"
                                :disabled="isPreparingPosterShare"
                                class="flex-1 rounded-full bg-emerald-600 py-3 text-center font-bold text-white shadow-md transition-all hover:bg-emerald-700 disabled:cursor-wait disabled:opacity-60">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.173.086.275.072.376-.044.101-.116.433-.506.549-.68.116-.173.231-.145.39-.086s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.099.824z"/>
                            </svg>
                            <span x-text="isPreparingPosterShare ? 'Menyiapkan poster...' : 'Bagikan ke WhatsApp'"></span>
                        </button>
                        <a x-show="activeModalEvent.poster_url && !posterPreviewError"
                           :href="activeModalEvent.poster_url"
                           :download="'poster-' + (activeModalEvent.slug || activeModalEvent.id)"
                           class="rounded-full border-2 border-gray-200 px-5 py-3 text-center font-bold text-gray-700 transition-all hover:bg-gray-100">
                            Unduh poster
                        </a>
                        <button type="button" @click="showModal = false"
                                class="rounded-full border-2 border-gray-200 px-5 py-3 font-bold text-gray-700 transition-all hover:bg-gray-100">
                            Tutup
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>
</section>

<!-- Program Pelayanan -->
@php
    $programPelayanan = [
        [
            'tag' => 'RUTIN', 'judul' => 'Ibadah Minggu',
            'desc' => 'Bersekutu, memuji Tuhan, dan mendengar firman bersama setiap pekan.',
            'meta' => 'Setiap Minggu, 19:00 WIB', 'meta_icon' => 'clock',
            'from' => '#1E6BFF', 'to' => '#22D3EE',
            'icon' => '<path d="M12 2v4M10 4h4"/><path d="M12 6l5 4v10H7V10l5-4z"/><path d="M10 20v-4a2 2 0 014 0v4"/><path d="M3 20h18"/>',
        ],
        [
            'tag' => 'TAHUNAN', 'judul' => 'Camp Rohani',
            'desc' => 'Retreat anak muda untuk bertumbuh dalam iman dan mempererat persaudaraan.',
            'meta' => 'Setiap akhir tahun', 'meta_icon' => 'calendar',
            'from' => '#7C5CFF', 'to' => '#1E6BFF',
            'icon' => '<path d="M3 20L12 4l9 16H3z"/><path d="M9.5 20L12 15l2.5 5"/>',
        ],
        [
            'tag' => 'KHUSUS', 'judul' => 'Pelayanan Sosial',
            'desc' => 'Mengasihi sesama lewat aksi nyata yang menyentuh kehidupan masyarakat.',
            'meta' => 'Bakti sosial ke masyarakat', 'meta_icon' => 'heart',
            'from' => '#22D3EE', 'to' => '#36E0A1',
            'icon' => '<path d="M12 20s-7-4.4-7-10a4 4 0 017-2.6A4 4 0 0119 10c0 5.6-7 10-7 10z"/>',
        ],
    ];
    $metaIcons = [
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'calendar' => '<rect x="3" y="5" width="18" height="16" rx="3"/><path d="M8 3v4M16 3v4M3 10h18"/>',
        'heart' => '<path d="M12 20s-7-4.4-7-10a4 4 0 017-2.6A4 4 0 0119 10c0 5.6-7 10-7 10z"/>',
    ];
@endphp
<section id="program-pelayanan" class="prg-section py-24 bg-navy-dark relative overflow-hidden scroll-reveal">
<style>
    .prg-section { isolation: isolate; }
    .prg-bg { position: absolute; inset: 0; z-index: 0; pointer-events: none; overflow: hidden; }
    .prg-bg::before { content: ""; position: absolute; inset: 0; opacity: .5;
                      background-image: linear-gradient(rgba(255,255,255,.045) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.045) 1px, transparent 1px);
                      background-size: 52px 52px; -webkit-mask-image: radial-gradient(70% 60% at 50% 40%, #000 20%, transparent 75%); mask-image: radial-gradient(70% 60% at 50% 40%, #000 20%, transparent 75%); }
    .prg-orb { position: absolute; border-radius: 9999px; filter: blur(90px); animation: prgFloat 14s ease-in-out infinite; }
    .prg-orb-a { width: 22rem; height: 22rem; left: -4rem; top: 3rem; background: #22D3EE; opacity: .16; }
    .prg-orb-b { width: 28rem; height: 28rem; right: -6rem; bottom: -4rem; background: #1E6BFF; opacity: .22; animation-delay: -6s; }
    @keyframes prgFloat { 0%,100% { transform: translate3d(0,0,0); } 50% { transform: translate3d(24px,-30px,0); } }

    .prg-eyebrow { display: inline-flex; align-items: center; gap: .6rem; padding: .45rem 1rem; border-radius: 9999px; border: 1px solid rgba(34,211,238,.35); background: rgba(34,211,238,.08); color: #22D3EE; font-size: .72rem; font-weight: 800; letter-spacing: .18em; }
    .prg-eyebrow i { width: .45rem; height: .45rem; border-radius: 9999px; background: #22D3EE; box-shadow: 0 0 12px #22D3EE; animation: prgPulse 2s ease-in-out infinite; }
    @keyframes prgPulse { 0%,100% { opacity: 1; transform: scale(1); } 50% { opacity: .4; transform: scale(.7); } }
    .prg-title-accent { background: linear-gradient(90deg, #22D3EE, #7fb4ff 55%, #22D3EE); background-size: 200% auto; -webkit-background-clip: text; background-clip: text; color: transparent; animation: prgShimmer 6s linear infinite; }
    @keyframes prgShimmer { to { background-position: 200% center; } }

    .prg-grid { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1.5rem; }
    @media (min-width: 768px) { .prg-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
    .prg-item { height: 100%; }

    .prg-card { --mx: 50%; --my: 0%; position: relative; display: flex; flex-direction: column; height: 100%; padding: 2rem; overflow: hidden; border-radius: 1.75rem;
                border: 1px solid rgba(255,255,255,.12); background: linear-gradient(160deg, rgba(255,255,255,.1), rgba(255,255,255,.03));
                -webkit-backdrop-filter: blur(14px); backdrop-filter: blur(14px);
                transform: perspective(900px) rotateX(var(--rx, 0deg)) rotateY(var(--ry, 0deg)) translateY(var(--ty, 0px));
                transition: transform .3s cubic-bezier(.22,.8,.25,1), box-shadow .35s ease, border-color .35s ease; will-change: transform; }
    .prg-card::before { content: ""; position: absolute; inset: 0; pointer-events: none; opacity: 0; transition: opacity .35s ease;
                        background: radial-gradient(380px circle at var(--mx) var(--my), rgba(34,211,238,.2), transparent 60%); }
    .prg-card::after { content: ""; position: absolute; left: 2rem; right: 2rem; top: 0; height: 3px; border-radius: 0 0 6px 6px; transform: scaleX(.25); transform-origin: left; opacity: .85;
                       background: linear-gradient(90deg, var(--from), var(--to)); transition: transform .5s cubic-bezier(.22,.8,.25,1); }
    .prg-card:hover { border-color: rgba(34,211,238,.5); box-shadow: 0 34px 60px -28px rgba(34,211,238,.45), 0 0 0 1px rgba(34,211,238,.12) inset; }
    .prg-card:hover::before { opacity: 1; }
    .prg-card:hover::after { transform: scaleX(1); }

    .prg-num { position: absolute; right: 1.4rem; top: .6rem; font-size: 5.2rem; line-height: 1; font-weight: 900; letter-spacing: -.04em; color: transparent; -webkit-text-stroke: 1px rgba(255,255,255,.13); user-select: none; transition: -webkit-text-stroke-color .35s ease, transform .5s ease; }
    .prg-card:hover .prg-num { -webkit-text-stroke-color: rgba(34,211,238,.45); transform: translateY(-4px); }

    .prg-top { position: relative; z-index: 1; display: flex; align-items: center; gap: .9rem; margin-bottom: 1.5rem; }
    .prg-icon { display: grid; place-items: center; width: 3.7rem; height: 3.7rem; border-radius: 1.15rem; flex: none; background: linear-gradient(135deg, var(--from), var(--to)); box-shadow: 0 14px 30px -10px var(--from), 0 0 0 1px rgba(255,255,255,.2) inset; }
    .prg-icon svg { width: 1.75rem; height: 1.75rem; fill: none; stroke: #fff; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
    .prg-card:hover .prg-icon { animation: prgIconPop .7s cubic-bezier(.34,1.56,.64,1); }
    @keyframes prgIconPop { 0% { transform: scale(1) rotate(0); } 40% { transform: scale(1.18) rotate(-8deg); } 100% { transform: scale(1) rotate(0); } }
    .prg-tag { padding: .32rem .8rem; border-radius: 9999px; border: 1px solid rgba(255,255,255,.2); background: rgba(255,255,255,.08); color: #fff; font-size: .68rem; font-weight: 800; letter-spacing: .14em; }

    .prg-card h3 { position: relative; z-index: 1; margin: 0 0 .6rem; color: #fff; font-size: 1.45rem; font-weight: 800; line-height: 1.2; }
    .prg-desc { position: relative; z-index: 1; margin: 0 0 1.4rem; color: #c3d2ea; font-size: .92rem; line-height: 1.65; }
    .prg-meta { position: relative; z-index: 1; display: inline-flex; align-items: center; align-self: flex-start; gap: .55rem; margin-top: auto; padding: .55rem .95rem; border-radius: 9999px; background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.1); color: #e6f1ff; font-size: .82rem; font-weight: 600; }
    .prg-meta svg { width: 1.05rem; height: 1.05rem; flex: none; fill: none; stroke: #22D3EE; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    .prg-more { position: relative; z-index: 1; display: inline-flex; align-items: center; gap: .45rem; margin-top: 1.2rem; color: #22D3EE; font-size: .85rem; font-weight: 700; text-decoration: none; }
    .prg-more svg { width: 1rem; height: 1rem; fill: none; stroke: currentColor; stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round; transition: transform .3s ease; }
    .prg-more:hover svg, .prg-card:hover .prg-more svg { transform: translateX(5px); }

    .prg-cta { position: relative; display: inline-flex; align-items: center; gap: .7rem; padding: .95rem 2.2rem; border-radius: 9999px; overflow: hidden; color: #fff; font-weight: 700; text-decoration: none;
               border: 1px solid rgba(255,255,255,.6); background: rgba(255,255,255,.04); transition: transform .3s cubic-bezier(.34,1.56,.64,1), color .3s ease, border-color .3s ease, box-shadow .3s ease; }
    .prg-cta::before { content: ""; position: absolute; inset: 0; z-index: -1; background: linear-gradient(135deg, #1E6BFF, #22D3EE); transform: translateY(101%); transition: transform .4s cubic-bezier(.22,.8,.25,1); }
    .prg-cta:hover { transform: translateY(-3px); border-color: transparent; box-shadow: 0 20px 40px -16px rgba(34,211,238,.7); }
    .prg-cta:hover::before { transform: translateY(0); }
    .prg-cta svg { width: 1.1rem; height: 1.1rem; fill: none; stroke: currentColor; stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round; transition: transform .3s ease; }
    .prg-cta:hover svg { transform: translateX(5px); }

    @media (prefers-reduced-motion: reduce) {
        .prg-orb, .prg-eyebrow i, .prg-title-accent { animation: none; }
        .prg-card, .prg-card::after, .prg-cta, .prg-cta::before { transition: none; }
        .prg-card:hover .prg-icon { animation: none; }
    }
</style>
    <div class="prg-bg" aria-hidden="true">
        <div class="prg-orb prg-orb-a"></div>
        <div class="prg-orb prg-orb-b"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <span class="prg-eyebrow"><i></i> PROGRAM PELAYANAN</span>
            <h2 class="text-3xl md:text-5xl font-extrabold text-white mt-5 mb-4">
                Program untuk <span class="prg-title-accent">Setiap Anggota</span>
            </h2>
            <p class="text-gray-300 max-w-2xl mx-auto">Program rutin mingguan dan program khusus pengembangan spiritual anak muda</p>
        </div>

        <div class="prg-grid">
            @foreach ($programPelayanan as $i => $program)
                <div class="prg-item scroll-reveal" style="animation-delay: {{ ($i + 1) * 0.1 }}s">
                    <article class="prg-card" style="--from: {{ $program['from'] }}; --to: {{ $program['to'] }};">
                        <span class="prg-num" aria-hidden="true">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <div class="prg-top">
                            <div class="prg-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">{!! $program['icon'] !!}</svg>
                            </div>
                            <span class="prg-tag">{{ $program['tag'] }}</span>
                        </div>
                        <h3>{{ $program['judul'] }}</h3>
                        <p class="prg-desc">{{ $program['desc'] }}</p>
                        <div class="prg-meta">
                            <svg viewBox="0 0 24 24" aria-hidden="true">{!! $metaIcons[$program['meta_icon']] !!}</svg>
                            <span>{{ $program['meta'] }}</span>
                        </div>
                        <a href="{{ route('activities') }}" class="prg-more">
                            Selengkapnya
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </a>
                    </article>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('activities') }}" class="prg-cta">
                Lihat semua program
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
        </div>
    </div>

    <script>
    (function () {
        var cards = document.querySelectorAll('.prg-card');
        if (!cards.length) return;
        var canTilt = window.matchMedia('(hover: hover) and (pointer: fine)').matches
            && !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        cards.forEach(function (card) {
            card.addEventListener('pointermove', function (e) {
                var r = card.getBoundingClientRect();
                var x = e.clientX - r.left, y = e.clientY - r.top;
                card.style.setProperty('--mx', x + 'px');
                card.style.setProperty('--my', y + 'px');
                if (canTilt) {
                    card.style.setProperty('--ry', ((x / r.width - 0.5) * 7) + 'deg');
                    card.style.setProperty('--rx', (-(y / r.height - 0.5) * 7) + 'deg');
                    card.style.setProperty('--ty', '-6px');
                }
            });
            card.addEventListener('pointerleave', function () {
                card.style.removeProperty('--rx');
                card.style.removeProperty('--ry');
                card.style.removeProperty('--ty');
            });
        });
    })();
    </script>
</section>

<!-- Media Kreatif -->
@php
    $igHandle    = \App\Models\Setting::get('instagram', '@ekklesia.nhkbpmahanaimbatam');
    $igUser      = str_replace('@', '', $igHandle);
    $igPosts     = \App\Models\Setting::get('instagram_posts', '373');
    $igFollowers = \App\Models\Setting::get('instagram_followers', '1.404');
    $igFollowing = \App\Models\Setting::get('instagram_following', '632');
    $igName      = \App\Models\Setting::get('instagram_name', 'NHKBP MAHANAIM (unit EKKLESIA)');
    $igBio       = \App\Models\Setting::get('instagram_bio', "Unit EKKLESIA\nCome & Join us praise Lord\nGereja HKBP Mahanaim");

    // Logo avatar: path langsung dari folder images (bukan URL penuh).
    // Ganti nama file kalau logomu bernama lain.
    $igAvatar = '/images/logo.png';

    // Sorotan (highlight)
    $igHighlights = ['Latihan 🎵', 'Ibadah ⛪', 'Christmas', 'Rogate Kija'];

    // Foto grid: HANYA dari folder images/about, dipakai sebagai path langsung (tanpa URL penuh).
    // Tambah atau ganti nama file di daftar ini kalau kamu upload foto baru.
    $igFiles = [
        'images/about/ekklesia-ibadah.jpeg',
        'images/about/ekklesia-natal.jpeg',
        'images/about/ekklesia-pelayanan.jpeg',
        'images/about/ekklesia-putih.jpeg',
        'images/about/ekklesia-ungu.jpeg',
    ];

    // Grid menampilkan 6 kotak; kalau foto kurang dari 6, diulang dari awal
    $igPhotos = collect(range(0, 5))
        ->map(fn ($i) => '/' . $igFiles[$i % count($igFiles)])
        ->all();
@endphp

<section class="py-20 bg-white scroll-reveal">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <p class="label-small text-blue-bright mb-3">MEDIA KREATIF</p>
            <h2 class="text-3xl md:text-5xl font-extrabold text-navy mb-4">
                Semua Info Naposo di <span class="text-blue-bright">Satu Tempat</span>
            </h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Ikuti kegiatan dan informasi terbaru kami melalui website dan media sosial</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Phone Mockup (profil Instagram tema gelap) -->
            <div class="flex justify-center">
                <div class="relative">
                    <div class="w-80 h-[600px] bg-gradient-to-br from-navy to-blue-bright rounded-[3rem] p-4 shadow-2xl transform rotate-3">
                        <div class="w-full h-full bg-black text-white rounded-[2.5rem] overflow-hidden flex flex-col">

                            <!-- Top bar -->
                            <div class="px-5 pt-5 pb-2 flex items-center justify-between">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
                                <p class="font-bold text-xs truncate max-w-[10rem]">{{ $igUser }}</p>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                            </div>

                            <!-- Profil -->
                            <div class="px-4 pt-2">
                                <div class="flex items-center gap-4">
                                    <div class="w-[68px] h-[68px] flex-shrink-0 rounded-full p-[2px] bg-gradient-to-tr from-cyan-bright to-blue-bright">
                                        <div class="w-full h-full rounded-full bg-white flex items-center justify-center overflow-hidden">
                                            <img src="{{ $igAvatar }}" alt="Logo Naposo Ekklesia"
                                                 class="w-full h-full object-cover"
                                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='block'">
                                            <span class="hidden font-extrabold text-navy text-xl">E</span>
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <p class="font-bold text-[11px] leading-tight mb-2">{{ $igName }}</p>
                                        <div class="grid grid-cols-3 text-left">
                                            <div>
                                                <p class="font-bold text-sm leading-none">{{ $igPosts }}</p>
                                                <p class="text-[9px] text-gray-400 mt-1">postingan</p>
                                            </div>
                                            <div>
                                                <p class="font-bold text-sm leading-none">{{ $igFollowers }}</p>
                                                <p class="text-[9px] text-gray-400 mt-1">pengikut</p>
                                            </div>
                                            <div>
                                                <p class="font-bold text-sm leading-none">{{ $igFollowing }}</p>
                                                <p class="text-[9px] text-gray-400 mt-1">mengikuti</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <p class="text-[10px] text-gray-200 leading-snug whitespace-pre-line mt-3">{{ $igBio }}</p>

                                <a href="https://instagram.com/{{ $igUser }}" target="_blank" rel="noopener noreferrer"
                                   class="mt-3 block w-full text-center bg-blue-bright text-white text-[11px] font-semibold py-1.5 rounded-lg hover:bg-cyan-bright transition-colors">
                                    Ikuti
                                </a>
                            </div>

                            <!-- Sorotan -->
                            <div class="flex gap-3 px-4 mt-3 overflow-hidden">
                                @foreach($igHighlights as $label)
                                    <div class="flex flex-col items-center w-12 flex-shrink-0">
                                        <div class="w-11 h-11 rounded-full border border-gray-600 p-[2px]">
                                            <div class="w-full h-full rounded-full bg-white flex items-center justify-center overflow-hidden">
                                                <img src="{{ $igAvatar }}" alt="" class="w-full h-full object-cover"
                                                     onerror="this.style.display='none'">
                                            </div>
                                        </div>
                                        <p class="text-[8px] text-gray-300 mt-1 truncate w-full text-center">{{ $label }}</p>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Tab ikon -->
                            <div class="flex justify-around border-b border-gray-800 mt-3 pb-2">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M3 3h7v7H3V3zm11 0h7v7h-7V3zM3 14h7v7H3v-7zm11 0h7v7h-7v-7z"/></svg>
                                <svg class="w-5 h-5 text-gray-500" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7L8 5z"/></svg>
                                <svg class="w-5 h-5 text-gray-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                            </div>

                            <!-- Grid foto 3 kolom (dari folder images/about) -->
                            <div class="grid grid-cols-3 gap-px flex-1 min-h-0 overflow-hidden bg-gray-800">
                                @foreach($igPhotos as $photoUrl)
                                    <div class="aspect-square bg-gradient-to-br from-navy to-blue-bright overflow-hidden">
                                        <img src="{{ $photoUrl }}" alt="Postingan Instagram Naposo Ekklesia"
                                             loading="lazy" class="w-full h-full object-cover"
                                             onerror="this.style.display='none'">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Features -->
            <div class="space-y-6">
                <div class="flex items-start space-x-4 scroll-reveal" style="animation-delay: 0.1s">
                    <div class="flex-shrink-0 w-12 h-12 bg-blue-bright/10 rounded-xl flex items-center justify-center">
                        <!-- Ikon Instagram -->
                        <svg class="w-6 h-6 text-blue-bright" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg text-navy mb-1">Update Kegiatan</h3>
                        <p class="text-gray-600">Informasi terbaru tentang kegiatan dan acara Naposo</p>
                    </div>
                </div>

                <div class="flex items-start space-x-4 scroll-reveal" style="animation-delay: 0.2s">
                    <div class="flex-shrink-0 w-12 h-12 bg-blue-bright/10 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-bright" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg text-navy mb-1">Galeri Foto</h3>
                        <p class="text-gray-600">Dokumentasi lengkap setiap kegiatan dan momen berharga</p>
                    </div>
                </div>

                <div class="flex items-start space-x-4 scroll-reveal" style="animation-delay: 0.3s">
                    <div class="flex-shrink-0 w-12 h-12 bg-blue-bright/10 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-bright" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg text-navy mb-1">Kontak Mudah</h3>
                        <p class="text-gray-600">Hubungi kami kapan saja melalui WhatsApp dan Instagram</p>
                    </div>
                </div>

                <div class="flex items-start space-x-4 scroll-reveal" style="animation-delay: 0.4s">
                    <div class="flex-shrink-0 w-12 h-12 bg-blue-bright/10 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-bright" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg text-navy mb-1">Komunitas Aktif</h3>
                        <p class="text-gray-600">Bergabung dengan komunitas anak muda yang solid dan inspiring</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('gallery') }}" class="inline-block border-2 border-navy text-navy px-8 py-3 rounded-pill font-semibold hover:bg-navy hover:text-white transition-all">
                Lihat Galeri
            </a>
        </div>
    </div>
</section>

<!-- Galeri Momen (zoom + lightbox) -->
@php $galeriImgs = array_map(fn ($f) => asset($f), $igFiles); @endphp
<section id="galeri-momen" class="py-20 bg-light-bg" x-data="galeriMomen()"
         @keydown.window.escape="open && close()" @keydown.window.arrow-right="open && next()" @keydown.window.arrow-left="open && prev()">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <p class="label-small text-blue-bright mb-3">GALERI MOMEN</p>
            <h2 class="text-3xl md:text-5xl font-extrabold text-navy mb-4">Suasana <span class="text-blue-bright">Naposo Ekklesia</span></h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Klik foto untuk melihat lebih besar.</p>
        </div>

        <div class="gl-grid">
            @foreach($galeriImgs as $k => $src)
                <button type="button" @click="show({{ $k }})" class="gl-item {{ $k === 0 ? 'gl-big' : '' }}" aria-label="Buka foto {{ $k + 1 }}">
                    <img src="{{ $src }}" alt="Momen Naposo Ekklesia {{ $k + 1 }}" loading="lazy" onerror="this.parentElement.style.display='none'">
                    <span class="gl-zoom" aria-hidden="true">🔍</span>
                </button>
            @endforeach
        </div>
        <div class="text-center mt-10">
            <a href="{{ route('gallery') }}" class="inline-block border-2 border-navy text-navy px-8 py-3 rounded-pill font-semibold hover:bg-navy hover:text-white transition-all">Lihat Galeri Lengkap</a>
        </div>
    </div>

    <div x-show="open" x-cloak x-transition.opacity class="fixed inset-0 z-[9999] bg-black/90 flex items-center justify-center p-4" @click.self="close()" role="dialog" aria-modal="true" aria-label="Pratinjau foto">
        <button @click="close()" class="absolute top-4 right-4 w-11 h-11 rounded-full bg-white/10 hover:bg-white/25 text-white text-2xl" aria-label="Tutup">&times;</button>
        <button @click="prev()" class="absolute left-3 w-11 h-11 rounded-full bg-white/10 hover:bg-white/25 text-white text-2xl" aria-label="Sebelumnya">&#8249;</button>
        <img :src="imgs[i]" alt="" class="max-h-[85vh] max-w-full rounded-xl shadow-2xl object-contain">
        <button @click="next()" class="absolute right-3 w-11 h-11 rounded-full bg-white/10 hover:bg-white/25 text-white text-2xl" aria-label="Berikutnya">&#8250;</button>
        <p class="absolute bottom-4 text-white/80 text-sm font-semibold" x-text="(i + 1) + ' / ' + imgs.length"></p>
    </div>
</section>

<!-- Testimoni -->
@php
    $testimoni = [
        ['nama' => '[NAMA ANGGOTA 1]', 'sektor' => '[SEKTOR / ANGKATAN]', 'foto' => null, 'kutipan' => '[KUTIPAN TESTIMONI ANGGOTA TENTANG PENGALAMAN DI NAPOSO]'],
        ['nama' => '[NAMA ANGGOTA 2]', 'sektor' => '[SEKTOR / ANGKATAN]', 'foto' => null, 'kutipan' => '[KUTIPAN TESTIMONI ANGGOTA TENTANG PENGALAMAN DI NAPOSO]'],
        ['nama' => '[NAMA ANGGOTA 3]', 'sektor' => '[SEKTOR / ANGKATAN]', 'foto' => null, 'kutipan' => '[KUTIPAN TESTIMONI ANGGOTA TENTANG PENGALAMAN DI NAPOSO]'],
        // contoh dengan foto: 'foto' => 'images/testimoni/nama.jpg'
    ];
@endphp
<section class="py-20 bg-navy-dark scroll-reveal">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <p class="label-small text-cyan-bright mb-3">CERITA ANGGOTA</p>
            <h2 class="text-3xl md:text-5xl font-extrabold text-white mb-4">
                Cerita <span class="text-cyan-bright">Bertumbuh Bersama</span>
            </h2>
        </div>

        <div id="tmWrap" class="relative max-w-3xl mx-auto" role="region" aria-roledescription="carousel" aria-label="Testimoni anggota">
            <div id="tmTrack" class="tm-track">
                @foreach($testimoni as $t)
                    @php $ini = mb_strtoupper(mb_substr(preg_replace('/[^\pL]/u', '', $t['nama']), 0, 1)); @endphp
                    <figure class="tm-slide">
                        <div class="glass-card rounded-card p-8 md:p-10 text-center">
                            <div class="tm-quote" aria-hidden="true">&ldquo;</div>
                            <blockquote class="text-gray-100 text-lg md:text-xl italic leading-relaxed mb-8">{{ $t['kutipan'] }}</blockquote>
                            <figcaption class="flex flex-col items-center">
                                @if($t['foto'])
                                    <img src="{{ asset($t['foto']) }}" alt="{{ $t['nama'] }}" class="w-20 h-20 rounded-full object-cover ring-4 ring-cyan-bright/40 mb-3" loading="lazy">
                                @else
                                    <div class="w-20 h-20 rounded-full bg-gradient-to-br from-cyan-bright to-blue-bright flex items-center justify-center text-white text-3xl font-extrabold mb-3 ring-4 ring-cyan-bright/30">{{ $ini }}</div>
                                @endif
                                <h4 class="font-bold text-white">{{ $t['nama'] }}</h4>
                                <p class="text-sm text-gray-300">{{ $t['sektor'] }}</p>
                            </figcaption>
                        </div>
                    </figure>
                @endforeach
            </div>

            @if(count($testimoni) > 1)
            <div class="flex items-center justify-center gap-4 mt-6">
                <button type="button" id="tmPrev" class="tm-btn" aria-label="Sebelumnya">&#8249;</button>
                <div id="tmDots" class="flex gap-2" role="tablist" aria-label="Pilih testimoni">
                    @foreach($testimoni as $k => $t)
                        <button type="button" class="tm-dot {{ $k === 0 ? 'is-active' : '' }}" data-i="{{ $k }}" aria-label="Testimoni {{ $k + 1 }}"></button>
                    @endforeach
                </div>
                <button type="button" id="tmNext" class="tm-btn" aria-label="Berikutnya">&#8250;</button>
            </div>
            @endif
        </div>
    </div>
</section>

<!-- Ulang tahun dan dinding doa -->
<section class="bg-slate-50 py-16 md:py-24">
    <div class="mx-auto max-w-7xl space-y-16 px-4 sm:px-6 lg:px-8">
        <div>
            <div class="mb-8 text-center">
                <p class="label-small mb-3 text-blue-bright">BULAN INI</p>
                <h2 class="text-3xl font-extrabold text-navy md:text-5xl">Ulang Tahun Anggota 🎉</h2>
                <p class="mt-3 text-gray-600">Mari kirim doa dan ucapan terbaik untuk teman-teman kita.</p>
            </div>
            @if($birthdays->isNotEmpty())
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach($birthdays as $birthday)
                    <article class="relative overflow-hidden rounded-2xl border border-blue-100 bg-white p-6 text-center shadow-sm">
                        <span class="pointer-events-none absolute -right-2 -top-3 text-3xl" aria-hidden="true">🎊</span>
                        <span class="text-4xl" aria-hidden="true">🎂</span>
                        <p class="mt-3 text-sm font-bold uppercase tracking-wide text-blue-bright">{{ $birthday->birth_date->locale('id')->isoFormat('D MMMM') }}</p>
                        <h3 class="mt-1 text-xl font-extrabold text-navy">{{ $birthday->name }}</h3>
                        <p class="mt-3 text-sm text-gray-600">🤖 Horas! Selamat ulang tahun! Kiranya Tuhan memberkati setiap langkahmu. 💙</p>
                    </article>
                    @endforeach
                </div>
            @else
                <p class="rounded-2xl bg-white p-6 text-center text-gray-500">Belum ada ulang tahun yang dicatat untuk bulan ini.</p>
            @endif
        </div>

        <div id="dinding-doa" class="scroll-mt-24">
            <div class="mb-8 text-center">
                <p class="label-small mb-3 text-cyan-700">SALING MENGUATKAN</p>
                <h2 class="text-3xl font-extrabold text-navy md:text-5xl">Dinding Doa 🙏</h2>
                <p class="mt-3 text-gray-600">Bagikan pokok doa. Pengurus akan meninjau sebelum ditampilkan.</p>
            </div>
            <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.3fr)]">
                <form method="POST" action="{{ route('prayers.store') }}" class="rounded-2xl bg-white p-6 shadow-sm"
                      x-data="{ anonymous: {{ old('is_anonymous') ? 'true' : 'false' }} }">
                    @csrf
                    <label for="prayer-body" class="mb-2 block font-bold text-navy">Pokok doa</label>
                    <textarea id="prayer-body" name="body" rows="4" required minlength="5" maxlength="2000"
                              class="w-full rounded-xl border border-gray-300 p-3 focus:border-blue-bright focus:outline-none"
                              placeholder="Tuliskan pokok doa yang ingin dibagikan...">{{ old('body') }}</textarea>
                    @error('body')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    <label class="mt-4 flex items-center gap-2 text-sm text-gray-700">
                        <input type="checkbox" name="is_anonymous" value="1" x-model="anonymous">
                        Kirim sebagai anonim
                    </label>
                    <div class="mt-4" x-show="!anonymous">
                        <label for="prayer-name" class="mb-2 block text-sm font-semibold text-navy">Nama</label>
                        <input id="prayer-name" name="name" value="{{ old('name') }}" maxlength="100"
                               x-bind:required="!anonymous"
                               class="w-full rounded-xl border border-gray-300 p-3 focus:border-blue-bright focus:outline-none"
                               placeholder="Nama Anda">
                        @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit" class="mt-5 rounded-full bg-blue-bright px-6 py-3 font-bold text-white transition hover:bg-navy">Kirim pokok doa</button>
                </form>

                <div class="space-y-4">
                    @forelse($prayerRequests as $prayer)
                    <article class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-sm font-bold text-blue-bright">{{ $prayer->is_anonymous ? 'Anonim' : ($prayer->name ?: 'Pengunjung') }}</p>
                                <p class="mt-2 whitespace-pre-line text-gray-700">{{ $prayer->body }}</p>
                            </div>
                            <form method="POST" action="{{ route('prayers.pray', $prayer) }}">
                                @csrf
                                <button type="submit" class="whitespace-nowrap rounded-full border border-blue-200 px-4 py-2 text-sm font-bold text-blue-bright transition hover:bg-blue-50">
                                    🙏 Saya doakan · {{ $prayer->prayed_count }}
                                </button>
                            </form>
                        </div>
                    </article>
                    @empty
                    <p class="rounded-2xl bg-white p-6 text-center text-gray-500">Belum ada pokok doa yang ditampilkan.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ -->
@php
    // Sesuaikan jawaban dengan aturan Naposo yang sebenarnya.
    $faqs = [
        ['q' => 'Siapa yang boleh bergabung?',      'a' => 'Anak muda jemaat HKBP Mahanaim yang ingin bertumbuh dalam iman dan melayani bersama. Kalau masih ragu, hubungi pengurus lewat halaman Hubungi Kami.', 'robot' => 'Anak muda HKBP Mahanaim boleh bergabung. Yuk hubungi pengurus!'],
        ['q' => 'Kapan jadwal ibadah dan latihan?', 'a' => 'Ibadah rutin setiap Minggu pukul 19:00 WIB. Jadwal latihan dan agenda lain ada di kalender kegiatan, tinggal filter kategori Latihan.', 'robot' => 'Ibadah setiap Minggu pukul 19:00 WIB. Jadwal latihan ada di kalender!'],
        ['q' => 'Bagaimana cara mendaftar?',        'a' => 'Klik tombol Gabung, isi formulir di halaman Hubungi Kami, atau langsung chat pengurus lewat WhatsApp.', 'robot' => 'Klik tombol Gabung, atau chat pengurus lewat WhatsApp ya!'],
        ['q' => 'Di mana lokasinya?',               'a' => 'Kegiatan berpusat di gereja HKBP Mahanaim, Batam. Lokasi kegiatan tertentu tercantum di detail agenda.', 'robot' => 'Kami di HKBP Mahanaim, Batam. Sampai jumpa di sana!'],
    ];
@endphp
<section id="faq" class="py-20 bg-white scroll-reveal">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8" x-data="{ open: 0 }">
        <div class="text-center mb-10">
            <p class="label-small text-blue-bright mb-3">PERTANYAAN UMUM</p>
            <h2 class="text-3xl md:text-5xl font-extrabold text-navy">Yang Sering <span class="text-blue-bright">Ditanyakan</span></h2>
        </div>
        <div class="space-y-3">
            @foreach($faqs as $k => $f)
            <div class="rounded-2xl border border-gray-200 overflow-hidden bg-white shadow-sm">
                <button type="button" @click="open = (open === {{ $k }} ? null : {{ $k }})" :aria-expanded="open === {{ $k }}"
                        class="w-full flex items-center justify-between gap-4 px-5 py-4 text-left font-bold text-navy hover:bg-gray-50">
                    <span>{{ $f['q'] }}</span>
                    <svg class="w-5 h-5 flex-shrink-0 text-blue-bright transition-transform" :class="open === {{ $k }} ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open === {{ $k }}" x-cloak x-transition class="px-5 pb-5 text-gray-600 text-sm leading-relaxed">
                    <p>{{ $f['a'] }}</p>
                    <button type="button" data-robot-text="{{ $f['robot'] }}" onclick="ekklesiaRobotSay('💡', this.dataset.robotText)"
                            class="mt-3 text-xs font-bold text-blue-bright hover:underline">🤖 Tanya robot</button>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA Section: kartu Gabung 1-2-3 + WhatsApp -->
@php
    // Simpan nomor di Setting dengan kunci "whatsapp", format 628xxxxxxxxxx
    $waNum  = preg_replace('/\D/', '', (string) \App\Models\Setting::get('whatsapp', ''));
    $waLink = $waNum
        ? 'https://wa.me/' . $waNum . '?text=' . rawurlencode('Horas! Saya ingin bergabung dengan Naposo Ekklesia HKBP Mahanaim.')
        : route('contact') . '#join';
@endphp
<section id="gabung" class="relative min-h-[500px] flex items-center justify-center overflow-hidden scroll-reveal py-20">
    <div class="absolute inset-0 bg-gradient-to-br from-navy via-navy-dark to-blue-bright"></div>
    <div class="absolute inset-0 opacity-20">
        <div class="absolute top-1/4 left-1/4 w-64 h-64 bg-cyan-bright rounded-full blur-3xl"></div>
        <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-blue-bright rounded-full blur-3xl"></div>
    </div>

    <div class="relative z-10 text-center px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto">
        <h2 class="text-4xl md:text-6xl font-extrabold text-white mb-4">
            SIAP BERTUMBUH BERSAMA?
        </h2>
        <p class="text-2xl md:text-3xl text-cyan-bright font-semibold mb-8">
            Mari Bergabung di Naposo Ekklesia
        </p>

        <ol class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-10 text-left">
            @foreach([['Kenalan', 'Datang ke ibadah atau lihat kalender kegiatan kami.'], ['Hubungi', 'Chat pengurus lewat WhatsApp atau isi formulir.'], ['Bertumbuh', 'Ikut kegiatan, melayani, dan bertumbuh bersama.']] as $n => $s)
                <li class="glass-card rounded-card p-5">
                    <span class="inline-flex w-9 h-9 items-center justify-center rounded-full bg-cyan-bright text-navy-dark font-extrabold mb-3">{{ $n + 1 }}</span>
                    <p class="text-white font-bold mb-1">{{ $s[0] }}</p>
                    <p class="text-gray-300 text-sm">{{ $s[1] }}</p>
                </li>
            @endforeach
        </ol>

        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ $waLink }}" @if($waNum) target="_blank" rel="noopener noreferrer" @endif
               class="bg-emerald-500 text-white px-8 py-4 rounded-pill font-semibold hover:bg-emerald-400 transition-all hover:scale-105 shadow-lg">
                💬 Chat Pengurus di WhatsApp
            </a>
            <a href="{{ route('join.click') }}" class="bg-blue-bright text-white px-8 py-4 rounded-pill font-semibold hover:bg-cyan-bright transition-all hover:scale-105 shadow-lg">
                Gabung Sekarang
            </a>
            <a href="{{ route('contact') }}" class="border-2 border-white text-white px-8 py-4 rounded-pill font-semibold hover:bg-white hover:text-navy transition-all">
                Hubungi Kami
            </a>
        </div>
    </div>
</section>

<x-footer />

@push('styles')
<style>
    [x-cloak] { display: none !important; }

    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background-color: rgba(200, 200, 200, 0.6);
        border-radius: 4px;
    }
    
    @keyframes scaleUp {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }
    .animate-scale-up {
        animation: scaleUp 0.2s ease-out;
    }

    @keyframes fade-in {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .animate-fade-in {
        animation: fade-in 1s ease-out;
    }


    /* ---------- Ekklesia interactive 3D welcome robot ---------- */
    .ekklesia-hero { isolation: isolate; }
    .ekklesia-hero-orb { position: absolute; border-radius: 9999px; pointer-events: none; filter: blur(75px); opacity: .24; }
    .ekklesia-hero-orb-one { width: 28rem; height: 28rem; right: 4%; top: 8%; background: #168cff; }
    .ekklesia-hero-orb-two { width: 20rem; height: 20rem; right: 28%; bottom: 2%; background: #22d3ee; opacity: .12; }
    .ekklesia-robot-panel { position: relative; width: 100%; max-width: 570px; height: min(650px, 72vw); min-height: 470px; margin-inline: auto; }
    #ekklesia-robot { position: absolute; top: 0; left: 0; right: 0; bottom: 128px; z-index: 2; cursor: grab; }
    #ekklesia-robot:active { cursor: grabbing; }
    #ekklesia-robot canvas { display: block; width: 100%; height: 100%; outline: none; touch-action: pan-y; }
    .ekklesia-robot-glow { position: absolute; z-index: 0; width: 72%; aspect-ratio: 1; left: 14%; top: 6%; border-radius: 50%; background: rgba(60, 155, 255, .25); filter: blur(65px); animation: ekklesiaGlowBreath 5s ease-in-out infinite; }

    /* Balon sapaan: muncul membal, mengetik, dan melayang pelan */
    .ekklesia-robot-message { position: absolute; z-index: 4; top: 5%; right: 0; display: flex; align-items: center; gap: 9px; max-width: 275px; padding: 15px 19px; border: 1px solid rgba(255,255,255,.7); border-radius: 18px 18px 18px 5px; background: rgba(255,255,255,.96); color: #17345c; box-shadow: 0 15px 40px rgba(0,0,0,.2); font-size: 13px; line-height: 1.45; font-weight: 700; transform-origin: 12% 100%; animation: ekklesiaBubbleFloat 3.2s ease-in-out infinite; }
    .ekklesia-robot-message::after { content: ""; position: absolute; left: 30px; bottom: -11px; width: 20px; height: 12px; background: rgba(255,255,255,.96); clip-path: polygon(0 0, 100% 0, 20% 100%); }
    .ekklesia-robot-message.is-pop { animation: ekklesiaBubbleFloat 3.2s ease-in-out infinite, ekklesiaBubblePop .6s cubic-bezier(.34, 1.56, .64, 1); }
    .ekklesia-robot-wave-emoji { display: inline-block; flex: none; font-size: 22px; transform-origin: 70% 75%; animation: ekklesiaEmojiWave 1.8s ease-in-out infinite; }
    .ekklesia-sr-only { position: absolute; width: 1px; height: 1px; margin: -1px; padding: 0; overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap; border: 0; }
    .ekklesia-robot-rest { visibility: hidden; }

    /* Tombol sapa + keterangan di bawah robot */
    .ekklesia-robot-footer { position: absolute; z-index: 4; left: 0; right: 0; bottom: 0; display: flex; flex-direction: column; align-items: center; gap: 9px; pointer-events: none; }
    .ekklesia-robot-footer > * { pointer-events: auto; }
    .ekklesia-robot-greet { position: relative; overflow: hidden; display: inline-flex; align-items: center; gap: 8px; padding: 11px 22px; border: 1px solid rgba(255,255,255,.32); border-radius: 999px; background: linear-gradient(135deg, rgba(30,107,255,.95), rgba(34,211,238,.78)); color: #fff; font-size: 12px; font-weight: 800; letter-spacing: .02em; box-shadow: 0 8px 24px rgba(0,0,0,.2); cursor: pointer; transition: transform .25s cubic-bezier(.34, 1.56, .64, 1), filter .25s; animation: ekklesiaGreetPulse 2.6s ease-out infinite; }
    .ekklesia-robot-greet::before { content: ""; position: absolute; inset: 0; background: linear-gradient(110deg, transparent 30%, rgba(255,255,255,.45) 50%, transparent 70%); transform: translateX(-130%); animation: ekklesiaShine 3.8s ease-in-out infinite; }
    .ekklesia-robot-greet:hover { transform: translateY(-3px) scale(1.05); filter: brightness(1.1); }
    .ekklesia-robot-greet:active { transform: translateY(0) scale(.95); }
    .ekklesia-robot-greet:focus-visible { outline: 2px solid #22d3ee; outline-offset: 3px; }
    .ekklesia-robot-greet-emoji { display: inline-block; transform-origin: 70% 75%; animation: ekklesiaEmojiWave 1.8s ease-in-out infinite; }
    .ekklesia-robot-greet:hover .ekklesia-robot-greet-emoji { animation-duration: .6s; }
    .ekklesia-robot-moves { display: flex; flex-wrap: wrap; justify-content: center; gap: 7px; }
    .ekklesia-robot-chip { display: inline-flex; align-items: center; gap: 5px; padding: 6px 12px; border: 1px solid rgba(255,255,255,.2); border-radius: 999px; background: rgba(255,255,255,.08); backdrop-filter: blur(6px); color: #e6f1ff; font-size: 11px; font-weight: 700; cursor: pointer; transition: transform .25s cubic-bezier(.34, 1.56, .64, 1), background .2s, border-color .2s; }
    .ekklesia-robot-chip span { display: inline-block; transition: transform .3s; }
    .ekklesia-robot-chip:hover { transform: translateY(-3px) scale(1.07); background: rgba(34,211,238,.22); border-color: rgba(34,211,238,.7); }
    .ekklesia-robot-chip:hover span { transform: rotate(-12deg) scale(1.2); }
    .ekklesia-robot-chip:active { transform: scale(.94); }
    .ekklesia-robot-chip:focus-visible { outline: 2px solid #22d3ee; outline-offset: 2px; }
    .ekklesia-robot-caption { color: rgba(220,240,255,.85); font-size: 10px; letter-spacing: 2px; font-weight: 800; white-space: nowrap; }
    .ekklesia-robot-caption span { display: inline-block; width: 7px; height: 7px; margin-right: 7px; border-radius: 50%; background: #36e0a1; box-shadow: 0 0 10px #36e0a1; animation: ekklesiaOnline 1.8s ease-in-out infinite; }
    .ekklesia-robot-hint { margin: 0; width: 100%; color: rgba(203,220,244,.65); text-align: center; font-size: 10px; }

    @keyframes ekklesiaBubbleFloat { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-8px); } }
    @keyframes ekklesiaBubblePop { 0% { scale: .55; opacity: 0; } 100% { scale: 1; opacity: 1; } }
    @keyframes ekklesiaEmojiWave { 0%,60%,100% { transform: rotate(0); } 10%,30% { transform: rotate(16deg); } 20%,40% { transform: rotate(-10deg); } 50% { transform: rotate(8deg); } }
    @keyframes ekklesiaShine { 0%,55% { transform: translateX(-130%); } 100% { transform: translateX(130%); } }
    @keyframes ekklesiaGreetPulse { 0% { box-shadow: 0 8px 24px rgba(0,0,0,.2), 0 0 0 0 rgba(34,211,238,.55); } 70%,100% { box-shadow: 0 8px 24px rgba(0,0,0,.2), 0 0 0 16px rgba(34,211,238,0); } }
    @keyframes ekklesiaOnline { 0%,100% { opacity: 1; } 50% { opacity: .35; } }
    @keyframes ekklesiaGlowBreath { 0%,100% { opacity: .85; transform: scale(1); } 50% { opacity: 1; transform: scale(1.08); } }

    @media (max-width: 1023px) {
        .ekklesia-robot-panel { height: 560px; max-width: 520px; }
        .ekklesia-robot-message { right: 2%; top: 2%; }
    }
    @media (max-width: 640px) {
        .ekklesia-hero { min-height: auto; }
        .ekklesia-hero > .relative.z-10 { padding-top: 3.5rem; padding-bottom: 5rem; }
        .ekklesia-robot-panel { height: 470px; min-height: 440px; margin-top: 5px; }
        #ekklesia-robot { bottom: 116px; }
        .ekklesia-robot-message { top: 0; right: 0; max-width: 225px; padding: 11px 13px; font-size: 11px; }
        .ekklesia-robot-hint { display: none; }
    }
    @media (prefers-reduced-motion: reduce) {
        .ekklesia-robot-message,
        .ekklesia-robot-message.is-pop,
        .ekklesia-robot-wave-emoji,
        .ekklesia-robot-greet,
        .ekklesia-robot-greet::before,
        .ekklesia-robot-greet-emoji,
        .ekklesia-robot-caption span,
        .ekklesia-robot-glow { animation: none; }
    }

    /* ---------- Hitung mundur ibadah ---------- */
    .cd-row { display: flex; gap: .5rem; margin-top: .85rem; }
    .cd-box { flex: 1; min-width: 0; padding: .5rem .25rem; border-radius: .8rem; text-align: center; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.12); }
    .cd-box b { display: block; color: #fff; font-size: 1.35rem; line-height: 1.1; font-weight: 800; font-variant-numeric: tabular-nums; }
    .cd-box small { display: block; margin-top: .15rem; color: #22D3EE; font-size: .62rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
    .cd-row.is-soon .cd-box { border-color: rgba(251,191,36,.7); animation: cdPulse 1.4s ease-in-out infinite; }
    @keyframes cdPulse { 50% { background: rgba(251,191,36,.22); } }

    /* ---------- Pemandu robot (balon di pojok saat robot hero tidak terlihat) ---------- */
    .ekklesia-guide { position: fixed; left: 1rem; bottom: 1rem; z-index: 60; display: flex; align-items: center; gap: .7rem; max-width: min(20rem, calc(100vw - 2rem)); padding: .8rem 1rem; border-radius: 1.1rem 1.1rem 1.1rem .3rem; background: rgba(255,255,255,.97); color: #17345c; font-size: .82rem; font-weight: 700; line-height: 1.4; box-shadow: 0 16px 40px rgba(0,0,0,.28); opacity: 0; transform: translateY(14px) scale(.96); pointer-events: none; transition: opacity .35s, transform .45s cubic-bezier(.34,1.56,.64,1); }
    .ekklesia-guide.is-on { opacity: 1; transform: none; }
    .ekklesia-guide .eg-ico { font-size: 1.6rem; flex: none; }

    /* ---------- Galeri momen ---------- */
    .gl-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); grid-auto-rows: 10rem; gap: .75rem; }
    @media (min-width: 768px) { .gl-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); grid-auto-rows: 13rem; } }
    .gl-item { position: relative; overflow: hidden; border-radius: 1.2rem; background: linear-gradient(135deg, #0B2A5B, #1E6BFF); cursor: zoom-in; box-shadow: 0 10px 24px -14px rgba(11,42,91,.6); }
    .gl-big { grid-column: span 2; grid-row: span 2; }
    .gl-item img { width: 100%; height: 100%; object-fit: cover; transition: transform .6s cubic-bezier(.22,.8,.25,1); }
    .gl-item:hover img, .gl-item:focus-visible img { transform: scale(1.12); }
    .gl-zoom { position: absolute; right: .7rem; bottom: .7rem; width: 2.3rem; height: 2.3rem; display: grid; place-items: center; border-radius: 9999px; background: rgba(6,22,58,.65); opacity: 0; transform: translateY(6px); transition: .3s; }
    .gl-item:hover .gl-zoom, .gl-item:focus-visible .gl-zoom { opacity: 1; transform: none; }

    /* ---------- Testimoni ---------- */
    .tm-track { display: flex; overflow-x: auto; scroll-snap-type: x mandatory; scrollbar-width: none; -webkit-overflow-scrolling: touch; }
    .tm-track::-webkit-scrollbar { display: none; }
    .tm-slide { flex: 0 0 100%; scroll-snap-align: center; margin: 0; padding: 0 .4rem; }
    .tm-quote { font-size: 5rem; line-height: .6; height: 2.4rem; font-weight: 900; color: #22D3EE; opacity: .6; }
    .tm-btn { width: 2.6rem; height: 2.6rem; border-radius: 9999px; color: #fff; font-size: 1.5rem; line-height: 1; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.2); transition: background .25s; }
    .tm-btn:hover { background: rgba(30,107,255,.8); }
    .tm-dot { width: .6rem; height: .6rem; border-radius: 9999px; background: rgba(255,255,255,.3); transition: width .3s, background .3s; }
    .tm-dot.is-active { width: 1.8rem; background: #22D3EE; }

    /* ---------- Salju Natal ---------- */
    .snow-toggle { position: fixed; right: 1rem; bottom: 1rem; z-index: 61; padding: .55rem .95rem; border-radius: 9999px; font-size: .78rem; font-weight: 800; color: #fff; background: rgba(11,42,91,.85); border: 1px solid rgba(255,255,255,.3); backdrop-filter: blur(6px); cursor: pointer; transition: transform .25s; }
    .snow-toggle:hover { transform: translateY(-2px); }
    .snow-toggle[aria-pressed="false"] { opacity: .75; }

</style>
@endpush

@push('scripts')
<script src="{{ asset('js/agenda-whatsapp-share.js') }}" defer></script>

<!-- Animasi hitung naik untuk angka statistik -->
<script>
(function () {
    var els = document.querySelectorAll('[data-count]');
    if (!els.length) return;

    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    function format(n) { return Math.round(n).toLocaleString('id-ID'); }

    function run(el) {
        var target = parseInt(el.getAttribute('data-count'), 10) || 0;
        var suffix = el.getAttribute('data-suffix') || '';
        if (reduce || target <= 0) { el.textContent = format(target) + suffix; return; }

        var duration = 1800, start = null;
        function tick(t) {
            if (start === null) start = t;
            var p = Math.min(1, (t - start) / duration);
            var eased = 1 - Math.pow(1 - p, 3);   // melambat di akhir
            el.textContent = format(target * eased) + suffix;
            if (p < 1) requestAnimationFrame(tick);
        }
        requestAnimationFrame(tick);
    }

    if (!('IntersectionObserver' in window)) { els.forEach(run); return; }

    var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (e) {
            if (e.isIntersecting) { run(e.target); io.unobserve(e.target); }
        });
    }, { threshold: 0.4 });

    els.forEach(function (el) { io.observe(el); });
})();
</script>

<script>
function publicCalendar() {
    return {
        currentDate: new Date(2026, 10, 1), // November 2026 default
        today: new Date(),
        blankDays: [],
        daysInMonth: [],
        selectedDay: 2, // default select 2 (Latihan)
        activeFilter: 'all',
        showModal: false,
        activeModalEvent: null,
        isPreparingPosterShare: false,
        posterShareError: '',
        posterPreviewError: false,

        events: @json($calendarEvents),

        initCalendar() {
            this.currentDate = new Date(2026, 10, 1);
            this.calculateCalendar();
            // Default select date 2 if present
            const curMonthEvents = this.events.filter(e => e.month === 10 && e.year === 2026);
            if (curMonthEvents.some(e => e.day === 2)) {
                this.selectedDay = 2;
            } else if (curMonthEvents.length > 0) {
                this.selectedDay = curMonthEvents[0].day;
            } else {
                this.selectedDay = 1;
            }
        },

        calculateCalendar() {
            const year = this.currentDate.getFullYear();
            const month = this.currentDate.getMonth();
            const firstDayIndex = new Date(year, month, 1).getDay();
            const totalDays = new Date(year, month + 1, 0).getDate();

            this.blankDays = Array.from({ length: firstDayIndex }, (_, i) => i);
            this.daysInMonth = Array.from({ length: totalDays }, (_, i) => i + 1);
        },

        get monthYearTitle() {
            const monthNames = [
                'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
            ];
            return monthNames[this.currentDate.getMonth()] + ' ' + this.currentDate.getFullYear();
        },

        get filteredEvents() {
            const curMonth = this.currentDate.getMonth();
            const curYear = this.currentDate.getFullYear();
            return this.events.filter(e => {
                const matchDate = e.month === curMonth && e.year === curYear;
                const matchCat = this.activeFilter === 'all' || e.category === this.activeFilter;
                return matchDate && matchCat;
            });
        },

        get filteredEventsCount() {
            return this.filteredEvents.length;
        },

        get upcomingEvents() {
            const curMonth = this.currentDate.getMonth();
            const curYear = this.currentDate.getFullYear();
            return this.events
                .filter(e => (e.year > curYear) || (e.year === curYear && e.month >= curMonth))
                .sort((a, b) => new Date(a.date) - new Date(b.date));
        },

        get selectedEvents() {
            const curMonth = this.currentDate.getMonth();
            const curYear = this.currentDate.getFullYear();
            return this.events.filter(e => e.day === this.selectedDay && e.month === curMonth && e.year === curYear);
        },

        get selectedDateFormatted() {
            const d = new Date(this.currentDate.getFullYear(), this.currentDate.getMonth(), this.selectedDay);
            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            return `${days[d.getDay()]}, ${this.selectedDay} ${months[d.getMonth()]}`;
        },

        prevMonth() {
            this.currentDate = new Date(this.currentDate.getFullYear(), this.currentDate.getMonth() - 1, 1);
            this.calculateCalendar();
            this.autoSelectFirstEvent();
        },

        nextMonth() {
            this.currentDate = new Date(this.currentDate.getFullYear(), this.currentDate.getMonth() + 1, 1);
            this.calculateCalendar();
            this.autoSelectFirstEvent();
        },

        goToToday() {
            this.currentDate = new Date();
            this.calculateCalendar();
            this.selectedDay = this.currentDate.getDate();
        },

        autoSelectFirstEvent() {
            const curEvents = this.filteredEvents;
            if (curEvents.length > 0) {
                this.selectedDay = curEvents[0].day;
            } else {
                this.selectedDay = 1;
            }
        },

        setCategoryFilter(cat) {
            this.activeFilter = cat;
        },

        selectDate(day) {
            this.selectedDay = day;
        },

        hasEvents(day) {
            return this.getEventsForDate(day).length > 0;
        },

        getEventsForDate(day) {
            const curMonth = this.currentDate.getMonth();
            const curYear = this.currentDate.getFullYear();
            return this.events.filter(e => {
                const matchDay = e.day === day && e.month === curMonth && e.year === curYear;
                const matchCat = this.activeFilter === 'all' || e.category === this.activeFilter;
                return matchDay && matchCat;
            });
        },

        getFirstEvent(day) {
            const evs = this.getEventsForDate(day);
            return evs.length > 0 ? evs[0] : { color: '#1E6BFF', category_label: 'Event' };
        },

        isToday(day) {
            const today = new Date();
            return today.getDate() === day &&
                   today.getMonth() === this.currentDate.getMonth() &&
                   today.getFullYear() === this.currentDate.getFullYear();
        },

        isSunday(day) {
            const d = new Date(this.currentDate.getFullYear(), this.currentDate.getMonth(), day);
            return d.getDay() === 0;
        },

        openEventModal(event) {
            this.activeModalEvent = event;
            this.showModal = true;
            this.posterShareError = '';
            this.isPreparingPosterShare = false;
            this.posterPreviewError = false;

            if (event.poster_url && window.agendaWhatsAppShare.supportsFileSharing()) {
                this.isPreparingPosterShare = true;
                window.agendaWhatsAppShare.prepare(event).then(() => {
                    if (this.activeModalEvent && this.activeModalEvent.id === event.id) {
                        this.isPreparingPosterShare = false;
                    }
                }).catch(error => {
                    console.error('Poster agenda gagal disiapkan untuk dibagikan.', error);
                    if (this.activeModalEvent && this.activeModalEvent.id === event.id) {
                        this.isPreparingPosterShare = false;
                        this.posterShareError = 'Poster tidak dapat disiapkan sebagai gambar. Anda masih dapat mengirim tautannya melalui WhatsApp atau mengunduh poster.';
                    }
                });
            }
        },

        shareAgenda(event) {
            this.posterShareError = '';
            const result = window.agendaWhatsAppShare.share(event);
            if (result && typeof result.catch === 'function') {
                result.catch(error => {
                    if (error.name === 'AbortError') return;
                    console.error('Berbagi agenda gagal.', error);
                    if (this.activeModalEvent && this.activeModalEvent.id === event.id) {
                        this.posterShareError = 'Berbagi tidak berhasil. Coba lagi atau unduh poster untuk dikirim secara manual.';
                    }
                });
            }
        },

        getCategoryBgClass(category) {
            switch(category) {
                case 'latihan': return 'bg-emerald-50 text-emerald-900 border-emerald-500 hover:bg-emerald-100';
                case 'ibadah': return 'bg-blue-50 text-blue-900 border-blue-600 hover:bg-blue-100';
                case 'fellowship': return 'bg-amber-50 text-amber-900 border-amber-500 hover:bg-amber-100';
                case 'pelayanan': return 'bg-purple-50 text-purple-900 border-purple-600 hover:bg-purple-100';
                case 'rapat': return 'bg-pink-50 text-pink-900 border-pink-500 hover:bg-pink-100';
                case 'khusus': return 'bg-cyan-50 text-cyan-900 border-cyan-500 hover:bg-cyan-100';
                default: return 'bg-blue-50 text-blue-900 border-blue-500 hover:bg-blue-100';
            }
        },

        getCategoryBadgeClass(category) {
            switch(category) {
                case 'latihan': return 'bg-emerald-100 text-emerald-800';
                case 'ibadah': return 'bg-blue-100 text-blue-800';
                case 'fellowship': return 'bg-amber-100 text-amber-800';
                case 'pelayanan': return 'bg-purple-100 text-purple-800';
                case 'rapat': return 'bg-pink-100 text-pink-800';
                case 'khusus': return 'bg-cyan-100 text-cyan-800';
                default: return 'bg-blue-100 text-blue-800';
            }
        },

        formatDateIndo(dateStr) {
            if (!dateStr) return '';
            const d = new Date(dateStr);
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            return `${d.getDate()} ${months[d.getMonth()]} ${d.getFullYear()}`;
        },

        formatDateIndoFull(dateStr) {
            if (!dateStr) return '';
            const d = new Date(dateStr);
            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            return `${days[d.getDay()]}, ${d.getDate()} ${months[d.getMonth()]} ${d.getFullYear()}`;
        }
    };
}
</script>


<!-- Ekklesia Friend Bot: robot 3D interaktif (versi animasi baru) -->
<script type="module">
import * as THREE from 'https://cdn.jsdelivr.net/npm/three@0.170.0/build/three.module.js';

const container = document.getElementById('ekklesia-robot');

if (container) {
    try {
        initEkklesiaRobot(container);
    } catch (error) {
        console.warn('Robot 3D tidak dapat ditampilkan:', error);
        const panel = container.closest('.ekklesia-robot-panel');
        if (panel) panel.style.display = 'none';
    }
}

function initEkklesiaRobot(container) {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const message = document.getElementById('robotMessage');
    const greetButton = document.getElementById('robotWaveButton');

    const TAU = Math.PI * 2;
    const clamp = THREE.MathUtils.clamp;
    const lerp = THREE.MathUtils.lerp;
    const damp = (a, b, lambda, dt) => a + (b - a) * (1 - Math.exp(-lambda * dt));
    const bounceOut = (x) => {
        const n1 = 7.5625, d1 = 2.75;
        if (x < 1 / d1) return n1 * x * x;
        if (x < 2 / d1) { x -= 1.5 / d1; return n1 * x * x + 0.75; }
        if (x < 2.5 / d1) { x -= 2.25 / d1; return n1 * x * x + 0.9375; }
        x -= 2.625 / d1; return n1 * x * x + 0.984375;
    };

    // ---------- Scene, kamera, renderer ----------
    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(34, container.clientWidth / Math.max(container.clientHeight, 1), 0.1, 100);
    const camTarget = new THREE.Vector3(0, 0.25, 0);

    const renderer = new THREE.WebGLRenderer({ alpha: true, antialias: true });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.15;
    renderer.setSize(container.clientWidth, container.clientHeight);
    container.appendChild(renderer.domElement);

    scene.add(new THREE.HemisphereLight(0xeaf5ff, 0x38547b, 2.1));
    const keyLight = new THREE.DirectionalLight(0xffffff, 3.0);
    keyLight.position.set(4, 6, 5);
    scene.add(keyLight);
    const blueLight = new THREE.PointLight(0x329cff, 20, 12);
    blueLight.position.set(-3, 2, 3);
    scene.add(blueLight);
    const rimLight = new THREE.PointLight(0x27d9ef, 12, 10);
    rimLight.position.set(3, 0, -3);
    scene.add(rimLight);

    const materials = {
        white: new THREE.MeshStandardMaterial({ color: 0xf4f8ff, roughness: 0.28, metalness: 0.22 }),
        blue: new THREE.MeshStandardMaterial({ color: 0x347bd2, roughness: 0.25, metalness: 0.42 }),
        dark: new THREE.MeshStandardMaterial({ color: 0x102541, roughness: 0.32, metalness: 0.18 }),
        glow: new THREE.MeshStandardMaterial({ color: 0x55c8ff, emissive: 0x168cff, emissiveIntensity: 2.2, roughness: 0.2 }),
        tip: new THREE.MeshStandardMaterial({ color: 0x55c8ff, emissive: 0x168cff, emissiveIntensity: 2.2, roughness: 0.2 }),
        chest: new THREE.MeshStandardMaterial({ color: 0x55c8ff, emissive: 0x168cff, emissiveIntensity: 2.2, roughness: 0.2 }),
        blush: new THREE.MeshStandardMaterial({ color: 0xff7aa8, emissive: 0xff4f86, emissiveIntensity: 0.9, roughness: 0.4, transparent: true, opacity: 0.12, depthWrite: false })
    };

    // ---------- Tekstur kanvas untuk efek ----------
    function makeTexture(size, draw) {
        const canvas = document.createElement('canvas');
        canvas.width = canvas.height = size;
        draw(canvas.getContext('2d'), size);
        const texture = new THREE.CanvasTexture(canvas);
        texture.colorSpace = THREE.SRGBColorSpace;
        return texture;
    }
    const glowTexture = makeTexture(128, (g, s) => {
        const grad = g.createRadialGradient(s / 2, s / 2, 0, s / 2, s / 2, s / 2);
        grad.addColorStop(0, 'rgba(255,255,255,1)');
        grad.addColorStop(0.35, 'rgba(140,215,255,.55)');
        grad.addColorStop(1, 'rgba(140,215,255,0)');
        g.fillStyle = grad;
        g.fillRect(0, 0, s, s);
    });
    const shadowTexture = makeTexture(128, (g, s) => {
        const grad = g.createRadialGradient(s / 2, s / 2, 0, s / 2, s / 2, s / 2);
        grad.addColorStop(0, 'rgba(2,10,32,.65)');
        grad.addColorStop(0.55, 'rgba(2,10,32,.28)');
        grad.addColorStop(1, 'rgba(2,10,32,0)');
        g.fillStyle = grad;
        g.fillRect(0, 0, s, s);
    });
    const heartTexture = makeTexture(128, (g, s) => {
        g.shadowColor = 'rgba(255,90,140,.9)';
        g.shadowBlur = s * 0.1;
        const grad = g.createLinearGradient(0, s * 0.2, 0, s * 0.9);
        grad.addColorStop(0, '#ffa8c6');
        grad.addColorStop(1, '#ff4f86');
        g.fillStyle = grad;
        g.beginPath();
        g.moveTo(s * 0.5, s * 0.84);
        g.bezierCurveTo(s * 0.1, s * 0.56, s * 0.12, s * 0.2, s * 0.5, s * 0.34);
        g.bezierCurveTo(s * 0.88, s * 0.2, s * 0.9, s * 0.56, s * 0.5, s * 0.84);
        g.fill();
    });
    const starTexture = makeTexture(128, (g, s) => {
        g.translate(s / 2, s / 2);
        g.shadowColor = 'rgba(255,255,255,.95)';
        g.shadowBlur = s * 0.1;
        g.fillStyle = '#ffffff';
        g.beginPath();
        for (let i = 0; i < 8; i++) {
            const r = i % 2 === 0 ? s * 0.44 : s * 0.09;
            const a = (i * Math.PI) / 4 - Math.PI / 2;
            g.lineTo(Math.cos(a) * r, Math.sin(a) * r);
        }
        g.closePath();
        g.fill();
    });

    const noteTexture = makeTexture(128, (g, s) => {
        g.shadowColor = 'rgba(255,255,255,.9)';
        g.shadowBlur = s * 0.08;
        g.fillStyle = '#ffffff';
        g.strokeStyle = '#ffffff';
        g.lineWidth = s * 0.07;
        g.lineCap = 'round';
        g.beginPath();
        g.ellipse(s * 0.38, s * 0.76, s * 0.15, s * 0.11, -0.4, 0, TAU);
        g.fill();
        g.beginPath();
        g.moveTo(s * 0.51, s * 0.72);
        g.lineTo(s * 0.51, s * 0.2);
        g.quadraticCurveTo(s * 0.62, s * 0.3, s * 0.78, s * 0.42);
        g.stroke();
    });

    // ---------- Lantai: bayangan, panggung holografik, cincin ----------
    const floorY = -2.12;
    const flatRot = -Math.PI / 2;

    const shadow = new THREE.Mesh(
        new THREE.PlaneGeometry(3.4, 3.4),
        new THREE.MeshBasicMaterial({ map: shadowTexture, transparent: true, depthWrite: false })
    );
    shadow.rotation.x = flatRot;
    shadow.position.y = floorY + 0.005;
    scene.add(shadow);

    const pad = new THREE.Mesh(
        new THREE.PlaneGeometry(5.6, 5.6),
        new THREE.MeshBasicMaterial({ map: glowTexture, color: 0x3aa6ff, transparent: true, opacity: 0.42, depthWrite: false, blending: THREE.AdditiveBlending })
    );
    pad.rotation.x = flatRot;
    pad.position.y = floorY + 0.01;
    scene.add(pad);

    const ringMaterial = (opacity) => new THREE.MeshBasicMaterial({ color: 0x4fd8ff, transparent: true, opacity, side: THREE.DoubleSide, depthWrite: false, blending: THREE.AdditiveBlending });
    const ring = new THREE.Mesh(new THREE.RingGeometry(1.42, 1.47, 96), ringMaterial(0.5));
    ring.rotation.x = flatRot;
    ring.position.y = floorY + 0.02;
    scene.add(ring);
    const orbitArc = new THREE.Mesh(new THREE.RingGeometry(1.9, 1.95, 96, 1, 0, Math.PI * 1.25), ringMaterial(0.35));
    orbitArc.rotation.x = flatRot;
    orbitArc.position.y = floorY + 0.02;
    scene.add(orbitArc);

    // Gelombang kejut saat menyapa / mendarat
    const shocks = [];
    for (let i = 0; i < 3; i++) {
        const mesh = new THREE.Mesh(new THREE.RingGeometry(0.92, 1, 72), ringMaterial(0));
        mesh.rotation.x = flatRot;
        mesh.position.y = floorY + 0.03;
        mesh.visible = false;
        scene.add(mesh);
        shocks.push({ mesh, t: 1, power: 1 });
    }
    function shock(power = 1, color = 0x4fd8ff) {
        const s = shocks.find((item) => item.t >= 1);
        if (!s) return;
        s.t = 0;
        s.power = power;
        s.mesh.material.color.set(color);
        s.mesh.visible = true;
    }

    // ---------- Partikel: hati, bintang, kilau ----------
    const sparkPalette = [0xffffff, 0x8fe3ff, 0xffe38a, 0xff9ec0, 0x9dffcf];
    const noteColors = [0x9be7ff, 0xffe38a, 0xff9ec0, 0xc3a6ff, 0x9dffcf];
    const fx = [];
    for (let i = 0; i < 60; i++) {
        const material = new THREE.SpriteMaterial({ map: starTexture, transparent: true, depthWrite: false, opacity: 0 });
        const sprite = new THREE.Sprite(material);
        sprite.visible = false;
        scene.add(sprite);
        fx.push({ sprite, vel: new THREE.Vector3(), life: 0, max: 1, size: 0.3, spin: 0, grav: 1 });
    }
    function spawnFx(kind, position, o = {}) {
        const p = fx.find((item) => item.life <= 0);
        if (!p) return;
        const material = p.sprite.material;
        material.map = kind === 'heart' ? heartTexture : kind === 'note' ? noteTexture : starTexture;
        if (o.color !== undefined) material.color.set(o.color);
        else if (kind === 'heart') material.color.set(0xffffff);
        else if (kind === 'note') material.color.set(noteColors[Math.floor(Math.random() * noteColors.length)]);
        else material.color.set(sparkPalette[Math.floor(Math.random() * sparkPalette.length)]);
        material.rotation = Math.random() * TAU;
        material.needsUpdate = true;
        p.sprite.position.copy(position);
        p.vel.copy(o.vel || new THREE.Vector3(0, 0.8, 0));
        p.max = p.life = o.life || 1.4;
        p.size = o.size || 0.3;
        p.spin = o.spin || 0;
        p.grav = o.grav === undefined ? 1 : o.grav;
        p.sprite.visible = true;
    }

    const AMB = 46;
    const ambBase = new Float32Array(AMB);
    const ambSeed = [];
    const ambPos = new Float32Array(AMB * 3);
    for (let i = 0; i < AMB; i++) {
        ambBase[i] = (Math.random() - 0.5) * 5.4;
        ambPos[i * 3 + 1] = -2.2 + Math.random() * 5.8;
        ambPos[i * 3 + 2] = (Math.random() - 0.5) * 2.6 - 0.4;
        ambSeed.push({ speed: 0.12 + Math.random() * 0.26, phase: Math.random() * TAU, drift: 0.4 + Math.random() * 0.6 });
    }
    const ambGeometry = new THREE.BufferGeometry();
    ambGeometry.setAttribute('position', new THREE.BufferAttribute(ambPos, 3));
    const ambient = new THREE.Points(ambGeometry, new THREE.PointsMaterial({
        map: glowTexture, color: 0x8fdcff, size: 0.2, transparent: true, opacity: 0.7,
        depthWrite: false, blending: THREE.AdditiveBlending, sizeAttenuation: true
    }));
    ambient.frustumCulled = false;
    scene.add(ambient);

    // Hati besar (pose cinta) dan aura keemasan (berdoa)
    const bigHeart = new THREE.Sprite(new THREE.SpriteMaterial({ map: heartTexture, transparent: true, depthWrite: false, opacity: 0 }));
    bigHeart.visible = false;
    scene.add(bigHeart);
    const aura = new THREE.Sprite(new THREE.SpriteMaterial({ map: glowTexture, color: 0xffd98a, transparent: true, depthWrite: false, opacity: 0, blending: THREE.AdditiveBlending }));
    aura.position.set(0, 0.7, -1.2);
    aura.scale.setScalar(6);
    aura.visible = false;
    scene.add(aura);

    // ---------- Membangun robot ----------
    const robot = new THREE.Group();
    scene.add(robot);
    const bodyGroup = new THREE.Group();
    robot.add(bodyGroup);

    function makeSphere(parent, position, scale, material) {
        const mesh = new THREE.Mesh(new THREE.SphereGeometry(1, 32, 24), material);
        mesh.position.set(...position);
        mesh.scale.set(...scale);
        parent.add(mesh);
        return mesh;
    }

    // Badan dan panel dada
    makeSphere(bodyGroup, [0, 0, 0], [0.72, 0.86, 0.48], materials.white);
    makeSphere(bodyGroup, [0, 0.08, 0.475], [0.48, 0.32, 0.075], materials.blue);
    const chestCore = makeSphere(bodyGroup, [0, 0.08, 0.545], [0.075, 0.075, 0.035], materials.chest);

    const neck = new THREE.Mesh(new THREE.CylinderGeometry(0.19, 0.23, 0.24, 32), materials.blue);
    neck.position.y = 0.88;
    bodyGroup.add(neck);

    // Kepala dan wajah
    const head = new THREE.Group();
    head.position.set(0, 1.48, 0);
    bodyGroup.add(head);
    makeSphere(head, [0, 0, 0], [0.83, 0.69, 0.59], materials.white);
    makeSphere(head, [0, -0.015, 0.49], [0.62, 0.39, 0.105], materials.dark);

    // Mata: mengikuti kursor, berkedip, dan berubah jadi "^ ^" saat senang
    const eyes = [];
    function createEye(x) {
        const eye = new THREE.Group();
        eye.position.set(x, 0.045, 0.59);
        eye.userData.baseX = x;
        head.add(eye);
        makeSphere(eye, [0, 0, 0], [0.105, 0.135, 0.065], materials.glow);
        makeSphere(eye, [-0.03, 0.04, 0.055], [0.027, 0.035, 0.018], materials.white);
        eyes.push(eye);
        return eye;
    }
    createEye(-0.255);
    createEye(0.255);

    const happyEyes = [];
    function createHappyEye(x) {
        const arc = new THREE.Mesh(new THREE.TorusGeometry(0.085, 0.024, 10, 24, Math.PI), materials.glow);
        arc.position.set(x, 0.03, 0.6);
        arc.userData.baseX = x;
        arc.visible = false;
        head.add(arc);
        happyEyes.push(arc);
    }
    createHappyEye(-0.255);
    createHappyEye(0.255);

    // Pipi merona
    const blushL = makeSphere(head, [-0.43, -0.115, 0.572], [0.085, 0.05, 0.02], materials.blush);
    const blushR = makeSphere(head, [0.43, -0.115, 0.572], [0.085, 0.05, 0.02], materials.blush);
    blushL.rotation.y = 0.5;
    blushR.rotation.y = -0.5;

    const smile = new THREE.Mesh(new THREE.TorusGeometry(0.105, 0.018, 10, 28, Math.PI), materials.glow);
    smile.position.set(0, -0.19, 0.605);
    smile.rotation.z = Math.PI;
    head.add(smile);

    // Antena (bergoyang mengikuti gerakan) dan telinga
    const antenna = new THREE.Group();
    antenna.position.set(0, 0.61, 0);
    head.add(antenna);
    const antennaStem = new THREE.Mesh(new THREE.CylinderGeometry(0.025, 0.035, 0.22, 16), materials.blue);
    antennaStem.position.y = 0.11;
    antenna.add(antennaStem);
    const antennaTip = makeSphere(antenna, [0, 0.23, 0], [0.085, 0.085, 0.085], materials.tip);
    makeSphere(head, [-0.83, 0, 0], [0.13, 0.22, 0.19], materials.blue);
    makeSphere(head, [0.83, 0, 0], [0.13, 0.22, 0.19], materials.blue);

    // Lengan dengan bahu dan siku agar bisa melambai
    function createArm(side) {
        const pivot = new THREE.Group();
        pivot.position.set(side * 0.68, 0.55, 0);
        bodyGroup.add(pivot);

        const upperArm = new THREE.Mesh(new THREE.CapsuleGeometry(0.145, 0.38, 8, 16), materials.white);
        upperArm.position.y = -0.24;
        pivot.add(upperArm);

        const elbow = new THREE.Group();
        elbow.position.set(0, -0.51, 0);
        pivot.add(elbow);
        makeSphere(elbow, [0, 0, 0], [0.17, 0.17, 0.17], materials.blue);
        const hand = makeSphere(elbow, [0, -0.18, 0.015], [0.19, 0.21, 0.16], materials.white);
        for (let i = -1; i <= 1; i++) {
            makeSphere(elbow, [i * 0.105, -0.31, 0.045], [0.055, 0.105, 0.065], materials.white);
        }
        return { pivot, elbow, hand };
    }
    const leftArm = createArm(-1);
    const rightArm = createArm(1);

    // Kaki dan sepatu
    function createLeg(x) {
        const leg = new THREE.Group();
        leg.position.set(x, -0.68, 0);
        robot.add(leg);
        const shin = new THREE.Mesh(new THREE.CapsuleGeometry(0.17, 0.43, 8, 16), materials.white);
        shin.position.y = -0.31;
        leg.add(shin);
        makeSphere(leg, [0, -0.63, 0.13], [0.25, 0.15, 0.34], materials.blue);
        return leg;
    }
    const leftLeg = createLeg(-0.32);
    const rightLeg = createLeg(0.32);

    const baseY = -0.48;
    const PRAY = { armX: -0.7, armZ: -0.45, elbowX: -1.5, elbowZ: 0 };
    robot.position.y = baseY;
    robot.scale.setScalar(1.12);

    // ---------- Pesan sapaan (efek mengetik) ----------
    const greetMessages = [
        ['👋', 'Horas! Selamat datang di Naposo Ekklesia!'],
        ['😄', 'Halooo! Senang bertemu denganmu!'],
        ['✨', 'Yuk bertumbuh dalam iman bersama kami!'],
        ['🙌', 'Ayo gabung, banyak kegiatan seru menantimu!'],
        ['💙', 'Tuhan Yesus memberkatimu hari ini!']
    ];
    const moveMessages = {
        dance: ['🕺', 'Yuk goyang! Puji Tuhan dengan sukacita!'],
        pray: ['🙏', 'Mari berdoa sejenak. Tuhan menyertai kita!'],
        flip: ['🤸', 'Hap! Salto untuk Tuhan!'],
        heart: ['💖', 'Kasih Kristus melingkupi kita semua!']
    };

    // Sapaan menyesuaikan jam perangkat; di bulan Desember ditambah ucapan Natal
    const hour = new Date().getHours();
    const salam = hour < 11 ? 'Selamat pagi' : hour < 15 ? 'Selamat siang' : hour < 18 ? 'Selamat sore' : 'Selamat malam';
    greetMessages[0] = [hour < 11 ? '🌅' : hour < 15 ? '☀️' : hour < 18 ? '🌇' : '🌙', 'Horas! ' + salam + ', selamat datang di Naposo Ekklesia!'];
    if (new Date().getMonth() === 11) greetMessages.push(['🎄', 'Selamat Natal! Damai Natal beserta kita semua!']);

    let messageIndex = 0;
    let typeTimer = null;
    let talking = false;

    function say(emoji, text) {
        if (!message) return;
        clearInterval(typeTimer);
        message.classList.remove('is-pop');
        void message.offsetWidth;
        message.classList.add('is-pop');
        message.textContent = '';

        const emojiEl = document.createElement('span');
        emojiEl.className = 'ekklesia-robot-wave-emoji';
        emojiEl.setAttribute('aria-hidden', 'true');
        emojiEl.textContent = emoji;

        const screenReader = document.createElement('span');
        screenReader.className = 'ekklesia-sr-only';
        screenReader.textContent = text;

        const typed = document.createElement('span');
        typed.setAttribute('aria-hidden', 'true');
        const rest = document.createElement('span');
        rest.className = 'ekklesia-robot-rest';
        rest.setAttribute('aria-hidden', 'true');

        const wrap = document.createElement('span');
        wrap.append(screenReader, typed, rest);
        message.append(emojiEl, wrap);

        if (reduceMotion) { typed.textContent = text; return; }
        rest.textContent = text;
        let i = 0;
        talking = true;
        typeTimer = setInterval(() => {
            i++;
            typed.textContent = text.slice(0, i);
            rest.textContent = text.slice(i);
            if (i >= text.length) { clearInterval(typeTimer); talking = false; }
        }, 30);
    }

    // Balon awal langsung memakai salam sesuai jam
    if (!reduceMotion) { say(greetMessages[0][0], greetMessages[0][1]); messageIndex = 1; }

    // ---------- State animasi ----------
    let time = 0;
    let introT = reduceMotion ? 1 : 0;
    let landed = reduceMotion;
    let introGreeted = false;
    let nextAutoGreet = 99999;
    let lastInteract = -10;

    let waveUntil = 0, happyUntil = 0, cheerUntil = 0;
    let waveAmt = 0, happyAmt = 0, cheerAmt = 0;
    let danceUntil = 0, prayUntil = 0, heartUntil = 0;
    let danceAmt = 0, prayAmt = 0, heartAmt = 0;
    let flipT = 1;
    let nextNote = 0, nextDrip = 0, moveIndex = 0;
    let flash = 0;

    let jumpY = 0, jumpVel = 0;
    let sqPos = 0, sqVel = 0;
    let spinOffset = 0, spinTarget = 0;

    let pointerNX = 0, pointerNY = 0, lastPointerTime = -10;
    let glanceX = 0, glanceY = 0, nextGlance = 3;
    let lookX = 0, lookY = 0;
    let buttonHover = false;
    let nextSparkle = 0;

    let dragging = false, dragStartX = 0, dragStartY = 0, lastX = 0, dragMoved = 0;
    let dragRot = 0, dragVel = 0, lastRelease = -10;
    let clickTimes = [];

    const v1 = new THREE.Vector3();
    const baseBlue = new THREE.Color(0x329cff), baseRim = new THREE.Color(0x27d9ef), basePad = new THREE.Color(0x3aa6ff), gold = new THREE.Color(0xffd98a);
    const cyan = new THREE.Color(0x55c8ff), pink = new THREE.Color(0xff8fb8);
    const cyanEmissive = new THREE.Color(0x168cff), pinkEmissive = new THREE.Color(0xff3f86);
    const tmpA = new THREE.Color(), tmpB = new THREE.Color();

    function jump(power) {
        if (jumpY > 0.02) return;
        jumpVel = power;
        sqVel -= 4;
    }

    function burst(count, kinds, spread = 1) {
        head.getWorldPosition(v1);
        for (let i = 0; i < count; i++) {
            const kind = kinds[i % kinds.length];
            const angle = Math.random() * TAU;
            const speed = (1 + Math.random() * 1.6) * spread;
            spawnFx(kind, v1.clone().add(new THREE.Vector3((Math.random() - 0.5) * 0.7, 0.5 + Math.random() * 0.4, 0.5)), {
                vel: new THREE.Vector3(Math.cos(angle) * speed * 0.8, 1.5 + Math.random() * 1.7, Math.sin(angle) * 0.6 + 0.5),
                size: kind === 'heart' ? 0.36 + Math.random() * 0.2 : 0.22 + Math.random() * 0.22,
                life: 1.4 + Math.random() * 0.9,
                grav: 1.5,
                spin: (Math.random() - 0.5) * 4
            });
        }
    }

    function greet(options = {}) {
        const auto = !!options.auto;
        const silent = !!options.silent;
        if (!auto) lastInteract = time;
        nextAutoGreet = time + 15;

        if (!silent) {
            const item = greetMessages[messageIndex % greetMessages.length];
            messageIndex++;
            say(item[0], item[1]);
        }
        if (auto && reduceMotion) return;

        if (!auto) clearMoves();
        waveUntil = time + (auto ? 3.4 : 4.4);
        happyUntil = time + (auto ? 2.6 : 3.6);
        flash = Math.max(flash, auto ? 0.5 : 1);
        if (!auto) {
            jump(3.6);
            shock(1);
            if (!reduceMotion) burst(8, ['heart', 'star', 'heart', 'star']);
        } else {
            shock(0.6);
        }
    }

    function cheer() {
        lastInteract = time;
        nextAutoGreet = time + 15;
        clearMoves();
        say('🎉', 'Wiii! Aku jadi pusing, hehe!');
        cheerUntil = time + 3.2;
        happyUntil = time + 3.8;
        waveUntil = 0;
        flash = 1.6;
        if (!reduceMotion) {
            jump(5.6);
            spinTarget += TAU;
            shock(1.4, 0xff9ec0);
            burst(20, ['star', 'heart', 'star', 'star'], 1.3);
        }
    }

    function clearMoves() {
        waveUntil = danceUntil = prayUntil = heartUntil = cheerUntil = 0;
    }

    function startDance() {
        lastInteract = time; nextAutoGreet = time + 18;
        clearMoves();
        say(moveMessages.dance[0], moveMessages.dance[1]);
        danceUntil = time + 6.5;
        happyUntil = time + 7;
        flash = 1;
        shock(1, 0xffc86b);
    }

    function startPray() {
        lastInteract = time; nextAutoGreet = time + 18;
        clearMoves();
        say(moveMessages.pray[0], moveMessages.pray[1]);
        prayUntil = time + 5.2;
        happyUntil = 0;
        flash = 0.6;
        shock(0.8, 0xffd98a);
    }

    function startFlip() {
        lastInteract = time; nextAutoGreet = time + 15;
        clearMoves();
        say(moveMessages.flip[0], moveMessages.flip[1]);
        happyUntil = time + 3;
        flash = 1.2;
        if (!reduceMotion && jumpY < 0.05) {
            flipT = 0;
            jumpVel = 5.6;
            sqVel -= 5;
            burst(10, ['star', 'star', 'heart'], 1.1);
        }
    }

    function startHeart() {
        lastInteract = time; nextAutoGreet = time + 18;
        clearMoves();
        say(moveMessages.heart[0], moveMessages.heart[1]);
        heartUntil = time + 5;
        happyUntil = time + 5.4;
        flash = 1;
        shock(1, 0xff9ec0);
        if (!reduceMotion) burst(10, ['heart'], 0.9);
    }

    const moveRunners = { wave: () => greet(), dance: startDance, pray: startPray, flip: startFlip, heart: startHeart };
    const moveCycle = ['wave', 'dance', 'pray', 'flip', 'heart'];

    // Pesan dari bagian lain halaman (hitung mundur, ayat harian, FAQ, dll.)
    window.addEventListener('ekklesia:say', (event) => {
        const d = event.detail || {};
        lastInteract = time;
        nextAutoGreet = time + 15;
        say(d.emoji || '💬', d.text || '');
        if (d.mood === 'cheer') {
            cheerUntil = time + 3;
            happyUntil = time + 3.4;
            flash = 1.2;
            if (!reduceMotion) { jump(4.5); burst(12, ['star', 'heart']); }
            return;
        }
        waveUntil = time + 2.4;
        happyUntil = time + 3;
        flash = Math.max(flash, 0.6);
        shock(0.5);
    });
    window.__ekklesiaRobotReady = true;

    function handleClick() {
        const now = performance.now();
        clickTimes = clickTimes.filter((t) => now - t < 1800);
        clickTimes.push(now);
        if (clickTimes.length >= 3) { clickTimes = []; cheer(); return; }
        const name = moveCycle[moveIndex % moveCycle.length];
        moveIndex++;
        moveRunners[name]();
    }

    // ---------- Interaksi ----------
    window.addEventListener('pointermove', (event) => {
        const rect = container.getBoundingClientRect();
        const cx = rect.left + rect.width / 2;
        const cy = rect.top + rect.height * 0.32;
        pointerNX = clamp((event.clientX - cx) / (Math.max(rect.width, 300) * 0.9), -1, 1);
        pointerNY = clamp((event.clientY - cy) / (Math.max(rect.height, 300) * 0.9), -1, 1);
        lastPointerTime = time;
    }, { passive: true });

    container.addEventListener('pointerdown', (event) => {
        dragging = true;
        dragMoved = 0;
        dragStartX = lastX = event.clientX;
        dragStartY = event.clientY;
        dragVel = 0;
        if (container.setPointerCapture) container.setPointerCapture(event.pointerId);
    });
    container.addEventListener('pointermove', (event) => {
        if (!dragging) return;
        const dx = event.clientX - lastX;
        lastX = event.clientX;
        dragMoved = Math.hypot(event.clientX - dragStartX, event.clientY - dragStartY);
        dragRot += dx * 0.011;
        dragVel = dragVel * 0.6 + dx * 0.011 * 60 * 0.4;
    }, { passive: true });
    container.addEventListener('pointerup', () => {
        if (!dragging) return;
        dragging = false;
        lastRelease = time;
        if (dragMoved < 6) { dragVel = 0; handleClick(); }
    });
    const cancelDrag = () => { dragging = false; lastRelease = time; };
    container.addEventListener('pointercancel', cancelDrag);
    container.addEventListener('lostpointercapture', cancelDrag);

    if (greetButton) {
        greetButton.addEventListener('click', () => {
            const now = performance.now();
            clickTimes = clickTimes.filter((t) => now - t < 1800);
            clickTimes.push(now);
            if (clickTimes.length >= 3) { clickTimes = []; cheer(); } else { greet(); }
        });
        greetButton.addEventListener('pointerenter', () => { buttonHover = true; });
        greetButton.addEventListener('pointerleave', () => { buttonHover = false; });
    }

    document.querySelectorAll('[data-robot-move]').forEach((chip) => {
        chip.addEventListener('click', () => {
            const run = moveRunners[chip.getAttribute('data-robot-move')];
            if (run) run();
        });
        chip.addEventListener('pointerenter', () => { buttonHover = true; });
        chip.addEventListener('pointerleave', () => { buttonHover = false; });
    });

    // ---------- Ukuran ----------
    function resizeRobot() {
        const width = container.clientWidth;
        const height = container.clientHeight;
        if (!width || !height) return;
        const aspect = width / height;
        camera.aspect = aspect;
        const distance = 9.8 * Math.max(1, 0.78 / aspect);
        camera.position.set(0, 0.75, distance);
        camera.lookAt(camTarget);
        camera.updateProjectionMatrix();
        renderer.setSize(width, height);
        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    }
    new ResizeObserver(resizeRobot).observe(container);
    resizeRobot();

    // ---------- Update per frame ----------
    function update(dt) {
        time += dt;

        // Masuk: robot jatuh dari atas lalu membal
        if (introT < 1) introT = Math.min(1, introT + dt / 1.3);
        const introY = (1 - bounceOut(introT)) * 3.6;
        if (!landed && introT >= 0.364) { landed = true; sqVel += 7; shock(0.9); }
        if (!introGreeted && introT >= 1) { introGreeted = true; greet({ auto: true, silent: true }); }
        if (introGreeted && !reduceMotion && time > nextAutoGreet && time - lastInteract > 8) greet({ auto: true });

        // Arah pandang
        const pointerActive = time - lastPointerTime < 2.5;
        if (time > nextGlance) {
            glanceX = (Math.random() - 0.5) * 1.4;
            glanceY = (Math.random() - 0.5) * 0.6;
            nextGlance = time + 2.5 + Math.random() * 3.5;
        }
        let targetX = pointerActive ? pointerNX : glanceX;
        let targetY = pointerActive ? pointerNY : glanceY;
        if (buttonHover) { targetX = 0; targetY = 1; }
        lookX = damp(lookX, targetX, 5, dt);
        lookY = damp(lookY, targetY, 5, dt);

        // Mood
        const waving = time < waveUntil, happy = time < happyUntil, cheering = time < cheerUntil;
        waveAmt = damp(waveAmt, waving ? 1 : 0, waving ? 9 : 4, dt);
        happyAmt = damp(happyAmt, happy ? 1 : 0, happy ? 10 : 3, dt);
        cheerAmt = damp(cheerAmt, cheering ? 1 : 0, cheering ? 10 : 4, dt);
        const dancing = time < danceUntil, praying = time < prayUntil, hearting = time < heartUntil;
        danceAmt = damp(danceAmt, dancing ? 1 : 0, dancing ? 8 : 4, dt);
        prayAmt = damp(prayAmt, praying ? 1 : 0, praying ? 5 : 3, dt);
        heartAmt = damp(heartAmt, hearting ? 1 : 0, hearting ? 8 : 4, dt);
        flash = Math.max(0, flash - dt * 2.2);
        const ph = time * 8;
        const sway = Math.sin(ph * 0.5);

        // Lompat + pegas squash & stretch
        if (jumpY > 0 || jumpVel > 0) {
            jumpVel -= 15 * dt;
            jumpY += jumpVel * dt;
            if (jumpY <= 0) {
                if (jumpVel < -1.5) { sqVel += Math.min(9, -jumpVel * 1.4); shock(0.7); }
                jumpY = 0;
                jumpVel = 0;
            }
        }
        sqVel += (-90 * sqPos - 9 * sqVel) * dt;
        sqPos += sqVel * dt;
        bodyGroup.scale.set(1 + 0.09 * sqPos, 1 - 0.13 * sqPos, 1 + 0.09 * sqPos);

        // Putaran (kejutan) dan geser manual dengan inersia
        spinOffset = damp(spinOffset, spinTarget, 3.5, dt);
        if (spinTarget > 0 && spinTarget - spinOffset < 0.02) { spinOffset = 0; spinTarget = 0; }
        if (!dragging) {
            dragRot += dragVel * dt;
            dragVel *= Math.exp(-dt * 3);
            if (time - lastRelease > 2.2 && Math.abs(dragVel) < 0.05) {
                dragRot = damp(dragRot, Math.round(dragRot / TAU) * TAU, 2.2, dt);
            }
        }

        // Badan
        const bob = Math.sin(time * 1.6) * 0.035;
        bodyGroup.position.y = bob + Math.abs(Math.sin(ph)) * 0.1 * danceAmt - prayAmt * 0.03;
        robot.position.y = baseY + jumpY + introY;
        robot.position.x = sway * 0.24 * danceAmt;
        robot.rotation.y = dragRot + spinOffset + Math.sin(ph * 0.25) * 0.32 * danceAmt;
        robot.rotation.z = Math.sin(time * 0.9) * 0.012 + sway * 0.07 * danceAmt;
        bodyGroup.rotation.y = damp(bodyGroup.rotation.y, lookX * 0.14, 4, dt);
        bodyGroup.rotation.z = sway * 0.13 * danceAmt;
        bodyGroup.rotation.x = 0.12 * prayAmt;

        // Salto: berputar penuh ke depan di udara
        if (flipT < 1) {
            flipT = Math.min(1, flipT + dt / 0.82);
            const e = flipT * flipT * (3 - 2 * flipT);
            robot.rotation.x = -TAU * e;
            if (flipT >= 1) robot.rotation.x = 0;
        }

        // Kepala
        head.rotation.y = damp(head.rotation.y, lookX * 0.3, 6, dt);
        const talkNod = talking ? Math.sin(time * 18) * 0.012 : 0;
        head.rotation.x = damp(head.rotation.x, -lookY * 0.12 * (1 - prayAmt) + 0.4 * prayAmt, 5, dt) + talkNod * 0.2 + Math.sin(ph) * 0.07 * danceAmt;
        head.rotation.z = Math.sin(time * 0.7) * 0.02 + Math.sin(time * 8) * 0.05 * happyAmt * (1 - cheerAmt) * (1 - danceAmt) + happyAmt * 0.05 + sway * 0.16 * danceAmt;

        // Antena goyang + lampu ujung berubah warna saat senang
        antenna.rotation.z = damp(antenna.rotation.z, -head.rotation.y * 0.5 + Math.sin(time * 2.1) * 0.07, 8, dt);
        antenna.rotation.x = damp(antenna.rotation.x, clamp(-jumpVel * 0.05, -0.4, 0.4), 8, dt);
        const tipScale = 0.085 * (1 + Math.sin(time * 3) * 0.12 + flash * 0.5 + happyAmt * 0.15);
        antennaTip.scale.setScalar(tipScale);
        materials.tip.color.copy(tmpA.copy(cyan).lerp(pink, happyAmt));
        materials.tip.emissive.copy(tmpB.copy(cyanEmissive).lerp(pinkEmissive, happyAmt));
        materials.tip.emissiveIntensity = 2.2 + Math.sin(time * 3) * 0.8 + flash * 2;

        // Lengan: melambai, girang, berjoget, berdoa, atau membentuk hati
        let rz = lerp(lerp(-0.12 + Math.sin(time * 1.4) * 0.03, 2.25 + Math.sin(time * 5) * 0.05, waveAmt), 2.6 + Math.sin(time * 11) * 0.12, cheerAmt);
        let lz = lerp(Math.sin(time * 1.3) * 0.055 - happyAmt * 0.18, -2.6 - Math.sin(time * 11 + 1) * 0.12, cheerAmt);
        let rex = 0, lex = 0, rx = 0, lx = 0;
        let rez = Math.sin(time * 9) * 0.55 * waveAmt * (1 - cheerAmt) + 0.15 * waveAmt;
        let lez = Math.sin(time * 9) * 0.3 * cheerAmt;

        rz = lerp(rz, 1.6 + sway * 0.9, danceAmt);
        lz = lerp(lz, -(1.6 - sway * 0.9), danceAmt);
        rez = lerp(rez, Math.sin(ph) * 0.45, danceAmt);
        lez = lerp(lez, Math.sin(ph + 1) * 0.45, danceAmt);

        rx = lerp(rx, PRAY.armX, prayAmt); lx = lerp(lx, PRAY.armX, prayAmt);
        rz = lerp(rz, PRAY.armZ, prayAmt); lz = lerp(lz, -PRAY.armZ, prayAmt);
        rex = lerp(rex, PRAY.elbowX, prayAmt); lex = lerp(lex, PRAY.elbowX, prayAmt);
        rez = lerp(rez, PRAY.elbowZ, prayAmt); lez = lerp(lez, -PRAY.elbowZ, prayAmt);

        const heartPulse = Math.sin(time * 6) * 0.04;
        rz = lerp(rz, 2.95 + heartPulse, heartAmt);
        lz = lerp(lz, -2.95 - heartPulse, heartAmt);
        rez = lerp(rez, 0.8, heartAmt);
        lez = lerp(lez, -0.8, heartAmt);

        rightArm.pivot.rotation.set(rx, 0, rz);
        rightArm.elbow.rotation.set(rex, 0, rez);
        leftArm.pivot.rotation.set(lx, 0, lz);
        leftArm.elbow.rotation.set(lex, 0, lez);

        // Kaki: bergoyang halus, menekuk saat di udara
        const air = clamp(jumpY / 0.4, 0, 1);
        leftLeg.rotation.x = Math.sin(time * 1.5) * 0.025 - 0.4 * air + Math.sin(ph) * 0.5 * danceAmt;
        rightLeg.rotation.x = -Math.sin(time * 1.5) * 0.025 + 0.4 * air - Math.sin(ph) * 0.5 * danceAmt;

        // Mata, kedip, senyum, pipi
        const blink = Math.pow(Math.max(0, Math.sin(time * 0.72 + 1.2)), 36);
        const eyeScaleY = (1 - blink * 0.92) * (1 - happyAmt * 0.5) * (1 - prayAmt * 0.88);
        const showHappy = happyAmt > 0.55;
        eyes.forEach((eye) => {
            eye.visible = !showHappy;
            eye.scale.y = eyeScaleY;
            eye.position.x = eye.userData.baseX + lookX * 0.04;
            eye.position.y = 0.045 - lookY * 0.03;
        });
        happyEyes.forEach((arc) => {
            arc.visible = showHappy;
            arc.position.x = arc.userData.baseX + lookX * 0.03;
            arc.position.y = 0.03 - lookY * 0.02;
            arc.scale.setScalar(0.85 + 0.15 * Math.sin(time * 6) * happyAmt + 0.1);
        });
        smile.scale.set(1 + happyAmt * 0.55, 1 + happyAmt * 0.55 + (talking ? Math.sin(time * 26) * 0.3 : 0), 1);
        materials.blush.opacity = 0.1 + Math.max(happyAmt, prayAmt * 0.5) * 0.75 + Math.sin(time * 4) * 0.04 * happyAmt;

        // Detak lampu dada
        const beat = Math.pow(Math.max(0, Math.sin(time * 3.4)), 10);
        chestCore.scale.setScalar(0.075 * (1 + beat * 0.35 + flash * 0.4));
        materials.chest.emissiveIntensity = 2.2 + beat * 2 + flash * 3;

        // Cahaya ikut berkedip saat menyapa
        blueLight.intensity = 20 + flash * 45;
        keyLight.intensity = 3 + flash * 0.8;
        renderer.toneMappingExposure = 1.15 + flash * 0.12;
        blueLight.color.copy(baseBlue).lerp(tmpA.setHSL((time * 0.3) % 1, 0.9, 0.55), danceAmt);
        rimLight.color.copy(baseRim).lerp(tmpB.setHSL(((time * 0.3) + 0.5) % 1, 0.9, 0.55), danceAmt).lerp(gold, prayAmt);
        pad.material.color.copy(basePad).lerp(tmpA.setHSL((time * 0.3 + 0.15) % 1, 0.9, 0.6), danceAmt).lerp(gold, prayAmt);

        // Aura emas (berdoa) dan hati raksasa (pose cinta)
        aura.visible = prayAmt > 0.01;
        aura.material.opacity = prayAmt * (0.5 + Math.sin(time * 2) * 0.1);
        bigHeart.visible = heartAmt > 0.02;
        if (bigHeart.visible) {
            head.getWorldPosition(v1);
            const hs = (3.8 + Math.sin(time * 6) * 0.2) * heartAmt;
            bigHeart.position.set(v1.x, v1.y - 0.2, v1.z - 1.2);
            bigHeart.scale.setScalar(hs);
            bigHeart.material.opacity = Math.min(0.55, heartAmt * 0.8);
        }

        // Lantai
        const airH = clamp(jumpY + introY, 0, 3);
        shadow.scale.setScalar((0.4 + 0.6 * bounceOut(introT)) * (1 - airH * 0.16));
        shadow.material.opacity = 0.95 * (1 - airH * 0.2);
        shadow.position.x = robot.position.x;
        pad.material.opacity = 0.4 + Math.sin(time * 2) * 0.06 + flash * 0.25 + danceAmt * 0.15;
        ring.scale.setScalar(1 + Math.sin(time * 2) * 0.025);
        orbitArc.rotation.z += dt * 0.9;
        shocks.forEach((s) => {
            if (s.t >= 1) return;
            s.t = Math.min(1, s.t + dt / 0.9);
            s.mesh.scale.setScalar(1 + s.t * 2.4 * s.power);
            s.mesh.material.opacity = Math.pow(1 - s.t, 1.5) * 0.7 * Math.min(1, s.power);
            if (s.t >= 1) s.mesh.visible = false;
        });

        // Kilau mengalir dari tangan saat melambai
        if (waveAmt > 0.6 && !reduceMotion && time > nextSparkle) {
            nextSparkle = time + 0.11;
            rightArm.hand.getWorldPosition(v1);
            spawnFx('star', v1, {
                vel: new THREE.Vector3((Math.random() - 0.5) * 0.8, 0.5 + Math.random() * 0.7, (Math.random() - 0.2) * 0.5),
                size: 0.2 + Math.random() * 0.14, life: 0.9 + Math.random() * 0.5, grav: 0.2, spin: (Math.random() - 0.5) * 5
            });
        }

        // Not balok saat berjoget, kilau emas saat berdoa, hati menetes saat pose cinta
        if (!reduceMotion) {
            if (danceAmt > 0.6 && time > nextNote) {
                nextNote = time + 0.26;
                head.getWorldPosition(v1);
                const side = Math.random() < 0.5 ? -1 : 1;
                spawnFx('note', v1.clone().add(new THREE.Vector3(side * (0.9 + Math.random() * 0.5), -0.6 + Math.random() * 1.2, 0.3)), {
                    vel: new THREE.Vector3(side * (0.3 + Math.random() * 0.4), 0.9 + Math.random() * 0.6, 0),
                    size: 0.42 + Math.random() * 0.18, life: 1.8, grav: -0.1, spin: side * 0.8
                });
            }
            if (prayAmt > 0.6 && time > nextDrip) {
                nextDrip = time + 0.22;
                head.getWorldPosition(v1);
                spawnFx('star', v1.clone().add(new THREE.Vector3((Math.random() - 0.5) * 2, -1.6 + Math.random() * 0.4, (Math.random() - 0.5))), {
                    vel: new THREE.Vector3(0, 0.55 + Math.random() * 0.4, 0), size: 0.2 + Math.random() * 0.14, life: 1.8, grav: 0, spin: 1, color: 0xffe9a8
                });
            }
            if (heartAmt > 0.6 && time > nextDrip) {
                nextDrip = time + 0.32;
                head.getWorldPosition(v1);
                spawnFx('heart', v1.clone().add(new THREE.Vector3((Math.random() - 0.5) * 1.2, 0.9, 0.4)), {
                    vel: new THREE.Vector3((Math.random() - 0.5) * 1.4, 1 + Math.random() * 0.8, 0), size: 0.3 + Math.random() * 0.2, life: 1.6, grav: 0.4, spin: (Math.random() - 0.5) * 2
                });
            }
        }

        // Partikel
        fx.forEach((p) => {
            if (p.life <= 0) return;
            p.life -= dt;
            if (p.life <= 0) { p.sprite.visible = false; p.sprite.material.opacity = 0; return; }
            const k = 1 - p.life / p.max;
            p.vel.y -= p.grav * dt;
            p.vel.multiplyScalar(1 - dt * 0.8);
            p.sprite.position.addScaledVector(p.vel, dt);
            p.sprite.material.rotation += p.spin * dt;
            const pop = Math.min(1, k / 0.18);
            const fade = 1 - Math.max(0, (k - 0.55) / 0.45);
            p.sprite.scale.setScalar(p.size * (0.3 + 0.7 * pop) * (0.6 + 0.4 * fade));
            p.sprite.material.opacity = fade * Math.min(1, k * 8);
        });

        if (!reduceMotion) {
            const attr = ambGeometry.attributes.position;
            for (let i = 0; i < AMB; i++) {
                const seed = ambSeed[i];
                let y = attr.array[i * 3 + 1] + seed.speed * dt;
                if (y > 3.6) y = -2.2;
                attr.array[i * 3] = ambBase[i] + Math.sin(time * seed.drift + seed.phase) * 0.25;
                attr.array[i * 3 + 1] = y;
            }
            attr.needsUpdate = true;
        }
    }

    // ---------- Loop (berhenti saat robot tidak terlihat) ----------
    const clock = new THREE.Clock();
    let running = false;
    let rafId = 0;
    function frame() {
        rafId = requestAnimationFrame(frame);
        update(Math.min(clock.getDelta(), 0.05));
        renderer.render(scene, camera);
    }
    function start() {
        if (running) return;
        running = true;
        clock.getDelta();
        rafId = requestAnimationFrame(frame);
    }
    function stop() {
        running = false;
        cancelAnimationFrame(rafId);
    }
    if ('IntersectionObserver' in window) {
        new IntersectionObserver((entries) => {
            if (entries[0].isIntersecting) start(); else stop();
        }, { threshold: 0.05 }).observe(container);
    } else {
        start();
    }

}
</script>

@endpush

@push('scripts')
<script>
/* ===== Pemandu robot: pesan ke robot hero, atau balon di pojok bila robot tidak terlihat ===== */
(function () {
    var hero = document.querySelector('.ekklesia-hero');
    var heroVisible = true, ready = false, queue = [], toast = null, hideT = null, lastTip = 0;

    if (hero && 'IntersectionObserver' in window) {
        new IntersectionObserver(function (e) { heroVisible = e[0].isIntersecting; }, { threshold: 0.25 }).observe(hero);
    }
    setTimeout(function () { ready = true; var last = queue.pop(); queue = []; if (last) emit(last); }, 4500);

    function showToast(d) {
        if (!toast) {
            toast = document.createElement('div');
            toast.className = 'ekklesia-guide';
            toast.setAttribute('role', 'status');
            toast.setAttribute('aria-live', 'polite');
            document.body.appendChild(toast);
        }
        toast.innerHTML = '';
        var ico = document.createElement('span'); ico.className = 'eg-ico'; ico.textContent = d.emoji || '🤖';
        var txt = document.createElement('span'); txt.textContent = d.text || '';
        toast.appendChild(ico); toast.appendChild(txt);
        void toast.offsetWidth;
        toast.classList.add('is-on');
        clearTimeout(hideT);
        hideT = setTimeout(function () { toast.classList.remove('is-on'); }, 5200);
    }
    function emit(d) {
        if (heroVisible && window.__ekklesiaRobotReady) window.dispatchEvent(new CustomEvent('ekklesia:say', { detail: d }));
        else showToast(d);
    }
    function guide(d) { if (!ready) { queue.push(d); return; } emit(d); }
    window.ekklesiaGuide = guide;

    /* Dipanggil tombol (ayat, FAQ): gulir ke robot lalu robot yang bicara */
    window.ekklesiaRobotSay = function (emoji, text) {
        var bot = document.getElementById('ekklesia-robot');
        if (!bot || !window.__ekklesiaRobotReady) { showToast({ emoji: emoji, text: text }); return; }
        if (!heroVisible) bot.scrollIntoView({ behavior: 'smooth', block: 'center' });
        setTimeout(function () {
            window.dispatchEvent(new CustomEvent('ekklesia:say', { detail: { emoji: emoji, text: text } }));
        }, heroVisible ? 0 : 700);
    };

    /* Tips otomatis saat pengunjung tiba di tiap bagian (muncul sebagai balon di pojok) */
    var tips = [
        ['ayat-harian', '📖', 'Ada ayat untuk hari ini. Mau kubacakan?'],
        ['kegiatan-unggulan', '🎬', 'Ini kegiatan unggulan kami. Coba tombol layar penuh!'],
        ['kalender', '📅', 'Yuk lihat kalendernya! Tanggal bertanda punya agenda.'],
        ['program-pelayanan', '🙌', 'Banyak program pelayanan, ada yang cocok untukmu!'],
        ['galeri-momen', '📸', 'Lihat suasana kami. Klik foto untuk memperbesar!'],
        ['faq', '❓', 'Punya pertanyaan? Cek di sini dulu ya.'],
        ['gabung', '💙', 'Siap bergabung? Kami tunggu kamu!']
    ];
    if ('IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (!en.isIntersecting) return;
                var tip = tips.filter(function (t) { return t[0] === en.target.id; })[0];
                io.unobserve(en.target);
                if (!tip || Date.now() - lastTip < 3500) return;
                lastTip = Date.now();
                showToast({ emoji: tip[1], text: tip[2] });
            });
        }, { threshold: 0.45 });
        tips.forEach(function (t) { var el = document.getElementById(t[0]); if (el) io.observe(el); });
    }
})();

/* ===== Hitung mundur ibadah ===== */
(function () {
    var root = document.getElementById('ibadahCountdown');
    if (!root) return;
    var DAY = +root.dataset.day, HOUR = +root.dataset.hour, MIN = +root.dataset.minute;
    var WIB = 7 * 36e5, WEEK = 7 * 864e5, LIVE = 2 * 36e5;   // WIB = UTC+7; ibadah dianggap berlangsung 2 jam
    var row = root.querySelector('#cdBoxes'), live = root.querySelector('#cdLive');
    var el = {};
    ['d', 'h', 'm', 's'].forEach(function (k) { el[k] = root.querySelector('[data-cd="' + k + '"]'); });
    var state = '';
    function pad(n) { return (n < 10 ? '0' : '') + n; }

    function target() {
        var now = Date.now(), w = new Date(now + WIB);
        var add = (DAY - w.getUTCDay() + 7) % 7;
        var t = Date.UTC(w.getUTCFullYear(), w.getUTCMonth(), w.getUTCDate() + add, HOUR, MIN) - WIB;
        if (t <= now) t += WEEK;
        return t;
    }
    function tick() {
        var now = Date.now(), t = target(), diff = t - now;
        var isLive = now < (t - WEEK) + LIVE;
        var next = isLive ? 'live' : (diff <= 36e5 ? 'soon' : 'normal');

        row.classList.toggle('hidden', isLive);
        live.classList.toggle('hidden', !isLive);
        row.classList.toggle('is-soon', next === 'soon');

        if (!isLive) {
            el.d.textContent = Math.floor(diff / 864e5);
            el.h.textContent = pad(Math.floor(diff % 864e5 / 36e5));
            el.m.textContent = pad(Math.floor(diff % 36e5 / 6e4));
            el.s.textContent = pad(Math.floor(diff % 6e4 / 1e3));
        }
        if (next !== state) {
            if (state !== '' || next !== 'normal') {
                if (next === 'soon' && window.ekklesiaGuide) window.ekklesiaGuide({ emoji: '⏰', text: 'Ibadah dimulai kurang dari 1 jam lagi! Yuk bersiap!' });
                if (next === 'live' && window.ekklesiaGuide) window.ekklesiaGuide({ emoji: '🙏', text: 'Ibadah sedang berlangsung. Tuhan memberkati!', mood: 'cheer' });
            }
            state = next;
        }
    }
    tick();
    setInterval(tick, 1000);
})();

/* ===== Ayat harian: robot membacakan ===== */
(function () {
    var btn = document.getElementById('ayatRobotBtn');
    if (!btn) return;
    btn.addEventListener('click', function () {
        window.ekklesiaRobotSay('📖', 'Ayat hari ini, ' + btn.dataset.ref + ': ' + btn.dataset.isi);
    });
})();

/* ===== Testimoni carousel ===== */
(function () {
    var track = document.getElementById('tmTrack');
    if (!track) return;
    var wrap = document.getElementById('tmWrap');
    var dots = [].slice.call(wrap.querySelectorAll('.tm-dot'));
    var n = track.children.length, idx = 0, timer = null, paused = false;
    if (n < 2) return;

    function go(i) {
        idx = (i + n) % n;
        track.scrollTo({ left: idx * track.clientWidth, behavior: 'smooth' });
    }
    function mark() {
        var cur = Math.round(track.scrollLeft / Math.max(track.clientWidth, 1));
        idx = Math.max(0, Math.min(n - 1, cur));
        dots.forEach(function (d, k) { d.classList.toggle('is-active', k === idx); });
    }
    track.addEventListener('scroll', function () { window.requestAnimationFrame(mark); }, { passive: true });
    dots.forEach(function (d) { d.addEventListener('click', function () { go(+d.dataset.i); }); });
    document.getElementById('tmPrev').addEventListener('click', function () { go(idx - 1); });
    document.getElementById('tmNext').addEventListener('click', function () { go(idx + 1); });

    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    ['mouseenter', 'focusin', 'touchstart'].forEach(function (ev) { wrap.addEventListener(ev, function () { paused = true; }, { passive: true }); });
    ['mouseleave', 'focusout', 'touchend'].forEach(function (ev) { wrap.addEventListener(ev, function () { paused = false; }, { passive: true }); });
    window.addEventListener('resize', function () { track.scrollTo({ left: idx * track.clientWidth }); });
    if (!reduce) timer = setInterval(function () { if (!paused && !document.hidden) go(idx + 1); }, 6000);
})();

/* ===== Galeri: komponen Alpine untuk lightbox ===== */
function galeriMomen() {
    return {
        open: false,
        i: 0,
        imgs: @json($galeriImgs),
        show(n) { this.i = n; this.open = true; document.documentElement.style.overflow = 'hidden'; },
        close() { this.open = false; document.documentElement.style.overflow = ''; },
        next() { this.i = (this.i + 1) % this.imgs.length; },
        prev() { this.i = (this.i - 1 + this.imgs.length) % this.imgs.length; }
    };
}

/* ===== Salju Natal (otomatis aktif di bulan Desember, bisa dimatikan) ===== */
(function () {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    var stored = null;
    try { stored = localStorage.getItem('ekklesiaSnow'); } catch (e) {}
    var wantOn = stored !== null ? stored === '1' : (new Date().getMonth() === 11);

    var canvas = null, ctx = null, flakes = [], raf = 0, on = false, t = 0;
    var btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'snow-toggle';
    document.body.appendChild(btn);

    function build() {
        var count = Math.min(120, Math.round(window.innerWidth / 12));
        flakes = [];
        for (var i = 0; i < count; i++) {
            flakes.push({ x: Math.random() * window.innerWidth, y: Math.random() * window.innerHeight, r: 1 + Math.random() * 2.6,
                          vy: 0.4 + Math.random() * 1, vx: (Math.random() - 0.5) * 0.3, ph: Math.random() * 6.28 });
        }
    }
    function resize() {
        if (!canvas) return;
        var dpr = Math.min(window.devicePixelRatio || 1, 2);
        canvas.width = window.innerWidth * dpr;
        canvas.height = window.innerHeight * dpr;
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        build();
    }
    function draw() {
        raf = requestAnimationFrame(draw);
        t += 0.016;
        var w = window.innerWidth, h = window.innerHeight;
        ctx.clearRect(0, 0, w, h);
        ctx.fillStyle = 'rgba(255,255,255,.85)';
        for (var i = 0; i < flakes.length; i++) {
            var f = flakes[i];
            f.y += f.vy;
            f.x += Math.sin(t + f.ph) * 0.4 + f.vx;
            if (f.y > h + 5) { f.y = -5; f.x = Math.random() * w; }
            if (f.x > w + 5) f.x = -5; else if (f.x < -5) f.x = w + 5;
            ctx.beginPath();
            ctx.arc(f.x, f.y, f.r, 0, 6.2832);
            ctx.fill();
        }
    }
    function start() {
        if (!canvas) {
            canvas = document.createElement('canvas');
            canvas.setAttribute('aria-hidden', 'true');
            canvas.style.cssText = 'position:fixed;inset:0;width:100%;height:100%;pointer-events:none;z-index:40';
            document.body.appendChild(canvas);
            ctx = canvas.getContext('2d');
            window.addEventListener('resize', resize);
        }
        resize();
        canvas.style.display = 'block';
        on = true;
        cancelAnimationFrame(raf);
        draw();
        sync();
    }
    function stop() {
        on = false;
        cancelAnimationFrame(raf);
        if (canvas) canvas.style.display = 'none';
        sync();
    }
    function sync() {
        btn.setAttribute('aria-pressed', on ? 'true' : 'false');
        btn.textContent = on ? '❄️ Salju: nyala' : '❄️ Salju: mati';
    }
    btn.addEventListener('click', function () {
        if (on) stop(); else start();
        try { localStorage.setItem('ekklesiaSnow', on ? '1' : '0'); } catch (e) {}
    });
    document.addEventListener('visibilitychange', function () {
        if (!on) return;
        if (document.hidden) cancelAnimationFrame(raf); else draw();
    });

    sync();
    if (wantOn) start();
})();
</script>
@endpush
@endsection