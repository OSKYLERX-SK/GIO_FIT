<?php 

namespace App\UseCase;

use App\Models\Horario;

class AdminHorario{
    
    function __construct(){
        echo "Instancia AdminHorario creada \n";
    }

    public function CrearHorario($dia, $horaini, $horafin, $disciid){
        $hora = new Horario([
        'Dia' => $dia,
        'Hora_Inicial' => $horaini,
        'Hora_Final'=> $horafin,
        'DisciplinaID' => $disciid,
        ]);
        $hora->save();
    }

    public function EliminarHorario($id){
        $hora = Horario::findOrFail($id);
        $hora->delete();
    }

    public function ActualizarHorario($id, $dia, $horaini, $horafin, $disciid){
        $hora = Horario::findOrFail($id);
        $hora->Dia = $dia;
        $hora->Hora_Inicial = $horaini;
        $hora->Hora_Final = $horafin;
        $hora->DisciplinID = $disciid;
        $hora->save();
    }

}