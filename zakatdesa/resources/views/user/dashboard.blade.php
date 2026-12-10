@extends('layouts.apps')

@section('title', 'Beranda Warga - Zakat Desa')
@section('page-title', 'Beranda')

@section('content')
@php
  $jam = now()->hour;
  $sapaan = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam'));
  $namaDepan = explode(' ', trim($user->name))[0];

  $masuk = (float) ($totalBantuanMasuk ?? 0);
  $salur = (float) ($totalPenyaluran ?? 0);
  $persen = $masuk > 0 ? min(100, round($salur / $masuk * 100)) : 0;
@endphp

<!-- HERO: sambutan + ringkasan dana -->
<section class="star-pattern relative overflow-hidden rounded-[2rem] p-6 text-white shadow-lift sm:p-8 lg:p-10">
 <div class="grid gap-8 lg:grid-cols-5 lg:items-center">

  <!-- Sambutan -->
  <div class="lg:col-span-3">
   <p class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-xs font-semibold text-gold ring-1 ring-white/10">
    <i data-lucide="calendar-days" width="14" height="14"></i>
    {{ now()->locale('id')->translatedFormat('l, d F Y') }}
   </p>
   <h2 class="display-font mt-4 text-3xl font-bold leading-tight sm:text-4xl">
    {{ $sapaan }}, {{ $namaDepan }}
   </h2>
   <p class="mt-3 max-w-md text-sm leading-relaxed text-white/75">
    Lihat program bantuan terbaru, cek riwayat penyaluran, atau perbarui data diri Anda kapan saja.
   </p>

   <div class="mt-6 flex flex-wrap gap-3">
    <a href="{{ route('user.riwayat.index') }}"
       class="focus-ring inline-flex items-center gap-2 rounded-2xl bg-gold px-5 py-3 text-sm font-bold text-forest transition hover:brightness-105">
     <i data-lucide="history" width="17" height="17"></i>
     Lihat riwayat bantuan
    </a>
    <a href="{{ route('user.profil.edit') }}"
       class="focus-ring inline-flex items-center gap-2 rounded-2xl bg-white/10 px-5 py-3 text-sm font-bold text-white ring-1 ring-white/20 transition hover:bg-white/15">
     <i data-lucide="user-cog" width="17" height="17"></i>
     Edit data diri
    </a>
   </div>
  </div>

  <!-- Ringkasan dana -->
  <div class="rounded-3xl bg-white/10 p-5 ring-1 ring-white/15 backdrop-blur-sm lg:col-span-2">
   <div class="flex items-center gap-3">
    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-white/10 text-gold">
     <i data-lucide="wallet" width="19" height="19"></i>
    </span>
    <div class="min-w-0">
     <p class="text-xs text-white/65">Total penerimaan bantuan</p>
     <p class="display-font truncate text-2xl font-bold">Rp {{ number_format($masuk, 0, ',', '.') }}</p>
    </div>
   </div>

   <div class="my-4 h-px bg-white/10"></div>

   <div class="flex items-center gap-3">
    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-gold/20 text-gold">
     <i data-lucide="heart-handshake" width="19" height="19"></i>
    </span>
    <div class="min-w-0">
     <p class="text-xs text-white/65">Total dana tersalurkan</p>
     <p class="display-font truncate text-2xl font-bold">Rp {{ number_format($salur, 0, ',', '.') }}</p>
    </div>
   </div>

   <div class="mt-5">
    <div class="mb-1.5 flex items-center justify-between text-xs">
     <span class="text-white/65">Sudah tersalurkan</span>
     <span class="font-bold text-gold">{{ $persen }}%</span>
    </div>
    <div class="h-2 overflow-hidden rounded-full bg-white/15" role="progressbar" aria-valuenow="{{ $persen }}" aria-valuemin="0" aria-valuemax="100" aria-label="Persentase dana tersalurkan">
     <div class="h-full rounded-full bg-gold" style="width: {{ $persen }}%"></div>
    </div>
   </div>
  </div>
 </div>
</section>

