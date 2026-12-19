<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;

class PelaporanController extends Controller
{
    public function pelaporan(){
        $data= array(
            'title'         =>'Laporan Masuk',
            'menuPelaporan' =>'active',
            'laporanMasuk'  => Laporan::where('status', 'sudah')->get(),
        );
        return view('admin/pelaporan', $data);
    }

    public function pelaporanDetail($id){
        $data= array(
            'title'         =>'Detail Laporan Masuk',
            'menuPelaporanDetail' =>'active',
            'laporanMasuk' => Laporan::find($id),
        );
        return view('admin/laporan/read', $data);
    }

    public function anggotaRead($id)
    {
        $data = [
            'title'       => 'Detail Laporan',
            'menuAnggota' => 'active',
            'laporanMasuk'=> Laporan::find($id),
        ];

        return view('admin/laporan/read', $data);
    }

}
