<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comprobante extends Model
{
    use HasFactory;

    protected $table = 'COMPROBANTE';
    public $timestamps = false;

    protected $fillable = [
        'Monto',
        'Fecha_ini_mem',
        'Fecha_fin_mem',
        'SuscripcionID',
        'PagoID',
        'PromocionesID',
        'ClienteID',
    ];

}
