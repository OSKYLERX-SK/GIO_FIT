<?php

namespace App\Http\Controllers\Administracion;

use App\Http\Controllers\Controller;
use App\Models\Pago;
use App\Models\Promociones;
use App\Models\Suscripcion;
use App\UseCase\Administracion\AdminComprobante;
use App\UseCase\Administracion\AdminPago;
use App\UseCase\Usuarios\AdminUsuario;
use DateTime;
use Illuminate\Http\Request;
use Stripe\Stripe;

//use function PHPUnit\Framework\isNull;

class PagoController extends Controller
{

    public function pagoget(){
        $ci = session('ID');
        $adminusuario = new AdminUsuario();
        $usuario = $adminusuario->GetUserByCI($ci);
        $nombre = $usuario->Nombre;
        $telefono = $usuario->Telefono;
        $correo = $usuario->Correo;
        $sexo = $usuario->Sexo;
        $info = '';
        $ID = $ci;
        return view('perfiladminpago', compact('nombre','correo','sexo','telefono','ID','info'));
    }

    public function pagopost(Request $request){
        Stripe::setApiKey(config('service.stripe.secret'));
        /*
        $datos = $request->all();
        $peticion = $datos['Peticion'];
        $id = $datos['ID'];
        switch($peticion){
            case 'GenerearGet':
                $this->registrar($request);
                break;
            
            case 'GenerarPost':
                $this->editar($request);
                break;

            case 'Eliminar':
                $this->eliminar($request);
                break;
            
            case 'Listar':
                $this->listar($request);
                break;
        }
        */
    }

    public function registrar(Request $request){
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
    }

    public function editar(Request $request){
        
    }

    public function eliminar(Request $request){
        
    }

    public function listar(Request $request){
        
    }
    
}
