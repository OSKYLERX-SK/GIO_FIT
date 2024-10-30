<?php
namespace App\UseCase;

use App\Models\Antecedentes;

class AdminAntecedentes{
    function __construct(){
        echo "Instancia AdminAntecedentes creada \n";
    }

    public function CrearAntecedente($fecha, $historial, $observaciones, $recomendaciones, $clienteid, $nutricionistaid){
        $ante = new Antecedentes([
        'Fecha' => $fecha,
        'Historial_medico' => $historial,
        'Observaciones' => $observaciones,
        'Recomendaciones' => $recomendaciones,
        'ClienteID' => $clienteid,
        'NutricionistaID' => $nutricionistaid,]);
        $ante->save();
    }

    public function EliminarAntecedente($id){
        $ante = Antecedentes::find($id);
        $ante->delete();
    }

    public function ActualizarAntecedente($id, $fecha, $historial, $observaciones, $recomendaciones, $clienteid, $nutricionistaid){
        $ante = Antecedentes::find($id);
        $ante->Fecha = $fecha;
        $ante->Historial = $historial;
        $ante->Observaciones = $observaciones;
        $ante->Recomendaciones = $recomendaciones;
        $ante->ClienteID = $clienteid;
        $ante->NutricionistaID = $nutricionistaid;
        $ante->save();
    }
}