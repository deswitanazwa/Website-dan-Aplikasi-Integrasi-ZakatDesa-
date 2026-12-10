<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Laporan::query();

        if ($request->filled('type') && $request->type !== 'Semua') {
            $query->where('jenis_laporan', 'like', '%' . $request->type . '%');
        }

        if ($request->filled('start_date')) {
            $query->whereDate('tanggal_mulai', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('tanggal_selesai', '<=', $request->end_date);
        }

        $totalLaporan = (clone $query)->count();
        $laporans = $query->orderByDesc('id')->paginate(10);

        return view('operator.laporan.reports', compact('laporans', 'totalLaporan'));
    }
}