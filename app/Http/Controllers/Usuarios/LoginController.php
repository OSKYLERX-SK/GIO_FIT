<?php

namespace App\Http\Controllers\Usuarios;

use App\Http\Controllers\Controller;
use App\Models\Perfil;
use App\Models\Usuario;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Log;


class LoginController extends Controller
{
    public function loginget($Rol = null, $error = '')
    {
        if (!$Rol) {
            $Rol = session('Rol');
        }
        Log::info('Accedio al login con el rol',['Rol'=>$Rol]);
        return view('login', compact('Rol', 'error'));
    }

    public function loginpost(Request $request)
    {
        $datos = $request->all();
        $rol = $datos['Rol'];
        $id = $datos['UsuarioID'];
        $contrasena = $datos['Contrasena'];

        //comparacion
        $perfil = Perfil::where('Tipo', $rol)->where('UsuarioID', $id)->first();
        if ($perfil) {
            $usuariobd = Usuario::findOrFail($perfil->UsuarioID);
        } else {
            $error = "Usuario Null";
            return $this->loginget($rol, $error);
        }
        
        switch ($rol) {
            case 'C':
                $bool = $usuariobd->RolC;
                break;
            case 'I':
                $bool = $usuariobd->RolI;
                break;
            case 'A':
                $bool = $usuariobd->RolA;
                break;
            case 'N':
                $bool = $usuariobd->RolN;
                break;
            default:
                $bool = false;
        }

        if ($perfil) {
            if ($contrasena == $perfil->Contrasena && $bool && $perfil->Estado=='A') {
                $rolcontroller = new RolController();
                Log::info('Inicio de sesion exitoso del perfil',['ID'=>$perfil->ID]);
                return $rolcontroller->index($rol, $id);
            }
            $error = "Contraseña/Rol Incorrecto";
            return $this->loginget($rol, $error);
        }
    }
}

    

    /*
        use App\Models\Espacio;

    // Obtener un espacio por ID
    $espacio = Espacio::find($id);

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


