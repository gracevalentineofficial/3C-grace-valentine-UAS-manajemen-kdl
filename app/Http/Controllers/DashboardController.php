<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $data = array(
            'title'         => 'Beranda',
            'menuBeranda'   => 'active',
            'jumlahBelumDiisi' => Laporan::where('status', 'belum')->count(),
            'jumlahSudahDiisi' => Laporan::where('status', 'sudah')->count(),
            'laporanBelum'     => Laporan::where('status', 'belum')->get(),
        );
        return view('dashboard',  $data);
    }
}
