<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Bantuan;
use App\Models\Penyaluran;
use App\Models\RiwayatBantuan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $totalBantuanMasuk = Bantuan::sum('jumlah');
        $totalPenyaluran   = Penyaluran::sum('jumlah');
        $riwayatTerbaru    = RiwayatBantuan::orderByDesc('id')->limit(5)->get();

        return view('user.dashboard', compact(
            'user',
            'totalBantuanMasuk',
            'totalPenyaluran',
            'riwayatTerbaru'
        ));
    }
}