<?php

namespace App\Http\Controllers\Usuarios;

use App\Http\Controllers\Controller;
use App\UseCase\Administracion\AdminPerfil;
use App\UseCase\Usuarios\AdminUsuario;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Log;


class AdminController extends Controller
{
    public function adminget($ci = null)
    {
        if (!$ci) {
            Log::info('Acceso administrador', ['ID' => $ci]);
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
        $contrasena = $perfil->Contrasena;
        $perfilid = $perfil->ID;
        Log::info('Mostrando los datos del cliente');
        return view('perfiladmin', compact('ID', 'nombre', 'telefono', 'correo', 'sexo', 'fecha', 'info', 'contrasena', 'perfilid'));
    }

    public function adminpost(Request $request)
    {
        $datos = $request->all();
        $peticion = $datos['Peticion'];
        $ci = $datos['ID'];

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
        $adminusuario->ActualizarUsuario2(
            $datos['UsuarioID'], 
            $datos['Nombre'], 
            $datos['Telefono'], 
            $datos['Correo'], 
            $datos['Fecha'],
            $datos['Sexo'],
        );
        $adminperfil->ActualizarContrasena($datos['PerfilID'],$datos['Contrasena']);
        $response = [
            'ID' => $datos['ID'],
            'info' => 'Editado exitosamente',
            'Peticion' => $datos['Peticion'],
        ];
        echo json_encode($response);
    }

}
