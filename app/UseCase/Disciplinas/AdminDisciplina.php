<?php
namespace App\UseCase\Disciplinas;

use App\Models\Disciplina;

class AdminDisciplina{
    function __construct(){

    }

    public function CrearDisciplina($nombre, $grupo, $cupo, $salaid){
        $disci = new Disciplina([
        'Nombre' => $nombre,
        'Grupo' => $grupo,
        'Cupo' => $cupo,
        'SalaID' => $salaid,
        ]);
        $disci->save();
    }

    public function EliminarDisciplina($id){
        $disci = Disciplina::findOrFail($id);
        $disci->delete();
    }

    public function ActualizarDisciplina($id, $nombre, $grupo, $cupo, $salaid){
        $disci = Disciplina::findOrFail($id);
        $disci->Nombre = $nombre;
        $disci->Grupo = $grupo;
        $disci->Cupo = $cupo;
        $disci->SalaID = $salaid;
        $disci->save();
    }

    public function GetDisciplinaByID($id){
        $disci = Disciplina::where('ID', $id)->first();
        return $disci;
    }

}