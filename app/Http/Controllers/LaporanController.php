<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    public function laporanSaya()
    {
        $data = array(
            'title'           => 'Laporan Saya',
            'menuLaporanSaya' => 'active',
            'laporan'         => Laporan::where('anggota_id', Auth::id())
                ->where('status', 'sudah')
                ->get(),
        );

        return view('user/laporanSaya', $data);
    }

    public function laporanIsi($id)
    {
        $data = array(
            'title'   => 'Isi Laporan',
            'laporan' => Laporan::find($id),
        );

        return view('user/laporanIsi', $data);
    }

    public function kirimLaporan(Request $request, $id)
    {
        $request->validate([
            'isi_laporan' => 'required',
        ]);

        $laporan = Laporan::find($id);
        $laporan->anggota_id = Auth::id();
        $laporan->isi_laporan = $request->isi_laporan;
        $laporan->status = 'sudah';
        $laporan->save();

        return redirect()->route('laporanSaya')->with('success', 'Laporan berhasil dikirim!');
    }


// FITUR UNTUK ADMIN AJAA
    public function laporanCreate()
    {
        $data = [
            'title'         => 'Tambah Laporan',
            'menuDashboard' => 'active',
        ];

        return view('admin/laporan/create', $data);
    }

    public function laporanStore(Request $request)
    {
        $request->validate([
            'judul_laporan' => 'required',
        ], [
            'judul_laporan.required' => 'Judul laporan wajib diisi',
        ]);

        $laporan = new Laporan;
        $laporan->judul_laporan = $request->judul_laporan;
        $laporan->status = 'belum';
        $laporan->save();

        return redirect()->route('dashboard')->with('success', 'Laporan Berhasil Ditambahkan');
    }

    public function laporanEdit($id)
    {
        $data = array(
            'title' => 'Edit Laporan',
            'laporan' => Laporan::find($id),
        );

        return view('admin/laporan/edit', $data);
    }

    public function laporanUpdate(Request $request, $id)
    {
        $request->validate([
            'judul_laporan' => 'required',
        ], [
            'judul_laporan.required' => 'Judul laporan wajib diisi',
        ]);

        $laporan = Laporan::find($id);
        $laporan->judul_laporan = $request->judul_laporan;
        $laporan->save();

        return redirect()->route('dashboard')->with('success', 'Laporan berhasil diperbarui');
    }

    public function laporanDestroy($id)
    {
        $laporan = Laporan::find($id);
        $laporan->delete();

        return redirect()->route('dashboard')->with('success', 'Laporan berhasil dihapus');
    }
}
