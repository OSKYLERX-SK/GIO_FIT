<?php 

namespace App\UseCase\Administracion;

use App\Models\Comprobante;
use Psy\CodeCleaner\FunctionReturnInWriteContextPass;

class AdminComprobante{

    function __construct(){
    }

    public function CrearComprobante($monto,$fecha_ini,$fecha_fin, $susid, $pagoid, $clienteid, $promoid){
        $comp = new Comprobante([
            'Monto' => $monto,
            'Fecha_ini_mem' => $fecha_ini,
            'Fecha_fin_mem' => $fecha_fin,
            'SuscripcionID' => $susid,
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
        $comp->Fecha_ini_mem = $fecha_ini;
        $comp->Fecha_fin_mem = $fecha_fin;
        $comp->SuscripcionID = $memid;
        $comp->PagoID = $pagoid;
        $comp->ClienteID = $clienteid;
        $comp->PromocionesID = $promoid;

        $comp->save();
    }

    public function GetAllObj(){
        $comp =  Comprobante::where('ID', '>',0)->get();
        return $comp;
    }

    public function GetObjByID($id){
        $comp = Comprobante::where('ID', $id)->first();
        return $comp;
    }

}