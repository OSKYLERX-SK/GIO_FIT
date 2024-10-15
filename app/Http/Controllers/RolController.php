<?php

namespace App\Http\Controllers;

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

            default:
                return view("index");
        }
    }
}
