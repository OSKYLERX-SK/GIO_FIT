<?php

namespace App\Http\Controllers\Disciplinas;

use App\Http\Controllers\Controller;
use App\UseCase\Usuarios\AdminUsuario;

class ReservaController extends Controller{
    
    public function reservasget($ci=null){
        if (!$ci) {
            $ci = session('ID');
        }
        $adminusuario = new AdminUsuario();
        $usuario = $adminusuario->GetUserByCI($ci);
        $nombre = $usuario->Nombre;
        $telefono = $usuario->Telefono;
        $correo = $usuario->Correo;
        $sexo = $usuario->Sexo;
        $info = '';
        $ID = $ci;
        return view('perfilclientereservas', compact('nombre', 'correo', 'sexo', 'telefono', 'ID', 'info'));
    }
}