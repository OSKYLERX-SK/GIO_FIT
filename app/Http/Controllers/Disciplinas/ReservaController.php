<?php

namespace App\Http\Controllers\Disciplinas;

use App\Http\Controllers\Controller;
use App\Models\Comprobante;
use App\Models\Disciplina;
use App\Models\Reserva;
use App\UseCase\Disciplinas\AdminDisciplina;
use App\UseCase\Disciplinas\AdminReserva;
use App\UseCase\Usuarios\AdminUsuario;
use Illuminate\Http\Request;

class ReservaController extends Controller
{

    public function reservasget($ci = null)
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
        return view('perfilclientereservas', compact('nombre', 'correo', 'sexo', 'telefono', 'ID', 'info'));
    }

    public function reservaspost(Request $request)
    {
        $ip = $_SERVER['REMOTE_ADDR']; 
        $datos = $request->all();
        $peticion = $datos['Peticion'];
        $ci = $datos['ID'];
        info("Peticion sobre reserva: $peticion CI:$ci IP:$ip");
        switch ($peticion) {
            case 'AnadirGet':
                $this->anadir($request);
                break;

            case 'Reservar': 
                $this->anadir($request);
                break;

            case 'ListarGet':
                $this->listar($request);
                break;

            case 'Cancelar':
                $this->listar($request);
                break;
        }
    }

    public function listar(Request $request)
    {
        $ip = $_SERVER['REMOTE_ADDR'];
        $datos = $request->all();
        switch ($datos['Peticion']) {
            case 'ListarGet':
                $adminreserva = new AdminReserva();
                $disciplinas = Disciplina::where('ID', '>', 0)->get();
                $reservas = $adminreserva->GetReservasByCiCliente($datos['ID']);
                info("Mostrando las reservas:$reservas IP:$ip");
                if (!$reservas) {
                    $info = 'Error - No existen reservas';
                } else {
                    $info = 'Reservas encontradas';
                }
                $response = [
                    'ID' => $datos['ID'],
                    'Reservas' => $reservas,
                    'Disciplinas' => $disciplinas,
                    'Peticion' => $datos['Peticion'],
                    'info' => $info,
                ];
                echo json_encode($response);
                break;
            case 'Cancelar':
                $reservaid = $datos['ReservaID'];
                $adminreserva = new AdminReserva();
                $reserva = $adminreserva->GetReservaByID($reservaid);
                info("Cancelar reserva: $reserva IP:$ip");
                if ($reserva) {
                    $reserva->ID = -($reserva->ID);
                    $reserva->save();
                    $info = 'Reserva cancelada exitosamente';
                } else {
                    $info = 'Error - reserva no existe';
                }
                $response = [
                    'info' => $info,
                    'Peticion' => $datos['Peticion'],
                    'ID' => $datos['ID'],
                ];
                echo json_encode($response);
                break;
        }
    }

    public function anadir(Request $request)
    {   
        $ip = $_SERVER['REMOTE_ADDR'];
        $datos = $request->all();
        switch ($datos['Peticion']) {
            case 'AnadirGet':
                $disciplinas = Disciplina::where('ID', '>', 0)->get();
                info("Mostrando las disciplinas que se puede reservar:$disciplinas IP:$ip");
                $response = [
                    'info' => "",
                    'Peticion' => $datos['Peticion'],
                    'ID' => $datos['ID'],
                    'Disciplinas' => $disciplinas,
                ];
                echo json_encode($response);
                break;

            case 'Reservar':
                $admindisci = new AdminDisciplina();
                $adminreserva = new AdminReserva();
                $adminusuario = new AdminUsuario();
                $disci = $admindisci->GetDisciplinaByID($datos['DisciplinaID']);
                $estado = "I";
                if($disci->Cupo>0){
                    info("Reservando disciplina:$disci IP:$ip");
                    $estado = "A";
                }
                //verificar bien los comprobantes suscripcion, fechafin
                $idusuario = $adminusuario->GetIdByCI($datos['ID']);
                $compro = Comprobante::where('ID','>',0)->where('ClienteID',$idusuario)->orderBy('ID','desc')->first();
                $adminreserva->CrearReserva(
                    date("Y-m-d"),
                    $estado,
                    $idusuario,
                    $disci->ID,
                    $compro->ID
                );
                
                $response = [
                    'info' => '',
                    'Peticion' => $datos['Peticion'],
                    'ID' => $datos['ID'],
                ];
                echo json_encode($response);
                break;
        }
    }
}
