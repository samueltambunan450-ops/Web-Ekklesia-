@extends('layouts.app')

@section('title', 'Agenda & Kegiatan - Naposo Ekklesia HKBP Mahanaim')

@section('content')
<x-navbar />
<div class="h-20"></div>

@php
    // ---------- Ikon (gaya garis, viewBox 24) ----------
    $I = [
        'church'  => 'm18 7 4 2v11a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V9l4-2 M14 22v-4a2 2 0 0 0-2-2v0a2 2 0 0 0-2 2v4 M18 22V5l-6-3-6 3v17 M12 7v5 M10 9h4',
        'music'   => 'M9 18V5l12-2v13 M6 21a3 3 0 1 0 0-6 3 3 0 0 0 0 6z M18 19a3 3 0 1 0 0-6 3 3 0 0 0 0 6z',
        'users'   => 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2 M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z M22 21v-2a4 4 0 0 0-3-3.87 M16 3.13a4 4 0 0 1 0 7.75',
        'heart'   => 'M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7z',
        'clip'    => 'M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2 M9 2h6a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H9a1 1 0 0 1-1-1V3a1 1 0 0 1 1-1z M9 12h6 M9 16h4',
        'spark'   => 'm12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3z M5 3v4 M19 17v4 M3 5h4 M17 19h4',
        'star'    => 'M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z',
        'cal'     => 'M8 2v4 M16 2v4 M3 10h18 M5 4h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z',
        'calplus' => 'M8 2v4 M16 2v4 M21 13V6a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h8 M3 10h18 M19 16v6 M16 19h6',
        'clock'   => 'M12 6v6l4 2 M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20z',
        'pin'     => 'M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0z M12 13a3 3 0 1 0 0-6 3 3 0 0 0 0 6z',
        'search'  => 'M21 21l-4.3-4.3 M11 19a8 8 0 1 0 0-16 8 8 0 0 0 0 16z',
        'arrow'   => 'M5 12h14 M12 5l7 7-7 7',
        'x'       => 'M18 6L6 18 M6 6l12 12',
        'userplus'=> 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2 M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z M19 8v6 M22 11h-6',
        'check'   => 'M20 6L9 17l-5-5',
        'grid'    => 'M3 3h7v7H3z M14 3h7v7h-7z M14 14h7v7h-7z M3 14h7v7H3z',
        'tag'     => 'M12 2H2v10l9.29 9.29a1 1 0 0 0 1.41 0l7.59-7.59a1 1 0 0 0 0-1.41L12 2z M7 7h.01',
        'reset'   => 'M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8 M21 3v5h-5 M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16 M8 16H3v5',
        'down'    => 'M6 9l6 6 6-6',
        'bolt'    => 'M13 2L3 14h9l-1 8 10-12h-9l1-8z',
    ];
    $ico = function ($d, $cls = '') {
        return '<svg class="ag2-i '.$cls.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="'.$d.'"/></svg>';
    };

    // ---------- Warna dan ikon per kategori ----------
    $agCat = [
        'ibadah'     => ['c' => '#3B82F6', 'i' => $I['church']],
        'latihan'    => ['c' => '#10B981', 'i' => $I['music']],
        'fellowship' => ['c' => '#F59E0B', 'i' => $I['users']],
        'pelayanan'  => ['c' => '#F43F5E', 'i' => $I['heart']],
        'rapat'      => ['c' => '#EC4899', 'i' => $I['clip']],
        'khusus'     => ['c' => '#06B6D4', 'i' => $I['spark']],
    ];
    $agDef = ['c' => '#1E6BFF', 'i' => $I['star']];
    $catOf = function ($k) use ($agCat, $agDef) { return $agCat[(string) $k] ?? $agDef; };

    // ---------- Bentuk poster (di-cache 30 hari) ----------
    $agRatio = function ($path) {
        if (!$path) { return 1.0; }
        $calc = function () use ($path) {
            try {
                $s = @getimagesize(\Illuminate\Support\Facades\Storage::disk('public')->path($path));
                return ($s && $s[1] > 0) ? round($s[0] / $s[1], 3) : 1.0;
            } catch (\Throwable $e) { return 1.0; }
        };
        try { return \Illuminate\Support\Facades\Cache::remember('ag_ratio_'.md5($path), 60 * 60 * 24 * 30, $calc); }
        catch (\Throwable $e) { return $calc(); }
    };

    // ---------- Waktu mulai (WIB) untuk hitung mundur ----------
    $agTs = function ($a) {
        try {
            $d = \Illuminate\Support\Carbon::parse($a->date)->format('Y-m-d');
            $h = '00'; $m = '00';
            if (preg_match('/(\d{1,2})[:.](\d{2})/', (string) $a->time, $mt)) { $h = str_pad($mt[1], 2, '0', STR_PAD_LEFT); $m = $mt[2]; }
            return $d.'T'.$h.':'.$m.':00+07:00';
        } catch (\Throwable $e) { return ''; }
    };

    // ---------- Lencana status ----------
    $agStatus = function ($a) {
        $live = in_array($a->status, ['upcoming', 'today'], true);
        return '<span class="ag2-st" data-s="'.e($a->status).'">'.($live ? '<i class="ag2-pulse"></i>' : '').e($a->status_label).'</span>';
    };

    // ---------- Angka ringkasan di hero ----------
    $agStats = [
        ['label' => 'Total kegiatan', 'value' => (int) $totalActivities, 'c' => '#22D3EE', 'i' => $I['cal']],
        ['label' => 'Akan datang',    'value' => (int) $upcomingCount,   'c' => '#34D399', 'i' => $I['clock']],
        ['label' => 'Terlaksana',     'value' => (int) $pastCount,       'c' => '#FCD34D', 'i' => $I['check']],
        ['label' => 'Kategori',       'value' => (int) count($categories), 'c' => '#C4B5FD', 'i' => $I['tag']],
    ];
    $agI = 0;
@endphp

<script>document.documentElement.classList.add('ag2-js');</script>

