<!doctype html>
<html lang="id">
 <head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Panel Operator Zakat')</title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script src="https://cdn.jsdelivr.net/npm/lucide@0.577.0/dist/umd/lucide.min.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&amp;family=Fraunces:opsz,wght@9..144,600;9..144,700&amp;display=swap" rel="stylesheet">
  <style>
    :root { --ink:#12352e; --green:#126b55; --gold:#e4b95e; --paper:#f7f4ed; --line:#d9e6df; }
    * { box-sizing:border-box; }
    body { font-family:"DM Sans",sans-serif; color:var(--ink); }
    .display-font { font-family:"Fraunces",serif; }
    .sidebar-pattern { background-image:radial-gradient(rgba(228,185,94,.16) 1px,transparent 1px); background-size:18px 18px; }
    .nav-item { transition:background .18s ease,color .18s ease,transform .18s ease; }
    .nav-item:hover { background:rgba(255,255,255,.09); transform:translateX(2px); }
    .nav-item.active { background:#e4b95e; color:#12352e; font-weight:700; box-shadow:0 8px 18px rgba(0,0,0,.15); }
    .metric-card { transition:transform .2s ease,box-shadow .2s ease; }
    .metric-card:hover { transform:translateY(-4px); box-shadow:0 14px 28px rgba(18,53,46,.10); }
    .focus-ring:focus-visible { outline:3px solid #e4b95e; outline-offset:3px; }
    .chart-bar { transform-origin:bottom; animation:grow .65s ease both; }
    @keyframes grow { from { transform:scaleY(.08); opacity:.2; } to { transform:scaleY(1); opacity:1; } }
    .modal-shell { display:none; }
    .modal-shell.open { display:flex; }
  </style>
  @stack('styles')
 </head>
 <body class="w-full min-h-screen bg-[#f7f4ed]">
  <div class="min-h-screen w-full lg:flex">
   <!-- SIDEBAR -->
   <aside id="app-sidebar" class="sidebar-pattern fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col overflow-y-auto bg-[#12352e] px-4 py-5 text-white shadow-2xl transition-transform duration-300 lg:translate-x-0">
    <div class="flex items-center justify-between px-2">
     <div class="flex items-center gap-3">
      <span class="grid h-11 w-11 place-items-center rounded-2xl bg-[#e4b95e] text-[#12352e]"><i data-lucide="moon-star" width="23" height="23"></i></span>
      <div>
       <p class="font-bold tracking-wide">Panel Zakat</p>
       <p class="mt-0.5 text-xs text-emerald-100">Desa & Lembaga</p>
      </div>
     </div>
     <button id="close-menu" type="button" class="focus-ring rounded-lg p-2 lg:hidden" aria-label="Tutup menu"><i data-lucide="x" width="20" height="20"></i></button>
    </div>
    
    <nav class="mt-9 space-y-1" aria-label="Navigasi utama">
     <a href="{{ route('operator.dashboard') }}" class="nav-item {{ request()->routeIs('operator.dashboard') ? 'active' : '' }} focus-ring flex w-full items-center gap-3 rounded-xl px-4 py-3 text-left text-sm text-emerald-50"><i data-lucide="layout-dashboard" width="18" height="18"></i><span>Dashboard</span></a>
     <a href="{{ route('operator.penerima_bantuan.index') }}" class="nav-item {{ request()->routeIs('operator.penerima_bantuan.*') ? 'active' : '' }} focus-ring flex w-full items-center gap-3 rounded-xl px-4 py-3 text-left text-sm text-emerald-50"><i data-lucide="users" width="18" height="18"></i><span>Data Penerima Bantuan</span></a>
     <a href="{{ route('operator.muzakki.index') }}" class="nav-item {{ request()->routeIs('operator.muzakki.*') ? 'active' : '' }} focus-ring flex w-full items-center gap-3 rounded-xl px-4 py-3 text-left text-sm text-emerald-50"><i data-lucide="contact-round" width="18" height="18"></i><span>Data Muzakki</span></a>
     <a href="{{ route('operator.warga.index') }}" class="nav-item {{ request()->routeIs('operator.warga.*') ? 'active' : '' }} focus-ring flex w-full items-center gap-3 rounded-xl px-4 py-3 text-left text-sm text-emerald-50"><i data-lucide="user" width="18" height="18"></i><span>Warga</span></a>
     <a href="{{ route('operator.bantuan.index') }}" class="nav-item {{ request()->routeIs('operator.bantuan.*') ? 'active' : '' }} focus-ring flex w-full items-center gap-3 rounded-xl px-4 py-3 text-left text-sm text-emerald-50"><i data-lucide="wallet-cards" width="18" height="18"></i><span>Penerimaan Bantuan</span></a>
     <a href="{{ route('operator.sumber_bantuan.index') }}" class="nav-item {{ request()->routeIs('operator.sumber_bantuan.*') ? 'active' : '' }} focus-ring flex w-full items-center gap-3 rounded-xl px-4 py-3 text-left text-sm text-emerald-50"><i data-lucide="landmark" width="18" height="18"></i><span>Sumber Bantuan</span></a>
     <a href="{{ route('operator.penyaluran.index') }}" class="nav-item {{ request()->routeIs('operator.penyaluran.*') ? 'active' : '' }} focus-ring flex w-full items-center gap-3 rounded-xl px-4 py-3 text-left text-sm text-emerald-50"><i data-lucide="hand-heart" width="18" height="18"></i><span>Penyaluran Bantuan</span></a>
     <a href="{{ route('operator.riwayat.index') }}" class="nav-item {{ request()->routeIs('operator.riwayat.*') ? 'active' : '' }} focus-ring flex w-full items-center gap-3 rounded-xl px-4 py-3 text-left text-sm text-emerald-50"><i data-lucide="history" width="18" height="18"></i><span>Riwayat Aktivitas</span></a>
     <a href="{{ route('operator.reports.index') }}" class="nav-item {{ request()->routeIs('operator.reports.*') ? 'active' : '' }} focus-ring flex w-full items-center gap-3 rounded-xl px-4 py-3 text-left text-sm text-emerald-50"><i data-lucide="file-bar-chart-2" width="18" height="18"></i><span>Laporan</span></a>
    </nav>
   </aside>

   <div id="sidebar-overlay" class="fixed inset-0 z-30 hidden bg-[#12352e]/50 lg:hidden"></div>

   <!-- MAIN CONTENT AREA -->
   <main class="w-full lg:ml-72">
    <header class="sticky top-0 z-20 flex min-h-[76px] items-center justify-between border-b border-[#d9e6df] bg-[#f7f4ed]/95 px-5 backdrop-blur lg:px-8">
     <div class="flex items-center gap-3">
      <button id="open-menu" type="button" class="focus-ring rounded-xl border border-[#d9e6df] bg-white p-2.5 lg:hidden" aria-label="Buka menu"><i data-lucide="menu" width="20" height="20"></i></button>
      <div>
       <p class="text-xs font-bold uppercase tracking-[.15em] text-[#126b55]">Panel Operator</p>
       <h1 class="display-font text-2xl font-bold text-[#12352e]">@yield('page-title', 'Dashboard')</h1>
      </div>
     </div>
     <div>
      @yield('action-area')
     </div>
    </header>

    <div class="p-5 lg:p-8">
     @yield('content')
    </div>
   </main>
  </div>

  <script>
    lucide.createIcons();
    const sidebar = document.getElementById('app-sidebar'), overlay = document.getElementById('sidebar-overlay');
    document.getElementById('open-menu')?.addEventListener('click', () => { sidebar.classList.remove('-translate-x-full'); overlay.classList.remove('hidden'); });
    document.getElementById('close-menu')?.addEventListener('click', () => { sidebar.classList.add('-translate-x-full'); overlay.classList.add('hidden'); });
    overlay?.addEventListener('click', () => { sidebar.classList.add('-translate-x-full'); overlay.classList.add('hidden'); });
  </script>
  @stack('scripts')
 </body>
</html>