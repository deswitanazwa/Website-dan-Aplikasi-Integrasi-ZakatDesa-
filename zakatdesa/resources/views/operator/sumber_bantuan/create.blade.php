@extends('layouts.app')
@section('page-title', 'Tambah Sumber Bantuan')

@section('action-area')
<a href="{{ route('operator.sumber_bantuan.index') }}" class="focus-ring inline-flex items-center gap-2 rounded-xl border border-[#d9e6df] bg-white px-4 py-2.5 text-sm font-bold text-[#12352e] transition hover:bg-[#f4f9f6]">
 <i data-lucide="arrow-left" width="16" height="16"></i><span>Kembali</span>
</a>
@endsection

@section('content')
<div class="mb-6 flex flex-wrap items-end justify-between gap-4">
 <div>
  <p class="text-xs font-bold uppercase tracking-[.15em] text-[#126b55]">Asal dana & bantuan</p>
  <h2 class="display-font mt-2 text-3xl font-bold">Tambah Sumber Bantuan</h2>
  <p class="mt-2 max-w-2xl text-sm leading-6 text-[#5e776e]">Catat asal dana atau program bantuan yang masuk ke sistem.</p>
 </div>
 <a href="{{ route('operator.sumber_bantuan.index') }}" class="focus-ring inline-flex items-center gap-2 rounded-xl border border-[#d9e6df] bg-white px-4 py-2.5 text-sm font-bold text-[#12352e] transition hover:bg-[#f4f9f6]">
  <i data-lucide="arrow-left" width="16" height="16"></i><span>Kembali ke Daftar</span>
 </a>
</div>

<article class="rounded-3xl border border-[#d9e6df] bg-white p-6 shadow-sm">
 <form action="{{ route('operator.sumber_bantuan.store') }}" method="POST" class="space-y-4">
  @csrf

  <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
   <div>
    <label for="nama_sumber" class="mb-1 block text-sm font-bold text-[#12352e]">Nama Sumber</label>
    <input id="nama_sumber" type="text" name="nama_sumber" value="{{ old('nama_sumber') }}" placeholder="Contoh: Zakat Mal / Dana Desa / CSR Bank" class="w-full rounded-xl border border-[#d9e6df] px-4 py-2.5 text-sm text-[#12352e]" required>
    @error('nama_sumber') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
   </div>

   <div>
    <label for="jenis_sumber" class="mb-1 block text-sm font-bold text-[#12352e]">Jenis Sumber</label>
    <input id="jenis_sumber" type="text" name="jenis_sumber" value="{{ old('jenis_sumber') }}" placeholder="Contoh: Zakat / Infak / Pemerintah / CSR" class="w-full rounded-xl border border-[#d9e6df] px-4 py-2.5 text-sm text-[#12352e]">
    @error('jenis_sumber') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
   </div>
  </div>

  <div>
   <label for="keterangan" class="mb-1 block text-sm font-bold text-[#12352e]">Keterangan</label>
   <textarea id="keterangan" name="keterangan" rows="3" placeholder="Catatan tambahan mengenai sumber bantuan" class="w-full rounded-xl border border-[#d9e6df] px-4 py-2.5 text-sm text-[#12352e]">{{ old('keterangan') }}</textarea>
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