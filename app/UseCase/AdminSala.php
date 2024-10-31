<?php
namespace App\UseCase;

use App\Models\Sala;

class AdminSala{

    function __construct()
    {
        echo "Instancia AdminAntecedentes creada \n";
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
}