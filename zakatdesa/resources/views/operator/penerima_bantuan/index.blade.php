@extends('layouts.app')
@section('page-title', 'Data Mustahik / Penerima Bantuan')

@section('action-area')
<a href="{{ route('operator.penerima_bantuan.create') }}" class="focus-ring inline-flex items-center gap-2 rounded-xl bg-[#126b55] px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:brightness-110">
 <i data-lucide="plus" width="18" height="18"></i><span>Tambah Penerima</span>
</a>
@endsection

@section('content')
<div class="mb-6 flex flex-wrap items-end justify-between gap-4">
 <div>
  <p class="text-xs font-bold uppercase tracking-[.15em] text-[#126b55]">Penerima manfaat</p>
  <h2 class="display-font mt-2 text-3xl font-bold">Penerima Bantuan</h2>
  <p class="mt-2 max-w-2xl text-sm leading-6 text-[#5e776e]">Kelola data penerima bantuan / mustahik yang terdaftar beserta bantuan yang diterima.</p>
 </div>
 <div class="flex flex-wrap items-center gap-3">
  <span class="rounded-full bg-[#def3e9] px-3 py-1.5 text-sm font-bold text-[#126b55]">{{ $penerima_bantuan->total() ?? 0 }} data</span>
  <a href="{{ route('operator.penerima_bantuan.create') }}" class="focus-ring inline-flex items-center gap-2 rounded-xl bg-[#126b55] px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:brightness-110">
   <i data-lucide="plus" width="18" height="18"></i><span>Tambah Penerima</span>
  </a>
 </div>
</div>

@if(session('success'))
<div class="mb-4 rounded-2xl border border-[#bde0ce] bg-[#edf8f2] px-4 py-3 text-sm font-semibold text-[#126b55]">
 {{ session('success') }}
</div>
@endif

<article class="overflow-hidden rounded-3xl border border-[#d9e6df] bg-white shadow-sm">
 <div class="overflow-x-auto">
  <table class="w-full min-w-[1120px] text-left text-sm">
   <thead class="bg-[#edf5f0] text-[#46655c]">
    <tr>
     <th class="px-5 py-3 font-bold">ID</th>
     <th class="px-5 py-3 font-bold">NIK</th>
     <th class="px-5 py-3 font-bold">Nama</th>
     <th class="px-5 py-3 font-bold">Alamat</th>
     <th class="px-5 py-3 font-bold">No. HP</th>
     <th class="px-5 py-3 font-bold">Nama Bantuan</th>
     <th class="px-5 py-3 font-bold">Status</th>
     <th class="px-5 py-3 font-bold">Tanggal Ditetapkan</th>
     <th class="px-5 py-3 font-bold">Keterangan</th>
     <th class="px-5 py-3 text-right font-bold">Aksi</th>
    </tr>
   </thead>
   <tbody class="divide-y divide-[#e2ece6]">
    @forelse($penerima_bantuan as $item)
    <tr class="hover:bg-[#fcfdfb]">
     <td class="px-5 py-4 font-semibold text-[#12352e]">{{ $item->id }}</td>
     <td class="px-5 py-4 text-[#5e776e]">{{ $item->warga->nik ?? '-' }}</td>
     <td class="px-5 py-4 font-semibold text-[#12352e]">{{ $item->warga->nama ?? '-' }}</td>
     <td class="px-5 py-4 text-[#5e776e]">{{ $item->warga->alamat ?? '-' }}</td>
     <td class="px-5 py-4 text-[#5e776e]">{{ $item->warga->no_hp ?? '-' }}</td>
     <td class="px-5 py-4">
      <span class="rounded-full bg-[#def3e9] px-2.5 py-1 text-xs font-bold text-[#126b55]">
       {{ $item->bantuan->nama_bantuan ?? '-' }}
      </span>
     </td>
     <td class="px-5 py-4">
      <span class="rounded-full bg-[#e6eefc] px-2.5 py-1 text-xs font-bold text-[#2855a7]">
       {{ $item->status ?? 'Ditetapkan' }}
      </span>
     </td>
     <td class="px-5 py-4 text-[#5e776e]">
      {{ $item->tanggal_ditetapkan ? \Carbon\Carbon::parse($item->tanggal_ditetapkan)->format('d-m-Y') : '-' }}
     </td>
     <td class="px-5 py-4 text-[#5e776e]">{{ $item->keterangan ?? '-' }}</td>
     <td class="px-5 py-4 text-right">
      <div class="flex justify-end gap-2">
       <a href="{{ route('operator.penerima_bantuan.show', $item->id) }}" class="rounded-lg border border-[#d9e6df] p-2 text-[#126b55]"><i data-lucide="eye" width="16" height="16"></i></a>
       <a href="{{ route('operator.penerima_bantuan.edit', $item->id) }}" class="rounded-lg border border-[#d9e6df] p-2 text-[#2855a7]"><i data-lucide="pencil" width="16" height="16"></i></a>
       <form action="{{ route('operator.penerima_bantuan.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
        @csrf @method('DELETE')
        <button type="submit" class="rounded-lg border border-[#f0cccc] p-2 text-red-600"><i data-lucide="trash-2" width="16" height="16"></i></button>
       </form>
      </div>
     </td>
    </tr>
    @empty
    <tr>
     <td colspan="10" class="px-5 py-12 text-center text-[#5e776e]">Belum ada data penerima bantuan.</td>
    </tr>
    @endforelse
   </tbody>
  </table>
 </div>
 <div class="border-t border-[#d9e6df] px-5 py-4">{{ $penerima_bantuan->links() }}</div>
</article>
@endsection