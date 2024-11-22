<?php

namespace App\Http\Controllers\Usuarios;

use App\Http\Controllers\Controller;

use App\Models\{Antecedentes, Comprobante, Pago};
use App\UseCase\Administracion\AdminPerfil;
use App\UseCase\Usuarios\AdminUsuario;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Log;
use Stripe\Stripe;

class ClienteController extends Controller
{

    public function clienteget()
    {
        //Log::info(IP, ID, date('Y-m-d H:i:s'), 'C', 'Ingreso Cliente');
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
        $contrasena = '';
        $info = '';
        $perfil = '';
        return view('perfilcliente', compact('ID', 'nombre', 'telefono', 'correo', 'sexo', 'fecha', 'info','contrasena', 'perfilid'));
    }

    public function clientepost(Request $request)
    {
        $datos = $request->all();
        $ci = $datos['ID'];
        $peticion = $datos['Peticion'];
        switch ($peticion) {
            case 'InfoPost':
                $this->editarinfo($request);
                break;
            case 'ListarPagos':
                $this->clientepago($request);
                break;
            case 'Pagar': 
                $this->checkout($request);
                break;            
            case 'ListarAntecedentes':
                $this->clienteantecedente($request);
                break;
            case 'ListarComprobantes':
                $this->clientecomprobante($request);
                break;
            case 'ClienteReserva':
                //$this->clientereserva($request);
                return redirect('/perfilcliente/reservas')->with('ID', $ci);
                break;
        }
    }

    public function editarinfo(Request $request){
        $datos = $request->all();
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

        $adminperfil->ActualizarContrasena($datos['PerfilID'],$datos['Contrasena']);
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

        $clienteid = $adminusuario->GetIdByCI($datos['ID']);
        $pago = Pago::where('ClienteID', $clienteid)->where('ID','>',0)->get();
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
        Log::info('Mostrando los datos del cliente');
        return view('perfilcliente', compact('ID', 'nombre', 'telefono', 'correo', 'sexo', 'fecha', 'info', 'contrasena', 'perfilid'));
    }

    public function clienteantecedente(Request $request)
    {
        $datos = $request->all();
        $adminusuario = new AdminUsuario();

        $id = $adminusuario->GetIdByCI($datos['ID']);
        $antecedente = Antecedentes::where('ClienteID', $id)->where('ID','>',0)->get();
        Log::info('Mostrando los antecedentes del cliente');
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
        $id = $adminusuario->GetIdByCI($datos['ID']);
        $comprobante = Comprobante::where('ClienteID', $id)->where('ID','>',0)->get();
        Log::info('Mostrando los comprobantes del cliente');
        $response = [
            'ID' => $datos['ID'],
            'Peticion' => $datos['Peticion'],
            'info' => '',
            'Comprobantes' => $comprobante,
        ];
        echo json_encode($response);
    }

    public function checkout(Request $request)
    {
        $datos = $request->all();
        $adminpago = new AdminPago();
        $pago = $adminpago->GetObjByID($datos['PagoID']);

        if ($pago->Metodo_de_pago == 'T') {
            Stripe::setApiKey(env('STRIPE_SECRET_KEY'));

            try {
                // Crear un cargo
                $paymentIntent = \Stripe\PaymentIntent::create([
                    'amount' => $pago->Monto_total * 100, // Monto en centavos ejm 8000 = 80.00
                    'currency' => 'bob', // Cambiar según la moneda bob usd eur
                    'payment_method_types' => ['card'],
                ]);

                $response = [
                    'ID' => $datos['ID'],
                    'Peticion' => $datos['Peticion'],
                    'info' => 'success',
                    'clientSecret' => $paymentIntent->client_secret,
                    'STRIPE_KEY' => env('STRIPE_KEY'),
                ];

                echo json_encode($response);

                /*return response()->json([
                    'clientSecret' => $paymentIntent->client_secret,
                ]); */
            } catch (\Exception $e) {


                $response = [
                    'ID' => $datos['ID'],
                    'Peticion' => $datos['Peticion'],
                    'info' => 'error',
                ];

                echo json_encode($response);

                /* return response()->json([
                    'error' => $e->getMessage(),
                ], 500); */
            }
        }
    }

}
