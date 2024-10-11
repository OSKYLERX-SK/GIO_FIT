<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Horario extends Model
{
    use HasFactory;

    protected $table = 'HORARIO';
    public $timestamps = false;

    protected $fillable = [
        'ID',
        'Dia',
        'Hora_Inicial',
        'Hora_Final',
        'GrupoID',
    ];

}
