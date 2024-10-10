<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    use HasFactory;

    protected $table = 'USUARIO';

    public function insert($datos) {
        try {
            $usuario = Usuario::create([
                'ID' => $datos->ID,
                'Nombre' => $datos->Nombre,
                'Correo' => $datos->Correo,
                'Telefono' => $datos->Telefono,
            ]);
            return $usuario; // Devuelve el usuario creado
        } catch (\Exception $e) {
            // Manejo de errores
            // Podrías lanzar una excepción o manejar el error de otra forma
            return response()->json(['error' => 'Error al crear el usuario'], 500);
        }
    }
    
}
