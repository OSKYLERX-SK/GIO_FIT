<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Antecedentes extends Model
{
    use HasFactory;
    
    protected $table = 'ANTECEDENTES';

    public $timestamps = false;

    protected $primaryKey = 'ID';

    protected $fillable = [
        'Fecha',
        'Diagnostico',
        'Recomendaciones',
        'Objetivo',
        'Peso',
        'Altura',
        'IMC',
        'GC',
        'MM',
        'Fecha_Prox_Consulta',
        'ClienteID',
        'NutricionistaID',
    ];
}
