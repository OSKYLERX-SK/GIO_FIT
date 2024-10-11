<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    //
    public function index(Request $request){
        $id = $request->except('_token');
        $bd = new Usuario();
        
    }
}
