
@extends('layouts.app')

@section('title', 'Galeri - Naposo Ekklesia')

@section('content')
<x-navbar />
<div class="h-20"></div>

@php
    // ---------- Ikon ----------
    $I = [
        'camera' => 'M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z M12 17a4 4 0 1 0 0-8 4 4 0 0 0 0 8z',
        'image'  => 'M19 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2z M9 11a2 2 0 1 0 0-4 2 2 0 0 0 0 4z M21 15l-3.09-3.09a2 2 0 0 0-2.82 0L6 21',
        'land'   => 'M3 6h18a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1z',
        'port'   => 'M7 2h10a1 1 0 0 1 1 1v18a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V3a1 1 0 0 1 1-1z',
        'layers' => 'm12 2 10 5-10 5L2 7l10-5z M2 17l10 5 10-5 M2 12l10 5 10-5',
        'cal'    => 'M8 2v4 M16 2v4 M3 10h18 M5 4h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z',
        'heart'  => 'M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7z',
        'spark'  => 'm12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3z',
        'users'  => 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2 M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z M22 21v-2a4 4 0 0 0-3-3.87 M16 3.13a4 4 0 0 1 0 7.75',
        'expand' => 'M15 3h6v6 M9 21H3v-6 M21 3l-7 7 M3 21l7-7',
        'zin'    => 'M21 21l-4.3-4.3 M11 19a8 8 0 1 0 0-16 8 8 0 0 0 0 16z M11 8v6 M8 11h6',
        'zout'   => 'M21 21l-4.3-4.3 M11 19a8 8 0 1 0 0-16 8 8 0 0 0 0 16z M8 11h6',
        'down'   => 'M12 3v12 M7 10l5 5 5-5 M5 21h14',
        'chl'    => 'M15 18l-6-6 6-6',
        'chr'    => 'M9 18l6-6-6-6',
        'x'      => 'M18 6L6 18 M6 6l12 12',
        'reset'  => 'M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8 M21 3v5h-5',
        'arrow'  => 'M12 5v14 M19 12l-7 7-7-7',
    ];

    $ico = function ($d, $cls = '') {
        return '<svg class="gl-i '.$cls.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="'.$d.'"/></svg>';
    };

    // ===== Pengaturan =====
    $maxLandscape = 6;
    $maxPortrait  = 8;

    $disk = \Illuminate\Support\Facades\Storage::disk('public');

    // Rasio foto di-cache selama 30 hari
    $ratioOf = function ($photo) use ($disk) {
        $compute = function () use ($disk, $photo) {
            try {
                $path = $disk->path($photo->image_path);
                $s = @getimagesize($path);

                if (!$s) {
                    return null;
                }

                $w = $s[0];
                $h = $s[1];

                if (function_exists('exif_read_data') && $s[2] === IMAGETYPE_JPEG) {
                    $ex = @exif_read_data($path);

                    if (isset($ex['Orientation']) &&
                        in_array((int) $ex['Orientation'], [5, 6, 7, 8], true)) {
                        [$w, $h] = [$h, $w];
                    }
                }

                return [$w, $h];
            } catch (\Throwable $e) {
                return null;
            }
        };

        try {
            $dim = \Illuminate\Support\Facades\Cache::remember(
                'gx_dim_'.md5($photo->image_path),
                60 * 60 * 24 * 30,
                $compute
            );
        } catch (\Throwable $e) {
            $dim = $compute();
        }

        if (!$dim || $dim[1] < 1) {
            return 1.33;
        }

        return $dim[0] / $dim[1];
    };

    // Pembagian foto per halaman
    $split = function ($items, $max) {
        $n = $items->count();

        if ($n === 0) {
            return [];
        }

        $pages = (int) ceil($n / $max);
        $base = intdiv($n, $pages);
        $extra = $n % $pages;

        $out = [];
        $offset = 0;

        for ($i = 0; $i < $pages; $i++) {
            $size = $base + ($i < $extra ? 1 : 0);
            $out[] = $items->slice($offset, $size)->values();
            $offset += $size;
        }

        return $out;
    };

    $all = \App\Models\GalleryPhoto::with('activity')
        ->orderBy('taken_at', 'desc')
        ->get();

    $landscape = collect();
    $portrait = collect();

    foreach ($all as $p) {
        if ($ratioOf($p) < 0.98) {
            $portrait->push($p);
        } else {
            $landscape->push($p);
        }
    }

    $lChunks = $split($landscape, $maxLandscape);
    $pChunks = $split($portrait, $maxPortrait);

    $lPages = count($lChunks);
    $pPages = count($pChunks);

    $pagesList = [];

    foreach ($lChunks as $c) {
        $pagesList[] = ['type' => 'landscape', 'photos' => $c];
    }

    foreach ($pChunks as $c) {
        $pagesList[] = ['type' => 'portrait', 'photos' => $c];
    }

    $totalPages = count($pagesList);

    $page = $totalPages
        ? max(1, min($totalPages, (int) request()->query('page', 1)))
        : 1;

    $current = $totalPages ? $pagesList[$page - 1] : null;

    $pageUrl = function ($n) {
        return url()->current().'?page='.$n.'#galeri';
    };

    $actCount = $all->map(function ($p) {
        return optional($p->activity)->id;
    })->filter()->unique()->count();

    $glStats = [
        ['label' => 'Total foto', 'value' => $all->count(), 'c' => '#22D3EE', 'i' => $I['image']],
        ['label' => 'Landscape', 'value' => $landscape->count(), 'c' => '#34D399', 'i' => $I['land']],
        ['label' => 'Potret', 'value' => $portrait->count(), 'c' => '#FCD34D', 'i' => $I['port']],
        ['label' => 'Kegiatan', 'value' => $actCount, 'c' => '#C4B5FD', 'i' => $I['cal']],
    ];

    $glI = 0;
@endphp

<script>
    document.documentElement.classList.add('gl-js');
</script>

