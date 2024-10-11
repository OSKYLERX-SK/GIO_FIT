<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function indexget(){
        return view('perfiladmin');
    }

    public function indexpost(Request $request){
        $id = $request->all();
        $bd = Usuario::find($id);
        $nombre = 'vlkns';
        $telefono = $bd->Telefono;
        return view('perfiladmin',compact('nombre'));
    }
}
