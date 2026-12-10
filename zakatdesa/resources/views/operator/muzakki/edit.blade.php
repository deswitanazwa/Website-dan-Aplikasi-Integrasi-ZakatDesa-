@extends('layouts.app')
@section('page-title', 'Edit Muzakki')

@section('action-area')
<a href="{{ route('operator.muzakki.index') }}" class="focus-ring inline-flex items-center gap-2 rounded-xl border border-[#d9e6df] bg-white px-4 py-2.5 text-sm font-bold text-[#12352e] transition hover:bg-[#f4f9f6]">
 <i data-lucide="arrow-left" width="16" height="16"></i><span>Kembali</span>
</a>
@endsection

@section('content')
<div class="mb-6">
 <p class="text-xs font-bold uppercase tracking-[.15em] text-[#126b55]">Pemberi zakat</p>
 <h2 class="display-font mt-2 text-3xl font-bold">Edit Muzakki</h2>
 <p class="mt-2 max-w-2xl text-sm leading-6 text-[#5e776e]">Perbarui profil, jabatan, kontak,  atau status muzakki.</p>
</div>

<article class="rounded-3xl border border-[#d9e6df] bg-white p-6 shadow-sm">
 <form action="{{ route('operator.muzakki.update', $muzakki->id) }}" method="POST" class="space-y-4">
  @csrf
  @method('PUT')

  <div>
   <label for="nama" class="mb-1 block text-sm font-bold text-[#12352e]">Nama Muzakki</label>
   <input id="nama" type="text" name="nama" value="{{ old('nama', $muzakki->nama) }}" class="w-full rounded-xl border border-[#d9e6df] px-4 py-2.5 text-sm text-[#12352e]" required>
   @error('nama') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
  </div>

  <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
   <div>
    <label for="jabatan" class="mb-1 block text-sm font-bold text-[#12352e]">Jabatan</label>
    <input id="jabatan" type="text" name="jabatan" value="{{ old('jabatan', $muzakki->jabatan) }}" placeholder="Contoh: Direktur / Pegawai / Wiraswasta" class="w-full rounded-xl border border-[#d9e6df] px-4 py-2.5 text-sm text-[#12352e]">
    @error('jabatan') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
   </div>

   <div>
    <label for="no_hp" class="mb-1 block text-sm font-bold text-[#12352e]">No. HP</label>
    <input id="no_hp" type="text" name="no_hp" value="{{ old('no_hp', $muzakki->no_hp ?? $muzakki->hp) }}" class="w-full rounded-xl border border-[#d9e6df] px-4 py-2.5 text-sm text-[#12352e]">
    @error('no_hp') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
   </div>
  </div>

  <div>
   <label for="status" class="mb-1 block text-sm font-bold text-[#12352e]">Status</label>
   @php $currentStatus = old('status', $muzakki->status ?? 'Aktif'); @endphp
   <select id="status" name="status" class="w-full rounded-xl border border-[#d9e6df] bg-white px-4 py-2.5 text-sm text-[#12352e]">
    <option value="Aktif" {{ $currentStatus == 'Aktif' ? 'selected' : '' }}>Aktif</option>
    <option value="Tidak Aktif" {{ $currentStatus == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
   </select>
   @error('status') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
  </div>

  <div class="pt-2">
   <button type="submit" class="focus-ring inline-flex items-center gap-2 rounded-xl bg-[#126b55] px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:brightness-110">
    <i data-lucide="check" width="16" height="16"></i><span>Perbarui Data</span>
   </button>
  </div>
 </form>
</article>
@endsection