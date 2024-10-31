<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\UseCase\AdminUsuario;
use App\UseCase\AdminPerfil;
use App\UseCase\AdminTipo;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    //

    public function registerget($id=null, $info=""){
        if (!$id){
            $id = session('ID');
        }
        return view('register', ['AdminID' => $id, 'info'=>$info]);
    }

    public function registerpost(Request $request){
        $datosusuario = $request->all();
        $contrasena = $datosusuario['Contrasena'];
        $roles = $datosusuario['Roles'];
        $adminid = $datosusuario['AdminID'];

        $id = $datosusuario['ID'];

        //--------------validacion----------------------
        $existeusuario = Usuario::findOrFail($id);
        if ($existeusuario){
            $info = "Error - Usuario con ese ID ya existe";
            return RegisterController::registerget($adminid, $info);
        }
        //----------------------------------------------

        $nombre = $datosusuario['Nombre'];
        $telefono = $datosusuario['Telefono'];
        $sexo = $datosusuario['Sexo'];
        $correo = $datosusuario['Correo'];
        $fecha_nac = $datosusuario['Fecha_Nacimiento'];
        $rola= false;
        $rolc= false;
        $roli= false;
        $roln= false;


        foreach ($roles as $rol) {
            switch ($rol) {
                case 'A':
                    $rola = true;
                    break;

                case 'C':
                    $rolc = true;
                    break;

                case 'I':
                    $roli = true;
                    break;

                case 'N':
                    $roln = true;
                    break;
            }
        }

        $usuario = new AdminUsuario();
        $perfil = new AdminPerfil();
        $tiporol= new AdminTipo();
        
        //manejo de errores
        if (!$id || !$adminid){
            $info = "Error - ID faltantes (AdminID)"; 
            return view('register', ['AdminID'=>$adminid, 'info'=>$info]);
        }

        //creacion de perfiles
        $usuario->CrearUsuario($id,$nombre, $telefono, $correo, $rola,
                                $rolc, $roli, $roln, $fecha_nac, $sexo);

        if ($rola){
            $perfil->CrearPerfil('A', 'A', $contrasena, $id, $adminid);
            $tiporol->CrearAdmin($id, 'administrador', 'none');
        }
        if ($rolc){
            $perfil->CrearPerfil('C', 'A', $contrasena, $id, $adminid);
            $tiporol->CrearCliente($id, 'none','2002-02-02','2002-02-02');
        }
        if ($roli){
            $perfil->CrearPerfil('I', 'A', $contrasena, $id, $adminid);
            $tiporol->CrearInstructor($id, 'none');
        }
        if ($roln){
            $perfil->CrearPerfil('N', 'A', $contrasena, $id, $adminid);
            $tiporol->CrearNutricionista($id, 'none');
        }

        return RegisterController::registerget($adminid, 'Registro exitoso');
    }

}
