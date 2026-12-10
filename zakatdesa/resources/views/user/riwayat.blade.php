@extends('layouts.apps')

@section('title', 'Riwayat Bantuan - Portal Warga')

@section('content')
<!-- HEADER SAMBUTAN -->
<div class="flex flex-col justify-between gap-4 rounded-3xl border border-[#d9e6df] bg-white p-6 shadow-sm sm:flex-row sm:items-center">
 <div>
  <span class="inline-flex items-center gap-1.5 rounded-full bg-[#def3e9] px-3 py-1 text-xs font-bold text-[#126b55]">
   <i data-lucide="heart-handshake" width="14" height="14"></i>
   <span>Transparansi Bantuan</span>
  </span>
  <h1 class="display-font mt-2.5 text-2xl font-bold text-[#12352e] sm:text-3xl">Riwayat Penyaluran & Bantuan</h1>
  <p class="mt-1 text-sm text-[#5e776e]">Lihat catatan aktivitas bantuan yang sudah tercatat di sistem desa.</p>
 </div>

 <div class="flex items-center gap-3 self-start rounded-2xl bg-[#f7f4ed] px-4 py-3 sm:self-auto">
  <div class="grid h-10 w-10 place-items-center rounded-xl bg-[#e4b95e]/30 text-[#12352e]">
   <i data-lucide="file-text" width="18" height="18"></i>
  </div>
  <div>
   <p class="text-[11px] font-medium text-[#5e776e]">Total Catatan</p>
   <p class="text-base font-bold text-[#12352e]">{{ $riwayats->total() }} data</p>
  </div>
 </div>
</div>

<!-- PENCARIAN RINGAN -->
<form method="GET" action="{{ route('user.riwayat.index') }}" class="mt-5 flex flex-col gap-2.5 sm:flex-row">
 <div class="relative flex-1">
  <i data-lucide="search" width="17" height="17" class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[#5e776e]"></i>
  <input type="text"
         name="q"
         value="{{ request('q') }}"
         placeholder="Cari informasi bantuan atau keterangan..."
         class="focus-ring w-full rounded-2xl border border-[#d9e6df] bg-white py-3 pl-11 pr-4 text-sm text-[#12352e] placeholder:text-[#7d948c]">
 </div>
 <div class="flex gap-2">
  <button type="submit" class="focus-ring rounded-2xl bg-[#12352e] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#1a4b41]">
   Cari
  </button>
  @if(request('q'))
   <a href="{{ route('user.riwayat.index') }}" class="focus-ring rounded-2xl border border-[#d9e6df] bg-white px-4 py-3 text-sm font-semibold text-[#5e776e] hover:bg-[#edf5f0]">
    Reset
   </a>
  @endif
 </div>
</form>

<!-- DAFTAR RIWAYAT BERBENTUK KARTU -->
<div class="mt-5 space-y-3">
 @forelse($riwayats as $item)
  <div class="flex flex-col justify-between gap-3 rounded-2xl border border-[#d9e6df] bg-white p-4 shadow-sm transition hover:border-[#b7d3c4] sm:flex-row sm:items-center sm:px-5">
   <div class="flex items-start gap-3.5">
    <span class="mt-0.5 grid h-10 w-10 shrink-0 place-items-center rounded-2xl bg-[#edf5f0] text-[#126b55]">
     <i data-lucide="check-circle-2" width="18" height="18"></i>
    </span>
    <div>
     <p class="text-sm font-semibold text-[#12352e] leading-relaxed">
      {{ $item->keterangan ?? 'Catatan aktivitas bantuan tercatat.' }}
     </p>
     <div class="mt-1.5 flex flex-wrap items-center gap-2 text-xs text-[#5e776e]">
      <span class="rounded-md bg-[#f7f4ed] px-2 py-0.5 font-medium">Catatan #{{ $item->id }}</span>
      @if(!empty($item->penyaluran_id))
       <span>•</span>
       <span>Ref Penyaluran #{{ $item->penyaluran_id }}</span>
      @endif
     </div>
    </div>
   </div>

   <span class="self-start rounded-full bg-[#def3e9] px-3 py-1 text-xs font-bold text-[#126b55] sm:self-center">
    Tercatat
   </span>
  </div>
 @empty
  <div class="rounded-3xl border border-dashed border-[#c9dcd2] bg-white px-6 py-14 text-center">
   <div class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-[#edf5f0] text-[#5e776e]">
    <i data-lucide="inbox" width="22" height="22"></i>
   </div>
   <p class="mt-3 text-sm font-bold text-[#12352e]">Belum ada riwayat bantuan</p>
   <p class="mt-1 text-xs text-[#5e776e]">
    @if(request('q'))
     Tidak ditemukan catatan yang cocok dengan kata kunci "{{ request('q') }}".
    @else
     Catatan penyaluran atau bantuan akan muncul di sini setelah dicatat oleh petugas.
    @endif
   </p>
  </div>
 @endforelse
</div>

@if($riwayats->hasPages())
 <div class="mt-6">
  {{ $riwayats->withQueryString()->links() }}
 </div>
@endif
@endsection