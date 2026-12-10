@extends('layouts.app')
@section('page-title', 'Laporan Operasional')

@section('content')
<div class="mb-6">
 <p class="text-xs font-bold uppercase tracking-[.15em] text-[#126b55]">Audit & Rekapitulasi</p>
 <h2 class="display-font mt-2 text-2xl font-bold">Laporan Operasional Zakat & Bantuan</h2>
 <p class="mt-2 max-w-2xl text-sm leading-6 text-[#5e776e]">Filter dan cetak laporan transaksi masuk serta penyaluran secara berkala.</p>
</div>

<article class="rounded-3xl border border-[#d9e6df] bg-white p-5 shadow-sm lg:p-6">
 <form method="GET" action="{{ route('operator.reports.index') }}" class="grid gap-4 md:grid-cols-3">
  <div>
   <label for="type" class="mb-2 block text-sm font-bold text-[#12352e]">Jenis Transaksi</label>
   @php $selectedType = request('type', 'Semua'); @endphp
   <select id="type" name="type" class="w-full rounded-xl border border-[#cbdcd3] bg-white px-3 py-3 text-sm text-[#12352e]">
    <option value="Semua" {{ $selectedType == 'Semua' ? 'selected' : '' }}>Semua Transaksi</option>
    <option value="Penyaluran Bantuan" {{ $selectedType == 'Penyaluran Bantuan' ? 'selected' : '' }}>Penyaluran Bantuan</option>
    <option value="Zakat Mal" {{ $selectedType == 'Zakat Mal' ? 'selected' : '' }}>Zakat Mal</option>
    <option value="Zakat Fitrah" {{ $selectedType == 'Zakat Fitrah' ? 'selected' : '' }}>Zakat Fitrah</option>
    <option value="Donasi" {{ $selectedType == 'Donasi' ? 'selected' : '' }}>Donasi</option>
   </select>
  </div>

  <div>
   <label for="start_date" class="mb-2 block text-sm font-bold text-[#12352e]">Dari Tanggal</label>
   <input id="start_date" name="start_date" value="{{ request('start_date') }}" class="w-full rounded-xl border border-[#cbdcd3] bg-white px-3 py-3 text-sm text-[#12352e]" type="date">
  </div>

  <div>
   <label for="end_date" class="mb-2 block text-sm font-bold text-[#12352e]">Sampai Tanggal</label>
   <input id="end_date" name="end_date" value="{{ request('end_date') }}" class="w-full rounded-xl border border-[#cbdcd3] bg-white px-3 py-3 text-sm text-[#12352e]" type="date">
  </div>

  <div class="mt-2 flex flex-wrap gap-3 md:col-span-3 print:hidden">
   <button type="submit" class="focus-ring inline-flex items-center gap-2 rounded-xl bg-[#126b55] px-4 py-3 text-sm font-bold text-white shadow-sm transition hover:brightness-110">
    <i data-lucide="refresh-cw" width="17" height="17"></i><span>Tampilkan Laporan</span>
   </button>
   <a href="{{ route('operator.reports.index') }}" class="focus-ring inline-flex items-center gap-2 rounded-xl border border-[#d9e6df] bg-white px-4 py-3 text-sm font-bold text-[#12352e] transition hover:bg-[#f4f9f6]">
    <i data-lucide="rotate-ccw" width="17" height="17"></i><span>Reset Filter</span>
   </a>
   <button type="button" onclick="window.print()" class="focus-ring inline-flex items-center gap-2 rounded-xl border border-[#d9e6df] bg-white px-4 py-3 text-sm font-bold text-[#12352e] transition hover:bg-[#f4f9f6]">
    <i data-lucide="printer" width="17" height="17"></i><span>Cetak PDF / Print</span>
   </button>
  </div>
 </form>
</article>

@isset($laporans)
<div class="mt-6 grid gap-4 sm:grid-cols-2">
 <article class="rounded-3xl border border-[#d9e6df] bg-white p-5 shadow-sm">
  <p class="text-xs font-bold uppercase tracking-[.12em] text-[#5e776e]">Total Transaksi Tercatat</p>
  <p class="display-font mt-2 text-2xl font-bold text-[#12352e]">
   {{ method_exists($laporans, 'total') ? $laporans->total() : count($laporans) }} data
  </p>
 </article>

 <article class="rounded-3xl border border-[#d9e6df] bg-white p-5 shadow-sm">
  <p class="text-xs font-bold uppercase tracking-[.12em] text-[#5e776e]">Total Nominal / Jumlah</p>
  <p class="display-font mt-2 text-2xl font-bold text-[#126b55]">
   Rp {{ number_format($totalNominal ?? 0, 0, ',', '.') }}
  </p>
 </article>
</div>

<article class="mt-6 overflow-hidden rounded-3xl border border-[#d9e6df] bg-white shadow-sm">
 <div class="overflow-x-auto">
  <table class="w-full min-w-[820px] text-left text-sm">
   <thead class="bg-[#edf5f0] text-[#46655c]">
    <tr>
     <th class="px-5 py-3 font-bold">ID</th>
     <th class="px-5 py-3 font-bold">Tanggal</th>
     <th class="px-5 py-3 font-bold">Penerima / Keterangan</th>
     <th class="px-5 py-3 font-bold">Program Bantuan</th>
     <th class="px-5 py-3 font-bold">Status</th>
     <th class="px-5 py-3 text-right font-bold">Jumlah (Rp)</th>
    </tr>
   </thead>
   <tbody class="divide-y divide-[#e2ece6]">
    @forelse($laporans as $row)
    <tr class="hover:bg-[#fcfdfb]">
     <td class="px-5 py-4 font-semibold text-[#12352e]">{{ $row->id }}</td>
     <td class="px-5 py-4 text-[#5e776e]">
      {{ !empty($row->tanggal_penyaluran) ? \Carbon\Carbon::parse($row->tanggal_penyaluran)->format('d-m-Y') : '-' }}
     </td>
     <td class="px-5 py-4 text-[#12352e]">
      {{ $row->penerima->warga->nama ?? $row->keterangan ?? '-' }}
     </td>
     <td class="px-5 py-4 text-[#5e776e]">
      {{ $row->bantuan->nama_bantuan ?? '-' }}
     </td>
     <td class="px-5 py-4">
      <span class="rounded-full bg-[#e6eefc] px-2.5 py-1 text-xs font-bold text-[#2855a7]">
       {{ $row->status ?? '-' }}
      </span>
     </td>
     <td class="px-5 py-4 text-right font-semibold text-[#12352e]">
      Rp {{ number_format($row->jumlah ?? 0, 0, ',', '.') }}
     </td>
    </tr>
    @empty
    <tr>
     <td colspan="6" class="px-5 py-12 text-center text-[#5e776e]">Tidak ada data laporan sesuai filter yang dipilih.</td>
    </tr>
    @endforelse
   </tbody>
  </table>
 </div>

 @if(method_exists($laporans, 'links'))
 <div class="border-t border-[#d9e6df] px-5 py-4 print:hidden">
  {{ $laporans->appends(request()->query())->links() }}
 </div>
 @endif
</article>
@endisset
@endsection