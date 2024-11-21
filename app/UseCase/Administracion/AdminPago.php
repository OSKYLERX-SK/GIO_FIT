<?php


namespace App\UseCase\Administracion;
use App\Models\Pago;

class AdminPago{
    
    function __construct(){
    }

    public function CrearPago($metodopago, $fecha, $monto, $clienteid, $adminid, $suscripid, $estado_pago, $promoid=null){
        $pago = new Pago([
            'Metodo_de_pago' => $metodopago,
            'Fecha' => $fecha,
            'Monto_total' => $monto,
            'ClienteID' => $clienteid,
            'AdministradorID' => $adminid,
            'PromocionesID' => $promoid,
            'SuscripcionID' => $suscripid,
            'Estado_pago' => $estado_pago,
        ]);
        $pago->save();
    }

    public function EliminarPago($id){
        $pago = Pago::findOrFail($id);
        $pago->delete();
    }

    public function ActualizarPago($id, $metodopago, $fecha, $monto, $clienteid, $adminid, $suscripid, $estado_pago, $promoid=null){
        $pago = Pago::findOrFail($id);
        $pago->Metodo_de_pago = $metodopago;
        $pago->Fecha = $fecha;
        $pago->Monto_total = $monto;
        $pago->ClienteID = $clienteid;
        $pago->AdministradorID = $adminid;
        $pago->PromocionesID = $promoid;
        $pago->SuscripcionID = $suscripid;
        $pago->Estado_pago = $estado_pago;
        $pago->save();
    }

    public function GetObjByID($id){
        $pago = Pago::where('ID', $id)->first();
        return $pago;
    }

    public function GetAllObj(){
        $pagos = Pago::where('ID','>',0)->get();
        return $pagos;
    }

}
