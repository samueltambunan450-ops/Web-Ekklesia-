<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex, nofollow">
<title>Login Admin - Naposo Ekklesia</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
@property --a{syntax:'<angle>';inherits:false;initial-value:0deg}
:root{--t:6s;--navy:#0b2f7a;--blue:#1e6bff;--cyan:#5fd6ff;--muted:#5b6b85}
*{box-sizing:border-box}
body{margin:0;min-height:100vh;min-height:100dvh;display:flex;align-items:center;justify-content:center;padding:clamp(12px,3vw,32px);overflow-x:hidden;font-family:Inter,system-ui,sans-serif;color:#0f2a5c;background:#050d24}
body::before{content:"";position:fixed;inset:-30%;z-index:-1;background:radial-gradient(circle at 30% 30%,#1650d8,transparent 35%),radial-gradient(circle at 70% 70%,#0aa5c9,transparent 30%),radial-gradient(circle at 70% 25%,#3b2bb0,transparent 30%);animation:aurora calc(var(--t)*3) ease-in-out infinite alternate}
@keyframes aurora{to{transform:rotate(25deg) scale(1.1)}}
a{text-decoration:none}
.stage{width:100%;max-width:1020px;transition:opacity .45s,scale .45s}
.stage.keluar{opacity:.5;scale:.96}
.shell{position:relative;display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);padding:3px;border-radius:30px;background:conic-gradient(from var(--a),#ffffff26 0 65%,var(--cyan) 82%,#fff 86%,#ffffff26 95%);box-shadow:0 30px 90px -20px #1e6bffaa;animation:lari var(--t) linear infinite,muncul 1s cubic-bezier(.2,.8,.2,1) backwards}
@keyframes lari{to{--a:360deg}}
@keyframes muncul{from{opacity:0;translate:0 40px;scale:.94}}
.brand{position:relative;overflow:hidden;display:flex;flex-direction:column;align-items:center;text-align:center;padding:34px 30px 46px;border-radius:27px 0 0 27px;color:#fff;background:linear-gradient(165deg,#071a52,#0d45b8 70%,#1597d4)}
.brand::before{content:"";position:absolute;left:50%;bottom:-240px;width:700px;height:700px;translate:-50% 0;background:repeating-conic-gradient(#ffffff12 0 8deg,transparent 8deg 24deg);border-radius:50%;mask:radial-gradient(#000 20%,transparent 68%);animation:putar 50s linear infinite}
@keyframes putar{to{rotate:360deg}}
.brand>*{position:relative}
.logo{width:80px;height:80px;object-fit:contain;background:#fff;border-radius:50%;padding:7px;box-shadow:0 0 0 5px #ffffff30;animation:koin var(--t) ease-in-out infinite}
@keyframes koin{0%,70%{transform:rotateY(0)}100%{transform:rotateY(360deg)}}
h1{margin:14px 0 6px;font-size:clamp(2.3rem,5vw,3.4rem);letter-spacing:.04em;background:linear-gradient(100deg,#fff 35%,var(--cyan) 50%,#fff 65%) 0/250% 100%;-webkit-background-clip:text;background-clip:text;color:transparent;animation:kilap var(--t) linear infinite}
@keyframes kilap{from{background-position:100% 0}to{background-position:-66% 0}}
.brand p{margin:0;line-height:1.55;max-width:34ch}
.g3d{width:100%;max-width:370px;margin:auto;padding-top:22px;perspective:900px}
.dunia{position:relative;animation:naikgereja 1.4s .3s cubic-bezier(.2,.8,.2,1) backwards}
@keyframes naikgereja{from{opacity:0;translate:0 70px;scale:.7}}
.dunia img{position:relative;display:block;width:100%;filter:drop-shadow(0 16px 14px #0009);animation:ayun var(--t) ease-in-out infinite}
@keyframes ayun{0%,100%{transform:translateY(0) rotateY(-7deg)}50%{transform:translateY(-10px) rotateY(7deg)}}
.ulos{position:absolute!important;left:0;right:0;bottom:0;height:20px;background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='28' height='20'%3E%3Cpath fill='%23111' d='M0 0h28v20H0z'/%3E%3Cpath fill='%239b1c1c' d='M0 0h28v3H0zM0 17h28v3H0zM14 4l8 6-8 6-8-6z'/%3E%3Cpath fill='%23f5efe6' d='M14 7l4 3-4 3-4-3z'/%3E%3C/svg%3E");animation:ulos 2s linear infinite}
@keyframes ulos{to{background-position:28px 0}}
.side{display:flex;flex-direction:column;justify-content:center;padding:clamp(22px,4vw,48px);border-radius:0 27px 27px 0;background:radial-gradient(260px circle at var(--x,50%) var(--y,0),#dcecff,#fff 70%)}
.anim{animation:naik .7s cubic-bezier(.2,.8,.2,1) backwards;animation-delay:var(--d)}
@keyframes naik{from{opacity:0;translate:0 18px}}
.back{align-self:flex-start;color:var(--muted);font-size:.88rem}
h2{margin:22px 0 6px;font-size:clamp(1.6rem,3vw,2rem);color:var(--navy)}
.sub{margin:0 0 22px;color:var(--muted)}
.alert{margin-bottom:18px;padding:12px 16px;border-radius:14px;background:#fef2f2;border:1px solid #fecaca;color:#991b1b;font-size:.92rem;animation:goyang .6s .4s ease-in-out}
.alert p{margin:0}
@keyframes goyang{20%,60%{translate:-6px 0}40%,80%{translate:6px 0}}
.label{display:block;margin-bottom:7px;font-weight:600;font-size:.92rem;color:var(--navy)}
.field{position:relative;margin-bottom:18px}
.field input{width:100%;padding:14px 16px;font:inherit;font-size:16px;color:inherit;background:#f6f9ff;border:2px solid #dfe7f3;border-radius:14px;outline:none;transition:border-color .25s,box-shadow .25s,background .25s}
.field input:focus{border-color:var(--blue);background:#fff;box-shadow:0 0 0 5px #1e6bff22}
#password{padding-right:118px}
.lihat{position:absolute;right:8px;top:50%;translate:0 -50%;border:0;background:none;color:var(--blue);font:600 .82rem Inter,sans-serif;cursor:pointer;padding:8px}
.caps{margin:-10px 0 14px;font-size:.82rem;font-weight:600;color:#b45309}
.ingat{display:flex;align-items:center;gap:9px;margin-bottom:22px;font-size:.9rem;cursor:pointer}
.btn{position:relative;overflow:hidden;width:100%;padding:16px;border:0;border-radius:999px;font:700 1.02rem Inter,sans-serif;color:#fff;cursor:pointer;background:linear-gradient(90deg,var(--blue),#23b8ee,var(--blue)) 0/200% 100%;box-shadow:0 14px 28px -10px var(--blue);animation:kilap calc(var(--t)/2) linear infinite;transition:translate .2s}
.btn:hover{translate:0 -3px}.btn:active{translate:0 1px}.btn:disabled{cursor:progress;opacity:.85}
.riak{position:absolute;width:20px;height:20px;margin:-10px;border-radius:50%;background:#fff8;pointer-events:none;animation:riak .7s ease-out forwards}
@keyframes riak{to{scale:30;opacity:0}}
:is(a,button):focus-visible{outline:3px solid var(--navy);outline-offset:3px}
.note{margin:20px 0 0;font-size:.82rem;line-height:1.5;color:var(--muted)}
.titik{position:fixed;bottom:-8px;width:4px;height:4px;z-index:-1;border-radius:50%;background:#cdeeff;box-shadow:0 0 10px 2px var(--cyan);animation:terbang 12s linear infinite}
@keyframes terbang{to{transform:translateY(-105vh);opacity:0}}
@media(max-width:820px){
 .shell{grid-template-columns:minmax(0,1fr);max-width:480px;margin:auto}
 .brand{border-radius:27px 27px 0 0;padding:26px 20px 44px}
 .side{border-radius:0 0 27px 27px}
 .g3d{max-width:min(300px,100%)}
}
@media(max-width:380px){body{padding:8px}.side{padding:20px 16px}.brand small{display:none}}
@media(orientation:landscape) and (max-height:600px) and (min-width:600px){
 .shell{grid-template-columns:minmax(0,.8fr) minmax(0,1fr);max-width:860px}
 .brand{border-radius:27px 0 0 27px;padding:14px 16px 30px}.side{border-radius:0 27px 27px 0;padding:16px 24px}
 .logo{width:50px;height:50px}h1{font-size:1.9rem;margin:6px 0}.brand small,.note{display:none}
 .g3d{max-width:220px;padding-top:8px}h2{margin:8px 0 2px}.sub{margin-bottom:10px}
 .field{margin-bottom:10px}.field input{padding-block:9px}.ingat{margin-bottom:12px}.btn{padding:11px}
}
/* Desain Batak */
.kain{position:fixed;left:0;top:0;width:min(34vw,480px);z-index:-1;transform-origin:0 0;animation:lambai var(--t) ease-in-out infinite;filter:drop-shadow(0 14px 20px #000a)}
@keyframes lambai{50%{transform:rotate(2deg) scale(1.03)}}
.bolon{position:fixed;right:-20px;bottom:12%;width:min(27vw,400px);z-index:-1;opacity:.5;fill:#06133f;stroke:#4fa8ff;stroke-width:2}
.lantai{position:absolute;left:-7%;right:-7%;bottom:-34px;height:90px;border:2px solid #8fd4ff;border-radius:50%;box-shadow:0 0 24px #2f8bff,inset 0 0 24px #2f8bff;z-index:-1}
.stage{position:relative}
.pita{position:absolute;left:3px;bottom:3px;width:calc(100% - 6px);height:112px;border-radius:0 0 27px 27px;pointer-events:none;z-index:2}
.sudut{position:absolute;width:74px;height:74px;right:8px;top:8px;fill:none;stroke:#c9a35a;stroke-width:2;pointer-events:none}
.sudut.bawah{top:auto;bottom:8px;rotate:90deg;z-index:3}
.brand{padding-top:24px;padding-bottom:78px;background:radial-gradient(circle at 50% 75%,#1a6be0,transparent 55%),linear-gradient(#06184d,#0a3290)}
.logo{width:136px;height:136px;background:none;box-shadow:none;border-radius:0;padding:0;filter:drop-shadow(0 0 14px #7fc4ff);animation:apung var(--t) ease-in-out infinite}
@keyframes apung{50%{translate:0 -7px}}
h1{margin-top:4px}
.garis{width:200px;height:2px;margin:12px auto;background:linear-gradient(90deg,transparent,#e5b867,transparent)}
.side{padding-bottom:104px;background:radial-gradient(260px circle at var(--x,50%) var(--y,0),#fff,#e3edff 70%)}
.sub::after{content:"";display:block;width:96px;height:4px;border-radius:4px;margin-top:10px;background:var(--blue)}
.field>svg{position:absolute;left:16px;top:50%;translate:0 -50%;width:20px;height:20px;fill:none;stroke:var(--blue);stroke-width:1.8;pointer-events:none}
.field input{padding-left:48px}
.btn::before{content:"→";position:absolute;right:8px;top:8px;bottom:8px;aspect-ratio:1;display:grid;place-items:center;border-radius:50%;background:#fff;color:var(--blue)}
@media(max-width:820px){.kain{width:46vw;opacity:.8}.bolon,.lantai{display:none}.logo{width:104px;height:104px}}
@media(orientation:landscape) and (max-height:600px) and (min-width:600px){.logo{width:66px;height:66px}.garis{display:none}.pita{height:56px}.brand{padding-bottom:40px}.side{padding-bottom:48px}}
/* Gerak tambahan */
.kilat{position:fixed;left:-40vw;width:40vw;height:2px;z-index:-1;rotate:-18deg;background:linear-gradient(90deg,transparent,#8fd4ff,#fff);box-shadow:0 0 16px #3c9bff;animation:melesat 6s ease-in infinite}
@keyframes melesat{0%{translate:0 0;opacity:1}40%,100%{translate:160vw 0;opacity:0}}
.shell::after{content:"";position:absolute;inset:0;border-radius:30px;pointer-events:none;z-index:4;background:linear-gradient(110deg,transparent 42%,#fff5 50%,transparent 58%) 200% 0/300% 100% no-repeat;animation:sapu var(--t) ease-in-out infinite}
@keyframes sapu{0%,55%{background-position:130% 0}90%,100%{background-position:-40% 0}}
.awan{position:absolute!important;width:190px;height:46px;border-radius:50%;background:#9fd0ff;filter:blur(20px);opacity:.3;left:-200px;bottom:26%;animation:awan 18s linear infinite}
@keyframes awan{to{translate:760px 0}}
.merpati{position:absolute!important;left:-30px;width:26px;fill:none;stroke:#fff;stroke-width:2.5;stroke-linecap:round;animation:terbangx 12s linear infinite}
@keyframes terbangx{25%{translate:25cqw -16px}50%{translate:50cqw 4px}75%{translate:75cqw -18px}100%{translate:115cqw -6px}}
.merpati path{animation:kepak .5s ease-in-out infinite alternate;transform-origin:center}
@keyframes kepak{to{transform:scaleY(-.5)}}
.brand{container-type:inline-size}
.bintang{position:fixed;z-index:-1;color:#dff3ff;text-shadow:0 0 10px #5fd6ff;pointer-events:none;animation:kedip 3s ease-in-out infinite}
@keyframes kedip{0%,100%{opacity:0;scale:.3}50%{opacity:1;scale:1}}
.lantai::before,.lantai::after{content:"";position:absolute;inset:0;border:2px solid #8fd4ff;border-radius:50%;animation:gelombang 3s ease-out infinite}
.lantai::after{animation-delay:1.5s}
@keyframes gelombang{to{scale:1.18 1.7;opacity:0}}
/* Muat satu layar */
@media(min-width:821px) and (min-height:601px){
 body{padding-block:2vh 6vh}
 .stage{max-width:min(1020px,150vh)}
 .brand{padding-top:2vh;padding-bottom:9vh}
 .logo{width:13vh;height:13vh}
 h1{font-size:6.4vh;margin:0}
 .brand p{font-size:clamp(.78rem,2vh,1rem)}
 .garis{margin:1.2vh auto}
 .g3d{max-width:min(340px,31vh);padding-top:2vh}
 .side{padding-top:3vh;padding-bottom:11vh}
 h2{margin:2vh 0 .5vh;font-size:clamp(1.5rem,4vh,2rem)}
 .sub{margin-bottom:2vh}
 .field{margin-bottom:1.8vh}
 .field input{padding-block:clamp(8px,1.6vh,14px)}
 .ingat{margin-bottom:2vh}
 .btn{padding-block:clamp(11px,1.8vh,16px)}
 .note{margin-top:1.8vh}
 .pita{height:13vh}
}
@media(prefers-reduced-motion:reduce){*,*::before,*::after{animation:none!important;transition:none!important}}
</style>
</head>
<body>
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
 <pattern id="u" width="44" height="44" patternUnits="userSpaceOnUse" patternTransform="rotate(24)"><animateTransform attributeName="patternTransform" type="translate" from="0 0" to="44 0" dur="5s" additive="sum" repeatCount="indefinite"/>
  <path fill="#8e1018" d="M0 0h44v44H0z"/><path fill="#140b0d" d="M0 0h44v9H0z"/><path stroke="#f4ead8" stroke-width="2" d="M0 11h44M0 42h44"/>
  <path fill="#f4ead8" d="M22 14l13 13-13 13L9 27z"/><path fill="#8e1018" d="M22 19l8 8-8 8-8-8z"/><path fill="#140b0d" d="M22 24l3 3-3 3-3-3z"/>
  <path fill="none" stroke="#f4ead8" d="M0 7l5-5 6 5 6-5 5 5 6-5 5 5 6-5 5 5"/>
 </pattern>
</svg>
<svg class="kain" viewBox="0 0 400 420" aria-hidden="true">
 <path fill="url(#u)" stroke="#e5b867" stroke-width="3" d="M0 0H190C150 90 60 90 40 200S20 320 0 350Z"><animate attributeName="d" dur="6s" repeatCount="indefinite" values="M0 0H190C150 90 60 90 40 200S20 320 0 350Z;M0 0H190C170 60 90 120 55 205S5 300 0 350Z;M0 0H190C150 90 60 90 40 200S20 320 0 350Z"/></path>
 <path fill="url(#u)" stroke="#e5b867" stroke-width="3" d="M170 0H310C260 110 110 80 0 190V120C70 40 150 70 170 0Z"><animate attributeName="d" dur="6s" repeatCount="indefinite" values="M170 0H310C260 110 110 80 0 190V120C70 40 150 70 170 0Z;M170 0H310C230 70 130 130 0 190V120C50 70 180 30 170 0Z;M170 0H310C260 110 110 80 0 190V120C70 40 150 70 170 0Z"/></path>
</svg>
<svg class="bolon" viewBox="0 0 300 280" aria-hidden="true">
 <path d="M5 30Q150 190 295 0L265 150H45Z"/><path d="M60 150h190v60H60zM70 210h12v70H70zM120 210h12v70h-12zM180 210h12v70h-12zM228 210h12v70h-12z"/><path fill="none" d="M150 118L95 150M150 118l60 32M85 165v35M125 165v35M165 165v35M205 165v35"/>
</svg>
<i class="kilat" style="top:30%"></i><i class="kilat" style="top:75%;animation-delay:-3s"></i>
<div class="stage" id="stage">
<main class="shell">
 <section class="brand">
  <i class="awan"></i><i class="awan" style="bottom:12%;animation-delay:-9s"></i>
  <svg class="merpati" style="top:12%;animation-delay:0s" viewBox="0 0 30 16" aria-hidden="true"><path d="M2 4q8 0 13 8q5-8 13-8"/></svg><svg class="merpati" style="top:22%;animation-delay:-6s" viewBox="0 0 30 16" aria-hidden="true"><path d="M2 4q8 0 13 8q5-8 13-8"/></svg>
  <img class="logo" src="{{ asset('logoekklesia.png') }}" onerror="this.onerror=null;this.src='{{ asset('images/about/logoekklesia.png') }}'" alt="Logo Naposo Ekklesia">
  <h1>Horas</h1>
  <p><b>Panel Admin Naposo Ekklesia,<br>HKBP Mahanaim.</b></p>
  <div class="garis"></div>
  <p><small>Kelola kegiatan, galeri, dan pesan dari satu tempat dengan lebih mudah, cepat, dan terorganisir.</small></p>
  <div class="g3d" id="g3d"><div class="dunia">
   <div class="cincin"></div>
   <img src="{{ asset('images/about/gambargereja.webp') }}" alt="Gedung gereja HKBP Mahanaim" draggable="false">
  </div></div>
 </section>

 <section class="side">
  <a class="back anim" style="--d:.3s" href="{{ route('home') }}">← Kembali ke website</a>
  <h2 class="anim" style="--d:.38s">Masuk admin</h2>
  <p class="sub anim" style="--d:.46s">Area khusus BPI dan koordinator setiap seksi.</p>

  @if($errors->any())
   <div class="alert" role="alert">
    @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
   </div>
  @endif

  <form method="POST" action="{{ route('admin.login.post') }}" id="form">
   @csrf
   <div class="anim" style="--d:.54s">
    <label class="label" for="email">Email</label>
    <div class="field"><svg viewBox="0 0 24 24"><path d="M3 5h18v14H3zM3 6l9 7 9-7"/></svg><input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nama@email.com"></div>
   </div>
   <div class="anim" style="--d:.62s">
    <label class="label" for="password">Kata sandi</label>
    <div class="field">
     <svg viewBox="0 0 24 24"><path d="M5 10h14v11H5zM8 10V7a4 4 0 018 0v3"/></svg>
     <input type="password" id="password" name="password" required autocomplete="current-password" placeholder="Masukkan kata sandi">
     <button type="button" class="lihat" id="lihat">Tampilkan</button>
    </div>
    <p class="caps" id="caps" role="status" hidden>Caps Lock sedang aktif.</p>
   </div>
   <label class="ingat anim" style="--d:.7s"><input type="checkbox" name="remember"> Ingat saya di perangkat ini</label>
   <div class="anim" style="--d:.78s"><button type="submit" class="btn" id="btn">Masuk</button></div>
  </form>

  <p class="note anim" style="--d:.86s">Halaman ini hanya untuk pengurus. Jangan bagikan kata sandi kepada siapa pun.</p>
 </section>
<svg class="pita" viewBox="0 0 1000 112" preserveAspectRatio="none" aria-hidden="true">
  <path fill="url(#u)" d="M0 4C90 60 250 62 450 96L620 112H0Z"><animate attributeName="d" dur="6s" repeatCount="indefinite" values="M0 4C90 60 250 62 450 96L620 112H0Z;M0 4C90 30 250 92 450 96L620 112H0Z;M0 4C90 60 250 62 450 96L620 112H0Z"/></path>
  <path fill="none" stroke="#f0c36b" stroke-width="3" d="M0 4C90 60 250 62 450 96S820 116 1000 70"><animate attributeName="d" dur="6s" repeatCount="indefinite" values="M0 4C90 60 250 62 450 96S820 116 1000 70;M0 4C90 30 250 92 450 96S820 90 1000 70;M0 4C90 60 250 62 450 96S820 116 1000 70"/></path>
 </svg>
 <svg class="sudut" viewBox="0 0 74 74" aria-hidden="true"><path d="M4 4h66v66C62 36 38 12 4 4zM30 10c22 0 34 14 34 34M44 18c-10 0-10 14 0 12s6-14-6-10M56 34c-12 0-10 16 0 12s4-14-4-8"/></svg>
 <svg class="sudut bawah" viewBox="0 0 74 74" aria-hidden="true"><path d="M4 4h66v66C62 36 38 12 4 4zM30 10c22 0 34 14 34 34M44 18c-10 0-10 14 0 12s6-14-6-10"/></svg>
</main>
<div class="lantai" aria-hidden="true"></div>
</div>

<script>
(function () {
  function $(id) { return document.getElementById(id); }
  var pw = $('password'), lihat = $('lihat'), caps = $('caps'), btn = $('btn'),
      stage = $('stage');

  lihat.addEventListener('click', function () {
    var show = pw.type === 'password';
    pw.type = show ? 'text' : 'password';
    lihat.textContent = show ? 'Sembunyikan' : 'Tampilkan';
  });
  ['keydown', 'keyup'].forEach(function (n) {
    pw.addEventListener(n, function (e) { if (e.getModifierState) caps.hidden = !e.getModifierState('CapsLock'); });
  });
  pw.addEventListener('blur', function () { caps.hidden = true; });
  $('form').addEventListener('submit', function () {
    btn.disabled = true; btn.textContent = 'Memeriksa...'; stage.classList.add('keluar');
  });
  addEventListener('pageshow', function () {
    btn.disabled = false; btn.textContent = 'Masuk'; stage.classList.remove('keluar');
  });

  var side = document.querySelector('.side');
  side.addEventListener('pointermove', function (e) {
    var r = side.getBoundingClientRect();
    side.style.setProperty('--x', e.clientX - r.left + 'px');
    side.style.setProperty('--y', e.clientY - r.top + 'px');
  });
  btn.addEventListener('pointerdown', function (e) {
    var r = btn.getBoundingClientRect(), k = document.createElement('i');
    k.className = 'riak';
    k.style.left = e.clientX - r.left + 'px';
    k.style.top = e.clientY - r.top + 'px';
    btn.appendChild(k);
    setTimeout(function () { k.remove(); }, 700);
  });
  for (var i = 0; i < 16; i++) {
    var t = document.createElement('i');
    t.className = 'titik';
    t.style.left = (i * 6.25 + 3) + '%';
    t.style.animationDelay = -(i * 5 % 16) * .75 + 's';
    document.body.appendChild(t);
  }
  if (matchMedia('(prefers-reduced-motion: reduce)').matches) {
    document.querySelectorAll('svg').forEach(function (v) { v.pauseAnimations(); });
  } else {
    for (var j = 0; j < 18; j++) {
      var b = document.createElement('i');
      b.className = 'bintang';
      b.textContent = '✦';
      b.style.cssText = 'left:' + (j * 37 % 100) + '%;top:' + (j * 53 % 100) + '%;font-size:' + (8 + j % 4 * 3) + 'px;animation-delay:-' + (j % 6) * .5 + 's';
      document.body.appendChild(b);
    }
  }
})();
</script>
</body>
</html>