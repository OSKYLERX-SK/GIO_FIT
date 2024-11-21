<?php

namespace App\Http\Controllers\Disciplinas;

use App\Http\Controllers\Controller;
use App\Models\Disciplina;
use App\Models\Reserva;
use App\UseCase\Disciplinas\AdminDisciplina;
use App\UseCase\Disciplinas\AdminReserva;
use App\UseCase\Usuarios\AdminUsuario;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Log;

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
        $datos = $request->all();
        $peticion = $datos['Peticion'];
        switch ($peticion) {
            case 'AnadirPost': //Registrar Perfil
                $this->anadir($request);
                break;

            case 'AnadirGet': //Registrar Perfil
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
        $datos = $request->all();
        switch ($datos['Peticion']) {
            case 'ListarGet':
                $adminreserva = new AdminReserva();
                $disciplinas = Disciplina::where('ID', '>', 0)->get();
                $reservas = $adminreserva->GetReservasByCiCliente($datos['ID']);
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
                $reservaid = $datos['botonid'];
                $adminreserva = new AdminReserva();
                $reserva = $adminreserva->GetReservaByID($reservaid);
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
        $datos = $request->all();
        $peticion = $datos['Peticion'];
        $adminusuario = new AdminUsuario();
        $ID = $adminusuario->GetIdByCI($datos['ClienteID']);

        switch ($peticion) {
            case 'AnadirGet':
                break;
            case 'AnadirPost':
                break;
        }
    }
}
