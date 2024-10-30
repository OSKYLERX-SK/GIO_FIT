<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Antecedentes extends Model
{
    use HasFactory;
    
    protected $table = 'ANTECEDENTES';

    public $timestamps = false;

    protected $fillable = [
        'Fecha',
        'Historial_medico',
        'Observaciones',
        'Recomendaciones',
        'ClienteID',
        'NutricionistaID',
    ];
}
