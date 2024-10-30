<?php


namespace App\UseCase;
use App\Models\Pago;

class AdminPago{
    
    function __construct(){
        echo "Instancia AdminPago creada";
    }

    public function CrearPago($metodopago, $fecha, $monto, $clienteid, $adminid){
        $pago = new Pago([
            'Metodo_de_pago' => $metodopago,
            'Fecha' => $fecha,
            'Monto_total' => $monto,
            'ClienteID' => $clienteid,
            'AdministradorID' => $adminid,
        ]);
        $pago->save();
    }

    public function EliminarPago($id){
        $pago = Pago::find($id);
        $pago->delete();
    }

    public function ActualizarPago($id, $metodopago, $fecha, $monto, $clienteid, $adminid){
        $pago = Pago::find($id);
        $pago->Metodo_de_pago = $metodopago;
        $pago->Fecha = $fecha;
        $pago->Monto_total = $monto;
        $pago->ClienteID = $clienteid;
        $pago->AdministradorID = $adminid;
        $pago->save();
    }

}
