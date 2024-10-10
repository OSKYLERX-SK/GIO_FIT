<?php

namespace App\Models;

use GuzzleHttp\Psr7\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Ramsey\Uuid\Codec\TimestampLastCombCodec;

class Usuario extends Model
{
    use HasFactory;

    protected $table = 'USUARIO';

    public $timestamps = false;

    protected $fillable = [
        'ID',
        'Nombre',
        'Telefono',
        'Correo',
        'Roles',
        'Fecha_Nacimiento',
        'Sexo',
    ];

    
}
