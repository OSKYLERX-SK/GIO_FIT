<?php

namespace App\Http\Controllers\Usuarios;

use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\Log;

class RolController extends Controller
{
    //
    public function index($rol, $ci){
        switch ($rol) {
            case 'A':
                Log::info('Redirecionando a la vista del administrador del usuario con ci',['ID'=>$ci]);
                return redirect('/perfiladmin')->with('ID',$ci);
                break;
            
            case 'C':
                Log::info('Redirecionando a la vista del cliente del usuario con ci',['ID'=>$ci]);
                return redirect('/perfilcliente')->with('ID',$ci);
                break;

            case 'I':
                Log::info('Redirecionando a la vista del instructor del usuario con ci',['ID'=>$ci]);
                return redirect('/perfilinstructor')->with('ID',$ci);
                break;

            case 'N':
                Log::info('Redirecionando a la vista del nutricionista del usuario con ci',['ID'=>$ci]);
                return redirect('/perfilnutricionista')->with('ID',$ci);

            default:
                return view("index");
        }
    }
}
