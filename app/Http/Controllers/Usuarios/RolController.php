<?php

namespace App\Http\Controllers\Usuarios;

use App\Http\Controllers\Controller;

class RolController extends Controller
{
    //
    public function index($rol, $id){
        switch ($rol) {
            case 'A':
                return redirect('/perfiladmin')->with('ID',$id);
                break;
            
            case 'C':
                return redirect('/perfilcliente')->with('ID',$id);
                break;

            case 'I':
                return redirect('/perfilinstructor')->with('ID',$id);
                break;

            case 'N':
                return redirect('/perfilnutricionista')->with('ID',$id);

            default:
                return view("index");
        }
    }
}
