<?php

namespace App\Http\Controllers\Administracion;

use App\Http\Controllers\Controller;
use App\Models\Administrativo;
use App\Models\Cliente;
use App\Models\Instructor;
use App\Models\Nutricionista;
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

            case 'EditarPost':  //Actualizar Perfil
                $this->actualizar($request);
                break;
            
            case 'EditarGet':  //Actualizar Perfil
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
                            $usuario->RolA = 1;
                            break;

                        case 'C':
                            $admintipo->CrearCliente($ID, $datos['Suscripcion'], $datos['Fecha_ini'], $datos['Fecha_fin']);
                            $usuario->RolC = 1;
                            break;

                        case 'I':
                            $admintipo->CrearInstructor($ID, $datos['Especialidad']);
                            $usuario->RolI = 1;
                            break;

                        case 'N':
                            $admintipo->CrearNutricionista($ID, $datos['Horario']);
                            $usuario->RolN = 1;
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
        $datos = $request->all();
        $ID = $datos['ClienteID'];
        $peticion = $datos['Peticion'];
        switch ($peticion){
            case 'EditarGet': 
                $perfiles = Perfil::where('UsuarioID', $ID)->get();
                info($perfiles);
                //verifico si hay perfiles o no
                if (sizeof($perfiles)==0){
                    $info = 'Error - Usuario sin perfiles';
                }else{
                    $info = 'Perfiles encontrados';
                }
                $response = [
                    'info' => $info,
                    'ID' => $datos['ID'],
                    'Peticion' => $peticion,
                    'Perfiles' => $perfiles,
                ];
                echo json_encode($response);
                break;

            case 'EditarPost':
                $usuario = Usuario::find($ID);
                $perfil = Perfil::where('UsuarioID', $ID)->where('Tipo', $datos['Tipo'])->first();
                if ($usuario){
                    switch ($datos['Tipo']){
                        case 'A':
                            $admin = Administrativo::find($ID);
                            $admin->Cargo = $datos['Cargo'];
                            $admin->Turno = $datos['Turno'];
                            $usuario->RolA = 1;
                            break;

                        case 'C':
                            $cliente = Cliente::find($ID);
                            $cliente->Suscripcion = $datos['Suscripcion'];
                            $cliente->Fecha_ini_mem = $datos['Fecha_ini'];
                            $cliente->Fecha_fin_mem = $datos['Fecha_fin'];
                            $usuario->RolC = 1;
                            break;

                        case 'I':
                            $instructor = Instructor::find($ID);
                            $instructor->Especialidad = $datos['Especialidad'];
                            $usuario->RolI = 1;
                            break;

                        case 'N':
                            $nutricionista = Nutricionista::find($ID);
                            $nutricionista->Cargo = $datos['Horario'];
                            $usuario->RolN = 1;
                            break;
                    }
                    if ($datos['Contrasena']){
                        $perfil->Contrasena = $datos['Contrasena'];
                    }
                    $info = 'Perfil editado exitosamente';
                } else {
                    $info = 'Error - No se encuentra ID del usuario';
                }
                $response = [
                    'ID' => $datos['ID'],
                    'info' => $info,
                    'Peticion' => $peticion,
                ];
                echo json_encode($response);
                break;
        }
    }

    public function eliminar(Request $request){
        $datos = $request->all();
        $peticion = $datos['Peticion'];
        $ID = $datos['ClienteID'];
        switch ($peticion){
            case 'EliminarGet':
                $perfiles = Perfil::where('UsuarioID', $ID)->get();
                if (sizeof($perfiles)==0){
                    $info = 'Error - No hay perfiles a mostrar';
                }else{
                    $info = 'Perfiles encontrados';
                }
                $response = [
                    'ID' => $datos['ID'],
                    'info' => $info,
                    'Peticion' => $peticion,
                    'Perfiles' => $perfiles,
                ];
                echo json_encode($response);
                break;

            case 'EliminarPost': 

                break;
        }
    }

    public function listar(Request $request) {
        $datos = $request->all();
        $perfiles = Perfil::where('UsuarioID', '>', 0)->where('Estado', 'A')->get();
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
