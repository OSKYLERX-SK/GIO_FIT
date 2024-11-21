<?php

namespace App\Http\Controllers\Disciplinas;

use App\Http\Controllers\Controller;
use App\UseCase\Usuarios\AdminUsuario;
use Illuminate\Http\Request;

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

    public function reservaspost(Request $request){
        $datos = $request->all();
        $peticion = $datos['Peticion'];
        switch ($peticion) {
            case 'AnadirPost': //Registrar Perfil
                $this->anadir($request);
                break;

            case 'AnadirGet': //Registrar Perfil
                $this->anadir($request);
                break;
        }
    }

    public function anadir(Request $request){
        $datos = $request->all();
        $peticion = $datos['Peticion'];
        $adminusuario = new AdminUsuario();
        $ID = $adminusuario->GetIdByCI($datos['ClienteID']);
        
        switch ($peticion){
            case 'AnadirGet':
                break;
            case 'AnadirPost':
                break;
        }
    }

}