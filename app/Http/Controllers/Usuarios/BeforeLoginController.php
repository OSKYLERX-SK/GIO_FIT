<?php

namespace App\Http\Controllers\Usuarios;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Log;


class BeforeLoginController extends Controller
{
    //
    public function beforeget()
    {
        Log::info('Acceso al método beforeget en BeforeLoginController');
        return view('beforeLogin');
    }


    public function beforepost(Request $request)
    {
        $datos = $request->all();
        $Rol = $datos['Rol'];

        Log::info('Acceso al método beforepost en BeforeLoginController', ['Rol' => $Rol]);
        return redirect('/login')->with('Rol',$Rol);
    }
}
