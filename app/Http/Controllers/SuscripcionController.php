<?php 

namespace App\Http\Controllers;

use App\Models\Usuario;

class SuscripcionController extends Controller{
    public function suscripcionget($ID=null){
        if (!$ID){
            $ID = session('ID');
        }
        $usuario = Usuario::findOrFail($ID);
        $nombre = $usuario->Nombre;
        $telefono = $usuario->Telefono;
        $correo = $usuario->Correo;
        $sexo = $usuario->Sexo;
        $info='';
        return view('perfiladminsus', compact('nombre','correo','sexo','telefono','ID','info'));
    }

    public function suscripcionpost(){

    }
}