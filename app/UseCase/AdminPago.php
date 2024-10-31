<?php


namespace App\UseCase;
use App\Models\Pago;

class AdminPago{
    
    function __construct(){
        echo "Instancia AdminPago creada";
    }

    public function CrearPago($metodopago, $fecha, $monto, $clienteid, $adminid, $promoid, $suscripid){
        $pago = new Pago([
            'Metodo_de_pago' => $metodopago,
            'Fecha' => $fecha,
            'Monto_total' => $monto,
            'ClienteID' => $clienteid,
            'AdministradorID' => $adminid,
            'PromocionesID' => $promoid,
            'SuscripcionID' => $suscripid,
        ]);
        $pago->save();
    }

    public function EliminarPago($id){
        $pago = Pago::findOrFail($id);
        $pago->delete();
    }

    public function ActualizarPago($id, $metodopago, $fecha, $monto, $clienteid, $adminid, $promoid, $suscripid){
        $pago = Pago::findOrFail($id);
        $pago->Metodo_de_pago = $metodopago;
        $pago->Fecha = $fecha;
        $pago->Monto_total = $monto;
        $pago->ClienteID = $clienteid;
        $pago->AdministradorID = $adminid;
        $pago->PromocionesID = $promoid;
        $pago->SuscripcionID = $suscripid;
        $pago->save();
    }

}
