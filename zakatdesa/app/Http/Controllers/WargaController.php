<?php

namespace App\Http\Controllers;

use App\Models\Warga;
use Illuminate\Http\Request;

class WargaController extends Controller
{
    public function index()
    {
        $wargas = Warga::paginate(10);
        return view('operator.warga.index', compact('wargas'));
    }

    public function create()
    {
        return view('operator.warga.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nik' => 'required|string|max:20',
            'nama' => 'required|string|max:100',
            'jenis_kelamin' => 'nullable|string|max:20',
            'tempat_lahir' => 'nullable|string|max:50',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string',
            'no_hp' => 'nullable|string|max:20',
            'pekerjaan' => 'nullable|string|max:100',
            'penghasilan' => 'nullable|numeric',
            'jumlah_tanggungan' => 'nullable|integer|min:0',
            'kondisi_ekonomi' => 'nullable|string|max:50',
            'kondisi_rumah' => 'nullable|string|max:50',
            'desil' => 'nullable|string|max:30',
        ]);

        $validated['created_at'] = now();

        Warga::create($validated);

        return redirect()
            ->route('operator.warga.index')
            ->with('success', 'Data warga berhasil ditambahkan.');
    }

    public function show(Warga $warga)
    {
        return view('operator.warga.show', compact('warga'));
    }

    public function edit(Warga $warga)
    {
        return view('operator.warga.edit', compact('warga'));
    }

    public function update(Request $request, Warga $warga)
    {
        $validated = $request->validate([
            'nik' => 'required|string|max:20',
            'nama' => 'required|string|max:100',
            'jenis_kelamin' => 'nullable|string|max:20',
            'tempat_lahir' => 'nullable|string|max:50',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string',
            'no_hp' => 'nullable|string|max:20',
            'pekerjaan' => 'nullable|string|max:100',
            'penghasilan' => 'nullable|numeric',
            'jumlah_tanggungan' => 'nullable|integer|min:0',
            'kondisi_ekonomi' => 'nullable|string|max:50',
            'kondisi_rumah' => 'nullable|string|max:50',
            'desil' => 'nullable|string|max:30',
        ]);

        $warga->update($validated);

        return redirect()
            ->route('operator.warga.index')
            ->with('success', 'Data warga berhasil diperbarui.');
    }

    public function destroy(Warga $warga)
    {
        $warga->delete();

        return redirect()
            ->route('operator.warga.index')
            ->with('success', 'Data warga berhasil dihapus.');
    }
}