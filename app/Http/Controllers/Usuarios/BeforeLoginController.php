<?php

namespace App\Http\Controllers\Usuarios;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BeforeLoginController extends Controller
{
    //
    public function beforeget()
    {
        return view('beforeLogin');
    }


    public function beforepost(Request $request)
    {
        $datos = $request->all();
        $Rol = $datos['Rol'];
        return redirect('/login')->with('Rol',$Rol);
    }
}
