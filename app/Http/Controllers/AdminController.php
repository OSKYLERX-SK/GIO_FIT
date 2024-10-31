<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function adminget(){
        $ID = session('ID');
        if ($ID){
            $admincontroller = new AdminController();
            return $admincontroller->mostrardatos($ID);
        }
        $ID='';
        $nombre = '';
        $telefono = '';
        $correo = '';
        $fecha = '';
        $sexo = '';
        $info = '';
        return view('perfiladmin', compact('ID', 'nombre','telefono', 'correo', 'sexo', 'fecha','info'));
    }

    public function mostrardatos($id){
        $bd = Usuario::find($id);
        $nombre = $bd->Nombre;
        $telefono = $bd->Telefono;
        $correo = $bd->Correo;
        $fecha = $bd->Fecha_nacimiento;
        $sexo = $bd->Sexo;
        $ID = $id;
        $info = '';
        return view('perfiladmin', compact('ID','nombre', 'telefono', 'correo', 'sexo', 'fecha','info'));
    }

    public function adminpost(Request $request){
        $datos = $request->all();
        $direccion = $datos['direccion'];
        $id = $datos['ID'];

        switch ($direccion){
            case 'register':
                return redirect('/register')->with('ID', $id);
        
            case 'editar':
                return redirect('/perfiladmin/editar');
        
            case 'eliminar':
                return redirect('/perfiladmin/eliminar');
        }
    }

    //-----------------------------------------------------------------

    public function adminusuarioget($id){
        return view('perfiladminusuario', compact($id));
    }

    public
    

}
