<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Detalle_Rutina extends Model
{
    use HasFactory;

    protected $table = 'DETALLE_RUTINA';
    public $timestamps = false;

    protected $fillable = [
        'ID', true,
        'Dia',
        'Repeticiones',
        'Serie',
        'Peso',
        'RutinaID',
        'EjerciciosID',
    ];
}
