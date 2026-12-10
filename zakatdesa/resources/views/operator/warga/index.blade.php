@extends('layouts.app')
@section('page-title', 'Data Warga Desa')

@section('action-area')
<a href="{{ route('operator.warga.create') }}" class="focus-ring inline-flex items-center gap-2 rounded-xl bg-[#126b55] px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:brightness-110">
 <i data-lucide="plus" width="18" height="18"></i><span>Tambah Warga</span>
</a>
@endsection

@section('content')
<div class="mb-6 flex flex-wrap items-end justify-between gap-4">
 <div>
  <p class="text-xs font-bold uppercase tracking-[.15em] text-[#126b55]">Master Data Penduduk</p>
  <h2 class="display-font mt-2 text-3xl font-bold">Data Seluruh Warga Desa</h2>
  <p class="mt-2 max-w-2xl text-sm leading-6 text-[#5e776e]">Kelola data kependudukan warga desa sebagai basis data utama peninjauan bantuan sosial dan zakat.</p>
 </div>
 <span class="rounded-full bg-[#def3e9] px-3 py-1.5 text-sm font-bold text-[#126b55]">{{ $wargas->total() ?? 0 }} data warga</span>
</div>

@if(session('success'))
<div class="mb-4 rounded-2xl border border-[#bde0ce] bg-[#edf8f2] px-4 py-3 text-sm font-semibold text-[#126b55]">
 {{ session('success') }}
</div>
@endif

<article class="overflow-hidden rounded-3xl border border-[#d9e6df] bg-white shadow-sm">
 <div class="overflow-x-auto">
  <table class="w-full min-w-[1480px] text-left text-sm">
   <thead class="bg-[#edf5f0] text-[#46655c]">
    <tr>
     <th class="px-5 py-3 font-bold">ID</th>
     <th class="px-5 py-3 font-bold">NIK</th>
     <th class="px-5 py-3 font-bold">Nama</th>
     <th class="px-5 py-3 font-bold">Jenis Kelamin</th>
     <th class="px-5 py-3 font-bold">TTL</th>
     <th class="px-5 py-3 font-bold">Alamat</th>
     <th class="px-5 py-3 font-bold">No. HP</th>
     <th class="px-5 py-3 font-bold">Pekerjaan</th>
     <th class="px-5 py-3 font-bold">Penghasilan</th>
     <th class="px-5 py-3 font-bold">Jumlah Tanggungan</th>
     <th class="px-5 py-3 font-bold">Desil</th>
     <th class="px-5 py-3 font-bold">Kondisi Ekonomi</th>
     <th class="px-5 py-3 font-bold">Kondisi Rumah</th>
     <th class="px-5 py-3 font-bold">Terdaftar</th>
     <th class="px-5 py-3 text-right font-bold">Aksi</th>
    </tr>
   </thead>
   <tbody class="divide-y divide-[#e2ece6]">
    @forelse($wargas as $item)
    <tr class="hover:bg-[#fcfdfb]">
     <td class="px-5 py-4 font-semibold text-[#12352e]">{{ $item->id }}</td>
     <td class="px-5 py-4 font-semibold text-[#12352e]">{{ $item->nik }}</td>
     <td class="px-5 py-4 font-semibold text-[#12352e]">{{ $item->nama }}</td>
     <td class="px-5 py-4 text-[#5e776e]">{{ $item->jenis_kelamin ?? '—' }}</td>
     <td class="px-5 py-4 text-[#5e776e]">
      {{ $item->tempat_lahir ?? '—' }}{{ $item->tanggal_lahir ? ', ' . \Carbon\Carbon::parse($item->tanggal_lahir)->format('d-m-Y') : '' }}
     </td>
     <td class="px-5 py-4 text-[#5e776e]">{{ $item->alamat ?? '—' }}</td>
     <td class="px-5 py-4 text-[#5e776e]">{{ $item->no_hp ?? '—' }}</td>
     <td class="px-5 py-4 text-[#5e776e]">{{ $item->pekerjaan ?? '—' }}</td>
     <td class="px-5 py-4 text-[#5e776e]">Rp {{ number_format($item->penghasilan ?? 0, 0, ',', '.') }}</td>
     <td class="px-5 py-4 text-[#5e776e]">{{ $item->jumlah_tanggungan ?? 0 }}</td>
     <td class="px-5 py-4">
      <span class="rounded-full bg-[#e6eefc] px-2.5 py-1 text-xs font-bold text-[#2855a7]">
       {{ $item->desil ?? '—' }}
      </span>
     </td>
     <td class="px-5 py-4 text-[#5e776e]">{{ $item->kondisi_ekonomi ?? '—' }}</td>
     <td class="px-5 py-4 text-[#5e776e]">{{ $item->kondisi_rumah ?? '—' }}</td>
     <td class="px-5 py-4 text-[#5e776e]">
      {{ $item->created_at ? \Carbon\Carbon::parse($item->created_at)->format('d-m-Y H:i') : '—' }}
     </td>
     <td class="px-5 py-4 text-right">
      <div class="flex justify-end gap-2">
       <a href="{{ route('operator.warga.show', $item->id) }}" class="rounded-lg border border-[#d9e6df] p-2 text-[#126b55]" title="Lihat Profil"><i data-lucide="eye" width="16" height="16"></i></a>
       <a href="{{ route('operator.warga.edit', $item->id) }}" class="rounded-lg border border-[#d9e6df] p-2 text-[#2855a7]" title="Ubah Data"><i data-lucide="pencil" width="16" height="16"></i></a>
       <form action="{{ route('operator.warga.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data warga ini?')">
        @csrf @method('DELETE')
        <button type="submit" class="rounded-lg border border-[#f0cccc] p-2 text-red-600" title="Hapus"><i data-lucide="trash-2" width="16" height="16"></i></button>
       </form>
      </div>
     </td>
    </tr>
    @empty
    <tr>
     <td colspan="15" class="px-5 py-12 text-center text-[#5e776e]">Belum ada data warga yang tercatat di database.</td>
    </tr>
    @endforelse
   </tbody>
  </table>
 </div>
 <div class="border-t border-[#d9e6df] px-5 py-4">
  {{ $wargas->links() }}
 </div>
</article>
@endsection