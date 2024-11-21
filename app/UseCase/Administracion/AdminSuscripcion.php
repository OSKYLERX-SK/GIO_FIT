<?php 
namespace App\UseCase\Administracion;

use App\Models\Promociones;
use App\Models\Suscripcion;

class AdminSuscripcion{
    
    function __construct(){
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

    public function getObjByID($id){
        $sus = Suscripcion::where('ID', $id)->first();
        return $sus;
    }

    public function GetAllObj(){
        $sus = Suscripcion::where('ID','>',0)->get();
        return $sus;
    }
}