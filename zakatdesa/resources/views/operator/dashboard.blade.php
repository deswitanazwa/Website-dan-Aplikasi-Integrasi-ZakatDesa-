@extends('layouts.app')
@section('page-title', 'Dashboard')

@section('content')
<div class="relative overflow-hidden rounded-3xl bg-[#12352e] p-6 text-white shadow-lg lg:p-8">
 <div class="absolute right-0 top-0 h-40 w-40 rounded-full bg-[#e4b95e]/15 blur-2xl"></div>
 <div class="relative flex flex-wrap items-end justify-between gap-5">
  <div>
   <p class="text-sm font-bold uppercase tracking-[.16em] text-[#e4b95e]">Sistem Pengelolaan Zakat</p>
   <h2 class="display-font mt-2 max-w-2xl font-bold leading-tight text-xl lg:text-2xl">Panel Kontrol Operasional Zakat, Donasi & Penyaluran</h2>
   <p class="mt-3 max-w-xl text-sm leading-6 text-emerald-50">Kelola dan pantau seluruh sirkulasi dana serta data mustahik secara real-time dari database.</p>
  </div>
  <div class="rounded-2xl border border-white/15 bg-white/10 px-5 py-4 backdrop-blur">
   <p class="text-xs text-emerald-100">Tanggal Hari Ini</p>
   <p class="mt-1 text-sm font-bold">{{ now()->format('d M Y') }}</p>
  </div>
 </div>
</div>

<div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
 <article class="metric-card rounded-2xl border border-[#d9e6df] bg-white p-5 shadow-sm">
  <div class="flex items-center justify-between">
   <span class="grid h-10 w-10 place-items-center rounded-xl bg-[#def3e9] text-[#126b55]"><i data-lucide="users" width="19" height="19"></i></span>
   <span class="text-xs font-bold text-[#5e776e]">Aktif</span>
  </div>
  <p class="mt-5 text-sm text-[#5e776e]">Total Mustahik</p>
  <p class="mt-1 text-xl font-bold text-[#12352e]">{{ number_format((float) ($totalMustahik ?? 0), 0, ',', '.') }} orang</p>
 </article>

 <article class="metric-card rounded-2xl border border-[#d9e6df] bg-white p-5 shadow-sm">
  <div class="flex items-center justify-between">
   <span class="grid h-10 w-10 place-items-center rounded-xl bg-[#e6eefc] text-[#2855a7]"><i data-lucide="contact-round" width="19" height="19"></i></span>
   <span class="text-xs font-bold text-[#5e776e]">Aktif</span>
  </div>
  <p class="mt-5 text-sm text-[#5e776e]">Total Muzakki</p>
  <p class="mt-1 text-xl font-bold text-[#12352e]">{{ number_format((float) ($totalMuzakki ?? 0), 0, ',', '.') }} pemberi</p>
 </article>

 <article class="metric-card rounded-2xl border border-[#d9e6df] bg-white p-5 shadow-sm">
  <div class="flex items-center justify-between">
   <span class="grid h-10 w-10 place-items-center rounded-xl bg-[#fff3d8] text-[#a66d13]"><i data-lucide="wallet-cards" width="19" height="19"></i></span>
   <span class="text-xs font-bold text-[#5e776e]">Aktif</span>
  </div>
  <p class="mt-5 text-sm text-[#5e776e]">Penerimaan Zakat</p>
  <p class="mt-1 text-xl font-bold text-[#12352e]">Rp {{ number_format((float) ($totalZakat ?? 0), 0, ',', '.') }}</p>
 </article>

 <article class="metric-card rounded-2xl border border-[#d9e6df] bg-white p-5 shadow-sm">
  <div class="flex items-center justify-between">
   <span class="grid h-10 w-10 place-items-center rounded-xl bg-[#f6e9f6] text-[#8d4086]"><i data-lucide="hand-heart" width="19" height="19"></i></span>
   <span class="text-xs font-bold text-[#5e776e]">Aktif</span>
  </div>
  <p class="mt-5 text-sm text-[#5e776e]">Sudah Disalurkan</p>
  <p class="mt-1 text-xl font-bold text-[#12352e]">Rp {{ number_format((float) ($totalPenyaluran ?? 0), 0, ',', '.') }}</p>
 </article>
</div>
@endsection