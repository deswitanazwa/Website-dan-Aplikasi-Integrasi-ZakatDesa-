@extends('layouts.app')
@section('page-title', 'Penerimaan Zakat')

@section('action-area')
<a href="{{ route('operator.zakat.create') }}" class="focus-ring inline-flex items-center gap-2 rounded-xl bg-[#126b55] px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:brightness-110">
 <i data-lucide="plus" width="18" height="18"></i><span>Catat Zakat</span>
</a>
@endsection

@section('content')
<div class="mb-6 flex flex-wrap items-end justify-between gap-4">
 <div>
  <p class="text-xs font-bold uppercase tracking-[.15em] text-[#126b55]">Transaksi masuk</p>
  <h2 class="display-font mt-2 text-3xl font-bold">Penerimaan Zakat</h2>
  <p class="mt-2 max-w-2xl text-sm leading-6 text-[#5e776e]">Catat zakat mal dan zakat fitrah yang telah diterima dari muzakki.</p>
 </div>
 <span class="rounded-full bg-[#def3e9] px-3 py-1.5 text-sm font-bold text-[#126b55]">{{ $zakats->total() ?? 0 }} data</span>
</div>

<article class="overflow-hidden rounded-3xl border border-[#d9e6df] bg-white shadow-sm">
 <div class="overflow-x-auto">
  <table class="w-full min-w-[760px] text-left text-sm">
   <thead class="bg-[#edf5f0] text-[#46655c]">
    <tr>
     <th class="px-5 py-3 font-bold">Nomor Transaksi</th>
     <th class="px-5 py-3 font-bold">Muzakki</th>
     <th class="px-5 py-3 font-bold">Jenis Zakat</th>
     <th class="px-5 py-3 font-bold">Tanggal</th>
     <th class="px-5 py-3 font-bold">Nilai Rupiah</th>
     <th class="px-5 py-3 font-bold">Status</th>
     <th class="px-5 py-3 text-right font-bold">Aksi</th>
    </tr>
   </thead>
   <tbody class="divide-y divide-[#e2ece6]">
    @forelse($zakats as $item)
    <tr class="hover:bg-[#fcfdfb]">
     <td class="px-5 py-4 font-semibold text-[#12352e]">{{ $item->id }}</td>
     <td class="px-5 py-4 text-[#5e776e]">{{ $item->donor }}</td>
     <td class="px-5 py-4"><span class="rounded-full bg-[#fff3d8] px-2.5 py-1 text-xs font-bold text-[#a66d13]">{{ $item->jenis }}</span></td>
     <td class="px-5 py-4 text-[#5e776e]">{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</td>
     <td class="px-5 py-4 font-semibold text-[#12352e]">Rp {{ number_format($item->nilai, 0, ',', '.') }}</td>
     <td class="px-5 py-4 text-[#5e776e]">{{ $item->status }}</td>
     <td class="px-5 py-4 text-right">
      <div class="flex justify-end gap-2">
       <a href="{{ route('operator.zakat.show', $item->id) }}" class="rounded-lg border border-[#d9e6df] p-2 text-[#126b55]"><i data-lucide="eye" width="16" height="16"></i></a>
       <a href="{{ route('operator.zakat.edit', $item->id) }}" class="rounded-lg border border-[#d9e6df] p-2 text-[#2855a7]"><i data-lucide="pencil" width="16" height="16"></i></a>
       <form action="{{ route('operator.zakat.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
        @csrf @method('DELETE')
        <button type="submit" class="rounded-lg border border-[#f0cccc] p-2 text-red-600"><i data-lucide="trash-2" width="16" height="16"></i></button>
       </form>
      </div>
     </td>
    </tr>
    @empty
    <tr>
     <td colspan="7" class="px-5 py-12 text-center text-[#5e776e]">Data tidak ditemukan.</td>
    </tr>
    @endforelse
   </tbody>
  </table>
 </div>
 <div class="border-t border-[#d9e6df] px-5 py-4">{{ $zakats->links() }}</div>
</article>
@endsection