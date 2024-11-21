<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    use HasFactory;

    protected $table = 'PAGO';
    public $timestamps = false;
    protected $primaryKey = 'ID';

    protected $fillable = [
        'Metodo_de_pago',
        'Fecha',
        'Monto_total',
        'ClienteID',
        'AdministradorID',
        'PromocionesID',
        'SuscripcionID',
        'Estado_pago',
    ];
    
}
