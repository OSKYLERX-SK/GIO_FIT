<?php
namespace App\Http\Controllers;

class PagoController extends Controller{
    public function pagoget(){
        return view('pago');
    }

    public function pagopost($metodopago){
        
        return PagoController::pagoget();
    }
}