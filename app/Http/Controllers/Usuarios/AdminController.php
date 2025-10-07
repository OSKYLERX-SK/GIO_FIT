<?php

namespace App\Http\Controllers\Usuarios;

use App\Http\Controllers\Controller;
use App\UseCase\Administracion\AdminPerfil;
use App\UseCase\Usuarios\AdminUsuario;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function adminget($ci = null)
    {
        $ip = $_SERVER['REMOTE_ADDR'];
        if (!$ci) {
            info("Acceso administrador:$ci IP:$ip");
            $ci = session('ID');
        }
        //si exite CI envio los datos de admin
        if ($ci) {
            return $this->mostrardatos($ci);
        }
        $ID = '';
        $nombre = '';
        $telefono = '';
        $correo = '';
        $fecha = '';
        $sexo = '';
        $info = '';
        $contrasena = '';
        $perfilid = '';
        return view('perfiladmin', compact('ID', 'nombre', 'telefono', 'correo', 'sexo', 'fecha', 'info', 'contrasena', 'perfilid'));
    }

    public function mostrardatos($ci)
    {
        $adminusuario = new AdminUsuario();

        $bd = $adminusuario->GetUserByCI($ci);
        $adminperfil = new AdminPerfil();
        $nombre = $bd->Nombre;
        $telefono = $bd->Telefono;
        $correo = $bd->Correo;
        $fecha = $bd->Fecha_Nacimiento;
        $sexo = $bd->Sexo;
        $ID = $ci;
        $info = '';
        $perfil = $adminperfil->GetPerfilByCI($ID);
    // No mostrar la contraseña encriptada en la vista
    $contrasena = '';
        $perfilid = $perfil->ID;
        $ip = $_SERVER['REMOTE_ADDR'];
        info("Mostrando los datos del administrador:$ID IP:$ip");
        return view('perfiladmin', compact('ID', 'nombre', 'telefono', 'correo', 'sexo', 'fecha', 'info', 'contrasena', 'perfilid'));
    }

    public function adminpost(Request $request)
    {
        $ip = $_SERVER['REMOTE_ADDR'];
        $datos = $request->all();
        $peticion = $datos['Peticion'];
        $ci = $datos['ID'];
        info("Peticion de lo que quiere gestionar el admin:$ci Petiocion:$peticion IP:$ip");
        //con la peticion del post hago la accion correspondiente
        switch ($peticion) {
            case 'Usuario':
                return redirect('/perfiladmin/usuario')->with('ID', $ci);
                break;
            case 'Perfil':
                return redirect('/perfiladmin/perfil')->with('ID', $ci);
                break;
            case 'Promociones':
                return redirect('/perfiladmin/promociones')->with('ID', $ci);
                break;
            case 'Suscripcion':
                return redirect('/perfiladmin/suscripciones')->with('ID', $ci);
                break;
            case 'Pago':
                return redirect('/perfiladmin/pago')->with('ID', $ci);
                break;
            case 'Disciplinas':
                return redirect('/perfiladmin/disciplinas')->with('ID', $ci);
                break;
            case 'Salas':
                return redirect('/perfiladmin/sala')->with('ID', $ci);
                break;
            case 'InfoPost':
                $this->editarinfo($request);
                break;
        }
    }

    public function editarinfo(Request $request){
        $datos = $request->all();
        $adminusuario = new AdminUsuario();
        $adminperfil = new AdminPerfil();
        $ci = $datos['ID'];
        $ip = $_SERVER['REMOTE_ADDR'];
        info("Editando la informacion del administrador: $ci IP:$ip");
        $adminusuario->ActualizarUsuario2(
            $datos['UsuarioID'], 
            $datos['Nombre'], 
            $datos['Telefono'], 
            $datos['Correo'], 
            $datos['Fecha'],
            $datos['Sexo'],
        );
    // Encriptar la contraseña antes de actualizarla
    $contrasenaHash = Hash::make($datos['Contrasena']);
    $adminperfil->ActualizarContrasena($datos['PerfilID'], $contrasenaHash);
        $response = [
            'ID' => $datos['ID'],
            'info' => 'Editado exitosamente',
            'Peticion' => $datos['Peticion'],
        ];
        echo json_encode($response);
    }

}
