<?php

namespace App\Http\Controllers\Usuarios;

use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\Log;

class RolController extends Controller
{
    //
    public function index($rol, $id){
        switch ($rol) {
            case 'A':
                Log::info('Redirecionando a la vista del administrador del usuario con id',['ID'=>$id]);
                return redirect('/perfiladmin')->with('ID',$id);
                break;
            
            case 'C':
                Log::info('Redirecionando a la vista del cliente del usuario con id',['ID'=>$id]);
                return redirect('/perfilcliente')->with('ID',$id);
                break;

            case 'I':
                Log::info('Redirecionando a la vista del instructor del usuario con id',['ID'=>$id]);
                return redirect('/perfilinstructor')->with('ID',$id);
                break;

            case 'N':
                Log::info('Redirecionando a la vista del nutricionista del usuario con id',['ID'=>$id]);
                return redirect('/perfilnutricionista')->with('ID',$id);

            default:
                return view("index");
        }
    }
}
