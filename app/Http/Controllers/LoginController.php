<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function index(){
        return view('login');
    }

    public function register(){
        return view('register');
    }

    public function store(Request $request){
        $usuario = new Usuario();
        $datosusuario = $request->all();
        $usuario->insert($datosusuario);
        //response()->json($datosusuario)
        return response()->json($usuario);
    }

    public function before(){
        return view('beforeLogin');
    }
}