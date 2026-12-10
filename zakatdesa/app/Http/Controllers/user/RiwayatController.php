<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\RiwayatBantuan;

class RiwayatController extends Controller
{
    public function index()
    {
        $riwayats = RiwayatBantuan::orderByDesc('id')->paginate(10);

        return view('user.riwayat', compact('riwayats'));
    }
}