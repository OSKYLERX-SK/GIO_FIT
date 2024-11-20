<?php

namespace App\Http\Controllers\Disciplinas;

use App\Http\Controllers\Controller;
use App\Models\Disciplina;
use App\UseCase\Disciplinas\AdminDisciplina;
use App\UseCase\Disciplinas\AdminSala;
use App\UseCase\Usuarios\AdminUsuario;
use Illuminate\HTTP\Request;

use function Illuminate\Log\log;

class DisciplinasController extends Controller{
    public function disciplinaget($ci=null)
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
        return view('perfiladmindisciplinas', compact('nombre','correo','sexo','telefono','ID','info'));
    }

    public function disciplinapost(Request $request)
    {
        $datos = $request->all();
        $peticion = $datos['Peticion'];
        info($peticion);
        switch ($datos['Peticion']) {
            case 'Anadir': //Registrar Perfil
                $this->anadir($request);
                break;
            case 'Editar':  //Actualizar Perfil
                $this->actualizar($request);
                break;
            case 'Eliminar':  //Eliminar Perfil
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
        $adminsala = new AdminSala();
        $sala = $adminsala->GetSalaByID($datos['IDSala']);
        $admindis->CrearDisciplina($datos['Nombre'],$datos['Grupo'],$sala['Capacidad'],$datos['IDSala']);
        $response = [
            'ID'=>$datos['ID'],
            'Peticion'=>$datos['Peticion'],
            'info'=>'Anadido exitosamente',
        ];
        echo json_encode($response);
    }

    public function actualizar(Request $request) {
        //$datos = $request->all();
       
    }

    public function eliminar(Request $request){
        //$datos = $request->all();
        //$admindis = new AdminDisciplina();
        //$admindis->GetDisciplinaByID($datos['ID']);
    }

    public function listar(Request $request) {
        $datos = $request->all();
        $disciplina = Disciplina::where('ID','>=',0)->get();
        info($disciplina);
        if(sizeof($disciplina)==0){
            $info = 'Error-no existe disciplina';
        }else{
            $info ='';
        }
        $response = [
            'ID'=>$datos['ID'],
            'Peticion'=>$datos['Peticion'],
            'info'=>$info,
            'Disciplinas'=>$disciplina,
        ];
        echo json_encode($response);
    }
}