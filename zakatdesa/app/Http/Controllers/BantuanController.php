<?php

namespace App\Http\Controllers;

use App\Models\Bantuan;
use App\Models\SumberBantuan;
use Illuminate\Http\Request;

class BantuanController extends Controller
{
    public function index()
    {
        $bantuans = Bantuan::latest('id')->paginate(10);
        return view('operator.bantuan.index', compact('bantuans'));
    }

    public function create()
    {
        $sumberBantuans = SumberBantuan::orderBy('nama_sumber')->get();
        return view('operator.bantuan.create', compact('sumberBantuans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sumber_bantuan_id' => 'required|integer',
            'nama_bantuan'      => 'required|string|max:100',
            'jumlah'            => 'required|numeric|min:0',
            'satuan'            => 'nullable|string|max:30',
            'tanggal_masuk'     => 'nullable|date',
            'keterangan'        => 'nullable|string',
        ]);

        Bantuan::create($validated);

        return redirect()
            ->route('operator.bantuan.index')
            ->with('success', 'Data bantuan berhasil ditambahkan.');
    }

    public function show(Bantuan $bantuan)
    {
        return view('operator.bantuan.show', compact('bantuan'));
    }

    public function edit(Bantuan $bantuan)
    {
        $sumberBantuans = SumberBantuan::orderBy('nama_sumber')->get();
        return view('operator.bantuan.edit', compact('bantuan', 'sumberBantuans'));
    }

    public function update(Request $request, Bantuan $bantuan)
    {
        $validated = $request->validate([
            'sumber_bantuan_id' => 'required|integer',
            'nama_bantuan'      => 'required|string|max:100',
            'jumlah'            => 'required|numeric|min:0',
            'satuan'            => 'nullable|string|max:30',
            'tanggal_masuk'     => 'nullable|date',
            'keterangan'        => 'nullable|string',
        ]);

        $bantuan->update($validated);

        return redirect()
            ->route('operator.bantuan.index')
            ->with('success', 'Data bantuan berhasil diperbarui.');
    }

    public function destroy(Bantuan $bantuan)
    {
        $bantuan->delete();

        return redirect()
            ->route('operator.bantuan.index')
            ->with('success', 'Data bantuan berhasil dihapus.');
    }
}