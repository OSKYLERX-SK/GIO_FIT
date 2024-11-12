<?php

namespace App\Http\Controllers\Administracion;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Log;


class AdminController extends Controller
{
    public function adminget($ID=null)
    {
        if (!$ID){
            Log::info('Acceso del administrador',['ID'=>$ID]);
            $ID = session('ID');
        }
        if ($ID) {
            return $this->mostrardatos($ID);
        }
        $ID = '';
        $nombre = '';
        $telefono = '';
        $correo = '';
        $fecha = '';
        $sexo = '';
        $info = '';
        return view('perfiladmin', compact('ID', 'nombre', 'telefono', 'correo', 'sexo', 'fecha', 'info'));
    }

    public function mostrardatos($ID)
    {
        $bd = Usuario::find($ID);
        $nombre = $bd->Nombre;
        $telefono = $bd->Telefono;
        $correo = $bd->Correo;
        $fecha = $bd->Fecha_nacimiento;
        $sexo = $bd->Sexo;
        $ID = $ID;
        $info = '';
        Log::info('Mostrando datos del administrador');
        return view('perfiladmin', compact('ID', 'nombre', 'telefono', 'correo', 'sexo', 'fecha', 'info'));
    }

    public function adminpost(Request $request)
    {
        $datos = $request->all();
        $peticion = $datos['Peticion'];
        $ID = $datos['ID'];
        switch ($peticion){
            case 'Usuario':
                return redirect('/perfiladmin/usuario')->with('ID',$ID);
                break;
            case 'Perfil':
                return redirect('/perfiladmin/perfil')->with('ID',$ID);
                break;
            case 'Promociones':
                return redirect('/perfiladmin/promociones')->with('ID',$ID);
                break;
            case 'Suscripcion':
                return redirect('/perfiladmin/suscripciones')->with('ID',$ID);
                break;
            case 'Pago':
                return redirect('/perfiladmin/pago')->with('ID',$ID);
                break;
        }
        return $this->adminget($ID);
    }

}
