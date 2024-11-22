<?php

namespace App\Http\Controllers\Usuarios;

use App\Http\Controllers\Controller;
use App\Models\Perfil;
use App\Models\Usuario;
use App\UseCase\Usuarios\AdminUsuario;
use Illuminate\Http\Request;


class LoginController extends Controller
{
    public function loginget($Rol = null, $error = '')
    {
        if (!$Rol) {
            $Rol = session('Rol');
        }
        $ip = $_SERVER['REMOTE_ADDR'];
        info("Login-Rol:$Rol IP=$ip");
        return view('login', compact('Rol', 'error'));
    }

    public function loginpost(Request $request)
    {
        $datos = $request->all();
        $rol = $datos['Rol'];
        $ci = $datos['UsuarioID'];
        $contrasena = $datos['Contrasena'];

        //obtencion de usuario por CI
        $adminusuario = new AdminUsuario();
        $usuario = $adminusuario->GetUserByCI($ci);

        //validacion si existe usuario
        if (!$usuario){
            $error = "Usuario Null";
            return $this->loginget($rol, $error);
        }
        $ip = $_SERVER['REMOTE_ADDR'];
        //obtencion del perfil correspondiente
        $perfil = Perfil::where('Tipo', $rol)->where('UsuarioID', $usuario->ID)->where('ID','>',0)->orderBy('ID','desc')->first();
        info("perfil: $perfil \n usuario: $usuario IP:$ip");
        //validacion
        if (!$perfil){
            $error = "Perfil Null";
            return $this->loginget($rol, $error);
        }
        
        switch ($rol) {
            case 'C':
                $bool = $usuario->RolC;
                break;
            case 'I':
                $bool = $usuario->RolI;
                break;
            case 'A':
                $bool = $usuario->RolA;
                break;
            case 'N':
                $bool = $usuario->RolN;
                break;
            default:
                $bool = false;
        }

        if ($contrasena == $perfil->Contrasena && $bool && $perfil->Estado=='A') {
            $rolcontroller = new RolController();
            info("Inicio de sesion exitoso del perfil id:$perfil->UsuarioID IP:$ip");
            return $rolcontroller->index($rol, $ci);
        }
        $error = "Contraseña/Rol Incorrecto";
        return $this->loginget($rol, $error);
    }
}

    

    /*
        use App\Models\Espacio;

    // Obtener un espacio por ID
    $espacio = Espacio::find($ci);

    // Obtener todos los espacios con una condición
    $espacios = Espacio::where('tipo', 'oficina')->get();

    // Obtener el primer espacio que cumpla con una condición
    $primerEspacio = Espacio::where('tipo', 'oficina')->first();

    } */

    //administrar rol
    //iniciar sesion
    //cerrar sesion
    //gestionar usuario
    //gestionar cliente


