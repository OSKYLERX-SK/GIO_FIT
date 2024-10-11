<?php

namespace App\Http\Controllers;

use App\Models\Perfil;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function indexget($Rol=null){
        if (!$Rol){
            return view("login");
        }
        return view('login', compact('Rol'));
    }

    public function indexpost(Request $request){
        $datossesion = $request->except('_token');
        $rol = $datossesion['Rol'];
        $usuario = $datossesion['UsuarioID'];
        $contrasena = $datossesion['Contrasena'];
        //comparacion
        $bd = Perfil::find($usuario);
        if ($bd) {
            if ($contrasena==$bd->Contrasena){
                $rolcontroller= new RolController();  
                return $rolcontroller->index($rol, $usuario);
            }
        }
        return LoginController::indexget($rol);
    }

    public function beforeget(){
        return view('beforeLogin');
    }

    
    public function beforepost(Request $request){
        $datosrol = $request->all();
        $Rol = $datosrol['Rol'];
        return view('login', compact('Rol'));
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


    public function registerget(){
        return view('register');
    }

    public function registerpost(Request $request){
        $datosusuario = $request->except('_token');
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

        foreach ($roles as $rol){
            switch ($rol){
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
        return view('register');
    }


    //administrar rol
    //iniciar sesion
    //cerrar sesion
    //gestionar usuario
    //gestionar cliente

    
}