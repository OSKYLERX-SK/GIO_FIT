<?php

namespace App\Http\Controllers\Administracion;

use App\Http\Controllers\Controller;
use App\Models\Perfil;
use App\Models\Usuario;
use App\UseCase\Administracion\AdminPerfil;
use App\UseCase\Usuarios\AdminTipo;
use Illuminate\Http\Request;

use function Illuminate\Log\log;

class PerfilController extends Controller
{
    public function perfilget($ID=null)
    {
        if (!$ID){
            $ID = session('ID');
        }
        $usuario = Usuario::findOrFail($ID);
        $nombre = $usuario->Nombre;
        $telefono = $usuario->Telefono;
        $correo = $usuario->Correo;
        $sexo = $usuario->Sexo;
        $info = '';
        return view('perfiladminperfil', compact('nombre','correo','sexo','telefono','ID','info'));
    }

    public function perfilpost(Request $request)
    {
        $datos = $request->all();
        $peticion = $datos['Peticion'];
        switch ($peticion) {
            case 'RegistrarPost': //Registrar Perfil
                $this->registrar($request);
                break;

            case 'RegistrarGet': //Registrar Perfil
                $this->registrar($request);
                break;

            case 'EditPost':  //Actualizar Perfil
                $this->actualizar($request);
                break;
            
            case 'EditGet':  //Actualizar Perfil
                $this->actualizar($request);
                break;

            case 'EliminarPost':  //Eliminar Perfil
                $this->eliminar($request);
                break;

            case 'EliminarGet':  //Eliminar Perfil
                $this->eliminar($request);
                break;

            case 'Listar':
                $this->listar($request);
                break;
        }
    }

    public function registrar(Request $request) {
        $datos = $request->all();
        $peticion = $datos['Peticion'];
        $ID = $datos['ClienteID'];
        log($ID);
        switch ($peticion){
            case 'RegistrarPost':
                $usuario = Usuario::find($ID);
                $admintipo = new AdminTipo();
                $adminperfil = new AdminPerfil();
                if ($usuario){
                    switch ($datos['Tipo']){
                        case 'A': 
                            $admintipo->CrearAdmin($ID,$datos['Cargo'], $datos['Turno']);
                            break;

                        case 'C':
                            $admintipo->CrearCliente($ID, $datos['Suscripcion'], $datos['Fecha_ini'], $datos['Fecha_fin']);
                            break;

                        case 'I':
                            $admintipo->CrearInstructor($ID, $datos['Especialidad']);
                            break;

                        case 'N':
                            $admintipo->CrearNutricionista($ID, $datos['Horario']);
                            break;
                    }
                    $adminperfil->CrearPerfil($datos['Tipo'],'A',$datos['Contrasena'],$ID, $datos['ID']);
                    $info = "Perfil para usuario $ID creado exitosamente";
                }else{
                    $info = 'Error - Usuario no existe';
                } 
                //envio perfiles para que actualice la lista de tipos de roles que puede crear
                $perfiles = Perfil::where('UsuarioID', $ID);
                $response = [
                    'Perfiles' => $perfiles,
                    'ID' => $datos['ID'],
                    'info' => $info,
                    'Peticion' => $peticion, 
                ];
                echo json_encode($response);
                break;

            case 'RegistrarGet':
                $perfiles = Perfil::where('UsuarioID', $ID)->get();
                log($perfiles);
                if (sizeof($perfiles)==0){
                    $info = 'Error-Usuario no existe/sin perfil(es)';
                    $perfiles = null;
                }else{
                    $info = 'Perfil encontrado';
                }
                $response = [
                    'Perfiles' => $perfiles,
                    'ID' => $datos['ID'],
                    'info' => $info,
                    'Peticion' => $peticion,
                ];
                echo json_encode($response);
                break;
        }
    }

    public function actualizar(Request $request) {
        $admin = new AdminPerfil();
        $datos = $request->all();
        $perfil = Perfil::where('UsuarioID',$datos['ID'])->where('Tipo',$datos['Tipo'])->get();
        $admin->ActualizarPerfil($perfil->ID,$perfil->Tipo,$perfil->Estado,$perfil->UsuarioID,$perfil->PerfilID);
    }

    public function eliminar(Request $request) {
          $datos = $request->all();
          $perfil = Perfil::where('UsuarioID',$datos['ID'])->where('Tipo',$datos['Tipo'])->get();
          if($perfil){
            $perfil->Estado='I';
            $perfil->save();
          }    
    }

    public function listar(Request $request) {
        $datos = $request->all();
        $perfiles = Perfil::where('UsuarioID', '>', 0)->get();
        if (!$perfiles){
            $info = 'Error - No existen perfiles';
        }else{
            $info = 'Perfiles encontrados';
        }
        $response = [
            'ID' => $datos['ID'],
            'Perfiles' => $perfiles,
            'Peticion' => $datos['Peticion'],
            'info' => $info,
        ];
        echo json_encode($response);
    }

}
