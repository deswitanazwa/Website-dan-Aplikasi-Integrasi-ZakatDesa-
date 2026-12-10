@extends('layouts.app')
@section('page-title', 'Tambah Bantuan')

@section('action-area')
<a href="{{ route('operator.bantuan.index') }}" class="focus-ring inline-flex items-center gap-2 rounded-xl border border-[#d9e6df] bg-white px-4 py-2.5 text-sm font-bold text-[#12352e] transition hover:bg-[#f4f9f6]">
 <i data-lucide="arrow-left" width="16" height="16"></i><span>Kembali</span>
</a>
@endsection

@section('content')
<div class="mb-6 flex flex-wrap items-end justify-between gap-4">
 <div>
  <p class="text-xs font-bold uppercase tracking-[.15em] text-[#126b55]">Transaksi masuk</p>
  <h2 class="display-font mt-2 text-3xl font-bold">Tambah Bantuan</h2>
  <p class="mt-2 max-w-2xl text-sm leading-6 text-[#5e776e]">Catat penerimaan program atau stok bantuan beserta sumber bantuan, jumlah, satuan, dan tanggal masuk.</p>
 </div>
 <a href="{{ route('operator.bantuan.index') }}" class="focus-ring inline-flex items-center gap-2 rounded-xl border border-[#d9e6df] bg-white px-4 py-2.5 text-sm font-bold text-[#12352e] transition hover:bg-[#f4f9f6]">
  <i data-lucide="arrow-left" width="16" height="16"></i><span>Kembali ke Daftar</span>
 </a>
</div>

<article class="rounded-3xl border border-[#d9e6df] bg-white p-6 shadow-sm">
 <form action="{{ route('operator.bantuan.store') }}" method="POST" class="space-y-4">
  @csrf

  <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
   <div>
    <label for="sumber_bantuan_id" class="mb-1 block text-sm font-bold text-[#12352e]">Sumber Bantuan</label>
    <select id="sumber_bantuan_id" name="sumber_bantuan_id" class="w-full rounded-xl border border-[#d9e6df] bg-white px-4 py-2.5 text-sm text-[#12352e]" required>
     <option value="">-- Pilih Sumber Bantuan --</option>
     @foreach($sumberBantuans ?? [] as $sumber)
      <option value="{{ $sumber->id }}" {{ old('sumber_bantuan_id') == $sumber->id ? 'selected' : '' }}>
       {{ $sumber->nama_sumber ?? $sumber->nama ?? ('Sumber #' . $sumber->id) }}
      </option>
     @endforeach
    </select>
    @error('sumber_bantuan_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
   </div>

   <div>
    <label for="nama_bantuan" class="mb-1 block text-sm font-bold text-[#12352e]">Nama Bantuan</label>
    <input id="nama_bantuan" type="text" name="nama_bantuan" value="{{ old('nama_bantuan') }}" placeholder="Contoh: Beras / Paket Sembako / Dana Tunai" class="w-full rounded-xl border border-[#d9e6df] px-4 py-2.5 text-sm text-[#12352e]" required>
    @error('nama_bantuan') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
   </div>
  </div>

  <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
   <div>
    <label for="jumlah" class="mb-1 block text-sm font-bold text-[#12352e]">Jumlah</label>
    <input id="jumlah" type="number" step="0.01" min="0" name="jumlah" value="{{ old('jumlah', 0) }}" class="w-full rounded-xl border border-[#d9e6df] px-4 py-2.5 text-sm text-[#12352e]" required>
    @error('jumlah') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
   </div>

   <div>
    <label for="satuan" class="mb-1 block text-sm font-bold text-[#12352e]">Satuan</label>
    <input id="satuan" type="text" name="satuan" value="{{ old('satuan') }}" placeholder="Contoh: Rupiah, Kg, Paket" class="w-full rounded-xl border border-[#d9e6df] px-4 py-2.5 text-sm text-[#12352e]">
    @error('satuan') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
   </div>

   <div>
    <label for="tanggal_masuk" class="mb-1 block text-sm font-bold text-[#12352e]">Tanggal Masuk</label>
    <input id="tanggal_masuk" type="date" name="tanggal_masuk" value="{{ old('tanggal_masuk', date('Y-m-d')) }}" class="w-full rounded-xl border border-[#d9e6df] px-4 py-2.5 text-sm text-[#12352e]">
    @error('tanggal_masuk') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
   </div>
  </div>

  <div>
   <label for="keterangan" class="mb-1 block text-sm font-bold text-[#12352e]">Keterangan</label>
   <textarea id="keterangan" name="keterangan" rows="3" placeholder="Catatan tambahan mengenai bantuan yang masuk" class="w-full rounded-xl border border-[#d9e6df] px-4 py-2.5 text-sm text-[#12352e]">{{ old('keterangan') }}</textarea>
   @error('keterangan') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
  </div>

  <div class="pt-2">
   <button type="submit" class="focus-ring inline-flex items-center gap-2 rounded-xl bg-[#126b55] px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:brightness-110">
    <i data-lucide="save" width="16" height="16"></i><span>Simpan Data</span>
   </button>
  </div>
 </form>
</article>
@endsection