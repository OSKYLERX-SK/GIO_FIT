<?php 

namespace App\UseCase\Usuarios;

use App\Models\Usuario;

class AdminUsuario{

    public function __construct(){
    }
    
    public function CrearUsuario($ci, $nombre, $telefono, $correo, $rola,
    $rolc, $roli, $roln, $fechanac, $sexo){
        $validacion = Usuario::where('CI', $ci)->where('ID', '>', 0)->orderBy('ID', 'desc')->first();
        if ($validacion==null){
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

    public function ActualizarUsuario2($ci, $nombre, $telefono, $correo, $fechanac, $sexo){
        $usuario = $this->GetUserByCI($ci);
        $usuario->Nombre = $nombre;
        $usuario->Telefono = $telefono;
        $usuario->Correo = $correo;
        $usuario->Fecha_nacimiento = $fechanac;
        $usuario->Sexo = $sexo;
        $usuario->save();
    }

    public function GetIdByCI($CI){
        $usuario = Usuario::where('CI', $CI)->where('ID','>',0)->orderBy('ID', 'desc')->first();
        if ($usuario){
            return $usuario->ID;
        }
        return null;
    }

    public function GetUserByCI($CI){
        $usuario = Usuario::where('CI', $CI)->where('ID','>',0)->orderBy('ID', 'desc')->first();
        return $usuario;
    }
}