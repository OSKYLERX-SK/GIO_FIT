<?php 
namespace App\Http\Controllers;

class PerfilController extends Controller{
    public function perfilget(){
        return view('perfil');
    }

    public function perfilpost(){
        switch ($peticion, $id, $tipo){
            case 'R': //Registrar Perfil
                break;

            case 'A':  //Actualizar Perfil
                break;

            case 'E':  //Eliminar Perfil
                break;
        }
        return PerfilController::perfilget();
    }
}
