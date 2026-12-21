@extends('layouts.app')

@section('title', 'Tentang Kami - Naposo Ekklesia HKBP Mahanaim')

@section('content')
<x-navbar />
<div class="h-20"></div>

@php
    /* ---------- Data bersama untuk hero & bagan BPH ---------- */
    $jumlahAnggota = max(0, (int) \App\Models\Setting::get('jumlah_anggota', 100));

    $bphAll = \App\Models\BoardMember::orderBy('sort_order')->get();

    $isKetua = fn ($m) => mb_strtolower(trim($m->position)) === 'ketua';
    $isWakil = fn ($m) => str_starts_with(mb_strtolower(trim($m->position)), 'wakil ketua');
    $isInti  = fn ($m) => (bool) preg_match('/sekretaris|bendahara/i', $m->position);

    $bphKetua   = $bphAll->filter($isKetua)->values();
    $bphWakil   = $bphAll->filter($isWakil)->values();
    $bphInti    = $bphAll->filter(fn ($m) => !$isKetua($m) && !$isWakil($m) && $isInti($m))->values();
    $bphLainnya = $bphAll->filter(fn ($m) => !$isKetua($m) && !$isWakil($m) && !$isInti($m))->values();

    // Jumlah seksi pelayanan = jumlah koordinator seksi di struktur BPH
    $jumlahSeksi = $bphLainnya->count();
@endphp

<!-- ============================================================
     HERO: teks tegas di kiri, mosaik 3 foto muncul berurutan di kanan
     ============================================================ -->
<section class="relative overflow-hidden bg-[#071329] text-white">
    <div class="pointer-events-none absolute inset-y-0 right-0 hidden w-1/2 bg-gradient-to-l from-blue-bright/20 to-transparent lg:block"></div>

    <div class="relative z-10 mx-auto grid max-w-7xl items-center gap-12 px-4 py-14 sm:px-6 lg:grid-cols-12 lg:gap-10 lg:px-8 lg:py-24">
        <!-- Teks -->
        <div class="lg:col-span-6">
            <p class="hero-up flex items-center gap-3 text-sm font-semibold text-cyan-bright" style="--d:100ms">
                <span class="h-px w-10 bg-cyan-bright"></span>
                Pemuda-pemudi HKBP Mahanaim Batam
            </p>

            <h1 class="hero-up mt-5 text-4xl font-black leading-[1.05] tracking-tight sm:text-5xl lg:text-[3.6rem]" style="--d:220ms">
                Naposo Ekklesia,
                <span class="block text-cyan-bright">bertumbuh dan melayani bersama.</span>
            </h1>

            <p class="hero-up mt-6 max-w-xl text-base leading-relaxed text-slate-300 sm:text-lg" style="--d:340ms">
                Wadah persekutuan, pertumbuhan iman, dan ruang berkarya bagi pemuda-pemudi Kristen yang berakar dalam Kristus dan berbuah bagi sesama.
            </p>

            <div class="hero-up mt-8 flex flex-wrap gap-3" style="--d:460ms">
                <a href="#momen" class="rounded-full bg-blue-bright px-7 py-3.5 text-sm font-bold text-white shadow-lg shadow-blue-bright/30 transition duration-300 hover:-translate-y-0.5 hover:bg-cyan-bright hover:text-navy-dark">
                    Lihat momen kami
                </a>
                <a href="{{ route('contact') }}" class="rounded-full border border-white/30 px-7 py-3.5 text-sm font-bold text-white transition duration-300 hover:-translate-y-0.5 hover:bg-white hover:text-navy">
                    Hubungi pengurus
                </a>
            </div>

            <!-- Statistik: diambil dari data yang diinput admin -->
            <dl class="hero-up mt-12 grid max-w-lg grid-cols-3 divide-x divide-white/15 border-t border-white/15 pt-6" style="--d:580ms">
                <div class="pr-4">
                    <dt class="text-xs text-slate-400">Pemuda aktif</dt>
                    <dd class="mt-1 text-3xl font-black sm:text-4xl"><span data-count="{{ $jumlahAnggota }}">{{ number_format($jumlahAnggota, 0, ',', '.') }}</span>+</dd>
                </div>
                <div class="px-4">
                    <dt class="text-xs text-slate-400">Seksi pelayanan</dt>
                    <dd class="mt-1 text-3xl font-black sm:text-4xl" data-count="{{ $jumlahSeksi }}">{{ $jumlahSeksi }}</dd>
                </div>
                <div class="pl-4">
                    <dt class="text-xs text-slate-400">Periode BPH</dt>
                    <dd class="mt-1 text-xl font-black sm:text-2xl lg:mt-2">2026&ndash;2028</dd>
                </div>
            </dl>
        </div>

        <!-- Mosaik foto (klik untuk melihat foto asli) -->
        <div class="lg:col-span-6">
            <div class="grid h-[380px] grid-cols-5 grid-rows-2 gap-3 sm:h-[500px]">
                <div class="hero-clip col-span-3 row-span-2 overflow-hidden rounded-3xl" style="--d:250ms"
                     data-lightbox data-lightbox-group="hero" data-caption="Naposo Ekklesia berseragam ungu">
                    <img src="/images/about/ekklesia-ungu.jpeg" alt="Anggota Naposo Ekklesia berseragam ungu" class="h-full w-full object-cover">
                </div>
                <div class="hero-clip col-span-2 overflow-hidden rounded-3xl" style="--d:450ms"
                     data-lightbox data-lightbox-group="hero" data-caption="Naposo Ekklesia berpakaian putih">
                    <img src="/images/about/ekklesia-putih.jpeg" alt="Anggota Naposo Ekklesia berpakaian putih" class="h-full w-full object-cover">
                </div>
                <div class="hero-clip col-span-2 overflow-hidden rounded-3xl" style="--d:650ms"
                     data-lightbox data-lightbox-group="hero" data-caption="Naposo Ekklesia dalam pelayanan">
                    <img src="/images/about/ekklesia-pelayanan.jpeg" alt="Naposo Ekklesia dalam pelayanan" class="h-full w-full object-cover">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     CERITA
     ============================================================ -->
