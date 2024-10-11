<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;

class RolController extends Controller
{
    //
    public function index($rol, $id){
        switch ($rol) {
            case 'A':
                return $this->administrativo($id);
                break;
            
            case 'C':
                return $this->cliente($id);
                break;

            default:
                return view("index");
        }

    }

    public function administrativo($id){
        return redirect("/perfiladmin")->with(['ID', $id]);
    }

    public function cliente($id){
        return redirect("/perfilcliente")->with('ID', $id);
    }

    public function clienteget($id=null){
        $nombre = " ";
        if ($id){
            $bd = Usuario::find($id);
            $nombre = $bd->Nombre;
        }
        return view('perfilcliente', compact('nombre'));
    }

    public function clientepost(Request $request){
        $id = $request->all();
        $bd = Usuario::find($id);
        $nombre = $bd->Nombre;
        $telefono = $bd->Telefono;
        $correo = $bd->Correo;
        $fecha = $bd->Fecha_nacimiento;
        return view('perfilcliente', compact('nombre'));
    }
}
