<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seguimiento extends Model
{
    use HasFactory;

    protected $table = 'SEGUIMIENTO';
    
    public $timestamps = false;

    protected $fillable = [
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
