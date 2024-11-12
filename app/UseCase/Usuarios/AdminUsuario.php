<?php 

namespace App\UseCase\Usuarios;

use App\Models\Usuario;

class AdminUsuario{

    public function __construct(){
    }
    
    public function CrearUsuario($id, $nombre, $telefono, $correo, $rola,
    $rolc, $roli, $roln, $fechanac, $sexo){
        $usuario = new Usuario([
            'ID' => $id,
            'Nombre' => $nombre,
            'Telefono' => $telefono,
            'Correo' => $correo,
            'RolA' => $rola,
            'RolC' => $rolc,
            'RolI' => $roli,
            'RolN' => $roln,
            'Fecha_Nacimiento' => $fechanac,
            'Sexo' => $sexo,
        ]);
        $usuario->save();
    }

    public function EliminarUsuario($id){
        $usuario = Usuario::findOrFail($id);
        $usuario->delete();
    }

    public function ActualizarUsuario($id, $nombre, $telefono, $correo, $rola,
                                        $rolc, $roli, $roln, $fechanac, $sexo){
        $usuario = Usuario::findOrFail($id);
        info($id);
        $usuario->Nombre = $nombre;
        $usuario->Telefono = $telefono;
        $usuario->Correo = $correo;
        $usuario->RolA = $rola;
        $usuario->RolC = $rolc;
        $usuario->RolI = $roli;
        $usuario->RolN = $roln;
        $usuario->Fecha_nacimiento = $fechanac;
        $usuario->Sexo = $sexo;
        $usuario->save();
        info($usuario);
    }
}