<?php 

namespace App\UseCase\Usuarios;

use App\Models\Usuario;

class AdminUsuario{

    public function __construct(){
    }
    
    public function CrearUsuario($ci, $nombre, $telefono, $correo, $rola,
    $rolc, $roli, $roln, $fechanac, $sexo){
        $usuario = new Usuario([
            'CI' => $ci,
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

    public function EliminarUsuario($ci){
        $usuario = $this->GetUserByCI($ci);
        $usuario->delete();
    }

    public function ActualizarUsuario($ci, $nombre, $telefono, $correo, $rola,
                                        $rolc, $roli, $roln, $fechanac, $sexo){
        $usuario = $this->GetUserByCI($ci);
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
    }

    public function GetIdByCI($CI){
        $usuario = Usuario::where('CI', $CI)->where('ID','>',0)->orderBy('ID', 'desc')->first();
        return $usuario->ID;
    }

    public function GetUserByCI($CI){
        $usuario = Usuario::where('CI', $CI)->where('ID','>',0)->orderBy('ID', 'desc')->first();
        return $usuario;
    }
}