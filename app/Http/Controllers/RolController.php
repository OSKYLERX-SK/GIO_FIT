<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RolController extends Controller
{
    //
    public function index($rol, $id){
        switch ($rol) {
            case 'administrativo':
                return $this->administrativo($id);
                break;
            
            case 'cliente':
                return $this->cliente($id);
                break;

            default:
                return view("login");
        }

    }

    private function administrativo($id){
        return view('perfiladmin', compact('id'));
    }

    private function cliente($id){
        return view('perfilcliente', compact('id'));
    }
}
