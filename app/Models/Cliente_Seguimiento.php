<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente_Seguimiento extends Model
{
    use HasFactory;

    protected $table = 'CLIENTE_SEGUIMIENTO';
    
    public $timestamps = false;

    protected $fillable = [
        'ID',
        'Fecha',
        'Peso',
        'Altura',
        'IMC',
        'GC',
        'MM',
        'ClienteID',
        'InstructorID',
        'RutinaID',
    ];

}
