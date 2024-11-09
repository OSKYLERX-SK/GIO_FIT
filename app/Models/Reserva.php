<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    use HasFactory;

    protected $table = 'RESERVA';
    public $timestamps = false;
    protected $primaryKey = 'ID';

    protected $fillable = [
        'Fecha',
        'Estado',
        'ClienteID',
        'DisciplinaID',
        'ComprobanteMemID',
    ];

}
