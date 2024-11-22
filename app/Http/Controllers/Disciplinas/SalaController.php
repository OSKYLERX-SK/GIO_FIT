<?php

namespace App\Http\Controllers\Disciplinas;

use App\Http\Controllers\Controller;
use App\Models\Sala;
use App\UseCase\Disciplinas\AdminSala;
use App\UseCase\Usuarios\AdminUsuario;
use Illuminate\Http\Request;

class SalaController extends Controller
{
    public function salasget()
    {
        $ci = session('ID');
        $adminusuario = new AdminUsuario();
        $usuario = $adminusuario->GetUserByCI($ci);
        $nombre = $usuario->Nombre;
        $telefono = $usuario->Telefono;
        $correo = $usuario->Correo;
        $sexo = $usuario->Sexo;
        $info = '';
        $ID = $ci;
        return view('perfiladminsalas', compact('nombre', 'correo', 'sexo', 'telefono', 'ID', 'info'));
    }

    public function salaspost(Request $request)
    {
        $datos = $request->all();
        $peticion = $datos['Peticion'];

        switch ($peticion) {
            case 'Registrar':
                $this->registrar($request);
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
                break;
        }
    }

    public function registrar(Request $request)
    {
        $datos = $request->all();
        $adminsala = new AdminSala();
        $adminsala->CrearSala(
            $datos['Nombre'],
            $datos['Capacidad']
        );

        $response = [
            'ID' => $datos['ID'],
            'info' => 'Creado exitosamente',
            'Peticion' => $datos['Peticion'],
        ];

        echo json_encode($response);
    }

    public function editar(Request $request)
    {
        $datos = $request->all();
        $peticion = $datos['Peticion'];
        $adminsala = new AdminSala();

        switch ($peticion) {
            case 'EditarGet':
                $sala = $adminsala->GetSalaByID($datos['SalaID']);
                $info = '';
                if (!$sala) {
                    $info = 'Error - ID invalida';
                }
                $response = [
                    'Sala' => $sala,
                    'ID' => $datos['ID'],
                    'info' => $info,
                    'Peticion' => $datos['Peticion'],
                ];
                break;

            case 'EditarPost':
                $adminsala->ActualizarSala(
                    $datos['SalaID'],
                    $datos['Nombre'],
                    $datos['Capacidad'],
                );
                $response = [
                    'ID' => $datos['ID'],
                    'info' => 'Editado exitosamente',
                    'Peticion' => $datos['Peticion'],
                ];
                break;
        }
        echo json_encode($response);
    }

    public function eliminar(Request $request)
    {
        $datos = $request->all();
        $adminsala = new AdminSala();
        $sala = $adminsala->GetSalaByID($datos['SalaID']);
        if ($sala){
            $sala->ID = -($sala->ID);
            $sala->save(); 
            $info = 'Eliminado exitosamente';
        }else{
            $info = 'Error - ID invalido';
        }
        $response = [
            'ID' => $datos['ID'],
            'Peticion' => $datos['Peticion'],
            'info' => $info,
        ];
        echo json_encode($response);
    }

    public function listar(Request $request)
    {
        $datos = $request->all();
        $salas = Sala::where('ID', '>', 0)->get();
        if (sizeof($salas)!=0){
            $info = '';
        }else {
            $info = 'Error - No existen Promociones';
        }
        
        $response = [
            'Salas' => $salas,
            'ID' => $datos['ID'],
            'Peticion' => $datos['Peticion'],
            'info' => $info,
        ];
        echo json_encode($response);

    }
}
