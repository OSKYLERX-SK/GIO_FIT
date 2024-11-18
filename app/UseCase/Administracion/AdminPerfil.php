<?php 

namespace App\UseCase\Administracion;

use App\Models\Perfil;
use App\UseCase\Usuarios\AdminUsuario;

class AdminPerfil {

    public function __construct(){
    }

    public function CrearPerfil($tipo, $estado, $contrasena, $usuarioid, $adminid){
        $perfil = new Perfil([
            'Tipo' => $tipo,
            'Estado' => $estado,
            'Contrasena' => $contrasena, 
            'UsuarioID' => $usuarioid,
            'AdminID' => $adminid,
        ]);
        $perfil->save();
    }

    public function EliminarPerfil($ci){
        $perfil = $this->GetPerfilByCI($ci);
        $perfil->delete();
    }

    public function ActualizarPerfil($ci, $tipo, $estado, $usuarioid, $adminid){
        $perfil = $this->GetPerfilByCI($ci);
        $perfil->Tipo = $tipo;
        $perfil->Estado = $estado;
        $perfil->UsuarioID = $usuarioid;
        $perfil->AdminID = $adminid;
        $perfil->save();
    }

    public function ActualizarContrasena($id, $contrasena){
        $perfil = Perfil::find($id);
        $perfil->Contrasena = $contrasena;
        $perfil->save();
    }

    public function ActualizarTipo($id, $tipo){
        $perfil = Perfil::findOrFail($id);
        $perfil->Tipo = $tipo;
        $perfil->save();
    }

    public function ActualizarEstado($id, $estado){
        $perfil = Perfil::findOrFail($id);
        $perfil->Estado = $estado;
        $perfil->save();
    }

    public function GetIdByCI($CI){
        $adminusuario = new AdminUsuario();
        $usuario = $adminusuario->GetUserByCI($CI); 
        $perfil = Perfil::where('UsuarioID', $usuario->ID)->where('ID', '>', 0)->orderBy('ID', 'desc')->first();
        return $perfil->ID;
    }

    public function GetPerfilByCI($CI){
        $adminusuario = new AdminUsuario();
        $usuario = $adminusuario->GetUserByCI($CI); 
        $perfil = Perfil::where('UsuarioID', $usuario->ID)->where('ID', '>', 0)->orderBy('ID', 'desc')->first();
        return $perfil;
    }

}
