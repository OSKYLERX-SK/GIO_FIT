<?php
namespace App\UseCase\Disciplinas;

use App\Models\Disciplina;

class AdminDisciplina{
    function __construct(){

    }

    public function CrearDisciplina($nombre, $grupo, $cupo,$horaini, $horafin, $salaid){
        $disci = new Disciplina([
        'Nombre' => $nombre,
        'Grupo' => $grupo,
        'Cupo' => $cupo,
        'Hora_Inicial' => $horaini,
        'Hora_Final' => $horafin,
        'SalaID' => $salaid,
        ]);
        $disci->save();
    }

    public function EliminarDisciplina($id){
        $disci = Disciplina::findOrFail($id);
        $disci->delete();
    }

    public function ActualizarDisciplina($id, $nombre, $grupo, $cupo, $horaini, $horafin, $salaid){
        $disci = Disciplina::findOrFail($id);
        $disci->Nombre = $nombre;
        $disci->Grupo = $grupo;
        $disci->Cupo = $cupo;
        $disci->Hora_Inicial = $horaini;
        $disci->Hora_Final = $horafin;
        $disci->SalaID = $salaid;
        $disci->save();
    }

    public function GetDisciplinaByID($id){
        $disci = Disciplina::where('ID', $id)->first();
        return $disci;
    }

}