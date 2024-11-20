<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Horario extends Model
{
    use HasFactory;

    protected $table = 'HORARIO';
    public $timestamps = false;
    protected $primaryKey = 'ID';

    protected $fillable = [
        'Dia',
        'Hora_Inicial',
        'Hora_Final',
        'DisciplinaID',
    ];

}
