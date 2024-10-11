<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function adminget($ID=null){
        if ($ID){
            return AdminController::show($ID);
        }
        $ID='';
        $nombre = '';
        $telefono = '';
        $correo = '';
        $fecha = '';
        $sexo = '';
        return view('perfiladmin', compact('ID', 'nombre','telefono', 'correo', 'sexo', 'fecha'));
    }

    public function show($id){
        $bd = Usuario::find($id);
        $nombre = $bd->Nombre;
        $telefono = $bd->Telefono;
        $correo = $bd->Correo;
        $fecha = $bd->Fecha_nacimiento;
        $sexo = $bd->Sexo;
        $ID = $id;
        return view('perfiladmin', compact('ID','nombre', 'telefono', 'correo', 'sexo', 'fecha'));
    }

    public function eliminar($id){
        if ($id){
            $usuario= Usuario::find($id);
            $usuario->delete();
            return view('eliminar');
        }
        return view('eliminar');
    } 

    public function adminpost(Request $request){
        $var = $request->all();
        $deee = $var['direccion'];
        switch ($deee){
            case ('register'):
                return redirect('/register');
                break;
        
            case ('editar'):

                return redirect('/perfiladmin/editar');
                break;
    
            case ('eliminar'):
                return redirect('/perfiladmin/eliminar');
                break;

            default:
                return redirect('/');
        }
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

                case ('Sexo'):
                    $bd->Sexo = $usuario['Sexo'];
                    break;
            }
        }
        $bd->save();
        return view('editar');
    }
}
