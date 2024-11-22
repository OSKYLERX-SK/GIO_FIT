<?php 

namespace App\Http\Controllers\Usuarios;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ClientePagoController extends Controller{
    function index(){
        $CI = session('ID');
        return view('perfilclientepago');
    }

    function indexpost(Request $request){
        
    }
}