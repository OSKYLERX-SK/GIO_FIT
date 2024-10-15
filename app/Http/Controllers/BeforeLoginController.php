<?php

namespace App\Http\Controllers;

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
        $logincontroller = new LoginController();
        return $logincontroller->loginget($Rol);
    }
}