<section class="bg-white py-16 md:py-24">
    <div class="mx-auto grid max-w-7xl gap-12 px-4 sm:px-6 lg:grid-cols-12 lg:gap-16 lg:px-8">
        <div class="rv lg:col-span-7">
            <h2 class="text-3xl font-black leading-tight tracking-tight text-navy sm:text-4xl">
                Lahir dari kerinduan untuk saling menopang di tanah perantauan.
            </h2>
            <div class="mt-6 max-w-2xl space-y-4 text-base leading-relaxed text-slate-600 sm:text-lg">
                <p>
                    <strong class="font-bold text-navy">Naposo Ekklesia</strong> adalah wadah persekutuan pemuda-pemudi gerejawi di bawah naungan <strong class="font-bold text-navy">HKBP Mahanaim Batam</strong> (Resort Mahanaim, Distrik XX Kepri). Di tengah kehidupan perantauan Kota Batam, Naposo Ekklesia menjadi rumah kedua yang hangat bagi setiap pemuda untuk berakar dalam firman Tuhan.
                </p>
                <p>
                    Lewat ibadah pemuda, persekutuan doa, latihan musik dan paduan suara, pembinaan kepemimpinan, hingga aksi diakonia, kami berkomitmen melahirkan generasi muda Kristen yang berkarakter teguh, berdaya saing, dan berjiwa melayani.
                </p>
            </div>
        </div>

        <ul class="lg:col-span-5">
            <li class="rv flex gap-4 border-t border-slate-200 py-6" style="--d:100ms">
                <span class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-xl bg-blue-50 text-xl">✝️</span>
                <div>
                    <h3 class="font-extrabold text-navy">Berakar rohani</h3>
                    <p class="mt-1 text-sm text-slate-500">Ibadah yang hidup dan pendalaman firman Tuhan.</p>
                </div>
            </li>
            <li class="rv flex gap-4 border-t border-slate-200 py-6" style="--d:200ms">
                <span class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-xl bg-cyan-50 text-xl">🤝</span>
                <div>
                    <h3 class="font-extrabold text-navy">Persaudaraan erat</h3>
                    <p class="mt-1 text-sm text-slate-500">Keluarga yang saling menguatkan di setiap musim.</p>
                </div>
            </li>
            <li class="rv flex gap-4 border-y border-slate-200 py-6" style="--d:300ms">
                <span class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-xl bg-purple-50 text-xl">🎵</span>
                <div>
                    <h3 class="font-extrabold text-navy">Pengembangan talenta</h3>
                    <p class="mt-1 text-sm text-slate-500">Ruang berkarya dan berekspresi bagi kemuliaan Tuhan.</p>
                </div>
            </li>
        </ul>
    </div>
</section>

<!-- ============================================================
     MOMEN EKKLESIA: panggung besar + deretan thumbnail (5 foto + 2 video)
     ============================================================ -->
<section id="momen" class="scroll-mt-24 bg-[#071329] py-16 text-white md:py-24">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8"
         x-data="aboutSlider()"
         x-init="boot($el)"
         x-on:mouseenter="paused = true"
         x-on:mouseleave="paused = false"
         x-on:touchstart="touchStart($event)"
         x-on:touchend="touchEnd($event)">

        <div class="rv mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <h2 class="text-3xl font-black tracking-tight sm:text-4xl">Momen Ekklesia</h2>
                <p class="mt-2 max-w-md text-slate-400">Potongan kebersamaan kami: ibadah, pelayanan, Natal, dan malam keakraban. Klik foto untuk melihat ukuran aslinya.</p>
            </div>
            <p class="text-sm font-bold tabular-nums text-slate-400">
                <span class="text-2xl text-white" x-text="String(active + 1).padStart(2, '0')">01</span>
                / <span x-text="String(slides.length).padStart(2, '0')">07</span>
            </p>
        </div>

        <!-- Panggung -->
        <div class="rv relative aspect-[4/3] select-none overflow-hidden rounded-[28px] bg-[#0B1426] shadow-2xl ring-1 ring-white/10 sm:aspect-[16/9]">

            <!-- Foto -->
            <template x-for="s in images" :key="s.id">
                <figure class="absolute inset-0 transition-opacity duration-[900ms] ease-out"
                        data-lightbox data-lightbox-group="momen"
                        :data-caption="s.caption"
                        :class="active === s.id ? 'z-10 opacity-100' : 'pointer-events-none z-0 opacity-0'">
                    <img :src="s.src" :alt="s.alt" loading="lazy"
                         class="h-full w-full object-cover transition-transform duration-[7000ms] ease-out will-change-transform"
                         :class="active === s.id ? 'scale-[1.07]' : 'scale-100'">
                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#071329]/90 via-transparent to-transparent"></div>
                    <figcaption class="pointer-events-none absolute inset-x-0 bottom-0 p-5 transition-all duration-700 sm:p-8"
                                :class="active === s.id ? 'translate-y-0 opacity-100 delay-300' : 'translate-y-3 opacity-0'">
                        <p class="text-xs font-semibold text-cyan-bright" x-text="s.label"></p>
                        <p class="mt-1 text-lg font-extrabold leading-snug sm:text-2xl" x-text="s.caption"></p>
                    </figcaption>
                </figure>
            </template>

            <!-- Video -->
            <template x-for="s in videos" :key="s.id">
                <figure class="absolute inset-0 bg-[#0B1426] transition-opacity duration-[900ms] ease-out"
                        :data-slide="s.id"
                        :class="active === s.id ? 'z-10 opacity-100' : 'pointer-events-none z-0 opacity-0'">
                    <video :src="s.src" :aria-label="s.alt"
                           muted playsinline controls preload="metadata"
                           class="h-full w-full object-cover"
                           x-on:error="failVideo(s.id)"
                           x-on:ended="next()"
                           x-on:timeupdate="videoProgress($event, s.id)"></video>
                    <div x-show="s.failed" class="absolute inset-0 flex items-center justify-center bg-[#0B1426] p-6 text-center text-sm text-slate-400">
                        Video belum tersedia. Pastikan file ada di folder videos/about.
                    </div>
                    <div class="pointer-events-none absolute inset-x-0 top-0 bg-gradient-to-b from-[#071329]/80 to-transparent p-5 sm:p-8">
                        <p class="text-xs font-semibold text-cyan-bright" x-text="s.label"></p>
                        <p class="mt-1 text-lg font-extrabold leading-snug sm:text-2xl" x-text="s.caption"></p>
                    </div>
                </figure>
            </template>

            <!-- Tombol navigasi -->
            <button type="button" x-on:click="prev()" aria-label="Slide sebelumnya"
                    class="group absolute left-3 top-1/2 z-30 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-white/25 bg-black/30 text-white backdrop-blur-md transition duration-300 hover:scale-110 hover:bg-white hover:text-navy focus:outline-none focus-visible:ring-2 focus-visible:ring-cyan-bright sm:left-5 sm:h-12 sm:w-12">
                <svg class="h-5 w-5 transition-transform group-hover:-translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
            </button>
            <button type="button" x-on:click="next()" aria-label="Slide berikutnya"
                    class="group absolute right-3 top-1/2 z-30 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-white/25 bg-black/30 text-white backdrop-blur-md transition duration-300 hover:scale-110 hover:bg-white hover:text-navy focus:outline-none focus-visible:ring-2 focus-visible:ring-cyan-bright sm:right-5 sm:h-12 sm:w-12">
                <svg class="h-5 w-5 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>

        <!-- Thumbnail -->
        <div class="rv mt-4 grid grid-cols-4 gap-2 sm:grid-cols-7 sm:gap-3" style="--d:150ms">
            <template x-for="s in slides" :key="s.id">
                <button type="button" x-on:click="go(s.id)"
                        :aria-label="'Tampilkan: ' + s.caption"
                        class="relative aspect-[4/3] overflow-hidden rounded-xl bg-[#0B2559] ring-2 ring-offset-2 ring-offset-[#071329] transition duration-300 focus:outline-none focus-visible:ring-cyan-bright"
                        :class="active === s.id ? 'ring-cyan-bright' : 'opacity-60 ring-transparent hover:opacity-100'">
                    <img x-show="s.type === 'image'" :src="s.type === 'image' ? s.src : ''" alt="" loading="lazy" class="h-full w-full object-cover">
                    <span x-show="s.type === 'video'" class="flex h-full w-full flex-col items-center justify-center gap-1 text-white">
                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7L8 5z"/></svg>
                        <span class="text-[10px] font-bold">Video</span>
                    </span>
                    <span class="absolute inset-x-0 bottom-0 h-1 bg-black/40">
                        <span class="block h-full bg-cyan-bright" :style="'width:' + (active === s.id ? progress : 0) + '%'"></span>
                    </span>
                </button>
            </template>
        </div>
    </div>
