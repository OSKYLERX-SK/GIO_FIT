<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;

class PerfilController extends Controller
{
    public function perfilget($ID=null)
    {
        if (!$ID){
            $ID = session('ID');
        }
        $usuario = Usuario::findOrFail($ID);
        $nombre = $usuario->Nombre;
        $telefono = $usuario->Telefono;
        $correo = $usuario->Correo;
        $sexo = $usuario->Sexo;
        $info = '';
        return view('perfiladminprom', compact('nombre','correo','sexo','telefono','ID','info'));
    }

    public function perfilpost(Request $request)
    {
        $datos = $request->all();
        $peticion = $datos['Peticion'];
        switch ($peticion) {
            case 'Registrar': //Registrar Perfil
                $this->registrar($request);
                break;

            case 'Actualizar':  //Actualizar Perfil
                $this->actualizar($request);
                break;

            case 'Eliminar':  //Eliminar Perfil
                $this->eliminar($request);
                break;

            case 'Listar':
                $this->listar($request);
                break;
        }
    }

    public function registrar() {

    }

    public function actualizar() {

    }

    public function eliminar() {

    }

    public function listar() {

    }

}
