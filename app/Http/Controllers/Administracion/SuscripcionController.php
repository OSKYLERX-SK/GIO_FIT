<?php

namespace App\Http\Controllers\Administracion;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use Illuminate\Http\Request;

class SuscripcionController extends Controller
{
    public function suscripcionget($ID = null)
    {
        if (!$ID) {
            $ID = session('ID');
        }
        $usuario = Usuario::findOrFail($ID);
        $nombre = $usuario->Nombre;
        $telefono = $usuario->Telefono;
        $correo = $usuario->Correo;
        $sexo = $usuario->Sexo;
        $info = '';
        return view('perfiladminsus', compact('nombre', 'correo', 'sexo', 'telefono', 'ID', 'info'));
    }

    public function suscripcionpost(Request $request)
    {
        $datos = $request->all();
        $peticion = $datos['Peticion'];
        $ID = $datos['$ID'];
        switch ($peticion) {
            case 'Crear':
                $this->crear($request);
                break;
            case 'Editar':
                $this->editar($request);
                break;
            case 'Eliminar':
                $this->eliminar($request);
                break;
        }
        return $this->suscripcionget($ID);
    }

    public function crear(Request $request){
        $dato = $request->all();
        $ID = $dato['ID'];
    }

    public function editar(Request $request){
        $dato = $request->all();
        $ID = $dato['ID'];
    }

    public function eliminar(Request $request){
        $dato = $request->all();
        $ID = $dato['ID'];
    }
}