<!-- KONTEN: program (kiri) + riwayat (kanan) -->
<div class="mt-8 grid gap-8 lg:grid-cols-3">

 <!-- PROGRAM & INFO BANTUAN -->
 <section class="lg:col-span-2">
  <div class="mb-4">
   <h3 class="display-font text-xl font-bold">Program dan info bantuan</h3>
   <p class="mt-0.5 text-sm text-muted">Bantuan yang tercatat dan informasi untuk warga.</p>
  </div>

  @if(!empty($infoBantuan) && count($infoBantuan))
   <div class="grid gap-4 sm:grid-cols-2">
    @foreach($infoBantuan as $bantuan)
     <article class="group flex flex-col rounded-3xl border border-line bg-white p-5 shadow-sm transition hover:border-green/40 hover:shadow-lift">
      <div class="flex items-start justify-between gap-3">
       <span class="grid h-11 w-11 place-items-center rounded-2xl bg-green-soft text-green">
        <i data-lucide="package-open" width="21" height="21"></i>
       </span>
       @if(!empty($bantuan->tanggal_masuk))
        <span class="rounded-full bg-green-mist px-2.5 py-1 text-[11px] font-semibold text-muted">
         {{ \Carbon\Carbon::parse($bantuan->tanggal_masuk)->locale('id')->translatedFormat('d M Y') }}
        </span>
       @endif
      </div>

      <h4 class="mt-4 text-base font-bold leading-snug">{{ $bantuan->nama_bantuan ?? 'Bantuan Desa' }}</h4>
      <p class="mt-1.5 line-clamp-3 flex-1 text-sm leading-relaxed text-muted">
       {{ $bantuan->keterangan ?: 'Informasi penyaluran dan pendataan bantuan dikelola oleh petugas zakat desa.' }}
      </p>

      <div class="mt-4 flex items-center justify-between rounded-2xl bg-paper px-4 py-2.5 text-sm">
       <span class="text-muted">Jumlah</span>
       <span class="font-bold">{{ number_format((float) ($bantuan->jumlah ?? 0), 0, ',', '.') }} {{ $bantuan->satuan ?? '' }}</span>
      </div>
     </article>
    @endforeach
   </div>
  @else
   <!-- Belum ada program: tampilkan panduan singkat -->
   <div class="overflow-hidden rounded-3xl border border-line bg-white shadow-sm">
    <div class="border-b border-line bg-green-mist px-5 py-4">
     <p class="text-sm font-semibold">Belum ada program yang tercatat. Sambil menunggu, ini yang bisa Anda lakukan:</p>
    </div>
    <ul class="divide-y divide-line">
     <li>
      <a href="{{ route('user.riwayat.index') }}" class="focus-ring flex items-center gap-4 px-5 py-4 transition hover:bg-green-mist">
       <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-green-soft text-green"><i data-lucide="history" width="20" height="20"></i></span>
       <span class="flex-1">
        <span class="block text-sm font-bold">Cek riwayat bantuan</span>
        <span class="block text-sm text-muted">Bantuan dan penyaluran yang dicatat petugas akan muncul di sini.</span>
       </span>
       <i data-lucide="chevron-right" width="18" height="18" class="text-muted"></i>
      </a>
     </li>
     <li>
      <a href="{{ route('user.profil.edit') }}" class="focus-ring flex items-center gap-4 px-5 py-4 transition hover:bg-green-mist">
       <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-[#fff3d8] text-[#a66d13]"><i data-lucide="user-cog" width="20" height="20"></i></span>
       <span class="flex-1">
        <span class="block text-sm font-bold">Lengkapi data diri</span>
        <span class="block text-sm text-muted">Nama dan email yang sesuai memudahkan petugas mencocokkan data warga.</span>
       </span>
       <i data-lucide="chevron-right" width="18" height="18" class="text-muted"></i>
      </a>
     </li>
    </ul>
   </div>
  @endif
 </section>

 <!-- RIWAYAT TERBARU (timeline) -->
 <aside class="lg:col-span-1">
  <div class="rounded-3xl border border-line bg-white p-5 shadow-sm lg:sticky lg:top-24">
   <div class="mb-4 flex items-center justify-between">
    <h3 class="display-font text-lg font-bold">Aktivitas terbaru</h3>
    <a href="{{ route('user.riwayat.index') }}" class="focus-ring rounded-lg px-1 text-sm font-bold text-green hover:underline">Lihat semua</a>
   </div>

   @if(count($riwayatTerbaru))
    <ol class="relative ml-2 space-y-5 border-l-2 border-green-soft pl-6">
     @foreach($riwayatTerbaru as $item)
      <li class="relative">
       <span class="absolute -left-[1.95rem] top-1 grid h-4 w-4 place-items-center rounded-full bg-green ring-4 ring-white"></span>
       <p class="text-sm font-semibold leading-snug">{{ $item->keterangan ?? 'Bantuan tercatat' }}</p>
       <p class="mt-0.5 flex items-center gap-2 text-xs text-muted">
        <span>Catatan #{{ $item->id }}</span>
        <span class="rounded-full bg-green-mist px-2 py-0.5 font-semibold text-green">Tercatat</span>
       </p>
      </li>
     @endforeach
    </ol>
   @else
    <div class="rounded-2xl bg-paper px-4 py-8 text-center">
     <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-white text-muted shadow-sm">
      <i data-lucide="inbox" width="22" height="22"></i>
     </span>
     <p class="mt-3 text-sm font-semibold">Belum ada aktivitas</p>
     <p class="mt-1 text-xs text-muted">Catatan bantuan untuk Anda akan tampil di sini.</p>
    </div>
   @endif
  </div>
 </aside>
</div>
@endsection