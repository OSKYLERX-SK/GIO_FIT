<?php

namespace App\Http\Controllers\Usuarios;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class NutricionistaController extends Controller
{
    public function nutricionistaget($ID=null)
    {
        if (!$ID){
            Log::info('Acceso del nutricionista',['ID'=>$ID]);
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
        return view('perfilnutricionista', compact('ID', 'nombre', 'telefono', 'correo', 'sexo', 'fecha', 'info'));
    }

    public function nutricionistapost(Request $request)
    {
        $datos = $request->all();
        $peticion = $datos['Peticion'];
        switch ($peticion) {
            case 'V':
                $this->verclientes();
                break;
        }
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
        Log::info('Mostrando datos del nutricionista');
        return view('perfilnutricionista', compact('ID', 'nombre', 'telefono', 'correo', 'sexo', 'fecha', 'info'));
    }

    function verclientes(){
        $cliente = Usuario::where('RolC', 1)->get();
        $id = $cliente['ID'];
        if ($cliente->isNotEmpty()) {
            echo json_encode($cliente);
        }else{
            echo json_encode(['ID'=> $id]);
        }
    }
}