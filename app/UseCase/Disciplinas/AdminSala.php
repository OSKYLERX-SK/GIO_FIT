<?php
namespace App\UseCase\Disciplinas;

use App\Models\Sala;

class AdminSala{

    function __construct(){
    }

    public function CrearSala($descrip, $capacidad){
        $sala = new Sala([
        'Descripcion' => $descrip,
        'Capacidad' => $capacidad,
        ]);
        $sala->save();
    }

    public function EliminarSala($id){
        $sala = Sala::findOrfail($id);
        $sala->delete();
    }

    public function ActualizarSala($id, $descrip, $capacidad){
        $sala = Sala::findOrfail($id);
        $sala->Descripcion = $descrip;
        $sala->Capacidad = $capacidad;
        $sala->save();
    }

    public function GetSalaByID($id){
        $sala = Sala::find($id);
        return $sala;
    }
}