</section>

<!-- ============================================================
     VISI, MISI, NILAI
     ============================================================ -->
<section class="bg-white py-16 md:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-6 lg:grid-cols-12">
            <!-- Visi -->
            <div class="rv relative overflow-hidden rounded-[28px] bg-gradient-to-br from-[#0B2559] to-[#164FA0] p-8 text-white sm:p-10 lg:col-span-5">
                <div class="pointer-events-none absolute -bottom-16 -right-16 h-56 w-56 rounded-full bg-cyan-bright/20 blur-3xl"></div>
                <h3 class="relative text-sm font-bold text-cyan-bright">Visi kami</h3>
                <p class="relative mt-4 text-2xl font-extrabold leading-snug sm:text-[1.7rem]">
                    Persekutuan pemuda Kristen yang berakar kuat dalam Kristus, bertumbuh dalam kasih dan kebenaran, serta berbuah lebat bagi gereja, masyarakat, dan bangsa.
                </p>
            </div>

            <!-- Misi -->
            <div class="rv rounded-[28px] border border-slate-200 bg-slate-50 p-8 sm:p-10 lg:col-span-7" style="--d:120ms">
                <h3 class="text-sm font-bold text-blue-bright">Misi kami</h3>
                <ul class="mt-4 divide-y divide-slate-200">
                    @foreach([
                        'Membangun kehidupan rohani pemuda lewat ibadah yang hidup, pendalaman firman, dan doa yang setia.',
                        'Menumbuhkan kekeluargaan yang erat, inklusif, dan saling menopang antar anggota Naposo.',
                        'Menggali, membina, dan mempersembahkan potensi serta talenta pemuda bagi kemuliaan nama Tuhan.',
                        'Mewujudkan kepedulian sosial lewat aksi kasih dan diakonia nyata di tengah masyarakat.',
                    ] as $misi)
                    <li class="flex items-start gap-3 py-4 text-slate-700 first:pt-0 last:pb-0">
                        <span class="mt-0.5 flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full bg-blue-bright text-xs font-bold text-white">✓</span>
                        <span class="leading-relaxed">{{ $misi }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <!-- Nilai -->
        <div class="mt-20">
            <h2 class="rv max-w-xl text-3xl font-black leading-tight tracking-tight text-navy sm:text-4xl">
                Empat nilai yang menuntun setiap pelayanan kami.
            </h2>

            <div class="mt-10 grid border-t border-slate-200 sm:grid-cols-2 lg:grid-cols-4">
                @foreach([
                    ['Iman', 'Faith', 'Menjadikan firman Tuhan sebagai pedoman utama dan menaruh iman seutuhnya dalam Kristus.'],
                    ['Kasih', 'Fellowship', 'Membangun persaudaraan yang hangat, inklusif, saling menghargai, dan saling menopang.'],
                    ['Setia', 'Faithfulness', 'Berintegritas, bertanggung jawab, dan setia dalam setiap kepercayaan tugas pelayanan.'],
                    ['Berbuah', 'Fruitfulness', 'Mewujudkan buah pelayanan yang nyata dan menjadi berkat bagi gereja dan masyarakat.'],
                ] as $i => $nilai)
                <div class="rv group relative border-b border-slate-200 p-7 sm:odd:border-r lg:border-r lg:last:border-r-0 lg:odd:border-r" style="--d:{{ $i * 120 }}ms">
                    <span class="absolute left-0 top-0 h-1 w-0 bg-blue-bright transition-all duration-500 group-hover:w-full"></span>
                    <h3 class="text-3xl font-black text-navy transition-colors duration-300 group-hover:text-blue-bright">{{ $nilai[0] }}</h3>
                    <p class="mt-1 text-sm font-semibold text-slate-400">{{ $nilai[1] }}</p>
                    <p class="mt-4 text-sm leading-relaxed text-slate-600">{{ $nilai[2] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     BIDANG PELAYANAN: panel yang melebar saat disentuh
     ============================================================ -->
<section class="bg-light-bg py-16 md:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8" x-data="servicePanels()">
        <div class="rv max-w-2xl">
            <h2 class="text-3xl font-black tracking-tight text-navy sm:text-5xl">Bidang pelayanan</h2>
            <p class="mt-3 text-slate-500">Tempat pemuda-pemudi mengekspresikan iman dan mengembangkan potensi diri. Arahkan kursor ke panel untuk melihat detailnya.</p>
        </div>

        <div class="rv mt-10 flex flex-col gap-3 lg:flex-row" style="--d:120ms">
            <template x-for="(p, i) in panels" :key="p.title">
                <article class="relative overflow-hidden rounded-3xl text-white transition-all duration-700 ease-[cubic-bezier(.22,1,.36,1)] lg:h-[440px]"
                         :class="p.bg + ' ' + (open === i ? 'lg:flex-[3]' : 'lg:flex-[1]')"
                         tabindex="0"
                         x-on:mouseenter="open = i"
                         x-on:focus="open = i"
                         x-on:click="open = i">

                    <!-- Tampilan menyempit (desktop) -->
                    <div class="absolute inset-0 hidden flex-col items-center justify-between py-8 transition-opacity duration-500 lg:flex"
                         :class="open === i ? 'pointer-events-none opacity-0' : 'opacity-100 delay-200'">
                        <span class="text-3xl" x-text="p.icon"></span>
                        <span class="text-lg font-extrabold [writing-mode:vertical-rl]" x-text="p.title"></span>
                    </div>

                    <!-- Tampilan lengkap (selalu tampil di mobile) -->
                    <div class="flex flex-col justify-end p-7 transition-opacity duration-500 lg:absolute lg:inset-0 lg:w-[28rem] lg:p-9"
                         :class="open === i ? 'lg:opacity-100 lg:delay-300' : 'lg:pointer-events-none lg:opacity-0'">
                        <span class="mb-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-white/15 text-3xl backdrop-blur" x-text="p.icon"></span>
                        <h3 class="mt-8 text-2xl font-black" x-text="p.title"></h3>
                        <p class="mt-3 text-sm leading-relaxed text-white/85" x-text="p.desc"></p>
                        <p class="mt-5 border-t border-white/25 pt-4 text-xs font-bold text-white/90" x-text="p.tags"></p>
                    </div>
                </article>
            </template>
        </div>
    </div>
</section>

<!-- ============================================================
     BPH: bagan struktur (Ketua > Wakil > Pengurus inti > Koordinator seksi)
     Pengurus dikelompokkan otomatis dari isi kolom "position".
     ============================================================ -->
@php
    // Tiap tingkat punya warna sendiri supaya hierarkinya terbaca
    $bphLevels = [
        ['label' => null, 'items' => $bphKetua, 'w' => 17, 'dot' => '',
         'head' => 'bg-gradient-to-r from-cyan-bright to-blue-bright', 'pill' => 'bg-navy text-white'],
        ['label' => null, 'items' => $bphWakil, 'w' => 15, 'dot' => '',
         'head' => 'bg-blue-bright', 'pill' => 'bg-blue-100 text-blue-800'],
        ['label' => 'Pengurus inti', 'items' => $bphInti, 'w' => 15, 'dot' => 'bg-teal-400',
         'head' => 'bg-[#0E7490]', 'pill' => 'bg-teal-100 text-teal-800'],
        ['label' => 'Koordinator seksi', 'items' => $bphLainnya, 'w' => 15, 'dot' => 'bg-purple-400',
         'head' => 'bg-[#6D28D9]', 'pill' => 'bg-purple-100 text-purple-800'],
    ];
@endphp

<section id="bph" class="relative scroll-mt-24 overflow-hidden bg-gradient-to-b from-[#0B2559] to-[#071329] py-16 text-white md:py-28">
    <!-- Latar titik-titik & cahaya -->
    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(rgba(255,255,255,0.09)_1px,transparent_1px)] [background-size:22px_22px]"></div>
    <div class="pointer-events-none absolute -left-40 top-20 h-96 w-96 rounded-full bg-blue-bright/30 blur-3xl"></div>
    <div class="pointer-events-none absolute -right-40 bottom-20 h-96 w-96 rounded-full bg-cyan-bright/15 blur-3xl"></div>

    <div class="relative mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <!-- Judul -->
        <div class="rv mx-auto max-w-3xl text-center">
            <h2 class="text-4xl font-black leading-[1.05] tracking-tight sm:text-6xl">
                Struktur BPH 2026&ndash;2028
            </h2>
            <p class="mt-5 text-lg text-slate-300">
                Dari ketua hingga koordinator seksi. Klik foto untuk melihat ukuran aslinya, atau klik nama untuk membuka profil.
            </p>
        </div>

        <!-- Bagan -->
        <div class="relative mt-16">
            <!-- Garis utama yang menghubungkan semua tingkat -->
            <div class="pointer-events-none absolute bottom-0 left-1/2 top-4 w-px -translate-x-1/2 bg-gradient-to-b from-cyan-bright/70 to-cyan-bright/10"></div>

            @foreach($bphLevels as $li => $level)
                @continue($level['items']->isEmpty())

                <div class="relative z-10 {{ $li > 0 ? 'mt-14' : '' }}">
                    @if($level['label'])
                        <span class="relative z-20 mx-auto mb-8 flex w-fit items-center gap-2 rounded-full bg-[#0B2559] px-4 py-1.5 text-xs font-bold text-white ring-1 ring-white/25">
                            <span class="h-2 w-2 rounded-full {{ $level['dot'] }}"></span>
                            {{ $level['label'] }}
                        </span>
                    @endif

                    @foreach($level['items']->chunk(4) as $ci => $chunk)
                        @php($n = $chunk->count())

                        <div class="relative mx-auto grid gap-x-4 gap-y-12 sm:gap-x-6 {{ $n === 1 ? 'max-w-[16rem] grid-cols-1' : 'grid-cols-2' }} lg:w-[calc(var(--n)*var(--w))] lg:max-w-none lg:[grid-template-columns:repeat(var(--n),minmax(0,1fr))] {{ $ci > 0 ? 'mt-14' : '' }}"
                             style="--n:{{ $n }};--w:{{ $level['w'] }}rem">

                            <!-- Rel gantungan satu baris (desktop) -->
                            <span class="pointer-events-none absolute top-0 hidden h-1.5 rounded-full bg-white/25 lg:block"
                                  style="left:calc(50% / var(--n) - 2rem);right:calc(50% / var(--n) - 2rem)"></span>

                            @foreach($chunk as $mi => $member)
                                @php($delay = $li * 260 + $mi * 120 + 150)

                                <a href="{{ route('board.detail', $member->slug) }}"
                                   class="rv group relative block focus:outline-none"
                                   style="--d:{{ $delay }}ms">

                                    <!-- Rel per kartu (HP & tablet) -->
                                    <span class="pointer-events-none absolute -left-2 -right-2 top-0 h-1.5 rounded-full bg-white/25 lg:hidden"></span>

                                    <div class="badge-drop">
                                        <div class="badge-hang">
                                            <!-- Cincin, tali, dan penjepit -->
                                            <div class="relative mx-auto flex w-9 flex-col items-center">
                                                <span class="-mt-1.5 block h-3.5 w-3.5 rounded-full border-2 border-slate-300 bg-[#0B2559]"></span>
                                                <span class="block h-9 w-6 bg-gradient-to-b from-white/90 to-cyan-bright sm:h-14"></span>
                                                <span class="relative z-20 -mb-2.5 block h-4 w-9 rounded-md bg-gradient-to-b from-slate-100 to-slate-400 shadow-md"></span>
                                            </div>

                                            <!-- Kartu -->
                                            <div class="bph-flip relative overflow-hidden rounded-[1.6rem] bg-white shadow-2xl shadow-black/50 ring-1 ring-black/5 transition-shadow duration-500 group-hover:shadow-cyan-bright/40">
                                                <div class="bph-flip-front">
                                                    <span class="absolute left-1/2 top-2.5 z-10 h-2 w-12 -translate-x-1/2 rounded-full bg-black/70"></span>
                                                    <div class="{{ $level['head'] }} px-4 pb-3 pt-7 text-center text-white">
                                                        <p class="text-[11px] font-extrabold sm:text-xs">Naposo Ekklesia</p>
                                                        <p class="text-[10px] text-white/75 sm:text-[11px]">BPH 2026&ndash;2028</p>
                                                    </div>

                                                    <div class="px-3 pt-3 sm:px-4">
                                                        <div class="relative aspect-square overflow-hidden rounded-2xl bg-slate-100"
                                                             @if($member->photo_path)
                                                             data-lightbox data-lightbox-group="bph"
                                                             data-full="{{ Storage::url($member->photo_path) }}"
                                                             data-caption="{{ $member->name }} &ndash; {{ $member->position }}"
                                                             @endif>
                                                            @if($member->photo_path)
                                                                <img src="{{ Storage::url($member->photo_path) }}"
                                                                     alt="{{ $member->name }}"
                                                                     loading="lazy" decoding="async"
                                                                     class="h-full w-full object-cover object-top grayscale-[30%] transition duration-700 ease-out group-hover:scale-110 group-hover:grayscale-0">
                                                            @else
                                                                <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-blue-bright to-navy text-6xl font-black text-white/80">
                                                                    {{ strtoupper(mb_substr($member->name, 0, 1)) }}
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>

                                                    <div class="px-3 pb-4 pt-4 text-center sm:px-4">
                                                        <span class="inline-block rounded-full px-3 py-1 text-[10px] font-extrabold sm:text-xs {{ $level['pill'] }}">{{ $member->position }}</span>
                                                        <h4 class="mt-2 line-clamp-2 text-sm font-black leading-tight text-navy sm:text-base">{{ $member->name }}</h4>
                                                        <span class="mt-3 inline-flex items-center gap-1 text-[11px] font-bold text-blue-bright transition-all duration-300 group-hover:gap-2">
                                                            Arahkan untuk kenal
                                                            <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"/></svg>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="bph-flip-back flex flex-col items-center justify-center bg-gradient-to-br from-[#0B2559] to-blue-bright p-6 text-center text-white">
                                                    <p class="text-xs font-bold uppercase tracking-widest text-cyan-bright">Perkenalan</p>
                                                    <h4 class="mt-2 text-xl font-black">{{ $member->name }}</h4>
                                                    <p class="mt-1 text-sm font-semibold">{{ $member->position }}</p>
                                                    @if($member->unit)
                                                        <p class="mt-2 rounded-full bg-white/15 px-3 py-1 text-xs">{{ $member->unit }}</p>
                                                    @endif
                                                    @if($member->favorite_quote)
                                                        <blockquote class="mt-4 text-sm italic text-white/90">&ldquo;{{ $member->favorite_quote }}&rdquo;</blockquote>
                                                    @endif
                                                    <span class="mt-5 text-xs font-bold text-cyan-bright">Buka profil lengkap →</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ============================================================
     CTA
     ============================================================ -->
<section class="bg-light-bg py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="rv relative overflow-hidden rounded-[32px] bg-gradient-to-br from-[#071329] via-[#0B2559] to-[#0A3A8A] p-8 text-white shadow-xl md:p-14">
            <div class="pointer-events-none absolute -right-20 -top-20 h-72 w-72 rounded-full bg-cyan-bright/20 blur-3xl"></div>
            <div class="relative grid items-center gap-8 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <h3 class="text-3xl font-black leading-tight tracking-tight sm:text-4xl md:text-5xl">
                        Rindu menjadi bagian dari keluarga Naposo Ekklesia?
                    </h3>
                    <p class="mt-4 max-w-xl text-slate-300">
                        Setiap pemuda-pemudi di HKBP Mahanaim Batam selalu disambut dengan sukacita dan kasih persaudaraan. Bergabunglah dalam ibadah dan persekutuan kami.
                    </p>
                </div>
                <div class="flex flex-col gap-3 sm:flex-row lg:col-span-5 lg:flex-col lg:items-stretch">
                    <a href="{{ route('contact') }}" class="rounded-2xl bg-gradient-to-r from-cyan-bright to-blue-bright px-8 py-4 text-center font-black text-navy-dark shadow-lg shadow-cyan-bright/20 transition duration-300 hover:-translate-y-0.5 hover:shadow-cyan-bright/40">
                        Hubungi pengurus
                    </a>
                    <a href="{{ route('activities') }}" class="rounded-2xl border border-white/25 px-8 py-4 text-center font-bold text-white transition duration-300 hover:bg-white/10">
                        Lihat agenda kegiatan
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@push('styles')
<style>
    [x-cloak] { display: none !important; }

    /* ---------- Hero: urutan muncul saat halaman dibuka ---------- */
    @keyframes heroUp   { from { opacity: 0; transform: translateY(28px); } to { opacity: 1; transform: none; } }
    @keyframes heroClip { from { clip-path: inset(0 0 100% 0 round 1.5rem); } to { clip-path: inset(0 0 0 0 round 1.5rem); } }
    @keyframes heroZoom { from { transform: scale(1.3); } to { transform: scale(1); } }

    .hero-up   { opacity: 0; animation: heroUp .9s cubic-bezier(.22,1,.36,1) forwards; animation-delay: var(--d, 0ms); }
    .hero-clip { animation: heroClip 1.1s cubic-bezier(.77,0,.18,1) both; animation-delay: var(--d, 0ms); }
    .hero-clip img { animation: heroZoom 1.9s cubic-bezier(.22,1,.36,1) both; animation-delay: var(--d, 0ms); }

    /* ---------- Muncul saat di-scroll (hanya aktif kalau JavaScript jalan) ---------- */
    .rv-ready .rv {
        opacity: 0;
        transform: translateY(26px);
        transition: opacity .8s cubic-bezier(.22,1,.36,1), transform .8s cubic-bezier(.22,1,.36,1);
        transition-delay: var(--d, 0ms);
    }
    .rv-ready .rv.is-in { opacity: 1; transform: none; }

    /* ---------- Kartu ID BPH ---------- */
    .badge-drop, .badge-hang { transform-origin: 50% 0; }
    .bph-flip { transform-style: preserve-3d; transition: transform .7s cubic-bezier(.22,1,.36,1); }
    .bph-flip-front { position: relative; backface-visibility: hidden; }
    .bph-flip-back { position: absolute; inset: 0; backface-visibility: hidden; transform: rotateY(180deg); }
    .group:hover .bph-flip, .group:focus-visible .bph-flip { transform: rotateY(180deg); }

    @keyframes badgeIn {
        0%   { transform: translateY(-80px) rotate(-12deg); opacity: 0; }
        35%  { opacity: 1; }
        55%  { transform: translateY(0) rotate(7deg); }
        72%  { transform: rotate(-4deg); }
        86%  { transform: rotate(2deg); }
        100% { transform: none; opacity: 1; }
    }
    @keyframes badgeSwing {
        0%   { transform: rotate(0); }
        20%  { transform: rotate(6deg); }
        40%  { transform: rotate(-4.5deg); }
        60%  { transform: rotate(3deg); }
        80%  { transform: rotate(-1.5deg); }
        100% { transform: rotate(0); }
    }

    .rv-ready .rv.is-in .badge-drop {
        animation: badgeIn 1.5s cubic-bezier(.22,1,.36,1) both;
        animation-delay: var(--d, 0ms);
    }
    .group:hover .badge-hang,
    .group:focus-visible .badge-hang { animation: badgeSwing 1.6s ease-in-out; }

    /* ---------- Lightbox: foto ukuran asli ---------- */
    [data-lightbox] { cursor: zoom-in; }

    .lb {
        position: fixed; inset: 0; z-index: 9999;
        display: flex; align-items: center; justify-content: center;
        padding: 1rem;
        background: rgba(4, 10, 24, .92);
        -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px);
        opacity: 0; visibility: hidden;
        transition: opacity .35s ease, visibility .35s;
    }
    .lb.is-open { opacity: 1; visibility: visible; }

    .lb-fig { margin: 0; display: flex; flex-direction: column; align-items: center; gap: .85rem; max-width: 94vw; }
    .lb-img {
        max-width: 94vw; max-height: 82vh; object-fit: contain;
        border-radius: 1rem; box-shadow: 0 30px 80px rgba(0, 0, 0, .6);
        opacity: 0; transform: scale(.94);
        transition: opacity .35s ease, transform .5s cubic-bezier(.22,1,.36,1);
    }
    .lb-img.is-ready { opacity: 1; transform: none; }
    .lb-cap { max-width: 40rem; text-align: center; font-size: .9rem; color: #cbd5e1; min-height: 1.25rem; }
    .lb-count { position: absolute; top: 1.4rem; left: 1.4rem; font-size: .85rem; font-weight: 700; color: #cbd5e1; }

    .lb-btn {
        position: absolute; display: flex; align-items: center; justify-content: center;
        width: 2.9rem; height: 2.9rem; border-radius: 9999px; cursor: pointer;
        color: #fff; background: rgba(255, 255, 255, .12); border: 1px solid rgba(255, 255, 255, .25);
        transition: background .25s, color .25s, transform .25s;
    }
    .lb-btn:hover, .lb-btn:focus-visible { background: #fff; color: #0B2559; outline: none; }
    .lb-close { top: 1rem; right: 1rem; }
    .lb-close:hover { transform: rotate(90deg); }
    .lb-prev, .lb-next { top: 50%; margin-top: -1.45rem; }
    .lb-prev { left: 1rem; }
    .lb-next { right: 1rem; }
    .lb.is-single .lb-prev, .lb.is-single .lb-next, .lb.is-single .lb-count { display: none; }
    body.lb-lock { overflow: hidden; }

    @media (prefers-reduced-motion: reduce) {
        .hero-up, .hero-clip, .hero-clip img { animation: none !important; opacity: 1; }
        .rv-ready .rv { opacity: 1; transform: none; transition: none; }
        .rv-ready .rv.is-in .badge-drop,
        .group:hover .badge-hang,
        .group:focus-visible .badge-hang { animation: none; }
        .bph-flip { transition: none; }
        .lb, .lb-img { transition: none; }
    }
</style>
@endpush

<script>
    /* ---------- Galeri: 5 foto + 2 video ---------- */
    function aboutSlider() {
        var slides = [
            { id: 0, type: 'image', src: '/images/about/ekklesia-ungu.jpeg',
              alt: 'Anggota Naposo Ekklesia berseragam ungu di gereja',
              label: 'Persekutuan', caption: 'Persekutuan kasih dan kebersamaan pemuda' },
            { id: 1, type: 'image', src: '/images/about/ekklesia-putih.jpeg',
              alt: 'Anggota Naposo Ekklesia berpakaian putih di gereja',
              label: 'Pertumbuhan iman', caption: 'Bertumbuh bersama dalam iman dan kebenaran' },
            { id: 2, type: 'image', src: '/images/about/ekklesia-pelayanan.jpeg',
              alt: 'Anggota Naposo Ekklesia dalam pelayanan di gereja',
              label: 'Pelayanan', caption: 'Melayani dengan sukacita dan ketulusan hati' },
            { id: 3, type: 'image', src: '/images/about/ekklesia-ibadah.jpeg',
              alt: 'Anggota Naposo Ekklesia beribadah bersama',
              label: 'Ibadah', caption: 'Satu hati memuji dan memuliakan Tuhan' },
            { id: 4, type: 'image', src: '/images/about/ekklesia-natal.jpeg',
              alt: 'Anggota Naposo Ekklesia merayakan Natal bersama',
              label: 'Natal', caption: 'Sukacita perayaan Natal Naposo Ekklesia' },
            { id: 5, type: 'video', src: '/videos/about/ekklesia-malam-keakraban.mp4', failed: false,
              alt: 'Video malam keakraban Naposo Ekklesia',
              label: 'Video', caption: 'Malam keakraban Naposo Ekklesia' },
            { id: 6, type: 'video', src: '/videos/about/ekklesia-kebersamaan.mp4', failed: false,
              alt: 'Video kebersamaan Naposo Ekklesia',
              label: 'Video', caption: 'Momen kehangatan dan persaudaraan Naposo' }
        ];

        return {
            slides: slides,
            images: slides.filter(function (s) { return s.type === 'image'; }),
            videos: slides.filter(function (s) { return s.type === 'video'; }),
            active: 0,
            progress: 0,
            paused: false,
            duration: 5500,
            timer: null,
            root: null,
            startX: 0,

            boot: function (el) {
                this.root = el;
                this.go(0);
            },
            playingVideo: function () {
                var s = this.slides[this.active];
                return s.type === 'video' && !s.failed;
            },
            go: function (i) {
                var total = this.slides.length;
                this.active = (i + total) % total;
                this.progress = 0;
                this.syncVideo();
                this.startTimer();
            },
            next: function () { this.go(this.active + 1); },
            prev: function () { this.go(this.active - 1); },
            startTimer: function () {
                var self = this;
                clearInterval(this.timer);
                this.timer = setInterval(function () {
                    if (self.paused || self.playingVideo()) return;
                    self.progress += (50 / self.duration) * 100;
                    if (self.progress >= 100) self.next();
                }, 50);
            },
            /* Video diputar otomatis (tanpa suara) saat tampil, dan slide lanjut saat video selesai */
            syncVideo: function () {
                var self = this;
                this.$nextTick(function () {
                    if (!self.root) return;
                    self.root.querySelectorAll('video').forEach(function (v) { v.pause(); });
                    var cur = self.root.querySelector('[data-slide="' + self.active + '"] video');
                    if (cur) {
                        cur.currentTime = 0;
                        cur.muted = true;
                        var p = cur.play();
                        if (p && p.catch) p.catch(function () {});
                    }
                });
            },
            videoProgress: function (e, id) {
                if (this.active !== id) return;
                var v = e.target;
                if (v.duration) this.progress = (v.currentTime / v.duration) * 100;
            },
            failVideo: function (id) {
                this.slides[id].failed = true;
                if (this.active === id) this.next();
            },
            touchStart: function (e) {
                if (e.changedTouches && e.changedTouches[0]) this.startX = e.changedTouches[0].screenX;
            },
            touchEnd: function (e) {
                if (!(e.changedTouches && e.changedTouches[0])) return;
                var diff = this.startX - e.changedTouches[0].screenX;
                if (diff > 50) this.next();
                else if (diff < -50) this.prev();
            }
        };
    }

    /* ---------- Panel bidang pelayanan ---------- */
    function servicePanels() {
        return {
            open: 0,
            panels: [
                { icon: '⛪', title: 'Ibadah & Kerohanian', bg: 'bg-gradient-to-br from-[#0B2559] to-[#164FA0]',
                  desc: 'Mengkoordinasikan ibadah rutin pemuda, saat teduh, pendalaman Alkitab (PA), serta persekutuan doa malam.',
                  tags: 'Ibadah • Doa • Firman' },
                { icon: '🎵', title: 'Seni Musik & Koor', bg: 'bg-gradient-to-br from-[#0E7490] to-[#0B4F73]',
                  desc: 'Membina paduan suara (koor pemuda), tim song leader, pemain musik liturgi, serta penampilan pujian ibadah raya.',
                  tags: 'Paduan Suara • Musik • Pujian' },
                { icon: '🤝', title: 'Fellowship & Humas', bg: 'bg-gradient-to-br from-[#B45309] to-[#7C2D12]',
                  desc: 'Mengadakan malam keakraban (makrab), olahraga bersama, seminar kepemudaan, serta menyambut anggota pemuda baru.',
                  tags: 'Makrab • Olahraga • Komunikasi' },
                { icon: '❤️', title: 'Diakonia & Sosial', bg: 'bg-gradient-to-br from-[#6D28D9] to-[#3B1A7A]',
                  desc: 'Menyalurkan kasih Kristus lewat kunjungan rekan sakit, bakti sosial ke panti asuhan, donor darah, dan aksi kemanusiaan.',
                  tags: 'Bakti Sosial • Kunjungan Kasih' }
            ]
        };
    }

    /* ---------- Lightbox: klik foto untuk melihat ukuran aslinya ---------- */
    (function () {
        var box, imgEl, capEl, cntEl;
        var list = [], index = 0, lastFocus = null, startX = 0;

        function build() {
            if (box) return;
            box = document.createElement('div');
            box.className = 'lb';
            box.setAttribute('role', 'dialog');
            box.setAttribute('aria-modal', 'true');
            box.setAttribute('aria-label', 'Pratinjau foto');
            box.innerHTML =
                '<p class="lb-count"></p>' +
                '<button type="button" class="lb-btn lb-close" aria-label="Tutup">' +
                    '<svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg></button>' +
                '<button type="button" class="lb-btn lb-prev" aria-label="Foto sebelumnya">' +
                    '<svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg></button>' +
                '<figure class="lb-fig"><img class="lb-img" alt=""><figcaption class="lb-cap"></figcaption></figure>' +
                '<button type="button" class="lb-btn lb-next" aria-label="Foto berikutnya">' +
                    '<svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg></button>';
            document.body.appendChild(box);

            imgEl = box.querySelector('.lb-img');
            capEl = box.querySelector('.lb-cap');
            cntEl = box.querySelector('.lb-count');

            box.querySelector('.lb-close').addEventListener('click', close);
            box.querySelector('.lb-prev').addEventListener('click', function (e) { e.stopPropagation(); step(-1); });
            box.querySelector('.lb-next').addEventListener('click', function (e) { e.stopPropagation(); step(1); });
            box.addEventListener('click', function (e) {
                if (e.target === box || e.target.classList.contains('lb-fig')) close();
            });
            box.addEventListener('touchstart', function (e) {
                if (e.changedTouches[0]) startX = e.changedTouches[0].screenX;
            }, { passive: true });
            box.addEventListener('touchend', function (e) {
                if (!e.changedTouches[0]) return;
                var d = startX - e.changedTouches[0].screenX;
                if (d > 50) step(1); else if (d < -50) step(-1);
            }, { passive: true });
        }

        function srcOf(el) {
            var full = el.getAttribute('data-full');
            if (full) return full;
            var img = el.tagName === 'IMG' ? el : el.querySelector('img');
            return img ? (img.currentSrc || img.src) : '';
        }
        function captionOf(el) {
            var c = el.getAttribute('data-caption');
            if (c) return c;
            var img = el.tagName === 'IMG' ? el : el.querySelector('img');
            return img ? (img.getAttribute('alt') || '') : '';
        }

        function show(i) {
            var item = list[i];
            index = i;
            imgEl.classList.remove('is-ready');
            imgEl.onload = function () { imgEl.classList.add('is-ready'); };
            imgEl.onerror = function () { imgEl.classList.add('is-ready'); };
            imgEl.alt = item.caption;
            imgEl.src = item.src;
            if (imgEl.complete && imgEl.naturalWidth) imgEl.classList.add('is-ready');
            capEl.textContent = item.caption;
            cntEl.textContent = (i + 1) + ' / ' + list.length;
        }

        function step(dir) {
            if (list.length < 2) return;
            show((index + dir + list.length) % list.length);
        }

        function open(el) {
            build();
            var group = el.getAttribute('data-lightbox-group');
            var nodes = group
                ? Array.prototype.slice.call(document.querySelectorAll('[data-lightbox][data-lightbox-group="' + group + '"]'))
                : [el];
            list = nodes.map(function (n) { return { src: srcOf(n), caption: captionOf(n), node: n }; });
            var start = nodes.indexOf(el);
            lastFocus = document.activeElement;
            box.classList.toggle('is-single', list.length < 2);
            show(start < 0 ? 0 : start);
            box.classList.add('is-open');
            document.body.classList.add('lb-lock');
            box.querySelector('.lb-close').focus();
        }

        function close() {
            if (!box) return;
            box.classList.remove('is-open');
            document.body.classList.remove('lb-lock');
            if (lastFocus && lastFocus.focus) lastFocus.focus();
        }

        // Fase capture: klik foto di dalam tautan (kartu BPH) membuka foto, bukan pindah halaman
        document.addEventListener('click', function (e) {
            var el = e.target.closest ? e.target.closest('[data-lightbox]') : null;
            if (!el) return;
            e.preventDefault();
            e.stopPropagation();
            open(el);
        }, true);

        document.addEventListener('keydown', function (e) {
            if (!box || !box.classList.contains('is-open')) return;
            if (e.key === 'Escape') close();
            else if (e.key === 'ArrowRight') step(1);
            else if (e.key === 'ArrowLeft') step(-1);
        });
    })();

    /* ---------- Animasi muncul saat scroll + hitung naik ---------- */
    (function () {
        var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        // Hitung naik untuk angka di hero
        document.querySelectorAll('[data-count]').forEach(function (el) {
            var target = parseInt(el.getAttribute('data-count'), 10) || 0;
            if (reduce || target <= 0) return;
            var start = null, duration = 1600;
            el.textContent = '0';
            function tick(t) {
                if (start === null) start = t;
                var p = Math.min(1, (t - start) / duration);
                el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3))).toLocaleString('id-ID');
                if (p < 1) requestAnimationFrame(tick);
            }
            setTimeout(function () { requestAnimationFrame(tick); }, 700);
        });

        // Muncul saat di-scroll
        var items = document.querySelectorAll('.rv');
        if (!items.length || reduce || !('IntersectionObserver' in window)) return;
        document.documentElement.classList.add('rv-ready');
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
        items.forEach(function (el) { io.observe(el); });
    })();
</script>

<x-footer />
@endsection