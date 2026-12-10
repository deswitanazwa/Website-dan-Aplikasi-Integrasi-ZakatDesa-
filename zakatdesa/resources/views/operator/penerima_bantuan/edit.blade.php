@extends('layouts.app')
@section('page-title', 'Edit Penerima Bantuan')

@section('action-area')
<a href="{{ route('operator.penerima_bantuan.index') }}" class="focus-ring inline-flex items-center gap-2 rounded-xl border border-[#d9e6df] bg-white px-4 py-2.5 text-sm font-bold text-[#12352e] transition hover:bg-[#f4f9f6]">
 <i data-lucide="arrow-left" width="16" height="16"></i><span>Kembali</span>
</a>
@endsection

@section('content')
<div class="mb-6">
 <p class="text-xs font-bold uppercase tracking-[.15em] text-[#126b55]">Penerima manfaat</p>
 <h2 class="display-font mt-2 text-3xl font-bold">Edit Penerima Bantuan</h2>
 <p class="mt-2 max-w-2xl text-sm leading-6 text-[#5e776e]">Perbarui data penetapan penerima bantuan, status, atau catatan keterangan.</p>
</div>

<article class="rounded-3xl border border-[#d9e6df] bg-white p-6 shadow-sm">
 <form action="{{ route('operator.penerima_bantuan.update', $penerima_bantuan->id) }}" method="POST" class="space-y-4">
  @csrf
  @method('PUT')

  <div>
   <label for="warga_id" class="mb-1 block text-sm font-bold text-[#12352e]">Warga / Mustahik</label>
   <select id="warga_id" name="warga_id" class="w-full rounded-xl border border-[#d9e6df] bg-white px-4 py-2.5 text-sm text-[#12352e]" required>
    <option value="">-- Pilih Warga --</option>
    @foreach($wargas as $warga)
     <option value="{{ $warga->id }}" {{ old('warga_id', $penerima_bantuan->warga_id) == $warga->id ? 'selected' : '' }}>
      {{ $warga->nama }} ({{ $warga->nik }})
     </option>
    @endforeach
   </select>
   @error('warga_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
  </div>

  <div>
   <label for="bantuan_id" class="mb-1 block text-sm font-bold text-[#12352e]">Bantuan</label>
   <select id="bantuan_id" name="bantuan_id" class="w-full rounded-xl border border-[#d9e6df] bg-white px-4 py-2.5 text-sm text-[#12352e]" required>
    <option value="">-- Pilih Bantuan --</option>
    @foreach($bantuans as $bantuan)
     <option value="{{ $bantuan->id }}" {{ old('bantuan_id', $penerima_bantuan->bantuan_id) == $bantuan->id ? 'selected' : '' }}>
      {{ $bantuan->nama_bantuan }}
     </option>
    @endforeach
   </select>
   @error('bantuan_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
  </div>

  <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
   <div>
    <label for="status" class="mb-1 block text-sm font-bold text-[#12352e]">Status</label>
    @php $currentStatus = old('status', $penerima_bantuan->status); @endphp
    <select id="status" name="status" class="w-full rounded-xl border border-[#d9e6df] bg-white px-4 py-2.5 text-sm text-[#12352e]">
     <option value="Ditetapkan" {{ $currentStatus == 'Ditetapkan' ? 'selected' : '' }}>Ditetapkan</option>
     <option value="Diverifikasi" {{ $currentStatus == 'Diverifikasi' ? 'selected' : '' }}>Diverifikasi</option>
     <option value="Disalurkan" {{ $currentStatus == 'Disalurkan' ? 'selected' : '' }}>Disalurkan</option>
     <option value="Dibatalkan" {{ $currentStatus == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
    </select>
    @error('status') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
   </div>

   <div>
    <label for="tanggal_ditetapkan" class="mb-1 block text-sm font-bold text-[#12352e]">Tanggal Ditetapkan</label>
    <input id="tanggal_ditetapkan" type="date" name="tanggal_ditetapkan" value="{{ old('tanggal_ditetapkan', $penerima_bantuan->tanggal_ditetapkan) }}" class="w-full rounded-xl border border-[#d9e6df] px-4 py-2.5 text-sm text-[#12352e]">
    @error('tanggal_ditetapkan') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
   </div>
  </div>

  <div>
   <label for="keterangan" class="mb-1 block text-sm font-bold text-[#12352e]">Keterangan</label>
   <textarea id="keterangan" name="keterangan" rows="3" class="w-full rounded-xl border border-[#d9e6df] px-4 py-2.5 text-sm text-[#12352e]">{{ old('keterangan', $penerima_bantuan->keterangan) }}</textarea>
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