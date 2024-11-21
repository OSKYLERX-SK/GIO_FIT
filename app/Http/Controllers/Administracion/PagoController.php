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

use function Illuminate\Log\log;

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
                break;

        }
    }

    public function editar(Request $request) {
        $datos = $request->all();
        $adminpago = new AdminPago();

        switch ($datos['Peticion']){
            case 'EditarGet': 
                $adminpago->ActualizarPago(
                    $datos['PagoID'],
                    $datos['Metodo_pago'],
                    $datos['Fecha'],
                    $datos['Monto'],
                    $datos['ClienteID'],
                    $datos['AdminID'],
                    $datos['PromoID'],
                    $datos['SusID'],
                    $datos['Estado_pago']
                );
                break;

            case 'EditarPost': 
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
        ];
        echo json_encode($response);
    }
}

/*$adminpago = new AdminPago();
        $admincomprobante = new AdminComprobante();
        $datos = $request->all();
        $susid = $datos['SuscripcionID'];
        $metodopago = $datos['Metodo_de_pago'];
        $clienteid = $datos['ClienteID'];
        $adminid = $datos['ID'];
        $fecha_ini = $datos['Fecha_ini'];
        $suscripcion = Suscripcion::findOrFail($susid);

        //definiendo monto dependiendo si existe promocion o no
        if(!$datos['PromocionesID']){ //promoid existe
            $monto = $suscripcion->Precio;
        }else{
            $promoid = $datos['PromocionesID'];
            $promo = Promociones::findOrFail($promoid);
            switch ($promo->Tipo){
                case 'Porcentual':
                    $monto = $suscripcion->Precio - ($suscripcion->Precio * ($promo->Valor/100));
                
                case 'Decimal':
                    $monto = $suscripcion->Precio - $promo->Valor;
            }
        }
        //creando pago y comprobante
        $adminpago->CrearPago($metodopago, date('Y-m-d'), $monto, 
                              $clienteid, $adminid, $promoid, $susid);
        $pago = Pago::where('Fecha', date('Y-m-d'))->where('ClienteID',$clienteid)->first();
        $pagoid = $pago->ID;
        //verificando cantidad de dias contiene el plan
        switch ($suscripcion->Plan){
            case 'Diario':
                $fecha_fin = new DateTime($fecha_ini);
                $fecha_fin->modify('+1 days');
                break;

            case 'Semanal':
                $fecha_fin = new DateTime($fecha_ini);
                $fecha_fin->modify('+7 days');
                break;

            case 'Mensual':
                $fecha_fin = new DateTime($fecha_ini);
                $fecha_fin->modify('+31 days');
                break;

            case 'Semestral':
                $fecha_fin = new DateTime($fecha_ini);
                $fecha_fin->modify('+178 days');
                break;

            case 'Anual':
                $fecha_fin = new DateTime($fecha_ini);
                $fecha_fin->modify('+356 days');
                break;
        }
        $admincomprobante->CrearComprobante($monto, $fecha_ini, 
                                            $fecha_fin, $susid, $pagoid, $clienteid, $promoid); */
