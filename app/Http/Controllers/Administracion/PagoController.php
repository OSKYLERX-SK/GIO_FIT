<?php

namespace App\Http\Controllers\Administracion;

use App\Http\Controllers\Controller;
use App\UseCase\Administracion\AdminComprobante;
use App\UseCase\Administracion\AdminPago;
use App\UseCase\Administracion\AdminPromociones;
use App\UseCase\Administracion\AdminSuscripcion;
use App\UseCase\Usuarios\AdminUsuario;
use Illuminate\Http\Request;
use Stripe\Stripe;


//use function PHPUnit\Framework\isNull;

class PagoController extends Controller
{

    public function pagoget()
    {
        $ci = session('ID');
        $adminusuario = new AdminUsuario();
        $usuario = $adminusuario->GetUserByCI($ci);
        $nombre = $usuario->Nombre;
        $telefono = $usuario->Telefono;
        $correo = $usuario->Correo;
        $sexo = $usuario->Sexo;
        $info = '';
        $ID = $ci;
        return view('perfiladminpago', compact('nombre', 'correo', 'sexo', 'telefono', 'ID', 'info'));
    }

    public function pagopost(Request $request)
    {
        //Stripe::setApiKey(config('service.stripe.secret'));
        $datos = $request->all();
        $peticion = $datos['Peticion'];
        switch ($peticion) {
            case 'GenerarGet':
                $this->registrar($request);
                break;

            case 'GenerarPost':
                $this->registrar($request);
                break;

            case 'EditarGet':
                $this->editar($request);
                break;

            case 'EditarPost':
                $this->editar($request);
                break;

            case 'Eliminar':
                $this->eliminar($request);
                break;

            case 'Listar':
                $this->listar($request);
                break;
        }
    }

    public function registrar(Request $request)
    {
        $datos=$request->all();
        $adminsus = new AdminSuscripcion();
        $adminprom = new AdminPromociones();
        $adminpago = new AdminPago();
        $adminusuario = new AdminUsuario();

        switch ($datos['Peticion']){
            case 'GenerarGet': 
                $suscripciones = $adminsus->GetAllObj();
                $promociones = $adminprom->GetAllObj();
                if ($suscripciones && $promociones){
                    $info = '';
                }else{
                    $info = 'Error- Suscripcion/Promocion faltante';
                }
                $response = [
                    'ID' => $datos['ID'],
                    'Peticion' => $datos['Peticion'], 
                    'info' => $info,
                    'Suscripciones' => $suscripciones,
                    'Promociones' => $promociones,
                ];
                echo json_encode($response);
                break; 

            case 'GenerarPost': 
                if ($datos['PromocionID']){
                    $promo = $adminprom->GetObjByID($datos['PromocionID']);
                }else{
                    $promo = null;
                }
                $suscripcion = $adminsus->getObjByID($datos['SuscripcionID']);
                $date = date('Y-m-d');
                if ($promo){
                    switch ($promo->Tipo){
                        case 'Porcentual': 
                            $monto = $suscripcion->Precio - ($suscripcion->Precio*($promo->Valor/100));
                            break;

                        case 'Entero': 
                            $monto = $suscripcion->Precio - $promo->Valor;
                            //evitando numeros negativos en los montos
                            if ($monto<0){
                                //establezo un valor minimo para evitar pagos por cero
                                $monto = 10;
                            }
                            break;
                    }
                }else{
                    $monto = $suscripcion->Precio;
                }
                $clienteid = $adminusuario->GetIdByCI($datos['ClienteID']);
                $adminid = $adminusuario->GetIdByCI($datos['ID']);
                $adminpago->CrearPago(
                    $datos['Metodo_de_pago'],
                    $date,
                    $monto,
                    $clienteid,
                    $adminid,
                    $suscripcion->ID,
                    $datos['Estado'],
                    $promo->ID
                );
                $response = [
                    'ID' => $datos['ID'],
                    'Peticion' => $datos['Peticion'],
                    'info' => 'Generado con exito',
                ];
                echo json_encode($response);
                break;
        }
    }

    public function editar(Request $request) {
        $datos = $request->all();
        $adminpago = new AdminPago();

        switch ($datos['Peticion']){
            case 'EditarGet': 
                $pago = $adminpago->GetObjByID($datos['PagoID']);
                if ($pago){
                    $info = '';
                }else{
                    $info = 'Error-ID invalido';
                }
                $response = [
                    'ID' => $datos['ID'],
                    'Peticion' => $datos['Peticion'],
                    'info' => $info,
                    'Pago' => $pago,
                ];
                echo json_encode($response);
                break;

            case 'EditarPost': 
                $adminpago->ActualizarPago(
                    $datos['PagoID'],
                    $datos['Metodo_de_pago'],
                    $datos['Fecha'],
                    $datos['Monto_total'],
                    $datos['ClienteID'],
                    $datos['AdministradorID'],
                    $datos['SuscripcionID'],
                    $datos['Estado_pago'],
                    $datos['PromocionID']
                );
                $response = [
                    'ID' => $datos['ID'],
                    'Peticion' => $datos['Peticion'],
                    'info' => 'Editado exitosamente',
                ];
                echo json_encode($response);
                break;
        }

    }

    public function eliminar(Request $request) {
        $datos= $request->all();
        $adminpago = new AdminPago();
        $pago = $adminpago->GetObjByID($datos['PagoID']);
        if ($pago){
            $pago->ID = -($pago->ID);
            $pago->save();
            $info ='Eliminado exitosamente';
        }else{
            $info = 'Error-ID invalido';
        }
        $response = [
            'ID' => $datos['ID'],
            'Peticion' => $datos['Peticion'],
            'info' => $info,
        ];
        echo json_encode($response);
    }

    public function listar(Request $request)
    {
        $datos = $request->all();
        $PC = $datos['PagoComp'];
        switch ($PC) {
            case 'Pago':
                $adminpago = new AdminPago();
                $objetos =  $adminpago->GetAllObj();
                if (sizeof($objetos) != 0) {
                    $info = '';
                } else {
                    $info = 'Error-No existen pagos';
                }
                break;

            case 'Comprobante':
                $admincomprobante = new AdminComprobante();
                $objetos = $admincomprobante->GetAllObj();
                if (sizeof($objetos) != 0) {
                    $info = '';
                } else {
                    $info = 'Error-No existen comprobantes';
                }
                break;
        }
        $response = [
            'ID' => $datos['ID'],
            'Peticion' => $datos['Peticion'],
            'info' => $info,
            'Objetos' => $objetos,
            'PagoComp' => $datos['PagoComp'],
        ];
        echo json_encode($response);
    }
}
