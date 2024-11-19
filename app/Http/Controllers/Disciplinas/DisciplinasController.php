<?php

namespace App\Http\Controllers\Disciplinas;

use App\Http\Controllers\Controller;
use App\UseCase\Disciplinas\AdminDisciplina;
use App\UseCase\Disciplinas\AdminSala;
use Illuminate\HTTP\Request;

class DisciplinasController extends Controller{
    public function perfilget($ci=null)
    {
        if (!$ci){
            $ci = session('ID');
        }
        $adminusuario = new AdminUsuario();
        $usuario = $adminusuario->GetUserByCI($ci);
        $nombre = $usuario->Nombre;
        $telefono = $usuario->Telefono;
        $correo = $usuario->Correo;
        $sexo = $usuario->Sexo;
        $info = '';
        $ID = $ci;
        return view('perfiladminperfil', compact('nombre','correo','sexo','telefono','ID','info'));
    }

    public function perfilpost(Request $request)
    {
        $datos = $request->all();
        $peticion = $datos['Peticion'];
        switch ($peticion) {
            case 'Anadir': //Registrar Perfil
                $this->anadir($request);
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

    public function anadir(Request $request) {
        $datos = $request->all();
        $admindis = new AdminDisciplina();
        $sala = new AdminSala();
        $datossala = $sala->GetSalaByID($datos['IDsala']);
        //$admindis->CrearDisciplina($datos['Nombre'],$datos['Grupo'],,$datos['Sala'])
        
    }

    public function actualizar(Request $request) {
        $datos = $request->all();
        $peticion = $datos['Peticion'];
        $adminusuario = new AdminUsuario();
        $ID = $adminusuario->GetIdByCI($datos['ClienteID']);

        switch ($peticion){
            case 'EditarGet': 
                $perfiles = Perfil::where('UsuarioID', $ID)->where('ID', '>', 0)->get();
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
                    'ClienteID' => $datos['ClienteID'],
                ];
                echo json_encode($response);
                break;

            case 'EditarPost':
                $usuario = $adminusuario->GetUserByCI($datos['ClienteID']);
                $perfil = Perfil::where('UsuarioID', $ID)->where('Tipo', $datos['Tipo'])->where('ID', '>', 0)->first();
                $admintipo = new AdminTipo();

                if ($usuario){
                    switch ($datos['Tipo']){
                        case 'A':
                            $admintipo->ActualizarAdmin($ID, $datos['Cargo'], $datos['Turno']);
                            //$usuario->RolA = 1;
                            break;

                        case 'C':
                            $admintipo->ActualizarCliente($ID, $datos['Suscripcion'], $datos['Fecha_ini'], $datos['Fecha_fin']);
                            //$usuario->RolC = 1;
                            break;

                        case 'I':
                            $admintipo->ActualizarInstructor($ID, $datos['Especialidad']);
                            //$usuario->RolI = 1;
                            break;

                        case 'N':
                            $admintipo->ActualizarNutricionista($ID, $datos['Horario']);
                            //$usuario->RolN = 1;
                            break;
                    }
                    //si se escribio alguna contrasena para cambiar la cambiara
                    if ($datos['Contrasena']){
                        $perfil->Contrasena = $datos['Contrasena'];
                        $perfil->save();
                    }
                    // solo info para enviar
                    $info = 'Perfil editado';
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
        $adminusuario= new AdminUsuario();
        $ID = $adminusuario->GetIdByCI($datos['ClienteID']);

        switch ($peticion){
            case 'EliminarGet':
                $perfiles = Perfil::where('UsuarioID', $ID)->where('ID', '>', 0)->get();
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
                    'ClienteID' => $datos['ClienteID'],
                ];
                echo json_encode($response);
                break;

            case 'EliminarPost': 
                $perfil = Perfil::where('UsuarioID', $ID)->where('Tipo', $datos['Tipo'])->where('ID','>',0)->orderBy('ID','desc')->first();
                $usuario = $adminusuario->GetUserByCI($datos['ClienteID']);
                $admintipo = new AdminTipo();
                if ($perfil && $usuario){
                    switch ($datos['Tipo']){
                        case 'A':
                            $admintipo->EliminarAdmin($ID);
                            $usuario->RolA = 0;
                            break;

                        case 'C':
                            $admintipo->EliminarCliente($ID);
                            $usuario->RolC = 0;
                            break;

                        case 'I':
                            $admintipo->EliminarInstructor($ID);
                            $usuario->RolI = 0;
                            break;

                        case 'N':
                            $admintipo->EliminarNutricionista($ID);
                            $usuario->RolN = 0;
                            break;
                    }
                    $perfil->ID = -($perfil->ID);

                    //guardo pequenos cambios 
                    $usuario->save();
                    $perfil->save();

                    $info = 'Perfil eliminado exitosamente';
                }else{
                    $info = 'Error - No existe el perfil';
                }
                $response = [
                    //ID del administrador
                    'ID' => $datos['ID'],
                    'Peticion' => $peticion,
                    'info' => $info,
                ];
                echo json_encode($response);
                break;
        }
    }

    public function listar(Request $request) {
        $datos = $request->all();
        $perfiles = Perfil::where('UsuarioID', '>', 0)->where('ID','>',0)->get();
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