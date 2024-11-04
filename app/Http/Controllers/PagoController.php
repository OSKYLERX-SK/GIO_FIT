<?php
namespace App\Http\Controllers;

use App\Models\Promociones;
use App\Models\Suscripcion;
use App\UseCase\AdminPago;

class PagoController extends Controller{
    
    public function pagoget(){
        return view('perfiladminpago');
    }

    public function pagopost($susid, $clienteid, $adminid, $metodopago, $promoid = null){
        $adminpago = new AdminPago();
        $suscrip = Suscripcion::findOrFail($susid);
        if(!$promoid){
            $monto = $suscrip->Precio;
        }else{
            $promo = Promociones::findOrFail($promoid);
            if($promo->Tipo == 'Porcentual'){
                $monto = $suscrip->Precio - $suscrip->Precio*(intdiv($promo->Valor,100));
            }else{
                $monto = $suscrip->Precio - $promo->Valor;   
            }
        }
        $adminpago->CrearPago($metodopago, getdate(), $monto, $clienteid, $adminid, $promoid, $susid);
        return $this->pagoget();
    }
    
}