<?php

namespace App\Http\Controllers\Usuarios;

use App\Http\Controllers\Controller;

use App\Models\{Antecedentes, Comprobante, Pago};
use App\UseCase\Administracion\AdminPago;
use App\UseCase\Administracion\AdminPerfil;
use App\UseCase\Usuarios\AdminUsuario;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Log;
use Stripe\PaymentIntent;
use Stripe\Stripe;

class ClienteController extends Controller
{

    public function clienteget()

    { 
        $ip = $_SERVER['REMOTE_ADDR'];

        $ID = session('ID');
        if ($ID) {
            info("Acceso al perfil del cliente ID:$ID IP:$ip");
            return $this->mostrardatos($ID);
        }
        $ID = '';
        $nombre = '';
        $telefono = '';
        $correo = '';
        $fecha = '';
        $sexo = '';
        $contrasena = '';
        $info = '';
        $perfil = '';
        return view('perfilcliente', compact('ID', 'nombre', 'telefono', 'correo', 'sexo', 'fecha', 'info', 'contrasena', 'perfilid'));
    }

    public function clientepost(Request $request)
    {
        $ip = $_SERVER['REMOTE_ADDR'];
        $datos = $request->all();
        $ci = $datos['ID'];
        $peticion = $datos['Peticion'];
        info("Peticion que realiza el cliente:$peticion ID:$ci IP:$ip");
        switch ($peticion) {
            case 'InfoPost':
                $this->editarinfo($request);
                break;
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
                //$this->clientereserva($request);
                info("Mostrando las opciones sobre reserva CI:$ci IP:$ip");
                return redirect('/perfilcliente/reservas')->with('ID', $ci);
                break;
            case 'Pagar':
                $this->Pagar($request);
                break;
        }
    }

    public function editarinfo(Request $request)
    {
        $datos = $request->all();
        $ci = $datos['ID'];
        $ip = $_SERVER['REMOTE_ADDR'];
        info("Editando la informacion del cliente: $ci IP:$ip");
        $adminusuario = new AdminUsuario();
        $adminperfil = new AdminPerfil();
        $adminusuario->ActualizarUsuario2(
            $datos['ClienteID'],
            $datos['Nombre'],
            $datos['Telefono'],
            $datos['Correo'],
            $datos['Fecha'],
            $datos['Sexo'],
        );

        $adminperfil->ActualizarContrasena($datos['PerfilID'], $datos['Contrasena']);
        $response = [
            'ID' => $datos['ID'],
            'info' => 'Editado exitosamente',
            'Peticion' => $datos['Peticion'],
        ];
        echo json_encode($response);
    }

    public function clientepago(Request $request)
    {
        $datos = $request->all();
        $adminusuario = new AdminUsuario();
        $ci = $datos['ID']; 
        $ip = $_SERVER['REMOTE_ADDR'];
        info("Mostrando los pagos del cliente: $ci IP:$ip");
        $clienteid = $adminusuario->GetIdByCI($datos['ID']);

        $pago = Pago::where('ClienteID', $clienteid)->where('ID', '>', 0)->get();
        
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


    public function mostrardatos($ci)
    {
        $adminusuario = new AdminUsuario();
        $adminperfil = new AdminPerfil();

        $bd = $adminusuario->GetUserByCI($ci);
        $nombre = $bd->Nombre;
        $telefono = $bd->Telefono;
        $correo = $bd->Correo;
        $fecha = $bd->Fecha_Nacimiento;
        $sexo = $bd->Sexo;
        $ID = $ci;
        $info = '';

        $perfil = $adminperfil->GetPerfilByCI($ID);
        $contrasena = $perfil->Contrasena;
        $perfilid = $perfil->ID;
        $ip = $_SERVER['REMOTE_ADDR'];
        info("Mostrando los datos del cliente: $ci IP:$ip");
        return view('perfilcliente', compact('ID', 'nombre', 'telefono', 'correo', 'sexo', 'fecha', 'info', 'contrasena', 'perfilid'));
    }

    public function clienteantecedente(Request $request)
    {
        $datos = $request->all();
        $adminusuario = new AdminUsuario();

        $ip = $_SERVER['REMOTE_ADDR'];
        $id = $adminusuario->GetIdByCI($datos['ID']);

        $ci = $datos['ID'];
        $antecedente = Antecedentes::where('ClienteID', $id)->where('ID','>',0)->get();
        info("Mostrando los antecedentes del cliente: $ci IP:$ip");

        $response = [
            'ID' => $datos['ID'],
            'Peticion' => $datos['Peticion'],
            'info' => '',
            'Antecedentes' => $antecedente,
        ];
        echo json_encode($response);
    }

    public function clientecomprobante(Request $request)
    {
        $datos = $request->all();
        $adminusuario = new AdminUsuario();
        $ci = $datos['ID'];
        $id = $adminusuario->GetIdByCI($datos['ID']);

        $ip = $_SERVER['REMOTE_ADDR'];
        $comprobante = Comprobante::where('ClienteID', $id)->where('ID','>',0)->get();
        info("Mostrando los comprobantes del cliente: $ci IP: $ip");

        $response = [
            'ID' => $datos['ID'],
            'Peticion' => $datos['Peticion'],
            'info' => '',
            'Comprobantes' => $comprobante,
        ];
        echo json_encode($response);
    }

    public function Pagar(Request $request)
    {
        $datos = $request->all();
        $adminpago = new AdminPago();
        $pago = $adminpago->GetObjByID($datos['PagoID']);
        Stripe::setApiKey(env('STRIPE_SECRET_KEY'));

        try {
            $paymentIntent = PaymentIntent::create([
                'amount' => $pago->Monto_total * 100, // Monto en centavos (1000 = 10.00 USD)
                'currency' => 'bob',
                'payment_method' => $datos['token'],
                'confirm' => true,
            ]);
            $response = [
                'ID' => $datos['ID'],
                'Peticion' => $datos['Peticion'],
                'info' => 'Pago exitoso',
                'payment_intent' => $paymentIntent,
            ];
            echo json_encode($response);
        } catch (\Exception $e) {
            $response = [
                'ID' => $datos['ID'],
                'Peticion' => $datos['Peticion'],
                'info' => 'Pago fallido',
            ];
            echo json_encode($response);
        }
    }
}
