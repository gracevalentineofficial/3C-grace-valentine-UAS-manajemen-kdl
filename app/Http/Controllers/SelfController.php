<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SelfController extends Controller
{
    public function profilSaya()
    {
        $data = array(
            'title'            => 'Profil Saya',
            'menuProfilSaya'   => 'active',
            'profil'           => Auth::user(),
        );

        return view('user/profilSaya', $data);
    }
}
