<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Antecedentes_Clinicos extends Model
{
    use HasFactory;
    
    protected $table = 'ANTECEDENTES_CLINICOS';

    public $timestamps = false;

    protected $fillable = [
        'ID',
        'Fecha',
        'Historial_medico',
        'Observaciones',
        'Recomendaciones',
        'ClienteID',
        'NutricionistaID',
    ];
}
