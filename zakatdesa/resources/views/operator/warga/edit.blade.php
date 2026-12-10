@extends('layouts.app')
@section('page-title', 'Edit Warga Desa')

@section('action-area')
<a href="{{ route('operator.warga.index') }}" class="focus-ring inline-flex items-center gap-2 rounded-xl border border-[#d9e6df] bg-white px-4 py-2.5 text-sm font-bold text-[#12352e] transition hover:bg-[#f4f9f6]">
 <i data-lucide="arrow-left" width="16" height="16"></i><span>Kembali</span>
</a>
@endsection

@section('content')
<div class="mb-6 flex flex-wrap items-end justify-between gap-4">
 <div>
  <p class="text-xs font-bold uppercase tracking-[.15em] text-[#126b55]">Master Data Penduduk</p>
  <h2 class="display-font mt-2 text-3xl font-bold">Edit Data Warga</h2>
  <p class="mt-2 max-w-2xl text-sm leading-6 text-[#5e776e]">Perbarui identitas kependudukan, kondisi ekonomi, dan desil warga desa.</p>
 </div>
 <a href="{{ route('operator.warga.index') }}" class="focus-ring inline-flex items-center gap-2 rounded-xl border border-[#d9e6df] bg-white px-4 py-2.5 text-sm font-bold text-[#12352e] transition hover:bg-[#f4f9f6]">
  <i data-lucide="arrow-left" width="16" height="16"></i><span>Kembali ke Daftar</span>
 </a>
</div>

