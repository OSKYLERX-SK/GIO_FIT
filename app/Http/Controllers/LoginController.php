<?php

namespace App\Http\Controllers;

use App\Models\Perfil;
use App\Models\Usuario;
use Illuminate\Http\Request;


class LoginController extends Controller
{
    public function loginget($Rol = null, $error = '')
    {
        if (!$Rol) {
            return view('login');
        }
        return view('login', compact('Rol', 'error'));
    }

    public function loginpost(Request $request)
    {
        $datossesion = $request->except('_token');
        $rol = $datossesion['Rol'];
        $usuario = $datossesion['UsuarioID'];
        $contrasena = $datossesion['Contrasena'];
        //comparacion
        $bd = Perfil::find($usuario);
        if ($bd && $bd->UsuarioID) {
            $usuariobd = Usuario::findOrFail($bd->UsuarioID);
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
        if ($bd) {
            if ($contrasena == $bd->Contrasena && $bool) {
                $rolcontroller = new RolController();
                return $rolcontroller->index($rol, $usuario);
            }
            $error = "Contraseña/Rol Incorrecto";
            return $this->loginget($rol, $error);
        }
    }

    public function beforeget()
    {
        return view('beforeLogin');
    }


    public function beforepost(Request $request)
    {
        $datosrol = $request->all();
        $Rol = $datosrol['Rol'];
        return $this->loginget($Rol);
        //return redirect()->route('/login')->with(["Rol" => $datosrol]);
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


    public function registerget($AdminID=null)
    {
        if (!$AdminID){
            return view('register');
        }
        return view('register', compact('AdminID'));
    }

    public function registerpost(Request $request)
    {
        $datosusuario = $request->all();
        $roles = $datosusuario['Roles'];

        $usuario = new Usuario([
            'ID' => $datosusuario['ID'],
            'Nombre' => $datosusuario['Nombre'],
            'Telefono' => $datosusuario['Telefono'],
            'Correo' => $datosusuario['Correo'],
            'RolA' => false,
            'RolC' => false,
            'RolI' => false,
            'RolN' => false,
            'Fecha_Nacimiento' => $datosusuario['Fecha_Nacimiento'],
            'Sexo' => $datosusuario['Sexo'],
        ]);

        foreach ($roles as $rol) {
            switch ($rol) {
                case ('C'):
                    $usuario->RolC = true;
                    break;

                case ('A'):
                    $usuario->RolA = true;
                    break;

                case ('I'):
                    $usuario->RolI = true;
                    break;

                case ('N'):
                    $usuario->RolN = true;
                    break;
            }
        }


        $perfil = new Perfil([
            'ID' => $datosusuario['ID'],
            'Estado' => "A",
            'Contrasena' => $datosusuario['Contrasena'],
            'UsuarioID' => $datosusuario['ID'],
            'AdminID' => $datosusuario['AdminID'],
        ]);
        //Hash::make
        $usuario->save();
        $perfil->save();
        return LoginController::registerget();
    }


    //administrar rol
    //iniciar sesion
    //cerrar sesion
    //gestionar usuario
    //gestionar cliente


}
