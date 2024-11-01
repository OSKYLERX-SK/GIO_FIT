<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Usuario;
use App\Models\Pago;
use Illuminate\Http\Request;

class ClienteController extends Controller
{


    public function clienteget()
    {
        $ID = session('ID');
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
        return view('perfilcliente', compact('ID', 'nombre', 'telefono', 'correo', 'sexo', 'fecha', 'info'));
    }

    public function clientepost(Request $request)
    {
        $datos = $request->all();
        $id = $datos['ID'];
        $peticion = $datos['Peticion'];
        switch ($peticion) {
            case 'P':
                $this->clientepago($id);
                break;
        }
    }

    public function clientepago($id)
    {
        $pagos = Pago::where('ClienteID', $id)->get();
        if ($pagos->isNotEmpty()) {
            echo $pagos;
        }
    }


    public function mostrardatos($id)
    {
        $bd = Usuario::find($id);
        $nombre = $bd->Nombre;
        $telefono = $bd->Telefono;
        $correo = $bd->Correo;
        $fecha = $bd->Fecha_nacimiento;
        $sexo = $bd->Sexo;
        $ID = $id;
        $info = '';
        return view('perfilcliente', compact('ID', 'nombre', 'telefono', 'correo', 'sexo', 'fecha', 'info'));
    }
}
