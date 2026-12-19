<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login()
    {
        $data = array(
            'title' => 'Login',
        );

        return view('auth/login', $data);
    }

    public function loginProses(Request $request)
    {
        $request->validate([
            'email'     => 'required',
            'password'  => 'required|min:8',
        ], [
            'email.required'    => 'Email wajib diisi',
            'password.required' => 'Password wajib diisi',
            'password.min'      => 'Password minimal 8 karakter',
        ]);

        $data = array(
            'email'     => $request->email,
            'password'  => $request->password,
        );

        if (Auth::attempt($data)) {
            return redirect()->route('dashboard')->with('success', 'Anda Berhasil Login');
        } else {
            return redirect()->back()->with('error', 'Email atau Password Salah');
        }
    }

    public function logout(){
        Auth::logout();

        return redirect()->route('login')->with('success', 'Anda Berhasil Logout!');
    }

    public function register(){
        return view('auth/register');
    }

    public function registerProses(Request $request){
        $request->validate([
            'nama'     => 'required',
            'email'    => 'required|unique:anggota,email',
            'status'   => 'required',
            'password' => 'required|confirmed',
        ]);

        User::create([
            'nama'     => $request->nama,
            'email'    => $request->email,
            'status'   => $request->status,
            'peran'    => 0,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }
}
