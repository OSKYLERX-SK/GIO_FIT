<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Membresia extends Model
{
    use HasFactory;

    protected $table = 'MEMBRESIA';
    public $timestamps = false;

    protected $fillable = [
        'ID',
        'Nombre',
        'Descripcion',
    ];

}
