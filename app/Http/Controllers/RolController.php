<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RolController extends Controller
{
    //
    public function index($rol){
        switch ($rol) {
            case 'administrativo':
                return $this->administrativo();
                break;
            
            case 'cliente':
                return $this->cliente();
                break;

            default:
                return view("login");
        }

    }

    private function administrativo(){
        return view('perfiladmin');
    }

    private function cliente(){
        return view('perfilcliente');
    }
}
