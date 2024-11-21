<?php

namespace App\Http\Controllers\Usuarios;

use App\Http\Controllers\Controller;
use App\Models\Antecedentes;
use App\Models\Comprobante;
use App\Models\Pago;
use App\UseCase\Usuarios\AdminUsuario;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;

class ClienteController extends Controller
{

    public function clienteget()
    {
        $ID = session('ID');
        if ($ID) {
            Log::info('Acceso a la vista del cliente', ['ID' => $ID]);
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
        switch ($peticion) {
            case 'ListarPagos':
                $this->clientepago($request);
                break;
            case 'ListarAntecedentes':
                $this->clienteantecedente($request);
                break;
            case 'ListarComprobantes':
                $this->clientecomprobante($request);
                break;
            case 'ClienteReserva':
                $this->clientereserva($request);
                break;
        }
    }

    public function clientereserva(Request $request){
        $datos = $request->all();
        $ci = $datos['ID'];
        return redirect('/perfilcliente/reservas')->with('ID', $ci);
        $response = [
            'ID' => $datos['ID'],
            'Peticion' => $datos['Peticion'],
        ];
        echo json_encode($response);
        return redirect('/perfilcliente/reservas')->with('ID', $ci);
    }

    public function clientepago(Request $request)
    {
        $datos = $request->all();
        $adminusuario = new AdminUsuario();
        $clienteid = $adminusuario->GetIdByCI($datos['ID']);
        $pago = Pago::where('ClienteID', $clienteid)->get();
        info($pago);
        if (sizeof($pago) == 0) {
            $info = 'Error-no existen pagos';
        } else {
            $info = '';
        }
        $response = [
            'ID' => $datos['ID'],
            'Peticion' => $datos['Peticion'],
            'info' => $info,
            'Pagos' => $pago,
        ];
        echo json_encode($response);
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

    public function clienteantecedente(Request $request)
    {
        $datos = $request->all();
        $adminusuario = new AdminUsuario();
        $clienteid = $adminusuario->GetIdByCI($datos['ID']);
        $antecedente = Antecedentes::where('ClienteID', $clienteid)->get();
        info($antecedente);
        if (sizeof($antecedente) == 0) {
            $info = 'Error-no existen antecedentes';
        } else {
            $info = '';
        }
        $response = [
            'ID' => $datos['ID'],
            'Peticion' => $datos['Peticion'],
            'info' => $info,
            'Antecedentes' => $antecedente,
        ];
        echo json_encode($response);
    }

    public function clientecomprobante(Request $request)
    {
        $datos = $request->all();
        $adminusuario = new AdminUsuario();
        $clienteid = $adminusuario->GetIdByCI($datos['ID']);
        $comprobante = Comprobante::where('ClienteID', $clienteid)->get();
        info($comprobante);
        if (sizeof($comprobante) == 0) {
            $info = 'Error-no existen comprobantes';
        } else {
            $info = '';
        }
        $response = [
            'ID' => $datos['ID'],
            'Peticion' => $datos['Peticion'],
            'info' => $info,
            'Comprobantes' => $comprobante,
        ];
        echo json_encode($response);
    }
}
