<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    use HasFactory;

    protected $table = 'PAGO';
    public $timestamps = false;

    protected $fillable = [
        'ID', 
        'Metodo_de_pago',
        'Nombre',
        'Fecha',
        'Monto_total',
        'ClienteID',
        'AdministradorID',
    ];

}
