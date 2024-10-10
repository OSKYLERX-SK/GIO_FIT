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

class Cliente extends Model
{
    use HasFactory;

    protected $table = 'CLIENTE';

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

class Instructor extends Model
{
    use HasFactory;

    protected $table = 'INSTRUCTOR';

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

class Administrativo extends Model
{
    use HasFactory;

    protected $table = 'ADMINISTRATIVO';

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

class Nutricionista extends Model
{
    use HasFactory;

    protected $table = 'NUTRICIONISTA';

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
