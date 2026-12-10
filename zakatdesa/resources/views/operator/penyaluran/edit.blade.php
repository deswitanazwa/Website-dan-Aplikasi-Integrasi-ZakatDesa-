@extends('layouts.app')
@section('page-title', 'Edit Penyaluran Bantuan')

@section('action-area')
<a href="{{ route('operator.penyaluran.index') }}" class="focus-ring inline-flex items-center gap-2 rounded-xl border border-[#d9e6df] bg-white px-4 py-2.5 text-sm font-bold text-[#12352e] transition hover:bg-[#f4f9f6]">
 <i data-lucide="arrow-left" width="16" height="16"></i><span>Kembali</span>
</a>
@endsection

@section('content')
<div class="mb-6 flex flex-wrap items-end justify-between gap-4">
 <div>
  <p class="text-xs font-bold uppercase tracking-[.15em] text-[#126b55]">Distribusi manfaat</p>
  <h2 class="display-font mt-2 text-3xl font-bold">Edit Penyaluran Bantuan</h2>
  <p class="mt-2 max-w-2xl text-sm leading-6 text-[#5e776e]">Perbarui data penerima, program bantuan, jumlah, tanggal, status, atau keterangan penyaluran.</p>
 </div>
 <a href="{{ route('operator.penyaluran.index') }}" class="focus-ring inline-flex items-center gap-2 rounded-xl border border-[#d9e6df] bg-white px-4 py-2.5 text-sm font-bold text-[#12352e] transition hover:bg-[#f4f9f6]">
  <i data-lucide="arrow-left" width="16" height="16"></i><span>Kembali ke Daftar</span>
 </a>
</div>

<article class="rounded-3xl border border-[#d9e6df] bg-white p-6 shadow-sm">
 <form action="{{ route('operator.penyaluran.update', $penyaluran->id) }}" method="POST" class="space-y-4">
  @csrf
  @method('PUT')

  <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
   <div>
    <label for="penerima_id" class="mb-1 block text-sm font-bold text-[#12352e]">Penerima / Mustahik</label>
    @php $currentPenerima = old('penerima_id', $penyaluran->penerima_id); @endphp
    <select id="penerima_id" name="penerima_id" class="w-full rounded-xl border border-[#d9e6df] bg-white px-4 py-2.5 text-sm text-[#12352e]" required>
     <option value="">-- Pilih Penerima --</option>
     @foreach($penerimas ?? [] as $penerima)
      <option value="{{ $penerima->id }}" {{ $currentPenerima == $penerima->id ? 'selected' : '' }}>
       {{ $penerima->warga->nama ?? $penerima->nama ?? ('Penerima #' . $penerima->id) }}
       @if(!empty($penerima->warga->nik)) ({{ $penerima->warga->nik }}) @endif
      </option>
     @endforeach
    </select>
    @error('penerima_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
   </div>

   <div>
    <label for="bantuan_id" class="mb-1 block text-sm font-bold text-[#12352e]">Program Bantuan</label>
    @php $currentBantuan = old('bantuan_id', $penyaluran->bantuan_id); @endphp
    <select id="bantuan_id" name="bantuan_id" class="w-full rounded-xl border border-[#d9e6df] bg-white px-4 py-2.5 text-sm text-[#12352e]" required>
     <option value="">-- Pilih Bantuan --</option>
     @foreach($bantuans ?? [] as $bantuan)
      <option value="{{ $bantuan->id }}" {{ $currentBantuan == $bantuan->id ? 'selected' : '' }}>
       {{ $bantuan->nama_bantuan ?? ('Bantuan #' . $bantuan->id) }}
      </option>
     @endforeach
    </select>
    @error('bantuan_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
   </div>
  </div>

  <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
   <div>
    <label for="jumlah" class="mb-1 block text-sm font-bold text-[#12352e]">Jumlah (Rp)</label>
    <input id="jumlah" type="number" step="0.01" min="0" name="jumlah" value="{{ old('jumlah', $penyaluran->jumlah ?? 0) }}" class="w-full rounded-xl border border-[#d9e6df] px-4 py-2.5 text-sm text-[#12352e]" required>
    @error('jumlah') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
   </div>

   <div>
    <label for="tanggal_penyaluran" class="mb-1 block text-sm font-bold text-[#12352e]">Tanggal Penyaluran</label>
    <input id="tanggal_penyaluran" type="date" name="tanggal_penyaluran" value="{{ old('tanggal_penyaluran', $penyaluran->tanggal_penyaluran) }}" class="w-full rounded-xl border border-[#d9e6df] px-4 py-2.5 text-sm text-[#12352e]" required>
    @error('tanggal_penyaluran') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
   </div>

   <div>
    <label for="status" class="mb-1 block text-sm font-bold text-[#12352e]">Status</label>
    @php $currentStatus = old('status', $penyaluran->status); @endphp
    <select id="status" name="status" class="w-full rounded-xl border border-[#d9e6df] bg-white px-4 py-2.5 text-sm text-[#12352e]">
     <option value="Tersalurkan" {{ $currentStatus == 'Tersalurkan' ? 'selected' : '' }}>Tersalurkan</option>
     <option value="Diproses" {{ $currentStatus == 'Diproses' ? 'selected' : '' }}>Diproses</option>
     <option value="Pending" {{ $currentStatus == 'Pending' ? 'selected' : '' }}>Pending</option>
    </select>
    @error('status') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
   </div>
  </div>

  <div>
   <label for="keterangan" class="mb-1 block text-sm font-bold text-[#12352e]">Keterangan</label>
   <textarea id="keterangan" name="keterangan" rows="3" class="w-full rounded-xl border border-[#d9e6df] px-4 py-2.5 text-sm text-[#12352e]">{{ old('keterangan', $penyaluran->keterangan) }}</textarea>
   @error('keterangan') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
  </div>

  <div class="pt-2">
   <button type="submit" class="focus-ring inline-flex items-center gap-2 rounded-xl bg-[#126b55] px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:brightness-110">
    <i data-lucide="check" width="16" height="16"></i><span>Perbarui Penyaluran</span>
   </button>
  </div>
 </form>
</article>
@endsection