<article class="rounded-3xl border border-[#d9e6df] bg-white p-6 shadow-sm">
 <form action="{{ route('operator.warga.update', $warga->id) }}" method="POST" class="space-y-4">
  @csrf
  @method('PUT')

  <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
   <div>
    <label for="nik" class="mb-1 block text-sm font-bold text-[#12352e]">NIK</label>
    <input id="nik" type="text" name="nik" value="{{ old('nik', $warga->nik) }}" class="w-full rounded-xl border border-[#d9e6df] px-4 py-2.5 text-sm text-[#12352e]" required>
    @error('nik') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
   </div>

   <div>
    <label for="nama" class="mb-1 block text-sm font-bold text-[#12352e]">Nama Lengkap</label>
    <input id="nama" type="text" name="nama" value="{{ old('nama', $warga->nama) }}" class="w-full rounded-xl border border-[#d9e6df] px-4 py-2.5 text-sm text-[#12352e]" required>
    @error('nama') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
   </div>
  </div>

  <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
   <div>
    <label for="jenis_kelamin" class="mb-1 block text-sm font-bold text-[#12352e]">Jenis Kelamin</label>
    @php $currentJk = old('jenis_kelamin', $warga->jenis_kelamin); @endphp
    <select id="jenis_kelamin" name="jenis_kelamin" class="w-full rounded-xl border border-[#d9e6df] bg-white px-4 py-2.5 text-sm text-[#12352e]">
     <option value="">-- Pilih --</option>
     <option value="Laki-laki" {{ $currentJk == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
     <option value="Perempuan" {{ $currentJk == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
    </select>
    @error('jenis_kelamin') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
   </div>

   <div>
    <label for="tempat_lahir" class="mb-1 block text-sm font-bold text-[#12352e]">Tempat Lahir</label>
    <input id="tempat_lahir" type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $warga->tempat_lahir) }}" class="w-full rounded-xl border border-[#d9e6df] px-4 py-2.5 text-sm text-[#12352e]">
    @error('tempat_lahir') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
   </div>

   <div>
    <label for="tanggal_lahir" class="mb-1 block text-sm font-bold text-[#12352e]">Tanggal Lahir</label>
    <input id="tanggal_lahir" type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $warga->tanggal_lahir) }}" class="w-full rounded-xl border border-[#d9e6df] px-4 py-2.5 text-sm text-[#12352e]">
    @error('tanggal_lahir') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
   </div>
  </div>

  <div>
   <label for="alamat" class="mb-1 block text-sm font-bold text-[#12352e]">Alamat</label>
   <textarea id="alamat" name="alamat" rows="2" class="w-full rounded-xl border border-[#d9e6df] px-4 py-2.5 text-sm text-[#12352e]">{{ old('alamat', $warga->alamat) }}</textarea>
   @error('alamat') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
  </div>

  <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
   <div>
    <label for="no_hp" class="mb-1 block text-sm font-bold text-[#12352e]">No. HP</label>
    <input id="no_hp" type="text" name="no_hp" value="{{ old('no_hp', $warga->no_hp) }}" class="w-full rounded-xl border border-[#d9e6df] px-4 py-2.5 text-sm text-[#12352e]">
    @error('no_hp') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
   </div>

   <div>
    <label for="pekerjaan" class="mb-1 block text-sm font-bold text-[#12352e]">Pekerjaan</label>
    <input id="pekerjaan" type="text" name="pekerjaan" value="{{ old('pekerjaan', $warga->pekerjaan) }}" class="w-full rounded-xl border border-[#d9e6df] px-4 py-2.5 text-sm text-[#12352e]">
    @error('pekerjaan') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
   </div>

   <div>
    <label for="penghasilan" class="mb-1 block text-sm font-bold text-[#12352e]">Penghasilan (Rp)</label>
    <input id="penghasilan" type="number" step="0.01" min="0" name="penghasilan" value="{{ old('penghasilan', $warga->penghasilan ?? 0) }}" class="w-full rounded-xl border border-[#d9e6df] px-4 py-2.5 text-sm text-[#12352e]">
    @error('penghasilan') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
   </div>
  </div>

  <div class="grid grid-cols-1 gap-4 sm:grid-cols-4">
   <div>
    <label for="jumlah_tanggungan" class="mb-1 block text-sm font-bold text-[#12352e]">Jumlah Tanggungan</label>
    <input id="jumlah_tanggungan" type="number" min="0" name="jumlah_tanggungan" value="{{ old('jumlah_tanggungan', $warga->jumlah_tanggungan ?? 0) }}" class="w-full rounded-xl border border-[#d9e6df] px-4 py-2.5 text-sm text-[#12352e]">
    @error('jumlah_tanggungan') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
   </div>

   <div>
    <label for="desil" class="mb-1 block text-sm font-bold text-[#12352e]">Desil</label>
    @php $currentDesil = old('desil', $warga->desil); @endphp
    <select id="desil" name="desil" class="w-full rounded-xl border border-[#d9e6df] bg-white px-4 py-2.5 text-sm text-[#12352e]">
     <option value="">-- Pilih Desil --</option>
     @for($i = 1; $i <= 10; $i++)
      <option value="Desil {{ $i }}" {{ $currentDesil == "Desil $i" ? 'selected' : '' }}>Desil {{ $i }}</option>
     @endfor
    </select>
    @error('desil') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
   </div>

   <div>
    <label for="kondisi_ekonomi" class="mb-1 block text-sm font-bold text-[#12352e]">Kondisi Ekonomi</label>
    <input id="kondisi_ekonomi" type="text" name="kondisi_ekonomi" value="{{ old('kondisi_ekonomi', $warga->kondisi_ekonomi) }}" class="w-full rounded-xl border border-[#d9e6df] px-4 py-2.5 text-sm text-[#12352e]">
    @error('kondisi_ekonomi') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
   </div>

   <div>
    <label for="kondisi_rumah" class="mb-1 block text-sm font-bold text-[#12352e]">Kondisi Rumah</label>
    <input id="kondisi_rumah" type="text" name="kondisi_rumah" value="{{ old('kondisi_rumah', $warga->kondisi_rumah) }}" class="w-full rounded-xl border border-[#d9e6df] px-4 py-2.5 text-sm text-[#12352e]">
    @error('kondisi_rumah') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
   </div>
  </div>

  <div class="pt-2">
   <button type="submit" class="focus-ring inline-flex items-center gap-2 rounded-xl bg-[#126b55] px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:brightness-110">
    <i data-lucide="check" width="16" height="16"></i><span>Perbarui Data</span>
   </button>
  </div>
 </form>
</article>
@endsection