<?php

namespace App\Http\Controllers;

use App\Models\Perfil;
use App\Models\Usuario;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function indexget(){
        return view('login');
    }

    public function indexpost($rol){
        //$datossesion = $request->except('_token');
        //$rol = $datossesion['datos'];

    }

    public function beforeget(){
        return view('beforeLogin');
    }

    /*
    public function beforepost(Request $request){
        $datosrol = $request->all();
        return redirect()->route('/login')->with(["datos" => $datosrol]);
    } */


    public function registerget(){
        return view('register');
    }

    public function registerpost(Request $request){
        $datosusuario = $request->except('_token');
        $roles = $datosusuario['Roles'];

        $usuario = new Usuario([
            'ID' => $datosusuario['ID'],
            'Nombre' => $datosusuario['Nombre'],
            'Telefono' => $datosusuario['Telefono'],
            'Correo' => $datosusuario['Correo'],
            'Fecha_Nacimiento' => $datosusuario['Fecha_Nacimiento'],
            'Sexo' => $datosusuario['Sexo'],
        ]);
        $perfil = new Perfil();
        //Hash::make
        $usuario->save();
        return view('login');
    }

    
}