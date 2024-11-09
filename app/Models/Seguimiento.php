<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seguimiento extends Model
{
    use HasFactory;

    protected $table = 'SEGUIMIENTO';
    
    public $timestamps = false;

    protected $primaryKey = 'ID';

    protected $fillable = [
        'Fecha',
        'Observaciones',
        'Objetivo',
        'Fecha_Prox_Consulta',
        'ClienteID',
        'InstructorID',
        'RutinaID',
    ];

}
