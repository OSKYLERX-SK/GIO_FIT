<?php

namespace App\UseCase\Disciplinas;

use App\Models\Reserva;
use App\UseCase\Usuarios\AdminUsuario;

class AdminReserva
{

    function __construct() {}

    public function CrearReserva($fecha, $estado, $clientid, $disciid, $comproid)
    {
        $reser = new Reserva([
            'Fecha' => $fecha,
            'Estado' => $estado,
            'ClienteID' => $clientid,
            'DisciplinaID' => $disciid,
            'ComprobanteID' => $comproid,
        ]);
        $admindisci = new AdminDisciplina();
        $disci = $admindisci->GetDisciplinaByID($disciid);
        if ($disci->Cupo > 0) {
            $disci->Cupo = $disci->Cupo - 1;
            $disci->save();
        }
        $reser->save();
    }

    public function EliminarReserva($id)
    {
        $reser = Reserva::findOrFail($id);
        $reser->delete();
    }

    public function ActualizarReserva($id, $fecha, $estado, $clientid, $disciid, $comproid)
    {
        $reser = Reserva::findOrFail($id);
        $reser->Fecha = $fecha;
        $reser->Estado = $estado;
        $reser->ClienteID = $clientid;
        $reser->DisciplinaID = $disciid;
        $reser->ComprobanteMemID = $comproid;
        $reser->save();
    }

    public function GetReservasByCiCliente($ci)
    {
        $adminusuario = new AdminUsuario();
        $id = $adminusuario->GetIdByCI($ci);
        $reserva = Reserva::where('ClienteID', $id)->where('ID', '>', 0)->get();
        return $reserva;
    }

    public function GetReservaByID($id)
    {
        $reserva = Reserva::where('ID', $id)->where('ID', '>', 0)->first();
        return $reserva;
    }
}
