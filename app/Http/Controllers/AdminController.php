<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function indexget(){
        $nombre = "kjhjkhkjh";
        return view('perfiladmin', compact('nombre'));
    }

    public function indexpost(Request $request){
        $id = $request->all();
        $bd = Usuario::find($id);
        $nombre = $bd->Nombre;
        $telefono = $bd->Telefono;
        return view('perfiladmin', compact('nombre'));
    }
}
