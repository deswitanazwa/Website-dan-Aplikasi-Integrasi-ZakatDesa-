<?php

namespace App\Http\Controllers;

use App\Models\Bantuan;
use App\Models\PenerimaBantuan;
use App\Models\Penyaluran;
use App\Models\RiwayatBantuan;
use Illuminate\Http\Request;

class PenyaluranController extends Controller
{
    public function index()
    {
        $penyalurans = Penyaluran::with(['penerima.warga', 'bantuan'])
            ->latest('id')
            ->paginate(10);

        return view('operator.penyaluran.penyaluran', compact('penyalurans'));
    }

    public function create()
    {
        $penerimas = PenerimaBantuan::with('warga')->latest('id')->get();
        $bantuans  = Bantuan::latest('id')->get();

        return view('operator.penyaluran.create', compact('penerimas', 'bantuans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'penerima_id'        => 'required|integer',
            'bantuan_id'         => 'required|integer',
            'jumlah'             => 'required|numeric|min:0',
            'tanggal_penyaluran' => 'required|date',
            'status'             => 'nullable|string|max:20',
            'keterangan'         => 'nullable|string',
        ]);

        // Jika kolom operator_id di tabel penyaluran_bantuan wajib terisi saat login:
        // $validated['operator_id'] = auth()->id();

        $penyaluran = Penyaluran::create($validated);
        $penyaluran->load(['penerima.warga', 'bantuan']);

        $namaWarga   = $penyaluran->penerima->warga->nama ?? ('Penerima #' . $penyaluran->penerima_id);
        $namaBantuan = $penyaluran->bantuan->nama_bantuan ?? ('Bantuan #' . $penyaluran->bantuan_id);
        $jumlahFmt   = number_format($penyaluran->jumlah, 0, ',', '.');
        $status      = $penyaluran->status ?? 'Diproses';

        RiwayatBantuan::create([
            'warga_id'      => $penyaluran->penerima->warga_id ?? null,
            'penyaluran_id' => $penyaluran->id,
            'keterangan'    => "Penyaluran {$namaBantuan} kepada {$namaWarga} sebesar Rp {$jumlahFmt} ({$status}).",
        ]);

        return redirect()
            ->route('operator.penyaluran.index')
            ->with('success', 'Data penyaluran berhasil ditambahkan.');
    }

    public function show(Penyaluran $penyaluran)
    {
        $penyaluran->load(['penerima.warga', 'bantuan']);
        return view('operator.penyaluran.show', compact('penyaluran'));
    }

    public function edit(Penyaluran $penyaluran)
    {
        $penerimas = PenerimaBantuan::with('warga')->latest('id')->get();
        $bantuans  = Bantuan::latest('id')->get();

        return view('operator.penyaluran.edit', compact('penyaluran', 'penerimas', 'bantuans'));
    }

    public function update(Request $request, Penyaluran $penyaluran)
    {
        $validated = $request->validate([
            'penerima_id'        => 'required|integer',
            'bantuan_id'         => 'required|integer',
            'jumlah'             => 'required|numeric|min:0',
            'tanggal_penyaluran' => 'required|date',
            'status'             => 'nullable|string|max:20',
            'keterangan'         => 'nullable|string',
        ]);

        $penyaluran->update($validated);
        $penyaluran->load(['penerima.warga', 'bantuan']);

        $namaWarga   = $penyaluran->penerima->warga->nama ?? ('Penerima #' . $penyaluran->penerima_id);
        $namaBantuan = $penyaluran->bantuan->nama_bantuan ?? ('Bantuan #' . $penyaluran->bantuan_id);
        $jumlahFmt   = number_format($penyaluran->jumlah, 0, ',', '.');
        $status      = $penyaluran->status ?? 'Diproses';

        RiwayatBantuan::create([
            'warga_id'      => $penyaluran->penerima->warga_id ?? null,
            'penyaluran_id' => $penyaluran->id,
            'keterangan'    => "Update penyaluran #{$penyaluran->id} ({$namaBantuan} - {$namaWarga}) menjadi Rp {$jumlahFmt} ({$status}).",
        ]);

        return redirect()
            ->route('operator.penyaluran.index')
            ->with('success', 'Data penyaluran berhasil diperbarui.');
    }

    public function destroy(Penyaluran $penyaluran)
    {
        $penyaluran->delete();

        return redirect()
            ->route('operator.penyaluran.index')
            ->with('success', 'Data penyaluran berhasil dihapus.');
    }
}