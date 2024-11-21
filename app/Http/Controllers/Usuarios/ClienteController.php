<?php

namespace App\Http\Controllers\Usuarios;

use App\Http\Controllers\Controller;
use App\Models\Antecedentes;
use App\Models\Comprobante;
use App\Models\Usuario;
use App\Models\Pago;
use App\UseCase\Usuarios\AdminUsuario;
//use Illuminate\Container\Attributes\Log;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Log;

class ClienteController extends Controller
{

    public function clienteget()
    {
        $ID = session('ID');
        if ($ID) {
            Log::info('Acceso a la vista del cliente',['ID'=>$ID]);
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
        $ci = $datos['ID'];
        $peticion = $datos['Peticion'];

        $adminusuario = new AdminUsuario();
        $id = $adminusuario->GetIdByCI($ci);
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
        Log::info('Mostrando los pagos del cliente');
        if ($pagos->isNotEmpty()) {
            echo json_encode($pagos);
        }
    }


    public function mostrardatos($id)
    {
        $adminusuario = new AdminUsuario();
        $bd = $adminusuario->GetUserByCI($id);
        $nombre = $bd->Nombre;
        $telefono = $bd->Telefono;
        $correo = $bd->Correo;
        $fecha = $bd->Fecha_nacimiento;
        $sexo = $bd->Sexo;
        $ID = $id;
        $info = '';
        Log::info('Mostrando los datos del cliente');
        return view('perfilcliente', compact('ID', 'nombre', 'telefono', 'correo', 'sexo', 'fecha', 'info'));
    }

    public function clienteantecedente($id)
    {
        $antecedente = Antecedentes::where('ClienteID', $id)->get();
        Log::info('Mostrando los antecedentes del cliente');
        if ($antecedente->isNotEmpty()) {
            echo json_encode($antecedente);
        }else{
            echo json_encode(['ID'=> $id]);
        }
    }

    public function clientecomprobante($id)
    {
        $comprobante = Comprobante::where('ClienteID', $id)->get();
        Log::info('Mostrando los comprobantes del cliente');
        if ($comprobante->isNotEmpty()) {
            echo json_encode($comprobante);
        }
        /* else{
            echo json_encode(['ID'=>$id]);
        } */

    }

}
