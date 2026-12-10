<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RiwayatBantuan;

class RiwayatController extends Controller
{
    public function index()
    {
        $riwayats = RiwayatBantuan::orderByDesc('id')->paginate(10);
        return view('operator.riwayat_bantuan.riwayat', compact('riwayats'));
    }
}
