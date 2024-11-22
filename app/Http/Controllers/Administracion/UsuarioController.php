<?php

namespace App\Http\Controllers\Administracion;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use App\UseCase\Usuarios\AdminUsuario;
use App\UseCase\Administracion\AdminPerfil;
use App\UseCase\Usuarios\AdminTipo;
use Illuminate\Http\Request;


class UsuarioController extends Controller
{
    //

    public function usuarioget($ci=null, $info=''){
        if (!$ci){
            $ci = session('ID');
        }
        $adminusuario = new AdminUsuario();
        $usuario = $adminusuario->GetUserByCI($ci);
        $nombre = $usuario->Nombre;
        $telefono = $usuario->Telefono;
        $correo = $usuario->Correo;
        $sexo = $usuario->Sexo;
        $ID = $usuario->CI;
        return view('perfiladminusuario', compact('nombre','correo','sexo','telefono','ID','info'));
    }

    public function usuariopost(Request $request){
        $datos = $request->all();
        $ci = $datos['ID'];
        $peticion = $datos['Peticion'];
        $ip = $_SERVER['REMOTE_ADDR'];
        info("Peticion que hara sobre los usuarios:$peticion CI:$ci IP:$ip");
        switch ($peticion){
            case 'Registrar':
                $this->registrar($request);
                break;

            case 'Eliminar':
                $this->eliminar($request);
                break;
    
            case 'EditarPost':
                $this->editar($request);
                break;
            
            case 'EditarGet':
                $this->editar($request);
                break;

            case 'Listar':
                $this->listar($request);
                break;

            default:
                return $this->usuarioget($datos['ID'],'ninguna peticion');
        }

    }

    public function registrar(Request $request){
        $datos = $request->all();
        $contrasena = $datos['Contrasena'];
        $roles = $datos['Roles'];
        $adminci = $datos['ID'];
        $ci = $datos['ClienteID'];
        //obteniendo usuario a partir de CI
        $adminusuario = new AdminUsuario();
        $usuario = $adminusuario->GetUserByCI($ci);

        //--------------validacion----------------------]
        if ($usuario){
            $info = "Error - ID ya existe";
            $ID = $adminci;
            $response = [
                'ID' => $adminci,
                'info' =>$info,
            ];
            echo json_encode($response);
            return view('perfiladminusuario',compact('ID','info'));
        }
        //----------------------------------------------

        $nombre = $datos['Nombre'];
        $telefono = $datos['Telefono'];
        $sexo = $datos['Sexo'];
        $correo = $datos['Correo'];
        $fecha_nac = $datos['Fecha_nacimiento'];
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
        $adminperfil = new AdminPerfil();
        $admintipo= new AdminTipo();

        //manejo de errores
        if (!$ci || !$adminci){
            $info = "Error - ID faltantes (AdminID)"; 
            $ID = $adminci;
            $response = [
                'ID' => $adminci,
                'info' =>$info,
            ];

            echo json_encode($response);
            return view('perfiladminusuario',compact('ID','info'));
        }
        //creacion de perfiles
        $adminusuario->CrearUsuario($ci,$nombre, $telefono, $correo, $rola,
                                $rolc, $roli, $roln, $fecha_nac, $sexo);
        
        //obtengo los id de los perfiles donde IDusuario es el usuario que se registrara
        $IDusuario = $adminusuario->GetIdByCI($ci);
        $IDadmin = $adminusuario->GetIdByCI($adminci);

        if ($rola){
            $adminperfil->CrearPerfil('A', 'A', $contrasena, $IDusuario, $IDadmin);
            $admintipo->CrearAdmin($IDusuario, 'administrador', 'none');
        }
        if ($rolc){
            $adminperfil->CrearPerfil('C', 'A', $contrasena, $IDusuario, $IDadmin);
            $admintipo->CrearCliente($IDusuario, 'none','2002-02-02','2002-02-02');
        }
        if ($roli){
            $adminperfil->CrearPerfil('I', 'A', $contrasena, $IDusuario, $IDadmin);
            $admintipo->CrearInstructor($IDusuario, 'none');
        }
        if ($roln){
            $adminperfil->CrearPerfil('N', 'A', $contrasena, $IDusuario, $IDadmin);
            $admintipo->CrearNutricionista($IDusuario, 'none');
        }

        $info = 'Registro exitoso';
        $ID = $adminci;
        $response = [
            'ID' => $adminci,
            'info' => $info,
        ];
        echo json_encode($response);
        return view('perfiladminusuario',compact('ID','info'));
    }


    public function eliminar(Request $request){
        $datos = $request->all();
        $ci = $datos['ClienteID'];
        $adminusuario = new AdminUsuario();
        $usuario = $adminusuario->GetUserByCI($ci);
        if ($usuario){
            $usuario->ID = -($usuario->ID);
            $usuario->save();
            $info = 'Usuario eliminado exitosamente';
            //falta "eliminar" perfiles y eliminar tipos de usuario y que no muestre en perfiles
            //se "elimina" al poner el id en negativo
        }else{
            $info = 'Error - Usuario no existe';
        }
        $response = [
            'info' => $info,
            'Peticion' => 'Eliminar',
            'ID' => $datos['ID'],
        ];
        echo json_encode($response);
    } 

    public function editar(Request $request){
        $datos = $request->all();
        $ci = $datos['ClienteID'];
        info($ci);
        $adminusuario = new AdminUsuario();
        $usuario = $adminusuario->GetUserByCI($ci);

        switch ($datos['Peticion']){
            case 'EditarGet':
                if (!$usuario){
                    $info = 'Error - Usuario no existe';
                }else{
                    $info = 'Usuario encontrado';
                }
                $response = [
                    'info' => $info,
                    'usuario' => $usuario,
                    'Peticion' => 'EditarGet',
                    'ID' => $datos['ID'],
                ];
                echo json_encode($response);
                break;

            case 'EditarPost':
                $adminusuario = new AdminUsuario();
                $adminusuario->ActualizarUsuario($ci,$datos['Nombre'],$datos['Telefono'],$datos['Correo'],
                                                $usuario['RolA'],$usuario['RolC'],$usuario['RolI'],$usuario['RolN'],$datos['Fecha_nacimiento'],$datos['Sexo']);

                $response = [
                    'info' => 'Editado exitosamente',
                    'Peticion' => 'EditarPost',
                    'ID' => $datos['ID'],
                    'usuario' => $usuario,
                ];
                echo json_encode($response);
                break;
        }
    }

    public function listar(Request $request){
        $datos = $request->all();

        $usuarios = Usuario::where('ID','>',0)->get();
        if (sizeof($usuarios)!=0){
            $info = '';
        }else{
            $info = 'No hay usuarios registrados';
            $usuarios = null;
        }
        $response = [
            'info' => $info,
            'usuarios' => $usuarios,
            'Peticion' => 'Listar',
            'ID' => $datos['ID'],
        ];
        echo json_encode($response);
    }

}
