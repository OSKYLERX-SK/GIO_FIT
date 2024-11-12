<?php 

namespace App\Http\Controllers\Administracion;

use App\Http\Controllers\Controller;
use App\Models\Usuario;

class PromocionesController extends Controller{
    public function promocionesget($ID=null){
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

    public function promocionespost(){

    }
}