<?php

namespace App\Http\Controllers\Disciplinas;

use App\Http\Controllers\Controller;
use App\Models\Disciplina;
use App\UseCase\Disciplinas\AdminDisciplina;
use App\UseCase\Disciplinas\AdminSala;
use App\UseCase\Usuarios\AdminUsuario;
use Illuminate\Http\Request;

class DisciplinaController extends Controller
{

    public function disget($ci = null)
    {
        if (!$ci) {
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
        return view('perfiladmindisciplinas', compact('nombre', 'correo', 'sexo', 'telefono', 'ID', 'info'));
    }

    public function dispost(Request $request)
    {
        $datos = $request->all();
        $peticion = $datos['Peticion'];
        //info($peticion);
        switch ($datos['Peticion']) {
            case 'Anadir': 
                $this->anadir($request);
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

    public function anadir(Request $request)
    {
        $datos = $request->all();
        $admindis = new AdminDisciplina();
        $adminsala = new AdminSala();
        $sala = $adminsala->GetSalaByID($datos['SalaID']);

        $admindis->CrearDisciplina($datos['Nombre'], $datos['Grupo'], $sala['Capacidad'], $datos['Horaini'], $datos['Horafin'], $datos['SalaID']);
        $response = [
            'ID' => $datos['ID'],
            'Peticion' => $datos['Peticion'],
            'info' => 'Añadido exitosamente',
        ];
        echo json_encode($response);
    }

    public function editar(Request $request)
    {
        $datos = $request->all();
        $admindis = new AdminDisciplina();
        //info($datos);
        switch ($datos['Peticion']) {
            case 'EditarGet':
                $disci = $admindis->GetDisciplinaByID($datos['DisciID']);
                if (!$disci) {
                    $info = 'Error - Disciciplina no existe';
                } else {
                    $info = 'Disciplina encontrada';
                }
                $response = [
                    'info' => $info,
                    'Disciplina' => $disci,
                    'Peticion' => $datos['Peticion'],
                    'ID' => $datos['ID'],
                ];
                echo json_encode($response);
                break;

            case 'EditarPost':
                $admindis->ActualizarDisciplina(
                    $datos['DisciID'],
                    $datos['Nombre'],
                    $datos['Grupo'],
                    $datos['Cupo'],
                    $datos['Horaini'],
                    $datos['Horafin'],
                    $datos['SalaID']
                );

                $response = [
                    'info' => 'Editado exitosamente',
                    'Peticion' => $datos['Peticion'],
                    'ID' => $datos['ID'],
                ];
                echo json_encode($response);
                break;
        }
    }

    public function eliminar(Request $request)
    {
        $datos = $request->all();
        $admindis = new AdminDisciplina();
        $disci = $admindis->GetDisciplinaByID($datos['DisciID']);
        if ($disci) {
            $disci->ID = - ($disci->ID);
            $disci->save();
            $info = 'Disciplina eliminada exitosamente';
        } else {
            $info = 'Error - Disciplina no existe';
        }
        $response = [
            'info' => $info,
            'Peticion' => 'Eliminar',
            'ID' => $datos['ID'],
        ];
        echo json_encode($response);
    }

    public function listar(Request $request)
    {
        $datos = $request->all();
        $disciplina = Disciplina::where('ID', '>=', 0)->get();
        //info($disciplina);
        if (sizeof($disciplina) == 0) {
            $info = 'Error-no existe disciplina';
        } else {
            $info = '';
        }
        $response = [
            'ID' => $datos['ID'],
            'Peticion' => $datos['Peticion'],
            'info' => $info,
            'Disciplinas' => $disciplina,
        ];
        echo json_encode($response);
    }
}
