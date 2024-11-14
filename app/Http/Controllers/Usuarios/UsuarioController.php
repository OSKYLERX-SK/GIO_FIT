<?php

namespace App\Http\Controllers\Usuarios;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use App\UseCase\Usuarios\AdminUsuario;
use App\UseCase\Administracion\AdminPerfil;
use App\UseCase\Usuarios\AdminTipo;
use Illuminate\Http\Request;


class UsuarioController extends Controller
{
    //

    public function usuarioget($ID=null, $info=''){
        if (!$ID){
            $ID = session('ID');
        }
        $usuario = Usuario::findOrFail($ID);
        $nombre = $usuario->Nombre;
        $telefono = $usuario->Telefono;
        $correo = $usuario->Correo;
        $sexo = $usuario->Sexo;
        return view('perfiladminusuario', compact('nombre','correo','sexo','telefono','ID','info'));
    }

    public function usuariopost(Request $request){
        $datos = $request->all();
        $peticion = $datos['Peticion'];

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
        $datosusuario = $request->all();
        $contrasena = $datosusuario['Contrasena'];
        $roles = $datosusuario['Roles'];
        $adminid = $datosusuario['ID'];
        $ID = $datosusuario['ClienteID'];

        //--------------validacion----------------------
        $existeusuario = Usuario::find($ID);
        if ($existeusuario){
            $info = "Error - Usuario con ese ID ya existe";
            $response = [
                'ID' => $adminid,
                'info' =>$info,
            ];
            echo json_encode($response);
            return view('perfiladminusuario',compact('ID','info'));
        }
        //----------------------------------------------

        $nombre = $datosusuario['Nombre'];
        $telefono = $datosusuario['Telefono'];
        $sexo = $datosusuario['Sexo'];
        $correo = $datosusuario['Correo'];
        $fecha_nac = $datosusuario['Fecha_nacimiento'];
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
        //manejo de errores
        if (!$ID || !$adminid){
            $info = "Error - ID faltantes (AdminID)"; 
            $response = [
                'ID' => $adminid,
                'info' =>$info,
            ];

            echo json_encode($response);
            return view('perfiladminusuario',compact('ID','info'));
        }

        //creacion de perfiles
        $usuario->CrearUsuario($ID,$nombre, $telefono, $correo, $rola,
                                $rolc, $roli, $roln, $fecha_nac, $sexo);

        if ($rola){
            $perfil->CrearPerfil('A', 'A', $contrasena, $ID, $adminid);
            $tiporol->CrearAdmin($ID, 'administrador', 'none');
        }
        if ($rolc){
            $perfil->CrearPerfil('C', 'A', $contrasena, $ID, $adminid);
            $tiporol->CrearCliente($ID, 'none','2002-02-02','2002-02-02');
        }
        if ($roli){
            $perfil->CrearPerfil('I', 'A', $contrasena, $ID, $adminid);
            $tiporol->CrearInstructor($ID, 'none');
        }
        if ($roln){
            $perfil->CrearPerfil('N', 'A', $contrasena, $ID, $adminid);
            $tiporol->CrearNutricionista($ID, 'none');
        }
        $response = [
            'ID' => $adminid,
            'info' =>"Registro exitoso",
        ];
        echo json_encode($response);
        //return view('perfiladminusuario',compact('ID','info'));
    }


    public function eliminar(Request $request){
        $datos = $request->all();
        $ID = $datos['ClienteID'];
        $usuario = Usuario::find($ID);
        if ($usuario){
            $usuario->ID = -$ID;
            $usuario->save();
            $info = 'Usuario eliminado exitosamente';
            //falta eliminar perfiles y eliminar tipos de usuario y que no muestre en perfiles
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
        $ID = $datos['ClienteID'];
        $usuario = Usuario::find($ID);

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
                $adminusuario->ActualizarUsuario($usuario['ID'],$datos['Nombre'],$datos['Telefono'],$datos['Correo'],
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