<div class="ag2" id="ag2">
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap');

    .ag2 { --b: #1E6BFF; --cy: #22D3EE; --n: #0B2A5B; --d: #06163a; --ink: #0f1b3d; --mut: #5b6b8a; --line: #e3e9f5; --bg: #f3f6fc;
           font-family: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif; color: var(--ink);
           -webkit-font-smoothing: antialiased; text-rendering: optimizeLegibility; }
    .ag2, .ag2 * { box-sizing: border-box; }
    .ag2 [x-cloak] { display: none !important; }
    .ag2 a { text-decoration: none; }
    .ag2-i { width: 1.1em; height: 1.1em; flex: none; }
    .ag2 :is(a, button, input):focus-visible { outline: 3px solid var(--cy); outline-offset: 3px; }

    /* ======================= HERO ======================= */
    .ag2-hero { position: relative; isolation: isolate; overflow: hidden; text-align: center; color: #fff;
                padding: clamp(3.6rem, 8vw, 6.5rem) 1rem clamp(8rem, 14vw, 11rem);
                background: radial-gradient(120% 90% at 50% 0%, #0f3a8f 0%, #0B2559 40%, #06122b 100%); }
    .ag2-aurora { position: absolute; inset: -35%; z-index: -3; opacity: .45; filter: blur(70px); pointer-events: none;
                  background: conic-gradient(from 0deg, rgba(34, 211, 238, .6), rgba(30, 107, 255, 0) 25%, rgba(124, 58, 237, .5) 50%, rgba(30, 107, 255, 0) 75%, rgba(34, 211, 238, .6));
                  animation: ag2Spin 50s linear infinite; }
    .ag2-dots { position: absolute; inset: 0; z-index: -2; pointer-events: none;
                background-image: radial-gradient(rgba(255, 255, 255, .22) 1px, transparent 1px); background-size: 26px 26px;
                -webkit-mask-image: radial-gradient(75% 70% at 50% 35%, #000 25%, transparent 100%); mask-image: radial-gradient(75% 70% at 50% 35%, #000 25%, transparent 100%); }
    .ag2-ring { position: absolute; left: 50%; top: 40%; z-index: -2; border-radius: 9999px; pointer-events: none;
                border: 1px dashed rgba(255, 255, 255, .14); width: min(46rem, 130vw); height: min(46rem, 130vw);
                transform: translate(-50%, -50%); animation: ag2SpinC 90s linear infinite; }
    .ag2-ring.b { width: min(70rem, 190vw); height: min(70rem, 190vw); border-style: solid; border-color: rgba(255, 255, 255, .06); animation-direction: reverse; }

    .ag2-ft { position: absolute; z-index: 0; pointer-events: none; display: none; transition: transform .7s cubic-bezier(.22, .8, .25, 1);
              transform: translate3d(calc(var(--px, 0) * var(--k, 20) * 1px), calc(var(--py, 0) * var(--k, 20) * 1px), 0); }
    .ag2-ftin { --c: #22D3EE; display: grid; place-items: center; width: 3.4rem; height: 3.4rem; border-radius: 1.1rem; color: var(--c);
                background: rgba(255, 255, 255, .09); border: 1px solid rgba(255, 255, 255, .2);
                -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px); box-shadow: 0 18px 36px -16px rgba(0, 0, 0, .6);
                animation: ag2Float 7s ease-in-out infinite alternate; animation-delay: var(--dl, 0s); }
    .ag2-ftin .ag2-i { width: 1.5rem; height: 1.5rem; }
    @media (min-width: 760px) { .ag2-ft { display: block; } }

    .ag2-eyebrow { position: relative; overflow: hidden; display: inline-flex; align-items: center; gap: .6rem; padding: .6rem 1.2rem; border-radius: 9999px;
                   font-size: .76rem; font-weight: 800; letter-spacing: .13em; text-transform: uppercase; color: var(--cy);
                   background: rgba(255, 255, 255, .09); border: 1px solid rgba(255, 255, 255, .22);
                   -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px); opacity: 0; animation: ag2Up .8s cubic-bezier(.22, .8, .25, 1) .1s forwards; }
    .ag2-eyebrow::after { content: ""; position: absolute; top: 0; bottom: 0; left: -60%; width: 40%; transform: skewX(-20deg);
                          background: linear-gradient(105deg, transparent, rgba(255, 255, 255, .45), transparent); animation: ag2Shine 4.5s ease-in-out 1.2s infinite; }
    .ag2-dot { position: relative; width: .6rem; height: .6rem; border-radius: 9999px; background: var(--cy); }
    .ag2-dot::before { content: ""; position: absolute; inset: 0; border-radius: inherit; background: var(--cy); animation: ag2Ping 1.8s cubic-bezier(0, 0, .2, 1) infinite; }

    .ag2-title { margin: 1.5rem auto 0; max-width: 60rem; font-weight: 800; letter-spacing: -.025em; line-height: 1.04; font-size: clamp(2.4rem, 8.6vw, 5.6rem); perspective: 900px; }
    .ag2-line { display: block; }
    .ag2-w { display: inline-block; white-space: nowrap; }
    .ag2-l { display: inline-block; opacity: 0; will-change: transform, opacity; transform-origin: 50% 100%;
             animation: ag2Letter .85s cubic-bezier(.2, .9, .25, 1.15) both; animation-delay: calc(var(--i) * 50ms + 280ms); }
    .ag2-l.a { color: #fff; text-shadow: 0 8px 34px rgba(34, 211, 238, .35); }
    .ag2-l.b { color: transparent; -webkit-background-clip: text; background-clip: text; background-size: 300% 100%;
               background-image: linear-gradient(100deg, #22D3EE 0%, #93c5fd 25%, #ffffff 50%, #93c5fd 75%, #22D3EE 100%);
               animation: ag2Letter .85s cubic-bezier(.2, .9, .25, 1.15) both, ag2Wave 4.6s linear infinite;
               animation-delay: calc(var(--i) * 50ms + 280ms), calc(var(--i) * -150ms); }
    .ag2-uline { display: block; width: 0; height: 5px; margin: 1.3rem auto 0; border-radius: 9999px; box-shadow: 0 0 18px rgba(34, 211, 238, .8);
                 background: linear-gradient(90deg, transparent, var(--cy), var(--b), transparent); animation: ag2Line 1.1s cubic-bezier(.22, .8, .25, 1) 1.2s forwards; }
    .ag2-sub { max-width: 40rem; margin: 1.4rem auto 0; font-size: clamp(1rem, 2.1vw, 1.25rem); line-height: 1.65; color: rgba(226, 232, 240, .95);
               opacity: 0; animation: ag2Up .9s cubic-bezier(.22, .8, .25, 1) 1.3s forwards; }
    .ag2-sub b { color: #fff; font-weight: 700; }

    .ag2-heroact { display: flex; flex-wrap: wrap; justify-content: center; gap: .8rem; margin-top: 2rem; opacity: 0; animation: ag2Up .9s cubic-bezier(.22, .8, .25, 1) 1.45s forwards; }
    .ag2-btn { position: relative; overflow: hidden; display: inline-flex; align-items: center; justify-content: center; gap: .6rem; min-height: 3rem; padding: .85rem 1.6rem;
               border: 0; border-radius: 9999px; cursor: pointer; font: inherit; font-weight: 800; font-size: .95rem; color: #06163a;
               background: linear-gradient(110deg, #22D3EE, #6fb1ff, #22D3EE); background-size: 200% 100%; animation: ag2Slide 5s ease-in-out infinite alternate;
               box-shadow: 0 14px 28px -12px rgba(34, 211, 238, .75); transition: transform .3s, box-shadow .3s; }
    .ag2-btn::after { content: ""; position: absolute; top: 0; bottom: 0; left: -60%; width: 40%; transform: skewX(-20deg);
                      background: linear-gradient(105deg, transparent, rgba(255, 255, 255, .6), transparent); animation: ag2Shine 4.5s ease-in-out infinite; }
    .ag2-btn:hover { transform: translateY(-3px) scale(1.03); box-shadow: 0 20px 34px -12px rgba(34, 211, 238, .9); }
    .ag2-btn.ghost { color: #fff; background: rgba(255, 255, 255, .1); border: 1px solid rgba(255, 255, 255, .28); animation: none; box-shadow: none;
                     -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); }
    .ag2-btn.ghost::after { display: none; }
    .ag2-btn.ghost:hover { background: rgba(255, 255, 255, .2); }
    .ag2-btn .ag2-i { transition: transform .3s; }
    .ag2-btn:hover .ag2-i { transform: translateY(2px); }

    .ag2-stats { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); max-width: 56rem; margin: 2.8rem auto 0; overflow: hidden; border-radius: 1.6rem;
                 background: rgba(255, 255, 255, .06); border: 1px solid rgba(255, 255, 255, .16); gap: 1px;
                 -webkit-backdrop-filter: blur(14px); backdrop-filter: blur(14px); box-shadow: 0 30px 60px -30px rgba(0, 0, 0, .7);
                 opacity: 0; animation: ag2Up .9s cubic-bezier(.22, .8, .25, 1) 1.6s forwards; }
    @media (min-width: 700px) { .ag2-stats { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
    .ag2-stat { position: relative; padding: 1.3rem .8rem 1.1rem; background: rgba(6, 22, 58, .55); transition: background .3s; }
    .ag2-stat:hover { background: rgba(30, 107, 255, .22); }
    .ag2-stat .ic { display: grid; place-items: center; width: 2.5rem; height: 2.5rem; margin: 0 auto; border-radius: .9rem; color: var(--c);
                    background: color-mix(in srgb, var(--c) 16%, transparent); }
    .ag2-stat .ic .ag2-i { width: 1.2rem; height: 1.2rem; }
    .ag2-stat .num { margin-top: .7rem; font-weight: 800; line-height: 1; font-size: clamp(2rem, 5vw, 2.9rem); font-variant-numeric: tabular-nums; color: #fff; }
    .ag2-stat .lab { margin-top: .4rem; font-size: .8rem; font-weight: 600; color: rgba(203, 213, 225, .95); }

    .ag2-wave { position: absolute; left: 0; right: 0; bottom: -1px; height: clamp(3rem, 8vw, 6.5rem); pointer-events: none; }
    .ag2-wave svg { display: block; width: 100%; height: 100%; }

    /* ======================= UTAMA ======================= */
    .ag2-main { background: var(--bg); padding: 0 1rem 5rem; }
    .ag2-wrap { max-width: 80rem; margin: 0 auto; }
    #agenda { scroll-margin-top: 6rem; }

    .ag2-js .ag2-rv { opacity: 0; }
    .ag2-js .ag2-rv.is-in { opacity: 1; animation: ag2Rise .8s cubic-bezier(.22, .8, .25, 1) backwards; animation-delay: calc(var(--i, 0) * 70ms); }

    /* ---- Sorotan acara ---- */
    .ag2-feat { --fc: #1E6BFF; position: relative; z-index: 2; margin-top: calc(-1 * clamp(3rem, 7vw, 5.5rem)); overflow: hidden; border-radius: 2rem; color: #fff;
                display: grid; grid-template-columns: minmax(0, 1fr); border: 1px solid rgba(255, 255, 255, .14);
                background: radial-gradient(120% 140% at 0% 0%, #164fa8 0%, #0B2A5B 55%, #06163a 100%); box-shadow: 0 40px 80px -30px rgba(11, 42, 91, .75); }
    .ag2-feat::before { content: ""; position: absolute; width: 30rem; height: 30rem; right: -9rem; bottom: -12rem; border-radius: 9999px; pointer-events: none;
                        background: var(--fc); opacity: .22; filter: blur(80px); }
    @media (min-width: 900px) { .ag2-feat { grid-template-columns: minmax(0, 5fr) minmax(0, 7fr); } }
    .ag2-fp { position: relative; align-self: center; margin: 1rem; border-radius: 1.4rem; overflow: hidden; background: #0a1f4d; aspect-ratio: 4 / 5; max-height: 34rem;
              box-shadow: 0 30px 50px -24px rgba(0, 0, 0, .7); border: 1px solid rgba(255, 255, 255, .14); }
    @media (min-width: 900px) { .ag2-fp { margin: 1.4rem; } }
    .ag2-fp .bg, .ag2-media .bg { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; filter: blur(26px) brightness(.55) saturate(1.2); transform: scale(1.3); }
    .ag2-fp .img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: contain; padding: .7rem; filter: drop-shadow(0 18px 28px rgba(0, 0, 0, .5)); }
    .ag2-fp .none { position: absolute; inset: 0; display: grid; place-items: center; color: #fff; background: linear-gradient(135deg, #0A2558, #164FA0); }
    .ag2-fp .none .ag2-i { width: 3.4rem; height: 3.4rem; opacity: .85; }
    .ag2-fp .tl, .ag2-fp .tr { position: absolute; top: .8rem; z-index: 2; }
    .ag2-fp .tl { left: .8rem; } .ag2-fp .tr { right: .8rem; }

    .ag2-fi { position: relative; z-index: 1; display: flex; flex-direction: column; justify-content: center; gap: 1.1rem; min-width: 0; padding: 1.3rem 1.4rem 1.7rem; }
    @media (min-width: 900px) { .ag2-fi { padding: clamp(1.6rem, 3vw, 3rem) clamp(1.6rem, 3vw, 3rem) clamp(1.6rem, 3vw, 3rem) .6rem; } }
    .ag2-tagrow { display: flex; flex-wrap: wrap; align-items: center; gap: .6rem; }
    .ag2-star { display: inline-flex; align-items: center; gap: .45rem; padding: .45rem .95rem; border-radius: 9999px; font-size: .74rem; font-weight: 800; letter-spacing: .08em; text-transform: uppercase;
                color: #06163a; background: linear-gradient(90deg, #22D3EE, #93c5fd); box-shadow: 0 8px 18px -8px rgba(34, 211, 238, .8); }
    .ag2-ftitle { margin: 0; font-weight: 800; letter-spacing: -.02em; line-height: 1.1; text-wrap: balance; overflow-wrap: anywhere; font-size: clamp(1.7rem, 3.8vw, 3rem); }
    .ag2-ftitle a { color: #fff; transition: color .25s; } .ag2-ftitle a:hover { color: var(--cy); }
    .ag2-chips2 { display: flex; flex-wrap: wrap; gap: .6rem; }
    .ag2-mchip { display: inline-flex; align-items: center; gap: .55rem; min-width: 0; max-width: 100%; padding: .6rem .95rem; border-radius: .95rem; font-size: .88rem; font-weight: 600;
                 color: #e6edfa; background: rgba(255, 255, 255, .09); border: 1px solid rgba(255, 255, 255, .13); }
    .ag2-mchip .ag2-i { color: var(--cy); }
    .ag2-mchip span { min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .ag2-fdesc { margin: 0; color: rgba(214, 224, 242, .92); line-height: 1.65; font-size: .98rem; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }

    .ag2-cd { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: .6rem; max-width: 27rem; }
    .ag2-cd .u { padding: .75rem .3rem .6rem; text-align: center; border-radius: 1rem; background: rgba(255, 255, 255, .09); border: 1px solid rgba(255, 255, 255, .14); }
    .ag2-cd b { display: block; font-size: clamp(1.4rem, 4vw, 2rem); font-weight: 800; line-height: 1; font-variant-numeric: tabular-nums; color: #fff; }
    .ag2-cd small { display: block; margin-top: .35rem; font-size: .66rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: var(--cy); }
    .ag2-live { display: none; align-items: center; gap: .6rem; width: max-content; max-width: 100%; padding: .7rem 1.1rem; border-radius: 9999px; font-weight: 800; font-size: .9rem;
                color: #06163a; background: linear-gradient(90deg, #34D399, #22D3EE); }
    .ag2-cdwrap.is-live .ag2-cd { display: none; } .ag2-cdwrap.is-live .ag2-live { display: inline-flex; }

    .ag2-actions { display: flex; flex-wrap: wrap; gap: .75rem; padding-top: .4rem; }
    .ag2-actions .ag2-btn { flex: 1 1 11rem; }
    @media (min-width: 640px) { .ag2-actions .ag2-btn { flex: 0 0 auto; } }

    /* ---- Lencana status & kategori ---- */
    .ag2-st { display: inline-flex; align-items: center; gap: .45rem; padding: .4rem .85rem; border-radius: 9999px; font-size: .74rem; font-weight: 800; color: #fff;
              background: rgba(15, 23, 42, .62); border: 1px solid rgba(255, 255, 255, .25); -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); }
    .ag2-st[data-s="upcoming"] { background: rgba(5, 150, 105, .82); }
    .ag2-st[data-s="today"] { background: rgba(8, 145, 178, .88); }
    .ag2-st[data-s="past"] { background: rgba(51, 65, 85, .8); }
    .ag2-pulse { position: relative; width: .5rem; height: .5rem; border-radius: 9999px; background: #fff; }
    .ag2-pulse::before { content: ""; position: absolute; inset: 0; border-radius: inherit; background: #fff; animation: ag2Ping 1.8s cubic-bezier(0, 0, .2, 1) infinite; }
    .ag2-cat { --c: #1E6BFF; display: inline-flex; align-items: center; gap: .45rem; padding: .4rem .85rem .4rem .45rem; border-radius: 9999px; font-size: .74rem; font-weight: 800; color: #fff;
               background: rgba(15, 23, 42, .62); border: 1px solid rgba(255, 255, 255, .25); -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); }
    .ag2-cat .d { display: grid; place-items: center; width: 1.5rem; height: 1.5rem; border-radius: 9999px; background: var(--c); color: #fff; }
    .ag2-cat .d .ag2-i { width: .85rem; height: .85rem; }

    /* ---- Filter ---- */
    .ag2-filter { margin-top: 1.8rem; padding: clamp(1rem, 2.4vw, 1.6rem); border-radius: 1.7rem; background: #fff; border: 1px solid var(--line); box-shadow: 0 20px 44px -28px rgba(11, 42, 91, .4); }
    .ag2-frow { display: flex; flex-direction: column; gap: .9rem; }
    @media (min-width: 900px) { .ag2-frow { flex-direction: row; align-items: center; justify-content: space-between; } }
    .ag2-search { position: relative; flex: 1 1 auto; max-width: 30rem; }
    @media (max-width: 899px) { .ag2-search { max-width: none; } }
    .ag2-search .si { position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: #94a3b8; pointer-events: none; }
    .ag2-search input { width: 100%; min-height: 3rem; padding: .8rem 2.9rem; border: 1.5px solid var(--line); border-radius: 1rem; background: #f7f9fd; font: inherit; font-weight: 600; font-size: .92rem; color: var(--ink); transition: border-color .25s, background .25s, box-shadow .25s; }
    .ag2-search input::placeholder { color: #94a3b8; font-weight: 500; }
    .ag2-search input:focus { outline: 0; background: #fff; border-color: var(--b); box-shadow: 0 0 0 4px rgba(30, 107, 255, .12); }
    .ag2-search .cl { position: absolute; right: .55rem; top: 50%; transform: translateY(-50%); display: grid; place-items: center; width: 2rem; height: 2rem; border: 0; border-radius: 9999px; background: #eef2fa; color: #64748b; cursor: pointer; }
    .ag2-search .cl:hover { background: #dfe7f6; color: var(--n); }

    .ag2-seg { position: relative; display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); padding: 4px; border-radius: 1.1rem; background: #eef2fa; width: 100%; }
    @media (min-width: 900px) { .ag2-seg { width: 22rem; } }
    .ag2-seg .th { position: absolute; top: 4px; bottom: 4px; left: 4px; width: calc((100% - 8px) / 3); border-radius: .85rem; display: block;
                   background: linear-gradient(120deg, var(--b), #4f8dff); box-shadow: 0 10px 20px -10px rgba(30, 107, 255, .8);
                   transform: translateX(calc(var(--k, 0) * 100%)); transition: transform .45s cubic-bezier(.22, .9, .3, 1.1); }
    .ag2-seg button { position: relative; z-index: 1; min-height: 2.6rem; padding: .5rem .4rem; border: 0; background: transparent; cursor: pointer; font: inherit; font-weight: 800; font-size: .84rem; color: #5b6b8a; transition: color .25s; }
    .ag2-seg button.on { color: #fff; }

    .ag2-chips { display: flex; gap: .55rem; overflow-x: auto; margin-top: 1.1rem; padding: .35rem .1rem .5rem; scrollbar-width: none;
                 -webkit-mask-image: linear-gradient(90deg, #000 calc(100% - 2rem), transparent); mask-image: linear-gradient(90deg, #000 calc(100% - 2rem), transparent); }
    .ag2-chips::-webkit-scrollbar { display: none; }
    @media (min-width: 1100px) { .ag2-chips { flex-wrap: wrap; overflow: visible; -webkit-mask-image: none; mask-image: none; } }
    .ag2-chip { --c: #1E6BFF; flex: none; display: inline-flex; align-items: center; gap: .55rem; min-height: 2.7rem; padding: .5rem .9rem; border-radius: 9999px; cursor: pointer;
                border: 1.5px solid var(--line); background: #fff; font: inherit; font-weight: 700; font-size: .86rem; color: var(--ink); white-space: nowrap;
                transition: transform .25s, border-color .25s, background .25s, color .25s, box-shadow .25s; }
    .ag2-chip .ic { color: var(--c); display: grid; place-items: center; transition: color .25s; }
    .ag2-chip .n { min-width: 1.5rem; padding: .1rem .45rem; border-radius: 9999px; text-align: center; font-size: .72rem; font-weight: 800; background: #eef2fa; color: #64748b; transition: background .25s, color .25s; }
    .ag2-chip:hover { transform: translateY(-2px); border-color: var(--c); }
    .ag2-chip.on { background: var(--c); border-color: var(--c); color: #fff; box-shadow: 0 12px 22px -12px var(--c); }
    .ag2-chip.on .ic { color: #fff; } .ag2-chip.on .n { background: rgba(255, 255, 255, .26); color: #fff; }

    .ag2-res { display: flex; align-items: center; justify-content: space-between; gap: 1rem; margin-top: .9rem; padding-top: 1rem; border-top: 1px dashed var(--line); font-size: .9rem; font-weight: 600; color: var(--mut); }
    .ag2-res strong { font-size: 1.05rem; font-weight: 800; color: var(--n); }
    .ag2-reset { display: inline-flex; align-items: center; gap: .4rem; border: 0; background: none; cursor: pointer; font: inherit; font-weight: 800; font-size: .88rem; color: var(--b); }
    .ag2-reset:hover { color: var(--n); } .ag2-reset:hover .ag2-i { transform: rotate(-180deg); } .ag2-reset .ag2-i { transition: transform .5s; }

    /* ---- Kartu kegiatan ---- */
    .ag2-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 19.5rem), 1fr)); gap: 1.4rem; margin-top: 1.6rem; }
    @media (min-width: 640px) { .ag2-grid { gap: 1.7rem; } }
    .ag2-cell { min-width: 0; }
    .ag2-enter { transition: opacity .4s ease, transform .5s cubic-bezier(.22, .8, .25, 1); }
    .ag2-enter-start { opacity: 0; transform: translateY(16px) scale(.96); }
    .ag2-enter-end { opacity: 1; transform: none; }

    .ag2-card { --c: #3B82F6; position: relative; display: flex; flex-direction: column; height: 100%; overflow: hidden; border-radius: 1.6rem; background: #fff; border: 1px solid var(--line);
                box-shadow: 0 16px 36px -26px rgba(11, 42, 91, .5); transition: transform .35s cubic-bezier(.22, .8, .25, 1), box-shadow .35s; }
    .ag2-card::before { content: ""; position: absolute; left: 0; right: 0; top: 0; height: 4px; z-index: 3; background: var(--c); background: linear-gradient(90deg, var(--c), color-mix(in srgb, var(--c) 35%, #fff)); }
    .ag2-card[data-s="past"]::before { background: #94a3b8; }
    .ag2-card::after { content: ""; position: absolute; inset: 0; border-radius: inherit; pointer-events: none; opacity: 0; transition: opacity .3s;
                       background: radial-gradient(18rem circle at var(--mx, 50%) var(--my, 50%), rgba(30, 107, 255, .1), transparent 60%); }
    @media (hover: hover) {
        .ag2-card:hover { transform: translateY(-7px); box-shadow: 0 30px 50px -26px var(--c); }
        .ag2-card:hover::after { opacity: 1; }
        .ag2-card:hover .ag2-media .img { transform: scale(1.06); }
        .ag2-card:hover .ag2-go .ag2-i { transform: translateX(4px); }
    }

    .ag2-media { position: relative; overflow: hidden; aspect-ratio: 4 / 3; background: #0a1f4d; }
    .ag2-media .img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; transition: transform .8s cubic-bezier(.22, .8, .25, 1); }
    .ag2-card[data-o="portrait"] .ag2-media .img { object-fit: contain; padding: .6rem; filter: drop-shadow(0 12px 18px rgba(0, 0, 0, .45)); }
    .ag2-card[data-s="past"] .ag2-media .img { filter: grayscale(.6) brightness(.92); }
    .ag2-media::after { content: ""; position: absolute; inset: 0; background: linear-gradient(to top, rgba(6, 22, 58, .6), transparent 45%); pointer-events: none; }
    .ag2-media .none { position: absolute; inset: 0; display: grid; place-items: center; color: #fff; background: linear-gradient(135deg, #0A2558, #164FA0); }
    .ag2-media .none .ag2-i { width: 3rem; height: 3rem; opacity: .85; }
    .ag2-media .tl, .ag2-media .tr, .ag2-media .bl { position: absolute; z-index: 2; }
    .ag2-media .tl { left: .8rem; top: 1rem; } .ag2-media .tr { right: .8rem; top: 1rem; } .ag2-media .bl { left: .8rem; bottom: .8rem; }
    .ag2-hot { display: inline-flex; align-items: center; gap: .4rem; padding: .4rem .8rem; border-radius: 9999px; font-size: .72rem; font-weight: 800; color: #fff;
               background: linear-gradient(90deg, #10B981, #0d9488); box-shadow: 0 8px 16px -8px rgba(16, 185, 129, .8); }

    .ag2-body { display: flex; flex: 1; flex-direction: column; padding: 1.3rem 1.3rem 1.1rem; }
    .ag2-head { display: flex; align-items: flex-start; gap: .9rem; }
    .ag2-date { flex: none; display: flex; flex-direction: column; align-items: center; justify-content: center; width: 3.5rem; height: 3.8rem; border-radius: 1.05rem; color: #fff; line-height: 1;
                background: var(--c); background: linear-gradient(160deg, var(--c), color-mix(in srgb, var(--c) 55%, #06163a)); box-shadow: 0 12px 22px -12px var(--c); }
    .ag2-card[data-s="past"] .ag2-date { background: linear-gradient(160deg, #94a3b8, #64748b); box-shadow: none; }
    .ag2-date small { font-size: .62rem; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; opacity: .9; }
    .ag2-date b { margin-top: .25rem; font-size: 1.5rem; font-weight: 800; }
    .ag2-ctitle { margin: 0; min-width: 0; font-size: 1.12rem; font-weight: 800; line-height: 1.28; letter-spacing: -.01em; color: var(--ink); overflow-wrap: anywhere;
                  display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .ag2-ctitle a { color: inherit; transition: color .25s; }
    .ag2-ctitle a::after { content: ""; position: absolute; inset: 0; z-index: 1; }
    .ag2-card:hover .ag2-ctitle a { color: var(--c); }

    .ag2-ml { list-style: none; margin: 1rem 0 0; padding: 0; display: grid; gap: .55rem; }
    .ag2-ml li { display: flex; align-items: center; gap: .65rem; min-width: 0; font-size: .88rem; font-weight: 600; color: var(--mut); }
    .ag2-ml .ic { flex: none; display: grid; place-items: center; width: 1.9rem; height: 1.9rem; border-radius: .6rem; color: var(--c); background: color-mix(in srgb, var(--c) 12%, #fff); }
    .ag2-ml .ic .ag2-i { width: .95rem; height: .95rem; }
    .ag2-ml span { min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .ag2-cdesc { margin: .9rem 0 0; font-size: .88rem; line-height: 1.6; color: #64748b; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }

    .ag2-reg { margin-top: 1rem; padding: .8rem .9rem; border-radius: 1rem; border: 1px solid #bbf7d0; background: #f0fdf4; }
    .ag2-reg.closed { border-color: var(--line); background: #f1f5f9; }
    .ag2-reg .r1 { display: flex; align-items: center; justify-content: space-between; gap: .5rem; font-size: .78rem; font-weight: 800; color: #047857; }
    .ag2-reg.closed .r1 { color: #475569; }
    .ag2-reg .r1 span { display: inline-flex; align-items: center; gap: .4rem; }
    .ag2-bar { height: 6px; margin-top: .6rem; border-radius: 9999px; background: rgba(15, 23, 42, .08); overflow: hidden; }
    .ag2-bar i { display: block; height: 100%; border-radius: inherit; background: linear-gradient(90deg, #10B981, #22D3EE); transform-origin: left; animation: ag2Fill 1.2s cubic-bezier(.22, .8, .25, 1) both; }
    .ag2-reg.closed .ag2-bar i { background: #94a3b8; }

    .ag2-foot { display: flex; align-items: center; justify-content: space-between; gap: .6rem; margin-top: auto; padding: .95rem 1.3rem 1.2rem; }
    .ag2-go { display: inline-flex; align-items: center; gap: .55rem; font-weight: 800; font-size: .92rem; color: var(--c); }
    .ag2-go .ag2-i { transition: transform .3s; }
    .ag2-go.hot { padding: .65rem 1.15rem; border-radius: 9999px; color: #fff; background: linear-gradient(110deg, var(--b), #4f8dff); box-shadow: 0 12px 22px -12px rgba(30, 107, 255, .9); }
    .ag2-addcal { position: relative; z-index: 2; display: grid; place-items: center; width: 2.7rem; height: 2.7rem; border-radius: .9rem; color: #64748b; background: #f1f5fb; border: 1px solid var(--line); transition: all .25s; }
    .ag2-addcal:hover { color: #fff; background: var(--b); border-color: var(--b); transform: translateY(-2px); }
    .ag2-addcal .ag2-i { width: 1.15rem; height: 1.15rem; }

    /* ---- Kosong ---- */
    .ag2-empty { margin-top: 1.6rem; padding: 3.5rem 1.5rem; text-align: center; border-radius: 1.7rem; background: #fff; border: 2px dashed #cdd8ee; }
    .ag2-empty .ib { display: grid; place-items: center; width: 5rem; height: 5rem; margin: 0 auto 1.2rem; border-radius: 1.6rem; color: var(--b); background: #eaf1ff; animation: ag2Float 4s ease-in-out infinite alternate; }
    .ag2-empty .ib .ag2-i { width: 2.4rem; height: 2.4rem; }
    .ag2-empty h3 { margin: 0; font-size: 1.35rem; font-weight: 800; color: var(--n); }
    .ag2-empty p { max-width: 26rem; margin: .6rem auto 0; font-size: .92rem; color: var(--mut); }
    .ag2-empty .ag2-btn { margin-top: 1.4rem; color: #fff; background: linear-gradient(110deg, var(--b), #4f8dff); animation: none; box-shadow: 0 14px 26px -12px rgba(30, 107, 255, .8); }
    .ag2-empty .ag2-btn::after { display: none; }

    /* ---- Ajakan bergabung ---- */
    .ag2-join { position: relative; isolation: isolate; overflow: hidden; margin-top: 3.5rem; padding: clamp(2rem, 6vw, 4rem) 1.4rem; border-radius: 2rem; text-align: center; color: #fff;
                background: radial-gradient(120% 140% at 0% 0%, #164fa8 0%, #0B2A5B 55%, #06163a 100%); box-shadow: 0 40px 80px -34px rgba(11, 42, 91, .75); }
    .ag2-join::before { content: ""; position: absolute; z-index: -1; inset: -40%; opacity: .35; filter: blur(70px);
                        background: conic-gradient(from 0deg, rgba(34, 211, 238, .6), transparent 30%, rgba(124, 58, 237, .5) 55%, transparent 80%, rgba(34, 211, 238, .6)); animation: ag2Spin 40s linear infinite; }
    .ag2-join .big { display: grid; place-items: center; width: 3.6rem; height: 3.6rem; margin: 0 auto 1.1rem; border-radius: 1.2rem; color: var(--cy); background: rgba(255, 255, 255, .1); border: 1px solid rgba(255, 255, 255, .2); animation: ag2Float 4s ease-in-out infinite alternate; }
    .ag2-join .big .ag2-i { width: 1.7rem; height: 1.7rem; }
    .ag2-join h3 { max-width: 40rem; margin: 0 auto; font-size: clamp(1.6rem, 4.4vw, 2.7rem); font-weight: 800; line-height: 1.12; letter-spacing: -.02em; text-wrap: balance; }
    .ag2-join p { max-width: 36rem; margin: 1rem auto 0; line-height: 1.65; color: rgba(214, 224, 242, .92); font-size: clamp(.92rem, 2vw, 1.05rem); }
    .ag2-join .row { display: flex; flex-wrap: wrap; justify-content: center; gap: .8rem; margin-top: 1.7rem; }

    @keyframes ag2Letter { from { opacity: 0; transform: translateY(60%) rotateX(-75deg) scale(.88); filter: blur(10px); } to { opacity: 1; transform: none; filter: blur(0); } }
    @keyframes ag2Wave { from { background-position: 0% 0; } to { background-position: 300% 0; } }
    @keyframes ag2Up { from { opacity: 0; transform: translateY(24px); } to { opacity: 1; transform: none; } }
    @keyframes ag2Rise { from { opacity: 0; transform: translateY(28px); } to { opacity: 1; transform: none; } }
    @keyframes ag2Line { to { width: clamp(8rem, 24vw, 16rem); } }
    @keyframes ag2Shine { 0%, 55% { left: -60%; } 100% { left: 140%; } }
    @keyframes ag2Ping { 75%, 100% { transform: scale(2.6); opacity: 0; } }
    @keyframes ag2Spin { to { transform: rotate(360deg); } }
    @keyframes ag2SpinC { to { transform: translate(-50%, -50%) rotate(360deg); } }
    @keyframes ag2Float { from { transform: translateY(0); } to { transform: translateY(-14px); } }
    @keyframes ag2Slide { from { background-position: 0 0; } to { background-position: 100% 0; } }
    @keyframes ag2Fill { from { transform: scaleX(0); } to { transform: scaleX(1); } }

    @media (prefers-reduced-motion: reduce) {
        .ag2 *, .ag2 *::before, .ag2 *::after { animation: none !important; transition: none !important; }
        .ag2-eyebrow, .ag2-l, .ag2-sub, .ag2-heroact, .ag2-stats { opacity: 1 !important; transform: none !important; filter: none !important; }
        .ag2-uline { width: clamp(8rem, 24vw, 16rem); }
        .ag2-js .ag2-rv { opacity: 1; }
    }
</style>

    <!-- ============================ HERO ============================ -->
    <section class="ag2-hero" id="ag2Hero">
        <div class="ag2-aurora"></div>
        <div class="ag2-dots"></div>
        <div class="ag2-ring"></div>
        <div class="ag2-ring b"></div>

        <div class="ag2-ft" style="--k: 30; top: 16%; left: 6%"><span class="ag2-ftin" style="--c: #60a5fa">{!! $ico($I['church']) !!}</span></div>
        <div class="ag2-ft" style="--k: -26; top: 22%; right: 7%"><span class="ag2-ftin" style="--c: #34D399; --dl: -2s">{!! $ico($I['music']) !!}</span></div>
        <div class="ag2-ft" style="--k: 20; top: 58%; left: 10%"><span class="ag2-ftin" style="--c: #fb7185; --dl: -4s">{!! $ico($I['heart']) !!}</span></div>
        <div class="ag2-ft" style="--k: -34; top: 54%; right: 9%"><span class="ag2-ftin" style="--c: #FCD34D; --dl: -1s">{!! $ico($I['users']) !!}</span></div>

        <div class="ag2-wrap" style="position: relative; z-index: 1;">
            <span class="ag2-eyebrow"><span class="ag2-dot"></span><span>Agenda &amp; pelayanan Naposo</span></span>

            <h1 class="ag2-title" aria-label="Kegiatan Naposo Ekklesia">
                <span class="ag2-line" aria-hidden="true"><span class="ag2-w">@foreach(mb_str_split('Kegiatan') as $ch)<span class="ag2-l a" style="--i: {{ $agI++ }}">{{ $ch }}</span>@endforeach</span></span>
                <span class="ag2-line" aria-hidden="true">@foreach(['Naposo', 'Ekklesia'] as $word)<span class="ag2-w">@foreach(mb_str_split($word) as $ch)<span class="ag2-l b" style="--i: {{ $agI++ }}">{{ $ch }}</span>@endforeach</span> @endforeach</span>
            </h1>
            <span class="ag2-uline" aria-hidden="true"></span>

            <p class="ag2-sub">Ibadah, latihan, persekutuan, dan pelayanan. Temukan <b>agenda terbaru</b>, cari berdasarkan <b>kategori</b>, lalu daftar langsung dari sini.</p>

            <div class="ag2-heroact">
                <a href="#agenda" class="ag2-btn" data-ag-jump>{!! $ico($I['down']) !!}<span>Lihat agenda</span></a>
                <a href="{{ route('join.click') }}" class="ag2-btn ghost">{!! $ico($I['userplus']) !!}<span>Gabung Naposo</span></a>
            </div>

            <dl class="ag2-stats">
                @foreach($agStats as $st)
                <div class="ag2-stat" style="--c: {{ $st['c'] }}">
                    <span class="ic">{!! $ico($st['i']) !!}</span>
                    <dd class="num" data-ag-count="{{ $st['value'] }}">{{ number_format($st['value'], 0, ',', '.') }}</dd>
                    <dt class="lab">{{ $st['label'] }}</dt>
                </div>
                @endforeach
            </dl>
        </div>

        <div class="ag2-wave" aria-hidden="true">
            <svg viewBox="0 0 1440 100" preserveAspectRatio="none"><path fill="#f3f6fc" d="M0 60 C 240 110 480 10 720 40 C 960 70 1200 110 1440 50 L1440 100 L0 100 Z"/></svg>
        </div>
    </section>

    <div class="ag2-main">
        <div class="ag2-wrap">

            <!-- ======================= SOROTAN ACARA ======================= -->
            @if($featuredActivity)
            @php
                $fa = $featuredActivity;
                $fc = $catOf($fa->category);
                $fts = $agTs($fa);
                $fLive = in_array($fa->status, ['upcoming', 'today'], true);
                $fPoster = $fa->poster_path ? Storage::url($fa->poster_path) : null;
            @endphp
            <article class="ag2-feat ag2-rv" style="--fc: {{ $fc['c'] }}">
                <div class="ag2-fp">
                    @if($fPoster)
                        <img class="bg" src="{{ $fPoster }}" alt="" aria-hidden="true" decoding="async">
                        <img class="img" src="{{ $fPoster }}" alt="Poster {{ $fa->title }}" decoding="async" fetchpriority="high">
                    @else
                        <div class="none">{!! $ico($fc['i']) !!}</div>
                    @endif
                    <div class="tl"><span class="ag2-star">{!! $ico($I['star']) !!} Sorotan acara</span></div>
                    <div class="tr">{!! $agStatus($fa) !!}</div>
                </div>

                <div class="ag2-fi">
                    <div class="ag2-tagrow">
                        <span class="ag2-cat" style="--c: {{ $fc['c'] }}"><i class="d">{!! $ico($fc['i']) !!}</i>{{ $fa->category_meta['label'] }}</span>
                    </div>

                    <h2 class="ag2-ftitle"><a href="{{ route('activity.show', $fa->slug) }}">{{ $fa->title }}</a></h2>

                    <div class="ag2-chips2">
                        <span class="ag2-mchip">{!! $ico($I['cal']) !!}<span>{{ $fa->formatted_date }}</span></span>
                        @if($fa->time)<span class="ag2-mchip">{!! $ico($I['clock']) !!}<span>{{ $fa->time }}</span></span>@endif
                        @if($fa->location)<span class="ag2-mchip">{!! $ico($I['pin']) !!}<span>{{ $fa->location }}</span></span>@endif
                    </div>

                    @if($fLive && $fts)
                    <div class="ag2-cdwrap" id="agCd" data-ts="{{ $fts }}" data-today="{{ $fa->status === 'today' ? '1' : '0' }}">
                        <div class="ag2-cd" role="timer" aria-label="Hitung mundur menuju acara">
                            <div class="u"><b data-u="d">00</b><small>Hari</small></div>
                            <div class="u"><b data-u="h">00</b><small>Jam</small></div>
                            <div class="u"><b data-u="m">00</b><small>Menit</small></div>
                            <div class="u"><b data-u="s">00</b><small>Detik</small></div>
                        </div>
                        <div class="ag2-live"><i class="ag2-pulse" style="background:#06163a"></i> Berlangsung hari ini</div>
                    </div>
                    @endif

                    @if($fa->description && trim($fa->description) !== '-')
                    <p class="ag2-fdesc">{{ $fa->description }}</p>
                    @endif

                    <div class="ag2-actions">
                        <a href="{{ route('activity.show', $fa->slug) }}" class="ag2-btn">
                            <span>{{ !empty($fa->is_registration_open) ? 'Daftar sekarang' : 'Lihat detail lengkap' }}</span>{!! $ico($I['arrow']) !!}
                        </a>
                        <a href="{{ $fa->google_calendar_url }}" target="_blank" rel="noopener noreferrer" class="ag2-btn ghost">{!! $ico($I['calplus']) !!}<span>Simpan ke kalender</span></a>
                    </div>
                </div>
            </article>
            @endif

            <!-- ======================= DAFTAR + FILTER ======================= -->
            <section id="agenda" x-data="activitiesFilter()">
                <div class="ag2-filter ag2-rv">
                    <div class="ag2-frow">
                        <div class="ag2-search">
                            <span class="si">{!! $ico($I['search']) !!}</span>
                            <input type="text" x-model="search" placeholder="Cari kegiatan, topik, atau lokasi..." aria-label="Cari kegiatan" autocomplete="off">
                            <button type="button" class="cl" x-show="search.length > 0" x-cloak @click="search = ''" aria-label="Hapus pencarian">{!! $ico($I['x']) !!}</button>
                        </div>

                        <div class="ag2-seg" role="group" aria-label="Filter status" :style="'--k:' + ({ all: 0, upcoming: 1, past: 2 })[selectedStatus]">
                            <i class="th" aria-hidden="true"></i>
                            <button type="button" :class="{ on: selectedStatus === 'all' }" :aria-pressed="selectedStatus === 'all'" @click="selectedStatus = 'all'">Semua</button>
                            <button type="button" :class="{ on: selectedStatus === 'upcoming' }" :aria-pressed="selectedStatus === 'upcoming'" @click="selectedStatus = 'upcoming'">Akan datang</button>
                            <button type="button" :class="{ on: selectedStatus === 'past' }" :aria-pressed="selectedStatus === 'past'" @click="selectedStatus = 'past'">Selesai</button>
                        </div>
                    </div>

                    <div class="ag2-chips" role="group" aria-label="Filter kategori">
                        <button type="button" class="ag2-chip" style="--c: #1E6BFF" :class="{ on: selectedCategory === 'all' }" :aria-pressed="selectedCategory === 'all'" @click="selectedCategory = 'all'">
                            <span class="ic">{!! $ico($I['grid']) !!}</span>Semua kategori<span class="n">{{ $totalActivities }}</span>
                        </button>
                        @foreach($categories as $key => $meta)
                        @php $cc = $catOf($key); @endphp
                        <button type="button" class="ag2-chip" style="--c: {{ $cc['c'] }}" :class="{ on: selectedCategory === '{{ $key }}' }" :aria-pressed="selectedCategory === '{{ $key }}'" @click="selectedCategory = '{{ $key }}'">
                            <span class="ic">{!! $ico($cc['i']) !!}</span>{{ $meta['label'] }}<span class="n">{{ $categoryCounts[$key] ?? 0 }}</span>
                        </button>
                        @endforeach
                    </div>

                    <div class="ag2-res">
                        <p aria-live="polite" style="margin:0">Menampilkan <strong x-text="count"></strong> dari <strong>{{ $totalActivities }}</strong> kegiatan</p>
                        <button type="button" class="ag2-reset" x-show="search.length > 0 || selectedCategory !== 'all' || selectedStatus !== 'all'" x-cloak @click="resetFilters()">{!! $ico($I['reset']) !!} Reset filter</button>
                    </div>
                </div>

                <!-- Kartu -->
                <div class="ag2-grid" id="agGrid">
                    @foreach($activities as $index => $activity)
                    @php
                        $cc = $catOf($activity->category);
                        $poster = $activity->poster_path ? Storage::url($activity->poster_path) : null;
                        $r = $agRatio($activity->poster_path);
                        $o = $r < 0.85 ? 'portrait' : ($r > 1.2 ? 'landscape' : 'square');
                        $max = (int) ($activity->max_participants ?? 0);
                        $cnt = (int) ($activity->registration_count ?? 0);
                        $pct = $max > 0 ? min(100, (int) round($cnt / $max * 100)) : null;
                        $open = !empty($activity->is_registration_open);
                    @endphp
                    <div class="ag2-cell"
                         x-show="matchesActivity({{ $index }})"
                         x-transition:enter="ag2-enter" x-transition:enter-start="ag2-enter-start" x-transition:enter-end="ag2-enter-end">
                        <article class="ag2-card ag2-rv" style="--c: {{ $cc['c'] }}; --i: {{ $loop->index % 6 }}" data-s="{{ $activity->status }}" data-o="{{ $o }}">
                            <div class="ag2-media">
                                @if($poster)
                                    @if($o === 'portrait')<img class="bg" src="{{ $poster }}" alt="" aria-hidden="true" loading="lazy" decoding="async">@endif
                                    <img class="img" src="{{ $poster }}" alt="Poster {{ $activity->title }}" loading="lazy" decoding="async">
                                @else
                                    <div class="none">{!! $ico($cc['i']) !!}</div>
                                @endif

                                <div class="tl"><span class="ag2-cat" style="--c: {{ $cc['c'] }}"><i class="d">{!! $ico($cc['i']) !!}</i>{{ $activity->category_meta['label'] }}</span></div>
                                <div class="tr">{!! $agStatus($activity) !!}</div>
                                @if($activity->requires_registration && $open)
                                <div class="bl"><span class="ag2-hot">{!! $ico($I['bolt']) !!} Pendaftaran dibuka</span></div>
                                @endif
                            </div>

                            <div class="ag2-body">
                                <div class="ag2-head">
                                    <div class="ag2-date"><small>{{ $activity->month_name_short }}</small><b>{{ $activity->day_number }}</b></div>
                                    <h3 class="ag2-ctitle"><a href="{{ route('activity.show', $activity->slug) }}">{{ $activity->title }}</a></h3>
                                </div>

                                <ul class="ag2-ml">
                                    @if($activity->time)<li><i class="ic">{!! $ico($I['clock']) !!}</i><span>{{ $activity->time }}</span></li>@endif
                                    @if($activity->location)<li><i class="ic">{!! $ico($I['pin']) !!}</i><span>{{ $activity->location }}</span></li>@endif
                                </ul>

                                @if($activity->description && trim($activity->description) !== '-')
                                <p class="ag2-cdesc">{{ $activity->description }}</p>
                                @endif

                                @if($activity->requires_registration)
                                <div class="ag2-reg {{ $open ? '' : 'closed' }}">
                                    <div class="r1">
                                        <span>{!! $ico($I['userplus']) !!} {{ $open ? 'Pendaftaran dibuka' : 'Pendaftaran ditutup' }}</span>
                                        <span>{{ $cnt }}{{ $max ? '/'.$max : '' }} peserta</span>
                                    </div>
                                    @if($pct !== null)<div class="ag2-bar"><i style="width: {{ $pct }}%"></i></div>@endif
                                </div>
                                @endif
                            </div>

                            <div class="ag2-foot">
                                <span class="ag2-go {{ $open ? 'hot' : '' }}">
                                    {{ $open ? 'Daftar sekarang' : 'Lihat selengkapnya' }}{!! $ico($I['arrow']) !!}
                                </span>
                                @if($activity->status === 'upcoming')
                                <a href="{{ $activity->google_calendar_url }}" target="_blank" rel="noopener noreferrer" class="ag2-addcal" title="Tambahkan ke Google Calendar" aria-label="Tambahkan {{ $activity->title }} ke Google Calendar">{!! $ico($I['calplus']) !!}</a>
                                @endif
                            </div>
                        </article>
                    </div>
                    @endforeach
                </div>

                <!-- Kosong -->
                <div class="ag2-empty" x-show="count === 0" x-cloak>
                    <div class="ib">{!! $ico($I['search']) !!}</div>
                    <h3>Tidak ada kegiatan yang cocok</h3>
                    <p>Coba ganti kata kunci, kategori, atau status yang dipilih.</p>
                    <button type="button" class="ag2-btn" @click="resetFilters()">{!! $ico($I['reset']) !!}<span>Reset semua filter</span></button>
                </div>
            </section>

            <!-- ======================= AJAKAN BERGABUNG ======================= -->
            <div class="ag2-join ag2-rv">
                <div class="big">{!! $ico($I['users']) !!}</div>
                <h3>Punya ide kegiatan atau ingin bergabung?</h3>
                <p>Pintu kami selalu terbuka untuk setiap pemuda yang rindu bertumbuh dan melayani di dalam Kristus. Hubungi pengurus Naposo sekarang.</p>
                <div class="row">
                    <a href="{{ route('contact') }}" class="ag2-btn">{!! $ico($I['userplus']) !!}<span>Hubungi pengurus</span></a>
                    <a href="{{ route('home') }}#kalender" class="ag2-btn ghost">{!! $ico($I['cal']) !!}<span>Lihat kalender lengkap</span></a>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    function activitiesFilter() {
        return {
            search: '',
            selectedCategory: 'all',
            selectedStatus: 'all',
            items: @json($itemsForFilter),

            // Kegiatan "hari ini" ikut dihitung sebagai "akan datang"
            matches: function (cat, stat, text) {
                var status = (stat === 'today') ? 'upcoming' : stat;
                if (this.selectedCategory !== 'all' && this.selectedCategory !== cat) return false;
                if (this.selectedStatus !== 'all' && this.selectedStatus !== status) return false;
                var q = this.search.toLowerCase().trim();
                if (q !== '' && String(text).toLowerCase().indexOf(q) === -1) return false;
                return true;
            },
            matchesActivity: function (index) {
                var item = this.items[index];
                return item ? this.matches(item.category, item.status, item.text) : false;
            },
            get count() {
                var self = this;
                return this.items.filter(function (item) {
                    return self.matches(item.category, item.status, item.text);
                }).length;
            },
            resetFilters: function () {
                this.search = '';
                this.selectedCategory = 'all';
                this.selectedStatus = 'all';
            }
        };
    }

    /* ---------- Efek halaman: hitung naik, muncul saat digulir, cahaya kartu, hitung mundur ---------- */
    (function () {
        var root = document.getElementById('ag2');
        if (!root) return;
        var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        function fmt(n) { return Math.round(n).toLocaleString('id-ID'); }

        // Angka ringkasan menghitung naik
        root.querySelectorAll('[data-ag-count]').forEach(function (el) {
            var target = parseInt(el.getAttribute('data-ag-count'), 10) || 0;
            if (reduce || target <= 0) { el.textContent = fmt(target); return; }
            el.textContent = '0';
            setTimeout(function () {
                var start = null, dur = 1500;
                function tick(t) {
                    if (start === null) start = t;
                    var p = Math.min(1, (t - start) / dur);
                    el.textContent = fmt(target * (1 - Math.pow(1 - p, 3)));
                    if (p < 1) requestAnimationFrame(tick);
                }
                requestAnimationFrame(tick);
            }, 1800);
        });

        // Muncul saat digulir ke layar
        var rv = root.querySelectorAll('.ag2-rv');
        if ('IntersectionObserver' in window) {
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); } });
            }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
            rv.forEach(function (el) { io.observe(el); });
        } else {
            rv.forEach(function (el) { el.classList.add('is-in'); });
        }

        // Tombol "Lihat agenda" menggulir halus
        root.querySelectorAll('[data-ag-jump]').forEach(function (a) {
            a.addEventListener('click', function (e) {
                var t = document.querySelector(a.getAttribute('href'));
                if (!t) return;
                e.preventDefault();
                t.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' });
            });
        });

        // Cahaya mengikuti kursor di kartu, dan ikon hero bergeser halus (hanya perangkat dengan mouse)
        if (!reduce && window.matchMedia('(pointer: fine)').matches) {
            var grid = document.getElementById('agGrid');
            if (grid) grid.addEventListener('pointermove', function (e) {
                var card = e.target.closest ? e.target.closest('.ag2-card') : null;
                if (!card) return;
                var r = card.getBoundingClientRect();
                card.style.setProperty('--mx', (e.clientX - r.left) + 'px');
                card.style.setProperty('--my', (e.clientY - r.top) + 'px');
            });
            var hero = document.getElementById('ag2Hero');
            if (hero) {
                hero.addEventListener('pointermove', function (e) {
                    var r = hero.getBoundingClientRect();
                    hero.style.setProperty('--px', (((e.clientX - r.left) / r.width - .5) * 2).toFixed(3));
                    hero.style.setProperty('--py', (((e.clientY - r.top) / r.height - .5) * 2).toFixed(3));
                });
                hero.addEventListener('pointerleave', function () { hero.style.setProperty('--px', 0); hero.style.setProperty('--py', 0); });
            }
        }

        // Hitung mundur menuju sorotan acara
        var box = document.getElementById('agCd');
        if (box) {
            var ts = Date.parse(box.getAttribute('data-ts'));
            var today = box.getAttribute('data-today') === '1';
            if (isNaN(ts)) { box.style.display = 'none'; }
            else {
                var q = function (k) { return box.querySelector('[data-u="' + k + '"]'); };
                var D = q('d'), H = q('h'), M = q('m'), S = q('s');
                var pad = function (n) { return n < 10 ? '0' + n : '' + n; };
                var run = function () {
                    var s = Math.floor((ts - Date.now()) / 1000);
                    if (s <= 0) {
                        if (today) { box.classList.add('is-live'); } else { box.style.display = 'none'; }
                        return;
                    }
                    D.textContent = pad(Math.floor(s / 86400));
                    H.textContent = pad(Math.floor(s % 86400 / 3600));
                    M.textContent = pad(Math.floor(s % 3600 / 60));
                    S.textContent = pad(s % 60);
                    setTimeout(run, 1000);
                };
                run();
            }
        }
    })();
</script>

<x-footer />
@endsection