<?php

namespace App\UseCase;

use App\Models\Reserva;

class AdminReserva{

    function __construct(){
        echo "Instancia AdminReserva creada \n";
    }

    public function CrearReserva($fecha, $estado, $clientid, $disciid, $comproid){
        $reser = new Reserva([
        'Fecha' => $fecha,
        'Estado' => $estado,
        'ClienteID' => $clientid,
        'DisciplinaID' => $disciid,
        'ComprobanteMemID' => $comproid,
        ]);
        $reser->save();
    }

    public function EliminarReserva($id){
        $reser = Reserva::findOrFail($id);
        $reser->delete();
    }

    public function ActualizarReserva($id, $fecha, $estado, $clientid, $disciid, $comproid){
        $reser = Reserva::findOrFail($id);
        $reser->Fecha = $fecha;
        $reser->Estado = $estado;
        $reser->ClienteID = $clientid;
        $reser->DisciplinaID = $disciid;
        $reser->ComprobanteMemID = $comproid;
        $reser->save();
    }
}