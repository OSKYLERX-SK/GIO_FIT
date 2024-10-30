<?php
namespace App\Http\Controllers;

use App\Models\Suscripcion;
use App\UseCase\AdminSuscripcion;
use Illuminate\Http\Request;

class SubsController extends Controller{
    public function subsget($info=null){
        if (!$info){
            $info = '';
        }
        return view('suscripcion', compact($info));
    }

    public function subspost(Request $request){
        $subsdatos = $request->all(); //datos de suscripciones
        $membresia = $subsdatos['Membresia'];
        $plan = $subsdatos['Plan'];
        $descripcion = $subsdatos['Descripcion'];
        $precio = $subsdatos['Precio'];

        $suscripcion = new AdminSuscripcion();
        $suscripcion->CrearSuscripcion($membresia,$plan, $descripcion, $precio);
        $info = "Suscripcion generada con exito";
        return SubsController::subsget($info);
    }

    public function showsubs(){
        $subs = Suscripcion::paginate(10);
        //falta seguir implementando
    }
}
