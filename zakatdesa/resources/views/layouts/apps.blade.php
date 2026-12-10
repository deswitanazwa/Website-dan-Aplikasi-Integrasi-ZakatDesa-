<!doctype html>
<html lang="id">
 <head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="theme-color" content="#0e2b25">
  <title>@yield('title', 'Portal Warga - Zakat Desa')</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            ink: '#12352e',
            forest: '#0e2b25',
            green: { DEFAULT: '#126b55', soft: '#def3e9', mist: '#edf5f0' },
            gold: { DEFAULT: '#e4b95e', deep: '#b98a2c' },
            paper: '#f7f4ed',
            line: '#d9e6df',
            muted: '#5e776e'
          },
          boxShadow: {
            lift: '0 1px 2px rgba(14,43,37,.06), 0 8px 24px -12px rgba(14,43,37,.25)'
          }
        }
      }
    }
  </script>
  <script src="https://cdn.jsdelivr.net/npm/lucide@0.577.0/dist/umd/lucide.min.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&amp;family=Fraunces:opsz,wght@9..144,600;9..144,700&amp;display=swap" rel="stylesheet">
  <style>
    :root { --ink:#12352e; --green:#126b55; --gold:#e4b95e; --paper:#f7f4ed; --line:#d9e6df; --forest:#0e2b25; }
    * { box-sizing:border-box; }
    html { scroll-padding-top: 5rem; }
    body { font-family:"DM Sans",system-ui,sans-serif; color:var(--ink); background:var(--paper); -webkit-font-smoothing:antialiased; }
    .display-font { font-family:"Fraunces",Georgia,serif; letter-spacing:-.01em; }
    .focus-ring:focus-visible { outline:3px solid #e4b95e; outline-offset:3px; }

    /* Pola bintang segi delapan, tipis, khas ornamen masjid */
    .star-pattern {
      background-color: var(--forest);
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='48' height='48' viewBox='0 0 48 48'%3E%3Cg fill='none' stroke='%23e4b95e' stroke-opacity='.14' stroke-width='1'%3E%3Crect x='12' y='12' width='24' height='24'/%3E%3Crect x='12' y='12' width='24' height='24' transform='rotate(45 24 24)'/%3E%3C/g%3E%3C/svg%3E");
    }
    .page-bg {
      background-image: radial-gradient(60rem 22rem at 50% -8rem, rgba(18,107,85,.10), transparent 70%);
      background-repeat: no-repeat;
    }

    /* Satu momen animasi saat halaman dibuka */
    @keyframes rise { from { opacity:0; transform:translateY(8px); } to { opacity:1; transform:none; } }
    .page-enter { animation: rise .45s ease-out both; }
    @media (prefers-reduced-motion: reduce) {
      .page-enter { animation:none; }
      * { scroll-behavior:auto !important; transition-duration:.01ms !important; }
    }

    details > summary { list-style:none; }
    details > summary::-webkit-details-marker { display:none; }
    details[open] .chev { transform:rotate(180deg); }
    .chev { transition:transform .2s ease; }

    .safe-bottom { padding-bottom: max(.6rem, env(safe-area-inset-bottom)); }
  </style>
  @stack('styles')
 </head>
 <body class="page-bg min-h-screen bg-paper text-ink antialiased">

  <a href="#konten" class="focus-ring sr-only left-4 top-4 z-50 rounded-lg bg-white px-4 py-2 text-sm font-bold text-ink focus:not-sr-only focus:fixed">
   Langsung ke konten
  </a>

  <!-- NAVBAR ATAS -->
  <header class="star-pattern sticky top-0 z-30 border-b border-white/10 shadow-[0_6px_20px_-10px_rgba(14,43,37,.6)]">
   <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">

    <!-- Logo -->
    <a href="{{ route('user.dashboard') }}" class="focus-ring flex items-center gap-3 rounded-2xl">
     <span class="grid h-11 w-11 place-items-center rounded-2xl bg-gold text-forest shadow-[0_4px_14px_-4px_rgba(228,185,94,.7)]">
      <i data-lucide="moon-star" width="22" height="22"></i>
     </span>
     <span>
      <span class="display-font block text-lg font-bold leading-none text-white">Zakat Desa</span>
      <span class="mt-1 block text-[11px] font-medium text-white/60">Portal informasi warga</span>
     </span>
    </a>

    <!-- Menu tengah (desktop) -->
    <nav class="hidden items-center gap-1 rounded-full bg-white/10 p-1 ring-1 ring-white/10 md:flex" aria-label="Navigasi warga">
     @php
       $menus = [
         ['route' => 'user.dashboard',      'match' => 'user.dashboard',  'icon' => 'home',     'label' => 'Beranda'],
         ['route' => 'user.riwayat.index',  'match' => 'user.riwayat.*',  'icon' => 'sparkles', 'label' => 'Riwayat bantuan'],
       ];
     @endphp
     @foreach($menus as $m)
      @php $active = request()->routeIs($m['match']); @endphp
      <a href="{{ route($m['route']) }}"
         @if($active) aria-current="page" @endif
         class="focus-ring inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold transition {{ $active ? 'bg-gold text-forest shadow-sm' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
       <i data-lucide="{{ $m['icon'] }}" width="16" height="16"></i>
       <span>{{ $m['label'] }}</span>
      </a>
     @endforeach
    </nav>

    <!-- Profil -->
    <div class="flex items-center">
     @auth
      <details class="relative" id="menu-profil">
       <summary class="focus-ring flex cursor-pointer items-center gap-2.5 rounded-full bg-white/10 py-1.5 pl-1.5 pr-3 ring-1 ring-white/10 transition hover:bg-white/15">
        <span class="grid h-8 w-8 place-items-center rounded-full bg-gold text-sm font-bold text-forest">
         {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </span>
        <span class="hidden text-left sm:block">
         <span class="block max-w-[9rem] truncate text-xs font-bold leading-tight text-white">{{ auth()->user()->name }}</span>
         <span class="block text-[11px] leading-tight text-white/60">Akun warga</span>
        </span>
        <i data-lucide="chevron-down" width="16" height="16" class="chev text-white/70"></i>
       </summary>

       <div class="absolute right-0 mt-2 w-60 overflow-hidden rounded-2xl border border-line bg-white shadow-lift">
        <div class="border-b border-line bg-green-mist px-4 py-3">
         <p class="truncate text-sm font-bold text-ink">{{ auth()->user()->name }}</p>
         <p class="truncate text-xs text-muted">{{ auth()->user()->email ?? 'Akun warga' }}</p>
        </div>
        <form method="POST" action="{{ route('logout') }}" class="p-1.5">
         @csrf
         <button type="submit"
                 class="focus-ring flex w-full items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-semibold text-ink transition hover:bg-red-50 hover:text-red-700">
          <i data-lucide="log-out" width="17" height="17"></i>
          <span>Keluar</span>
         </button>
        </form>
       </div>
      </details>
     @endauth
    </div>
   </div>
  </header>

  <!-- KONTEN UTAMA -->
  <main id="konten" class="page-enter mx-auto w-full max-w-6xl px-4 py-6 pb-28 sm:px-6 md:pb-10 lg:px-8 lg:py-10">

   {{-- Notifikasi --}}
   <div class="space-y-3 empty:hidden">
    @if(session('error'))
     <div role="alert" data-flash class="flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-4 py-3.5 text-sm text-red-800 shadow-sm">
      <i data-lucide="circle-alert" width="20" height="20" class="mt-0.5 shrink-0 text-red-600"></i>
      <p class="flex-1 leading-relaxed">{{ session('error') }}</p>
      <button type="button" data-flash-close aria-label="Tutup pesan" class="focus-ring -m-1 rounded-lg p-1 text-red-500 transition hover:bg-red-100">
       <i data-lucide="x" width="18" height="18"></i>
      </button>
     </div>
    @endif

    @if(session('success'))
     <div role="status" data-flash data-autohide class="flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-sm text-emerald-900 shadow-sm">
      <i data-lucide="circle-check" width="20" height="20" class="mt-0.5 shrink-0 text-emerald-600"></i>
      <p class="flex-1 leading-relaxed">{{ session('success') }}</p>
      <button type="button" data-flash-close aria-label="Tutup pesan" class="focus-ring -m-1 rounded-lg p-1 text-emerald-600 transition hover:bg-emerald-100">
       <i data-lucide="x" width="18" height="18"></i>
      </button>
     </div>
    @endif
   </div>

   <div class="{{ session('error') || session('success') ? 'mt-5' : '' }}">
    @yield('content')
   </div>
  </main>

  <!-- FOOTER (desktop) -->
  <footer class="hidden border-t border-line md:block">
   <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-6 text-xs text-muted sm:px-6 lg:px-8">
    <p>&copy; {{ date('Y') }} Zakat Desa. Portal informasi warga.</p>
    <p class="inline-flex items-center gap-1.5">
     <i data-lucide="shield-check" width="14" height="14"></i>
     Data Anda hanya dapat dilihat oleh Anda dan pengurus.
    </p>
   </div>
  </footer>

  <!-- MENU BAWAH (mobile) -->
  <nav class="safe-bottom fixed inset-x-0 bottom-0 z-30 px-4 pt-2 md:hidden" aria-label="Navigasi warga">
   <div class="star-pattern mx-auto flex max-w-sm items-center gap-1 rounded-2xl p-1.5 shadow-[0_12px_30px_-8px_rgba(14,43,37,.7)] ring-1 ring-white/10">
    @foreach($menus as $m)
     @php $active = request()->routeIs($m['match']); @endphp
     <a href="{{ route($m['route']) }}"
        @if($active) aria-current="page" @endif
        class="focus-ring flex flex-1 flex-col items-center gap-0.5 rounded-xl py-2 text-[11px] font-bold transition {{ $active ? 'bg-gold text-forest' : 'text-white/75' }}">
      <i data-lucide="{{ $m['icon'] }}" width="20" height="20"></i>
      <span>{{ $m['label'] }}</span>
     </a>
    @endforeach
   </div>
  </nav>

  <script>
    lucide.createIcons();

    // Tutup menu profil saat klik di luar atau tekan Esc
    (function () {
      var menu = document.getElementById('menu-profil');
      if (!menu) return;
      document.addEventListener('click', function (e) {
        if (menu.open && !menu.contains(e.target)) menu.open = false;
      });
      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && menu.open) { menu.open = false; menu.querySelector('summary').focus(); }
      });
    })();

    // Tutup pesan notifikasi; pesan sukses hilang sendiri setelah 6 detik
    (function () {
      function hide(el) {
        el.style.transition = 'opacity .25s ease, transform .25s ease';
        el.style.opacity = '0';
        el.style.transform = 'translateY(-4px)';
        setTimeout(function () { el.remove(); }, 260);
      }
      document.querySelectorAll('[data-flash]').forEach(function (el) {
        var btn = el.querySelector('[data-flash-close]');
        if (btn) btn.addEventListener('click', function () { hide(el); });
        if (el.hasAttribute('data-autohide')) setTimeout(function () { if (document.body.contains(el)) hide(el); }, 6000);
      });
    })();
  </script>
  @stack('scripts')
 </body>
</html>