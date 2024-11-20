<?php

namespace App\Http\Controllers\Administracion;

use App\Http\Controllers\Controller;
use App\Models\Suscripcion;
use App\Models\Usuario;
use App\UseCase\Administracion\AdminSuscripcion;
use App\UseCase\Usuarios\AdminUsuario;
use Illuminate\Http\Request;

class SuscripcionController extends Controller
{
    public function suscripcionget($ci = null)
    {
        if (!$ci) {
            $ci = session('ID');
        }
        $adminusuario = new AdminUsuario();
        $usuario = $adminusuario->getUserByCI($ci);
        $nombre = $usuario->Nombre;
        $telefono = $usuario->Telefono;
        $correo = $usuario->Correo;
        $sexo = $usuario->Sexo;
        $info = '';
        $ID = $ci;
        return view('perfiladminsus', compact('nombre', 'correo', 'sexo', 'telefono', 'ID', 'info'));
    }

    public function suscripcionpost(Request $request)
    {
        $datos = $request->all();
        $peticion = $datos['Peticion'];
        $ID = $datos['ID'];
        switch ($peticion) {
            case 'Registrar':
                $this->crear($request);
                break;

            case 'EditarGet':
                $this->editar($request);
                break;

            case 'EditarPost': 
                $this->editar($request);
                break;
            
            case 'Eliminar':
                $this->eliminar($request);
                break;

            case 'Listar':
                $this->listar($request);
        }
    }

    public function crear(Request $request){
        $datos = $request->all();
        $adminsuscripcion = new AdminSuscripcion();
        $adminsuscripcion->CrearSuscripcion($datos['Membresia'], $datos['Plan'], $datos['Descripcion'], $datos['Precio']);
        $response = [
            'ID' => $datos['ID'],
            'info' => 'Registro exitoso',
            'Peticion' => $datos['Peticion'],
        ];
        echo json_encode($response);
    }

    public function editar(Request $request){
        $datos = $request->all();
        $adminsuscripcion = new AdminSuscripcion();

        switch ($datos['Peticion']){
            case 'EditarGet':
                $suscripcion = $adminsuscripcion->getObjByID($datos['SusID']);
                if ($suscripcion){
                    $info = '';
                }else{
                    $info = 'Error - ID invalido';
                }
                $response = [
                    'ID' => $datos['ID'],
                    'Peticion' => $datos['Peticion'],
                    'info' => $info,
                    'Suscripcion' => $suscripcion,
                ];
                echo json_encode($response);
                break;

            case 'EditarPost':
                $adminsuscripcion->ActualizarSuscripcion($datos['SusID'], $datos['Membresia'], $datos['Plan'], $datos['Descripcion'], $datos['Precio']);
                $response =[
                    'ID' => $datos['ID'],
                    'Peticion' => $datos['Peticion'],
                    'info' => 'Editado exitosamente',
                ];
                echo json_encode($response);
                break;
        }
    }

    public function eliminar(Request $request){
        $datos = $request->all();
        $adminsuscripcion = new AdminSuscripcion();
        $suscripcion = $adminsuscripcion->getObjByID($datos['SusID']);
        if ($suscripcion){
            $suscripcion->ID = -($suscripcion->ID);
            $suscripcion->save();
            $info = 'Eliminado exitosamente';
        }else{
            $info = 'Error-ID invalido';
        }

        $response =[
            'ID'=> $datos['ID'] ,
            'Peticion'=> $datos['Peticion'],
            'info'=> $info ,
        ];
        echo json_encode($response);
    }

    public function listar(Request $request){
        $datos = $request->all();
        $suscripciones = Suscripcion::where('ID','>', 0)->get();
        if (sizeof($suscripciones)!=0){
            $info = '';
        }else{
            $info = 'Error-no existen suscripciones';
        }
        $response = [
            'ID' => $datos['ID'],
            'Peticion' => $datos['Peticion'],
            'Suscripciones' => $suscripciones,
            'info' => $info,
        ];
        echo json_encode($response);
    }
}
