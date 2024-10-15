<?php

namespace App\Http\Controllers;

use App\UseCase\AdminPerfil;
use App\UseCase\AdminTipo;
use App\UseCase\AdminUsuario;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    //

    public function registerget(){
        $id = session('ID');
        return view('register', ['AdminID' => $id]);
    }

    public function registerpost(Request $request){
        $datosusuario = $request->all();
        $contrasena = $datosusuario['Contrasena'];
        $roles = $datosusuario['Roles'];
        $adminid = $datosusuario['AdminID'];

        $id = $datosusuario['ID'];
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
        
        $usuario->CrearUsuario($id,$nombre, $telefono, $correo, $rola,
                                $rolc, $roli, $roln, $fecha_nac, $sexo);

        if ($rola){
            $perfil->CrearPerfil('A', 'A', $contrasena, $id, $adminid);
            $tiporol->CrearAdmin($id, 'administrador', 'no-definido');
        }
        if ($rolc){
            $perfil->CrearPerfil('A', 'C', $contrasena, $id, $adminid);
            $tiporol->CrearCliente($id);
        }
        if ($roli){
            $perfil->CrearPerfil('A', 'I', $contrasena, $id, $adminid);
            $tiporol->CrearInstructor($id, 'no-definido');
        }
        if ($roln){
            $perfil->CrearPerfil('A', 'N', $contrasena, $id, $adminid);
            $tiporol->CrearNutricionista($id, 'no-definido');
        }

        return RegisterController::registerget();

    }

}
