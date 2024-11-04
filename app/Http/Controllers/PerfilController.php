<?php

namespace App\Http\Controllers;

use App\Models\Perfil;
use App\Models\Usuario;
use App\UseCase\AdminPerfil;
use Illuminate\Http\Request;

class PerfilController extends Controller
{
    public function perfilget($ID=null)
    {
        if (!$ID){
            $ID = session('ID');
        }
        $usuario = Usuario::findOrFail($ID);
        $nombre = $usuario->Nombre;
        $telefono = $usuario->Telefono;
        $correo = $usuario->Correo;
        $sexo = $usuario->Sexo;
        $info = '';
        return view('perfiladminperfil', compact('nombre','correo','sexo','telefono','ID','info'));
    }

    public function perfilpost(Request $request)
    {
        $datos = $request->all();
        $peticion = $datos['Peticion'];
        switch ($peticion) {
            case 'Registrar': //Registrar Perfil
                $this->registrar($request);
                break;

            case 'Actualizar':  //Actualizar Perfil
                $this->actualizar($request);
                break;

            case 'Eliminar':  //Eliminar Perfil
                $this->eliminar($request);
                break;

            case 'Listar':
                $this->listar($request);
                break;
        }
    }

    public function registrar(Request $request) {
        $datos = $request->all();
        $admin = new AdminPerfil();
        $admin->CrearPerfil($datos['Tipo'],$datos['Estado'],$datos['Contrasena'],$datos['UsuarioID'],$datos['AdminID']);
    }

    public function actualizar(Request $request) {
        $admin = new AdminPerfil();
        $datos = $request->all();
        $perfil = Perfil::where('UsuarioID',$datos['ID'])->where('Tipo',$datos['Tipo'])->get();
        $admin->ActualizarPerfil($perfil->ID,$perfil->Tipo,$perfil->Estado,$perfil->UsuarioID,$perfil->PerfilID);
    }

    public function eliminar(Request $request) {
          $datos = $request->all();
          $perfil = Perfil::where('UsuarioID',$datos['ID'])->where('Tipo',$datos['Tipo'])->get();
          if($perfil){
            $perfil->Estado='I';
            $perfil->save();
          }    
    }

    public function listar(Request $request) {
        
    }

}
