<?php

namespace App\Http\Controllers\Usuarios;

use App\Http\Controllers\Controller;
use App\Models\Antecedentes;
use App\Models\Comprobante;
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
            case 'A':
                $this->clienteantecedente($id);
                break;
            case 'C':
                $this->clientecomprobante($id);
                break;
        }
    }

    public function clientepago($id)
    {
        $pagos = Pago::where('ClienteID', $id)->get();
        if ($pagos->isNotEmpty()) {
            echo json_encode($pagos);
        }else{
            echo json_encode(['ID'=> $id]);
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

    public function clienteantecedente($id)
    {
        $antecedente = Antecedentes::where('ClienteID', $id)->get();
        if ($antecedente->isNotEmpty()) {
            echo json_encode($antecedente);
        }else{
            echo json_encode(['ID'=> $id]);
        }
    }

    public function clientecomprobante($id)
    {
        $comprobante = Comprobante::where('ClienteID', $id)->get();
        if ($comprobante->isNotEmpty()) {
            echo json_encode($comprobante);
        }else{
            echo json_encode(['ID'=>$id]);
        }

    }

}
