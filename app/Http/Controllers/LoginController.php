<?php

namespace App\Http\Controllers;

use App\Models\Perfil;
use App\Models\Usuario;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function index(){
        return view('login');
    }

    public function beforepost(Request $request){
        $datosrol = $request->all();
        return view('login', ["datos" => $datosrol]);
    }


    public function registerget(){
        return view('register');
    }

    public function registerpost(Request $request){
        $datosusuario = $request->except('_token');
        $usuario = new Usuario([
            'ID' => $datosusuario['ID'],
            'Nombre' => $datosusuario['Nombre'],
            'Telefono' => $datosusuario['Telefono'],
            'Correo' => $datosusuario['Correo'],
            'Roles' => $datosusuario['Roles'],
            'Fecha_Nacimiento' => $datosusuario['Fecha_Nacimiento'],
            'Sexo' => $datosusuario['Sexo'],
        ]);
        $perfil = new Perfil();
        $usuario->save();
        return view('login');
    }

    public function beforeget(){
        return view('beforeLogin');
    }
}