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

    /*public function insert($request) {
        try {
            $usuario = new Usuario([
                'ID' => $request->ID,
                'Nombre' => $request->Nombre,
                'Correo' => $request->Correo,
                'Telefono' => $request->Telefono,
                'Roles' => $request->Roles,
                'Fecha_nacimiento' => $request->FechaNacimiento,
                'Sexo' => $request->Sexo,
            ]);
            $usuario->save();
            return response()->json($usuario); // Devuelve el usuario creado
        } catch (\Exception $e) {
            // Manejo de errores
            // Podrías lanzar una excepción o manejar el error de otra forma
            return response()->json(['error' => 'Error al crear el usuario'], 500);
        }
    }*/

    
}
