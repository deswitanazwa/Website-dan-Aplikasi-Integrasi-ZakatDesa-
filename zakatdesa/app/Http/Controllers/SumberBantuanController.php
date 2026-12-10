<?php

namespace App\Http\Controllers;

use App\Models\SumberBantuan;
use Illuminate\Http\Request;

class SumberBantuanController extends Controller
{
    public function index()
    {
        $sumberBantuans = SumberBantuan::paginate(10);
        return view('operator.sumber_bantuan.index', compact('sumberBantuans'));
    }

    public function create()
    {
        return view('operator.sumber_bantuan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_sumber' => 'required|string|max:100',
            'jenis_sumber' => 'nullable|string|max:50',
            'keterangan' => 'nullable|string',
        ]);

        SumberBantuan::create($validated);

        return redirect()
            ->route('operator.sumber_bantuan.index')
            ->with('success', 'Data sumber bantuan berhasil ditambahkan.');
    }

    public function show(SumberBantuan $sumberBantuan)
    {
        return view('operator.sumber_bantuan.show', compact('sumberBantuan'));
    }

    public function edit(SumberBantuan $sumberBantuan)
    {
        return view('operator.sumber_bantuan.edit', compact('sumberBantuan'));
    }

    public function update(Request $request, SumberBantuan $sumberBantuan)
    {
        $validated = $request->validate([
            'nama_sumber' => 'required|string|max:100',
            'jenis_sumber' => 'nullable|string|max:50',
            'keterangan' => 'nullable|string',
        ]);

        $sumberBantuan->update($validated);

        return redirect()
            ->route('operator.sumber_bantuan.index')
            ->with('success', 'Data sumber bantuan berhasil diperbarui.');
    }

    public function destroy(SumberBantuan $sumberBantuan)
    {
        $sumberBantuan->delete();

        return redirect()
            ->route('operator.sumber_bantuan.index')
            ->with('success', 'Data sumber bantuan berhasil dihapus.');
    }
}