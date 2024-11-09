<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perfil extends Model
{
    use HasFactory;

    protected $table = 'PERFIL';
    public $timestamps = false;
    protected $primaryKey = 'ID';

    protected $fillable = [
            'Tipo',
            'Estado',
            'Contrasena', 
            'UsuarioID',
            'AdminID',
    ];

}
