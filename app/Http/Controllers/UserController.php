<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function anggota()
    {
        $data = array(
            'title'         => 'Data Anggota',
            'menuAnggota'   => 'active',
            'anggota'          => User::get(),
        );

        return view('admin/dataAnggota/anggota', $data);
    }

    public function anggotaCreate()
    {
        $data = array(
            'title'         => 'Tambah Data Anggota',
            'menuAnggota'   => 'active',
        );

        return view('admin/dataAnggota/create', $data);
    }

    public function anggotaStore(Request $request)
    {
        $request->validate([
            'profil' => 'image|mimes:jpg,jpeg,png|max:2048',
            'nama'     => 'required',
            'email'    => 'required|email|unique:anggota,email',
            'status'   => 'required',
            'peran'    => 'required',
            'password' => 'required|confirmed',
        ], [
            'nama.required'      => 'Nama wajib diisi',
            'email.required'     => 'Email wajib diisi',
            'email.unique'       => 'Email sudah digunakan',
            'password.required'  => 'Password wajib diisi',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        $anggota = new User;
        $anggota->nama     = $request->nama;
        $anggota->email    = $request->email;
        $anggota->status   = $request->status;
        $anggota->peran    = $request->peran;
        $anggota->password = Hash::make($request->password);
        if ($request->hasFile('profil')) {
        $anggota->profil = $request->file('profil')->store('profil','public');
        }
        $anggota->save();

        return redirect()->route('anggota')->with('success', 'Data Anggota Berhasil Ditambahkan');
    }

    public function anggotaEdit($id)
    {
        $data = [
            'title'       => 'Edit Data Anggota',
            'menuAnggota' => 'active',
            'anggota'     => User::find($id),
        ];

        return view('admin/dataAnggota/edit', $data);
    }

    public function anggotaUpdate(Request $request, $id){        
        $request->validate([
            'profil' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nama'     => 'required',
            'email'    => 'required|email|unique:anggota,email,' . $id,
            'status'   => 'required',
            'peran'    => 'required',
            'password' => 'nullable|confirmed',
        ], [
            'nama.required'      => 'Nama wajib diisi',
            'email.required'     => 'Email wajib diisi',
            'email.unique'       => 'Email sudah digunakan anggota lain',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        $anggota = User::find($id);
        $anggota->nama   = $request->nama;
        $anggota->email  = $request->email;
        $anggota->status = $request->status;
        $anggota->peran  = $request->peran;

        if ($request->filled('password')) {
            $anggota->password = Hash::make($request->password);
        }

        if ($request->hasFile('profil')) {
            $anggota->profil = $request->file('profil')->store('profil','public');
        }
        $anggota->save();

        return redirect()->route('anggota')->with('success', 'Data Anggota Berhasil Diperbarui');
    }

    public function anggotaDestroy($id)
    {
        $anggota = User::find($id);
        $anggota->delete();

        return redirect()->route('anggota')->with('success', 'Data Anggota Berhasil Dihapus');
    }
}
