<?php

namespace App\Http\Controllers;

use App\Models\Bantuan;
use App\Models\PenerimaBantuan;
use App\Models\Penyaluran;
use App\Models\RiwayatBantuan;
use App\Models\Warga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MustahikController extends Controller
{
    public function index()
    {
        $penerima_bantuan = PenerimaBantuan::with(['warga', 'bantuan'])->paginate(10);
        return view('operator.penerima_bantuan.index', compact('penerima_bantuan'));
    }

    public function create()
    {
        $wargas = Warga::orderBy('nama')->get();
        $bantuans = Bantuan::orderBy('nama_bantuan')->get();

        return view('operator.penerima_bantuan.create', compact('wargas', 'bantuans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'warga_id' => 'required|integer|exists:warga,id',
            'bantuan_id' => 'required|integer|exists:bantuan,id',
            'status' => 'nullable|string|max:20',
            'tanggal_ditetapkan' => 'nullable|date',
            'keterangan' => 'nullable|string',
        ]);

        if (empty($validated['status'])) {
            $validated['status'] = 'Ditetapkan';
        }

        if (Auth::check()) {
            $validated['operator_id'] = Auth::id();
        }

        $penerima = PenerimaBantuan::create($validated);
        $this->catatRiwayat($penerima, 'ditetapkan');

        return redirect()
            ->route('operator.penerima_bantuan.index')
            ->with('success', 'Penerima Bantuan berhasil ditambahkan.');
    }

    public function show(PenerimaBantuan $penerima_bantuan)
    {
        $penerima_bantuan->load(['warga', 'bantuan']);
        return view('operator.penerima_bantuan.show', compact('penerima_bantuan'));
    }

    public function edit(PenerimaBantuan $penerima_bantuan)
    {
        $wargas = Warga::orderBy('nama')->get();
        $bantuans = Bantuan::orderBy('nama_bantuan')->get();

        return view('operator.penerima_bantuan.edit', compact('penerima_bantuan', 'wargas', 'bantuans'));
    }

    public function update(Request $request, PenerimaBantuan $penerima_bantuan)
    {
        $validated = $request->validate([
            'warga_id' => 'required|integer|exists:warga,id',
            'bantuan_id' => 'required|integer|exists:bantuan,id',
            'status' => 'nullable|string|max:20',
            'tanggal_ditetapkan' => 'nullable|date',
            'keterangan' => 'nullable|string',
        ]);

        if (empty($validated['status'])) {
            $validated['status'] = $penerima_bantuan->status ?? 'Ditetapkan';
        }

        if (Auth::check()) {
            $validated['operator_id'] = Auth::id();
        }

        $penerima_bantuan->update($validated);
        $this->catatRiwayat($penerima_bantuan->fresh(), 'diperbarui');

        return redirect()
            ->route('operator.penerima_bantuan.index')
            ->with('success', 'Penerima Bantuan berhasil diperbarui.');
    }

    public function destroy(PenerimaBantuan $penerima_bantuan)
    {
        $penerima_bantuan->delete();

        return redirect()
            ->route('operator.penerima_bantuan.index')
            ->with('success', 'Penerima Bantuan berhasil dihapus.');
    }

    private function catatRiwayat(PenerimaBantuan $penerima, string $aksi): void
    {
        $penerima->loadMissing(['warga', 'bantuan']);

        $penyaluran = Penyaluran::where('bantuan_id', $penerima->bantuan_id)
            ->orderByDesc('id')
            ->first() ?? Penyaluran::orderByDesc('id')->first();

        // Kolom penyaluran_id di tabel riwayat_bantuan wajib terisi (NOT NULL)
        if (!$penyaluran) {
            return;
        }

        $namaWarga = $penerima->warga->nama ?? 'Warga';
        $namaBantuan = $penerima->bantuan->nama_bantuan ?? 'Bantuan';
        $status = $penerima->status ?? 'Ditetapkan';

        RiwayatBantuan::create([
            'warga_id'      => $penerima->warga_id,
            'penyaluran_id' => $penyaluran->id,
            'keterangan'    => "Status bantuan {$namaBantuan} untuk {$namaWarga} {$aksi} menjadi: {$status}.",
        ]);
    }
}