@extends('layouts.apps')

@section('title', 'Data Diri Warga - Portal Warga')

@section('content')
<div class="mx-auto max-w-3xl">
 <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
  <div>
   <span class="inline-flex items-center gap-1.5 rounded-full bg-[#def3e9] px-3 py-1 text-xs font-bold text-[#126b55]">
    <i data-lucide="id-card" width="14" height="14"></i>
    <span>Data Warga</span>
   </span>
   <h1 class="display-font mt-2 text-2xl font-bold text-[#12352e]">Edit Data Diri Warga</h1>
   <p class="text-sm text-[#5e776e]">Lengkapi dan perbarui data diri kamu yang tercatat pada tabel warga.</p>
  </div>
  <a href="{{ route('user.dashboard') }}" class="focus-ring rounded-2xl border border-[#d9e6df] bg-white px-4 py-2 text-xs font-bold text-[#12352e] hover:bg-[#edf5f0]">
   Kembali ke Beranda
  </a>
 </div>

 @if($errors->any())
  <div class="mb-5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
   <ul class="list-disc pl-4 space-y-1">
    @foreach($errors->all() as $error)
     <li>{{ $error }}</li>
    @endforeach
   </ul>
  </div>
 @endif

 @if(! $warga)
  <div class="mb-5 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-800">
   Data warga untuk akun kamu belum ada. Isi form di bawah (minimal NIK dan Nama Lengkap) lalu simpan untuk membuat data warga baru.
  </div>
 @endif

 <form method="POST" action="{{ route('user.profil.update') }}" class="space-y-6 rounded-3xl border border-[#d9e6df] bg-white p-6 shadow-sm">
  @csrf
  @method('PUT')

  <!-- IDENTITAS UTAMA -->
  <div>
   <h2 class="text-sm font-bold uppercase tracking-wider text-[#126b55]">Identitas Utama</h2>
   <div class="mt-3 grid gap-4 sm:grid-cols-2">
    <div>
     <label for="nik" class="block text-sm font-semibold text-[#12352e]">NIK <span class="text-red-600">*</span></label>
     <input id="nik" type="text" name="nik" maxlength="20"
            value="{{ old('nik', $warga->nik ?? '') }}"
            required
            class="focus-ring mt-1.5 w-full rounded-2xl border border-[#cde0d6] px-4 py-2.5 text-sm text-[#12352e]">
    </div>

    <div>
     <label for="nama" class="block text-sm font-semibold text-[#12352e]">Nama Lengkap <span class="text-red-600">*</span></label>
     <input id="nama" type="text" name="nama" maxlength="100"
            value="{{ old('nama', $warga->nama ?? $user->name) }}"
            required
            class="focus-ring mt-1.5 w-full rounded-2xl border border-[#cde0d6] px-4 py-2.5 text-sm text-[#12352e]">
    </div>

    <div>
     <label for="jenis_kelamin" class="block text-sm font-semibold text-[#12352e]">Jenis Kelamin</label>
     @php $jk = old('jenis_kelamin', $warga->jenis_kelamin ?? ''); @endphp
     <select id="jenis_kelamin" name="jenis_kelamin"
             class="focus-ring mt-1.5 w-full rounded-2xl border border-[#cde0d6] bg-white px-4 py-2.5 text-sm text-[#12352e]">
      <option value="">-- Pilih --</option>
      <option value="Laki-laki" {{ $jk === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
      <option value="Perempuan" {{ $jk === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
     </select>
    </div>

    <div>
     <label for="no_hp" class="block text-sm font-semibold text-[#12352e]">No. HP</label>
     <input id="no_hp" type="text" name="no_hp" maxlength="20"
            value="{{ old('no_hp', $warga->no_hp ?? '') }}"
            class="focus-ring mt-1.5 w-full rounded-2xl border border-[#cde0d6] px-4 py-2.5 text-sm text-[#12352e]">
    </div>

    <div>
     <label for="tempat_lahir" class="block text-sm font-semibold text-[#12352e]">Tempat Lahir</label>
     <input id="tempat_lahir" type="text" name="tempat_lahir" maxlength="50"
            value="{{ old('tempat_lahir', $warga->tempat_lahir ?? '') }}"
            class="focus-ring mt-1.5 w-full rounded-2xl border border-[#cde0d6] px-4 py-2.5 text-sm text-[#12352e]">
    </div>

    <div>
     <label for="tanggal_lahir" class="block text-sm font-semibold text-[#12352e]">Tanggal Lahir</label>
     <input id="tanggal_lahir" type="date" name="tanggal_lahir"
            value="{{ old('tanggal_lahir', !empty($warga?->tanggal_lahir) ? \Carbon\Carbon::parse($warga->tanggal_lahir)->format('Y-m-d') : '') }}"
            class="focus-ring mt-1.5 w-full rounded-2xl border border-[#cde0d6] px-4 py-2.5 text-sm text-[#12352e]">
    </div>
   </div>

   <div class="mt-4">
    <label for="alamat" class="block text-sm font-semibold text-[#12352e]">Alamat</label>
    <textarea id="alamat" name="alamat" rows="3"
              class="focus-ring mt-1.5 w-full rounded-2xl border border-[#cde0d6] px-4 py-2.5 text-sm text-[#12352e]">{{ old('alamat', $warga->alamat ?? '') }}</textarea>
   </div>
  </div>

  <!-- EKONOMI & KONDISI -->
  <div class="border-t border-[#e6efe9] pt-6">
   <h2 class="text-sm font-bold uppercase tracking-wider text-[#126b55]">Ekonomi & Kondisi</h2>
   <div class="mt-3 grid gap-4 sm:grid-cols-2">
    <div>
     <label for="pekerjaan" class="block text-sm font-semibold text-[#12352e]">Pekerjaan</label>
     <input id="pekerjaan" type="text" name="pekerjaan" maxlength="100"
            value="{{ old('pekerjaan', $warga->pekerjaan ?? '') }}"
            class="focus-ring mt-1.5 w-full rounded-2xl border border-[#cde0d6] px-4 py-2.5 text-sm text-[#12352e]">
    </div>

    <div>
     <label for="penghasilan" class="block text-sm font-semibold text-[#12352e]">Penghasilan (Rp)</label>
     <input id="penghasilan" type="number" step="0.01" min="0" name="penghasilan"
            value="{{ old('penghasilan', $warga->penghasilan ?? '') }}"
            class="focus-ring mt-1.5 w-full rounded-2xl border border-[#cde0d6] px-4 py-2.5 text-sm text-[#12352e]">
    </div>

    <div>
     <label for="jumlah_tanggungan" class="block text-sm font-semibold text-[#12352e]">Jumlah Tanggungan</label>
     <input id="jumlah_tanggungan" type="number" min="0" name="jumlah_tanggungan"
            value="{{ old('jumlah_tanggungan', $warga->jumlah_tanggungan ?? '') }}"
            class="focus-ring mt-1.5 w-full rounded-2xl border border-[#cde0d6] px-4 py-2.5 text-sm text-[#12352e]">
    </div>

    <div>
     <label for="desil" class="block text-sm font-semibold text-[#12352e]">Desil</label>
     <input id="desil" type="text" name="desil" maxlength="30"
            value="{{ old('desil', $warga->desil ?? '') }}"
            class="focus-ring mt-1.5 w-full rounded-2xl border border-[#cde0d6] px-4 py-2.5 text-sm text-[#12352e]">
    </div>

    <div>
     <label for="kondisi_ekonomi" class="block text-sm font-semibold text-[#12352e]">Kondisi Ekonomi</label>
     <input id="kondisi_ekonomi" type="text" name="kondisi_ekonomi" maxlength="50"
            value="{{ old('kondisi_ekonomi', $warga->kondisi_ekonomi ?? '') }}"
            class="focus-ring mt-1.5 w-full rounded-2xl border border-[#cde0d6] px-4 py-2.5 text-sm text-[#12352e]">
    </div>

    <div>
     <label for="kondisi_rumah" class="block text-sm font-semibold text-[#12352e]">Kondisi Rumah</label>
     <input id="kondisi_rumah" type="text" name="kondisi_rumah" maxlength="50"
            value="{{ old('kondisi_rumah', $warga->kondisi_rumah ?? '') }}"
            class="focus-ring mt-1.5 w-full rounded-2xl border border-[#cde0d6] px-4 py-2.5 text-sm text-[#12352e]">
    </div>
   </div>
  </div>

  <div class="flex justify-end pt-2">
   <button type="submit" class="focus-ring rounded-2xl bg-[#12352e] px-6 py-2.5 text-sm font-bold text-white hover:bg-[#1a4b41]">
    Simpan Data Warga
   </button>
  </div>
 </form>
</div>
@endsection