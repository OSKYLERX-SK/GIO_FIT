<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function adminget(){
        $nombre = "";
        return view('perfiladmin', compact('nombre'));
    }

    public function adminpost(Request $request){
        $id = $request->except('_token');
        $bd = Usuario::find($id);
        $nombre = $bd->Nombre;
        $telefono = $bd->Telefono;
        $correo = $bd->Correo;
        $fecha = $bd->Fecha_nacimiento;
        return view('perfiladmin', compact('nombre'));
    }
}
