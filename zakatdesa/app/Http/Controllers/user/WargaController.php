<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Warga;
use Illuminate\Http\Request;

class WargaController extends Controller
{
    private function findWargaForUser($user): ?Warga
    {
        if (! $user) {
            return null;
        }

        return Warga::where('user_id', $user->id)->first();
    }

    public function edit(Request $request)
    {
        $user = $request->user();
        $warga = $this->findWargaForUser($user);

        return view('user.profil', compact('user', 'warga'));
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $warga = $this->findWargaForUser($user);

        $validated = $request->validate([
            'nik'                => ['required', 'string', 'max:20'],
            'nama'               => ['required', 'string', 'max:100'],
            'jenis_kelamin'      => ['nullable', 'string', 'max:20'],
            'tempat_lahir'       => ['nullable', 'string', 'max:50'],
            'tanggal_lahir'      => ['nullable', 'date'],
            'alamat'             => ['nullable', 'string'],
            'no_hp'              => ['nullable', 'string', 'max:20'],
            'pekerjaan'          => ['nullable', 'string', 'max:100'],
            'penghasilan'        => ['nullable', 'numeric', 'min:0'],
            'jumlah_tanggungan'  => ['nullable', 'integer', 'min:0'],
            'desil'              => ['nullable', 'string', 'max:30'],
            'kondisi_ekonomi'    => ['nullable', 'string', 'max:50'],
            'kondisi_rumah'      => ['nullable', 'string', 'max:50'],
        ]);

        $validated['user_id'] = $user->id;

        if ($warga) {
            $warga->update($validated);
        } else {
            Warga::create($validated);
        }

        return redirect()
            ->route('user.profil.edit')
            ->with('success', 'Data diri warga berhasil disimpan.');
    }
}   