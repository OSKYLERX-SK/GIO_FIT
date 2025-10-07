<?php
namespace App\Http\Controllers\Usuarios;

use App\Http\Controllers\Controller;
use App\Models\Perfil;
use App\Models\Usuario;
use App\UseCase\Usuarios\AdminUsuario;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;


class LoginController extends Controller
{
    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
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
    info('Intento de login - datos recibidos:', $datos);
    $rol = $datos['Rol'] ?? null;
    $ci = $datos['UsuarioID'] ?? null;
    $contrasena = $datos['Contrasena'] ?? null;
    info("Login - rol: $rol, ci: $ci, contrasena: " . ($contrasena ? '***' : 'null'));

        //obtencion de usuario por CI

    $adminusuario = new AdminUsuario();
    $usuario = $adminusuario->GetUserByCI($ci);
    info('Usuario obtenido por CI:', ['usuario' => $usuario]);

        //validacion si existe usuario
        if (!$usuario){
            info('Login error: Usuario Null');
            $error = "Usuario Null";
            return $this->loginget($rol, $error);
        }
        $ip = $_SERVER['REMOTE_ADDR'];
        //obtencion del perfil correspondiente
        $perfil = Perfil::where('Tipo', $rol)->where('UsuarioID', $usuario->ID)->where('ID','>',0)->orderBy('ID','desc')->first();
        info('Perfil obtenido:', ['perfil' => $perfil]);
        info("perfil: $perfil \n usuario: $usuario IP:$ip");
        //validacion
        if (!$perfil){
            info('Login error: Perfil Null');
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

        // Verificar la contraseña desencriptando la almacenada
        $passOk = Hash::check($contrasena, $perfil->Contrasena);
        info("Validación de contraseña:", ['passOk' => $passOk, 'bool' => $bool, 'estado' => $perfil->Estado]);
        if ($passOk && $bool && $perfil->Estado=='A') {
            $rolcontroller = new RolController();
            info("Inicio de sesion exitoso del perfil id:$perfil->UsuarioID IP:$ip");
            return $rolcontroller->index($rol, $ci);
        }
        info('Login error: Contraseña/Rol Incorrecto');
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


