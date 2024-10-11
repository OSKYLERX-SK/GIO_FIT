<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comprobante_Mem extends Model
{
    use HasFactory;

    protected $table = 'COMPROBANTE_MEM';
    public $timestamps = false;

    protected $fillable = [
        'ID',
        'Monto',
        'Cantidad',
        'Fecha_ini',
        'Fecha_fin',
        'Mem_planID',
        'PagoID',
        'ClienteID',
    ];

}
