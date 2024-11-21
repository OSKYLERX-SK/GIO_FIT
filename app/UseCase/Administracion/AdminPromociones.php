<?php

namespace App\UseCase\Administracion;

use App\Models\Promociones;

class AdminPromociones
{

    function __construct(){
    }

    public function CrearPromocion($nombre, $tipo, $valor, $estado, $fechaini, $fechafin, $descrip)
    {
        $promo = new Promociones([
            'Nombre' => $nombre,
            'Tipo' => $tipo,
            'Valor' => $valor,
            'Estado' => $estado,
            'Fecha_ini' => $fechaini,
            'Fecha_fin' => $fechafin,
            'Descripcion' => $descrip,
        ]);
        $promo->save();
    }

    public function EliminarPromocion($id)
    {
        $promo = Promociones::findOrFail($id);
        $promo->delete();
    }

    public function ActualizarPromocion($id, $nombre, $tipo, $valor, $estado, $fechaini, $fechafin, $descrip)
    {
        $promo = Promociones::findOrFail($id);
        $promo->Nombre = $nombre;
        $promo->Tipo = $tipo;
        $promo->Valor = $valor;
        $promo->Estado = $estado;
        $promo->Fecha_ini = $fechaini;
        $promo->Fecha_fin = $fechafin;
        $promo->Descripcion = $descrip;
        $promo->save();
    }

    public function GetObjByID($id){
        $promo = Promociones::where('ID', $id)->first();
        return $promo;
    }

    public function GetAllObj(){
        return Promociones::where('ID','>',0)->get();
    }
}
