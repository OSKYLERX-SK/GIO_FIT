<?php

namespace App\UseCase;

use App\Models\Administrativo;
use App\Models\Cliente;
use App\Models\Instructor;
use App\Models\Nutricionista;

class AdminTipo{

    public function __construct()
    {
        echo "Instancia de AdminTipo creada \n";
    }

    public function CrearCliente($id, $sus, $fecha_ini_mem, $fecha_fin_mem){
        $usuario = new Cliente([
            'ID' => $id,
            'Suscripcion' => $sus,
            'Fecha_ini_mem' => $fecha_ini_mem,
            'Fecha_fin_mem' => $fecha_fin_mem,
            //aun no hay atributos para cliente
        ]);
        $usuario->save();
    }

    public function EliminarCliente($id){
        $usuario= Cliente::findOrFail($id);
        $usuario->delete();
    }

    public function ActualizarCliente($id, $sus, $fecha_ini_mem, $fecha_fin_mem){
        $usuario = Cliente::findOrFail($id);
        $usuario->Suscripcion = $sus;
        $usuario->Fecha_ini_mem = $fecha_ini_mem;
        $usuario->Fecha_fin_mem = $fecha_fin_mem;
        // nada que implementar aun
    }

    public function CrearAdmin($id, $cargo, $turno){
        $usuario = new Administrativo([
            'ID' => $id,
            'Cargo' => $cargo,
            'Turno' => $turno,
        ]);
        $usuario->save();
    }

    public function EliminarAdmin($id){
        $usuario= Administrativo::findOrFail($id);
        $usuario->delete();
    }

    public function ActualizarAdmin($id, $cargo, $turno){
        $usuario = Administrativo::findOrFail($id);
        $usuario->Cargo = $cargo;
        $usuario->Turno = $turno;
        $usuario->save();
    }

    public function CrearInstructor($id, $especialidad){
        $usuario = new Instructor([
            'ID' => $id,
            'Especialidad' => $especialidad,
        ]);
        $usuario->save();
    }

    public function EliminarInstructor($id){
        $usuario= Instructor::findOrFail($id);
        $usuario->delete();
    }

    public function ActualizarInstructor($id, $especialidad){
        $usuario = Instructor::findOrFail($id);
        $usuario->Especialidad = $especialidad;
        $usuario->save();
    }

    public function CrearNutricionista($id, $horario){
        $usuario = new Nutricionista([
            'ID' => $id,
            'Horario_atencion' => $horario,
        ]);
        $usuario->save();
    }

    public function EliminarNutricionista($id){
        $usuario= Nutricionista::findOrFail($id);
        $usuario->delete();
    }

    public function ActualizarNutricionista($id, $horario){
        $usuario = Nutricionista::findOrFail($id);
        $usuario->Horario_atencion = $horario;
        $usuario->save();
    }


}