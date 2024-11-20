<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ejercicios extends Model
{
    use HasFactory;

    protected $table = 'EJERCICIOS';
    public $timestamps = false;
    protected $primaryKey = 'ID';

    protected $fillable = [
        'Nombre',
        'Descripcion',
    ];
}
