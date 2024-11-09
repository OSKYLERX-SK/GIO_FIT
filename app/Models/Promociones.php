<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promociones extends Model
{
    use HasFactory;

    protected $table = 'PROMOCIONES';
    public $timestamps = false;
    protected $primaryKey = 'ID';

    protected $fillable = [
        'Nombre', 
        'Tipo',
        'Valor',
        'Estado',
        'Fecha_ini',
        'Fecha_fin',
        'Descripcion',
    ];

}
