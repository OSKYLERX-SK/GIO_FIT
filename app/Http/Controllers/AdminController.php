<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function adminget($id=null){
        if ($id){
            return AdminController::show($id);
        }
        $nombre = "";
        return view('perfiladmin', compact('nombre'));
    }

    public function show($id){
        $bd = Usuario::find($id);
        $nombre = $bd->Nombre;
        $telefono = $bd->Telefono;
        $correo = $bd->Correo;
        $fecha = $bd->Fecha_nacimiento;
        return view('perfiladmin', compact('nombre'));
    }

    public function eliminar($id){
        if ($id){
            $usuario= Usuario::find($id);
            $usuario->delete();
            return "eliminado con exito";
        }
        return "No id ingresado";
    } 

    public function editar(Request $request){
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

                case ('Correo'):
                    $bd->Correo = $usuario['Correo'];
                    break;

                case ('Correo'):
                    $bd->Correo = $usuario['Correo'];
                    break;
            }
        }
        $bd->save();
    }
}