<div class="gl" id="gl">

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap');

    .gl {
        --b: #1E6BFF;
        --cy: #22D3EE;
        --n: #0B2A5B;
        --d: #06163a;
        --ink: #0f1b3d;
        --mut: #5b6b8a;
        --line: #e3e9f5;
        --bg: #f3f6fc;
        font-family: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
        color: var(--ink);
        -webkit-font-smoothing: antialiased;
        text-rendering: optimizeLegibility;
    }

    .gl, .gl * {
        box-sizing: border-box;
    }

    .gl a {
        text-decoration: none;
    }

    .gl-i {
        width: 1.1em;
        height: 1.1em;
        flex: none;
    }

    .gl :is(a, button):focus-visible {
        outline: 3px solid var(--cy);
        outline-offset: 3px;
    }

    /* ================= HERO ================= */

    .gl-hero {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        text-align: center;
        color: #fff;
        padding: clamp(3.6rem, 8vw, 6.5rem) 1rem clamp(8rem, 14vw, 11rem);
        background: radial-gradient(120% 90% at 50% 0%, #0f3a8f 0%, #0B2559 40%, #06122b 100%);
    }

    .gl-aurora {
        position: absolute;
        inset: -35%;
        z-index: -3;
        opacity: .45;
        filter: blur(70px);
        pointer-events: none;
        background: conic-gradient(from 0deg, rgba(34, 211, 238, .6), rgba(30, 107, 255, 0) 25%, rgba(124, 58, 237, .5) 50%, rgba(30, 107, 255, 0) 75%, rgba(34, 211, 238, .6));
        animation: glSpin 50s linear infinite;
    }

    .gl-dots {
        position: absolute;
        inset: 0;
        z-index: -2;
        pointer-events: none;
        background-image: radial-gradient(rgba(255, 255, 255, .22) 1px, transparent 1px);
        background-size: 26px 26px;
        -webkit-mask-image: radial-gradient(75% 70% at 50% 35%, #000 25%, transparent 100%);
        mask-image: radial-gradient(75% 70% at 50% 35%, #000 25%, transparent 100%);
    }

    .gl-ring {
        position: absolute;
        left: 50%;
        top: 40%;
        z-index: -2;
        border-radius: 9999px;
        pointer-events: none;
        border: 1px dashed rgba(255, 255, 255, .14);
        width: min(46rem, 130vw);
        height: min(46rem, 130vw);
        transform: translate(-50%, -50%);
        animation: glSpinC 90s linear infinite;
    }

    .gl-ring.b {
        width: min(70rem, 190vw);
        height: min(70rem, 190vw);
        border-style: solid;
        border-color: rgba(255, 255, 255, .06);
        animation-direction: reverse;
    }

    .gl-ft {
        position: absolute;
        z-index: 0;
        pointer-events: none;
        display: none;
        transition: transform .7s cubic-bezier(.22, .8, .25, 1);
        transform: translate3d(calc(var(--px, 0) * var(--k, 20) * 1px), calc(var(--py, 0) * var(--k, 20) * 1px), 0);
    }

    .gl-ftin {
        --c: #22D3EE;
        display: grid;
        place-items: center;
        width: 3.4rem;
        height: 3.4rem;
        border-radius: 1.1rem;
        color: var(--c);
        background: rgba(255, 255, 255, .09);
        border: 1px solid rgba(255, 255, 255, .2);
        -webkit-backdrop-filter: blur(10px);
        backdrop-filter: blur(10px);
        box-shadow: 0 18px 36px -16px rgba(0, 0, 0, .6);
        animation: glFloat 7s ease-in-out infinite alternate;
        animation-delay: var(--dl, 0s);
    }

    .gl-ftin .gl-i {
        width: 1.5rem;
        height: 1.5rem;
    }

    @media (min-width: 760px) {
        .gl-ft {
            display: block;
        }
    }

    .gl-eyebrow {
        position: relative;
        overflow: hidden;
        display: inline-flex;
        align-items: center;
        gap: .6rem;
        padding: .6rem 1.2rem;
        border-radius: 9999px;
        font-size: .76rem;
        font-weight: 800;
        letter-spacing: .13em;
        text-transform: uppercase;
        color: var(--cy);
        background: rgba(255, 255, 255, .09);
        border: 1px solid rgba(255, 255, 255, .22);
        -webkit-backdrop-filter: blur(10px);
        backdrop-filter: blur(10px);
        opacity: 0;
        animation: glUp .8s cubic-bezier(.22, .8, .25, 1) .1s forwards;
    }

    .gl-eyebrow::after {
        content: "";
        position: absolute;
        top: 0;
        bottom: 0;
        left: -60%;
        width: 40%;
        transform: skewX(-20deg);
        background: linear-gradient(105deg, transparent, rgba(255, 255, 255, .45), transparent);
        animation: glShine 4.5s ease-in-out 1.2s infinite;
    }

    .gl-eyebrow .gl-i {
        width: 1.1rem;
        height: 1.1rem;
    }

    .gl-title {
        margin: 1.5rem auto 0;
        max-width: 60rem;
        font-weight: 800;
        letter-spacing: -.025em;
        line-height: 1.04;
        font-size: clamp(2.2rem, 8.2vw, 5.4rem);
        perspective: 900px;
    }

    .gl-line {
        display: block;
    }

    .gl-w {
        display: inline-block;
        white-space: nowrap;
    }

    .gl-l {
        display: inline-block;
        opacity: 0;
        will-change: transform, opacity;
        transform-origin: 50% 100%;
        animation: glLetter .85s cubic-bezier(.2, .9, .25, 1.15) both;
        animation-delay: calc(var(--i) * 50ms + 280ms);
    }

    .gl-l.a {
        color: #fff;
        text-shadow: 0 8px 34px rgba(34, 211, 238, .35);
    }

    .gl-l.b {
        color: transparent;
        -webkit-background-clip: text;
        background-clip: text;
        background-size: 300% 100%;
        background-image: linear-gradient(100deg, #22D3EE 0%, #93c5fd 25%, #ffffff 50%, #93c5fd 75%, #22D3EE 100%);
        animation: glLetter .85s cubic-bezier(.2, .9, .25, 1.15) both, glWave 4.6s linear infinite;
        animation-delay: calc(var(--i) * 50ms + 280ms), calc(var(--i) * -150ms);
    }

    .gl-uline {
        display: block;
        width: 0;
        height: 5px;
        margin: 1.3rem auto 0;
        border-radius: 9999px;
        box-shadow: 0 0 18px rgba(34, 211, 238, .8);
        background: linear-gradient(90deg, transparent, var(--cy), var(--b), transparent);
        animation: glLine 1.1s cubic-bezier(.22, .8, .25, 1) 1.1s forwards;
    }

    .gl-sub {
        max-width: 40rem;
        margin: 1.4rem auto 0;
        font-size: clamp(1rem, 2.1vw, 1.25rem);
        line-height: 1.65;
        color: rgba(226, 232, 240, .95);
        opacity: 0;
        animation: glUp .9s cubic-bezier(.22, .8, .25, 1) 1.25s forwards;
    }

    .gl-sub b {
        color: #fff;
        font-weight: 700;
    }

    .gl-heroact {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: .8rem;
        margin-top: 2rem;
        opacity: 0;
        animation: glUp .9s cubic-bezier(.22, .8, .25, 1) 1.4s forwards;
    }

    .gl-btn {
        position: relative;
        overflow: hidden;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .6rem;
        min-height: 3rem;
        padding: .85rem 1.6rem;
        border: 0;
        border-radius: 9999px;
        cursor: pointer;
        font: inherit;
        font-weight: 800;
        font-size: .95rem;
        color: #06163a;
        background: linear-gradient(110deg, #22D3EE, #6fb1ff, #22D3EE);
        background-size: 200% 100%;
        animation: glSlide 5s ease-in-out infinite alternate;
        box-shadow: 0 14px 28px -12px rgba(34, 211, 238, .75);
        transition: transform .3s, box-shadow .3s;
    }

    .gl-btn::after {
        content: "";
        position: absolute;
        top: 0;
        bottom: 0;
        left: -60%;
        width: 40%;
        transform: skewX(-20deg);
        background: linear-gradient(105deg, transparent, rgba(255, 255, 255, .6), transparent);
        animation: glShine 4.5s ease-in-out infinite;
    }

    .gl-btn:hover {
        transform: translateY(-3px) scale(1.03);
        box-shadow: 0 20px 34px -12px rgba(34, 211, 238, .9);
    }

    .gl-btn .gl-i {
        transition: transform .3s;
    }

    .gl-btn:hover .gl-i {
        transform: translateY(2px);
    }

    .gl-stats {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        max-width: 56rem;
        margin: 2.8rem auto 0;
        overflow: hidden;
        border-radius: 1.6rem;
        gap: 1px;
        background: rgba(255, 255, 255, .06);
        border: 1px solid rgba(255, 255, 255, .16);
        -webkit-backdrop-filter: blur(14px);
        backdrop-filter: blur(14px);
        box-shadow: 0 30px 60px -30px rgba(0, 0, 0, .7);
        opacity: 0;
        animation: glUp .9s cubic-bezier(.22, .8, .25, 1) 1.55s forwards;
    }

    @media (min-width: 700px) {
        .gl-stats {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }

    .gl-stat {
        padding: 1.3rem .8rem 1.1rem;
        background: rgba(6, 22, 58, .55);
        transition: background .3s;
    }

    .gl-stat:hover {
        background: rgba(30, 107, 255, .22);
    }

    .gl-stat .ic {
        display: grid;
        place-items: center;
        width: 2.5rem;
        height: 2.5rem;
        margin: 0 auto;
        border-radius: .9rem;
        color: var(--c);
        background: color-mix(in srgb, var(--c) 16%, transparent);
    }

    .gl-stat .ic .gl-i {
        width: 1.2rem;
        height: 1.2rem;
    }

    .gl-stat .num {
        margin: .7rem 0 0;
        font-weight: 800;
        line-height: 1;
        font-size: clamp(2rem, 5vw, 2.9rem);
        font-variant-numeric: tabular-nums;
        color: #fff;
    }

    .gl-stat .lab {
        margin: .4rem 0 0;
        font-size: .8rem;
        font-weight: 600;
        color: rgba(203, 213, 225, .95);
    }

    .gl-wave {
        position: absolute;
        left: 0;
        right: 0;
        bottom: -1px;
        height: clamp(3rem, 8vw, 6.5rem);
        pointer-events: none;
    }

    .gl-wave svg {
        display: block;
        width: 100%;
        height: 100%;
    }

    /* ================= GALERI ================= */

    .gl-main {
        background: var(--bg);
        padding: 0 1rem 5rem;
    }

    .gl-wrap {
        max-width: 80rem;
        margin: 0 auto;
    }

    #galeri {
        scroll-margin-top: 5.5rem;
    }

    .gl-panel {
        position: relative;
        z-index: 2;
        margin-top: calc(-1 * clamp(3rem, 7vw, 5rem));
        padding: clamp(1rem, 2.4vw, 1.6rem);
        border-radius: 1.7rem;
        background: #fff;
        border: 1px solid var(--line);
        box-shadow: 0 24px 50px -28px rgba(11, 42, 91, .45);
    }

    .gl-seg {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 4px;
        padding: 4px;
        border-radius: 1.2rem;
        background: #eef2fa;
        max-width: 30rem;
        margin: 0 auto;
    }

    .gl-seg a {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: .55rem;
        min-height: 3rem;
        padding: .5rem .8rem;
        border-radius: .95rem;
        font-weight: 800;
        font-size: .9rem;
        color: #5b6b8a;
        transition: all .3s;
    }

    .gl-seg a .n {
        min-width: 1.6rem;
        padding: .1rem .5rem;
        border-radius: 9999px;
        font-size: .72rem;
        background: #dfe6f4;
        color: #64748b;
        text-align: center;
        transition: all .3s;
    }

    .gl-seg a:hover {
        color: var(--n);
    }

    .gl-seg a.on {
        color: #fff;
        background: linear-gradient(120deg, var(--b), #4f8dff);
        box-shadow: 0 12px 22px -12px rgba(30, 107, 255, .9);
    }

    .gl-seg a.on .n {
        background: rgba(255, 255, 255, .26);
        color: #fff;
    }

    .gl-info {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: .5rem 1.2rem;
        margin: 1rem 0 0;
        font-size: .88rem;
        font-weight: 600;
        color: var(--mut);
    }

    .gl-info strong {
        color: var(--n);
        font-weight: 800;
    }

    .gl-info span {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
    }

    .gl-info .gl-i {
        color: var(--b);
    }

    .gl-js .gl-rv {
        opacity: 0;
    }

    .gl-js .gl-rv.is-in {
        opacity: 1;
        animation: glRise .8s cubic-bezier(.22, .8, .25, 1) backwards;
    }

    /* Grid foto */
    .gl-grid {
        --gap: .75rem;
        --m: 1;
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: var(--gap);
        margin: 1.8rem auto 0;
    }

    .gl-grid.gl-portrait {
        --m: 2;
    }

    @media (min-width: 640px) {
        .gl-grid {
            --gap: 1rem;
        }

        .gl-grid.gl-landscape {
            --m: 2;
        }

        .gl-grid.gl-portrait {
            --m: 3;
        }
    }

    @media (min-width: 1024px) {
        .gl-grid {
            --gap: 1.25rem;
        }

        .gl-grid.gl-landscape,
        .gl-grid.gl-portrait {
            --m: var(--cols);
        }
    }

    .gl-item {
        position: relative;
        display: block;
        padding: 0;
        border: 0;
        cursor: zoom-in;
        overflow: hidden;
        border-radius: 1.4rem;
        background: #dfe3ea;
        text-align: left;
        color: #fff;
        flex: 0 0 calc((100% - (var(--m) - 1) * var(--gap)) / var(--m));
        box-shadow: 0 14px 30px -18px rgba(11, 42, 91, .55);
        transition: transform .4s cubic-bezier(.22, .8, .25, 1), box-shadow .4s;
        animation: glIn .6s cubic-bezier(.22, .8, .25, 1) backwards;
        animation-delay: var(--d, 0s);
    }

    .gl-landscape .gl-item {
        aspect-ratio: 4 / 3;
    }

    .gl-portrait .gl-item {
        aspect-ratio: 3 / 4;
    }

    .gl-item img {
        position: absolute;
        left: 0;
        top: -6%;
        width: 100%;
        height: 112%;
        object-fit: cover;
        image-rendering: auto;
        will-change: transform;
        transform: translate3d(0, 0, 0);
    }

    .gl-item::before {
        content: "";
        position: absolute;
        inset: 0;
        z-index: 1;
        border-radius: inherit;
        pointer-events: none;
        box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .16);
    }

    .gl-shade {
        position: absolute;
        inset: 0;
        z-index: 1;
        pointer-events: none;
        background: linear-gradient(to top, rgba(6, 22, 58, .9) 0%, rgba(6, 22, 58, .15) 48%, transparent 70%);
        opacity: .9;
        transition: opacity .4s;
    }

    .gl-cap {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 2;
        padding: 1rem 1.05rem 1rem;
        transform: translateY(0);
        transition: transform .4s cubic-bezier(.22, .8, .25, 1);
        pointer-events: none;
    }

    .gl-cap strong {
        display: block;
        font-size: .98rem;
        font-weight: 800;
        line-height: 1.25;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        text-shadow: 0 2px 10px rgba(0, 0, 0, .5);
    }

    .gl-meta {
        display: flex;
        flex-wrap: wrap;
        gap: .4rem;
        margin-top: .55rem;
    }

    .gl-meta span {
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        max-width: 100%;
        padding: .28rem .65rem;
        border-radius: 9999px;
        font-size: .7rem;
        font-weight: 700;
        background: rgba(255, 255, 255, .16);
        border: 1px solid rgba(255, 255, 255, .22);
        -webkit-backdrop-filter: blur(8px);
        backdrop-filter: blur(8px);
    }

    .gl-meta span em {
        font-style: normal;
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .gl-meta .gl-i {
        width: .85rem;
        height: .85rem;
        color: var(--cy);
    }

    .gl-zoom {
        position: absolute;
        top: .8rem;
        right: .8rem;
        z-index: 3;
        display: grid;
        place-items: center;
        width: 2.6rem;
        height: 2.6rem;
        border-radius: .9rem;
        color: #fff;
        background: rgba(255, 255, 255, .18);
        border: 1px solid rgba(255, 255, 255, .3);
        -webkit-backdrop-filter: blur(10px);
        backdrop-filter: blur(10px);
        opacity: 0;
        transform: scale(.8);
        transition: opacity .3s, transform .3s;
    }

    .gl-zoom .gl-i {
        width: 1.2rem;
        height: 1.2rem;
    }

    .gl-new {
        position: absolute;
        top: .8rem;
        left: .8rem;
        z-index: 3;
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        padding: .35rem .8rem;
        border-radius: 9999px;
        font-size: .68rem;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
        color: #06163a;
        background: linear-gradient(90deg, #22D3EE, #93c5fd);
        box-shadow: 0 8px 16px -8px rgba(34, 211, 238, .8);
    }

    .gl-new .gl-i {
        width: .85rem;
        height: .85rem;
    }

    @media (hover: hover) {
        .gl-item:hover {
            transform: translateY(-8px);
            box-shadow: 0 34px 50px -22px rgba(11, 42, 91, .7);
        }

        .gl-item:hover .gl-zoom {
            opacity: 1;
            transform: scale(1);
        }

        .gl-item:hover .gl-cap {
            transform: translateY(-2px);
        }
    }

    @media (hover: none) {
        .gl-zoom {
            opacity: .95;
            transform: none;
            width: 2.3rem;
            height: 2.3rem;
        }
    }

    /* Pagination */
    .gl-pager {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: .5rem;
        margin-top: 2.6rem;
    }

    .gl-pg {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .45rem;
        min-width: 2.9rem;
        min-height: 2.9rem;
        padding: .5rem 1rem;
        border-radius: 9999px;
        font-weight: 800;
        font-size: .88rem;
        background: #fff;
        color: var(--n);
        border: 1.5px solid var(--line);
        transition: all .25s;
    }

    a.gl-pg:hover {
        transform: translateY(-2px);
        border-color: var(--b);
        color: var(--b);
    }

    .gl-pg.active {
        color: #fff;
        border-color: transparent;
        background: linear-gradient(120deg, var(--b), #4f8dff);
        box-shadow: 0 12px 22px -12px rgba(30, 107, 255, .9);
    }

    .gl-pg.off {
        opacity: .45;
    }

    .gl-pg.p {
        border-color: #f1d9a6;
    }

    .gl-pg.p.active {
        border-color: transparent;
    }

    .gl-pg .tx {
        display: none;
    }

    @media (min-width: 640px) {
        .gl-pg .tx {
            display: inline;
        }
    }

    .gl-legend {
        margin: 1rem 0 0;
        text-align: center;
        font-size: .78rem;
        font-weight: 600;
        color: #7b89a6;
    }

    .gl-empty {
        margin-top: 1.6rem;
        padding: 4rem 1.5rem;
        text-align: center;
        border-radius: 1.7rem;
        background: #fff;
        border: 2px dashed #cdd8ee;
    }

    .gl-empty .ib {
        display: grid;
        place-items: center;
        width: 5rem;
        height: 5rem;
        margin: 0 auto 1.2rem;
        border-radius: 1.6rem;
        color: var(--b);
        background: #eaf1ff;
        animation: glFloat 4s ease-in-out infinite alternate;
    }

    .gl-empty .ib .gl-i {
        width: 2.4rem;
        height: 2.4rem;
    }

    .gl-empty h3 {
        margin: 0;
        font-size: 1.4rem;
        font-weight: 800;
        color: var(--n);
    }

    .gl-empty p {
        margin: .6rem 0 0;
        color: var(--mut);
    }

    /* =========================================
       LIGHTBOX - PERBAIKAN TAMPILAN
       ========================================= */

    .gl-lb {
        position: fixed;
        inset: 0;
        z-index: 10000;
        display: none;
        flex-direction: column;
        width: 100%;
        height: 100vh;
        height: 100dvh;
        min-height: 0;
        overflow: hidden;
        background: rgba(5, 12, 30, .97);
        -webkit-backdrop-filter: blur(6px);
        backdrop-filter: blur(6px);
        font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif;
        color: #fff;
    }

    .gl-lb.open {
        display: flex !important;
        flex-direction: column;
        width: 100%;
        height: 100vh;
        height: 100dvh;
        min-height: 0;
        animation: glFade .25s ease both;
    }

    .gl-lb,
    .gl-lb * {
        box-sizing: border-box;
    }

    /* Toolbar atas */
    .gl-lb .gl-top {
        position: relative;
        z-index: 4;
        display: flex;
        flex: 0 0 auto;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
        width: 100%;
        min-width: 0;
        padding: .65rem 1rem;
        background: linear-gradient(to bottom, rgba(0, 0, 0, .6), transparent);
    }

    .gl-ct {
        flex: none;
        padding: .35rem .8rem;
        border-radius: 9999px;
        font-size: .78rem;
        font-weight: 800;
        font-variant-numeric: tabular-nums;
        background: rgba(255, 255, 255, .14);
    }

    .gl-tools {
        display: flex;
        align-items: center;
        gap: .35rem;
        flex: none;
    }

    .gl-tool {
        display: grid;
        place-items: center;
        width: 2.6rem;
        height: 2.6rem;
        border: 0;
        border-radius: .85rem;
        cursor: pointer;
        color: #fff;
        background: rgba(255, 255, 255, .12);
        transition: background .2s, transform .2s;
    }

    .gl-tool:hover {
        background: rgba(255, 255, 255, .26);
        transform: translateY(-1px);
    }

    .gl-tool .gl-i {
        width: 1.2rem;
        height: 1.2rem;
    }

    .gl-tool.close {
        background: rgba(244, 63, 94, .88);
    }

    .gl-tool.close:hover {
        background: #f43f5e;
    }

    .gl-pct {
        min-width: 3.3rem;
        text-align: center;
        font-size: .8rem;
        font-weight: 800;
        font-variant-numeric: tabular-nums;
        opacity: .85;
    }

    /* AREA FOTO UTAMA */
    .gl-lb .gl-view {
        position: relative;
        z-index: 1;
        display: flex;
        flex: 1 1 0%;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: auto;
        min-width: 0;
        min-height: 0;
        padding: .5rem 4.5rem;
        overflow: hidden;
        touch-action: none;
        cursor: zoom-in;
    }

    .gl-lb .gl-view.is-zoomed {
        cursor: grab;
    }

    .gl-lb .gl-view.is-zoomed:active {
        cursor: grabbing;
    }

    /* FOTO SELALU UTUH DAN PROPORSIONAL */
    .gl-lb .gl-view img {
        display: block;
        flex: 0 1 auto;
        width: auto;
        height: auto;
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        object-position: center;
        margin: auto;
        border-radius: .5rem;
        box-shadow: 0 30px 70px -20px rgba(0, 0, 0, .8);
        user-select: none;
        -webkit-user-drag: none;
        will-change: transform;
    }

    /* Navigasi foto */
    .gl-lb .gl-nav {
        position: absolute;
        top: 50%;
        z-index: 5;
        display: grid;
        place-items: center;
        width: 3.2rem;
        height: 3.2rem;
        margin-top: 0;
        border: 0;
        border-radius: 9999px;
        cursor: pointer;
        color: #fff;
        background: rgba(255, 255, 255, .14);
        transform: translateY(-50%);
        transition: background .2s, transform .2s;
    }

    .gl-lb .gl-nav:hover {
        background: rgba(30, 107, 255, .85);
        transform: translateY(-50%) scale(1.05);
    }

    .gl-lb .gl-nav .gl-i {
        width: 1.4rem;
        height: 1.4rem;
    }

    .gl-lb .gl-nav.prev {
        left: 1rem;
    }

    .gl-lb .gl-nav.next {
        right: 1rem;
    }

    /* Keterangan bawah */
    .gl-lb .gl-bot {
        position: relative;
        z-index: 4;
        flex: 0 0 auto;
        width: 100%;
        padding: .55rem 1rem max(.8rem, env(safe-area-inset-bottom));
        text-align: center;
        background: linear-gradient(to top, rgba(0, 0, 0, .55), transparent);
    }

    .gl-lb .gl-bot h3 {
        margin: 0;
        font-size: 1.05rem;
        font-weight: 800;
        line-height: 1.4;
    }

    .gl-lb .gl-bot p {
        margin: .25rem 0 0;
        font-size: .82rem;
        line-height: 1.4;
        opacity: .75;
    }

    .gl-lb .gl-bot small {
        display: block;
        margin-top: .35rem;
        font-size: .72rem;
        line-height: 1.4;
        opacity: .5;
    }

    /* HP */
    @media (max-width: 640px) {
        .gl-lb .gl-top {
            gap: .3rem;
            padding: .45rem .5rem;
        }

        .gl-lb .gl-tools {
            gap: .2rem;
        }

        .gl-lb .gl-tool {
            width: 2.2rem;
            height: 2.2rem;
        }

        .gl-lb .gl-pct {
            min-width: 2.5rem;
            font-size: .7rem;
        }

        .gl-lb .gl-view {
            padding: .4rem;
        }

        .gl-lb .gl-nav {
            top: 50%;
            bottom: auto;
            width: 2.5rem;
            height: 2.5rem;
        }

        .gl-lb .gl-nav.prev {
            left: .35rem;
        }

        .gl-lb .gl-nav.next {
            right: .35rem;
        }

        .gl-lb .gl-bot {
            padding: .4rem .6rem max(.6rem, env(safe-area-inset-bottom));
        }

        .gl-lb .gl-bot h3 {
            font-size: .95rem;
        }

        .gl-lb .gl-bot p {
            font-size: .75rem;
        }

        .gl-lb .gl-bot small {
            font-size: .65rem;
        }
    }

    /* Desktop dengan tinggi layar pendek */
    @media (min-width: 641px) and (max-height: 600px) {
        .gl-lb .gl-top {
            padding: .35rem .8rem;
        }

        .gl-lb .gl-tool {
            width: 2.25rem;
            height: 2.25rem;
        }

        .gl-lb .gl-bot {
            padding: .3rem .8rem .45rem;
        }

        .gl-lb .gl-bot small {
            margin-top: .2rem;
        }
    }

    /* Animasi */
    @keyframes glLetter {
        from {
            opacity: 0;
            transform: translateY(60%) rotateX(-75deg) scale(.88);
            filter: blur(10px);
        }
        to {
            opacity: 1;
            transform: none;
            filter: blur(0);
        }
    }

    @keyframes glWave {
        from { background-position: 0% 0; }
        to { background-position: 300% 0; }
    }

    @keyframes glUp {
        from {
            opacity: 0;
            transform: translateY(24px);
        }
        to {
            opacity: 1;
            transform: none;
        }
    }

    @keyframes glRise {
        from {
            opacity: 0;
            transform: translateY(28px);
        }
        to {
            opacity: 1;
            transform: none;
        }
    }

    @keyframes glIn {
        from {
            opacity: 0;
            transform: translateY(18px) scale(.97);
        }
        to {
            opacity: 1;
            transform: none;
        }
    }

    @keyframes glLine {
        to {
            width: clamp(8rem, 24vw, 16rem);
        }
    }

    @keyframes glShine {
        0%, 55% { left: -60%; }
        100% { left: 140%; }
    }

    @keyframes glSpin {
        to { transform: rotate(360deg); }
    }

    @keyframes glSpinC {
        to { transform: translate(-50%, -50%) rotate(360deg); }
    }

    @keyframes glFloat {
        from { transform: translateY(0); }
        to { transform: translateY(-14px); }
    }

    @keyframes glSlide {
        from { background-position: 0 0; }
        to { background-position: 100% 0; }
    }

    @keyframes glFade {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @media (prefers-reduced-motion: reduce) {
        .gl *,
        .gl *::before,
        .gl *::after,
        .gl-lb {
            animation: none !important;
            transition: none !important;
        }

        .gl-eyebrow,
        .gl-l,
        .gl-sub,
        .gl-heroact,
        .gl-stats {
            opacity: 1 !important;
            transform: none !important;
            filter: none !important;
        }

        .gl-uline {
            width: clamp(8rem, 24vw, 16rem);
        }

        .gl-js .gl-rv {
            opacity: 1;
        }

        .gl-item img {
            top: 0;
            height: 100%;
        }
    }
</style>

    <!-- ================= HERO ================= -->

    <section class="gl-hero" id="glHero">
        <div class="gl-aurora"></div>
        <div class="gl-dots"></div>
        <div class="gl-ring"></div>
        <div class="gl-ring b"></div>

        <div class="gl-ft" style="--k: 30; top: 16%; left: 6%">
            <span class="gl-ftin" style="--c: #60a5fa">{!! $ico($I['camera']) !!}</span>
        </div>

        <div class="gl-ft" style="--k: -26; top: 22%; right: 7%">
            <span class="gl-ftin" style="--c: #34D399; --dl: -2s">{!! $ico($I['image']) !!}</span>
        </div>

        <div class="gl-ft" style="--k: 20; top: 58%; left: 10%">
            <span class="gl-ftin" style="--c: #fb7185; --dl: -4s">{!! $ico($I['heart']) !!}</span>
        </div>

        <div class="gl-ft" style="--k: -34; top: 54%; right: 9%">
            <span class="gl-ftin" style="--c: #FCD34D; --dl: -1s">{!! $ico($I['spark']) !!}</span>
        </div>

        <div class="gl-wrap" style="position: relative; z-index: 1;">
            <span class="gl-eyebrow">
                {!! $ico($I['camera']) !!}
                <span>Galeri foto Naposo</span>
            </span>

            <h1 class="gl-title" aria-label="Dokumentasi Kegiatan">
                <span class="gl-line" aria-hidden="true">
                    <span class="gl-w">
                        @foreach(mb_str_split('Dokumentasi') as $ch)
                            <span class="gl-l a" style="--i: {{ $glI++ }}">{{ $ch }}</span>
                        @endforeach
                    </span>
                </span>

                <span class="gl-line" aria-hidden="true">
                    <span class="gl-w">
                        @foreach(mb_str_split('Kegiatan') as $ch)
                            <span class="gl-l b" style="--i: {{ $glI++ }}">{{ $ch }}</span>
                        @endforeach
                    </span>
                </span>
            </h1>

            <span class="gl-uline" aria-hidden="true"></span>

            <p class="gl-sub">
                Momen-momen <b>berharga</b> dalam setiap kegiatan Naposo Ekklesia,
                dikumpulkan dalam satu <b>galeri</b>.
            </p>

            <div class="gl-heroact">
                <a href="#galeri" class="gl-btn" data-gl-jump>
                    {!! $ico($I['arrow']) !!}
                    <span>Lihat galeri</span>
                </a>
            </div>

            <dl class="gl-stats">
                @foreach($glStats as $st)
                    <div class="gl-stat" style="--c: {{ $st['c'] }}">
                        <span class="ic">{!! $ico($st['i']) !!}</span>
                        <dd class="num" data-gl-count="{{ $st['value'] }}">
                            {{ number_format($st['value'], 0, ',', '.') }}
                        </dd>
                        <dt class="lab">{{ $st['label'] }}</dt>
                    </div>
                @endforeach
            </dl>
        </div>

        <div class="gl-wave" aria-hidden="true">
            <svg viewBox="0 0 1440 100" preserveAspectRatio="none">
                <path fill="#f3f6fc" d="M0 60 C 240 110 480 10 720 40 C 960 70 1200 110 1440 50 L1440 100 L0 100 Z"/>
            </svg>
        </div>
    </section>

    <!-- ================= GALERI ================= -->

    <div class="gl-main">
        <div class="gl-wrap" id="galeri">

            @if($current)

                @php
                    $type = $current['type'];
                    $photos = $current['photos'];
                    $n = $photos->count();

                    $typeNo = $type === 'landscape' ? $page : $page - $lPages;
                    $typeTotal = $type === 'landscape' ? $lPages : $pPages;

                    if ($type === 'landscape') {
                        $cols = $n <= 3 ? $n : ($n === 4 ? 2 : 3);
                        $maxRem = $cols * 27;
                    } else {
                        $cols = $n <= 4 ? $n : ($n <= 6 ? 3 : 4);
                        $maxRem = $cols * 19;
                    }

                    $cols = max(1, $cols);
                @endphp

                <div class="gl-panel gl-rv">
                    <nav class="gl-seg" aria-label="Jenis foto">

                        @if($lPages > 0)
                            <a href="{{ $pageUrl(1) }}"
                               class="{{ $type === 'landscape' ? 'on' : '' }}"
                               @if($type === 'landscape') aria-current="page" @endif>
                                {!! $ico($I['land']) !!}
                                Landscape
                                <span class="n">{{ $landscape->count() }}</span>
                            </a>
                        @endif

                        @if($pPages > 0)
                            <a href="{{ $pageUrl($lPages + 1) }}"
                               class="{{ $type === 'portrait' ? 'on' : '' }}"
                               @if($type === 'portrait') aria-current="page" @endif>
                                {!! $ico($I['port']) !!}
                                Potret
                                <span class="n">{{ $portrait->count() }}</span>
                            </a>
                        @endif

                    </nav>

                    <p class="gl-info">
                        <span>
                            {!! $ico($I['layers']) !!}
                            Foto {{ $type === 'landscape' ? 'landscape' : 'potret' }}
                        </span>

                        <span>
                            Halaman <strong>{{ $typeNo }}</strong>
                            dari <strong>{{ $typeTotal }}</strong>
                        </span>

                        <span>
                            <strong>{{ $all->count() }}</strong> foto seluruhnya
                        </span>
                    </p>
                </div>

                <div class="gl-grid gl-{{ $type }}"
                     id="glGrid"
                     style="--cols: {{ $cols }}; max-width: {{ $maxRem }}rem;">

                    @foreach($photos as $photo)

                        @php
                            $dt = $photo->taken_at
                                ? $photo->taken_at->copy()->locale('id')->translatedFormat('j F Y')
                                : null;

                            $dtLong = $photo->taken_at
                                ? $photo->taken_at->copy()->locale('id')->translatedFormat('l, j F Y')
                                : null;
                        @endphp

                        <button type="button"
                                class="gl-item"
                                style="--d: {{ $loop->index * 0.07 }}s"
                                data-src="{{ Storage::url($photo->image_path) }}"
                                data-title="{{ $photo->title }}"
                                data-date="{{ $dtLong }}"
                                data-activity="{{ $photo->activity?->title }}"
                                aria-label="Buka foto: {{ $photo->title }}">

                            <img src="{{ Storage::url($photo->image_path) }}"
                                 alt="{{ $photo->title }}"
                                 @if($loop->first)
                                     fetchpriority="high"
                                 @else
                                     loading="lazy"
                                 @endif
                                 decoding="async">

                            <span class="gl-shade"></span>

                            @if($loop->first && $page === 1)
                                <span class="gl-new">
                                    {!! $ico($I['spark']) !!}
                                    Terbaru
                                </span>
                            @endif

                            <span class="gl-zoom" aria-hidden="true">
                                {!! $ico($I['expand']) !!}
                            </span>

                            <span class="gl-cap">
                                <strong>{{ $photo->title }}</strong>

                                <span class="gl-meta">
                                    @if($dt)
                                        <span>
                                            {!! $ico($I['cal']) !!}
                                            <em>{{ $dt }}</em>
                                        </span>
                                    @endif

                                    @if($photo->activity)
                                        <span>
                                            {!! $ico($I['users']) !!}
                                            <em>{{ $photo->activity->title }}</em>
                                        </span>
                                    @endif
                                </span>
                            </span>
                        </button>

                    @endforeach

                </div>

                @if($totalPages > 1)

                    <nav class="gl-pager" aria-label="Halaman galeri">

                        @if($page > 1)
                            <a href="{{ $pageUrl($page - 1) }}" class="gl-pg" rel="prev">
                                {!! $ico($I['chl']) !!}
                                <span class="tx">Sebelumnya</span>
                            </a>
                        @else
                            <span class="gl-pg off" aria-disabled="true">
                                {!! $ico($I['chl']) !!}
                                <span class="tx">Sebelumnya</span>
                            </span>
                        @endif

                        @for($i = 1; $i <= $totalPages; $i++)

                            @php
                                $isL = $pagesList[$i - 1]['type'] === 'landscape';
                                $label = $isL ? 'L'.$i : 'P'.($i - $lPages);
                            @endphp

                            @if($i === $page)
                                <span class="gl-pg active {{ $isL ? '' : 'p' }}"
                                      aria-current="page">
                                    {{ $label }}
                                </span>
                            @else
                                <a href="{{ $pageUrl($i) }}"
                                   class="gl-pg {{ $isL ? '' : 'p' }}"
                                   aria-label="Halaman {{ $label }}">
                                    {{ $label }}
                                </a>
                            @endif

                        @endfor

                        @if($page < $totalPages)
                            <a href="{{ $pageUrl($page + 1) }}" class="gl-pg" rel="next">
                                <span class="tx">Berikutnya</span>
                                {!! $ico($I['chr']) !!}
                            </a>
                        @else
                            <span class="gl-pg off" aria-disabled="true">
                                <span class="tx">Berikutnya</span>
                                {!! $ico($I['chr']) !!}
                            </span>
                        @endif

                    </nav>

                    <p class="gl-legend">
                        L = halaman Landscape &middot; P = halaman Potret
                    </p>

                @endif

                <!-- LIGHTBOX -->
                <div class="gl-lb"
                     id="glLb"
                     role="dialog"
                     aria-modal="true"
                     aria-hidden="true"
                     aria-label="Pratinjau foto">

                    <div class="gl-top">

                        <span class="gl-ct" id="glCount">1 / 1</span>

                        <div class="gl-tools">

                            <button type="button"
                                    class="gl-tool"
                                    id="glOut"
                                    aria-label="Perkecil"
                                    title="Perkecil (-)">
                                {!! $ico($I['zout']) !!}
                            </button>

                            <span class="gl-pct" id="glPct" aria-live="polite">
                                100%
                            </span>

                            <button type="button"
                                    class="gl-tool"
                                    id="glIn"
                                    aria-label="Perbesar"
                                    title="Perbesar (+)">
                                {!! $ico($I['zin']) !!}
                            </button>

                            <button type="button"
                                    class="gl-tool"
                                    id="glReset"
                                    aria-label="Kembalikan ukuran"
                                    title="Kembalikan (0)">
                                {!! $ico($I['reset']) !!}
                            </button>

                            <a class="gl-tool"
                               id="glDl"
                               href="#"
                               download
                               aria-label="Unduh foto"
                               title="Unduh">
                                {!! $ico($I['down']) !!}
                            </a>

                            <button type="button"
                                    class="gl-tool close"
                                    id="glClose"
                                    aria-label="Tutup"
                                    title="Tutup (Esc)">
                                {!! $ico($I['x']) !!}
                            </button>

                        </div>
                    </div>

                    <button type="button"
                            class="gl-nav prev"
                            id="glPrev"
                            aria-label="Foto sebelumnya">
                        {!! $ico($I['chl']) !!}
                    </button>

                    <button type="button"
                            class="gl-nav next"
                            id="glNext"
                            aria-label="Foto berikutnya">
                        {!! $ico($I['chr']) !!}
                    </button>

                    <div class="gl-view" id="glView">
                        <img id="glImg" src="" alt="" draggable="false">
                    </div>

                    <div class="gl-bot">
                        <h3 id="glTitle"></h3>
                        <p id="glMeta"></p>
                        <small>
                            Scroll untuk zoom &middot;
                            seret untuk menggeser &middot;
                            klik dua kali untuk memperbesar &middot;
                            panah untuk pindah foto
                        </small>
                    </div>

                </div>

            @else

                <div class="gl-empty" style="margin-top: -3rem; position: relative; z-index: 2;">
                    <div class="ib">{!! $ico($I['camera']) !!}</div>
                    <h3>Belum ada foto</h3>
                    <p>Foto kegiatan akan ditambahkan segera.</p>
                </div>

            @endif

        </div>
    </div>

</div>

<script>
(function () {

    var root = document.getElementById('gl');

    if (!root) return;

    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var fine = window.matchMedia('(pointer: fine)').matches;

    function fmt(n) {
        return Math.round(n).toLocaleString('id-ID');
    }

    // Angka ringkasan menghitung naik
    root.querySelectorAll('[data-gl-count]').forEach(function (el) {

        var target = parseInt(el.getAttribute('data-gl-count'), 10) || 0;

        if (reduce || target <= 0) {
            el.textContent = fmt(target);
            return;
        }

        el.textContent = '0';

        setTimeout(function () {

            var start = null;
            var dur = 1500;

            function tick(t) {

                if (start === null) start = t;

                var p = Math.min(1, (t - start) / dur);

                el.textContent = fmt(target * (1 - Math.pow(1 - p, 3)));

                if (p < 1) {
                    requestAnimationFrame(tick);
                }
            }

            requestAnimationFrame(tick);

        }, 1750);

    });

    // Animasi saat digulir
    var rv = root.querySelectorAll('.gl-rv');

    if ('IntersectionObserver' in window) {

        var io = new IntersectionObserver(function (es) {

            es.forEach(function (e) {

                if (e.isIntersecting) {
                    e.target.classList.add('is-in');
                    io.unobserve(e.target);
                }

            });

        }, { threshold: 0.1 });

        rv.forEach(function (el) {
            io.observe(el);
        });

    } else {

        rv.forEach(function (el) {
            el.classList.add('is-in');
        });

    }

    // Tombol lihat galeri
    root.querySelectorAll('[data-gl-jump]').forEach(function (a) {

        a.addEventListener('click', function (e) {

            var t = document.querySelector(a.getAttribute('href'));

            if (!t) return;

            e.preventDefault();

            t.scrollIntoView({
                behavior: reduce ? 'auto' : 'smooth',
                block: 'start'
            });

        });

    });

    // Ikon hero mengikuti kursor
    var hero = document.getElementById('glHero');

    if (hero && fine && !reduce) {

        hero.addEventListener('pointermove', function (e) {

            var r = hero.getBoundingClientRect();

            hero.style.setProperty(
                '--px',
                (((e.clientX - r.left) / r.width - .5) * 2).toFixed(3)
            );

            hero.style.setProperty(
                '--py',
                (((e.clientY - r.top) / r.height - .5) * 2).toFixed(3)
            );

        });

        hero.addEventListener('pointerleave', function () {

            hero.style.setProperty('--px', 0);
            hero.style.setProperty('--py', 0);

        });

    }

    /* ---------- Paralaks foto kartu ---------- */

    var grid = document.getElementById('glGrid');

    var cards = grid
        ? [].slice.call(grid.querySelectorAll('.gl-item'))
        : [];

    if (!reduce && cards.length) {

        var SHIFT = 0.06;
        var visible = new Set();
        var ticking = false;

        function update() {

            ticking = false;

            var vh = window.innerHeight;

            visible.forEach(function (card) {

                var im = card.querySelector('img');

                if (!im) return;

                var r = card.getBoundingClientRect();

                var p = Math.max(
                    -1,
                    Math.min(
                        1,
                        ((r.top + r.height / 2) - vh / 2) /
                        (vh / 2 + r.height / 2)
                    )
                );

                im.style.transform =
                    'translate3d(0,' +
                    (-p * r.height * SHIFT).toFixed(1) +
                    'px,0)';

            });

        }

        function request() {

            if (!ticking) {
                ticking = true;
                requestAnimationFrame(update);
            }

        }

        if ('IntersectionObserver' in window) {

            var vio = new IntersectionObserver(function (es) {

                es.forEach(function (e) {

                    if (e.isIntersecting) {
                        visible.add(e.target);
                    } else {
                        visible.delete(e.target);
                    }

                });

                request();

            }, { rootMargin: '120px' });

            cards.forEach(function (c) {
                vio.observe(c);
            });

        } else {

            cards.forEach(function (c) {
                visible.add(c);
            });

        }

        window.addEventListener('scroll', request, { passive: true });
        window.addEventListener('resize', request);

        update();

    }

    /* ---------- LIGHTBOX ---------- */

    var lb = document.getElementById('glLb');

    if (!lb || !cards.length) return;

    // Pindahkan ke body agar fixed tidak terpengaruh kontainer
    document.body.appendChild(lb);

    var view = document.getElementById('glView');
    var img = document.getElementById('glImg');

    var pct = document.getElementById('glPct');
    var cnt = document.getElementById('glCount');

    var ttl = document.getElementById('glTitle');
    var meta = document.getElementById('glMeta');

    var dl = document.getElementById('glDl');
    var closeBtn = document.getElementById('glClose');

    var MIN = 1;
    var MAX = 5;

    var s = 1;
    var tx = 0;
    var ty = 0;

    var cur = 0;
    var moved = 0;
    var sx = 0;

    var pinch = null;
    var lastFocus = null;

    var pts = new Map();

    // Batas pergerakan foto
    function clamp() {

        var w = img.offsetWidth * s;
        var h = img.offsetHeight * s;

        var mx = Math.max(0, (w - view.clientWidth) / 2);
        var my = Math.max(0, (h - view.clientHeight) / 2);

        tx = Math.min(mx, Math.max(-mx, tx));
        ty = Math.min(my, Math.max(-my, ty));

    }

    // Terapkan zoom dan posisi
    function apply(anim) {

        clamp();

        img.style.transition = (anim && !reduce)
            ? 'transform .28s cubic-bezier(.22,.8,.25,1)'
            : 'none';

        img.style.transform =
            'translate3d(' + tx + 'px,' + ty + 'px,0) scale(' + s + ')';

        pct.textContent = Math.round(s * 100) + '%';

        view.classList.toggle('is-zoomed', s > 1.001);

    }

    // Zoom berdasarkan titik kursor
    function zoomAt(ns, cx, cy, anim) {

        ns = Math.min(MAX, Math.max(MIN, ns));

        var r = view.getBoundingClientRect();

        var px = cx - (r.left + r.width / 2);
        var py = cy - (r.top + r.height / 2);

        var k = ns / s;

        tx = px - (px - tx) * k;
        ty = py - (py - ty) * k;

        s = ns;

        if (s <= 1.001) {
            s = 1;
            tx = 0;
            ty = 0;
        }

        apply(anim);

    }

    function mid() {

        var r = view.getBoundingClientRect();

        return {
            x: r.left + r.width / 2,
            y: r.top + r.height / 2
        };

    }

    function reset(anim) {

        s = 1;
        tx = 0;
        ty = 0;

        apply(anim);

    }

    // Menampilkan foto
    function show(i) {

        cur = (i + cards.length) % cards.length;

        var d = cards[cur].dataset;

        img.src = d.src;
        img.alt = d.title;

        ttl.textContent = d.title;

        meta.textContent = [
            d.date,
            d.activity
        ].filter(Boolean).join(' · ');

        cnt.textContent = (cur + 1) + ' / ' + cards.length;

        dl.href = d.src;

        dl.setAttribute(
            'download',
            (d.title || 'foto')
                .toLowerCase()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-|-$/g, '') + '.jpg'
        );

        reset(false);

    }

    // Buka lightbox
    function openLb(i) {

        lastFocus = document.activeElement;

        show(i);

        lb.classList.add('open');
        lb.setAttribute('aria-hidden', 'false');

        document.documentElement.style.overflow = 'hidden';

        closeBtn.focus();

    }

    // Tutup lightbox
    function closeLb() {

        lb.classList.remove('open');

        lb.setAttribute('aria-hidden', 'true');

        document.documentElement.style.overflow = '';

        img.src = '';

        pts.clear();
        pinch = null;

        if (lastFocus && lastFocus.focus) {
            lastFocus.focus();
        }

    }

    // Klik foto
    cards.forEach(function (el, i) {

        el.addEventListener('click', function () {
            openLb(i);
        });

    });

    // Tombol tutup
    closeBtn.addEventListener('click', closeLb);

    // Navigasi
    document.getElementById('glPrev').addEventListener('click', function () {
        show(cur - 1);
    });

    document.getElementById('glNext').addEventListener('click', function () {
        show(cur + 1);
    });

    // Zoom in
    document.getElementById('glIn').addEventListener('click', function () {

        var c = mid();

        zoomAt(s * 1.4, c.x, c.y, true);

    });

    // Zoom out
    document.getElementById('glOut').addEventListener('click', function () {

        var c = mid();

        zoomAt(s / 1.4, c.x, c.y, true);

    });

    // Reset zoom
    document.getElementById('glReset').addEventListener('click', function () {
        reset(true);
    });

    // Foto selesai dimuat
    img.addEventListener('load', function () {
        apply(false);
    });

    // Zoom dengan scroll mouse
    view.addEventListener('wheel', function (e) {

        e.preventDefault();

        zoomAt(
            s * Math.exp(-e.deltaY * 0.0018),
            e.clientX,
            e.clientY,
            false
        );

    }, { passive: false });

    // Mulai drag atau pinch
    view.addEventListener('pointerdown', function (e) {

        view.setPointerCapture(e.pointerId);

        pts.set(e.pointerId, {
            x: e.clientX,
            y: e.clientY
        });

        moved = 0;
        sx = e.clientX;

        if (pts.size === 2) {

            var a = Array.from(pts.values());

            pinch = {
                d: Math.hypot(
                    a[0].x - a[1].x,
                    a[0].y - a[1].y
                ) || 1,
                s: s
            };

        }

    });

    // Pergerakan pointer
    view.addEventListener('pointermove', function (e) {

        var p = pts.get(e.pointerId);

        if (!p) return;

        var dx = e.clientX - p.x;
        var dy = e.clientY - p.y;

        p.x = e.clientX;
        p.y = e.clientY;

        moved += Math.abs(dx) + Math.abs(dy);

        if (pts.size === 2 && pinch) {

            var a = Array.from(pts.values());

            var dist = Math.hypot(
                a[0].x - a[1].x,
                a[0].y - a[1].y
            );

            zoomAt(
                pinch.s * dist / pinch.d,
                (a[0].x + a[1].x) / 2,
                (a[0].y + a[1].y) / 2,
                false
            );

        } else if (s > 1.001) {

            tx += dx;
            ty += dy;

            apply(false);

        }

    });

    // Selesaikan drag
    function end(e, ok) {

        var wasSingle = pts.size === 1;

        pts.delete(e.pointerId);

        if (pts.size < 2) {
            pinch = null;
        }

        if (!ok || !wasSingle || s > 1.001) {
            return;
        }

        var dx = e.clientX - sx;

        if (Math.abs(dx) > 60) {

            // Geser untuk pindah foto
            show(dx < 0 ? cur + 1 : cur - 1);

        } else if (moved < 6 && e.target === view) {

            // Klik area gelap untuk menutup
            closeLb();

        }

    }

    view.addEventListener('pointerup', function (e) {
        end(e, true);
    });

    view.addEventListener('pointercancel', function (e) {
        end(e, false);
    });

    // Klik dua kali untuk zoom
    view.addEventListener('dblclick', function (e) {

        if (s > 1.001) {
            reset(true);
        } else {
            zoomAt(2.5, e.clientX, e.clientY, true);
        }

    });

    // Klik latar lightbox
    lb.addEventListener('click', function (e) {

        if (e.target === lb) {
            closeLb();
        }

    });

    // Keyboard
    document.addEventListener('keydown', function (e) {

        if (!lb.classList.contains('open')) return;

        var c = mid();

        if (e.key === 'Escape') {

            closeLb();

        } else if (e.key === '+' || e.key === '=') {

            zoomAt(s * 1.4, c.x, c.y, true);

        } else if (e.key === '-' || e.key === '_') {

            zoomAt(s / 1.4, c.x, c.y, true);

        } else if (e.key === '0') {

            reset(true);

        } else if (e.key === 'ArrowLeft' && s <= 1.001) {

            show(cur - 1);

        } else if (e.key === 'ArrowRight' && s <= 1.001) {

            show(cur + 1);

        } else if (s > 1.001 && e.key.indexOf('Arrow') === 0) {

            e.preventDefault();

            if (e.key === 'ArrowLeft') tx += 60;
            if (e.key === 'ArrowRight') tx -= 60;
            if (e.key === 'ArrowUp') ty += 60;
            if (e.key === 'ArrowDown') ty -= 60;

            apply(true);

        } else if (e.key === 'Tab') {

            var f = [].slice.call(
                lb.querySelectorAll('button, a[href]')
            );

            if (!f.length) return;

            var first = f[0];
            var last = f[f.length - 1];

            if (e.shiftKey && document.activeElement === first) {

                e.preventDefault();
                last.focus();

            } else if (!e.shiftKey && document.activeElement === last) {

                e.preventDefault();
                first.focus();

            }

        }

    });

    // Penyesuaian ukuran saat layar berubah
    window.addEventListener('resize', function () {

        if (lb.classList.contains('open')) {

            reset(false);

        }

    });

})();
</script>

<x-footer />

@endsection
