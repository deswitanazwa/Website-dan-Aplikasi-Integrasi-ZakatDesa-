@extends('layouts.app')
@section('page-title', 'Riwayat Aktivitas')

@section('content')
<div class="mb-6 flex flex-wrap items-end justify-between gap-4">
 <div>
  <p class="text-xs font-bold uppercase tracking-[.15em] text-[#126b55]">Log & catatan</p>
  <h2 class="display-font mt-2 text-3xl font-bold">Riwayat Aktivitas</h2>
  <p class="mt-2 max-w-2xl text-sm leading-6 text-[#5e776e]">Pantau riwayat aktivitas warga dan penyaluran bantuan.</p>
 </div>
 <span class="rounded-full bg-[#def3e9] px-3 py-1.5 text-sm font-bold text-[#126b55]">{{ $riwayats->total() ?? 0 }} data</span>
</div>

@if(session('success'))
<div class="mb-4 rounded-2xl border border-[#bde0ce] bg-[#edf8f2] px-4 py-3 text-sm font-semibold text-[#126b55]">
 {{ session('success') }}
</div>
@endif

<article class="overflow-hidden rounded-3xl border border-[#d9e6df] bg-white shadow-sm">
 <div class="overflow-x-auto">
  <table class="w-full min-w-[680px] text-left text-sm">
   <thead class="bg-[#edf5f0] text-[#46655c]">
    <tr>
     <th class="px-5 py-3 font-bold">ID</th>
     <th class="px-5 py-3 font-bold">ID Warga</th>
     <th class="px-5 py-3 font-bold">ID Penyaluran</th>
     <th class="px-5 py-3 font-bold">Keterangan</th>
    </tr>
   </thead>
   <tbody class="divide-y divide-[#e2ece6]">
    @forelse($riwayats as $item)
    <tr class="hover:bg-[#fcfdfb]">
     <td class="px-5 py-4 font-semibold text-[#12352e]">{{ $item->id }}</td>
     <td class="px-5 py-4 text-[#5e776e]">{{ $item->warga_id ?? '-' }}</td>
     <td class="px-5 py-4 text-[#5e776e]">{{ $item->penyaluran_id ?? '-' }}</td>
     <td class="px-5 py-4 text-[#5e776e]">{{ $item->keterangan ?? '-' }}</td>
    </tr>
    @empty
    <tr>
     <td colspan="4" class="px-5 py-12 text-center text-[#5e776e]">Belum ada riwayat aktivitas.</td>
    </tr>
    @endforelse
   </tbody>
  </table>
 </div>
 <div class="border-t border-[#d9e6df] px-5 py-4">{{ $riwayats->links() }}</div>
</article>
@endsection