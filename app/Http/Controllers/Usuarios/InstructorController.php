<?php
namespace App\Http\Controllers\Usuarios;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class InstructorController extends Controller{
    function __construct()
    {
        
    }

    public function instructorget(){
        $ID = session('ID');
        $info='';
        return view('perfilinstructor', compact('ID', 'info'));
    }

    public function instructorpost(Request $request){
        $datos = $request->all();
        $peticion = $datos['Peticion'];
        $ID = $datos['InstructorID'];
        switch ($peticion){
            //anadir casos aqui

            /* ejemplo 
            case 'VerAlumnos':
                  verAlumnos($request);
                  break;
            */
            
        }
    }
}