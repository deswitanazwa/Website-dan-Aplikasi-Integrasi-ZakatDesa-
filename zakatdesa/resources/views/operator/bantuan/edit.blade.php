@extends('layouts.app')
@section('page-title', 'Edit Bantuan')

@section('action-area')
<a href="{{ route('operator.bantuan.index') }}" class="focus-ring inline-flex items-center gap-2 rounded-xl border border-[#d9e6df] bg-white px-4 py-2.5 text-sm font-bold text-[#12352e] transition hover:bg-[#f4f9f6]">
 <i data-lucide="arrow-left" width="16" height="16"></i><span>Kembali</span>
</a>
@endsection

@section('content')
<div class="mb-6 flex flex-wrap items-end justify-between gap-4">
 <div>
  <p class="text-xs font-bold uppercase tracking-[.15em] text-[#126b55]">Transaksi masuk</p>
  <h2 class="display-font mt-2 text-3xl font-bold">Edit Bantuan</h2>
  <p class="mt-2 max-w-2xl text-sm leading-6 text-[#5e776e]">Perbarui sumber bantuan, nama bantuan, jumlah, satuan, tanggal masuk, atau keterangan.</p>
 </div>
 <a href="{{ route('operator.bantuan.index') }}" class="focus-ring inline-flex items-center gap-2 rounded-xl border border-[#d9e6df] bg-white px-4 py-2.5 text-sm font-bold text-[#12352e] transition hover:bg-[#f4f9f6]">
  <i data-lucide="arrow-left" width="16" height="16"></i><span>Kembali ke Daftar</span>
 </a>
</div>

<article class="rounded-3xl border border-[#d9e6df] bg-white p-6 shadow-sm">
 <form action="{{ route('operator.bantuan.update', $bantuan->id) }}" method="POST" class="space-y-4">
  @csrf
  @method('PUT')

  <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
   <div>
    <label for="sumber_bantuan_id" class="mb-1 block text-sm font-bold text-[#12352e]">Sumber Bantuan</label>
    @php $currentSumber = old('sumber_bantuan_id', $bantuan->sumber_bantuan_id); @endphp
    <select id="sumber_bantuan_id" name="sumber_bantuan_id" class="w-full rounded-xl border border-[#d9e6df] bg-white px-4 py-2.5 text-sm text-[#12352e]" required>
     <option value="">-- Pilih Sumber Bantuan --</option>
     @foreach($sumberBantuans ?? [] as $sumber)
      <option value="{{ $sumber->id }}" {{ $currentSumber == $sumber->id ? 'selected' : '' }}>
       {{ $sumber->nama_sumber ?? $sumber->nama ?? ('Sumber #' . $sumber->id) }}
      </option>
     @endforeach
    </select>
    @error('sumber_bantuan_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
   </div>

   <div>
    <label for="nama_bantuan" class="mb-1 block text-sm font-bold text-[#12352e]">Nama Bantuan</label>
    <input id="nama_bantuan" type="text" name="nama_bantuan" value="{{ old('nama_bantuan', $bantuan->nama_bantuan) }}" class="w-full rounded-xl border border-[#d9e6df] px-4 py-2.5 text-sm text-[#12352e]" required>
    @error('nama_bantuan') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
   </div>
  </div>

  <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
   <div>
    <label for="jumlah" class="mb-1 block text-sm font-bold text-[#12352e]">Jumlah</label>
    <input id="jumlah" type="number" step="0.01" min="0" name="jumlah" value="{{ old('jumlah', $bantuan->jumlah ?? 0) }}" class="w-full rounded-xl border border-[#d9e6df] px-4 py-2.5 text-sm text-[#12352e]" required>
    @error('jumlah') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
   </div>

   <div>
    <label for="satuan" class="mb-1 block text-sm font-bold text-[#12352e]">Satuan</label>
    <input id="satuan" type="text" name="satuan" value="{{ old('satuan', $bantuan->satuan) }}" placeholder="Contoh: Rupiah, Kg, Paket" class="w-full rounded-xl border border-[#d9e6df] px-4 py-2.5 text-sm text-[#12352e]">
    @error('satuan') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
   </div>

   <div>
    <label for="tanggal_masuk" class="mb-1 block text-sm font-bold text-[#12352e]">Tanggal Masuk</label>
    @php
      $tglMasuk = old('tanggal_masuk', $bantuan->tanggal_masuk);
      if (!empty($tglMasuk)) {
          try {
              $tglMasuk = \Carbon\Carbon::parse($tglMasuk)->format('Y-m-d');
          } catch (\Exception $e) {
          }
      }
    @endphp
    <input id="tanggal_masuk" type="date" name="tanggal_masuk" value="{{ $tglMasuk }}" class="w-full rounded-xl border border-[#d9e6df] px-4 py-2.5 text-sm text-[#12352e]">
    @error('tanggal_masuk') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
   </div>
  </div>

  <div>
   <label for="keterangan" class="mb-1 block text-sm font-bold text-[#12352e]">Keterangan</label>
   <textarea id="keterangan" name="keterangan" rows="3" class="w-full rounded-xl border border-[#d9e6df] px-4 py-2.5 text-sm text-[#12352e]">{{ old('keterangan', $bantuan->keterangan) }}</textarea>
   @error('keterangan') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
  </div>

  <div class="pt-2">
   <button type="submit" class="focus-ring inline-flex items-center gap-2 rounded-xl bg-[#126b55] px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:brightness-110">
    <i data-lucide="check" width="16" height="16"></i><span>Perbarui Data</span>
   </button>
  </div>
 </form>
</article>
@endsection