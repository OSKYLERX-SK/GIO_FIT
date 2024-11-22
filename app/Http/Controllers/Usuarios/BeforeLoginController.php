<?php

namespace App\Http\Controllers\Usuarios;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Log;


class BeforeLoginController extends Controller
{
    
    public function beforeget()
    {   
        $ip = $_SERVER['REMOTE_ADDR'];
        info("Seleccionar rol $ip");
        return view('beforeLogin');
    }


    public function beforepost(Request $request)
    {
        $datos = $request->all();
        $Rol = $datos['Rol'];
        $ip = $_SERVER['REMOTE_ADDR'];
        Log::info("Rol obtenido $ip");
        return redirect('/login')->with('Rol',$Rol);
    }
}
