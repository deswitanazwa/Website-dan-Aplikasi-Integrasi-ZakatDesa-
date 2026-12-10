<?php

namespace App\Http\Controllers;

use App\Models\Bantuan;
use App\Models\Penyaluran;
use App\Models\RiwayatBantuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMustahik = DB::table('penerima_bantuan')->count();
        $totalMuzakki = DB::table('muzakki')->count();
        $totalZakat = Bantuan::sum('jumlah');
        $totalPenyaluran = Penyaluran::sum('jumlah');

        return view('operator.dashboard', compact(
            'totalMustahik',
            'totalMuzakki',
            'totalZakat',
            'totalPenyaluran'
        ));
    }

    public function userIndex(Request $request)
    {
        $user = $request->user();
        $totalBantuanMasuk = Bantuan::sum('jumlah');
        $totalPenyaluran = Penyaluran::sum('jumlah');
        $riwayatTerbaru = RiwayatBantuan::orderByDesc('id')->limit(5)->get();
        $infoBantuan = Bantuan::orderByDesc('id')->limit(3)->get();

        return view('user.dashboard', compact(
            'user',
            'totalBantuanMasuk',
            'totalPenyaluran',
            'riwayatTerbaru',
            'infoBantuan'
        ));
    }
}