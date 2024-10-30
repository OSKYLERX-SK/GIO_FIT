<?php 
namespace App\UseCase;

use App\Models\Promociones;
use App\Models\Suscripcion;

class AdminSuscripcion{
    function __construct()
    {
        echo "Instancia AdminSuscripcion creada \n";
    }

    public function CrearSuscripcion($mem, $plan, $descripcion, $precio){
        $sus = new Suscripcion([
            'Membresia' => $mem,
            'Plan' => $plan,
            'Descripcion' => $descripcion,
            'Precio' => $precio,
        ]);
        $sus->save();
    }

    public function EliminarSuscripcion($id){
        $sus = Suscripcion::findOrFail($id);
        $sus->delete();
    }

    public function ActualizarSuscripcion($id, $mem, $plan, $descripcion, $precio){
        $sus = Suscripcion::findOrFail($id);
        $sus->Membresia = $mem;
        $sus->Plan = $plan;
        $sus->Descripcion = $descripcion;
        $sus->Precio = $precio;

        $sus->save();
    }
}

class AdminPromociones{
    function __construct()
    {
        echo "Instancia AdminPromociones creada \n";
    }

    public function CrearPromocion($nombre, $tipo, $valor, $estado, $fecha_ini,
                                   $fecha_fin, $descripcion){
        $prom = new Promociones([
            'Nombre' => $nombre, 
            'Tipo' => $tipo,
            'Valor' => $valor,
            'Estado' => $estado,
            'Fecha_ini' => $fecha_ini,
            'Fecha_fin' => $fecha_fin,
            'Descripcion' => $descripcion,
        ]);
        $prom->save();
    }

    public function EliminarPromocion($id){
        $prom = Promociones::find($id);
        $prom->delete();
    }

    public function ActualizarPromocion($id,$nombre, $tipo, $valor, $estado, $fecha_ini,
                                        $fecha_fin, $descripcion){
        $prom = Promociones::find($id);
        $prom->Nombre = $nombre;
        $prom->Tipo = $tipo;
        $prom->Valor = $valor;
        $prom->Estado = $estado;
        $prom->Fecha_ini = $fecha_ini;
        $prom->Fecha_fin = $fecha_fin;
        $prom->Descripcion = $descripcion;

        $prom->save();
    }

}