<?php 

namespace App\UseCase;

use App\Models\Comprobante;

use function Illuminate\Log\log;

class AdminComprobante{

    function __construct(){
        echo "Instancia AdminComprobante creada \n";
    }

    public function CrearComprobante($monto,$fecha_ini,$fecha_fin, $memid, $pagoid, $clienteid, $promoid){
        $comp = new Comprobante([
            'Monto' => $monto,
            'Fecha_ini' => $fecha_ini,
            'Fecha_fin' => $fecha_fin,
            'SuscripcionID' => $memid,
            'PagoID' => $pagoid,
            'ClienteID' => $clienteid,
            'PromocionesID' => $promoid,
        ]);
        $comp->save();
    }

    public function EliminarComprobante($id){
        $comp = Comprobante::findOrFail($id);
        $comp->delete();
    }

    public function ActualizarComprobante($id,$monto,$fecha_ini,$fecha_fin, $memid, $pagoid, $clienteid, $promoid){
        $comp = Comprobante::findOrFail($id);
        $comp->Monto = $monto;
        $comp->Fecha_ini = $fecha_ini;
        $comp->Fecha_fin = $fecha_fin;
        $comp->SuscripcionID = $memid;
        $comp->PagoID = $pagoid;
        $comp->ClienteID = $clienteid;
        $comp->PromocionesID = $promoid;

        $comp->save();
    }
}