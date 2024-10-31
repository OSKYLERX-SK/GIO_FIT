<?php 

namespace App\UseCase;

use App\Models\Perfil;

class AdminPerfil {

    public function __construct()
    {
        echo "Instancia de AdminPerfil creada \n";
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

    public function EliminarPerfil($id){
        $perfil = Perfil::find($id);
        $perfil->delete();
    }

    public function ActualizarPerfil($id, $tipo, $estado, $usuarioid, $adminid){
        $perfil = Perfil::find($id);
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

}
