<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bantuan;
use App\Models\Penyaluran;
use App\Models\RiwayatBantuan;
use App\Models\Warga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OperatorApiController extends Controller
{
    public function dashboard()
    {
        return response()->json([
            'status' => true,
            'data'   => [
                'total_mustahik'   => DB::table('penerima_bantuan')->count(),
                'total_muzakki'    => DB::table('muzakki')->count(),
                'total_warga'      => Warga::count(),
                'total_zakat'      => (float) Bantuan::sum('jumlah'),
                'total_penyaluran' => (float) Penyaluran::sum('jumlah'),
            ],
        ]);
    }

    public function wargaIndex(Request $request)
    {
        $query = Warga::query();

        if ($request->filled('q')) {
            $search = trim((string) $request->input('q'));
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                    ->orWhere('nik', 'like', '%' . $search . '%');
            });
        }

        return response()->json([
            'status' => true,
            'data'   => $query->orderByDesc('id')->paginate(15),
        ]);
    }

    public function riwayatIndex(Request $request)
    {
        $query = RiwayatBantuan::query();

        if ($request->filled('q')) {
            $search = trim((string) $request->input('q'));
            $query->where('keterangan', 'like', '%' . $search . '%');
        }

        return response()->json([
            'status' => true,
            'data'   => $query->orderByDesc('id')->paginate(15),
        ]);
    }
}