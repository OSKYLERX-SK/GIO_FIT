<?php 

namespace App\Http\Controllers\Administracion;

use App\Http\Controllers\Controller;
use App\UseCase\Administracion\AdminPromociones;
use App\UseCase\Usuarios\AdminUsuario;
use Illuminate\Http\Request;

class PromocionesController extends Controller{
    public function promocionesget(){
        $ci = session('ID');
        $adminusuario = new AdminUsuario();
        $usuario = $adminusuario->GetUserByCI($ci);
        $nombre = $usuario->Nombre;
        $telefono = $usuario->Telefono;
        $correo = $usuario->Correo;
        $sexo = $usuario->Sexo;
        $info = '';
        $ID = $ci;
        return view('perfiladminprom', compact('nombre','correo','sexo','telefono','ID','info'));
    }

    public function promocionespost(Request $request){
        $datos = $request->all();
        $peticion = $datos['Peticion'];

        switch ($peticion){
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

    public function registrar(Request $request){
        $datos = $request->all();
        $adminpromocion = new AdminPromociones();
        $adminpromocion->CrearPromocion($datos['Nombre'], $datos['Tipo'], $datos['Valor'], $datos['Estado'],
                                         $datos['Fecha_ini'], $datos['Fecha_fin'], $datos['Descripcion']);

        $response = [
            'ID' => $datos['ID'],
            'info' => 'Creado exitosamente',
            'Peticion' => $datos['Peticion'], 
        ];

        echo json_encode($response);
    }

    public function editar(Request $request){
        $datos = $request->all();
        $peticion = $datos['Peticion'];
        $adminpromocion = new AdminPromociones();
        
        switch ($peticion){
            case 'EditarGet':
                $promo = $adminpromocion->GetObjByID($datos['PromoID']);
                $info = '';
                if (!$promo){
                    $info = 'Error - ID invalida';
                }
                $response = [
                    'Promocion' => $promo,
                    'ID' => $datos['ID'],
                    'info' => $info,
                    'Peticion' => $datos['Peticion'],
                ];
                echo json_encode($response);
                break;

            case 'EditarPost':
                $adminpromocion->ActualizarPromocion($datos['PromoID'], $datos['Nombre'], $datos['Tipo'], $datos['Valor'], $datos['Estado'], $datos['Fecha_ini']);
                break;
        }
    }

    public function eliminar(Request $request){
        //algo
    }

    public function listar(Request $request){
        //algo
    }
}