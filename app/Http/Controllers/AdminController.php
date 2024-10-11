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

    public function actualizardatos(Request $request){
        $usuario = $request->except('_token');
        $bd = Usuario::find($usuario['ID']);
        foreach($usuario as $dato){
            switch ($dato){
                case ('Telefono'):
                    $bd->Telefono = $usuario['Telefono'];
                    break;
                
                case ('Nombre'):
                    $bd->Nombre = $usuario['Nombre'];
                    break;
                
                case ('Correo'):
                    $bd->Correo = $usuario['Correo'];
                    break;
                
                case ('Fecha_Nacimiento'):
                    $bd->Fecha_Nacimiento = $usuario['Fecha_Nacimiento'];
                    break;
            }
        }
        $bd->save();
    }
}
