<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Muzakki;

class MuzakkiController extends Controller
{
    public function index()
    {
        $muzakkis = Muzakki::paginate(10);
        return view('operator.muzakki.index', compact('muzakkis'));
    }

    public function create()
    {
        return view('operator.muzakki.create');
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'nama' => 'required|string|max:100',
        'jabatan' => 'nullable|string|max:100',
        'no_hp' => 'nullable|string|max:20',
        'status' => 'nullable|string|max:30',
    ]);

    Muzakki::create($validated);

    return redirect()
        ->route('operator.muzakki.index')
        ->with('success', 'Data muzakki berhasil ditambahkan.');
}

    public function show(Muzakki $muzakki)
    {
        return view('operator.muzakki.show', compact('muzakki'));
    }

    public function edit(Muzakki $muzakki)
    {
        return view('operator.muzakki.edit', compact('muzakki'));
    }

    public function update(Request $request, Muzakki $muzakki)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'jabatan' => 'nullable|string|max:100',
            'no_hp' => 'nullable|string|max:20',
            'status' => 'nullable|string|max:30',
        ]);

        $muzakki->update($validated);

        return redirect()
            ->route('operator.muzakki.index')
            ->with('success', 'Data muzakki berhasil diperbarui.');
    }

    public function destroy(Muzakki $muzakki)
    {
        $muzakki->delete();

        return redirect()->route('operator.muzakki.index')
                         ->with('success', 'Muzakki deleted successfully.');
    }
}
