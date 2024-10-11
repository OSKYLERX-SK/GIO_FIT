<?php

namespace App\Http\Controllers;

use App\Models\Perfil;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function indexget($dato){
        return view('login', compact('dato'));
    }

    public function indexpost(Request $request){
        $datossesion = $request->except('_token');
        $rol = $datossesion['Rol'];
        $usuario = $datossesion['UsuarioID'];
        $contrasena = Hash::make($datossesion['Contrasena']);
        //comparacion
        $bd = Usuario::find($usuario);
        if ($bd) {
            return response(null, 500);
        } else {
            if ($contrasena!=$bd->Contrasena){
                return response(null, 500);
            }
        }

        //Mandar a su respectiva vista si coincide
        $rolcontroller= new RolController();
        $rolcontroller->index($rol, $usuario);
    }

    public function beforeget(){
        return view('beforeLogin');
    }

    
    public function beforepost(Request $request){
        $datosrol = $request->all();
        return redirect()->route('/login')->with(["datos" => $datosrol]);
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
            'Contrasena' => Hash::make($datosusuario['Contrasena']),
            'UsuarioID' => $datosusuario['ID'],
            'AdminID' => $datosusuario['AdminID'],
        ]);
        //Hash::make
        $usuario->save();
        $perfil->save();
        return view('login');
    }


    //administrar rol
    //iniciar sesion
    //cerrar sesion
    //gestionar usuario
    //gestionar cliente

    
}